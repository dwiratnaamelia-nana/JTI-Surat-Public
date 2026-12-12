<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JTI Surat')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        :root{
            --jti-blue:#16288f;
            --jti-bg:#f5f7fb;
            --jti-shadow:0 8px 24px rgba(0,0,0,.06);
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

        .page-wrap{
            max-width:1366px;
            margin:auto;
        }

        .btn-jti{
            background:var(--jti-blue);
            color:#fff;
            border:0;
        }

        .btn-jti:hover{
            background:#10206f;
            color:#fff;
        }

        .card-soft{
            border:0;
            border-radius:20px;
            background:#fff;
            box-shadow:var(--jti-shadow);
        }

        @media(max-width:768px){

            .page-wrap{
                padding:0;
            }

        }

    </style>

    @stack('styles')
</head>
<body>

<main>
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>