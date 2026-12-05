@extends('layout')
@section('title', 'Регистрация')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h3>Регистрация</h3>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Логин (латиница и цифры, мин. 6)</label>
                        <input type="text" name="login" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Пароль (мин. 8 символов)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>ФИО</label>
                        <input type="text" name="fio" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Телефон</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                    <a href="{{ route('login') }}" class="btn btn-link">Уже есть аккаунт? Войти</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection