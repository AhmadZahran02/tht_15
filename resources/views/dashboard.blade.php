<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

@include('layouts.navbar')


<h2>Dashboard</h2>

<p>Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>

</body>
</html>
