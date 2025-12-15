<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class UserController extends Controller
{
    /* ================================
     * AUTH SECTION (REGISTER / LOGIN / LOGOUT)
     * ================================ */

   public function store(Request $request)
{
    // Jika request memiliki 'role' => dipanggil dari admin (form tambah user)
    if ($request->has('role')) {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:staff,client,admin',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // buat profile client hanya bila role = client
        if ($request->role === 'client') {
            Client::create([
                'user_id' => $user->id,
                'birth_date' => $request->input('birth_date'),
                'gender' => $request->input('gender'),
                'address' => $request->input('address'),
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat');
    }

    // Jika tidak ada 'role' => registrasi publik
    $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'birth_date' => 'nullable|date',
        'gender' => 'nullable|in:male,female',
        'address' => 'nullable|string',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'client',
    ]);

    // buat Client dengan data lengkap dari form
    Client::create([
        'user_id' => $user->id,
        'birth_date' => $request->input('birth_date'),
        'gender' => $request->input('gender'),
        'address' => $request->input('address'),
    ]);

    return redirect()->route('login')->with('success', 'Berhasil membuat akun! Silakan login');
}


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        // Debug: Cek apakah user dengan email ini ada
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'Email tidak terdaftar di sistem!');
        }

        // Debug: Cek apakah password cocok
        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'Password yang Anda masukkan salah!');
        }

        // Attempt login
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            // Redirect based on role
            if ($role === 'admin') {
                return redirect()->route('admin.users.index')
                    ->with('success', 'Login berhasil! Selamat datang Admin');
            } elseif ($role === 'staff') {
                return redirect()->route('staff.dashboard')
                    ->with('success', 'Login berhasil! Selamat datang Staff');
            } elseif ($role === 'client') {
                return redirect()->route('client.index')
                    ->with('success', 'Login berhasil! Selamat datang!');
            }
            else {
                return redirect()->route('home')
                    ->with('success', 'Login berhasil! Selamat datang');
            }
        }

        // Jika sampai sini berarti ada masalah lain
        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('error', 'Terjadi kesalahan sistem! Silakan coba lagi');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('logout', 'Berhasil logout! Silakan login kembali untuk akses lengkap');
    }


    /* ================================
     * ADMIN SECTION (CRUD USERS)
     * ================================ */

    public function index()
    {
        $users = User::whereIn('role', ['admin', 'staff', 'client'])->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

        public function storeStaff(Request $request)
        {
            $request->validate([
                'name' => 'required|min:4',
                'email' => 'required|email:dns|unique:users,email',
                'password' => 'required|min:8',
            ], [
                'name.required' => 'Nama harus diisi',
                'name.min' => 'Nama minimal 4 karakter',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'password.required' => 'Password harus diisi',
                'password.min' => 'Password minimal 8 karakter',
            ]);

            $createData = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'staff',
            ]);

            if ($createData) {
                return redirect()->route('admin.users.index')
                    ->with('success','Berhasil menambahkan staff');
            } else {
                return redirect()->back()
                    ->with('error', 'Gagal menambahkan staff!');
            }
        }

    public function edit(User $user, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function updateData(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'nullable|min:8',
        ], [
            'full_name.required' => 'Nama tidak boleh kosong',
            'full_name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }

        $updateData = $user->update([
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => $request->filled('password')
                ? Hash::make($request->password)
                : $user->password,
        ]);

        return $updateData
            ? redirect()->route('admin.users.index')
                ->with('success', 'Berhasil memperbarui data user!')
            : redirect()->back()
                ->with('error', 'Gagal memperbarui data user!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'nullable|min:8',
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy(User $user, $id)
    {
        $deleteData = User::where('id', $id)->delete();

        if ($deleteData) {
            return redirect()->route('admin.users.index')
                ->with('success', 'Berhasil menghapus data pengguna');
        } else {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data pengguna');
        }

        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak Bisa Menghapus Admin');
        }
    }


    /* ================================
     * RECYCLE BIN SECTION
     * ================================ */

    public function trash()
    {
        $trashedUsers = User::onlyTrashed()->latest()->get();
        return view('admin.users.trash', compact('trashedUsers'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);

        if (!$user) {
            return redirect()->back()
                ->with('error', 'Data tidak ditemukan atau belum dihapus.');
        }

        $user->restore();

        return redirect()->back()
            ->with('success', 'Data berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('admin.users.trash')
            ->with('success', 'User berhasil dihapus permanen');
    }

    public function emptyTrash()
    {
        User::onlyTrashed()->forceDelete();
        return redirect()->route('admin.users.trash')
            ->with('success', 'Recycle bin berhasil dikosongkan');
    }


    /* ================================
     * EXPORT SECTION
     * ================================ */

    public function exportExcel()
    {
        return Excel::download(new UserExport, 'data_pengguna.xlsx');
    }

    public function restoreAll()
    {
        $user = User::onlyTrashed()->all();
        if (!$user) {
            return redirect()->back()>with('error', 'Data tidak ditemukan atau belum dihapus.');
        }
            return redirect()->back()
            ->with('success', 'Data berhasil dipulihkan.');
    }

    public function dataForDataTables()
    {
        $users = User::query();

        return DataTables::of($users)
            ->addIndexColumn()

            ->addColumn('role', function ($data) {
                if ($data->role == 'admin') {
                    return '<span class="badge bg-danger">Admin</span>';
                } elseif ($data->role == 'staff') {
                    return '<span class="badge bg-info">Staff</span>';
                } else {
                    return '<span class="badge bg-success">Client</span>';
                }
            })

            ->addColumn('buttons', function ($data) {
        $btnEdit = '
            <a href="'.route('admin.users.edit', $data->id).'"
            class="btn btn-primary btn-sm">
                Edit
            </a>';

        // kondisi disable
        $disabled = $data->role === 'admin' ? 'disabled' : '';

        $btnDelete = '
            <form action="'.route('admin.users.destroy', $data->id).'"
                method="POST" class="d-inline ms-2">
                '.csrf_field().'
                '.method_field('DELETE').'
                <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm(\'Yakin hapus user ini?\')"
                    '.$disabled.'>
                    Hapus
                </button>
            </form>';

        return '<div class="d-flex justify-content-center gap-2">'
                .$btnEdit.$btnDelete.
            '</div>';
            })
            ->rawColumns(['role', 'buttons'])
            ->make(true);
    }

    public function chartUsers()
    {
        // bulan & tahun sekarang
        $now = Carbon::now();

        // user terdaftar bulan ini
        $usersThisMonth = User::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();  

        // total user
        $totalUsers = User::count();

        // total staff
        $totalStaff = User::where('role', 'staff')->count();

        return response()->json([
            'pie' => [
                'labels' => ['User Bulan Ini', 'User Sebelumnya'],
                'data' => [$usersThisMonth, $totalUsers - $usersThisMonth],
            ],
            'bar' => [
                'labels' => ['Staff'],
                'data' => [$totalStaff],
            ]
        ]);
    }

    }
