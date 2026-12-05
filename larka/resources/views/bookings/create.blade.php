@extends('layout')
@section('title', 'Новая заявка')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3>Оформление заявки на бронирование</h3>
                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Помещение</label>
                        <select name="room_id" class="form-control" required>
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Дата начала конференции</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Способ оплаты</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="Наличные">Наличные</option>
                            <option value="СБП">СБП</option>
                            <option value="Карта">Карта</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Создать заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection