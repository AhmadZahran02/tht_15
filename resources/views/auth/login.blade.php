<form method="POST" action="/login">
@csrf
<input type="email" name="email" placeholder="Email"><br>
<input type="password" name="password" placeholder="Password"><br>
<button type="submit">Login</button>
</form>

<p style="margin-top: 10px;">
    Belum punya akun?
    <a href="{{ url('/register') }}">Daftar di sini</a>
</p>

