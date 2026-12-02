<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Backup otomatis harian
        BackupController::autoBackupDaily();

        // Statistik kamar
        $totalRoomTypes = RoomType::count();
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();

        // Statistik reservasi
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();

        $confirmedBookings = Booking::whereIn('status', [
            'confirmed',
            'checked_in'
        ])->count();

        // Pendapatan dari reservasi yang sudah dikonfirmasi
        $revenueStatuses = [
            'confirmed',
            'checked_in',
            'checked_out'
        ];

        $totalRevenue = Booking::whereIn('status', $revenueStatuses)
            ->sum('total_price');

        // Statistik tamu
        $totalGuests = User::where('role', 'guest')->count();

        // Lima reservasi terbaru
        $recentBookings = Booking::with(['user', 'room.roomType'])
            ->latest()
            ->take(5)
            ->get();

        // Grafik pendapatan enam bulan terakhir
        $monthlySales = Booking::select(
                DB::raw("DATE_FORMAT(check_in, '%Y-%m') as month"),
                DB::raw("SUM(total_price) as revenue")
            )
            ->whereIn('status', $revenueStatuses)
            ->where('check_in', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $chartMonths = $monthlySales->pluck('month');
        $chartRevenues = $monthlySales->pluck('revenue');

        // Grafik tipe kamar paling banyak dipesan
        $popularTypes = RoomType::withCount([
            'rooms as total_bookings' => function ($query) {
                $query->join('bookings', 'rooms.id', '=', 'bookings.room_id')
                    ->whereIn('bookings.status', [
                        'confirmed',
                        'checked_in',
                        'checked_out'
                    ]);
            }
        ])->get();

        $typeLabels = $popularTypes->pluck('name');
        $typeCounts = $popularTypes->pluck('total_bookings');

        return view('admin.dashboard', compact(
            'totalRoomTypes',
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'totalRevenue',
            'totalGuests',
            'recentBookings',
            'chartMonths',
            'chartRevenues',
            'typeLabels',
            'typeCounts'
        ));
    }
}
