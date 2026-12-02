<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
<<<<<<< HEAD
use App\Models\User;
=======
use Illuminate\Support\Facades\DB;
>>>>>>> backup/main

class DashboardController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $totalRoomTypes = RoomType::count();
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();

        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::whereIn('status', ['confirmed', 'checked_in'])->count();
        $totalRevenue = Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('total_price');
        $totalGuests = User::where('role', 'guest')->count();

        $recentBookings = Booking::with(['user', 'room.roomType'])
            ->latest()
            ->take(5)
            ->get();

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
            'recentBookings'
=======
        \App\Http\Controllers\Admin\BackupController::autoBackupDaily();
        // Ringkasan Kartu Atas
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total_price');

        // Data Grafik 1: Pendapatan per Bulan (6 bulan terakhir)
        $monthlySales = Booking::select(
                DB::raw("DATE_FORMAT(check_in, '%Y-%m') as month"),
                DB::raw("SUM(total_price) as revenue")
            )
            ->where('status', '!=', 'cancelled')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->limit(6)
            ->get();

        $chartMonths = $monthlySales->pluck('month');
        $chartRevenues = $monthlySales->pluck('revenue');

        // Data Grafik 2: Tren Tipe Kamar Paling Laris
        $popularTypes = RoomType::withCount(['rooms as total_bookings' => function ($query) {
            $query->join('bookings', 'rooms.id', '=', 'bookings.room_id')
                  ->where('bookings.status', '!=', 'cancelled');
        }])->get();

        $typeLabels = $popularTypes->pluck('name');
        $typeCounts = $popularTypes->pluck('total_bookings');

        return view('admin.dashboard', compact(
            'totalRooms', 'availableRooms', 'occupiedRooms', 'totalRevenue',
            'chartMonths', 'chartRevenues', 'typeLabels', 'typeCounts'
>>>>>>> backup/main
        ));
    }
}