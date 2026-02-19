<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($RequestWithdraw as $request)
    <p>{{ $request->amount_toman }} - {{ $request->status }}-}-{{$request->wallet_transaction}}</p>
@endforeach

