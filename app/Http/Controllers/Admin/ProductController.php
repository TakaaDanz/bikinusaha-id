<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Library Installer
use RealRashid\SweetAlert\Facades\Alert;

// Models
use App\Models\Product;
use App\Models\Merchant;
use App\Models\Role;

use App\DataTables\ProductsDataTable;

use App\Helpers\Media;

class ProductController extends Controller
{
    public $view = 'dashboard.product.';
    public $route = 'dashboard.products.';
    public $title = 'Produk';
    public $model;

    public function __construct(Product $model)
    {
        View::share('route', $this->route);
        View::share('view', $this->view);
        View::share('title', $this->title);
        $this->model = $model;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(ProductsDataTable $dataTable)
    {
        return $dataTable->render($this->view . 'index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $merchants = Merchant::all(); // Mengambil data kategori
        return view($this->view . 'create', compact('merchants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'merchant_id' => 'required|exists:merchant,id', 
            'code' => 'required|unique:product,code',
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'unit' => 'required', 
        ]);

        $input = $request->all();

        // Create product with input data
        $result = $this->model->create([
            'merchant_id' => $input['merchant_id'],
            'code' => $input['code'],
            'name' => $input['name'],
            'description' => $input['description'],
            'price' => $input['price'],
            'stock' => $input['stock'],
            'unit' => $input['unit'],
        ]);

        if ($result) {
            Alert::success('Created', 'Create ' . $this->title . ' Success');
            return redirect()->route($this->route . 'index');
        }
        Alert::error('Created', 'Create ' . $this->title . ' Failed');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = $this->model->where('id' , $id)->first();
        $merchants = Merchant::all();
        return view($this->view.'detail' , [
            'merchants' => $merchants,
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $merchants = Merchant::all();
        $data = $this->model->with('merchant')->where('id', $id)->first();
        return view($this->view . 'edit', ['data' => $data, 'merchants' => $merchants]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'merchant_id' => 'required|exists:merchant,id', 
            'code' => 'required|unique:product,code,'.$id,
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'unit' => 'required', 
        ]);
    
        $input = $request->all();
    
        $existingProduct = $this->model->find($id);
        if (!$existingProduct) {
            Alert::error('Error', 'Product not found');
            return back();
        }
    
        // Update data produk
        $result = $this->model->where('id', $id)->update([
            'merchant_id' => $input['merchant_id'],
            'code' => $input['code'],
            'name' => $input['name'],
            'description' => $input['description'],
            'price' => $input['price'],
            'stock' => $input['stock'],
            'unit' => $input['unit'],
        ]);
    
        if ($result) {
            Alert::success('Updated', 'Update ' . $this->title . ' Success');
            return redirect()->route($this->route . 'index');
        }
    
        Alert::error('Updated', 'Update ' . $this->title . ' Failed');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:product,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Invalid ID'], 400);
        }
    
        $product = $this->model->find($id);
    
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }
    
        $result = $this->model->where('id', $id)->forceDelete();
    
        if ($result) {
            return response()->json(['success' => true, 'message' => 'Successfully deleted ' . $this->title], 200);
        }
        
        return response()->json(['success' => false, 'message' => 'Failed to delete ' . $this->title], 500);
    }
}
