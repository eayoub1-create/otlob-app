@extends('layouts.app')

@section('title', $product['name'] . ' - أطلب')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="text-danger mb-0">{{ $product['name'] }}</h2>
                @if($product['price'] < 50)
                    <span class="badge bg-success fs-6">عرض خاص</span>
                @endif
            </div>
            <p class="text-muted mb-2"><strong>المطعم:</strong> {{ $product['restaurant'] }}</p>
            <p class="text-muted mb-2"><strong>التصنيف:</strong> {{ $product['category'] }}</p>
            <p class="lead my-3">{{ $product['description'] }}</p>
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <span class="fs-4 fw-bold text-danger">{{ $product['price'] }} شيكل</span>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">العودة لقائمة الوجبات</a>
            </div>
        </div>
    </div>
</div>
@endsection