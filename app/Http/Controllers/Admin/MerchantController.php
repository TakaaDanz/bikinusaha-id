<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Validator;

// Library Installer
use RealRashid\SweetAlert\Facades\Alert;

// Models
use App\Models\Merchant;
use App\Models\User;

use Laravolt\Indonesia\Models\Province;

use App\DataTables\MerchantDataTable;

use App\Helpers\Media;

class MerchantController extends Controller
{
    public $view = 'dashboard.merchant.';
    public $route = 'dashboard.merchants.';
    public $title = 'Merchant';
    public $model;

    public function __construct(Merchant $model)
    {
        View::share('route', $this->route);
        View::share('view', $this->view);
        View::share('title', $this->title);
        $this->model = $model;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(MerchantDataTable $dataTable)
    {
        $provinces = Province::all();
        // dd($provinces);

        return $dataTable->render($this->view . 'index');

        // dd($dataTable);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view($this->view . 'create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'code' => 'required|unique:merchant,code|max:50',
            'name' => 'required|max:100',
            'type' => 'required|max:50',
            'business_type' => 'required|integer',
            'business_sector' => 'required|integer',
            'province' => 'required|max:100',
            'city' => 'required|max:100',
            'balance' => 'required|numeric|min:0',
        ]);

        $input = $request->all();

        // Create product with input data
        $result = $this->model->create([
            'user_id' => $input['user_id'],
            'code' => $input['code'],
            'name' => $input['name'],
            'type' => $input['type'],
            'business_type' => $input['business_type'],
            'business_sector' => $input['business_sector'],
            'province' => $input['province'],
            'city' => $input['city'],
            'balance' => $input['balance'],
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
        $data = $this->model->where('id', $id)->first();
        $users = User::all();
        return view($this->view . 'detail', [
            'users' => $users,
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::all();
        $data = $this->model->with('users')->where('id', $id)->first();
        return view($this->view . 'edit', ['data' => $data, 'users' => $users]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'code' => 'required|unique:merchant,code,' . $id . '|max:50',
            'name' => 'required|max:100',
            'type' => 'required|max:50',
            'business_type' => 'required|integer',
            'business_sector' => 'required|integer',
            'province' => 'required|max:100',
            'city' => 'required|max:100',
            'balance' => 'required|numeric|min:0',
        ]);

        $input = $request->all();

        $existingProduct = $this->model->find($id);
        if (!$existingProduct) {
            Alert::error('Error', 'Product not found');
            return back();
        }

        // Update data produk
        $result = $this->model->where('id', $id)->update([
            'user_id' => $input['user_id'],
            'code' => $input['code'],
            'name' => $input['name'],
            'type' => $input['type'],
            'business_type' => $input['business_type'],
            'business_sector' => $input['business_sector'],
            'province' => $input['province'],
            'city' => $input['city'],
            'balance' => $input['balance'],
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
            'id' => 'required|exists:merchant,id',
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
