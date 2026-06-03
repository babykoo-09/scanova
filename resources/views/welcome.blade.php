<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>SCANOVA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{

            background:
            radial-gradient(
                circle at top,
                rgba(212,175,55,.15),
                #0f0f0f 40%
            );

            color:white;

            min-height:100vh;

            overflow-x:hidden;
        }

        .hero{

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            padding:50px 20px;
        }

        .container{

            max-width:1100px;

            width:100%;

            text-align:center;
        }

        .badge{

            display:inline-block;

            padding:10px 18px;

            border:1px solid #d4af37;

            border-radius:999px;

            color:#d4af37;

            background:
            rgba(212,175,55,.08);

            margin-bottom:25px;
        }

        .logo{

            font-size:90px;

            font-weight:800;

            color:#d4af37;

            letter-spacing:5px;

            text-shadow:
            0 0 15px rgba(212,175,55,.4),
            0 0 30px rgba(212,175,55,.2);

            margin-bottom:15px;
        }

        .motto{

            font-size:36px;

            font-weight:700;

            margin-bottom:20px;
        }

        .desc{

            max-width:750px;

            margin:auto;

            color:#cfcfcf;

            line-height:1.8;

            font-size:18px;

            margin-bottom:40px;
        }

        .button-group{

            display:flex;

            justify-content:center;

            gap:15px;

            flex-wrap:wrap;

            margin-bottom:60px;
        }

        .btn{

            padding:15px 35px;

            border-radius:15px;

            text-decoration:none;

            font-weight:700;

            transition:.3s;
        }

        .btn-login{

            background:#d4af37;

            color:black;
        }

        .btn-login:hover{

            transform:translateY(-3px);

            box-shadow:
            0 0 25px rgba(
                212,
                175,
                55,
                .4
            );
        }

        .btn-register{

            border:1px solid #d4af37;

            color:#d4af37;
        }

        .btn-register:hover{

            background:#d4af37;

            color:black;
        }

        .stats{

            display:flex;

            justify-content:center;

            gap:60px;

            margin-bottom:60px;

            flex-wrap:wrap;
        }

        .stats h2{

            color:#d4af37;

            font-size:36px;
        }

        .stats span{

            color:#bdbdbd;
        }

        .features{

            display:grid;

            grid-template-columns:
            repeat(auto-fit,minmax(220px,1fr));

            gap:20px;
        }

        .feature-card{

            background:
            linear-gradient(
                145deg,
                #1c1c1c,
                #111111
            );

            border:1px solid rgba(
                212,
                175,
                55,
                .25
            );

            padding:30px;

            border-radius:20px;

            transition:.3s;
        }

        .feature-card:hover{

            transform:translateY(-8px);

            border-color:#d4af37;

            box-shadow:
            0 0 25px rgba(
                212,
                175,
                55,
                .2
            );
        }

        .feature-icon{

            font-size:40px;

            margin-bottom:15px;
        }

        .feature-title{

            color:#d4af37;

            font-size:20px;

            font-weight:600;

            margin-bottom:10px;
        }

        .feature-desc{

            color:#cfcfcf;

            font-size:14px;

            line-height:1.7;
        }

        @media(max-width:768px){

            .logo{

                font-size:55px;
            }

            .motto{

                font-size:24px;
            }

            .desc{

                font-size:15px;
            }

            .stats{

                gap:30px;
            }

        }

    </style>

</head>

<body>

<div class="hero">

    <div class="container">

        <div class="badge">

            Smart Receipt Scanner

        </div>

        <div class="logo">

            SCANOVA

        </div>

        <div class="motto">

            Lindungi Uang Anda,<br>
            Lindungi Masa Depan Anda.

        </div>

        <div class="desc">

            Scanova membantu Anda mengelola pengeluaran dengan lebih mudah.
            Cukup unggah struk, lihat statistik pengeluaran,
            simpan riwayat transaksi, dan dapatkan rekomendasi
            penghematan berdasarkan aktivitas keuangan Anda.

        </div>

        <div class="button-group">

            <a href="{{ route('login') }}"
               class="btn btn-login">

                Login

            </a>

            <a href="{{ route('register') }}"
               class="btn btn-register">

                Register

            </a>

        </div>

        <div class="stats">

            <div>

                <h2>100+</h2>

                <span>Struk Diproses</span>

            </div>

            <div>

                <h2>95%</h2>

                <span>Akurasi OCR</span>

            </div>

            <div>

                <h2>24/7</h2>

                <span>Akses Data</span>

            </div>

        </div>

        <div class="features">

            <div class="feature-card">

                <div class="feature-icon">
                    🧾
                </div>

                <div class="feature-title">
                    Scan Struk
                </div>

                <div class="feature-desc">

                    Simpan data pengeluaran secara otomatis dari foto struk.

                </div>

            </div>

            <div class="feature-card">

                <div class="feature-icon">
                    📊
                </div>

                <div class="feature-title">
                    Statistik
                </div>

                <div class="feature-desc">

                    Pantau pengeluaran bulanan melalui grafik interaktif.

                </div>

            </div>

            <div class="feature-card">

                <div class="feature-icon">
                    🤖
                </div>

                <div class="feature-title">
                    AI Tips
                </div>

                <div class="feature-desc">

                    Dapatkan rekomendasi penghematan berdasarkan data Anda.

                </div>

            </div>

            <div class="feature-card">

                <div class="feature-icon">
                    🔒
                </div>

                <div class="feature-title">
                    Data Aman
                </div>

                <div class="feature-desc">

                    Setiap pengguna hanya dapat mengakses datanya sendiri.

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>
