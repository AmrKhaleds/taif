@extends('front.layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('front/css/forms.css') }}">
    <header>
        <span class="heroOverlay">
            <img src="{{ asset('front/images/product1.png') }}" alt="hero banner">
        </span>

    </header>


    <section id="orderDetails">
        <form data-aos="fade-up" id="personalDetails" class="container">
            <img src="{{ asset('front/images/navLogo.png') }}" alt="logo">

            @if(session('success'))
                <div class="alert alert-success text-center mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <button class="contact" type="reset">
                تم الطلب بنجاح
                <svg width="43" height="43" viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M21.5 0C9.6449 0 0 9.6449 0 21.5C0 33.3551 9.6449 43 21.5 43C33.3551 43 43 33.3551 43 21.5C43 9.6449 33.3551 0 21.5 0ZM21.5 39.0909C11.8002 39.0909 3.90909 31.1996 3.90909 21.5C3.90909 11.8004 11.8002 3.90909 21.5 3.90909C31.1998 3.90909 39.0909 11.8004 39.0909 21.5C39.0909 31.1996 31.1996 39.0909 21.5 39.0909Z"
                        fill="white" />
                    <path
                        d="M29.5619 13.9005L18.5052 24.9571L13.4377 19.8895C12.6745 19.1263 11.4369 19.1262 10.6736 19.8894C9.91025 20.6527 9.91025 21.8902 10.6736 22.6535L17.123 29.1033C17.4896 29.4698 17.9867 29.6758 18.505 29.6758H18.5052C19.0235 29.6758 19.5206 29.4698 19.8872 29.1034L32.326 16.6648C33.0893 15.9015 33.0893 14.664 32.326 13.9007C31.5627 13.1374 30.3252 13.1372 29.5619 13.9005Z"
                        fill="white" />
                </svg>
            </button>

            <div class="mt-4 text-center">
                <a href="{{ route('front.home') }}" class="btn btn-outline-primary">
                    العودة للصفحة الرئيسية
                </a>
            </div>
        </form>
    </section>
@endsection
