@extends('layouts.app')

@section('content')
    <div class="card mx-auto mt-5" style="max-width: 400px;">
        <div class="card-body text-monospace">
            <div class="d-flex justify-content-between">
                <span>No. Pesanan</span><span>{{ $checkout->order_code }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Tanggal</span><span>{{ $checkout->created_at->format('d/m/Y H:i') }}</span>
            </div>

            <hr>

            @foreach ($checkout->checkoutBooks as $row)
                <div class="mb-2">
                    <div class="font-weight-bold">{{ $row->book->title }}</div>
                    <div class="d-flex justify-content-between">
                        <span>{{ $row->total_book }}</span>
                        <span>{{ number_format($row->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-between font-weight-bold">
                <span>TOTAL</span>
                <span>Rp {{ number_format($checkout->total_price, 0, ',', '.') }}</span>
            </div>

            <hr>

            <div class="text-center">
                @if ($checkout->status === 'pending')
                    @if ($checkout->snap_token)
                        <button id="pay-button" class="btn btn-primary btn-block">Bayar Sekarang</button>
                    @else
                        <div class="alert alert-warning mb-0">Pembayaran belum siap. Muat ulang halaman ini.</div>
                    @endif
                @elseif ($checkout->status === 'paid')
                    <span class="badge badge-success">LUNAS</span>
                @else
                    <span class="badge badge-danger">{{ strtoupper($checkout->status) }}</span>
                @endif
            </div>
        </div>
    </div>
@endsection

@if ($checkout->status === 'pending' && $checkout->snap_token)
    @push('scripts')
        <script src="{{ config('midtrans.snap_js_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
        <script>
            const payButton = document.querySelector('#pay-button');
            payButton.addEventListener('click', function(e) {
                e.preventDefault();

                snap.pay('{{ $snapToken }}', {
                    onSuccess: function(result) {
                        window.location.reload()
                    },
                    onPending: function(result) {
                        console.log(result)
                    },
                    onError: function(result) {
                        console.log(result)
                    }
                });
            });
        </script>
    @endpush
@endif
```[cite: 2]

*(Catatan: Di baris `snap.pay('{{ $snapToken }}', ...)` pada gambar tertulis `$snapToken`—pastikan variabel tersebut
memang dikirim dari controller atau sesuaikan menjadi `$checkout->snap_token` jika di controller kamu memakai
`$checkout->snap_token`.)*[cite: 2]
