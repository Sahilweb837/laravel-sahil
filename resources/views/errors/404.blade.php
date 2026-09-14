@extends('layouts.app')

@section('title', 'Page Not Found')
@section('meta_description', 'Netcoder Technology is a leading training institute.')

@section('content')
<!-- hero section start -->
        <div class="container error-404">
            <img src="{{ asset('images/') }}/error404.png" alt="Page Not Found" loading="lazy" decoding="async">
            <h1>Oops! Page Not Found</h1>
            <p class="error-text">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
            <div class="countdown-text">Redirecting to homepage in <strong id="countdown-sec">5</strong> seconds...</div>
            <div class="error-404-btn">
                <a href="{{ url('/') }}" class="color-btn">Back To Home</a>
            </div>
        </div>
 
        <script src="{{ asset('js/main.js') }}"></script>
        <script>
            (function() {
                var seconds = 5;
                var countdownEl = document.getElementById("countdown-sec");
                var timer = setInterval(function() {
                    seconds--;
                    if (countdownEl) {
                        countdownEl.textContent = seconds;
                    }
                    if (seconds <= 0) {
                        clearInterval(timer);
                        window.location.href = "{{ url('/') }}";
                    }
                }, 1000);
            })();
        </script>
@endsection
