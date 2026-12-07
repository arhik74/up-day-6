@extends('layouts.app')
@section('title', 'Личный кабинет')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Личный кабинет</h1>
    <a href="{{ route('applications.create') }}" class="btn btn-primary">Оформить заявку</a>
</div>

<h2 class="h5">Мои заявки</h2>
<table class="table table-striped align-middle">
    <thead>
        <tr><th>Курс</th><th>Вид</th><th>Дата старта</th><th>Оплата</th><th>Статус</th></tr>
    </thead>
    <tbody>
    @forelse ($applications as $application)
        <tr>
            <td>{{ $application->course->title }}</td>
            <td>{{ $application->course->type }}</td>
            <td>{{ $application->start_date->format('d.m.Y') }}</td>
            <td>{{ $application->payment_method }}</td>
            <td><span class="badge bg-secondary">{{ $application->status }}</span></td>
        </tr>
    @empty
        <tr><td colspan="5">Заявок пока нет</td></tr>
    @endforelse
    </tbody>
</table>

<h2 class="h5 mt-4">Мои отзывы</h2>
@foreach ($reviews as $review)
    <div class="card mb-2"><div class="card-body">
        {{ $review->text }}
        <div class="text-secondary small">{{ $review->created_at->format('d.m.Y H:i') }}</div>
    </div></div>
@endforeach

<form method="POST" action="{{ route('reviews.store') }}" class="mt-3">
    @csrf
    <div class="mb-2">
        <textarea name="text" class="form-control" rows="3" placeholder="Отзыв о полученных услугах" required></textarea>
    </div>
    <button class="btn btn-outline-primary">Оставить отзыв</button>
</form>
@endsection