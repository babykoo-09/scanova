<!DOCTYPE html>
<html>
<head>

    <title>SCANOVA</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>

        body{
            background:#0f0f0f;
            color:white;
        }

        /* NAVBAR */
        .navbar{
            background:black;
            border-bottom:1px solid #d4af37;
        }

        .navbar-brand{
            color:#d4af37 !important;
            font-weight:700;
            letter-spacing:1px;
        }

        /* NAV LINK = BOX STYLE */
        .navbar .nav-link{
            color:white !important;
            margin:4px 6px;
            padding:6px 14px;
            border-radius:12px;
            border:1px solid transparent;
            transition:0.2s ease;
            font-weight:500;
            display:inline-block;
        }

        .navbar .nav-link:hover{
            color:#d4af37 !important;
            border:1px solid #d4af37;
            background:rgba(212,175,55,0.08);
            box-shadow:0 0 10px rgba(212,175,55,0.2);
        }

        /* ACTIVE STATE (kalau mau dipakai nanti) */
        .navbar .nav-link.active{
            border:1px solid #d4af37;
            color:#d4af37 !important;
            background:rgba(212,175,55,0.12);
        }

        /* CARD GOLD */
        .card-gold{
            background:#1a1a1a;
            border:1px solid #d4af37;
            border-radius:20px;
            padding:20px;
        }

        .gold{
            color:#d4af37;
        }

        /* HAMBURGER STYLE */
        .navbar-toggler{
            border:1px solid #d4af37;
        }

        .navbar-toggler:focus{
            box-shadow:none;
        }

        .navbar-toggler-icon{
            filter: invert(70%) sepia(40%) saturate(500%) hue-rotate(10deg);
        }

        /* MOBILE MENU */
        @media (max-width: 991px){
            .navbar-nav{
                margin-top:10px;
                background:#111;
                padding:10px;
                border-radius:12px;
                border:1px solid #333;
            }

            .navbar .nav-link{
                display:block;
                width:100%;
                margin:6px 0;
                text-align:left;
            }
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand" href="/dashboard">
            SCANOVA
        </a>

        <!-- TOGGLER (HP) -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navMenu">

            <div class="navbar-nav ms-auto">

                <a href="/dashboard" class="nav-link">
                    Dashboard
                </a>

                <a href="/history" class="nav-link">
                    Riwayat
                </a>

                <a href="/statistics" class="nav-link">
                    Statistik
                </a>

                <a href="/tips" class="nav-link">
                    Tips
                </a>

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}"
                      method="POST"
                      class="d-inline">

                    @csrf

                    <button type="submit" class="nav-link border-0 bg-transparent">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>

<!-- CONTENT -->
<div class="container mt-5">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>