<?php

namespace Webkul\Purchase\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Purchase\DataGrids\PurchaseRequisitionDataGrid;
use Webkul\Purchase\Repositories\PurchaseRequisitionRepository;
use Webkul\Purchase\Repositories\PurchaseOrderRepository;
use Webkul\Supplier\Repositories\SupplierRepository;
use Webkul\Core\Repositories\CurrencyRepository;
use Webkul\Product\Repositories\ProductRepository;

class PurchaseRequisitionController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected PurchaseRequisitionRepository $purchaseRequisitionRepository,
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
            return app(PurchaseRequisitionDataGrid::class)->toJson();
        }

        return view('purchase::admin.requisitions.index');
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

        return view('purchase::admin.requisitions.create', compact('suppliers', 'currencies', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'type'        => 'required|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'currency_id' => 'required|exists:currencies,id',
            'starts_at'   => 'nullable|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
            'items'       => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|numeric|min:0.01',
            'items.*.price_unit' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            Event::dispatch('purchase.requisition.create.before');

            // Create Requisition
            $requisitionData = $request->only([
                'name', 'type', 'reference', 'description',
                'supplier_id', 'currency_id', 'starts_at', 'ends_at'
            ]);

            $requisitionData['state'] = 'draft';
            $requisitionData['creator_id'] = auth()->guard('admin')->user()->id;
            $requisitionData['user_id'] = auth()->guard('admin')->user()->id;

            $requisition = $this->purchaseRequisitionRepository->create($requisitionData);

            // Create Requisition Lines
            foreach ($request->items as $itemData) {
                $product = $this->productRepository->find($itemData['product_id']);

                $requisition->lines()->create([
                    'product_id'  => $product->id,
                    'product_sku' => $product->sku,
                    'qty'         => $itemData['qty'],
                    'price_unit'  => $itemData['price_unit'],
                    'creator_id'  => auth()->guard('admin')->user()->id,
                ]);
            }

            Event::dispatch('purchase.requisition.create.after', $requisition);

            DB::commit();

            session()->flash('success', trans('purchase::app.requisitions.create-success'));

            return redirect()->route('admin.purchase.requisitions.index');

        } catch (\Exception $e) {
            DB::rollBack();

            report($e);

            session()->flash('error', $e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $requisition = $this->purchaseRequisitionRepository->with(['lines', 'supplier'])->findOrFail($id);
        $suppliers = $this->supplierRepository->where('is_active', 1)->get();
        $currencies = $this->currencyRepository->all();
        $products = $this->productRepository->all();

        return view('purchase::admin.requisitions.edit', compact('requisition', 'suppliers', 'currencies', 'products'));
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
            'name'        => 'required|string|max:255',
            'type'        => 'required|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'currency_id' => 'required|exists:currencies,id',
            'starts_at'   => 'nullable|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
            'items'       => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            $requisition = $this->purchaseRequisitionRepository->findOrFail($id);

            Event::dispatch('purchase.requisition.update.before', $id);

            // Update Requisition
            $requisitionData = $request->only([
                'name', 'type', 'reference', 'description',
                'supplier_id', 'currency_id', 'starts_at', 'ends_at'
            ]);

            $this->purchaseRequisitionRepository->update($requisitionData, $id);

            // Delete existing lines and recreate
            $requisition->lines()->delete();

            foreach ($request->items as $itemData) {
                $product = $this->productRepository->find($itemData['product_id']);

                $requisition->lines()->create([
                    'product_id'  => $product->id,
                    'product_sku' => $product->sku,
                    'qty'         => $itemData['qty'],
                    'price_unit'  => $itemData['price_unit'],
                    'creator_id'  => auth()->guard('admin')->user()->id,
                ]);
            }

            Event::dispatch('purchase.requisition.update.after', $requisition);

            DB::commit();

            session()->flash('success', trans('purchase::app.requisitions.update-success'));

            return redirect()->route('admin.purchase.requisitions.index');

        } catch (\Exception $e) {
            DB::rollBack();

            report($e);

            session()->flash('error', $e->getMessage());

            return redirect()->back()->withInput();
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
            Event::dispatch('purchase.requisition.delete.before', $id);

            $this->purchaseRequisitionRepository->delete($id);

            Event::dispatch('purchase.requisition.delete.after', $id);

            return response()->json([
                'message' => trans('purchase::app.requisitions.delete-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.requisitions.delete-error'),
            ], 500);
        }
    }

    /**
     * Mass delete the requisitions.
     *
     * @return \Illuminate\Http\Response
     */
    public function massDestroy(Request $request)
    {
        $indices = $request->input('indices', []);

        if (empty($indices)) {
            return response()->json([
                'message' => trans('purchase::app.requisitions.select-error'),
            ], 400);
        }

        try {
            foreach ($indices as $index) {
                Event::dispatch('purchase.requisition.delete.before', $index);

                $this->purchaseRequisitionRepository->delete($index);

                Event::dispatch('purchase.requisition.delete.after', $index);
            }

            return response()->json([
                'message' => trans('purchase::app.requisitions.mass-delete-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.requisitions.mass-delete-error'),
            ], 500);
        }
    }

    /**
     * Convert requisition to purchase order.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function convertToOrder($id)
    {
        DB::beginTransaction();

        try {
            $requisition = $this->purchaseRequisitionRepository->with(['lines.product', 'supplier', 'currency'])
                ->findOrFail($id);

            if ($requisition->state !== 'approved') {
                return response()->json([
                    'message' => trans('purchase::app.requisitions.convert-error'),
                ], 400);
            }

            Event::dispatch('purchase.requisition.convert.before', $requisition);

            // Create Purchase Order from Requisition
            $orderData = [
                'name'                   => 'PO from ' . $requisition->name,
                'description'            => $requisition->description,
                'priority'               => 'normal',
                'supplier_id'            => $requisition->supplier_id,
                'currency_id'            => $requisition->currency_id,
                'requisition_id'         => $requisition->id,
                'state'                  => 'draft',
                'ordered_at'             => now(),
                'expected_delivery_date' => $requisition->ends_at,
                'creator_id'             => auth()->guard('admin')->user()->id,
                'user_id'                => auth()->guard('admin')->user()->id,
                'currency_rate'          => $requisition->currency->exchange_rate ?? 1,
            ];

            $purchaseOrder = $this->purchaseOrderRepository->create($orderData);

            // Create Order Items from Requisition Lines
            $subTotal = 0;
            $taxTotal = 0;
            $discountTotal = 0;

            foreach ($requisition->lines as $index => $line) {
                $qty = $line->qty;
                $price = $line->price_unit;
                $total = $qty * $price;

                $purchaseOrder->items()->create([
                    'product_id'  => $line->product_id,
                    'type'        => 'product',
                    'sku'         => $line->product_sku,
                    'name'        => $line->product->name,
                    'sort_order'  => $index,
                    'qty_ordered' => $qty,
                    'price'       => $price,
                    'total'       => $total,
                    'creator_id'  => auth()->guard('admin')->user()->id,
                ]);

                $subTotal += $total;
            }

            // Update Order Totals
            $this->purchaseOrderRepository->update([
                'sub_total'       => $subTotal,
                'discount_amount' => 0,
                'tax_amount'      => 0,
                'grand_total'     => $subTotal,
            ], $purchaseOrder->id);

            // Update Requisition State
            $this->purchaseRequisitionRepository->update([
                'state' => 'converted',
            ], $id);

            Event::dispatch('purchase.requisition.convert.after', $requisition, $purchaseOrder);

            DB::commit();

            return response()->json([
                'message'  => trans('purchase::app.requisitions.convert-success'),
                'redirect' => route('admin.purchase.orders.view', $purchaseOrder->id),
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            report($e);

            return response()->json([
                'message' => trans('purchase::app.requisitions.convert-failed'),
            ], 500);
        }
    }

    /**
     * Approve the requisition.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function approve($id)
    {
        try {
            $requisition = $this->purchaseRequisitionRepository->findOrFail($id);

            if ($requisition->state !== 'draft') {
                return response()->json([
                    'message' => trans('purchase::app.requisitions.approve-error'),
                ], 400);
            }

            $this->purchaseRequisitionRepository->update([
                'state' => 'approved',
            ], $id);

            return response()->json([
                'message' => trans('purchase::app.requisitions.approve-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.requisitions.error'),
            ], 500);
        }
    }

    /**
     * Reject the requisition.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function reject($id)
    {
        try {
            $requisition = $this->purchaseRequisitionRepository->findOrFail($id);

            if ($requisition->state !== 'draft') {
                return response()->json([
                    'message' => trans('purchase::app.requisitions.reject-error'),
                ], 400);
            }

            $this->purchaseRequisitionRepository->update([
                'state' => 'rejected',
            ], $id);

            return response()->json([
                'message' => trans('purchase::app.requisitions.reject-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('purchase::app.requisitions.error'),
            ], 500);
        }
    }
}