@extends('layouts.app')

@section('title', 'الأسئلة الشائعة - أطلب')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <h2 class="text-danger mb-3">الأسئلة الشائعة</h2>
    <div class="mb-3">
        <h5>كم يستغرق توصيل الطلب؟</h5>
        <p class="text-muted">عادة ما يصل الطلب خلال 30 إلى 45 دقيقة حسب موقع المطعم.</p>
    </div>
    <div>
        <h5>هل تتوفر عروض خاصة على الوجبات؟</h5>
        <p class="text-muted">نعم، أي وجبة سعرها أقل من 50 شيكل يظهر بجانبها شارة "عرض خاص".</p>
    </div>
</div>
@endsection