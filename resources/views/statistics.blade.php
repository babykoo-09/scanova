@extends('layouts.app')

@section('content')

<div class="card-gold">

    <h2 class="gold mb-4">
        Statistik Pengeluaran
    </h2>

    <hr>

    <div class="row mb-5">

        <div class="col-md-3">
            <div class="stat-box">
                <h6>Total</h6>
                <h4>Rp {{ number_format($total) }}</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-box">
                <h6>Jumlah Struk</h6>
                <h4>{{ $count }}</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-box">
                <h6>Rata-rata</h6>
                <h4>Rp {{ number_format($average) }}</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-box">
                <h6>Tertinggi</h6>
                <h4>Rp {{ number_format($highest) }}</h4>
            </div>
        </div>

    </div>

    <div class="card bg-dark border-warning p-4">

        <h4 class="text-warning mb-4">

            Grafik Pengeluaran Bulanan

        </h4>

        <canvas id="expenseChart"></canvas>

    </div>

</div>

<style>

.stat-box{
    background:#111827;
    border:1px solid #d4af37;
    border-radius:15px;
    padding:20px;
    text-align:center;
    color:white;
}

.stat-box h6{
    color:#d4af37;
}

</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const labels = [

@foreach($monthlyData as $data)

'{{ date("F", mktime(0,0,0,$data->month,1)) }}',

@endforeach

];

const totals = [

@foreach($monthlyData as $data)

{{ $data->total }},

@endforeach

];

new Chart(
    document.getElementById('expenseChart'),
    {
        type:'bar',

        data:{
            labels:labels,

            datasets:[{
                label:'Pengeluaran',

                data:totals,

                borderWidth:2,

                backgroundColor:
                    'rgba(212,175,55,0.8)',

                borderColor:
                    '#d4af37'
            }]
        },

        options:{
            responsive:true,

            plugins:{
                legend:{
                    labels:{
                        color:'white'
                    }
                }
            },

            scales:{
                x:{
                    ticks:{
                        color:'white'
                    }
                },

                y:{
                    ticks:{
                        color:'white'
                    }
                }
            }
        }
    }
);

</script>

@endsection
