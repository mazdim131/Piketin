@extends('layouts.app')

@push('style')
    <style>
        :root {
            --say-primary: #039855;
            --say-primary-dark: #027a44;
            --say-accent: #4ac36b;
            --say-bg: #f4faf6;
        }

        .say-hero {
            background: linear-gradient(135deg, #039855 0%, #0caa6e 50%, #4ac36b 100%);
            color: #fff;
            border-radius: 24px;
            padding: 32px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(3, 152, 85, 0.25);
        }
        .say-hero::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 180px;
            height: 180px;
            background: rgba(255,255,255,0.12);
            border-radius: 50%;
        }
        .say-hero h2 { font-weight: 800; letter-spacing: -0.5px; }
        .say-hero p { opacity: 0.9; }
        .say-stat-pill {
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 13px;
        }

        .say-card {
            background: #ffffff;
            border: 1px solid #e8f1ea;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s ease;
        }
        .say-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.07); }
        .say-card-title {
            font-weight: 700;
            font-size: 18px;
            color: #1f2937;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .say-card-title .icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: #4ac36b;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .say-form .form-label {
            font-weight: 600;
            font-size: 13.5px;
            color: #374151;
            margin-bottom: 6px;
        }
        .say-form .form-control,
        .say-form .form-select {
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .say-form .form-control:focus,
        .say-form .form-select:focus {
            border-color: #4ac36b;
            box-shadow: 0 0 0 4px rgba(74, 195, 107, 0.15);
        }
        .say-form .btn-submit {
            background-color: #4ac36b;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            font-size: 15px;
            color: #fff;
            box-shadow: 0 6px 16px rgba(3, 152, 85, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .say-form .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(3, 152, 85, 0.35);
            color: #fff;
        }

        /* DataTables styling (kas-like) */
        .card-table { border: 1px solid silver; }
        #say-student-table_wrapper .dataTables_length,
        #say-student-table_wrapper .dataTables_filter {
            margin-bottom: 14px;
            font-size: 13.5px;
            color: #4b5563;
        }
        #say-student-table_wrapper .dataTables_filter {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }
        #say-student-table_wrapper .dataTables_length select,
        #say-student-table_wrapper .dataTables_filter input[type="search"] {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 13px;
            color: #1f2937;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        #say-student-table_wrapper .dataTables_length select:focus,
        #say-student-table_wrapper .dataTables_filter input[type="search"]:focus {
            border-color: #4ac36b;
            box-shadow: 0 0 0 3px rgba(74, 195, 107, 0.18);
        }
        #say-student-table_wrapper .dataTables_info {
            margin-top: 14px;
            font-size: 13px;
            color: #6b7280;
            padding-top: 0 !important;
        }
        #say-student-table_wrapper .dataTables_paginate {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            padding-top: 0 !important;
        }
        #say-student-table_wrapper .dataTables_paginate .paginate_button {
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
        #say-student-table_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            border-color: #4ac36b !important;
            color: #1f2937 !important;
            background: #eefbf2 !important;
        }
        #say-student-table_wrapper .dataTables_paginate .paginate_button.current,
        #say-student-table_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #4ac36b !important;
            border-color: #4ac36b !important;
            color: #ffffff !important;
            font-weight: 600;
        }
        #say-student-table_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.45;
            cursor: not-allowed !important;
        }
        .say-table-wrapper {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
        }
        #say-student-table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse;
            border-spacing: 0;
        }
        #say-student-table.dataTable thead th {
            background-color: #4ac36b;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 14px 20px;
            border: none !important;
            text-align: left;
        }
        #say-student-table.dataTable thead th:first-child {
            border-top-left-radius: 12px;
            text-align: center;
            width: 70px;
        }
        #say-student-table.dataTable thead th:last-child {
            border-top-right-radius: 12px;
        }
        #say-student-table.dataTable tbody td {
            padding: 14px 20px;
            font-size: 13.5px;
            color: #374151;
            border-top: 1px solid #f1f5f9;
            border-bottom: none !important;
            vertical-align: middle;
        }
        #say-student-table.dataTable tbody td:first-child {
            text-align: center;
            font-weight: 700;
            color: #1f2937;
        }
        #say-student-table.dataTable tbody tr:nth-child(even) td {
            background-color: #f4f5f7;
        }
        #say-student-table.dataTable tbody tr:nth-child(odd) td {
            background-color: #ffffff;
        }
        #say-student-table.dataTable tbody tr:hover td {
            background-color: #eefbf2 !important;
        }
        .badge-method {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 8px;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .say-hero { padding: 22px; border-radius: 18px; }
            .say-card { padding: 20px; }
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius:14px;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius:14px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="say-hero mb-4">
            <div class="row align-items-center g-3 position-relative">
                <div class="col-12 col-md-8">
                    <h2 class="mb-1">Sapa Siswa</h2>
                    <p class="mb-0">Catat kegiatan sapa siswa secara online maupun offline dengan rapi.</p>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <span class="say-stat-pill">
                        <i class="bi bi-people-fill me-1"></i> Total: {{ $total ?? 0 }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Form --}}
            <div class="col-12 col-lg-5">
                <div class="say-card h-100">
                    <div class="say-card-title">
                        Form Sapa Siswa
                    </div>
                    <form action="{{ route('sayStudent.store') }}" method="POST" class="say-form">
                        @csrf
                        @if ($isAdmin ?? false)
                            <div class="mb-3">
                                <label for="id_user" class="form-label">Siswa</label>
                                <select name="id_user" id="id_user" class="form-select @error('id_user') is-invalid @enderror" required>
                                    <option value="" disabled selected>Pilih siswa...</option>
                                    @foreach ($siswa ?? [] as $s)
                                        <option value="{{ $s->id }}" @selected(old('id_user') == $s->id)>
                                            {{ $s->username }} ({{ $s->nis }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_user')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_meet" class="form-label">Tanggal Meet</label>
                                <input type="date" name="tanggal_meet" id="tanggal_meet"
                                    class="form-control @error('tanggal_meet') is-invalid @enderror"
                                    value="{{ old('tanggal_meet') }}">
                                @error('tanggal_meet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <input type="hidden" name="id_user" value="{{ Auth::id() }}">
                        @endif
                        <div class="mb-3">
                            <label for="method" class="form-label">Metode</label>
                            <select name="method" id="method" class="form-select @error('method') is-invalid @enderror" required>
                                <option value="" disabled selected>Pilih metode...</option>
                                <option value="Online" {{ old('method') === 'Online' ? 'selected' : '' }}>Online</option>
                                <option value="Offline" {{ old('method') === 'Offline' ? 'selected' : '' }}>Offline</option>
                            </select>
                            @error('method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Deskripsi kegiatan sapa siswa...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-send-fill me-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- List --}}
            <div class="col-12 col-lg-7">
                <div class="say-card h-100">
                    <div class="say-card-title">
                        Daftar Sapa Siswa
                    </div>
                    <div class="say-table-wrapper table-responsive">
                        <table class="table align-middle mb-0" id="say-student-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Siswa</th>
                                    <th>Metode</th>
                                    <th>Tanggal Meet</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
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
            $('#say-student-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('sayStudent') }}",
                dom: 'rt<"piket-table-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3"ip>',
                pageLength: 10,
                language: {
                    paginate: { previous: "Sebelumnya", next: "Berikutnya" },
                    emptyTable: "Belum ada data Sapa Siswa",
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'username', name: 'username' },
                    { data: 'method', name: 'method' },
                    { data: 'tanggal_meet', name: 'tanggal_meet', orderable: false, searchable: false },
                    { data: 'description', name: 'description' },
                ],
                columnDefs: [
                    { targets: 2, render: function(data) {
                        var cls = data === 'Online' ? 'bg-primary' : 'bg-secondary';
                        return '<span class="badge badge-method ' + cls + '">' + data + '</span>';
                    } }
                ],
            });
        });
    </script>
@endpush
