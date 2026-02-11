<?php

namespace Webkul\Supplier\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
// use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Supplier\DataGrids\SupplierDataGrid;
use Webkul\Supplier\Repositories\SupplierRepository;

class SupplierController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected SupplierRepository $supplierRepository)
    {
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if (request()->ajax()) {
            return app(SupplierDataGrid::class)->toJson();
        }

        return view('supplier::admin.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('supplier::admin.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'          => 'nullable|unique:suppliers,code',
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'nullable|string|max:20',
            'mobile'        => 'nullable|string|max:20',
            'website'       => 'nullable|url|max:255',
            'tax_id'        => 'nullable|string|max:50',
            'address1'      => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'state'         => 'nullable|string|max:100',
            'postcode'      => 'nullable|string|max:20',
            'country'       => 'nullable|string|max:100',
            'payment_terms' => 'nullable|string|max:255',
            'credit_days'   => 'nullable|integer|min:0',
            'credit_limit'  => 'nullable|numeric|min:0',
        ]);

        Event::dispatch('supplier.create.before');

        $data = $request->all();
        $data['creator_id'] = auth()->guard('admin')->user()->id;
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $supplier = $this->supplierRepository->create($data);

        Event::dispatch('supplier.create.after', $supplier);

        session()->flash('success', trans('supplier::app.suppliers.create-success'));

        return redirect()->route('admin.suppliers.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $supplier = $this->supplierRepository->findOrFail($id);

        return view('supplier::admin.edit', compact('supplier'));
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
            'code'          => 'nullable|unique:suppliers,code,' . $id,
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'nullable|string|max:20',
            'mobile'        => 'nullable|string|max:20',
            'website'       => 'nullable|url|max:255',
            'tax_id'        => 'nullable|string|max:50',
            'address1'      => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'state'         => 'nullable|string|max:100',
            'postcode'      => 'nullable|string|max:20',
            'country'       => 'nullable|string|max:100',
            'payment_terms' => 'nullable|string|max:255',
            'credit_days'   => 'nullable|integer|min:0',
            'credit_limit'  => 'nullable|numeric|min:0',
        ]);

        Event::dispatch('supplier.update.before', $id);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $supplier = $this->supplierRepository->update($data, $id);

        Event::dispatch('supplier.update.after', $supplier);

        session()->flash('success', trans('supplier::app.suppliers.update-success'));

        return redirect()->route('admin.suppliers.index');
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
            Event::dispatch('supplier.delete.before', $id);

            $this->supplierRepository->delete($id);

            Event::dispatch('supplier.delete.after', $id);

            return response()->json([
                'message' => trans('supplier::app.suppliers.delete-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('supplier::app.suppliers.delete-error'),
            ], 500);
        }
    }

    /**
     * Mass delete the suppliers.
     *
     * @return \Illuminate\Http\Response
     */
    public function massDestroy(Request $request)
    {
        $indices = $request->input('indices', []);

        if (empty($indices)) {
            return response()->json([
                'message' => trans('supplier::app.suppliers.select-error'),
            ], 400);
        }

        try {
            foreach ($indices as $index) {
                Event::dispatch('supplier.delete.before', $index);

                $this->supplierRepository->delete($index);

                Event::dispatch('supplier.delete.after', $index);
            }

            return response()->json([
                'message' => trans('supplier::app.suppliers.mass-delete-success'),
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'message' => trans('supplier::app.suppliers.mass-delete-error'),
            ], 500);
        }
    }
}

// class SupplierController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index(): View
//     {
//         if (request()->ajax()) {
//             // return datagrid(SupplierControllerDataGrid::class)->process();
//         }

//         return view('supplier::admin.index');
//     }

//     /**
//      * Show the form for creating a new resource.
//      */
//     public function create(): View
//     {
//         return view('supplier::admin.create');
//     }

//     /**
//      * Store a newly created resource in storage.
//      */
//     public function store(): JsonResponse
//     {
//         // Add your store logic here
        
//         return new JsonResponse([
//             'message' => 'Resource created successfully.',
//         ]);
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit(int $id): View
//     {
//         // $resource = $this->repository->findOrFail($id);

//         return view('supplier::admin.edit', compact('id'));
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update(int $id): JsonResponse
//     {
//         // Add your update logic here
        
//         return new JsonResponse([
//             'message' => 'Resource updated successfully.',
//         ]);
//     }

//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy(int $id): JsonResponse
//     {
//         // Add your destroy logic here
        
//         return new JsonResponse([
//             'message' => 'Resource deleted successfully.',
//         ]);
//     }
// }
