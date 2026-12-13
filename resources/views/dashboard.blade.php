<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ReKeep</title>
</head>

<body>
    @include('partials.navbar')

    <h1>Selamat datang di ReKeep!</h1>

    <p>Halo, {{ auth()->user()->name }}</p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

@include('partials.footer')

</body>

</html>