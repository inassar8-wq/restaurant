@extends('layouts.app')

@section('title', 'أهلاً بكم في مطعم الزيتونة')

@section('content')
    <h1>أهلاً بكم في مطعم الزيتونة</h1>
    <p class="lead">أكلات بيتية فلسطينية تُحضّر يومياً.</p>
    <a class="btn btn-success" href="{{ route('meals.index') }}">تصفح قائمة الطعام</a>
@endsection
