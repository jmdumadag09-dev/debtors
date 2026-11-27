
<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">

        {{-- Page Header --}}
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Debtors
            </h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($debtors->total()) }}
                {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        {{-- Filter Type --}}
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <label for="type"
                class="text-sm font-semibold text-stone-700 dark:text-stone-300">
                Filter Type:
            </label>

            <form method="GET" action="{{ route('debtors.index') }}">
                <select
                    name="type"
                    id="type"
                    onchange="this.form.submit()"
                    class="w-full rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm text-stone-700 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200 sm:w-56">

                    <option value="">All Types</option>
                    <option value="Personal" {{ request('type') == 'Personal' ? 'selected' : '' }}>
                        Personal
                    </option>
                    <option value="Business" {{ request('type') == 'Business' ? 'selected' : '' }}>
                        Business
                    </option>
                </select>
            </form>
        </div>

        {{-- Debtors Table --}}
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <caption class="sr-only">Debtors List</caption>

                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtors</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Balance</th>
                        <th scope="col" class="px-5 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                    @forelse ($debtors as $debtor)

                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">

                            {{-- ID --}}
                            <td class="px-5 py-4 text-stone-600 dark:text-stone-400">
                                {{ $debtor->id }}
                            </td>

                            {{-- Debtors --}}
                            <th scope="row" class="px-5 py-4 font-semibold">
                                {{ $debtor->lname }}, {{ $debtor->fname }}
                            </th>

                            {{-- Type --}}
                            <td class="px-5 py-4">
                                {{ $debtor->type }}
                            </td>

                            {{-- Terms --}}
                            <td class="px-5 py-4">
                                {{ $debtor->terms }}
                            </td>

                            {{-- Principal --}}
                            <td class="px-5 py-4 text-right tabular-nums">
                                ₱{{ number_format($debtor->principal, 2) }}
                            </td>

                            {{-- Balance --}}
                            <td class="px-5 py-4 text-right tabular-nums">
                                ₱{{ number_format($debtor->balance, 2) }}
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('debtors.show', $debtor) }}"
                                    aria-label="View {{ $debtor->fname }} {{ $debtor->lname }}"
                                    class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                No debtors to display.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        {{ $debtors->appends(request()->query())->links() }}

    </div>
</x-layouts.app>
