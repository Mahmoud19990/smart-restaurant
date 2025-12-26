@extends('layouts.main')

@section('content')
<h2>Tables QR Codes</h2>

@for($i = 1; $i <= 10; $i++)
    <div style="margin-bottom:30px;">
        <h3>Table {{ $i }}</h3>
        <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ url('/qr/table/'.$i) }}"
            alt="QR Code">
    </div>
@endfor
@endsection
