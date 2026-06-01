@extends('layouts.app')

@section('content')

<div class="card-gold">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="gold mb-0">
            Riwayat Struk
        </h2>

        <a href="/dashboard"
           class="btn btn-warning">
            Upload Lagi
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if($expenses->count() > 0)

        <div class="row">

            @foreach($expenses as $expense)

                <div class="col-md-6 mb-4">

                    <div class="card bg-dark border-warning h-100">

                        <div class="card-body">

                            <img
                                src="{{ asset('storage/'.$expense->image_path) }}"
                                class="img-fluid rounded mb-3"
                                style="height:250px;width:100%;object-fit:cover;">

                            <h5 class="text-warning">
                                Rp {{ number_format($expense->total_amount,0,',','.') }}
                            </h5>

                            <p class="text-light mb-2">
                                {{ $expense->created_at->format('d M Y') }}
                            </p>

                            <details class="mb-3">

                                <summary class="text-warning">
                                    Lihat Lengkap
                                </summary>

                                <div class="mt-2 p-2 bg-black rounded">

                                    <pre class="text-light small mb-0">{{ $expense->raw_text }}</pre>

                                </div>

                            </details>

                            <form
                                action="/delete/{{ $expense->id }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="text-center py-5">

            <h5 class="text-secondary">
                Belum ada struk yang diupload
            </h5>

        </div>

    @endif

</div>

@endsection