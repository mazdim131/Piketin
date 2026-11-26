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

        <div class="d-flex gap-4">
            <div class="piket-stat-card">
                <div class="piket-stat-header">
                    <div class="piket-stat-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <h3 class="piket-stat-title">Total Piket Dikerjakan</h3>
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

            <div class="piket-stat-card">
                <div class="piket-stat-header">
                    <div class="piket-stat-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <h3 class="piket-stat-title">Status Hadir</h3>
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

            <div class="piket-stat-card">
                <div class="piket-stat-header">
                    <div class="piket-stat-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <h3 class="piket-stat-title">Status Pending</h3>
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

        <div class="container mt-5">
            <div class="card p-5 rounded-5">

                <div class="d-flex">
                    <div class="justify-content-start">
                        <h3>Table Riwayat Piket</h3>
                        <p>Pantau kehadiran piket</p>
                    </div>
                    <div class="justify-content-end ms-auto">
                        <a href="{{ route('piketLog.export') }}" class="btn btn-success btn-lg">
                            <i class="bi bi-printer-fill"></i> Eksport Data
                        </a>
                    </div>
                </div>

                <div class="piket-table-card mt-4">
                    <div class="card-body">
                        <table class="table-responsive" id="piket-log-table">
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
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#piket-log-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('piketLog') }}",
                dom: 'rt<"piket-table-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3"ip>',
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
