<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Discount;

class DiscountController extends Controller
{
    private Discount $discountModel;

    public function __construct()
    {
        $this->discountModel = new Discount();
    }

    public function index(): void
    {
        $discounts = $this->discountModel->all('id ASC');

        $this->render('discounts/index', [
            'title' => 'Manajemen Diskon & Promosi',
            'active_tab' => 'program',
            'discounts' => $discounts,
        ]);
    }

    public function store(Request $request): void
    {
        $this->validateCsrf($request);

        $code = strtoupper(trim((string)$request->input('code')));
        $name = $request->input('name');
        $type = $request->input('type', 'percentage');
        $value = (float)$request->input('value');
        $minPurchase = (float)$request->input('min_purchase', 0);
        $maxDiscount = $request->input('max_discount') ? (float)$request->input('max_discount') : null;

        if (empty($code) || empty($name) || $value <= 0) {
            $this->flash('error', 'Kode kupon, nama promo, dan nilai diskon wajib diisi dengan benar.');
            $this->back();
        }

        $exists = $this->discountModel->findBy('code', $code);
        if ($exists) {
            $this->flash('error', "Kode promo '{$code}' sudah ada.");
            $this->back();
        }

        $this->discountModel->create([
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'value' => $value,
            'min_purchase' => $minPurchase,
            'max_discount' => $maxDiscount,
            'is_active' => 1,
        ]);

        $this->flash('success', "Diskon bertingkat '{$name}' ({$code}) berhasil ditambahkan!");
        $this->redirect('/discounts');
    }

    public function update(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $code = strtoupper(trim((string)$request->input('code')));
        $name = $request->input('name');
        $type = $request->input('type', 'percentage');
        $value = (float)$request->input('value');
        $minPurchase = (float)$request->input('min_purchase', 0);
        $maxDiscount = $request->input('max_discount') ? (float)$request->input('max_discount') : null;
        $isActive = (int)$request->input('is_active', 1);

        if (empty($code) || empty($name) || $value <= 0) {
            $this->flash('error', 'Semua isian wajib diisi dengan benar.');
            $this->back();
        }

        $this->discountModel->update($id, [
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'value' => $value,
            'min_purchase' => $minPurchase,
            'max_discount' => $maxDiscount,
            'is_active' => $isActive,
        ]);

        $this->flash('success', "Diskon '{$name}' berhasil diperbarui.");
        $this->redirect('/discounts');
    }

    public function delete(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $this->discountModel->delete($id);
        $this->flash('success', "Diskon berhasil dihapus.");
        $this->redirect('/discounts');
    }

    public function toggle(Request $request, int $id): void
    {
        $discount = $this->discountModel->find($id);
        if ($discount) {
            $newStatus = (int)$discount['is_active'] === 1 ? 0 : 1;
            $this->discountModel->update($id, ['is_active' => $newStatus]);
            $this->flash('success', "Status diskon '{$discount['name']}' berhasil diubah.");
        }
        $this->redirect('/discounts');
    }
}
