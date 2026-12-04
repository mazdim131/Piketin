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

        #warning-log-table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse;
            border-spacing: 0;
        }

        #warning-log-table.dataTable thead th {
            background-color: #4ac36b;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 14px 20px;
            border: none !important;
            text-align: left;
        }

        #warning-log-table.dataTable thead th:first-child {
            border-top-left-radius: 12px;
            text-align: center;
            width: 70px;
        }

        #warning-log-table.dataTable thead th:last-child {
            border-top-right-radius: 12px;
        }

        #warning-log-table.dataTable tbody td {
            padding: 14px 20px;
            font-size: 13.5px;
            color: #374151;
            border-top: 1px solid #f1f5f9;
            border-bottom: none !important;
            vertical-align: middle;
        }

        #warning-log-table.dataTable tbody td:first-child {
            text-align: center;
            font-weight: 700;
            color: #1f2937;
        }

        #warning-log-table.dataTable tbody tr:nth-child(even) td {
            background-color: #f4f5f7;
        }

        #warning-log-table.dataTable tbody tr:nth-child(odd) td {
            background-color: #ffffff;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            @if (Auth::check() && Auth::user()->role == 'admin')
                <form action="{{ route('warning.evaluate') }}" method="POST" class="d-inline">
                    @csrf
                    {{-- <button type="submit" class="btn btn-primary btn-sm">Jalankan Evaluasi Mingguan</button> --}}
                </form>
            @endif
        </div>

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
                        <h3 class="piket-stat-title">Total Peringatan</h3>
                    </div>

                    <div class="piket-stat-body">
                        <div class="piket-stat-content">
                            <div class="piket-stat-value">{{ $total ?? 0 }}</div>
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
                        <div class="piket-stat-icon bg-danger" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                                <path
                                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z" />
                            </svg>
                        </div>
                        <h3 class="piket-stat-title">Belum Lunas</h3>
                    </div>

                    <div class="piket-stat-body">
                        <div class="piket-stat-content">
                            <div class="piket-stat-value">{{ $belumLunas ?? 0 }}</div>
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
                        <h3 class="piket-stat-title">Lunas</h3>
                    </div>

                    <div class="piket-stat-body">
                        <div class="piket-stat-content">
                            <div class="piket-stat-value">{{ $lunas ?? 0 }}</div>
                            <div class="piket-stat-subtitle">Data real live</div>
                        </div>

                        <img class="piket-stat-illustration" src="{{ asset('images/Piketin_maskot3.png') }}"
                            alt="Ilustrasi piket">
                    </div>
                </div>
            </div>
        </div>

        <div class="piket-table-card mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="warning-log-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Jadwal (Hari / Jobdesk)</th>
                                <th>Periode Minggu</th>

                                @if (Auth::check() && Auth::user()->role == 'siswa')
                                    <th>Status</th>
                                @endif

                                @if (Auth::check() && Auth::user()->role == 'admin')
                                    <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#warning-log-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('warningLog') }}",
                dom: 'rt<"piket-table-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3"ip>',
                pageLenght: 10,
                language: {
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    },
                    emptyTable: "Belum ada data peringatan",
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
                        data: 'jadwal',
                        name: 'jadwal',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'periode',
                        name: 'periode',
                        orderable: false,
                        searchable: false
                    },

                    @if (Auth::check() && Auth::user()->role == 'siswa')
                        {
                            data: 'status',
                            name: 'status'
                        },
                    @endif

                    @if (Auth::check() && Auth::user()->role == 'admin')
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    @endif
                ],
                language: {
                    emptyTable: "Belum ada peringatan",
                }
            });
        });
    </script>
@endpush
