<?php

namespace App\Http\Controllers;

use App\Exports\TransaksiKasExport;
use App\Models\TotalKas;
use App\Models\TransaksiKasKeluar;
use App\Models\TransaksiKasMasuk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CashClassController extends Controller
{
    public function pemasukan(Request $request)
    {
        $validated = $request->validate([
            'id_user' => ['required', 'exists:ms_user,id'],
            'note' => ['nullable', 'string'],
            'priceIn' => ['required', 'numeric', 'min:0.01'],
        ]);

        $siswa = User::findOrFail($validated['id_user']);

        abort_unless($siswa->role === 'siswa', 403);
        abort_unless(Auth::user()?->room_id === $siswa->room_id, 403);

        DB::transaction(function () use ($siswa, $validated) {
            $trx = TransaksiKasMasuk::create([
                'id_user' => $siswa->id,
                'nominal_masuk' => $validated['priceIn'],
                'note' => $validated['note'],
            ]);

            $lastTotal = (float) (TotalKas::lockForUpdate()->latest('id')->value('jumlah_total_kas') ?? 0);

            TotalKas::create([
                'id_transaksi_masuk' => $trx->id,
                'jumlah_total_kas' => $lastTotal + (float) $validated['priceIn'],
            ]);
        });

        return redirect()
            ->route('kas')
            ->with('success', 'Pemasukan kas berhasil disimpan.');
    }

    public function pengeluaran(Request $request)
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string'],
            'priceOut' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $saldo = (float) (TotalKas::lockForUpdate()->latest('id')->value('jumlah_total_kas') ?? 0);

            if ((float) $validated['priceOut'] > $saldo) {
                throw ValidationException::withMessages([
                    'priceOut' => ['Nominal pengeluaran tidak boleh melebihi saldo kas yang tersedia.'],
                ]);
            }

            $trx = TransaksiKasKeluar::create([
                'id_user' => Auth::id(),
                'nominal_keluar' => $validated['priceOut'],
                'note' => $validated['note'],
            ]);

            TotalKas::create([
                'id_transaksi_keluar' => $trx->id,
                'jumlah_total_kas' => $saldo - (float) $validated['priceOut'],
            ]);
        });

        return redirect()
            ->route('kas')
            ->with('success', 'Pengeluaran kas berhasil disimpan.');
    }

    public function totalKas(Request $request)
    {
        $masukQuery = TransaksiKasMasuk::with('user');
        $keluarQuery = TransaksiKasKeluar::with('user');

        $masuk = $masukQuery->get()->map(function ($item) {
            $item->jenis = 'masuk';

            return $item;
        });
        $keluar = $keluarQuery->get()->map(function ($item) {
            $item->jenis = 'keluar';

            return $item;
        });

        $gabung = $masuk->concat($keluar)->sortByDesc('created_at')->values();

        return DataTables::collection($gabung)
            ->addIndexColumn()
            ->addColumn('created_at', function ($row) {
                return $row->created_at;
            })
            ->addColumn('username', function ($row) {
                return $row->user?->full_name ?? '-';
            })
            ->addColumn('note', function ($row) {
                return $row->note ?? '-';
            })
            ->editColumn('id_transaksi_masuk', function ($row) {
                if ($row->jenis !== 'masuk') {
                    return '-';
                }

                return '+ Rp '.number_format((float) $row->nominal_masuk, 0, ',', '.');
            })
            ->editColumn('id_transaksi_keluar', function ($row) {
                if ($row->jenis !== 'keluar') {
                    return '-';
                }

                return '- Rp '.number_format((float) $row->nominal_keluar, 0, ',', '.');
            })
            ->editColumn('jumlah_total_kas', function ($row) {
                $totalKas = $row->TotalKas->first();

                if (! $totalKas) {
                    return '-';
                }

                return 'Rp '.number_format((float) $totalKas->jumlah_total_kas, 0, ',', '.');
            })
            ->rawColumns([])
            ->toJson();
    }

    public function export()
    {
        $file_name = 'Data Kas CICURUG4'.'.xlsx';

        return Excel::download(new TransaksiKasExport, $file_name);
    }
}
