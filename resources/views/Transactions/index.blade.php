

<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($transactions as $trans)
    <p>{{ $trans->wallet_id }} - {{ $trans->amount_toman }}-{{$trans->payment_gateway_id}}-{{$trans->data_gateway}}
        -{{$trans->status}}-{{$trans->description}}
    </p>
@endforeach




