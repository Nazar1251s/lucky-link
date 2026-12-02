<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>
@if (session('status'))
    <p>{{ session('status') }}</p>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf
    <input name="username" placeholder="Username" value="{{ old('username') }}">
    <input name="phone_number" placeholder="Phonenumber" value="{{ old('phone_number') }}">
    <button type="submit">Register</button>
</form>

@foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
@endforeach
</body>
</html>
