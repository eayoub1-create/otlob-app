@extends('layouts.app')

@section('title', 'قائمة الوجبات - أطلب')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="text-danger mb-0">
        @isset($name)
            وجبات تصنيف: {{ $name }}
        @else
            قائمة الوجبات
        @endisset
    </h2>

    <div class="btn-group">
        <a href="{{ route('products.index') }}" class="btn btn-outline-danger {{ !isset($name) ? 'active' : '' }}">الكل</a>
        <a href="{{ route('products.category', 'برجر') }}" class="btn btn-outline-danger {{ (isset($name) && $name == 'برجر') ? 'active' : '' }}">برجر</a>
        <a href="{{ route('products.category', 'بيتزا') }}" class="btn btn-outline-danger {{ (isset($name) && $name == 'بيتزا') ? 'active' : '' }}">بيتزا</a>
        <a href="{{ route('products.category', 'شاورما') }}" class="btn btn-outline-danger {{ (isset($name) && $name == 'شاورما') ? 'active' : '' }}">شاورما</a>
    </div>
</div>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-md-4">
            <div @class(['card h-100 shadow-sm', 'border-danger border-2' => $loop->first, 'border-0' => !$loop->first])>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">
                            <span class="badge bg-secondary me-1">{{ $loop->iteration }}</span>
                            {{ $product['name'] }}
                        </h5>
                        <div>
                            @if($loop->first)
                                <span class="badge bg-warning text-dark">الأكثر طلباً</span>
                            @endif
                            @if($product['price'] < 50)
                                <span class="badge bg-success">عرض خاص</span>
                            @endif
                        </div>
                    </div>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $product['restaurant'] }} - {{ $product['category'] }}</h6>
                    <p class="card-text text-muted small flex-grow-1">{{ $product['description'] }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="fw-bold text-danger fs-5">{{ $product['price'] }} شيكل</span>
                        <a href="{{ route('products.show', $product['id']) }}" class="btn btn-sm btn-danger">التفاصيل</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">لا توجد وجبات في هذا التصنيف حالياً.</div>
        </div>
    @endforelse
</div>
@endsection