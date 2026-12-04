<?php

namespace App\Http\Controllers;

use App\Models\Peringatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class WarningController extends Controller
{
    public function warningLog(Request $request)
    {
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
        $roomId = Auth::user()?->room_id;

        if ($request->ajax()) {
            $query = Peringatan::query()
                ->with(['user', 'jadwalPiket'])
                ->orderByDesc('periode_minggu')
                ->orderByDesc('id');

            if (! $isAdmin) {
                $query->where('id_user', Auth::id());
            } elseif ($roomId) {
                $query->whereHas('user', fn ($q) => $q->where('room_id', $roomId));
            }

            if ($request->filled('status')) {
                $query->where('status_peringatan', $request->string('status'));
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('username', fn ($row) => $row->user?->full_name ?? '-')
                ->addColumn('jadwal', fn ($row) => ($row->jadwalPiket?->day ?? '-').' / '.($row->jadwalPiket?->jobdesk ?? '-'))
                ->addColumn('periode', fn ($row) => $row->periode_minggu?->format('d-m-Y') ?? $row->tanggal_peringatan?->format('d-m-Y') ?? '-')
                ->addColumn('status', fn ($row) => $row->status_peringatan)
                ->addColumn('action', function ($row) {
                    if ($row->status_peringatan === 'Belum Lunas') {
                        return '<form action="'.route('warning.read', $row->id).'" method="POST" class="d-inline">'
                            .csrf_field().method_field('PATCH')
                            // @csrf
                            // @method('PATCH')
                            .'<button type="submit" class="btn btn-sm btn-danger">Tandai Lunas</button></form>';
                    }

                    return '<span class="badge bg-secondary">Sudah Lunas</span>';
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

        $total = $baseQuery->count();
        $belumLunas = $baseQuery->where('status_peringatan', 'Belum Lunas')->count();
        $lunas = $baseQuery->where('status_peringatan', 'Lunas')->count();

        return view('warningLog', compact('total', 'belumLunas', 'lunas', 'isAdmin'));
    }

    public function read(int $id)
    {
        $peringatan = Peringatan::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $peringatan->id_user !== Auth::id()) {
            abort(403);
        }

        $peringatan->update(['status_peringatan' => 'Lunas']);

        return back()->with('success', 'Peringatan ditandai lunas.');
    }

    public function evaluate()
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

        Artisan::call('piket:evaluate-warnings', [
            '--room' => Auth::user()?->room_id,
        ]);

        return back()->with('success', 'Evaluasi peringatan mingguan selesai dijalankan.');
    }
}
