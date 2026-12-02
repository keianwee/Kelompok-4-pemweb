@extends('layouts.app')
@section('title', 'Pembayaran QRIS — Hotel California')

@section('content')
<div class="max-w-lg mx-auto py-4">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">

        <div class="bg-slate-900 text-white px-6 py-5 text-center">
            <span class="inline-block text-[11px] font-semibold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-400/30 px-3 py-1 rounded-full mb-2">
                Menunggu Pembayaran
            </span>
            <h1 class="text-xl font-bold">Pembayaran QRIS Dinamis</h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Scan kode QR di bawah ini untuk menyelesaikan reservasi Anda
            </p>
        </div>

        <div class="p-6 text-center">
            <p class="text-xs text-slate-500 mb-1">Kode Reservasi</p>
            <div class="inline-block font-mono text-base font-bold bg-stone-100 text-slate-900 px-4 py-1.5 rounded-xl border border-stone-200 mb-5">
                {{ $booking->booking_code }}
            </div>

            <div class="bg-stone-50 rounded-xl border border-stone-200 p-4 mb-6 text-left text-xs space-y-2.5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Tipe & Nomor Kamar</span>
                    <span class="font-semibold text-slate-900">
                        {{ $booking->room->roomType->name }} — Kamar #{{ $booking->room->room_number }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-slate-500">Check-In / Check-Out</span>
                    <span class="font-semibold text-slate-900">
                        {{ $booking->check_in }} → {{ $booking->check_out }} ({{ $booking->total_nights }} malam)
                    </span>
                </div>

                <div class="border-t border-stone-200 pt-2.5 flex justify-between items-center">
                    <span class="font-bold text-slate-700 text-sm">Total Tagihan</span>
                    <span class="text-lg font-bold text-amber-700">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="inline-block p-4 bg-white border-2 border-stone-200 rounded-2xl shadow-sm mb-2">
                <img src="{{ $qrUrl }}" alt="QRIS {{ $booking->booking_code }}" class="w-56 h-56 mx-auto">
            </div>

            <p class="text-[11px] text-slate-400 font-mono mb-6 break-all">
                {{ $qrPayload }}
            </p>

            <form action="{{ route('guest.bookings.confirmPayment', $booking) }}" method="POST" class="space-y-2.5">
                @csrf

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-3 px-4 rounded-xl transition shadow-sm cursor-pointer">
                    Konfirmasi Pembayaran QRIS
                </button>

                <a href="{{ route('guest.bookings.index') }}" class="block w-full bg-stone-100 hover:bg-stone-200 text-slate-700 text-xs font-medium py-2.5 px-4 rounded-xl transition">
                    Bayar Nanti (Kembali ke Riwayat Reservasi)
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
