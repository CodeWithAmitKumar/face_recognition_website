<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Face Recognition System')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>
<body style="margin:0;padding:0;">

    {{-- Success Message --}}
    <!-- @if(session('success'))
        <div style="background:#2ecc71;color:white;padding:10px;text-align:center;">
            {{ session('success') }}
        </div>
    @endif -->
<!-- 
    {{-- Error Message --}}
    @if(session('error'))
        <div style="background:#e74c3c;color:white;padding:10px;text-align:center;">
            {{ session('error') }}
        </div>
    @endif -->

    {{-- Page Content --}}
    @yield('content')

    @stack('scripts')
</body>
</html>
