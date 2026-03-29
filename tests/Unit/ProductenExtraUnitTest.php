<?php

namespace Tests\Unit;

use App\Models\producten;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductenExtraUnitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_null_for_non_existing_product()
    {
        // Act
        $product = producten::getProductById(9999);

        // Assert
        $this->assertNull($product);
    }
}
