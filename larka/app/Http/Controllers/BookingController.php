<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Личный кабинет
    public function dashboard()
    {
        $bookings = Auth::user()->bookings()->with('room', 'review')->get();
        return view('dashboard', compact('bookings'));
    }

    // Страница создания заявки
    public function showCreate()
    {
        $rooms = Room::all();
        return view('bookings.create', compact('rooms'));
    }

    // Создание заявки
    public function create(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'payment_method' => 'required',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $validated['room_id'],
            'start_date' => $validated['start_date'],
            'payment_method' => $validated['payment_method'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка создана');
    }

    // Добавление отзыва
    public function addReview(Request $request, $id)
    {
        $request->validate(['text' => 'required']);

        Review::create([
            'user_id' => Auth::id(),
            'booking_id' => $id,
            'text' => $request->text,
        ]);

        return back()->with('success', 'Отзыв добавлен');
    }
}