<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    private Product $productModel;
    private Brand $brandModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->brandModel = new Brand();
        $this->categoryModel = new Category();
    }

    public function index(Request $request): void
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id') ? (int)$request->input('category_id') : null;
        $brandId = $request->input('brand_id') ? (int)$request->input('brand_id') : null;

        $products = $this->productModel->getAllWithRelations($search, $categoryId, $brandId);
        $categories = $this->categoryModel->all('name ASC');
        $brands = $this->brandModel->all('name ASC');

        $this->render('products/index', [
            'title' => 'Manajemen Produk Jam Tangan',
            'active_tab' => 'manage',
            'manage_section' => 'products',
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'search' => $search,
            'categoryId' => $categoryId,
            'brandId' => $brandId,
        ]);
    }

    public function create(): void
    {
        $categories = $this->categoryModel->all('name ASC');
        $brands = $this->brandModel->all('name ASC');

        $this->render('products/create', [
            'title' => 'Tambah Jam Tangan Baru',
            'active_tab' => 'manage',
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function store(Request $request): void
    {
        $this->validateCsrf($request);

        $code = $request->input('code');
        $name = $request->input('name');
        $brandId = (int)$request->input('brand_id');
        $categoryId = (int)$request->input('category_id');
        $costPrice = (float)$request->input('cost_price');
        $sellingPrice = (float)$request->input('selling_price');
        $stock = (int)$request->input('stock');
        $minStock = (int)$request->input('min_stock', 3);
        $gender = $request->input('gender', 'Unisex');
        $movement = $request->input('movement_type', 'Automatic');
        $strap = $request->input('strap_material');
        $waterResist = $request->input('water_resistance');
        $caseDiameter = $request->input('case_diameter');
        $warranty = (int)$request->input('warranty_months', 12);
        $desc = $request->input('description');

        if (empty($code) || empty($name) || $brandId <= 0 || $categoryId <= 0 || $sellingPrice <= 0) {
            $this->flash('error', 'Semua kolom bertanda bintang (*) wajib diisi dengan benar.');
            $this->back();
        }

        // Cek duplikasi kode SKU
        $existing = $this->productModel->findBy('code', $code);
        if ($existing) {
            $this->flash('error', "Kode SKU '{$code}' sudah digunakan oleh produk lain.");
            $this->back();
        }

        // Handle upload image jika ada
        $imageName = $this->handleImageUpload($request->file('image'));

        $this->productModel->create([
            'code' => $code,
            'name' => $name,
            'brand_id' => $brandId,
            'category_id' => $categoryId,
            'gender' => $gender,
            'movement_type' => $movement,
            'case_diameter' => $caseDiameter,
            'water_resistance' => $waterResist,
            'strap_material' => $strap,
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'stock' => $stock,
            'min_stock' => $minStock,
            'warranty_months' => $warranty,
            'image' => $imageName,
            'description' => $desc,
            'is_active' => 1,
        ]);

        $this->flash('success', "Jam tangan '{$name}' berhasil ditambahkan ke inventaris!");
        $this->redirect('/manage/products');
    }

    public function edit(Request $request, int $id): void
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            $this->flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/manage/products');
        }

        $categories = $this->categoryModel->all('name ASC');
        $brands = $this->brandModel->all('name ASC');

        $this->render('products/edit', [
            'title' => 'Edit Jam Tangan - ' . $product['name'],
            'active_tab' => 'manage',
            'manage_section' => 'products',
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function update(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $product = $this->productModel->find($id);
        if (!$product) {
            $this->flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/manage/products');
        }

        $code = $request->input('code');
        $name = $request->input('name');
        $brandId = (int)$request->input('brand_id');
        $categoryId = (int)$request->input('category_id');
        $costPrice = (float)$request->input('cost_price');
        $sellingPrice = (float)$request->input('selling_price');
        $stock = (int)$request->input('stock');
        $minStock = (int)$request->input('min_stock', 3);
        $gender = $request->input('gender', 'Unisex');
        $movement = $request->input('movement_type', 'Automatic');
        $strap = $request->input('strap_material');
        $waterResist = $request->input('water_resistance');
        $caseDiameter = $request->input('case_diameter');
        $warranty = (int)$request->input('warranty_months', 12);
        $desc = $request->input('description');
        $isActive = (int)$request->input('is_active', 1);

        // Cek duplikasi SKU pada produk lain
        $duplicate = $this->productModel->fetchOne("SELECT id FROM products WHERE code = :code AND id != :id LIMIT 1", [
            'code' => $code,
            'id' => $id,
        ]);
        if ($duplicate) {
            $this->flash('error', "Kode SKU '{$code}' telah digunakan produk lain.");
            $this->back();
        }

        $imageName = $product['image'];
        $uploaded = $this->handleImageUpload($request->file('image'));
        if ($uploaded) {
            $imageName = $uploaded;
        }

        $this->productModel->update($id, [
            'code' => $code,
            'name' => $name,
            'brand_id' => $brandId,
            'category_id' => $categoryId,
            'gender' => $gender,
            'movement_type' => $movement,
            'case_diameter' => $caseDiameter,
            'water_resistance' => $waterResist,
            'strap_material' => $strap,
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'stock' => $stock,
            'min_stock' => $minStock,
            'warranty_months' => $warranty,
            'image' => $imageName,
            'description' => $desc,
            'is_active' => $isActive,
        ]);

        $this->flash('success', "Informasi jam tangan '{$name}' berhasil diperbarui!");
        $this->redirect('/manage/products');
    }

    public function delete(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $product = $this->productModel->find($id);
        if ($product) {
            // Cek apakah produk memiliki riwayat transaksi
            $txCount = (int)($this->productModel->fetchOne("SELECT COUNT(*) as count FROM transaction_items WHERE product_id = :pid", ['pid' => $id])['count'] ?? 0);
            if ($txCount > 0) {
                // Non-aktifkan produk alih-alih hard delete agar integritas data transaksi tetap terjaga
                $this->productModel->update($id, ['is_active' => 0]);
                $this->flash('warning', "Produk '{$product['name']}' memiliki riwayat transaksi sehingga statusnya diubah menjadi Non-Aktif.");
            } else {
                $this->productModel->delete($id);
                $this->flash('success', "Produk '{$product['name']}' berhasil dihapus secara permanen.");
            }
        }

        $this->redirect('/manage/products');
    }

    private function handleImageUpload(?array $file): ?string
    {
        if (!$file || empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExts)) {
            return null;
        }

        $filename = 'watch_' . uniqid() . '.' . $ext;
        $targetDir = dirname(__DIR__, 2) . '/public/uploads/products/';

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetPath = $targetDir . $filename;
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $filename;
        }

        return null;
    }
}
