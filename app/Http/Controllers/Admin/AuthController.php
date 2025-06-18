<?php

namespace App\Http\Controllers\Admin;

// LIBRARY LOCAL
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// MODELS
use App\Models\User;
use App\Models\Role;

// Library Installer
use RealRashid\SweetAlert\Facades\Alert;

// Event
use App\Events\MessageSent;

class AuthController extends Controller
{
    public $view = 'dashboard.auth.';
    public $route = 'dashboard.authentications.';
    public $title = 'Auth';
    public $model;
    public function __construct(User $model)
    {
        $this->model = $model;
        View::share('view', $this->view);
        View::share('route', $this->route);
        View::share('title', $this->title);
    }

    /**
     * Display a listing of the resource.
     */
    public function login()
    {
        // dd(Auth::check());
        // return view($this->view . 'login');
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view($this->view . 'login');
    }

    public function register()
    {
        return view($this->view . 'register');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function forgotPassword()
    {
        return view($this->view . 'forgot-password');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route($this->route . 'login');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ], [
            'email.exists' => 'Email tidak terdaftar dalam sistem.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password harus diisi.'
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            Alert::error('Validation Error', $errors->first())->persistent(true, false);
            return back();
        }

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = User::where('email', $request->email)->first();

            // Periksa apakah pengguna belum memiliki role
            if ($user->roles->isEmpty()) {
                // Tetapkan role default 'distributor' jika tidak ada role
                $user->assignRole('distributor');
            }

            $roleName = $user->role->name ?? $user->roles->first()->name; // Ambil nama role dari relasi role atau 
            if ($roleName === 'distributor' || $roleName === 'admin_panel') {
                return redirect()->route('dashboard.index');
            } else {
                Alert::error('Access Denied', 'You do not have permission to access this page.')->persistent(true, false);
                Auth::logout();
                return back();
            }
        }

        Alert::error('Validation Error', 'The email address or password is incorrect.')->persistent(true, false);
        return back();
    }

    public function selectRole()
    {
        return view($this->view . 'select-role');
    }

    public function registerRole(Request $request)
    {
        // If accessed directly without selecting role, redirect to role selection
        if (!$request->has('role') && !$request->route('role')) {
            return redirect()->route($this->route . 'select-role');
        }

        // Get role from either query parameter or route parameter
        $roleUuid = $request->input('role') ?? $request->route('role');

        // Validate role exists
        $role = Role::where('uuid', $roleUuid)->whereIn('name', ['distributor', 'user'])->first();

        if (!$role) {
            return redirect()->route($this->route . 'select-role')
                ->with('error', 'Silakan pilih role yang valid');
        }

        return view($this->view . 'register', ['role' => $roleUuid]);
    }

    public function registerStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,uuid',
        ], [
            'name.required' => 'Nama Lengkap wajib diisi.',
            'phone.required' => 'Nomer Telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak valid.',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->first())->persistent(true, false);
            return back()->withErrors($validator)->withInput();
        }

        // Simpan user baru
        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id
        ]);

        Alert::success('Sukses', 'Akun berhasil didaftarkan, silakan login.')->persistent(true, false);
        return redirect()->route($this->route . 'login');
    }

    // WSS TESTING

    public function testEvent(Request $request)
    {
        $message = $request->query('message');
        broadcast(new MessageSent($message));
        return response()->json(['status' => 'Message Sent!']);
    }

    public function verificationForm()
    {
        return view($this->view . 'verification');
    }


    
public function resetPasswordForm()
{
    return view($this->view . 'reset-password');
}

    public function submitVerification(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:6',
        ]);

        // Contoh logika validasi kode (bisa dari session / kolom 'verification_code' di database)
        if ($request->code === session('verification_code')) {
            // Misalnya tandai sebagai verified atau redirect
            Alert::success('Berhasil', 'Verifikasi berhasil.')->persistent(true, false);
            return redirect()->route('dashboard.index');
        } else {
            Alert::error('Gagal', 'Kode verifikasi salah.')->persistent(true, false);
            return back()->withInput();
        }
    }
}
