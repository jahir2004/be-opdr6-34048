<?php

namespace Tests\Unit;

use App\Models\producten;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductenUnitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_get_producten_uit_assortiment()
    {
        // Arrange: Insert test data if needed
        DB::table('Product')->insert([
            ['Id' => 10, 'Naam' => 'TestProduct1', 'Barcode' => '1111111111111'],
            ['Id' => 11, 'Naam' => 'TestProduct2', 'Barcode' => '2222222222222'],
        ]);
        DB::table('ProductEinddatumLevering')->insert([
            ['Id' => 10, 'ProductId' => 10, 'EinddatumLevering' => '2024-01-01'],
            ['Id' => 11, 'ProductId' => 11, 'EinddatumLevering' => '2024-12-31'],
        ]);

        // Act
        $result = producten::getProductenUitAssortiment();

        // Assert
        $this->assertIsArray($result);
    }

    #[Test]
    public function it_can_get_producten_uit_assortiment_by_period()
    {
        // Arrange: Insert test data if needed
        DB::table('Product')->insert([
            ['Id' => 12, 'Naam' => 'TestProduct3', 'Barcode' => '3333333333333'],
        ]);
        DB::table('ProductEinddatumLevering')->insert([
            ['Id' => 12, 'ProductId' => 12, 'EinddatumLevering' => '2025-01-01'],
        ]);

        // Act
        $result = producten::getProductenUitAssortimentByPeriod('2024-12-01', '2025-12-31');

        // Assert
        $this->assertIsArray($result);
    }

    #[Test]
    public function it_can_get_product_by_id()
    {
        // Arrange
        DB::table('Product')->insert([
            ['Id' => 13, 'Naam' => 'TestProduct4', 'Barcode' => '4444444444444'],
        ]);
        DB::table('ProductEinddatumLevering')->insert([
            ['Id' => 13, 'ProductId' => 13, 'EinddatumLevering' => '2026-01-01'],
        ]);

        // Act
        $product = producten::getProductById(13);

        // Assert
        $this->assertNotNull($product);
        $this->assertEquals('TestProduct4', $product->Naam);
    }
}
