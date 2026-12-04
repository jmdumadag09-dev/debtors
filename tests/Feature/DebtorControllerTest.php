<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_see_the_matching_loan_type_and_terms(): void
    {
        $this->withoutVite();
        $weeklyDebtorId = $this->insertDebtor('weekly@example.test', 'Ana', 'Reyes');
        $monthlyDebtorId = $this->insertDebtor('monthly@example.test', 'Bea', 'Santos');
        $this->insertLoan($weeklyDebtorId, 'weekly', 20);
        $this->insertLoan($monthlyDebtorId, 'monthly', 12);

        $response = $this->get(route('debtors.index', ['type' => 'weekly']));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertDontSeeText('Bea Santos')
            ->assertSee('value="weekly" selected', false);

        $this->assertMatchesRegularExpression('/<td\b[^>]*>\s*Weekly\s*<\/td>/', $response->getContent());
        $this->assertMatchesRegularExpression('/<td\b[^>]*>\s*20\s*<\/td>/', $response->getContent());
    }

    public function test_guests_cannot_filter_by_an_unknown_loan_type(): void
    {
        $this->get(route('debtors.index', ['type' => 'Personal']))
            ->assertSessionHasErrors('type');
    }

    public function test_guests_can_open_the_blank_debtor_page(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertDontSeeText('Ana Reyes');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    private function insertDebtor(
        string $email = 'ana@example.test',
        string $firstName = 'Ana',
        string $lastName = 'Reyes',
    ): int {
        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => $email,
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId, string $type, int $terms): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => '1000.00',
            'terms' => $terms,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }
}
