<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCANOVA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#0a0a0a;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Poppins,sans-serif;
        }

        .auth-card{
            width:450px;
            background:#151515;
            border:1px solid #d4af37;
            border-radius:20px;
            padding:40px;
            box-shadow:0 0 25px rgba(212,175,55,.15);
        }

        .logo{
            text-align:center;
            color:#d4af37;
            font-size:38px;
            font-weight:700;
            margin-bottom:30px;
        }

        label{
            color:white;
            margin-bottom:8px;
        }

        input{
            background:#222 !important;
            color:white !important;
            border:1px solid #333 !important;
        }

        .btn-gold{
            background:#d4af37;
            color:black;
            font-weight:600;
            width:100%;
        }

        .btn-gold:hover{
            background:#f1c550;
        }

        a{
            color:#d4af37;
            text-decoration:none;
        }

    </style>

</head>
<body>

<div class="auth-card">

    <div class="logo">
        SCANOVA
    </div>

    {{ $slot }}

</div>

</body>
</html>