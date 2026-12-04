<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div><a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">← All loans</a><h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1><p class="mt-1 text-stone-600 dark:text-stone-400">For <a class="font-semibold text-teal-700 hover:underline dark:text-teal-300" href="{{ route('debtors.show', $loan->debtor) }}">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</a></p></div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900"><h2 class="text-xl font-semibold">Loan Details</h2><dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4"><div><dt class="text-sm text-stone-500">Type</dt><dd class="mt-1">{{ ucfirst($loan->type) }}</dd></div><div><dt class="text-sm text-stone-500">Terms</dt><dd class="mt-1">{{ $loan->terms }}</dd></div><div><dt class="text-sm text-stone-500">Principal</dt><dd class="mt-1">₱{{ number_format((float) $loan->principal, 2) }}</dd></div><div><dt class="text-sm text-stone-500">Status</dt><dd class="mt-1">{{ ucfirst($loan->status) }}</dd></div></dl></section>

        <section class="flex flex-col gap-4"><h2 class="text-xl font-semibold">Payments</h2><div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900"><table class="w-full whitespace-nowrap text-left text-sm"><caption class="sr-only">Payments for loan #{{ $loan->id }}</caption><thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300"><tr><th scope="col" class="px-5 py-3 font-semibold">Date</th><th scope="col" class="px-5 py-3 font-semibold">OR No</th><th scope="col" class="px-5 py-3 font-semibold">Payee</th><th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th></tr></thead><tbody class="divide-y divide-stone-200 dark:divide-stone-800">
            @forelse ($payments as $entry)
                <tr><td class="px-5 py-4">{{ $entry->payment?->paid_at ? \Illuminate\Support\Carbon::parse($entry->payment->paid_at)->format('M j, Y') : '—' }}</td><td class="px-5 py-4">{{ $entry->payment?->receipt_no ?? '—' }}</td><td class="px-5 py-4">{{ $entry->payment?->payor ?? '—' }}</td><td class="px-5 py-4 text-right tabular-nums">₱{{ number_format((float) $entry->amount, 2) }}</td></tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td></tr>
            @endforelse
        </tbody></table></div></section>
    </div>
</x-layouts.app>
