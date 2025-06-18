<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Library Installer
use RealRashid\SweetAlert\Facades\Alert;

// Models
use App\Models\Whatsapp;
use App\Models\SettingContent;
use App\Models\Contact;
use App\Models\User;
use App\Models\Role;
use App\Models\Merchant;
use App\Models\Permission;
use App\Models\Schedule;

use App\DataTables\UsersDataTable;

use App\Helpers\Media;

class DistributorController extends Controller
{
    use Media;

    public $view = 'dashboard.distributor.';
    public $route = 'dashboard.distributors.';
    public $title = 'Distributor';
    public $subtitle = 'List Data Distributor';
    protected $path = 'upload/distributor/';

    public $model;

    public function __construct(User $model)
    {
        View::share('route', $this->route);
        View::share('view', $this->view);
        View::share('title', $this->title);
        View::share('subtitle', $this->subtitle);
        $this->model = $model;
    }

    public function dashboard()
    {
        return view('dashboard.index');
    }

    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->with(['role' => 'distributor'])->render($this->view . 'index');
    }

    public function create()
    {
        return view($this->view . 'create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:1|regex:/^(?=.*[A-Z]).*$/',
            'banner' => 'required|mimes:jpeg,png,jpg|max:5048',
            'profile_picture' => 'required|mimes:jpeg,png,jpg|max:5048',
            'merchant_name' => 'required',
            'merchant_code' => 'required|unique:merchant,code',
            'merchant_type' => 'nullable',
            'business_type' => 'nullable',
            'business_sector' => 'nullable',
            'province' => 'nullable',
            'city' => 'nullable',
        ], [
            'password.regex' => 'Password minimal harus Huruf besar 1 karakter.'
        ]);

        $input = $request->all();

        // Create User
        $role = Role::where('name', 'distributor')->first();
        if (!$role) {
            Alert::error('Error', 'Role Distributor tidak ditemukan.');
            return back();
        }

        $user = $this->model->create([
            'role_id' => $role->uuid,
            'name' => $input['name'],
            'type' => $role->name, // Set type to role name
            'phone' => $input['phone'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);

        if (!$user) {
            Alert::error('Created', 'Create ' . $this->title . ' Failed');
            return back();
        }

        // Assign role
        $user->assignRole($role->name);

        // Handle banner upload
        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $uploadedFile = $this->uploads($request->file('banner'), $this->path);
            $bannerPath = $uploadedFile['filePath'];
        }

        // Handle profile picture upload
        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $uploadedFile = $this->uploads($request->file('profile_picture'), $this->path);
            $profilePicturePath = $uploadedFile['filePath'];
        }

        // Create Merchant
        $merchant = Merchant::create([
            'user_id' => $user->id,
            'code' => $input['merchant_code'],
            'name' => $input['merchant_name'],
            'type' => $input['merchant_type'] ?? null,
            'business_type' => $input['business_type'] ?? null,
            'business_sector' => $input['business_sector'] ?? null,
            'province' => $input['province'] ?? null,
            'city' => $input['city'] ?? null,
            'banner' => $bannerPath,
            'profile_picture' => $profilePicturePath,
            'balance' => 0,
        ]);

        if ($merchant) {
            Alert::success('Created', 'Create ' . $this->title . ' and Merchant Success');
            return redirect()->route($this->route . 'index');
        }

        // Rollback user creation if merchant creation fails
        $user->delete();
        Alert::error('Created', 'Create ' . $this->title . ' Failed');
        return back();
    }

    public function show(string $id)
    {
        $data = $this->model->with('merchant')->where('id', $id)->first();
        if (!$data) {
            Alert::error('Error', 'Distributor not found');
            return back();
        }
        return view($this->view . 'detail', [
            'data' => $data
        ]);
    }

    public function edit(string $id)
    {
        $data = $this->model->with('merchant')->where('id', $id)->first();
        if (!$data) {
            Alert::error('Error', 'Distributor not found');
            return back();
        }
        return view($this->view . 'edit', [
            'data' => $data
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|numeric',
            'email' => 'required|email|unique:users,email,' . $id,
            'banner' => 'nullable|mimes:jpeg,png,jpg|max:5048',
            'profile_picture' => 'nullable|mimes:jpeg,png,jpg|max:5048',
            'merchant_name' => 'required',
            'merchant_code' => 'required|unique:merchant,code,' . $id . ',user_id',
            'merchant_type' => 'nullable',
            'business_type' => 'nullable',
            'business_sector' => 'nullable',
            'province' => 'nullable',
            'city' => 'nullable',
        ]);

        $input = $request->all();

        $user = $this->model->find($id);
        if (!$user) {
            Alert::error('Error', 'Distributor not found');
            return back();
        }

        // Get role name for type
        $role = Role::where('uuid', $user->role_id)->first();
        if (!$role) {
            Alert::error('Error', 'Role Distributor tidak ditemukan.');
            return back();
        }

        // Update User
        $userUpdate = $user->update([
            'name' => $input['name'],
            'type' => $role->name, // Set type to role name
            'phone' => $input['phone'],
            'email' => $input['email'],
        ]);

        if ($request->password) {
            $user->update([
                'password' => Hash::make($input['password'])
            ]);
        }

        // Handle banner upload
        $bannerPath = $user->merchant->banner ?? null;
        if ($request->hasFile('banner')) {
            // Delete old banner if exists
            if (!empty($bannerPath)) {
                $oldImagePath = str_replace(url('/') . '/', '', $bannerPath);
                $this->removeImage($oldImagePath, $this->path);
            }
            // Upload new banner
            $uploadedFile = $this->uploads($request->file('banner'), $this->path);
            $bannerPath = $uploadedFile['filePath'];
        }

        // Handle profile picture upload
        $profilePicturePath = $user->merchant->profile_picture ?? null;
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if (!empty($profilePicturePath)) {
                $oldImagePath = str_replace(url('/') . '/', '', $profilePicturePath);
                $this->removeImage($oldImagePath, $this->path);
            }
            // Upload new profile picture
            $uploadedFile = $this->uploads($request->file('profile_picture'), $this->path);
            $profilePicturePath = $uploadedFile['filePath'];
        }

        // Update or Create Merchant
        $merchant = Merchant::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code' => $input['merchant_code'],
                'name' => $input['merchant_name'],
                'type' => $input['merchant_type'] ?? null,
                'business_type' => $input['business_type'] ?? null,
                'business_sector' => $input['business_sector'] ?? null,
                'province' => $input['province'] ?? null,
                'city' => $input['city'] ?? null,
                'banner' => $bannerPath,
                'profile_picture' => $profilePicturePath,
                'balance' => $user->merchant->balance ?? 0,
            ]
        );

        if ($userUpdate && $merchant) {
            Alert::success('Updated', 'Update ' . $this->title . ' and Merchant Success');
            return redirect()->route($this->route . 'index');
        }

        Alert::error('Updated', 'Update ' . $this->title . ' Failed');
        return back();
    }

    public function destroy(string $id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Invalid ID'], 400);
        }

        $user = $this->model->find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Distributor not found'], 404);
        }

        // Delete associated merchant and images
        $merchant = $user->merchant()->first();
        if ($merchant) {
            if (!empty($merchant->banner)) {
                $bannerPath = str_replace(url('/') . '/', '', $merchant->banner);
                $this->removeImage($bannerPath, $this->path);
            }
            if (!empty($merchant->profile_picture)) {
                $profilePicturePath = str_replace(url('/') . '/', '', $merchant->profile_picture);
                $this->removeImage($profilePicturePath, $this->path);
            }
            $merchant->delete();
        }

        // Delete user
        $result = $user->forceDelete();
        if ($result) {
            return response()->json(['success' => true, 'message' => 'Successfully deleted ' . $this->title], 200);
        }

        return response()->json(['success' => false, 'message' => 'Failed to delete ' . $this->title], 500);
    }
}