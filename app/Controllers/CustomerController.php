<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    private Customer $customerModel;

    public function __construct()
    {
        $this->customerModel = new Customer();
    }

    public function index(Request $request): void
    {
        $search = $request->input('search');
        if (!empty($search)) {
            $customers = $this->customerModel->search($search);
        } else {
            $customers = $this->customerModel->all('id DESC');
        }

        $this->render('customers/index', [
            'title' => 'Manajemen Pelanggan & Member Toko',
            'active_tab' => 'manage',
            'manage_section' => 'customers',
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function store(Request $request): void
    {
        $name = trim((string)$request->input('name'));
        $phone = trim((string)$request->input('phone'));
        $email = trim((string)$request->input('email'));
        $tier = $request->input('member_tier', 'Regular');
        $allowedTiers = ['Regular', 'Silver', 'Gold', 'VIP'];
        if (!in_array($tier, $allowedTiers, true)) {
            $tier = 'Regular';
        }

        if (empty($name)) {
            if ($request->isAjax()) {
                $this->json(['success' => false, 'message' => 'Nama member wajib diisi.'], 422);
            }
            $this->flash('error', 'Nama pelanggan wajib diisi.');
            $this->back();
        }

        $code = 'CUST-' . strtoupper(substr(uniqid(), -5));

        $id = $this->customerModel->create([
            'code' => $code,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'member_tier' => $tier,
            'total_spent' => 0.00,
        ]);

        if ($request->isAjax()) {
            $this->json([
                'success' => true,
                'message' => "Member '{$name}' ({$code}) berhasil ditambahkan!",
                'data' => [
                    'id' => $id,
                    'code' => $code,
                    'name' => $name,
                    'member_tier' => $tier,
                    'phone' => $phone,
                ]
            ]);
        }

        $this->flash('success', "Pelanggan '{$name}' ({$code}) berhasil didaftarkan.");
        $this->redirect('/manage/customers');
    }

    public function update(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $name = $request->input('name');
        $phone = $request->input('phone');
        $email = $request->input('email');
        $tier = $request->input('member_tier', 'Regular');

        if (empty($name)) {
            $this->flash('error', 'Nama pelanggan wajib diisi.');
            $this->back();
        }

        $this->customerModel->update($id, [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'member_tier' => $tier,
        ]);

        $this->flash('success', "Data pelanggan '{$name}' berhasil diperbarui.");
        $this->redirect('/manage/customers');
    }

    public function delete(Request $request, int $id): void
    {
        $this->validateCsrf($request);

        $this->customerModel->delete($id);
        $this->flash('success', "Pelanggan berhasil dihapus.");
        $this->redirect('/manage/customers');
    }
}
