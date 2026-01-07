<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rating - {{ $app->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto;
            background: #f8fafc;
            color: #0f172a;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            margin-bottom: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,.05);
        }
        .btn {
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            background: #0ea5e9;
            color: white;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>⭐ Rating Pengguna</h1>
    <p>Rata-rata {{ $avgRating }}</p>

    <div class="card">
        <form method="POST">
            @csrf

            <input name="name" placeholder="Nama (opsional)">

            <select name="rating">
                @for($i=5;$i>=1;$i--)
                    <option value="{{ $i }}">{{ $i }} ⭐</option>
                @endfor
            </select>

            <textarea name="comment" placeholder="Komentar"></textarea>

            <button class="btn">Kirim</button>
        </form>
    </div>

    @foreach($reviews as $r)
        <div class="card">
            <b>{{ $r->name ?? 'Anonim' }}</b><br>
            {{ $r->rating }} ⭐
            <p>{{ $r->comment }}</p>
        </div>
    @endforeach

    <a href="/" class="btn" style="margin-top:20px">← Kembali</a>

</div>

</body>
</html>
