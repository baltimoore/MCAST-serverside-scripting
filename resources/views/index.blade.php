<x-app>
    @push('styles')
        @vite('resources/css/pages/index.scss')
    @endpush

    <section id="hero" class="container">
        <img src="{{ asset('branding/logo-wide.png') }}">
        <h1>Hello there!</h1>
    </section>
</x-app>
