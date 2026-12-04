@extends('layouts.app')

@push('style')
    <style>
        .card-table {
            border: 1px solid silver;
        }

        #piket-schedule-table_wrapper .dataTables_length,
        #piket-schedule-table_wrapper .dataTables_filter {
            margin-bottom: 14px;
            font-size: 13.5px;
            color: #4b5563;
        }

        #piket-schedule-table_wrapper .dataTables_filter {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        #piket-schedule-table_wrapper .dataTables_length select,
        #piket-schedule-table_wrapper .dataTables_filter input[type="search"] {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 13px;
            color: #1f2937;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #piket-schedule-table_wrapper .dataTables_length select:focus,
        #piket-schedule-table_wrapper .dataTables_filter input[type="search"]:focus {
            border-color: #4ac36b;
            box-shadow: 0 0 0 3px rgba(74, 195, 107, 0.18);
        }

        #piket-schedule-table_wrapper .dataTables_info {
            margin-top: 14px;
            font-size: 13px;
            color: #6b7280;
            padding-top: 0 !important;
        }

        #piket-schedule-table_wrapper .dataTables_paginate {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            padding-top: 0 !important;
        }

        #piket-schedule-table_wrapper .dataTables_paginate .paginate_button {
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

        #piket-schedule-table_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            border-color: #4ac36b !important;
            color: #1f2937 !important;
            background: #eefbf2 !important;
        }

        #piket-schedule-table_wrapper .dataTables_paginate .paginate_button.current,
        #piket-schedule-table_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #4ac36b !important;
            border-color: #4ac36b !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        #piket-schedule-table_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.45;
            cursor: not-allowed !important;
        }

        #piket-schedule-table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse;
            border-spacing: 0;
        }

        #piket-schedule-table.dataTable thead th {
            background-color: #4ac36b;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 14px 20px;
            border: none !important;
            text-align: left;
        }

        #piket-schedule-table.dataTable thead th:first-child {
            border-top-left-radius: 12px;
            text-align: center;
            width: 70px;
        }

        #piket-schedule-table.dataTable thead th:last-child {
            border-top-right-radius: 12px;
        }

        #piket-schedule-table.dataTable tbody td {
            padding: 14px 20px;
            font-size: 13.5px;
            color: #374151;
            border-top: 1px solid #f1f5f9;
            border-bottom: none !important;
            vertical-align: middle;
        }

        #piket-schedule-table.dataTable tbody td:first-child {
            text-align: center;
            font-weight: 700;
            color: #1f2937;
        }

        #piket-schedule-table.dataTable tbody tr:nth-child(even) td {
            background-color: #f4f5f7;
        }

        #piket-schedule-table.dataTable tbody tr:nth-child(odd) td {
            background-color: #ffffff;
        }

        select {
            height: 50px;
            border-radius: 15px !important;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            @if (Auth::check() && Auth::user()->role == 'admin')
                <div class="d-col">
                    <h1>Pengaturan Piket Siswa</h1>
                    <p>Atuh jobdesk dan jadwal piket untuk setiap siswa</p>
                </div>
            @else
                <div class="d-col">
                    <h1>Jadwal Piket</h1>
                    <p>Lihat jadwal piket untuk setiap siswa</p>
                </div>
            @endif

            @if (Auth::check() && Auth::user()->role == 'admin')
                <div class="d-flex gap-4">

                    <a href="{{ route('sayStudent') }}" class="btn btn-success btn-lg">
                        <i class="bi bi-person-raised-hand me-1"></i> Sapa Murid
                    </a>

                    <button type="button" class="btn btn-light btn-lg" data-bs-toggle="modal"
                        data-bs-target="#modalTambahSiswa">
                        <i class="bi bi-plus-circle"></i> Tambah Siswa
                    </button>

                    <button type="button" class="btn btn-outline-success btn-lg" data-bs-toggle="modal"
                        data-bs-target="#modalTambahJobdesk">
                        <i class="bi bi-briefcase"></i> Tambah Jobdesk
                    </button>

                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="piket-table-card mb-5">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="piket-schedule-table">
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Nama Siswa</th>
                                <th>Jobdesk</th>
                                <th>Hari Piket</th>

                                @if (Auth::check() && Auth::user()->role == 'admin')
                                    <th>Aksi</th>
                                @endif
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

    <div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 p-5" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                    <div>
                        <h4 class="modal-title fw-bold mb-1">Tambah Siswa Piket</h4>
                        <p class="text-secondary mb-0 small">Atur jobdesk dan hari piket untuk siswa yang dipilih.</p>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('piketSchedule.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Siswa</label>
                            <select name="id_user" class="form-select @error('id_user') is-invalid @enderror" required>
                                <option value="">-- Pilih Siswa --</option>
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
                            <label class="form-label fw-semibold">Hari Piket</label>
                            <select name="day" class="form-select @error('day') is-invalid @enderror" required>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $d)
                                    <option value="{{ $d }}" @selected(old('day') == $d)>{{ $d }}
                                    </option>
                                @endforeach
                            </select>
                            @error('day')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jobdesk</label>
                            <select name="jobdesk" class="form-select @error('jobdesk') is-invalid @enderror" required>
                                <option value="">-- Pilih Jobdesk --</option>
                                @foreach ($jobdesks ?? [] as $j)
                                    <option value="{{ $j->name }}" @selected(old('jobdesk') == $j->name)>{{ $j->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jobdesk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-4">
                        <button type="button" class="btn btn-light w-50 btn-lg" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success w-50 btn-lg">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditPiket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 p-5" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                    <div>
                        <h4 class="modal-title fw-bold mb-1">Edit Piket Siswa</h4>
                        <p class="text-secondary mb-0 small">Atur jobdesk dan hari piket untuk siswa yang dipilih.</p>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Siswa</label>
                            <select name="id_user" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach ($siswa ?? [] as $s)
                                    <option value="{{ $s->id }}">{{ $s->username }} ({{ $s->nis }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hari Piket</label>
                            <select name="day" class="form-select" required>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $d)
                                    <option value="{{ $d }}">{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jobdesk</label>
                            <select name="jobdesk" class="form-select" required>
                                <option value="">-- Pilih Jobdesk --</option>
                                @foreach ($jobdesks ?? [] as $j)
                                    <option value="{{ $j->name }}">{{ $j->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-4">
                        <button type="button" class="btn btn-light w-50 btn-lg" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success w-50 btn-lg">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahJobdesk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 p-5" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                    <div>
                        <h4 class="modal-title fw-bold mb-1">Tambah Jobdesk</h4>
                        <p class="text-secondary mb-0 small">Tambahkan jenis jobdesk baru untuk jadwal piket.</p>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('jobdesk.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Jobdesk</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Contoh: Menghapus Papan Tulis" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-4">
                        <button type="button" class="btn btn-light w-50 btn-lg" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success w-50 btn-lg">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#piket-schedule-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('piketSchedule.index') }}",
                dom: 'rt<"piket-table-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3"ip>',
                pageLenght: 10,
                language: {
                    info: "Menampilkan _START_-_END_ dari _TOTAL_ siswa",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    },
                    emptyTable: "Belum ada data jadwal piket",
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
                        data: 'day',
                        name: 'day',
                        orderable: false,
                        searchable: false
                    },

                    @if (Auth::check() && Auth::user()->role == 'admin')
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    @endif
                ]
            });

            $('#modalEditPiket').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var modal = $(this);

                modal.find('form').attr('action', button.attr('data-update-url'));
                modal.find('select[name="id_user"]').val(button.attr('data-user-id'));
                modal.find('select[name="day"]').val(button.attr('data-day'));
                modal.find('select[name="jobdesk"]').val(button.attr('data-jobdesk'));
            });

            @if ($errors->has('name'))
                new bootstrap.Modal(document.getElementById('modalTambahJobdesk')).show();
            @endif
        });
    </script>
@endpush
