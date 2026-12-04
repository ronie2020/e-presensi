<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

// Import library Excel & Class Export/Import
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;

class UserController extends Controller
{
    /**
     * Daftar Role yang tersedia dalam sistem sesuai fungsi.
     */
    protected $availableRoles = [
        'Superadmin',           // Role tertinggi – hanya bisa diassign oleh Superadmin
        'Admin',                
        'Kepala Sekolah',       
        'TU',                   
        'Wali Kelas',           
        'Guru Mata Pelajaran',  
        'Guru Piket',           
        'Guru'                  
    ];

    /**
     * Role yang hanya bisa diassign oleh Superadmin (bukan Admin biasa)
     */
    protected $superadminOnlyRoles = ['Superadmin'];

    /**
     * Helper: Cek apakah user yang login memiliki role Admin atau Superadmin
     */
    private function checkIsAdmin()
    {
        return Auth::user()->hasAnyRole(['Admin', 'Superadmin']);
    }

    /**
     * Helper: Cek apakah user yang login adalah Superadmin
     */
    private function checkIsSuperadmin()
    {
        return Auth::user()->hasRole('Superadmin');
    }

    /**
     * Menampilkan daftar pengguna dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::with('roles')
            // Logika Pencarian: Cek Nama, Email, atau NIP
            ->when($search, function($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            // Penting: Memastikan parameter search tidak hilang saat pindah halaman paginasi
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        return redirect()->route('users.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'array'], 
            'role.*' => ['string'],
            
            'position' => ['nullable', 'string', 'max:50'],
            'pangkat' => ['nullable', 'string', 'max:50'],
            'bio' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nip' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:20'], 
            'instagram' => ['nullable', 'string', 'max:50'],
            'tiktok' => ['nullable', 'string', 'max:50'],
            'facebook' => ['nullable', 'string', 'max:50'],
        ]);

        // KEAMANAN: Hanya Admin/Superadmin yang boleh membuat user
        if (!$this->checkIsAdmin()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses untuk membuat user baru.');
        }

        // KEAMANAN: Hanya Superadmin yang bisa assign role Superadmin
        $requestedRoles = $request->input('role', []);
        foreach ($requestedRoles as $role) {
            if (in_array($role, $this->superadminOnlyRoles) && !$this->checkIsSuperadmin()) {
                return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk memberikan role Superadmin.');
            }
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('teachers', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),   
            'position' => $request->position,
            'pangkat' => $request->pangkat,
            'bio' => $request->bio,
            'photo_path' => $photoPath,
            'nip' => $request->nip,
            'phone' => $request->phone,
            'instagram' => $request->instagram,
            'tiktok' => $request->tiktok,
            'facebook' => $request->facebook,
        ]);

        // Simpan langsung ke sistem Spatie Permission (tanpa duplikasi ke tabel users)
        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        // CEK OTORISASI: Hanya Admin atau User pemilik profil yang boleh membuka halaman edit
        if (!$this->checkIsAdmin() && Auth::id() !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit profil pengguna lain.');
        }

        $user->load('roles');
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $imAdmin = $this->checkIsAdmin();

        // CEK OTORISASI: Tolak jika yang mengedit bukan admin dan bukan profilnya sendiri
        if (!$imAdmin && Auth::id() !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah profil ini.');
        }

        // FIX 1: Jika yang login Admin, dia berhak memperbarui role. Validasi wajib isi berjalan.
        $isUpdatingRole = $imAdmin;

        // Aturan validasi dasar (berlaku untuk semuanya)
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'position' => ['nullable', 'string', 'max:50'],
            'pangkat' => ['nullable', 'string', 'max:50'],
            'bio' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'nip' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:20'],
            'instagram' => ['nullable', 'string', 'max:50'],
            'tiktok' => ['nullable', 'string', 'max:50'],
            'facebook' => ['nullable', 'string', 'max:50'],
            // Validasi Data CV
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'agama' => ['nullable', 'string', 'max:50'],
            'status_pernikahan' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string'],
            'keahlian' => ['nullable', 'string'],
            'hobi' => ['nullable', 'string'],
        ];

        // Jika form mengupdate Role, wajib diisi minimal satu
        if ($isUpdatingRole) {
            $rules['role'] = ['required', 'array'];
            // Superadmin bisa assign semua role; Admin hanya bisa assign role non-Superadmin
            $rules['role.*'] = ['string'];
        }

        $request->validate($rules);

        // Cegah Admin menghapus role Admin-nya sendiri (Anti Lockout)
        if ($isUpdatingRole && Auth::id() == $user->id) {
            $rolesSubmitted = $request->input('role', []);
            $myHighestRole = $this->checkIsSuperadmin() ? 'Superadmin' : 'Admin';
            if (!in_array($myHighestRole, $rolesSubmitted)) {
                return redirect()->back()->with('error', "Anda tidak boleh menghapus role {$myHighestRole} dari akun Anda sendiri.");
            }
        }

        // KEAMANAN: Hanya Superadmin yang bisa assign role Superadmin ke user lain
        if ($isUpdatingRole) {
            $requestedRoles = $request->input('role', []);
            foreach ($requestedRoles as $role) {
                if (in_array($role, $this->superadminOnlyRoles) && !$this->checkIsSuperadmin()) {
                    return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk memberikan role Superadmin.');
                }
            }
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'position' => $request->position,
            'pangkat' => $request->pangkat,
            'bio' => $request->bio,
            'nip' => $request->nip,
            'phone' => $request->phone,
            'instagram' => $request->instagram,
            'tiktok' => $request->tiktok,
            'facebook' => $request->facebook,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'status_pernikahan' => $request->status_pernikahan,
            'alamat' => $request->alamat,
            'keahlian' => $request->keahlian,
            'hobi' => $request->hobi,
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo_path) {
                Storage::disk('public')->delete($user->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('teachers', 'public');
        }

        // Update data profil utama
        $user->update($data);

        // SYNC ROLES SPATIE (Hanya izinkan Admin yang bisa memodifikasi Role)
        if ($isUpdatingRole) {
            $user->syncRoles($request->input('role', []));
        }

        // Arahkan kembali (redirect) dengan cerdas
        if ($imAdmin && Auth::id() !== $user->id) {
            return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
        } else {
            return redirect()->route('dashboard')->with('success', 'Profil Anda berhasil diperbarui.');
        }
    }

    public function destroy(User $user)
    {
        if (Auth::id() == $user->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // CEK OTORISASI: Hanya Admin/Superadmin
        if (!$this->checkIsAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Superadmin tidak bisa dihapus oleh Admin biasa
        if ($user->hasRole('Superadmin') && !$this->checkIsSuperadmin()) {
            return redirect()->route('users.index')->with('error', 'Admin tidak memiliki wewenang menghapus akun Superadmin.');
        }

        // Admin tidak bisa dihapus oleh sesama Admin (hanya Superadmin)
        if ($user->hasRole('Admin') && !$this->checkIsSuperadmin()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak memiliki wewenang menghapus sesama Administrator. Hubungi Superadmin.');
        }

        $photoPath = $user->photo_path;

        try {
            DB::transaction(function () use ($user) {
                $fallbackUserId = Auth::id();

                // Lepaskan atau alihkan referensi foreign key yang bersifat RESTRICT agar user dapat dihapus tanpa error
                DB::table('student_permits')
                    ->where('pic_teacher_id', $user->id)
                    ->update(['pic_teacher_id' => null]);

                DB::table('discipline_records')
                    ->where('recorded_by_user_id', $user->id)
                    ->update(['recorded_by_user_id' => $fallbackUserId]);

                DB::table('teaching_sessions')
                    ->where('teacher_id', $user->id)
                    ->update(['teacher_id' => $fallbackUserId]);

                $user->delete();
            });
        } catch (QueryException $e) {
            return redirect()->route('users.index')->with(
                'error',
                'Gagal menghapus pengguna karena akun ini masih terhubung dengan data penting lain di sistem.'
            );
        }

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new UsersExport, 'data-pengguna.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:5120'
        ]);

        // Hanya Admin/Superadmin
        if (!$this->checkIsAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        try {
            Excel::import(new UsersImport, $request->file('file'));
            return redirect()->back()->with('success', 'Data pengguna berhasil di-import dari Excel!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMsg = "Gagal Import. Baris ke-" . $failures[0]->row() . ": " . implode(', ', $failures[0]->errors());
             return redirect()->back()->withErrors(['file' => $errorMsg]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => 'Terjadi kesalahan saat import: ' . $e->getMessage()]);
        }
    }
}