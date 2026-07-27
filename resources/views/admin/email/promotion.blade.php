@extends('admin.layouts.app')

@section('content')


    <main class="app-main" id="main" tabindex="-1">
        <div class="">
            <h1>Hello {{ $customer->name }},</h1>
            <p>{!! nl2br(e($promotionMessage)) !!}</p>
            <p>Thank you for being with us!</p>
        </div>
    </main>

@endsection