@extends('front.master')
@section('title','Home')

@section('content')
	 <!-- categories bar -->
 

    <!-- Slider -->
    @include('front.home.slider')
    
    <!-- Banner -->
    @include('front.home.banner')
    
    
    <!-- product 1 ( sale- best seller - featured top rated) -->
    @include('front.home.product1')
   
    <!-- product  ( filter  - search ) -->
    @include('front.home.product')
@endsection