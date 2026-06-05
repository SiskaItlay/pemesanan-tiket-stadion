<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0f172a;
            color: white;
        }

        .about {
            padding: 80px 20px;
            text-align: center;
            background: linear-gradient(135deg, #0c868f, #ccd2e0);
        }

        .about h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #d0ff00;
        }

        .about p {
            max-width: 700px;
            margin: 0 auto 30px;
            line-height: 1.6;
            color: #cbd5e1;
        }

        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 40px;
        }

        .card {
            background: #f6f7f8;
            padding: 25px;
            width: 250px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            background: #334155;
        }

        .card h3 {
            color: #38bdf8;
        }

        .card p {
            font-size: 14px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>