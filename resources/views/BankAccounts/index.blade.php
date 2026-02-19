

<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($BankAccount as $bank)
    <p>{{ $bank->user_id }} - {{ $bank->bank_name}}-{{$bank->account_number}}-{{$bank->sheba_number}}
        -{{$bank->account_holder}}-{{$bank->is_default}}-{{$bank->verified}}</p>
@endforeach




