<?php

namespace App\Http\Controllers;

use App\Exports\PiketLogExport;
use App\Models\AbsensiPiket;
use App\Models\Peringatan;
use App\Models\RiwayatPiket;
use App\Models\Room;
use App\Models\TotalKas;
use App\Models\TransaksiKasKeluar;
use App\Models\TransaksiKasMasuk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $validate = $request->validate([
            'nis' => ['required'],
            'username' => ['required', 'min:3', 'unique:ms_user,username'],
            'email' => ['required', 'email:rfc', 'unique:ms_user,email'],
            'password' => ['required', 'min:8', 'max:20', 'confirmed', Password::min(8)->max(20)],
            'password_confirmation' => ['required'],
        ], [
            'username.required' => 'Username wajib diisi!',
            'username.min' => 'Username minimal 3 karakter',
            'username.unique' => 'Username sudah terdaftar',
            'email.required' => 'Email wajib diisi!',
            'email.unique' => 'Email yang diinput sudah terdaftar',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 8 karakter',
            'password.max' => 'Password maximal 20 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'nis.required' => 'Nis wajib diisi!',
        ]);

        $createAccount = User::create([
            'nis' => $validate['nis'],
            'username' => $validate['username'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'role' => 'siswa',
            'id_kelas' => null,
            'id_jadwal_piket' => null,
        ]);

        return redirect()->route('login')->with('success', 'Berhasil membuat akun! Silahkan login.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'token' => ['required'],
            [
                'email.required' => 'Email wajib diisi!',
                'password.required' => 'Password wajib diisi!',
                'token.required' => 'Token room wajib diisi!',
            ],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $room = Room::where('token', strtoupper($credentials['token']))
                ->where('is_active', true)
                ->first();

            if (! $room) {
                Auth::logout();

                return back()->withErrors([
                    'token' => 'Token room tidak valid atau room tidak aktif.',
                ])->onlyInput('email');
            }

            $user = User::find(Auth::id());
            if ($user) {
                $user->update(['room_id' => $room->id]);
            }

            return redirect()
                ->route('home', $room)
                ->cookie('last_room_token', $room->token, 60 * 24 * 30)
                ->with('success', 'Login Berhasil! Selamat Datang');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }

    public function attendance(Request $request)
    {
        $user = Auth::user();

        if (! Auth::check()) {
            return back()->with('error', 'Anda harus login terlebih dahulu!');
        }

        $today = now()->startOfDay();
        $existing = AbsensiPiket::where('id_user', $user->id)
            ->whereDate('created_at', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah absen piket hari ini!');
        }

        if (! Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password yang anda masukkan tidak dikenali!');
        }

        $status = $request->has('checkPiket') ? 'Hadir' : 'Menunggu Konfirmasi';

        $absensi = AbsensiPiket::create([
            'id_user' => $user->id,
            'status' => $status,
        ]);

        RiwayatPiket::create([
            'id_absensi_piket' => $absensi->id,
            'status_kehadiran' => 'hadir',
            'tanggal_kehadiran' => now(),
        ]);

        $message = $status === 'Menunggu Konfirmasi'
            ? 'Absensi dikirim, menunggu konfirmasi admin!'
            : 'Absensi berhasil!';

        return back()->with('success', $message);
    }

    // function halaman
    public function home()
    {
        $absensiHadir = AbsensiPiket::where('status', 'Hadir')->get();
        $absensiPending = AbsensiPiket::where('status', 'Menunggu Konfirmasi')->get();

        $hadir = $absensiHadir->map(function ($item) {
            return [
                'id' => $item->id,
                'username' => $item->user->username ?? 'Unknown',
                'jobdesk' => $item->user?->JadwalPiket?->jobdesk ?? '-',
            ];
        });

        $pending = $absensiPending->map(function ($item) {
            return [
                'id' => $item->id,
                'username' => $item->user->username ?? 'Unknown',
                'jobdesk' => $item->user?->JadwalPiket?->jobdesk ?? '-',
            ];
        });

        $roomId = Auth::user()?->room_id;

        $siswa = User::query()
            ->when($roomId, fn ($query) => $query->where('room_id', $roomId))
            ->where('role', 'siswa')
            ->orderBy('username')
            ->get();

        $totalMasuk = (float) TransaksiKasMasuk::sum('nominal_masuk');
        $totalKeluar = (float) TransaksiKasKeluar::sum('nominal_keluar');

        $totalSiswa = $siswa->count();
        $siswaSudahBayar = TransaksiKasMasuk::whereIn('id_user', $siswa->pluck('id'))
            ->where('created_at', '>=', now()->subDays(7))
            ->distinct('id_user')
            ->count('id_user');
        $siswaBelumBayar = max(0, $totalSiswa - $siswaSudahBayar);

        return view('home', [
            'hadir' => $hadir,
            'pending' => $pending,
            'siswa' => $siswa,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'siswaBelumBayar' => $siswaBelumBayar,
        ]);
    }

    public function absentStudents()
    {
        return $this->home();
    }

    public function about()
    {
        return view('about');
    }

    public function set_job()
    {
        $roomId = Auth::user()?->room_id;

        $siswa = User::query()
            ->when($roomId, fn ($query) => $query->where('room_id', $roomId))
            ->where('role', 'siswa')
            ->orderBy('username')
            ->get();

        return view('schedulePiket.piket', compact('siswa'));
    }

    public function piketData()
    {
        $absensi = AbsensiPiket::with(['user', 'user.JadwalPiket'])
            ->select('tr_absensi_piket.*');

        return DataTables::of($absensi)
            ->addIndexColumn()
            ->addColumn('username', function ($row) {
                return $row->user->username ?? 'Unknown';
            })
            ->addColumn('hari', function ($row) {
                return $row->user->JadwalPiket->day ?? '-';
            })
            ->addColumn('tanggal', function ($row) {
                return $row->created_at ? $row->created_at->format('d-m-Y H:i') : '-';
            })
            ->addColumn('status', function ($row) {
                return $row->status;
            })
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-sm btn-primary" onclick="viewDetail('.$row->id.')">Detail</button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function confirmation()
    {
        $pending = AbsensiPiket::where('status', 'Menunggu Konfirmasi')
            ->with(['user', 'user.JadwalPiket'])
            ->get();

        return view('home', [
            'pending' => $pending,
        ]);
    }

    public function confirmAttendance(string $id)
    {
        $absensi = AbsensiPiket::findOrFail($id);

        // abort_unless($absensi->status === 'Menunggu Konfirmasi', 403);

        $absensi->update(['status' => 'Hadir']);

        RiwayatPiket::create([
            'id_absensi_piket' => $absensi->id,
            'status_kehadiran' => 'Menunggu Konfirmasi',
            'tanggal_kehadiran' => now(),
        ]);

        return back()->with('success', 'Absensi berhasil dikonfirmasi.');
    }

    public function createExcel()
    {
        $file_name = 'Data Absensi Piket CICURUG 4'.'.xlsx';

        return Excel::download(new PiketLogExport, $file_name);
    }

    public function kas()
    {
        $roomId = Auth::user()?->room_id;

        $siswa = User::query()
            ->when($roomId, fn ($query) => $query->where('room_id', $roomId))
            ->where('role', 'siswa')
            ->orderBy('username')
            ->get();

        $totalKas = (float) (TotalKas::latest('id')->value('jumlah_total_kas') ?? 0);
        $totalMasuk = (float) TransaksiKasMasuk::sum('nominal_masuk');
        $totalKeluar = (float) TransaksiKasKeluar::sum('nominal_keluar');

        $totalSiswa = $siswa->count();
        $siswaSudahBayar = TransaksiKasMasuk::whereIn('id_user', $siswa->pluck('id'))
            ->where('created_at', '>=', now()->subDays(7))
            ->distinct('id_user')
            ->count('id_user');
        $siswaBelumBayar = max(0, $totalSiswa - $siswaSudahBayar);

        return view('kas', compact('siswa', 'totalKas', 'totalMasuk', 'totalKeluar', 'totalSiswa', 'siswaSudahBayar', 'siswaBelumBayar'));
    }

    public function historyKas()
    {
        return view('historyKas');
    }

    public function warningLog(Request $request)
    {
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
        $roomId = Auth::user()?->room_id;

        if ($request->ajax()) {
            $query = Peringatan::with(['user', 'jadwalPiket'])
                ->orderBy('periode_minggu', 'desc')
                ->orderBy('id', 'desc');

            if (! $isAdmin) {
                $query->where('id_user', Auth::id());
            } elseif ($roomId) {
                $query->whereHas('user', fn ($q) => $q->where('room_id', $roomId));
            }

            if ($request->filled('status')) {
                $query->where('status_peringatan', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('username', fn ($row) => $row->user->username ?? '-')
                ->addColumn('jadwal', fn ($row) => ($row->jadwalPiket?->day ?? '-').' / '.($row->jadwalPiket?->jobdesk ?? '-'))
                ->addColumn('periode', fn ($row) => $row->periode_minggu ? $row->periode_minggu->format('d-m-Y') : ($row->tanggal_peringatan?->format('d-m-Y') ?? '-'))
                ->addColumn('status', fn ($row) => $row->status_peringatan)
                ->addColumn('action', function ($row) {
                    if ($row->status_peringatan === 'belum_dibaca') {
                        return '<form action="'.route('warning.read', $row->id).'" method="POST" class="d-inline">
                            '.csrf_field().method_field('PATCH').'
                            <button type="submit" class="btn btn-sm btn-success">Tandai Dibaca</button>
                        </form>';
                    }

                    return '<span class="badge bg-secondary">Dibaca</span>';
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        $baseQuery = Peringatan::query();
        if (! $isAdmin) {
            $baseQuery->where('id_user', Auth::id());
        } elseif ($roomId) {
            $baseQuery->whereHas('user', fn ($q) => $q->where('room_id', $roomId));
        }

        $total = (clone $baseQuery)->count();
        $belumDibaca = (clone $baseQuery)->where('status_peringatan', 'belum_dibaca')->count();
        $sudahDibaca = (clone $baseQuery)->where('status_peringatan', 'dibaca')->count();

        return view('warningLog', compact('total', 'belumDibaca', 'sudahDibaca', 'isAdmin'));
    }

    public function readWarning(int $id)
    {
        $peringatan = Peringatan::findOrFail($id);

        // siswa hanya boleh menandai miliknya
        if (Auth::user()->role !== 'admin' && $peringatan->id_user !== Auth::id()) {
            abort(403);
        }

        $peringatan->update(['status_peringatan' => 'dibaca']);

        return back()->with('success', 'Peringatan ditandai sudah dibaca.');
    }

    public function evaluateWarnings()
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

        Artisan::call('piket:evaluate-warnings', [
            '--room' => Auth::user()?->room_id,
        ]);

        return back()->with('success', 'Evaluasi peringatan mingguan selesai dijalankan.');
    }

    public function payKas()
    {
        return view('payKas');
    }

    public function schedulePiket()
    {
        return view('schedulePiket');
    }
}
