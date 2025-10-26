@extends('layouts.app')

@section('content')
<div class="row">
   <div class="col-2">
       @component('components.sidebar', ['categories' => $categories, 'major_categories' => $major_categories])
       @endcomponent
   </div>
   <div class="col-9">
       <h1>おすすめ商品</h1>
       <div class="row">
          @foreach ($recommend_products as $recommend_product)
            <div class="col-4">
                <a href="{{ route('products.show', $recommend_product) }}">
                    @if ($recommend_product->image !== "")
                    <img src="{{ asset($recommend_product->image) }}" class="img-thumbnail">
                    @else
                    <img src="{{ asset('img/dummy.png')}}" class="img-thumbnail">
                    @endif
                </a>

            @php
            $average = $recommend_product->reviews->avg('score') ?? 0;
            $averageRoundedHalf = round($average * 2) / 2;
            $averageRoundedOne = round($average, 1);
            @endphp

                <div class="row">
                    <div class="col-12">
                        <p class="samuraimart-product-label mt-2">
                            {{ $recommend_product->name }}<br>

                             <!-- 星評価 -->
                    <div class="samuraimart-star-rating" data-rate="{{ $averageRoundedHalf }}"></div>
                    <span class="star-rating-text">{{ $averageRoundedOne }}</span><br>
                            <label>￥{{ $recommend_product->price }}</label>
                        
                       
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
           

       </div>
       
       <h1>新着商品</h1>
       
       <div class="row">
          @foreach ($recently_products as $recently_product)
                <div class="col-3">
                    <a href="{{ route('products.show', $recently_product) }}">
                        @if ($recently_product->image !== "")
                            <img src="{{ asset($recently_product->image) }}" class="img-thumbnail">
                        @else
                            <img src="{{ asset('img/dummy.png')}}" class="img-thumbnail">
                        @endif
                    </a>
                    @php
            $average = $recently_product->reviews->avg('score') ?? 0;
            $averageRoundedHalf = round($average * 2) / 2;
            $averageRoundedOne = round($average, 1);
        @endphp

                    <div class="row">
                        <div class="col-12">
                            <p class="samuraimart-product-label mt-2">
                                {{ $recently_product->name }}<br>

                               
                                <!-- 星評価 -->
                    <div class="samuraimart-star-rating" data-rate="{{ $averageRoundedHalf }}"></div>
                    <span class="star-rating-text">{{ $averageRoundedOne }}</span><br>
                                <label>￥{{ $recently_product->price }}</label>
                            <br>
                    
                           
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach

           
       </div>
   </div>
</div>
@endsection