@extends('layouts.app')

@section('title', 'ComputerPro')

@section('content')

    @include('layouts.main')

    @include('website.brands.index')
    @include('website.categories.index')
    @include('website.products.index')

@endsection