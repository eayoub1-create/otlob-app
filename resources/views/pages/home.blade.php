@extends('layouts.app')

@section('title', 'الرئيسية - أطلب')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold text-danger mb-3">أهلاً بك في موقع أطلب (Otlob)</h1>
    <p class="fs-5 text-muted mb-4">اطلب وجبتك المفضلة من أشهر المطاعم وتصلك ساخنة حتى باب بيتك بأسرع وقت.</p>
    <a href="{{ route('products.index') }}" class="btn btn-danger btn-lg px-4">تصفح قائمة الوجبات</a>
</div>
@endsection