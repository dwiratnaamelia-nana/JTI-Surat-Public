<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JTI Surat')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root{
            --jti-blue:#132b90;
            --jti-bg:#ffffff;
            --jti-shadow:0 4px 14px rgba(0,0,0,.12);
        }

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            background:var(--jti-bg);
            font-family: Arial, Helvetica, sans-serif;
        }

        a{
            text-decoration:none;
        }

        /* layout tetap sama */
        .page-wrap{
            max-width:1366px;
            margin:0 auto;
            padding:20px;
        }

        .btn-jti{
            background:var(--jti-blue);
            color:#fff;
            border:0;
        }

        .btn-jti:hover{
            background:#0f2376;
            color:#fff;
        }

        .text-jti{
            color:var(--jti-blue);
        }

        .card-soft{
            border:0;
            border-radius:16px;
            box-shadow:0 10px 25px rgba(10,31,111,.08);
        }

        @media (max-width: 768px){
            .page-wrap{
                padding:14px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- ❌ TIDAK ADA NAVBAR DI SINI -->

    <main>
        @yield('content')
    </main>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>