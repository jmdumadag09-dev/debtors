<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Loan::with('debtor');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $loans = $query->latest('id')->paginate(25)->withQueryString();

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $loan->load(['debtor', 'paymentSchedules.paidPaymentSchedules.payment']);
        $payments = $loan->paymentSchedules
            ->flatMap(fn ($schedule) => $schedule->paidPaymentSchedules)
            ->groupBy('payment_id')
            ->map(fn ($entries) => (object) [
                'payment' => $entries->first()->payment,
                'amount' => $entries->sum('amount'),
            ])
            ->sortByDesc(fn ($entry) => $entry->payment?->paid_at);

        return view('loans.show', compact('loan', 'payments'));
    }
}
