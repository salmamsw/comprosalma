<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            font-family: 'Segoe UI', sans-serif;
            color: #2d3436;
        }
        .header {
            text-align: center;
            margin: 50px 0 40px;
            color: #2c3e50;
        }
        .header h1 {
            font-weight: bold;
            font-size: 2.5rem;
        }
        .card {
            border: none;
            border-radius: 15px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .card strong {
            font-size: 1.2rem;
            color: #34495e;
        }
        .card p {
            margin: 5px 0 0;
            font-size: 0.95rem;
            color: #636e72;
        }
        .footer {
            text-align: center;
            margin-top: 60px;
            padding: 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            font-size: 0.9rem;
            color: #2d3436;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👩‍💻 Daftar Peserta PKL 👨‍💻</h1>
            <p class="text-muted">Berikut adalah daftar peserta Praktik Kerja Lapangan</p>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <div class="col"><div class="card"><strong>{{ $pkl1['name'] }}</strong><p>{{ $pkl1['email'] }}</p></div></div>
            <div class="col"><div class="card"><strong>{{ $pkl2['name'] }}</strong><p>{{ $pkl2['email'] }}</p></div></div>
            <div class="col"><div class="card"><strong>{{ $pkl3['name'] }}</strong><p>{{ $pkl3['email'] }}</p></div></div>
            <div class="col"><div class="card"><strong>{{ $pkl4['name'] }}</strong><p>{{ $pkl4['email'] }}</p></div></div>
            <div class="col"><div class="card"><strong>{{ $pkl5['name'] }}</strong><p>{{ $pkl5['email'] }}</p></div></div>
            <div class="col"><div class="card"><strong>{{ $pkl6['name'] }}</strong><p>{{ $pkl6['email'] }}</p></div></div>
        </div>
        <div class="footer mt-5">
            &copy; {{ date('Y') }} Daftar PKL - All Rights Reserved.
        </div>
    </div>
</body>
</html>
