@extends('layouts.admin')
<<<<<<< HEAD

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-stone-800">Dashboard Ringkasan Hotel</h2>
    <p class="text-sm text-stone-500">Pantau ketersediaan kamar, reservasi, dan pendapatan secara real-time.</p>
</div>

<!-- Statistik Utama -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs font-medium text-stone-500 uppercase">Total Unit Kamar</p>
        <p class="text-3xl font-bold text-stone-800 mt-1">{{ $totalRooms }}</p>
        <p class="text-xs text-stone-500 mt-2">{{ $totalRoomTypes }} Kategori Tipe Kamar</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs font-medium text-emerald-600 uppercase">Kamar Tersedia</p>
        <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $availableRooms }}</p>
        <p class="text-xs text-stone-500 mt-2">Terisi: {{ $occupiedRooms }} | Perbaikan: {{ $maintenanceRooms }}</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs font-medium text-amber-600 uppercase">Total Reservasi</p>
        <p class="text-3xl font-bold text-amber-700 mt-1">{{ $totalBookings }}</p>
        <p class="text-xs text-stone-500 mt-2">Pending: {{ $pendingBookings }} | Aktif: {{ $confirmedBookings }}</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs font-medium text-stone-500 uppercase">Total Pendapatan</p>
        <p class="text-2xl font-bold text-stone-800 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-stone-500 mt-2">{{ $totalGuests }} Tamu Terdaftar</p>
    </div>
</div>

<!-- Tabel Reservasi Terbaru -->
<div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-200 flex justify-between items-center">
        <h3 class="font-semibold text-stone-800">5 Reservasi Terbaru</h3>
        <a href="{{ route('admin.bookings.index') }}" class="text-sm text-amber-700 hover:underline font-medium">Lihat Semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-stone-600 border-b border-stone-200">
                <tr>
                    <th class="px-6 py-3">Tamu</th>
                    <th class="px-6 py-3">Kamar</th>
                    <th class="px-6 py-3">Check-in / Out</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse($recentBookings as $booking)
                <tr>
                    <td class="px-6 py-3 font-medium">{{ $booking->user->name ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $booking->room->room_number ?? '-' }} ({{ $booking->room->roomType->name ?? '-' }})</td>
                    <td class="px-6 py-3">{{ $booking->check_in }} s/d {{ $booking->check_out }}</td>
                    <td class="px-6 py-3">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 uppercase">
                            {{ $booking->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-6 text-center text-stone-400">Belum ada data reservasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
=======
@section('title', 'Dashboard — Hotel California')
@section('header', 'Dashboard & Statistik Okupansi')

@section('content')
<!-- Kartu Ringkasan -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-slate-400">Total Unit Kamar</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalRooms }} Unit</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-emerald-600">Kamar Tersedia (Kosong)</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $availableRooms }} Unit</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-amber-600">Kamar Terisi</p>
        <p class="text-2xl font-bold text-amber-700 mt-1">{{ $occupiedRooms }} Unit</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-slate-400">Total Pendapatan</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
</div>

<!-- 2 Grafik Chart.js -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="font-bold text-slate-800 mb-4">Grafik Pendapatan Bulanan (Rp)</h3>
        <canvas id="revenueChart" height="120"></canvas>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="font-bold text-slate-800 mb-4">Tren Tipe Kamar Terlaris</h3>
        <canvas id="popularChart" height="220"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik 1: Pendapatan Bulanan
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartMonths) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($chartRevenues) !!},
                backgroundColor: '#b45309',
                borderRadius: 8
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    // Grafik 2: Tipe Kamar Terlaris
    new Chart(document.getElementById('popularChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($typeLabels) !!},
            datasets: [{
                data: {!! json_encode($typeCounts) !!},
                backgroundColor: ['#0f172a', '#b45309', '#d97706', '#64748b']
            }]
        },
        options: { responsive: true }
    });
</script>
@endpush
>>>>>>> backup/main
