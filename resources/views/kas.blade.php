@extends('layouts.app')

@push('style')
    <style>
        .card-table {
            border: 1px solid silver;
        }

        .form-select {
            margin-top: 5px;
            border-radius: 15px;
            height: 45px;
        }

        .form-control {
            margin-top: 5px;
            border-radius: 15px;
            height: 45px;
        }

        #kas-table_wrapper .dataTables_length,
        #kas-table_wrapper .dataTables_filter {
            margin-bottom: 14px;
            font-size: 13.5px;
            color: #4b5563;
        }

        #kas-table_wrapper .dataTables_filter {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }


        #kas-table_wrapper .dataTables_length select,
        #kas-table_wrapper .dataTables_filter input[type="search"] {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 13px;
            color: #1f2937;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #kas-table_wrapper .dataTables_length select:focus,
        #kas-table_wrapper .dataTables_filter input[type="search"]:focus {
            border-color: #4ac36b;
            box-shadow: 0 0 0 3px rgba(74, 195, 107, 0.18);
        }


        #kas-table_wrapper .dataTables_info {
            margin-top: 14px;
            font-size: 13px;
            color: #6b7280;
            padding-top: 0 !important;
        }

        #kas-table_wrapper .dataTables_paginate {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            padding-top: 0 !important;
        }


        #kas-table_wrapper .dataTables_paginate .paginate_button {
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

        #kas-table_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            border-color: #4ac36b !important;
            color: #1f2937 !important;
            background: #eefbf2 !important;
        }


        #kas-table_wrapper .dataTables_paginate .paginate_button.current,
        #kas-table_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #4ac36b !important;
            border-color: #4ac36b !important;
            color: #ffffff !important;
            font-weight: 600;
        }


        #kas-table_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.45;
            cursor: not-allowed !important;
        }


        .kas-table-wrapper {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
        }


        #kas-table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse;
            border-spacing: 0;
        }


        #kas-table.dataTable thead th {
            background-color: #4ac36b;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 14px 20px;
            border: none !important;
            text-align: left;
        }


        #kas-table.dataTable thead th:first-child {
            border-top-left-radius: 12px;
            text-align: center;
            width: 70px;
        }

        #kas-table.dataTable thead th:last-child {
            border-top-right-radius: 12px;
        }


        #kas-table.dataTable tbody td {
            padding: 14px 20px;
            font-size: 13.5px;
            color: #374151;
            border-top: 1px solid #f1f5f9;
            border-bottom: none !important;
            vertical-align: middle;
        }


        #kas-table.dataTable tbody td:first-child {
            text-align: center;
            font-weight: 700;
            color: #1f2937;
        }


        #kas-table.dataTable tbody tr:nth-child(even) td {
            background-color: #f4f5f7;
        }

        #kas-table.dataTable tbody tr:nth-child(odd) td {
            background-color: #ffffff;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Section 2: Kondisi Keuangan -->
        <div class="mb-4">
            <div class="row g-3">
                <!-- Card 1: Uang Kas Terkumpul -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border border-light-subtle rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                style="width: 48px; height: 48px; background-color: #039855;">
                                <i class="bi bi-bag-plus-fill fs-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark fs-5">+Rp {{ number_format($totalMasuk, 0, ',', '.') }}
                                </div>
                                <small class="text-muted">Pemasukkan Uang</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Uang Kas Dikeluarkan -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border border-light-subtle rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                style="width: 48px; height: 48px; background-color: #E53E3E;">
                                <i class="bi bi-bag-dash-fill fs-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark fs-5">- Rp. {{ number_format($totalKeluar, 0, ',', '.') }}
                                </div>
                                <small class="text-muted">Pengeluaran Uang</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Siswa Iuran Kas -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border border-light-subtle rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                style="width: 48px; height: 48px; background-color: #039855;">
                                <i class="bi bi-check-circle-fill fs-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark fs-5">{{ $siswaSudahBayar ?? 0 }}</div>
                                <small class="text-muted">Siswa iuran kas</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Siswa Belum Iuran -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border border-light-subtle rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                style="width: 48px; height: 48px; background-color: #E53E3E;">
                                <i class="bi bi-x-circle-fill fs-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark fs-5">{{ $siswaBelumBayar }}</div>
                                <small class="text-muted">Siswa belum iuran</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (Auth::check() && Auth::user()->role == 'admin')
            <div class="d-flex flex-wrap gap-5">

                <div class="container mt-5">
                    <div class="row">
                        <div class="col-12 col-md-6">

                            <div class="card w-100 p-5 rounded-5">
                                <h3>Input Uang Masuk</h3>
                                <p>Masukkan data pemasukan kas kelas</p>
                                <hr>

                                <form action="{{ route('cashClass.in') }}" method="POST">
                                    @csrf

                                    <label for="username">Nama Siswa</label><br>
                                    <select name="id_user" class="form-select @error('id_user') is-invalid @enderror"
                                        required>
                                        <option value="">-- Pilih Siswa --</option>
                                        @foreach ($siswa ?? [] as $s)
                                            <option value="{{ $s->id }}" @selected(old('id_user') == $s->id)>
                                                {{ $s->username }} ({{ $s->nis }})
                                            </option>
                                        @endforeach
                                    </select><br>

                                    <label for="note">Keterangan</label><br>
                                    <input type="textarea" class="form-control" name="note"
                                        placeholder="Contoh: Kas kelas"><br>

                                    <label for="priceIn">Nominal Uang Masuk</label><br>
                                    <input type="number" class="form-control" name="priceIn"
                                        placeholder="Masukkan nominal uang"><br>

                                    <button type="submit" class="btn btn-success w-100 btn-lg"
                                        name="btn" style="height: 50px; border-radius: 15px;">Simpan</button>
                                </form>

                            </div>

                        </div>
                        <div class="col-12 col-md-6">

                            <div class="card w-100 p-5 rounded-5">
                                <h3>Input Uang Keluar</h3>
                                <p>Masukkan data pengeluaran kas kelas</p>
                                <hr>

                                <form action="{{ route('cashClass.out') }}" method="POST">
                                    @csrf

                                    <label for="username">Nama Siswa</label><br>
                                    <select name="id_user" class="form-select @error('id_user') is-invalid @enderror"
                                        required>
                                        <option value="">-- Pilih Siswa --</option>
                                        @foreach ($siswa ?? [] as $s)
                                            <option value="{{ $s->id }}" @selected(old('id_user') == $s->id)>
                                                {{ $s->username }} ({{ $s->nis }})
                                            </option>
                                        @endforeach
                                    </select><br>

                                    <label for="note">Keterangan</label><br>
                                    <input type="textarea" class="form-control" name="note"
                                        placeholder="Contoh: Kas kelas"><br>

                                    <label for="priceOut">Nominal Uang Keluar</label><br>
                                    <input type="number" class="form-control" name="priceOut"
                                        placeholder="Masukkan nominal uang"><br>

                                    <button type="submit" class="btn btn-danger w-100 btn-lg"
                                        name="btn" style="height: 50px; border-radius: 15px;">Simpan</button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        @endif

        <div class="container w-100 mt-5">
            <div class="card-table container rounded-4 p-5">
                <div class="card-header mb-4">
                    <h3>Rekap Kas Bulanan</h3>
                    <p>Ringkasan pemasukan dan pengeluaran kas per bulan</p>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Bulan</th>
                                <th>Pemasukan</th>
                                <th>Pengeluaran</th>
                                <th>Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapBulanan ?? [] as $rekap)
                                <tr>
                                    <td>{{ $rekap['label'] }}</td>
                                    <td class="text-success fw-semibold">+Rp {{ number_format($rekap['masuk'], 0, ',', '.') }}</td>
                                    <td class="text-danger fw-semibold">-Rp {{ number_format($rekap['keluar'], 0, ',', '.') }}</td>
                                    <td class="fw-semibold {{ $rekap['selisih'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $rekap['selisih'] >= 0 ? '+' : '-' }}Rp {{ number_format(abs($rekap['selisih']), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data rekap kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="container w-100 mt-5">
            <div class="card-table container rounded-4 p-5">

                <div class="card-header">
                    <div class="d-flex">
                        <div class="d col">
                            @if (Auth::check() && Auth::user()->role == 'admin')
                                <h3>Riwayat Kas Kelas</h3>
                                <p>Data iuran kas semua siswa setiap hari jumat</p>
                            @else
                                <h3>Riwayat Pembayaran Kas</h3>
                                <p>Data iuran kas anda setiap minggu nya</p>
                            @endif
                        </div>

                        @if (Auth::check() && Auth::user()->role == 'admin')
                            <div class="justify-content-end ms-auto">
                                <a href="{{ route('cashClass.export') }}" class="btn btn-light btn-lg">
                                    <i class="bi bi-printer-fill"></i> Cetak Data
                                </a>
                            </div>
                        @else
                            <form action="{{ route('midtrans.store') }}" method="POST" id="form-checkout">
                                @csrf

                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <div id="checkout-inputs" class="d-flex align-items-center gap-2">
                                        <label for="price" class="mb-0 small text-muted">Nominal</label>
                                        <div class="input-group input-group-sm" style="max-width: 150px;">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="price" id="price" class="form-control"
                                                value="5000" min="1000" step="1000">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-success btn-lg px-4" id="btn-checkout">
                                        <i class="bi bi-qr-code"></i> Bayar Via QRIS
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="kas-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Siswa</th>
                                <th>Keterangan</th>
                                <th>Uang Masuk</th>
                                <th>Uang Keluar</th>
                                <th>Saldo</th>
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
    <script src="{{ config('midtrans.snap_js_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        $(document).ready(function() {
            $('#form-checkout').on('submit', function(e) {
                e.preventDefault();

                const $form = $(this);
                const $button = $('#btn-checkout');
                $button.prop('disabled', true).text('Memproses...');

                $.ajax({
                    url: '/midtrans',
                    method: 'POST',
                    data: $form.serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    success: function(response) {
                        if (response.snap_token) {
                            snap.pay(response.snap_token, {
                                onSuccess: function(result) {
                                    window.location.reload();
                                },
                                onPending: function(result) {
                                    alert('Pembayaran sedang diproses.');
                                    window.location.reload();
                                },
                                onError: function(result) {
                                    alert('Pembayaran gagal.');
                                    $button.prop('disabled', false).html(
                                        '<i class="bi bi-qr-code"></i> Bayar Via QRIS'
                                    );
                                },
                                onClose: function() {
                                    $button.prop('disabled', false).html(
                                        '<i class="bi bi-qr-code"></i> Bayar Via QRIS'
                                    );
                                }
                            });
                        } else {
                            alert('Snap token tidak ditemukan.');
                            $button.prop('disabled', false).html(
                                '<i class="bi bi-qr-code"></i> Bayar Via QRIS');
                        }
                    },
                    error: function(xhr) {
                        alert(xhr.responseJSON?.message || 'Gagal membuat pembayaran.');
                        $button.prop('disabled', false).html(
                            '<i class="bi bi-qr-code"></i> Bayar Via QRIS');
                    }
                });
            });

            $('#kas-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('cashClass.total') }}",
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
                        data: 'created_at',
                        name: 'created_at',
                    },
                    {
                        data: 'username',
                        name: 'username'
                    },
                    {
                        data: 'note',
                        name: 'note',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'id_transaksi_masuk',
                        name: 'id_transaksi_masuk',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'id_transaksi_keluar',
                        name: 'id_transaksi_keluar',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_total_kas',
                        name: 'jumlah_total_kas',
                        orderable: true,
                        searchable: false
                    }
                ],
            });
        });
    </script>
@endpush
