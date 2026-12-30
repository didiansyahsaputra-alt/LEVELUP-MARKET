

@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="mb-4">Pembayaran LevelUp Market</h3>

                    <h5>Detail Pesanan</h5>
                    <p>Order ID: #{{ $order->id }}</p>
                    <p>Total Pembayaran:</p>

                    <h3 class="text-primary mb-4">
                        Rp{{ number_format($order->amount, 0, ',', '.') }}
                    </h3>

                    <hr>

                    <h5 class="mb-3">Pilih Metode Pembayaran</h5>

                    <form action="{{ route('payments.confirm', $order->id) }}"
                          method="POST">
                        @csrf

                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                   type="radio"
                                   name="payment_method"
                                   value="qris"
                                   required>
                            <label class="form-check-label">
                                QRIS
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                   type="radio"
                                   name="payment_method"
                                   value="transfer_bank">
                            <label class="form-check-label">
                                Transfer Bank
                            </label>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input"
                                   type="radio"
                                   name="payment_method"
                                   value="e_wallet">
                            <label class="form-check-label">
                                E-Wallet
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Konfirmasi Pembayaran
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

