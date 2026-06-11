<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="rtl">

<!-- start head -->
@include('layouts.dashboard._head')


<body class="vertical-layout vertical-menu-modern 2-columns   menu-expanded fixed-navbar"
data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
  <!-- fixed-top-->
  <!-- header -->
  @include('layouts.dashboard._header')

  <!-- side bar -->
  @include('layouts.dashboard._sidebar')


  @yield('content')



  <!-- footer -->
  @include('layouts.dashboard._footer')

  <!-- scripts -->
  @include('layouts.dashboard._scripts')
  @stack('js')
  @yield('js')
</body>
</html>
