
<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($orders as $ord)
    <p>{{ $ord->user_id }} - {{ $ord->type }}-{{$ord->weight}}-{{$ord->price_per_gram}}-{{$ord->fee_amount}}
        -{{$ord->total_price}}-{{$ord->status}}</p>
@endforeach


