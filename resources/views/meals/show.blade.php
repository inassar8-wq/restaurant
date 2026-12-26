@extends('layouts.app')

@section('title', $meal['name'])

@section('content')
    <h1>{{ $meal['name'] }}</h1>
    <ul class="list-group mb-3">
        <li class="list-group-item">الرقم: {{ $meal['id'] }}</li>
        <li class="list-group-item">التصنيف: {{ ['main' => 'طبق رئيسي', 'starter' => 'مقبلات', 'drink' => 'مشروب'][$meal['category']] }}</li>
        <li class="list-group-item">السعر: {{ $meal['price'] }} ₪</li>
        <li class="list-group-item">الوصف: {{ $meal['description'] }}</li>
    </ul>
    <a class="btn btn-secondary" href="{{ route('meals.index') }}">رجوع إلى القائمة</a>
@endsection
