<!DOCTYPE html>
<html>

@include('layouts.navbar')

<head>
    <title>Detail Tiket</title>
</head>
<body>

<h2>{{ $ticket->title }}</h2>

<p><b>Lokasi:</b> {{ $ticket->location }}</p>
<p><b>Status:</b> {{ $ticket->status }}</p>
<p>{{ $ticket->description }}</p>

<hr>

<h3>Diskusi</h3>

@foreach($ticket->comments as $comment)
    <p>
        <b>{{ $comment->user->name }}</b> :
        {{ $comment->message }}
        <br>
        <small>{{ $comment->created_at->diffForHumans() }}</small>
    </p>
@endforeach

<hr>

<form action="/tickets/{{ $ticket->id }}/comments" method="POST">
    @csrf
    <textarea name="message" required></textarea><br>
    <button type="submit">Kirim Komentar</button>
</form>

</body>
</html>
