





<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($wallet as $wall)
    <p>{{ $wall->wallet_id }} - {{ $wall->type}}-{{$wall->amoumt_toman}}-{{$wall->amount_gold}}-{{$wall->description}}</p>
@endforeach



