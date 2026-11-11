<?php

namespace Tests\Unit;

use App\Core\Env;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Product;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class ModelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Env::load(dirname(__DIR__, 2) . '/.env');
    }

    public function testUserAndProfileOneToOneRelationship(): void
    {
        $userModel = new User();
        $admin = $userModel->findWithProfile(1);

        $this->assertNotNull($admin);
        $this->assertEquals('admin', $admin['username']);
        $this->assertEquals('admin', $admin['role']);
        $this->assertNotEmpty($admin['full_name']);
    }

    public function testProductBelongsToBrandAndCategory(): void
    {
        $productModel = new Product();
        $product = $productModel->findWithRelations(1);

        $this->assertNotNull($product);
        $this->assertEquals('WAT-SEI-001', $product['code']);
        $this->assertEquals('Seiko', $product['brand_name']);
        $this->assertEquals('Automatic Watch', $product['category_name']);
    }

    public function testCategoryAndBrandCounts(): void
    {
        $catModel = new Category();
        $categories = $catModel->getAllWithProductCount();
        $this->assertNotEmpty($categories);

        $brandModel = new Brand();
        $brands = $brandModel->getAllWithProductCount();
        $this->assertNotEmpty($brands);
    }

    public function testDiscountLookupByCode(): void
    {
        $discountModel = new Discount();
        $promo = $discountModel->findActiveByCode('PROMO10');

        $this->assertNotNull($promo);
        $this->assertEquals('percentage', $promo['type']);
        $this->assertEquals(10.0, (float)$promo['value']);
    }

    public function testCustomerSearch(): void
    {
        $customerModel = new Customer();
        $results = $customerModel->search('Budi');

        $this->assertNotEmpty($results);
        $this->assertEquals('Budi Santoso', $results[0]['name']);
    }
}
