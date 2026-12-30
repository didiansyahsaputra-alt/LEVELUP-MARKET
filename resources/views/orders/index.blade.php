
@extends('layouts.app')

@section('content')

<h1 class="h2 fw-bold mb-3">Pesanan Saya</h1>

<div class="table-responsive panel">
    <table class="table">
        <thead>
            <tr>
                <th>Referensi</th>
                <th>Produk</th>
                <th>Total</th>
                <th>Status</th>
                <th>Pembayaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $o)
                <tr>
                    <td>{{ $o->reference }}</td>

                    <td>{{ $o->product->title }}</td>

                    <td>
                        Rp{{ number_format($o->amount, 0, ',', '.') }}
                    </td>

                    <td>{{ $o->status }}</td>

                    <td>
                        @if($o->payment_status === 'berhasil')
                            <span class="badge bg-success">
                                Sudah Dibayar
                            </span>
                        @elseif($o->status === 'dibatalkan')
                            <span class="badge bg-secondary">
                                Dibatalkan
                            </span>
                        @else
                            <a href="{{ route('payments.show', $o->id) }}"
                               class="btn btn-sm btn-primary">
                                Bayar Sekarang
                            </a>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
</div>

@endsection
