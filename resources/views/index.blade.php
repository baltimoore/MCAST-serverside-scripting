<x-app>
    @push('styles')
        @vite('resources/css/pages/index.scss')
    @endpush

    <section id="hero">
        <img src="{{ asset('branding/logo-wide.png') }}">
        <h1>Hello there!</h1>
    </section>
</x-app>
