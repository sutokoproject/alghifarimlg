@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pt-6">
        @include('components.frontend.hero-slider', ['sliders' => $sliders])

        @include('components.frontend.kajian-rutin', ['jadwalKajians' => $jadwalKajians])

        @include('components.frontend.form-donasi')
    </div>
@endsection