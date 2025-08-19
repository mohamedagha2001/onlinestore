<!DOCTYPE html>
<html lang="en">


@include('front.partials.head')


<body class="animsition">

    {{-- header --}}
    @include('front.partials.header')

    <!-- Sidebar -->
    @include('front.partials.sidebar')

    <!-- Cart -->
    @include('front.partials.cart')


    @yield('content')


    <!-- Footer   -->
    @include('front.partials.footer')

    <!-- Top Button   -->
    @include('front.partials.top-button')

    @include('front.partials.scripts')




</body>

</html>