<?php

namespace Webkul\Purchase\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Purchase\DataGrids\PurchaseOrderDataGrid;
use Webkul\Purchase\Repositories\PurchaseOrderRepository;
use Webkul\Supplier\Repositories\SupplierRepository;
use Webkul\Core\Repositories\CurrencyRepository;
use Webkul\Product\Repositories\ProductRepository;

class PurchaseOrderController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected PurchaseOrderRepository $purchaseOrderRepository,
        protected SupplierRepository $supplierRepository,
        protected CurrencyRepository $currencyRepository,
        protected ProductRepository $productRepository
    ) {
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if (request()->ajax()) {
            return app(PurchaseOrderDataGrid::class)->toJson();
        }

        return view('purchase::admin.orders.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $suppliers = $this->supplierRepository->where('is_active', 1)->get();
        $currencies = $this->currencyRepository->all();
        $products = $this->productRepository->all();

        return view('purchase::admin.orders.create', compact('suppliers', 'currencies', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                   => 'required|string|max:255',
            'supplier_id'            => 'required|exists:suppliers,id',
            'currency_id'            => 'required|exists:currencies,id',
            'ordered_at'             => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'payment_terms'          => 'nullable|string',
            'items'                  => 'required|array|min:1',
            'items.*.product_id'     => 'required|exists:products,id',
            'items.*.qty_ordered'    => 'required|numeric|min:0.01',
            'items.*.price'          => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            Event::dispatch('purchase.order.create.before');

            // Create Purchase Order
            $orderData = $request->only([
                'name', 'description', 'priority', 'supplier_id',
                'currency_id', 'ordered_at', 'expected_delivery_date',
                'payment_terms', 'delivery_terms', 'terms_conditions'
            ]);

            $orderData['state'] = 'draft';
            $orderData['creator_id'] = auth()->guard('admin')->user()->id;
            $orderData['user_id'] = auth()->guard('admin')->user()->id;

            // Get currency rate
            $currency = $this->currencyRepository->find($request->currency_id);
            $orderData['currency_rate'] = $currency->exchange_rate ?? 1;

            $purchaseOrder = $this->purchaseOrderRepository->create($orderData);

            // Create Order Items and Calculate Totals
            $subTotal = 0;
            $taxTotal = 0;
            $discountTotal = 0;

            foreach ($request->items as $index => $itemData) {
                $product = $this->productRepository->find($itemData['product_id']);

                $qty = $itemData['qty_ordered'];
                $price = $itemData['price'];
                $discountPercent = $itemData['discount_percent'] ?? 0;
                $taxPercent = $itemData['tax_percent'] ?? 0;

                $discountAmount = ($price * $qty * $discountPercent) / 100;
                $priceAfterDiscount = ($price * $qty) - $discountAmount;
                $taxAmount = ($priceAfterDiscount * $taxPercent) / 100;
                $total = $priceAfterDiscount + $taxAmount;

                $purchaseOrder->items()->create([
                    'product_id'       => $product->id,
                    'type'             => 'product',
                    'sku'              => $product->sku,
                    'name'             => $itemData['name'] ?? $product->name,
                    'description'      => $itemData['description'] ?? '',
                    'sort_order'       => $index,
                    'qty_ordered'      => $qty,
                    'price'            => $price,
                    'discount_percent' => $discountPercent,
                    'discount_amount'  => $discountAmount,
                    'tax_percent'      => $taxPercent,
                    'tax_amount'       => $taxAmount,
                    'total'            => $total,
                    'creator_id'       => auth()->guard('admin')->user()->id,
                ]);

                $subTotal += $price * $qty;
                $discountTotal += $discountAmount;
                $taxTotal += $taxAmount;
            }

            // Update Order Totals
            $this->purchaseOrderRepository->update([
                'sub_total'       => $subTotal,
                'discount_amount' => $discountTotal,
                'tax_amount'      => $taxTotal,
                'grand_total'     => $subTotal - $discountTotal + $taxTotal,
            ], $purchaseOrder->id);

            // Create Addresses if provided
            if ($request->has('billing_address')) {
                $billingData = $request->billing_address;
                $billingData['address_type'] = 'billing';
                $purchaseOrder->addresses()->create($billingData);
            }

            if ($request->has('shipping_address')) {
                $shippingData = $request->shipping_address;
                $shippingData['address_type'] = 'shipping';
                $purchaseOrder->addresses()->create($shippingData);
            }

            Event::dispatch('purchase.order.create.after', $purchaseOrder);

            DB::commit();

            session()->flash('success', trans('purchase::app.orders.create-success'));

            return redirect()->route('admin.purchase.orders.view', $purchaseOrder->id);

        } catch (\Exception $e) {
            DB::rollBack();

            report($e);

            session()->flash('error', $e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function view($id)
    {
        $purchaseOrder = $this->purchaseOrderRepository->with([
            'supplier',
            'items.product',
            'addresses',
            'comments.creator',
            'currency'
        ])->findOrFail($id);

        return view('purchase::admin.orders.view', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    // public function edit($id)
    // {
    //     $purchaseOrder = $this->purchaseOrderRepository->with(['items', 'addresses'])->findOrFail($id);
    //     $suppliers = $this->supplierRepository->where('is_active', 1)->get();
    //     $currencies = $this->currencyRepository->all();
    //     $products = $this->productRepository->all();

    //     return view('purchase::admin.orders.edit', compact('purchaseOrder', 'suppliers', 'currencies', 'products'));
    // }
    public function edit($id)
    {
        $purchaseOrder = $this->purchaseOrderRepository
            ->with(['items.product', 'addresses', 'supplier', 'currency'])
            ->findOrFail($id);
        
        $suppliers = $this->supplierRepository->where('is_active', 1)->get();
        $currencies = $this->currencyRepository->all();
        $products = $this->productRepository->all();

        return view('purchase::admin.orders.edit', compact('purchaseOrder', 'suppliers', 'currencies', 'products'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                   => 'required|string|max:255',
            'supplier_id'            => 'required|exists:suppliers,id',
            'currency_id'            => 'required|exists:currencies,id',
            'ordered_at'             => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'items'                  => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            $purchaseOrder = $this->purchaseOrderRepository->findOrFail($id);

            Event::dispatch('purchase.order.update.before', $id);

            // Update Purchase Order
            $orderData = $request->only([
                'name', 'description', 'priority', 'supplier_id',
                'currency_id', 'ordered_at', 'expected_delivery_date',
                'payment_terms', 'delivery_terms', 'terms_conditions'
            ]);

            $this->purchaseOrderRepository->update($orderData, $id);

            // Delete existing items and recreate
            $purchaseOrder->items()->delete();

            $subTotal = 0;
            $taxTotal = 0;
            $discountTotal = 0;

            foreach ($request->items as $index => $itemData) {
                $product = $this->productRepository->find($itemData['product_id']);

                $qty = $itemData['qty_ordered'];
                $price = $itemData['price'];
                $discountPercent = $itemData['discount_percent'] ?? 0;
                $taxPercent = $itemData['tax_percent'] ?? 0;

                $discountAmount = ($price * $qty * $discountPercent) / 100;
                $priceAfterDiscount = ($price * $qty) - $discountAmount;
                $taxAmount = ($priceAfterDiscount * $taxPercent) / 100;
                $total = $priceAfterDiscount + $taxAmount;

                $purchaseOrder->items()->create([
                    'product_id'       => $product->id,
                    'type'             => 'product',
                    'sku'              => $product->sku,
                    'name'             => $itemData['name'] ?? $product->name,
                    'description'      => $itemData['description'] ?? '',
                    'sort_order'       => $index,
                    'qty_ordered'      => $qty,
                    'price'            => $price,
                    'discount_percent' => $discountPercent,
                    'discount_amount'  => $discountAmount,
                    'tax_percent'      => $taxPercent,
                    'tax_amount'       => $taxAmount,
                    'total'            => $total,
                    'creator_id'       => auth()->guard('admin')->user()->id,
                ]);

                $subTotal += $price * $qty;
                $discountTotal += $discountAmount;
                $taxTotal += $taxAmount;
            }

            $this->purchaseOrderRepository->update([
                'sub_total'       => $subTotal,
                'discount_amount' => $discountTotal,
                'tax_amount'      => $taxTotal,
                'grand_total'     => $subTotal - $discountTotal + $taxTotal,
            ], $id);

            Event::dispatch('purchase.order.update.after', $purchaseOrder);

            DB::commit();

            session()->flash('success', trans('purchase::app.orders.update-success'));

            return redirect()->route('admin.purchase.orders.view', $id);

        } catch (\Exception $e) {
            DB::rollBack();

            report($e);

            session()->flash('error', $e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    /**
     * Confirm the purchase order.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function confirm($id)
    {
        try {
            $purchaseOrder = $this->purchaseOrderRepository->findOrFail($id);

            if ($purchaseOrder->state !== 'draft') {
                return response()->json([
                    'message' => trans('purchase::app.orders.confirm-error'),
                ], 400);
            }

            $this->purchaseOrderRepository->update([
                'state'       => 'confirmed',
                'approved_at' => now(),
            ], $id);

            return response()->json([
                'message' => trans('purchase::app.orders.confirm-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.orders.error'),
            ], 500);
        }
    }

    /**
     * Cancel the purchase order.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function cancel($id)
    {
        try {
            $this->purchaseOrderRepository->update(['state' => 'canceled'], $id);

            return response()->json([
                'message' => trans('purchase::app.orders.cancel-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.orders.error'),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            Event::dispatch('purchase.order.delete.before', $id);

            $this->purchaseOrderRepository->delete($id);

            Event::dispatch('purchase.order.delete.after', $id);

            return response()->json([
                'message' => trans('purchase::app.orders.delete-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.orders.delete-error'),
            ], 500);
        }
    }

    /**
     * Mass delete the purchase orders.
     *
     * @return \Illuminate\Http\Response
     */
    public function massDestroy(Request $request)
    {
        $indices = $request->input('indices', []);

        if (empty($indices)) {
            return response()->json([
                'message' => trans('purchase::app.orders.select-error'),
            ], 400);
        }

        try {
            foreach ($indices as $index) {
                Event::dispatch('purchase.order.delete.before', $index);

                $this->purchaseOrderRepository->delete($index);

                Event::dispatch('purchase.order.delete.after', $index);
            }

            return response()->json([
                'message' => trans('purchase::app.orders.mass-delete-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.orders.mass-delete-error'),
            ], 500);
        }
    }

    /**
     * Add comment to purchase order.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string',
        ]);

        try {
            $purchaseOrder = $this->purchaseOrderRepository->findOrFail($id);

            $purchaseOrder->comments()->create([
                'comment'    => $request->comment,
                'creator_id' => auth()->guard('admin')->user()->id,
            ]);

            session()->flash('success', trans('purchase::app.orders.comment-success'));

            return redirect()->back();
        } catch (\Exception $e) {
            report($e);

            session()->flash('error', $e->getMessage());

            return redirect()->back();
        }
    }
}