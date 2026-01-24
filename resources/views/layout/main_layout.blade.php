<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

{{-- Header --}}
<header class="text-center bg-primary text-white py-4">
    <div class="container">
        <h1>My Beautiful Website</h1>
        <nav>
            @section('sidebar')
            <a href="{{ route('home') }}" class="text-white mx-2">Home</a>
            <a href="{{ route('about') }}" class="text-white mx-2">About</a>
            @show
        </nav>
    </div>
</header>

{{-- Hero (optional: keep or move to home page only) --}}
<section class="hero text-center text-white py-5"
         style="background:url('https://source.unsplash.com/1600x400/?nature,technology') center/cover">
    <div class="container">
        <h2>Welcome to Our Page!</h2>
        <p>Explore beautiful designs with Laravel & Bootstrap</p>
    </div>
</section>


<main class="py-5">
    <div class="container">
    @if(View::hasSection('c2'))
    @yield('c2')
@else
    <h1>No content found</h1>
@endif

    </div>
</main>

{{-- Footer --}}
<footer class="bg-dark text-white text-center py-3">
    <p>&copy; {{ date('Y') }} My Beautiful Website. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
