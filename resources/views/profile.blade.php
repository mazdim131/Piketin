@extends('layouts.app')

@push('style')
    <style>
        .kartu-profil {
            max-width: 860px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
        }

        .sampul-profil {
            position: relative;
            height: 200px;
            background: #059669;
            overflow: hidden;
        }

        .gelombang-sampul {
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 60px;
            background: #ffffff;
            clip-path: ellipse(55% 100% at 50% 100%);
        }

        .kepala-profil {
            display: flex;
            align-items: flex-end;
            gap: 24px;
            padding: 0 32px 24px;
            margin-top: -72px;
            position: relative;
            z-index: 2;
            flex-wrap: wrap;
        }

        .avatar-profil {
            width: 132px;
            height: 132px;
            border-radius: 50%;
            background: #059669;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 52px;
            font-weight: 800;
            flex-shrink: 0;
            border: 6px solid #ffffff;
            position: relative;
        }

        .info-utama {
            flex: 1;
            min-width: 200px;
            padding-bottom: 6px;
        }

        .nama-profil {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .meta-profil {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 16px;
            margin-top: 10px;
            align-items: center;
        }

        .lencana-peran {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            background: transparent;
            color: #047857;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #a7f3d0;
        }

        .meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
        }

        .meta-item i {
            color: #10b981;
        }

        .form-keluar {
            margin-left: auto;
            align-self: center;
        }

        .tombol-keluar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 12px;
            border: 1px solid #fecaca;
            background: transparent;
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tombol-keluar i {
            font-size: 16px;
        }

        .statistik-profil {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: #f1f5f9;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 24px;
            background: #ffffff;
            transition: background 0.2s ease;
        }

        .stat-item:hover {
            background: #f8fafc;
        }

        .stat-ikon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-ikon-hijau {
            background: transparent;
            color: #059669;
        }

        .stat-ikon-biru {
            background: transparent;
            color: blue;
        }

        .stat-ikon-ungu {
            background: transparent;
            color: purple;
        }

        .stat-teks {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .stat-label {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-nilai {
            font-size: 14px;
            color: #0f172a;
            font-weight: 700;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badan-profil {
            padding: 32px;
        }

        .judul-bagian-bar {
            display: flex;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .judul-bagian {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }

        .subjudul-bagian {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 500;
        }

        .daftar-detail {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .baris-detail {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            transition: all 0.2s ease;
        }

        .baris-detail:hover {
            background: #ffffff;
            border-color: #d1fae5;
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.06);
            transform: translateY(-1px);
        }

        .ikon-detail {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: transparent;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .konten-detail {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .label-detail {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .nilai-detail {
            font-size: 15px;
            color: #0f172a;
            font-weight: 700;
            margin-top: 2px;
            word-break: break-word;
        }


        @media (max-width: 768px) {
            .kepala-profil {
                margin-top: -60px;
                padding: 0 20px 20px;
                gap: 16px;
            }

            .avatar-profil {
                width: 104px;
                height: 104px;
                font-size: 40px;
                border-width: 5px;
            }

            .nama-profil {
                font-size: 24px;
            }

            .form-keluar {
                margin-left: 0;
                width: 100%;
            }

            .tombol-keluar {
                width: 100%;
                justify-content: center;
            }

            .statistik-profil {
                grid-template-columns: 1fr;
            }

            .daftar-detail {
                grid-template-columns: 1fr;
            }

            .badan-profil {
                padding: 24px 20px;
            }
        }

        @media (max-width: 480px) {
            .sampul-profil {
                height: 160px;
            }

            .kepala-profil {
                margin-top: -52px;
            }

            .avatar-profil {
                width: 92px;
                height: 92px;
                font-size: 36px;
            }

            .meta-profil {
                gap: 8px 12px;
            }

            .stat-item {
                padding: 16px 20px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container py-5">
        <div class="kartu-profil">
            <div class="sampul-profil">
                <div class="pola-sampul"></div>
                <div class="gelombang-sampul"></div>
            </div>

            <div class="kepala-profil">
                <div class="avatar-profil">
                    @php($namaLengkap = trim(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?: ($user->username ?? 'S'))
                    <span>{{ strtoupper(substr($namaLengkap, 0, 1)) }}</span>
                    <span class="status-online" title="Aktif"></span>
                </div>

                <div class="info-utama">
                    <h1 class="nama-profil">{{ trim(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?: ($user->username ?? '-') }}</h1>
                    <div class="meta-profil">
                        <span class="lencana-peran">
                            <i class="bi bi-shield-check"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="form-keluar">
                    @csrf
                    <button type="submit" class="tombol-keluar">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>

            <div class="statistik-profil">
                <div class="stat-item">
                    <div class="stat-ikon stat-ikon-hijau">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="stat-teks">
                        <span class="stat-label">NIS</span>
                        <span class="stat-nilai">{{ $user->nis }}</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-ikon stat-ikon-biru">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="stat-teks">
                        <span class="stat-label">Email</span>
                        <span class="stat-nilai">{{ $user->email }}</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-ikon stat-ikon-ungu">
                        <i class="bi bi-key"></i>
                    </div>
                    <div class="stat-teks">
                        <span class="stat-label">Room Token</span>
                        <span class="stat-nilai">{{ $user->room_id }}</span>
                    </div>
                </div>
            </div>

            <div class="badan-profil">
                <div class="judul-bagian-bar">
                    <h2 class="judul-bagian">Detail Akun</h2>
                    <span class="subjudul-bagian">Informasi pribadi kamu</span>
                </div>

                <div class="daftar-detail">
                    <div class="baris-detail">
                        <div class="ikon-detail"><i class="bi bi-person"></i></div>
                        <div class="konten-detail">
                            <span class="label-detail">Nama Lengkap</span>
                            <span class="nilai-detail">{{ trim(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?: ($user->username ?? '-') }}</span>
                        </div>
                    </div>
                    <div class="baris-detail">
                        <div class="ikon-detail"><i class="bi bi-envelope"></i></div>
                        <div class="konten-detail">
                            <span class="label-detail">Alamat Email</span>
                            <span class="nilai-detail">{{ $user->email }}</span>
                        </div>
                    </div>
                    <div class="baris-detail">
                        <div class="ikon-detail"><i class="bi bi-card-text"></i></div>
                        <div class="konten-detail">
                            <span class="label-detail">NIS</span>
                            <span class="nilai-detail">{{ $user->nis }}</span>
                        </div>
                    </div>
                    <div class="baris-detail">
                        <div class="ikon-detail"><i class="bi bi-shield"></i></div>
                        <div class="konten-detail">
                            <span class="label-detail">Peran</span>
                            <span class="nilai-detail">{{ ucfirst($user->role) }}</span>
                        </div>
                    </div>
                    <div class="baris-detail">
                        <div class="ikon-detail"><i class="bi bi-door-open"></i></div>
                        <div class="konten-detail">
                            <span class="label-detail">Room Token</span>
                            <span class="nilai-detail">{{ $user->room_id }}</span>
                        </div>
                    </div>
                    <div class="baris-detail">
                        <div class="ikon-detail"><i class="bi bi-calendar-check"></i></div>
                        <div class="konten-detail">
                            <span class="label-detail">Bergabung</span>
                            <span class="nilai-detail">{{ $user->created_at?->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
