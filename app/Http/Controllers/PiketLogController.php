<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PiketLogController extends Controller
{
    public function piketLog(Request $request)
    {
        $userId = Auth::id();
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';

        if ($request->ajax()) {
            $absensi = AbsensiPiket::with(['user', 'user.JadwalPiket'])
                ->orderBy('id', 'desc');

            if (! $isAdmin) {
                $absensi->where('id_user', $userId);
            }

            $table = DataTables::of($absensi)
                ->addIndexColumn()
                ->addColumn('username', function ($row) {
                    return $row->user->username ?? 'Unknown';
                })
                ->addColumn('jobdesk', function ($row) {
                    return $row->user?->JadwalPiket?->jobdesk ?? '-';
                })
                ->addColumn('hari', function ($row) {
                    return $row->user?->JadwalPiket?->day ?? '-';
                })
                ->addColumn('tanggal', function ($row) {
                    return $row->created_at ? $row->created_at->format('d-m-Y') : '-';
                })
                ->addColumn('waktu', function ($row) {
                    return $row->created_at ? $row->created_at->format('H:i') : '-';
                })
                ->addColumn('status', function ($row) {
                    return $row->status;
                });

            return $table->toJson();
        }

        if ($isAdmin) {
            $totalAbsensi = AbsensiPiket::count();
            $totalHadir = AbsensiPiket::where('status', 'Hadir')->count();
        } else {
            $totalAbsensi = AbsensiPiket::where('id_user', $userId)->count();
            $totalHadir = AbsensiPiket::where('status', 'Hadir')
                ->where('id_user', $userId)->count();
        }

        $persenPiket = $totalAbsensi > 0 ? round(($totalHadir / $totalAbsensi) * 100) : 0;

        $pending = $isAdmin
            ? AbsensiPiket::where('status', 'Menunggu Konfirmasi')->count()
            : AbsensiPiket::where('status', 'Menunggu Konfirmasi')->where('id_user', $userId)->count();

        return view('piketLog', [
            'totalPiket' => $totalAbsensi,
            'totalHadir' => $totalHadir,
            'pending' => $pending,
            'persenPiket' => $persenPiket,
        ]);
    }
}
