@extends('referrals::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>
        hola widget {!! config('referrals.name') !!}
    </p>
    <p>msj: {{ $msj }}</p>
@endsection
