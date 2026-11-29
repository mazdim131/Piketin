@extends('layouts.app')

@push('style')
    <style>
        .piket-stat-card,
        .piket-stat-card * {
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .piket-stat-card {
            width: 100%;
            max-width: 520px;
            min-height: 246px;
            padding: 24px;
            background-color: #f2f8fe;
            border: 1px solid #e0eefc;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }

        .piket-stat-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .piket-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 9999px;
            background-color: #f59e0b;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .piket-stat-title {
            margin: 0;
            color: #111827;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
        }

        .piket-stat-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .piket-stat-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .piket-stat-value {
            color: #111827;
            font-size: 64px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.02em;
        }

        .piket-stat-subtitle {
            color: #6b7280;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.4;
        }

        .piket-stat-illustration {
            width: 112px;
            height: 112px;
            border-radius: 14px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .piket-progress-track {
            width: 100%;
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 9999px;
            overflow: hidden;
        }

        .piket-progress-fill {
            height: 100%;
            background-color: #0caa6e;
            border-radius: 9999px;
            transition: width 0.35s ease;
        }

        @media (max-width: 480px) {
            .piket-stat-card {
                padding: 18px;
                border-radius: 16px;
            }

            .piket-stat-value {
                font-size: 48px;
            }

            .piket-stat-illustration {
                width: 84px;
                height: 84px;
            }
        }
    </style>
@endpush

@push('style')
    <style>
        .card-table {
            border: 1px solid silver;
        }

        #piket-log-table_wrapper .dataTables_length,
        #piket-log-table_wrapper .dataTables_filter {
            margin-bottom: 14px;
            font-size: 13.5px;
            color: #4b5563;
        }

        #piket-log-table_wrapper .dataTables_filter {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        #piket-log-table_wrapper .dataTables_length select,
        #piket-log-table_wrapper .dataTables_filter input[type="search"] {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 13px;
            color: #1f2937;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #piket-log-table_wrapper .dataTables_length select:focus,
        #piket-log-table_wrapper .dataTables_filter input[type="search"]:focus {
            border-color: #4ac36b;
            box-shadow: 0 0 0 3px rgba(74, 195, 107, 0.18);
        }

        #piket-log-table_wrapper .dataTables_info {
            margin-top: 14px;
            font-size: 13px;
            color: #6b7280;
            padding-top: 0 !important;
        }

        #piket-log-table_wrapper .dataTables_paginate {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            padding-top: 0 !important;
        }

        #piket-log-table_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            margin: 0 !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            color: #374151 !important;
            font-size: 13px;
            text-decoration: none !important;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        #piket-log-table_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            border-color: #4ac36b !important;
            color: #1f2937 !important;
            background: #eefbf2 !important;
        }

        #piket-log-table_wrapper .dataTables_paginate .paginate_button.current,
        #piket-log-table_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #4ac36b !important;
            border-color: #4ac36b !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        #piket-log-table_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.45;
            cursor: not-allowed !important;
        }

        .piket-table-wrapper {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
        }

        #piket-log-table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse;
            border-spacing: 0;
        }

        #piket-log-table.dataTable thead th {
            background-color: #4ac36b;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 14px 20px;
            border: none !important;
            text-align: left;
        }

        #piket-log-table.dataTable thead th:first-child {
            border-top-left-radius: 12px;
            text-align: center;
            width: 70px;
        }

        #piket-log-table.dataTable thead th:last-child {
            border-top-right-radius: 12px;
        }

        #piket-log-table.dataTable tbody td {
            padding: 14px 20px;
            font-size: 13.5px;
            color: #374151;
            border-top: 1px solid #f1f5f9;
            border-bottom: none !important;
            vertical-align: middle;
        }

        #piket-log-table.dataTable tbody td:first-child {
            text-align: center;
            font-weight: 700;
            color: #1f2937;
        }

        #piket-log-table.dataTable tbody tr:nth-child(even) td {
            background-color: #f4f5f7;
        }

        #piket-log-table.dataTable tbody tr:nth-child(odd) td {
            background-color: #ffffff;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-5">

        <div class="row g-4">
            <div class="col-12 col-md-6 col-xl-4">
                <div class="piket-stat-card">
                <div class="piket-stat-header">
                    <div class="piket-stat-icon bg-primary" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-clipboard-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M10 1.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5zm-5 0A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5v1A1.5 1.5 0 0 1 9.5 4h-3A1.5 1.5 0 0 1 5 2.5zm-2 0h1v1A2.5 2.5 0 0 0 6.5 5h3A2.5 2.5 0 0 0 12 2.5v-1h1a2 2 0 0 1 2 2V14a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V3.5a2 2 0 0 1 2-2" />
                        </svg>
                    </div>
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <h3 class="piket-stat-title">Total Piket</h3>
                    @else
                        <h3 class="piket-stat-title">Total Piket Dikerjakan</h3>
                    @endif
                </div>

                <div class="piket-stat-body">
                    <div class="piket-stat-content">
                        <div class="piket-stat-value">{{ $totalPiket ?? 42 }}</div>
                        <div class="piket-stat-subtitle">Data real live</div>
                    </div>

                    <img class="piket-stat-illustration" src="{{ asset('images/Piketin_maskot3.png') }}"
                        alt="Ilustrasi piket">
                </div>
            </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
            <div class="piket-stat-card">
                <div class="piket-stat-header">
                    <div class="piket-stat-icon bg-success" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                            <path
                                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                        </svg>
                    </div>
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <h3 class="piket-stat-title">Status Hadir</h3>
                    @else
                        <h3 class="piket-stat-title">Terbaca Hadir</h3>
                    @endif
                </div>

                <div class="piket-stat-body">
                    <div class="piket-stat-content">
                        <div class="piket-stat-value">{{ $totalHadir }}</div>
                        <div class="piket-stat-subtitle">Data real live</div>
                    </div>

                    <img class="piket-stat-illustration" src="{{ asset('images/Piketin_maskot3.png') }}"
                        alt="Ilustrasi piket">
                </div>
            </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
            <div class="piket-stat-card">
                <div class="piket-stat-header">
                    <div class="piket-stat-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-hourglass-split" viewBox="0 0 16 16">
                            <path
                                d="M2.5 15a.5.5 0 1 1 0-1h1v-1a4.5 4.5 0 0 1 2.557-4.06c.29-.139.443-.377.443-.59v-.7c0-.213-.154-.451-.443-.59A4.5 4.5 0 0 1 3.5 3V2h-1a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-1v1a4.5 4.5 0 0 1-2.557 4.06c-.29.139-.443.377-.443.59v.7c0 .213.154.451.443.59A4.5 4.5 0 0 1 12.5 13v1h1a.5.5 0 0 1 0 1zm2-13v1c0 .537.12 1.045.337 1.5h6.326c.216-.455.337-.963.337-1.5V2zm3 6.35c0 .701-.478 1.236-1.011 1.492A3.5 3.5 0 0 0 4.5 13s.866-1.299 3-1.48zm1 0v3.17c2.134.181 3 1.48 3 1.48a3.5 3.5 0 0 0-1.989-3.158C8.978 9.586 8.5 9.052 8.5 8.351z" />
                        </svg>
                    </div>
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <h3 class="piket-stat-title">Status Pending</h3>
                    @else
                        <h3 class="piket-stat-title">Terbaca Pending</h3>
                    @endif
                </div>

                <div class="piket-stat-body">
                    <div class="piket-stat-content">
                        <div class="piket-stat-value">{{ $pending }}</div>
                        <div class="piket-stat-subtitle">Data real live</div>
                    </div>

                    <img class="piket-stat-illustration" src="{{ asset('images/Piketin_maskot3.png') }}"
                        alt="Ilustrasi piket">
                </div>
            </div>
            </div>
        </div>

        <div class="container mt-5 mb-5">
            <div class="card p-5 rounded-5">

                <div class="d-flex">
                    <div class="justify-content-start">
                        @if (Auth::check() && Auth::user()->role == 'admin')
                            <h3>Riwayat Piket Siswa</h3>
                            <p>Riwayat semua siswa</p>
                        @else
                            <h3>Riwayat Piket Anda</h3>
                            <p>Riwayat kehadiran piket</p>
                        @endif
                    </div>

                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <div class="justify-content-end ms-auto">
                            <a href="{{ route('piketLog.export') }}" class="btn btn-light btn-lg">
                                <i class="bi bi-printer-fill"></i> Eksport Data
                            </a>
                        </div>
                    @endif
                </div>

                <div class="piket-table-card mt-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="piket-log-table">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Nama Siswa</th>
                                    <th>Jobdesk</th>
                                    <th>Hari</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- isian table --}}
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#piket-log-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('piketLog') }}",
                dom: 'rt<"piket-table-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3"ip>',
                pageLenght: 10,
                language: {
                    info: "Menampilkan _START_-_END_ dari _TOTAL_ siswa",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    },
                    emptyTable: "Belum ada data log piket",
                    zeroRecords: "Data tidak ditemukan"
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'username',
                        name: 'username'
                    },
                    {
                        data: 'jobdesk',
                        name: 'jobdesk',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'hari',
                        name: 'hari',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'tanggal',
                        name: 'tanggal',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'waktu',
                        name: 'waktu',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }
                ]
            });
        });
    </script>
@endpush
