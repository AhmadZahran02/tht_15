<nav style="padding:10px; background:#f3f3f3; margin-bottom:20px;">
    <a href="{{ route('dashboard') }}">Dashboard</a> |

    {{-- MENU TIKET BERDASARKAN ROLE --}}
    @if(auth()->user()->is_admin)
        <a href="/tickets">Kelola Tiket</a>
    @else
        <a href="/tickets">Lihat Tiket</a>
    @endif

    {{-- ROLE / USER INFO --}}
    <span style="margin-left:15px;">
        @if(auth()->user()->is_admin)
            <strong>ADMIN</strong>
        @else
            <strong>{{ auth()->user()->name }}</strong>
        @endif
    </span>

    {{-- LOGOUT --}}
    <form action="/logout" method="POST" style="display:inline; margin-left:15px;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>
