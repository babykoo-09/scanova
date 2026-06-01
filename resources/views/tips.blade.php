@extends('layouts.app')

@section('content')

<div class="card-gold">

    <h2 class="gold mb-4">

        🤖 Financial Tips

    </h2>

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="stat-box">

                <h5>Total Pengeluaran</h5>

                <h2>

                    Rp {{ number_format($total) }}

                </h2>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="stat-box">

                <h5>Jumlah Struk</h5>

                <h2>

                    {{ $jumlahStruk }}

                </h2>

            </div>

        </div>

    </div>

    <div class="tips-box">

        <h4 class="mb-3">

            Saran Penghematan

        </h4>

        {!! nl2br($tips) !!}

    </div>

</div>

<style>

.card-gold{
    background:#1a1a1a;
    border:1px solid #d4af37;
    border-radius:20px;
    padding:30px;
    color:white;
}

.gold{
    color:#d4af37;
}

.stat-box{
    background:linear-gradient(
        135deg,
        #d4af37,
        #aa7c11
    );

    color:black;

    padding:20px;

    border-radius:15px;

    text-align:center;
}

.tips-box{
    background:#222;
    border-left:5px solid #d4af37;
    padding:20px;
    border-radius:10px;
    font-size:18px;
    line-height:2;
}

</style>

@endsection