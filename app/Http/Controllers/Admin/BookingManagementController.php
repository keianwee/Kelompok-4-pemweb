<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RoomType;
use App\Exports\BookingsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingManagementController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'room.roomType'])->latest()->get();
        $roomTypes = RoomType::all();
        return view('admin.bookings.index', compact('bookings', 'roomTypes'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled']);
        $booking->update(['status' => $request->status]);

        if ($request->status === 'checked_in') {
            $booking->room->update(['status' => 'occupied']);
        } elseif (in_array($request->status, ['checked_out', 'cancelled'])) {
            $booking->room->update(['status' => 'available']);
        }

        return back()->with('success', 'Status reservasi diperbarui.');
    }

    public function exportExcel(Request $request)
    {
        $query = Booking::with(['user', 'room.roomType'])->latest();

        if ($request->room_type_id) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('room_type_id', $request->room_type_id);
            });
        }

        if ($request->month) {
            $query->where('check_in', 'like', $request->month . '%');
        }

        $bookings = $query->get()->map(function ($b) {
            return [
                'booking_code' => $b->booking_code,
                'guest_name' => $b->user?->name,
                'guest_email' => $b->user?->email,
                'room_type' => $b->room?->roomType?->name,
                'room_number' => $b->room?->room_number,
                'check_in' => $b->check_in,
                'check_out' => $b->check_out,
                'total_nights' => $b->total_nights,
                'total_price' => $b->total_price,
                'status' => strtoupper($b->status),
            ];
        });

        $timestamp = now()->format('Y-m-d_H-i-s');

        return response()->json([
            'filename' => "Laporan-Reservasi-HotelCalifornia_{$timestamp}.xlsx",
            'bookings' => $bookings,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $query = Booking::with(['user', 'room.roomType'])->latest();

        if ($request->room_type_id) {
            $query->whereHas('room', fn($q) => $q->where('room_type_id', $request->room_type_id));
        }
        if ($request->month) {
            $query->where('check_in', 'like', $request->month . '%');
        }

        $bookings = $query->get();
        $totalRevenue = $bookings->where('status', '!=', 'cancelled')->sum('total_price');
        $timestamp = now()->format('Y-m-d_H-i-s');

        $pdf = Pdf::loadView('pdf.bookings-report', compact('bookings', 'totalRevenue'));
        return $pdf->download("Laporan-Keuangan-HotelCalifornia_{$timestamp}.pdf");
    }
}