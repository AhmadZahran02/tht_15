<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tiket</title>
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; }
        .pending { background: red; }
        .progress { background: orange; }
        .resolved { background: green; }
    </style>
</head>
<body>

@include('layouts.navbar')

<h2>Daftar Tiket</h2>


<a href="/tickets/create">+ Buat Laporan</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Judul</th>
        <th>Lokasi</th>
        <th>Status</th>
        <th>Foto</th>
        @if(auth()->user()->is_admin)
            <th>Aksi (Admin)</th>
        @endif
        
    </tr>

    @foreach($tickets as $ticket)

        <tr>
            <td>
                <a href="/tickets/{{ $ticket->id }}">
                    {{ $ticket->title }}
                </a>
            </td>

            <td>{{ $ticket->location }}</td>
            <td>
                @if($ticket->status == 'Pending')
                    <span class="badge pending">Pending</span>
                @elseif($ticket->status == 'In Progress')
                    <span class="badge progress">In Progress</span>
                @else
                    <span class="badge resolved">Resolved</span>
                @endif
            </td>

             <td>
                @if($ticket->image_path)
                    <img src="{{ asset('storage/' . $ticket->image_path) }}"
                        width="100">
                @else
                    -
                @endif
            </td>

            @if(auth()->user()->is_admin)
            <td>
                <form action="/tickets/{{ $ticket->id }}/status" method="POST">
                    @csrf
                    <select name="status">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Resolved">Resolved</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>

           
            @endif
        </tr>
    @endforeach
</table>

</body>
</html>
