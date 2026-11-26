@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Log Peringatan Piket</h3>
            @if ($isAdmin)
                <form action="{{ route('warning.evaluate') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Jalankan Evaluasi Mingguan</button>
                </form>
            @endif
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="text-muted small">Total Peringatan</div>
                    <div class="fs-4 fw-bold">{{ $total }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="text-muted small">Belum Dibaca</div>
                    <div class="fs-4 fw-bold text-danger">{{ $belumDibaca }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="text-muted small">Sudah Dibaca</div>
                    <div class="fs-4 fw-bold text-success">{{ $sudahDibaca }}</div>
                </div>
            </div>
        </div>

        <div class="card p-3">
            <table class="table" id="warning-log-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Jadwal (Hari / Jobdesk)</th>
                        <th>Periode Minggu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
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
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'username', name: 'username' },
                    { data: 'jadwal', name: 'jadwal', orderable: false, searchable: false },
                    { data: 'periode', name: 'periode', orderable: false, searchable: false },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                language: {
                    info: "Menampilkan _START_-_END_ dari _TOTAL_ peringatan",
                    emptyTable: "Belum ada peringatan",
                    zeroRecords: "Data tidak ditemukan"
                }
            });
        });
    </script>
@endpush