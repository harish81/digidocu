<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{config('settings.system_title')}}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

    <!-- Styles -->
    <style>
        html, body {
            background-color: #fff;
            color: #575e62;
            font-family: 'Nunito', sans-serif;
            font-weight: 200;
            height: 100vh;
            margin: 0;
            background-image: url("https://images.unsplash.com/photo-1457694587812-e8bf29a43845?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1521&q=80");
            background-repeat: no-repeat;
            background-size: cover;
        }

        .full-height {
            height: 100vh;
        }

        .flex-center {
            align-items: center;
            display: flex;
            justify-content: center;
        }

        .position-ref {
            position: relative;
        }

        .top-right {
            position: absolute;
            right: 10px;
            top: 18px;
        }

        .content {
            text-align: center;
        }

        .title {
            font-size: 84px;
        }

        .links > a {
            color: white;
            padding: 8px 25px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1rem;
            text-decoration: none;
            text-transform: uppercase;
            border: 1px solid #636b6f;
            border-radius: 5px;
        }

        .m-b-md {
            margin-bottom: 30px;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>




<div class="flex flex-col justify-center items-center h-screen">

    <div class="content flex items-center">
        <div class="title mx-auto bg-slate-300 bg-opacity-80 rounded-md p-4">
            <img src="{{asset("images/GED-IOP-Logo2.webp")}}" alt="GED - IOP">
        </div>
    </div>

    @if (Route::has('login'))
        <div class="flex items-center mt-6">
            <div class="links mx-auto">
                @auth
                    <a class="bg-sky-500 font-semibold" href="{{ route('admin.dashboard') }}">Painel</a>
                @else
                    <a class="bg-sky-600 font-bold shadow-md  hover:bg-sky-500 p-8" href="{{ route('login') }}">Entrar</a>
                @endauth
            </div>
        </div>
    @endif
</div>

</body>
</html>
