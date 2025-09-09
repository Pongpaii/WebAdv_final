@extends('frontend')
@section('css_before')
@section('navbar')
@endsection
@section('showProduct')

<div class="col-12 col-sm-3 col-md-3 mb-2">
    <div class="card" style="width: 100%;">
        <img src="{{ asset('storage/' . $card_img) }}" class="card-img-top" alt="devbanban.com">
    </div>
</div>
<div class="col-12 col-sm-8 col-md-8 mb-2">
    <h1 class="card-title">{{ $card_name }}, Price {{ number_format($card_price) }} THB. </h5>
    <p>
     <h2 >   Card Detail</h2>
        <br>
        {{ $description }}
        <br>       <br>
    
        

    </p>
</div>

@endsection

@section('footer')
@endsection

@section('js_before')
@endsection

{{-- devbanban.com --}}