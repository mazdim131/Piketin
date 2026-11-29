@extends('layouts.app')

@push('style')
    <style>
        .halaman-tentang {
            position: relative;
        }

        .judul-tentang {
            font-weight: 500;
            font-size: clamp(64px, 14vw, 150px);
            line-height: 0.95;
            letter-spacing: -4px;
            color: #0f172a;
            margin: 0;
        }

        .tagline-tentang {
            margin-top: 130px;
            color: #475569;
            font-size: 18px;
            line-height: 1.6;
            max-width: 420px;
        }

        .kotak-hijau-tentang {
            background: linear-gradient(135deg, #059669 0%, #10b981 60%, #34d399 100%);
            border-radius: 24px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            color: #ffffff;
        }

        .kotak-hijau-tentang::before {
            content: "";
            position: absolute;
            top: -30%;
            right: -5%;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            pointer-events: none;
        }

        .kartu-tentang {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .kartu-tentang:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
            border-color: #d1fae5;
        }

        .ikon-fitur-tentang {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: transparent;
            color: #059669;
            flex-shrink: 0;
        }

        .judul-bagian-tentang {
            position: relative;
            display: inline-block;
            margin-bottom: 8px;
        }

        .judul-bagian-tentang::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 48px;
            height: 4px;
            border-radius: 2px;
            background: linear-gradient(90deg, #059669, #34d399);
        }

        .mascot-tentang {
            filter: drop-shadow(0 12px 24px rgba(0, 0, 0, 0.15));
            transition: transform 0.4s ease;
        }

        .kotak-hijau-tentang:hover .mascot-tentang {
            transform: scale(1.05) translateY(-4px);
        }

        @media (max-width: 768px) {
            .judul-tentang {
                font-size: 72px;
                letter-spacing: -2px;
            }

            .tagline-tentang {
                margin-top: 24px;
                font-size: 16px;
            }

            .kotak-hijau-tentang {
                padding: 28px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container py-4 halaman-tentang">

        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-4 mb-5">
            <div>
                <h1 class="judul-tentang">PIKETIN</h1>
            </div>

            <div class="tagline-tentang">
                <p class="mb-0">Solusi cerdas pendataan piket kelas<br>hadir untuk efisiensi waktu dan keakuratan data
                    absensi.</p>
            </div>
        </div>

        <div class="kotak-hijau-tentang mb-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-7">
                    <h2 class="fw-bold mb-2">Tentang PIKETIN</h2>
                    <p class="mb-0 opacity-90">PIKETIN adalah aplikasi pendataan piket kelas yang membantu siswa dan guru
                        dalam mengelola jadwal, riwayat, dan absensi piket secara terstruktur. Dengan tampilan yang
                        sederhana dan fitur yang lengkap, proses piket menjadi lebih tertib, transparan, dan mudah dipantau.
                    </p>
                </div>
                <div class="d-flex col-12 col-lg-5 justify-content-end ms-auto text-lg-end">
                    <img src="{{ asset('images/Piketin_maskot1.png') }}" alt="Maskot PIKETIN" class="mascot-tentang"
                        style="height: 140px;">
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h3 class="judul-bagian-tentang fw-bold text-dark">Fitur Utama</h3>
            <p class="text-muted mb-4">Berbagai fitur yang dirancang untuk mendukung kegiatan piket kelas.</p>
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kartu-tentang h-100 d-flex gap-3">
                        <div class="ikon-fitur-tentang"><i class="bi bi-clipboard-check"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 mt-2">Pendataan Piket</h5>
                            <p class="text-muted small mb-0">Catat tugas piket setiap siswa dengan rapi dan terstruktur.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kartu-tentang h-100 d-flex gap-3">
                        <div class="ikon-fitur-tentang"><i class="bi bi-hourglass-split"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 mt-2">Riwayat Piket</h5>
                            <p class="text-muted small mb-0">Rekap riwayat piket semua siswa untuk pemantauan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kartu-tentang h-100 d-flex gap-3">
                        <div class="ikon-fitur-tentang"><i class="bi bi-piggy-bank"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 mt-2">Kas Kelas</h5>
                            <p class="text-muted small mb-0">Kelola pemasukan dan pengeluaran uang kas kelas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kartu-tentang h-100 d-flex gap-3">
                        <div class="ikon-fitur-tentang"><i class="bi bi-exclamation-circle"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 mt-2">Peringatan</h5>
                            <p class="text-muted small mb-0">Pantau siswa yang tidak hadir piket.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kartu-tentang h-100 d-flex gap-3">
                        <div class="ikon-fitur-tentang"><i class="bi bi-calendar-event"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 mt-2">Jadwal Piket</h5>
                            <p class="text-muted small mb-0">Lihat jadwal piket kelas setiap hari.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kartu-tentang h-100 d-flex gap-3">
                        <div class="ikon-fitur-tentang"><i class="bi bi-people"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 mt-2">Manajemen Siswa</h5>
                            <p class="text-muted small mb-0">Kelola data siswa dan peran dalam kelas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="kotak-hijau-tentang">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-8">
                    <h2 class="fw-bold mb-2 mt-2">Mulai gunakan PIKETIN</h2>
                    <p class="mb-0 opacity-90">Tingkatkan kedisiplinan dan kerapian piket kelas dengan PIKETIN. Login
                        sekarang untuk mulai mencatat kegiatan piket harian.</p>
                </div>
                <div class="d-flex col-12 col-lg-4 justify-content-end ms-auto text-lg-end">
                    <img src="{{ asset('images/Piketin_maskot2.png') }}" alt="Maskot PIKETIN" class="mascot-tentang"
                        style="height: 120px;">
                </div>
            </div>
        </div>
    </div>
@endsection
