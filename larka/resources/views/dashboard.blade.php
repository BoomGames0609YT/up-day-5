@extends('layout')
@section('title', 'Личный кабинет')

@section('content')
<h3>Мои заявки</h3>

@if($bookings->isEmpty())
<p>У вас пока нет заявок. <a href="{{ route('bookings.create') }}">Создать первую</a></p>
@endif

@foreach($bookings as $booking)
<div class="card mb-3">
    <div class="card-body">
        <h5>{{ $booking->room->name }} <span class="badge bg-secondary">{{ $booking->room->type }}</span></h5>
        <p>Статус: <strong>{{ $booking->status }}</strong></p>
        <p>Дата начала: {{ $booking->start_date }} | Оплата: {{ $booking->payment_method }}</p>

        @if($booking->review)
        <div class="alert alert-info">Ваш отзыв: {{ $booking->review->text }}</div>
        @else
        <form method="POST" action="{{ route('reviews.store', $booking->id) }}" class="mt-2">
            @csrf
            <textarea name="text" class="form-control mb-2" placeholder="Ваш отзыв" required></textarea>
            <button class="btn btn-primary btn-sm">Добавить отзыв</button>
        </form>
        @endif
    </div>
</div>
@endforeach
@endsection