<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::where(
            'user_id',
            Auth::id()
        )->latest()->get();

        $totalExpenses = $expenses->sum(
            'total_amount'
        );

        return view(
            'dashboard',
            compact(
                'expenses',
                'totalExpenses'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image'
        ]);

        $path = $request->file('image')
            ->store('receipts', 'public');

        $imagePath =
            storage_path('app/public/' . $path);

        $ocrText = (new TesseractOCR($imagePath))
            ->executable(
                'C:\Program Files\Tesseract-OCR\tesseract.exe'
            )
            ->run();

        $total = 0;

        $lines = explode("\n", $ocrText);

        foreach ($lines as $line)
        {
            $upperLine = strtoupper($line);

            if (
                str_contains($upperLine, 'TOTAL') ||
                str_contains($upperLine, 'GRAND TOTAL') ||
                str_contains($upperLine, 'TOTAL BELANJA') ||
                str_contains($upperLine, 'JUMLAH')
            )
            {
                preg_match('/([\d.,]+)/', $line, $match);

                if (isset($match[1]))
                {
                    $total = (int) str_replace(
                        ['.', ','],
                        '',
                        $match[1]
                    );

                    break;
                }
            }
        }

        if ($total == 0)
        {
            preg_match_all(
                '/\d+[.,]?\d*/',
                $ocrText,
                $matches
            );

            $numbers = [];

            foreach ($matches[0] as $number)
            {
                $clean = (int) str_replace(
                    ['.', ','],
                    '',
                    $number
                );

                if (
                    $clean > 1000 &&
                    $clean < 1000000
                )
                {
                    $numbers[] = $clean;
                }
            }

            if (!empty($numbers))
            {
                $total = max($numbers);
            }
        }

        Expense::create([
            'user_id' => Auth::id(),
            'image_path' => $path,
            'total_amount' => $total,
            'raw_text' => $ocrText
        ]);

        return redirect('/history')
            ->with(
                'success',
                'Struk berhasil diproses'
            );
    }

    public function history()
    {
        $expenses = Expense::where(
            'user_id',
            Auth::id()
        )->latest()->get();

        return view(
            'history',
            compact('expenses')
        );
    }

    public function statistics()
{
    $expenses = Expense::where(
        'user_id',
        Auth::id()
    )->get();

    $total = $expenses->sum('total_amount');

    $count = $expenses->count();

    $average = $count > 0
        ? $total / $count
        : 0;

    $highest =
        $expenses->max('total_amount') ?? 0;

    $monthlyData = Expense::where(
        'user_id',
        Auth::id()
    )
    ->selectRaw('MONTH(created_at) as month')
    ->selectRaw('SUM(total_amount) as total')
    ->groupBy('month')
    ->orderBy('month')
    ->get();

    return view(
        'statistics',
        compact(
            'total',
            'count',
            'average',
            'highest',
            'monthlyData'
        )
    );
}

    public function destroy($id)
    {
        $expense = Expense::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $expense->delete();

        return back()->with(
            'success',
            'Struk berhasil dihapus'
        );
    }
}
