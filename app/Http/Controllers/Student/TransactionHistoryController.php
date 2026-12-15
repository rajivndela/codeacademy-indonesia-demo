<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionHistoryController extends Controller
{
    public function __invoke(Request $request): View
    {
        $transactions = $request->user()
            ->transactions()
            ->with('plan')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('student.transactions.index', compact('transactions'));
    }
}
