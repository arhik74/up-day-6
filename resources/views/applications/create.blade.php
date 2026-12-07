@extends('layouts.app')
@section('title', 'Оформление заявки')

@section('content')
<h1 class="h3 mb-3">Оформление заявки</h1>
<div class="col-md-6">
    <form method="POST" action="{{ route('applications.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Курс</label>
            <select name="course_id" class="form-select" required>
                <option value="" disabled selected>Выберите курс</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->title }} ({{ $course->type }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Дата начала обучения</label>
            <input type="date" name="start_date" class="form-control"
                   value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Способ оплаты</label>
            <select name="payment_method" class="form-select" required>
                @foreach (['Наличные', 'Банковская карта', 'По счёту'] as $method)
                    <option {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Отправить заявку</button>
        <a href="{{ route('cabinet') }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection