<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($PaymentGateways as $payment)
    <p>{{ $payment->name }} - {{ $payment->code }}-{{$payment->config}}-{{$payment->is_active}}-{{$payment->priority}}
    </p>
@endforeach



