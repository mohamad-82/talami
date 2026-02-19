
<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($BankAccountVerification as $bank)
    <p>{{ $bank->bank_account_id }} - {{ $bank->status}}-{{$bank->provider}}-{{$bank->reference_id}}
        -{{$bank->response_data}}-{{$bank->verified_at}}</p>
@endforeach


