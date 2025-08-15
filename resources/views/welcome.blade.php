

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Welcome</title>

    <style>
        body {
            margin: 0;
            font-family: 'Nunito', sans-serif;
            background-color: #ffffff;
            color: #000000;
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

        .links>a {
            color: #000000;
            padding: 0 15px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: .1rem;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.3s;
        }

        .links>a:hover {
            color: #555555;
        }

        .title {
            font-size: 48px;
            font-weight: bold;
        }

        p {
            font-size: 18px;
            margin-top: 10px;
            color: #333333;
        }
    </style>
</head>

<body>

            <div class="flex-center position-ref full-height">

        <div class="content">
            <div class="title">
                Welcome to Contact Management
            </div>
        </div>
        @if (Route::has('login'))
            <div class="top-right links">
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</body>

</html>
