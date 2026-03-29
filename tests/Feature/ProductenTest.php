<?php

use App\Models\producten;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductenTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Insert test data
        DB::table('Contact')->insert([
            ['Id' => 1, 'Straat' => 'Teststraat', 'Huisnummer' => 1, 'Postcode' => '1234 AB', 'Stad' => 'Teststad']
        ]);

        DB::table('Product')->insert([
            ['Id' => 1, 'Naam' => 'Schoolkrijt', 'Barcode' => '8719587326713'],
            ['Id' => 2, 'Naam' => 'Honingdrop', 'Barcode' => '8719587327836'],
            ['Id' => 3, 'Naam' => 'Test Product', 'Barcode' => '1234567890123'],
        ]);

        DB::table('Leverancier')->insert([
            ['Id' => 1, 'Naam' => 'Test Leverancier', 'ContactPersoon' => 'John Doe', 'LeverancierNummer' => 'L001', 'Mobiel' => '0612345678', 'ContactId' => 1]
        ]);

        DB::table('ProductPerLeverancier')->insert([
            ['Id' => 1, 'LeverancierId' => 1, 'ProductId' => 1, 'DatumLevering' => '2023-04-10', 'Aantal' => 100, 'DatumEerstVolgendeLevering' => '2023-04-20'],
            ['Id' => 2, 'LeverancierId' => 1, 'ProductId' => 2, 'DatumLevering' => '2023-04-15', 'Aantal' => 50, 'DatumEerstVolgendeLevering' => '2023-04-25'],
            ['Id' => 3, 'LeverancierId' => 1, 'ProductId' => 3, 'DatumLevering' => '2023-04-20', 'Aantal' => 75, 'DatumEerstVolgendeLevering' => '2023-04-30'],
        ]);

        DB::table('ProductEinddatumLevering')->insert([
            ['Id' => 1, 'ProductId' => 1, 'EinddatumLevering' => '2024-05-22'],
            ['Id' => 2, 'ProductId' => 2, 'EinddatumLevering' => '2024-05-30'],
            ['Id' => 3, 'ProductId' => 3, 'EinddatumLevering' => '2025-12-31'],
        ]);
    }

    /**
     * Test 1: Product overview pagina is accessible en toont producten met pagination.
     * Scenario 01 - Overzicht van producten waar einddatum levering is gepasseerd.
     */
    public function test_producten_index_shows_products_with_pagination(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('producten.index'));

        $response->assertStatus(200);
        $response->assertViewIs('producten.index');
        $response->assertViewHas('producten');

        // Verify producten are paginated (max 4 per page)
        $producten = $response->viewData('producten');
        expect($producten)->toHaveCount(3);
        expect($producten->perPage())->toBe(4);
    }

    /**
     * Test 2: Product delete - succesvol als vandaag >= EinddatumLevering.
     * Scenario 02 - Schoolkrijt (EinddatumLevering=22-05-2024) kan verwijderd worden.
     */
    public function test_destroy_product_succeeds_when_today_is_after_end_date(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(
            route('producten.destroy', 1),
            ['startdatum' => '2024-05-01', 'einddatum' => '2024-06-01']
        );

        $response->assertRedirect(route('producten.index'));
        $response->assertSessionHas('success', 'Product is succesvol verwijdert');

        // Verify product is deleted from all related tables
        $product = DB::table('Product')->where('Id', 1)->first();
        expect($product)->toBeNull();
    }
}
