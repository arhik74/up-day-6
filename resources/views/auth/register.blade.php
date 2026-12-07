@extends('layouts.app')
@section('title', 'Регистрация — Учусь.РФ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h1 class="h4 mb-3">Регистрация</h1>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Логин (латиница и цифры, от 6 символов)</label>
                    <input type="text" name="login" class="form-control" value="{{ old('login') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Телефон</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль (от 8 символов)</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Зарегистрироваться</button>
            </form>
            <a href="{{ route('login') }}" class="d-block mt-3">Уже зарегистрированы? Вход</a>
        </div></div>
    </div>
</div>
@endsection