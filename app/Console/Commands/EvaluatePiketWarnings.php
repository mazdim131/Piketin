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

    protected $description = 'Buat peringatan bagi siswa yang tidak hadir piket pada hari jadwalnya di minggu lalu.';

    public function handle(): int
    {
        $dayOffsets = [
            'Senin' => 0,
            'Selasa' => 1,
            'Rabu' => 2,
            'Kamis' => 3,
            'Jumat' => 4,
        ];

        $previousMonday = Carbon::now()->startOfWeek(Carbon::MONDAY)->subWeek();

        $room = $this->option('room');

        $siswa = User::query()
            ->with('JadwalPiket')
            ->where('role', 'siswa')
            ->whereNotNull('id_jadwal_piket')
            ->when($room, fn ($q) => $q->where('room_id', $room))
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($siswa as $user) {
            $day = $user->JadwalPiket?->day;

            if (! isset($dayOffsets[$day])) {
                $skipped++;

                continue;
            }

            $targetDate = $previousMonday->copy()->addDays($dayOffsets[$day]);

            $hasHadir = AbsensiPiket::where('id_user', $user->id)
                ->where('status', 'Hadir')
                ->whereDate('created_at', $targetDate->toDateString())
                ->exists();

            if ($hasHadir) {
                $skipped++;

                continue;
            }

            $exists = Peringatan::where('id_user', $user->id)
                ->whereDate('periode_minggu', $previousMonday->toDateString())
                ->exists();

            if ($exists) {
                $skipped++;

                continue;
            }

            Peringatan::create([
                'id_user' => $user->id,
                'id_jadwal_piket' => $user->id_jadwal_piket,
                'status_peringatan' => 'Belum Lunas',
                'tanggal_peringatan' => $targetDate->copy()->endOfDay(),
                'periode_minggu' => $previousMonday->toDateString(),
            ]);

            $created++;
        }

        $this->info("Evaluasi selesai. Peringatan dibuat: {$created}, dilewati: {$skipped}.");

        return self::SUCCESS;
    }
}
