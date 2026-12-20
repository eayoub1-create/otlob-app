@extends('layouts.app')

@section('title', 'الصفحة غير موجودة - 404')

@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-danger">404</h1>
    <h3 class="mb-3">عذراً، الصفحة المطلوبة غير موجودة</h3>
    <p class="text-muted mb-4">ربما تم حذف الصفحة أو أن الرابط الذي أدخلته غير صحيح.</p>
    <a href="{{ route('home') }}" class="btn btn-danger px-4">العودة للرئيسية</a>
</div>
@endsection