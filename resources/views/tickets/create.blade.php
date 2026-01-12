<!DOCTYPE html>
<html>
<head>
    <title>Buat Laporan</title>
</head>
<body>

@include('layouts.navbar')

<h2>Buat Laporan Baru</h2>

<form action="/tickets" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Judul</label><br>
        <input type="text" name="title" required>
    </div>

    <div>
        <label>Deskripsi</label><br>
        <textarea name="description" required></textarea>
    </div>

    <div>
        <label>Lokasi</label><br>
        <input type="text" name="location" required>
    </div>

    <div>
        <label>Kategori</label><br>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Bukti Foto (jpg/png, max 2MB)</label><br>
        <input type="file" name="image">
    </div>

    <br>
    <button type="submit">Kirim Laporan</button>

</form>

</body>
</html>
