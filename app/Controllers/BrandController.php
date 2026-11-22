<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    private Brand $brandModel;

    public function __construct()
    {
        $this->brandModel = new Brand();
    }

    public function index(): void
    {
        $brands = $this->brandModel->getAllWithProductCount();

        $this->render('brands/index', [
            'title' => 'Brand & Manufaktur Jam Tangan',
            'active_tab' => 'manage',
            'manage_section' => 'brands',
            'brands' => $brands,
        ]);
    }

    public function store(Request $request): void
    {
        $this->validateCsrf($request);

        $name = $request->input('name');
        $country = $request->input('country');
        $description = $request->input('description');

        if (empty($name)) {
            $this->flash('error', 'Nama brand wajib diisi.');
            $this->back();
        }

        $this->brandModel->create([
            'name' => $name,
            'country' => $country,
            'description' => $description,
        ]);

        $this->flash('success', "Brand '{$name}' berhasil ditambahkan.");
        $this->redirect('/manage/brands');
    }

    public function update(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $name = $request->input('name');
        $country = $request->input('country');
        $description = $request->input('description');

        if (empty($name)) {
            $this->flash('error', 'Nama brand wajib diisi.');
            $this->back();
        }

        $this->brandModel->update($id, [
            'name' => $name,
            'country' => $country,
            'description' => $description,
        ]);

        $this->flash('success', "Brand berhasil diperbarui.");
        $this->redirect('/manage/brands');
    }

    public function delete(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $prodCount = (int)($this->brandModel->fetchOne("SELECT COUNT(*) as count FROM products WHERE brand_id = :id", ['id' => $id])['count'] ?? 0);
        if ($prodCount > 0) {
            $this->flash('error', "Brand tidak dapat dihapus karena masih digunakan oleh {$prodCount} produk.");
            $this->redirect('/manage/brands');
        }

        $this->brandModel->delete($id);
        $this->flash('success', "Brand berhasil dihapus.");
        $this->redirect('/manage/brands');
    }
}
