@extends('layouts.frontend')

@section('title', 'Kuala Seafood — Hidangan Laut Segar, Disajikan Hangat')

@section('content')

    {{-- ── HERO SECTION ── --}}
    @include('includes.frontend.hero')

    {{-- ── FEATURE STRIP ── --}}
    @include('includes.frontend.features')

    {{-- ── EXPLORE CATEGORIES ── --}}
    @include('includes.frontend.categories', ['categories' => $categories])

    {{-- ── POPULAR DISHES ── --}}
    @include('includes.frontend.popular-dishes', ['featuredMenus' => $featuredMenus])

    {{-- ── PROMO / RESERVATION BANNER ── --}}
    @include('includes.frontend.promo-banner')

    {{-- ── HOW IT WORKS ── --}}
    @include('includes.frontend.how-it-works')

@endsection
