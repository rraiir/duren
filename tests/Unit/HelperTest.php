<?php

namespace Tests\Unit;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Review;
use PHPUnit\Framework\TestCase;

class HelperTest extends TestCase
{
    public function test_update_form_requests_reuse_store_validation_rules(): void
    {
        $this->assertTrue(is_subclass_of(UpdateProductRequest::class, StoreProductRequest::class));
        $this->assertTrue(is_subclass_of(UpdateArticleRequest::class, StoreArticleRequest::class));
    }
    public function test_phone_normalization_handles_standard_indonesian_formats(): void
    {
        $this->assertSame('6281234567890', normalizePhoneNumber('0812-3456-7890'));
        $this->assertSame('6281234567890', normalizePhoneNumber('+62 812 3456 7890'));
        $this->assertSame('6281234567890', normalizePhoneNumber('81234567890'));
        $this->assertSame('6281234567890', normalizePhoneNumber('6281234567890'));
    }

    public function test_rupiah_formatting_and_parsing(): void
    {
        $this->assertSame('Rp 250.000', numberToRupiah(250000));
        $this->assertSame(250000, rupiahToNumber('Rp 250.000'));
    }

    public function test_product_rating_uses_eager_loaded_reviews_and_defaults_to_zero(): void
    {
        $emptyProduct = new Product();
        $emptyProduct->setRelation('reviews', collect());
        $this->assertSame(0, $emptyProduct->review_count);
        $this->assertSame(0.0, $emptyProduct->average_rating);

        $ratedProduct = new Product();
        $ratedProduct->setRelation('reviews', collect([
            new Review(['rating' => 5]),
            new Review(['rating' => 4]),
        ]));
        $this->assertSame(2, $ratedProduct->review_count);
        $this->assertSame(4.5, $ratedProduct->average_rating);
    }
}
