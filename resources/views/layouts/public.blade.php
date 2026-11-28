@extends('layouts.base')

@section('body')
<div class="min-h-screen flex flex-col bg-[#F8FAF7]">
    <x-public-header />

    <!-- Main Public Page Content -->
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-public-footer />

    <x-chatbot />
</div>
@endsection
