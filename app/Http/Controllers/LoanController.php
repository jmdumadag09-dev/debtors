<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['debtor', 'paymentSchedules']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $loans = $query->latest()->paginate(10);

        return view('debtors.index', compact('loans'));
    }
}