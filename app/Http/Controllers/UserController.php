<?php

namespace App\Http\Controllers;

use App\Exports\PiketLogExport;
use App\Models\AbsensiPiket;
use App\Models\Jobdesk;
use App\Models\PayKas;
use App\Models\RiwayatPiket;
use App\Models\Room;
use App\Models\TotalKas;
use App\Models\TransaksiKasKeluar;
use App\Models\TransaksiKasMasuk;
use App\Models\User;
use App\Services\Midtrans\CreateSnapTokenService;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
            'firstName' => ['required', 'min:3', 'unique:ms_user,firstName'],
            'lastName' => ['required', 'min:3', 'unique:ms_user,lastName'],
            'email' => ['required', 'email:rfc', 'unique:ms_user,email'],
            'password' => ['required', 'min:8', 'max:20', 'confirmed', Password::min(8)->max(20)],
            'password_confirmation' => ['required'],
        ], [
            'firstName.required' => 'Nama awal wajib diisi!',
            'firstName.min' => 'Nama awal minimal 3 karakter',
            'firstName.unique' => 'Nama awal sudah terdaftar',
            'lastName.required' => 'Nama akhir wajib diisi!',
            'lastName.min' => 'Nama akhir minimal 3 karakter',
            'lastName.unique' => 'Nama akhir sudah terdaftar',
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
            'firstName' => $validate['firstName'],
            'lastName' => $validate['lastName'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'role' => 'siswa',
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

        $waktu = now()->startOfDay();
        $statusAbsen = AbsensiPiket::where('id_user', $user->id)
            ->whereDate('created_at', $waktu)
            ->first();

        if ($statusAbsen) {
            return back()->with('error', 'Anda sudah absen piket hari ini!');
        }

        if (! Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password yang anda masukkan tidak dikenali!');
        }

        $status = $request->has('checkPiket') ? 'Hadir' : 'Menunggu konfirmasi';

        $absensi = AbsensiPiket::create([
            'id_user' => $user->id,
            'status' => $status,
        ]);

        RiwayatPiket::create([
            'id_absensi_piket' => $absensi->id,
            'status_kehadiran' => $status === 'Hadir' ? 'hadir' : 'tanpa_keterangan',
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
        $absensiPending = AbsensiPiket::where('status', 'Menunggu konfirmasi')->get();

        $hadir = $absensiHadir->map(function ($item) {
            return [
                'id' => $item->id,
                'firstName' => $item->user->firstName ?? 'Unknown',
                'lastName' => $item->user->lastName ?? 'Unknown',
                'jobdesk' => $item->user?->JadwalPiket?->jobdesk ?? '-',
            ];
        });

        $pending = $absensiPending->map(function ($item) {
            return [
                'id' => $item->id,
                'firstName' => $item->user->firstName ?? 'Unknown',
                'lastName' => $item->user->lastName ?? 'Unknown',
                'jobdesk' => $item->user?->JadwalPiket?->jobdesk ?? '-',
            ];
        });

        $roomId = Auth::user()?->room_id;

        $siswa = User::query()
            ->when($roomId, fn ($query) => $query->where('room_id', $roomId))
            ->where('role', 'siswa')
            ->orderBy('firstName')
            ->get();

        $siswaIds = $siswa->pluck('id');
        $kasUserIds = $roomId
            ? User::where('room_id', $roomId)->pluck('id')
            : $siswaIds;

        $totalMasuk = (float) TransaksiKasMasuk::whereIn('id_user', $kasUserIds)->sum('nominal_masuk');
        $totalKeluar = (float) TransaksiKasKeluar::whereIn('id_user', $kasUserIds)->sum('nominal_keluar');

        $totalSiswa = $siswa->count();
        $siswaSudahBayar = TransaksiKasMasuk::whereIn('id_user', $siswaIds)
            ->where('created_at', '>=', now()->startOfWeek(Carbon::MONDAY))
            ->distinct('id_user')
            ->count('id_user');
        $siswaBelumBayar = max(0, $totalSiswa - $siswaSudahBayar);

        $hadirToday = AbsensiPiket::whereIn('id_user', $siswaIds)
            ->where('status', 'Hadir')
            ->whereDate('updated_at', now()->toDateString())
            ->distinct('id_user')
            ->count('id_user');

        $pendingToday = AbsensiPiket::whereIn('id_user', $siswaIds)
            ->where('status', 'Menunggu konfirmasi')
            ->whereDate('created_at', now()->toDateString())
            ->distinct('id_user')
            ->count('id_user');

        $totalAbsensi = $hadirToday;
        $totalHadir = max(0, $totalSiswa - $hadirToday - $pendingToday);

        return view('home', [
            'hadir' => $hadir,
            'pending' => $pending,
            'siswa' => $siswa,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'siswaSudahBayar' => $siswaSudahBayar,
            'siswaBelumBayar' => $siswaBelumBayar,
            'totalAbsensi' => $totalAbsensi,
            'totalHadir' => $totalHadir,
            'siswaSudahBayar' => $siswaSudahBayar,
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
            ->orderBy('firstName')
            ->orderBy('lastName')
            ->get();

        $jobdesks = Jobdesk::query()->orderBy('name')->get();

        return view('schedulePiket.piket', compact('siswa', 'jobdesks'));
    }

    public function piketData()
    {
        $absensi = AbsensiPiket::with(['user', 'user.JadwalPiket'])
            ->select('tr_absensi_piket.*');

        return DataTables::of($absensi)
            ->addIndexColumn()
            ->addColumn('username', function ($row) {
                return $row->user?->full_name ?? 'Unknown';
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

    public function confirmAttendance(string $id)
    {
        $absensi = AbsensiPiket::findOrFail($id);

        $absensi->update(['status' => 'Hadir']);

        RiwayatPiket::create([
            'id_absensi_piket' => $absensi->id,
            'status_kehadiran' => 'hadir',
            'tanggal_kehadiran' => now(),
        ]);

        return back()->with('success', 'Absensi berhasil dikonfirmasi hadir.');
    }

    public function markAbsent(string $id)
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

        $absensi = AbsensiPiket::findOrFail($id);

        $absensi->update(['status' => 'Tidak Hadir']);

        RiwayatPiket::create([
            'id_absensi_piket' => $absensi->id,
            'status_kehadiran' => 'alpa',
            'tanggal_kehadiran' => now(),
        ]);

        return back()->with('success', 'Absensi ditandai tidak hadir.');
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
            ->orderBy('firstName')
            ->orderBy('lastName')
            ->get();

        $totalKas = (float) (TotalKas::latest('id')->value('jumlah_total_kas') ?? 0);

        $siswaIds = $siswa->pluck('id');
        $kasUserIds = $roomId
            ? User::where('room_id', $roomId)->pluck('id')
            : $siswaIds;

        $totalMasuk = (float) TransaksiKasMasuk::whereIn('id_user', $kasUserIds)->sum('nominal_masuk');
        $totalKeluar = (float) TransaksiKasKeluar::whereIn('id_user', $kasUserIds)->sum('nominal_keluar');

        $totalSiswa = $siswa->count();
        $siswaSudahBayar = TransaksiKasMasuk::whereIn('id_user', $siswaIds)
            ->where('created_at', '>=', now()->startOfWeek(Carbon::MONDAY))
            ->distinct('id_user')
            ->count('id_user');
        $siswaBelumBayar = max(0, $totalSiswa - $siswaSudahBayar);

        $rekapMasuk = TransaksiKasMasuk::whereIn('id_user', $kasUserIds)
            ->selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan, SUM(nominal_masuk) as total')
            ->groupBy('tahun', 'bulan')
            ->get()
            ->keyBy(fn ($row) => $row->tahun.'-'.$row->bulan);

        $rekapKeluar = TransaksiKasKeluar::whereIn('id_user', $kasUserIds)
            ->selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan, SUM(nominal_keluar) as total')
            ->groupBy('tahun', 'bulan')
            ->get()
            ->keyBy(fn ($row) => $row->tahun.'-'.$row->bulan);

        $rekapBulanan = $rekapMasuk->keys()
            ->merge($rekapKeluar->keys())
            ->unique()
            ->sortDesc()
            ->map(function ($key) use ($rekapMasuk, $rekapKeluar) {
                [$tahun, $bulan] = explode('-', $key);
                $masuk = (float) ($rekapMasuk->get($key)->total ?? 0);
                $keluar = (float) ($rekapKeluar->get($key)->total ?? 0);

                return [
                    'label' => Carbon::create((int) $tahun, (int) $bulan, 1)->translatedFormat('F Y'),
                    'masuk' => $masuk,
                    'keluar' => $keluar,
                    'selisih' => $masuk - $keluar,
                ];
            })
            ->values();

        return view('kas', compact('siswa', 'totalKas', 'totalMasuk', 'totalKeluar', 'totalSiswa', 'siswaSudahBayar', 'siswaBelumBayar', 'rekapBulanan'));
    }

    public function payKas()
    {
        return view('payKas');
    }

    public function createSnapToken(Request $request)
    {
        try {
            $validated = $request->validate([
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $payKas = PayKas::create([
                'id_user' => Auth::id(),
                'price' => $validated['price'],
                'order_code' => 'ORDER-'.strtoupper(uniqid()),
                'status' => 'Pending',
                'payment_method' => 'QRIS',
            ]);

            $snapToken = (new CreateSnapTokenService($payKas))->getSnapToken();

            $payKas->update(['snap_code' => $snapToken]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_code' => $payKas->order_code,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function schedulePiket()
    {
        return view('schedulePiket');
    }
}
