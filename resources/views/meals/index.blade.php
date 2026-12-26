@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <h1>قائمة الطعام</h1>

    <p>
        <a href="{{ route('meals.index') }}">الكل</a> |
        <a href="{{ route('meals.category', 'main') }}">أطباق رئيسية</a> |
        <a href="{{ route('meals.category', 'starter') }}">مقبلات</a> |
        <a href="{{ route('meals.category', 'drink') }}">مشروبات</a>
    </p>

    <div class="row g-3">
        @forelse ($meals as $meal)
            <div class="col-md-4">
                <div @class(['card h-100', 'border-success border-3' => $loop->first])>
                    <div class="card-body">
                        <h2 class="h5">{{ $loop->iteration }}. {{ $meal['name'] }}</h2>
                        @if ($loop->first)
                            <span class="badge bg-success">طبقنا الأول</span>
                        @endif
                        @if ($meal['price'] < 50)
                            <span class="badge bg-danger">عرض خاص</span>
                        @endif
                        <p>{{ $meal['price'] }} ₪</p>
                        <a class="btn btn-outline-success" href="{{ route('meals.show', $meal['id']) }}">التفاصيل</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center">
                <img src="{{ asset('images/empty.svg') }}" alt="طبق فارغ" width="160">
                <p>لا يوجد عناصر حالياً.</p>
            </div>
        @endforelse
    </div>
@endsection
