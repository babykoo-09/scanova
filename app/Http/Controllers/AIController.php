<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Expense;

class AIController extends Controller
{
    public function tips()
{
    $expenses = Expense::where(
        'user_id',
        Auth::id()
    )->get();

    $total = $expenses->sum('total_amount');

    $jumlahStruk = $expenses->count();

    if ($jumlahStruk == 0)
    {
        $tips = "
        • Belum ada data pengeluaran.
        • Upload struk terlebih dahulu.
        • Mulai catat pengeluaran harian.
        ";
    }
    elseif ($total < 100000)
    {
        $tips = "
        • Pengeluaran masih cukup rendah.
        • Pertahankan kebiasaan mencatat struk.
        • Sisihkan sebagian uang untuk tabungan.
        • Buat target tabungan mingguan.
        • Hindari pembelian impulsif.
        ";
    }
    elseif ($total < 500000)
    {
        $tips = "
        • Pengeluaran berada di tingkat sedang.
        • Coba buat anggaran mingguan.
        • Kurangi jajan yang tidak diperlukan.
        • Pisahkan kebutuhan dan keinginan.
        • Evaluasi pengeluaran terbesar bulan ini.
        ";
    }
    else
    {
        $tips = "
        • Pengeluaran cukup tinggi.
        • Tetapkan batas pengeluaran harian.
        • Prioritaskan kebutuhan utama.
        • Kurangi pembelian impulsif.
        • Sisihkan minimal 10% untuk tabungan.
        ";
    }

    return view(
        'tips',
        compact(
            'tips',
            'total',
            'jumlahStruk'
        )
    );
}
}