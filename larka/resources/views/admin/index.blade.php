@extends('layout')
@section('title', 'Админ-панель')

@section('content')
<h3>Все заявки</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Пользователь</th>
            <th>Помещение</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->user->fio }}<br><small>{{ $booking->user->email }}</small></td>
            <td>{{ $booking->room->name }}</td>
            <td>{{ $booking->start_date }}</td>
            <td>{{ $booking->payment_method }}</td>
            <td>
                @if($booking->status == 'Новая')
                <span class="badge bg-info">{{ $booking->status }}</span>
                @elseif($booking->status == 'Мероприятие назначено')
                <span class="badge bg-warning">{{ $booking->status }}</span>
                @else
                <span class="badge bg-success">{{ $booking->status }}</span>
                @endif
            </td>
            <td>
                <form method="POST" action="{{ route('admin.updateStatus', $booking->id) }}">
                    @csrf
                    <select name="status" class="form-control form-control-sm">
                        <option value="Новая" {{ $booking->status == 'Новая' ? 'selected' : '' }}>Новая</option>
                        <option value="Мероприятие назначено" {{ $booking->status == 'Мероприятие назначено' ? 'selected' : '' }}>Мероприятие назначено</option>
                        <option value="Мероприятие завершено" {{ $booking->status == 'Мероприятие завершено' ? 'selected' : '' }}>Мероприятие завершено</option>
                    </select>
                    <button class="btn btn-primary btn-sm mt-1">Обновить</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection