@extends('layouts.app')


@php
    $hideLaravelNavbar = true;
@endphp

@section('content')
    @include('partials.navbar')
    @include('components.pricing-section')
@endsection