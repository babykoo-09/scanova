@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-3">

        <div class="card-gold">

            <h6 class="gold">

                Total Pengeluaran

            </h6>

            <h3>

                Rp {{ number_format($totalExpenses) }}

            </h3>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-gold">

            <h6 class="gold">

                Jumlah Struk

            </h6>

            <h3>

                {{ $expenses->count() }}

            </h3>

        </div>

    </div>

</div>

<div class="card-gold mt-4">

    <h4 class="gold mb-3">

        Upload Struk

    </h4>

    <form action="/upload"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <input type="file"
               name="image"
               class="form-control mb-3">

        <button class="btn btn-warning">

            Upload

        </button>

    </form>

</div>

@endsection