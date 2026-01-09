<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ProductApiService
{
    protected $baseUrl;
    protected $token;

    public function __construct()
    {
        // Use config instead of direct env
        $this->baseUrl = config('services.papalilo.base_url');
        $this->token = config('services.papalilo.token');
    }

    public function getAllProducts()
    {
        try {
            $response = Http::withToken($this->token)->timeout(5)->get($this->baseUrl . '/products');

            if ($response->successful()) {
                $jsonData = $response->json();
                // Check if wrapped in 'data'
                $data = isset($jsonData['data']) ? $jsonData['data'] : $jsonData;

                return array_map(fn($item) => (object)$item, $data);
            }
        } catch (\Exception $e) {
            // In production, log this.
            // throw $e; // Check requirements: "Error handling if API down".
            // We return empty array to avoid crashing, but we DO NOT MOCK.
        }

        return [];
    }

    public function getProductById($id)
    {
        // Since the API described only has GET /products, we filter from the list.
        // If the API had GET /products/{id}, we would use that.
        // We stick to the provided endpoint description.
        $products = $this->getAllProducts();

        foreach ($products as $p) {
            // Ensure ID type comparison works
            if ($p->id == $id) {
                return $p;
            }
        }

        return null;
    }
    public function getCart($userId)
    {
        try {
            $response = Http::withToken($this->token)
                ->get($this->baseUrl . '/cart', ['user_id' => $userId]);

            if ($response->successful()) {
                $jsonData = $response->json();
                $data = isset($jsonData['data']) ? $jsonData['data'] : $jsonData;
                return array_map(fn($item) => (object)$item, $data);
            }
        } catch (\Exception $e) {
            // Handle error
        }
        return [];
    }

    public function addToCart($userId, $productId)
    {
        try {
            $response = Http::withToken($this->token)
                ->post($this->baseUrl . '/cart', [
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => 1
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function checkout($userId)
    {
        try {
            $response = Http::withToken($this->token)
                ->post($this->baseUrl . '/checkout', ['user_id' => $userId]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getOrders()
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . '/admin/orders');

            if ($response->successful()) {
                $jsonData = $response->json();
                $data = isset($jsonData['data']) ? $jsonData['data'] : $jsonData;
                return array_map(fn($item) => (object)$item, $data);
            }
        } catch (\Exception $e) {
            // Handle error
        }
        return [];
    }

    public function getUsers()
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . '/admin/users');

            if ($response->successful()) {
                $jsonData = $response->json();
                $data = isset($jsonData['data']) ? $jsonData['data'] : $jsonData;
                return array_map(fn($item) => (object)$item, $data);
            }
        } catch (\Exception $e) {
            // Handle error
        }
        return [];
    }

    public function updateUserRole($id, $role)
    {
        try {
            $response = Http::withToken($this->token)
                ->patch($this->baseUrl . '/admin/users/' . $id . '/role', ['role' => $role]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function deleteUser($id)
    {
        try {
            $response = Http::withToken($this->token)
                ->delete($this->baseUrl . '/admin/users/' . $id);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function login($email, $password)
    {
        try {
            $response = Http::withToken($this->token)->post($this->baseUrl . '/login', [
                'email' => $email,
                'password' => $password
            ]);

            if ($response->successful()) {
                return $response->json(); // Expected to contain user data and/or token
            }
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }
}
