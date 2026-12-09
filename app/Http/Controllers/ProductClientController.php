<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductClientController extends Controller
{
    private string $baseUrl;
    private string $assetUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            (string) config('services.api.url'),
            '/'
        );

        $this->assetUrl = rtrim(
            (string) config(
                'services.api.asset_url',
                preg_replace('#/api$#', '', $this->baseUrl)
            ),
            '/'
        );
    }

    // Membuat HTTP request dengan API Token
    private function apiRequest(int $timeout = 10): PendingRequest
    {
        return Http::timeout($timeout)
            ->acceptJson()
            ->withToken((string) config('services.api_token'));
    }

    // Membuat URL gambar produk
    private function imageUrl(?string $path): ?string
    {
        return $path
            ? $this->assetUrl . '/storage/' . ltrim($path, '/')
            : null;
    }

    // Mengirim gambar ke API
    private function attachImage($request, Request $form)
    {
        if (!$form->hasFile('image')) {
            return $request;
        }

        $file = $form->file('image');

        return $request->attach(
            'image',
            file_get_contents($file->getRealPath()),
            $file->getClientOriginalName()
        );
    }

    // Mengambil pesan error dari API
    private function validationErrors($response): array
    {
        $errors = $response->json('errors', []);

        if (is_array($errors) && count($errors)) {
            return collect($errors)
                ->map(fn ($messages) => is_array($messages)
                    ? $messages
                    : [$messages])
                ->all();
        }

        return [
            'api' => [
                $response->json('message')
                ?? 'API mengembalikan status HTTP ' . $response->status()
            ]
        ];
    }

    // MENAMPILKAN DAFTAR PRODUK
    public function index(Request $request)
    {
        $products = [];
        $error = null;

        try {
            $response = $this->apiRequest()
                ->get($this->baseUrl . '/products', [
                    'search' => $request->string('search')->trim()->toString(),
                ]);

            if ($response->successful()) {
                $products = collect($response->json('data', []))
                    ->map(function ($product) {
                        $product['image_url'] = $this->imageUrl(
                            $product['image'] ?? null
                        );

                        return $product;
                    })
                    ->all();
            } else {
                $error = $response->json('message')
                    ?? 'API mengembalikan status HTTP ' . $response->status();
            }

        } catch (ConnectionException $e) {
            $error = 'Tidak dapat terhubung ke API. Pastikan server API aktif.';

        } catch (\Throwable $e) {
            report($e);
            $error = 'Terjadi kesalahan saat mengambil data produk dari API.';
        }

        return view('products_client.index', compact('products', 'error'));
    }

    // HALAMAN TAMBAH PRODUK
    public function create()
    {
        return view('products_client.create');
    }

    // MENYIMPAN PRODUK
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        unset($validated['image']);

        try {
            $http = $this->attachImage(
                $this->apiRequest(20),
                $request
            );

            $response = $http->post(
                $this->baseUrl . '/products',
                $validated
            );

            if ($response->successful()) {
                return redirect()
                    ->route('client.products.index')
                    ->with('success', $response->json('message')
                        ?? 'Produk berhasil ditambahkan.');
            }

            return back()
                ->withInput()
                ->withErrors($this->validationErrors($response));

        } catch (ConnectionException $e) {
            return back()
                ->withInput()
                ->with('error', 'Koneksi ke API gagal. Pastikan server API aktif.');

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengirim produk ke API.');
        }
    }

    // MENAMPILKAN DETAIL PRODUK UNTUK EDIT
    public function edit(string $id)
    {
        try {
            $response = $this->apiRequest()
                ->get($this->baseUrl . '/products/' . $id);

            if ($response->successful() && $response->json('data')) {
                $product = $response->json('data');

                $product['image_url'] = $this->imageUrl(
                    $product['image'] ?? null
                );

                return view('products_client.edit', compact('product'));
            }

            return redirect()
                ->route('client.products.index')
                ->with('error', $response->json('message')
                    ?? 'Produk tidak ditemukan pada API.');

        } catch (ConnectionException $e) {
            return redirect()
                ->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal. Pastikan server API aktif.');

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('client.products.index')
                ->with('error', 'Terjadi kesalahan saat mengambil detail produk.');
        }
    }

    // MEMPERBARUI PRODUK
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        unset($validated['image']);

        try {
            // Method spoofing untuk upload gambar
            $validated['_method'] = 'PUT';

            $http = $this->attachImage(
                $this->apiRequest(20),
                $request
            );

            $response = $http->post(
                $this->baseUrl . '/products/' . $id,
                $validated
            );

            if ($response->successful()) {
                return redirect()
                    ->route('client.products.index')
                    ->with('success', $response->json('message')
                        ?? 'Produk berhasil diperbarui.');
            }

            return back()
                ->withInput()
                ->withErrors($this->validationErrors($response));

        } catch (ConnectionException $e) {
            return back()
                ->withInput()
                ->with('error', 'Koneksi ke API gagal. Pastikan server API aktif.');

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui produk.');
        }
    }

    // MENGHAPUS PRODUK
    public function destroy(string $id)
    {
        try {
            $response = $this->apiRequest()
                ->delete($this->baseUrl . '/products/' . $id);

            if ($response->successful()) {
                return redirect()
                    ->route('client.products.index')
                    ->with('success', $response->json('message')
                        ?? 'Produk berhasil dihapus.');
            }

            return back()->with(
                'error',
                $response->json('message')
                ?? 'API gagal menghapus produk (HTTP '
                . $response->status() . ').'
            );

        } catch (ConnectionException $e) {
            return back()
                ->with('error', 'Koneksi ke API gagal. Pastikan server API aktif.');

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Terjadi kesalahan saat menghapus produk.');
        }
    }
}
