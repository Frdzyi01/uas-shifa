<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    protected $productService;

    public function __construct(\App\Services\ProductApiService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $users = $this->productService->getUsers();
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $success = $this->productService->updateUserRole($id, $request->role);

        if ($success) {
            return redirect()->back()->with('success', 'Role user berhasil diperbarui');
        }
        return redirect()->back()->with('error', 'Gagal memperbarui role (API Error)');
    }

    public function destroy($id)
    {
        if (auth()->id() == $id) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus diri sendiri');
        }

        $success = $this->productService->deleteUser($id);

        if ($success) {
            return redirect()->back()->with('success', 'User berhasil dihapus');
        }
        return redirect()->back()->with('error', 'Gagal menghapus user (API Error)');
    }
}
