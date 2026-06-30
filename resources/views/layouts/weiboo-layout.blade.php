<!DOCTYPE html>
<html lang="en" class="darkmode" data-theme="light">

<x-weiboo-head headTitle='{{ isset($headTitle) ? $headTitle : "" }}' css='{!! isset($css) ? $css : "" !!}'/>

<body>

    <!-- ..::Preloader Section Start Here::.. -->
    <x-weiboo-preloader />
    <!-- ..::Preloader End Here::.. -->

    <div class="anywere"></div>

    @if (!isset($header))
        <x-weiboo-header title='{{ isset($title) ? $title : "" }}' subTitle='{{ isset($subTitle) ? $subTitle : "" }}' subTitle2='{{ isset($subTitle2) ? $subTitle2 : "" }}'/>
    @endif

    @yield('content')

    @if (!isset($footer))
        <x-weiboo-footer/>
    @endif

    <x-weiboo-scroll />

    <x-weiboo-script script='{!! isset($script) ? $script : "" !!}' />

    {{-- Chatbots --}}
    @include('components.dify-chatbot')
    @include('components.custom-chatbot')

</body>

</html>