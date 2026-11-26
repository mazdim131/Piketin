<?php

namespace App\Console\Commands;

use App\Models\AbsensiPiket;
use App\Models\Peringatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class EvaluatePiketWarnings extends Command
{
    protected $signature = 'piket:evaluate-warnings {--room= : Batasi evaluasi pada room tertentu}';

    protected $description = 'Buat peringatan bagi siswa yang tidak memiliki absensi piket sama sekali pada minggu lalu.';

    public function handle(): int
    {
        $currentWeekMonday = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $previousMonday = $currentWeekMonday->copy()->subWeek();
        $previousFriday = $previousMonday->copy()->addDays(4);

        $room = $this->option('room');

        $siswa = User::query()
            ->where('role', 'siswa')
            ->whereNotNull('id_jadwal_piket')
            ->when($room, fn ($q) => $q->where('room_id', $room))
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($siswa as $user) {
            $hasAbsensi = AbsensiPiket::where('id_user', $user->id)
                ->whereBetween('created_at', [
                    $previousMonday->copy()->startOfDay(),
                    $previousFriday->copy()->endOfDay(),
                ])
                ->exists();

            if ($hasAbsensi) {
                $skipped++;

                continue;
            }

            $exists = Peringatan::where('id_user', $user->id)
                ->where('periode_minggu', $previousMonday->toDateString())
                ->exists();

            if ($exists) {
                $skipped++;

                continue;
            }

            Peringatan::create([
                'id_user' => $user->id,
                'id_jadwal_piket' => $user->id_jadwal_piket,
                'status_peringatan' => 'belum_dibaca',
                'tanggal_peringatan' => $previousFriday->copy()->endOfDay(),
                'periode_minggu' => $previousMonday->toDateString(),
            ]);

            $created++;
        }

        $this->info("Evaluasi selesai. Peringatan dibuat: {$created}, dilewati: {$skipped}.");

        return self::SUCCESS;
    }
}
