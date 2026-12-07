@extends('layouts.app')
@section('title', 'Вход — Учусь.РФ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h1 class="h4 mb-3">Вход</h1>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Логин</label>
                    <input type="text" name="login" class="form-control" value="{{ old('login') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Войти</button>
            </form>
            <a href="{{ route('register') }}" class="d-block mt-3">Еще не зарегистрированы? Регистрация</a>
        </div></div>
    </div>
</div>
@endsection