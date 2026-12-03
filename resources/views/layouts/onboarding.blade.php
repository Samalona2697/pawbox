@extends('layouts.base')

@section('body')
<header class="ob-header">
    <div class="container container--wide">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <span>PawBox</span>
        </a>
        <div class="ob-progress" aria-label="Langkah {{ $step }} dari 3">
            Langkah {{ $step }} dari 3 &nbsp;·&nbsp; Pengenalan Box
            <div class="dots" aria-hidden="true">
                @for ($i = 1; $i <= 3; $i++)
                    <i @class(['on' => $i === $step, 'done' => $i < $step])></i>
                @endfor
            </div>
        </div>
        <form class="ob-skip-form" method="POST" action="{{ route('onboarding.skip') }}">
            @csrf
            <button class="ob-skip" type="submit" aria-label="Lewati pengenalan dan ke beranda">
                Lewati <x-icon name="x" width="18" height="18" stroke-width="2.2" />
            </button>
        </form>
    </div>
</header>

<main id="konten" class="ob-main">
    <div class="container">
        @yield('content')
    </div>
</main>

@include('partials.footer')
@endsection
