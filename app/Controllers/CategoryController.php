<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    public function index(): void
    {
        $categories = $this->categoryModel->getAllWithProductCount();

        $this->render('categories/index', [
            'title' => 'Kategori Jam Tangan',
            'active_tab' => 'manage',
            'manage_section' => 'categories',
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): void
    {
        $this->validateCsrf($request);

        $name = $request->input('name');
        $description = $request->input('description');

        if (empty($name)) {
            $this->flash('error', 'Nama kategori wajib diisi.');
            $this->back();
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        // Cek duplikasi
        $exists = $this->categoryModel->findBy('slug', $slug);
        if ($exists) {
            $slug .= '-' . rand(10, 99);
        }

        $this->categoryModel->create([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
        ]);

        $this->flash('success', "Kategori '{$name}' berhasil ditambahkan.");
        $this->redirect('/manage/categories');
    }

    public function update(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $name = $request->input('name');
        $description = $request->input('description');

        if (empty($name)) {
            $this->flash('error', 'Nama kategori wajib diisi.');
            $this->back();
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $this->categoryModel->update($id, [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
        ]);

        $this->flash('success', "Kategori berhasil diperbarui.");
        $this->redirect('/manage/categories');
    }

    public function delete(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        // Cek apakah ada produk terhubung
        $prodCount = (int)($this->categoryModel->fetchOne("SELECT COUNT(*) as count FROM products WHERE category_id = :id", ['id' => $id])['count'] ?? 0);
        if ($prodCount > 0) {
            $this->flash('error', "Kategori tidak dapat dihapus karena masih digunakan oleh {$prodCount} produk.");
            $this->redirect('/manage/categories');
        }

        $this->categoryModel->delete($id);
        $this->flash('success', "Kategori berhasil dihapus.");
        $this->redirect('/manage/categories');
    }
}
