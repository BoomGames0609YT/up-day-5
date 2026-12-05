<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Панель администратора
    public function index()
    {
        $bookings = Booking::with('user', 'room')->get();
        return view('admin.index', compact('bookings'));
    }

    // Обновление статуса
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Новая,Мероприятие назначено,Мероприятие завершено'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Статус обновлен');
    }
}