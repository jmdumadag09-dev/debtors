<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">← All debtors</a>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $debtor->fname }} {{ $debtor->lname }}</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Debtor Details</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-sm text-stone-500">Address</dt><dd class="mt-1">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd></div>
                <div><dt class="text-sm text-stone-500">Phone</dt><dd class="mt-1">{{ $debtor->cell_no }}</dd></div>
                <div><dt class="text-sm text-stone-500">Email</dt><dd class="mt-1">{{ $debtor->email }}</dd></div>
                <div><dt class="text-sm text-stone-500">Credit Limit</dt><dd class="mt-1">₱{{ number_format((float) $debtor->credit_limit, 2) }}</dd></div>
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <h2 class="text-xl font-semibold">Loans</h2>
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loans for {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr><th scope="col" class="px-5 py-3 font-semibold">ID</th><th scope="col" class="px-5 py-3 font-semibold">Type</th><th scope="col" class="px-5 py-3 font-semibold">Terms</th><th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th><th scope="col" class="px-5 py-3"><span class="sr-only">Actions</span></th></tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($debtor->loans as $loan)
                            <tr>
                                <td class="px-5 py-4">{{ $loan->id }}</td><td class="px-5 py-4">{{ ucfirst($loan->type) }}</td><td class="px-5 py-4">{{ $loan->terms }}</td><td class="px-5 py-4 text-right tabular-nums">₱{{ number_format((float) $loan->principal, 2) }}</td><td class="px-5 py-4 text-right"><a class="font-semibold text-teal-700 hover:underline dark:text-teal-300" href="{{ route('loans.show', $loan) }}">View loan</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-stone-600 dark:text-stone-400">No loans recorded for this debtor.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
