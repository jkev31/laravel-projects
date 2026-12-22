<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    private $apiUrl = 'http://127.0.0.1/laravelpr/latihanapi-web/api';

    // HALAMAN LOGIN
    public function index()
    {
        return view('login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
 //       echo $request->email;
 //       echo $request->password;

        $response = Http::acceptJson()
            ->asForm()
            ->timeout(30)
            ->post(
            $this->apiUrl.'/login',
            [
                'email' => $request->email,
                'password' => $request->password
            ]
        );
     /* dd([
    'status' => $response->status(),
    'ok'     => $response->successful(),
    'failed' => $response->failed(),
    'headers'=> $response->headers(),
    'body'   => $response->body(),
    'json'   => $response->json(),
]);
*/
        if ($response->successful()) {
        $data  = $response->json() ?? [];
        $token = data_get($data, 'token')
            ?? data_get($data, 'data.token')
            ?? data_get($data, 'access_token');

        if (empty($token)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Token tidak ditemukan pada respons login');
        }

        $request->session()->regenerate();
        session(['token' => $token]);

        return redirect()->route('products.index')
            ->with('success', 'Login berhasil');
    }

    return back()
        ->withInput($request->only('email'))
        ->with('error', $response->json('message') ?? 'Login gagal (HTTP '.$response->status().')');
}

    // LOGOUT
    public function logout()
    {
        $token = session('token');

        if ($token) {
            Http::withToken($token)
                ->acceptJson()
                ->post($this->apiUrl.'/logout');
        }

        session()->forget('token');
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }

    // INDEX PRODUCTS
    public function products()
{
    $token = session('token');

    if (! $token) {
        return redirect()->route('login');
    }

    $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->get($this->apiUrl.'/products');

    if ($response->unauthorized()) {
        session()->forget('token');
        return redirect()->route('login')->with('error', 'Sesi berakhir, silakan login ulang');
    }

    if ($response->failed()) {
        return redirect()->route('login')
            ->with('error', $response->json('message') ?? 'Gagal mengambil data produk');
    }

    $body = $response->json() ?? [];
    $products = data_get($body, 'data.data')
        ?? data_get($body, 'data')
        ?? $body;

    return view('index', compact('products'));
}
    // FORM CREATE
    public function create()
    {
        if (!session('token')) {
            return redirect()->route('login');
        }

        return view('create');
    }

    // SIMPAN PRODUCT
    public function store(Request $request)
    {
        if (!session('token')) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $response = Http::withToken(session('token'))
            ->acceptJson()
            ->post($this->apiUrl . '/products', $data);

        if ($response->successful()) {
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil ditambahkan');
        }

        return back()
            ->withInput()
            ->withErrors($response->json('errors') ?? [
                'api' => $response->json('message') ?? 'Gagal menambahkan produk'
            ]);
    }

    // DETAIL PRODUCT
    public function show($id)
    {
        if (!session('token')) {
            return redirect()->route('login');
        }

        $response = Http::withToken(session('token'))
            ->acceptJson()
            ->get($this->apiUrl . '/products/' . $id);

        if ($response->failed()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak ditemukan');
        }

        $product = $response->json('data') ?? $response->json();

        return view('show', compact('product'));
    }

    // FORM EDIT
    public function edit($id)
    {
        if (!session('token')) {
            return redirect()->route('login');
        }

        $response = Http::withToken(session('token'))
            ->acceptJson()
            ->get($this->apiUrl . '/products/' . $id);

        if ($response->failed()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak ditemukan');
        }

        $product = $response->json('data') ?? $response->json();

        return view('edit', compact('product'));
    }

    // UPDATE PRODUCT
    public function update(Request $request, $id)
    {
        if (!session('token')) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $response = Http::withToken(session('token'))
            ->acceptJson()
            ->put($this->apiUrl . '/products/' . $id, $data);

        if ($response->successful()) {
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil diperbarui');
        }

        return back()
            ->withInput()
            ->withErrors($response->json('errors') ?? [
                'api' => $response->json('message') ?? 'Gagal memperbarui produk'
            ]);
    }

    // DELETE PRODUCT
    public function destroy($id)
    {
        if (!session('token')) {
            return redirect()->route('login');
        }

        $response = Http::withToken(session('token'))
            ->acceptJson()
            ->delete($this->apiUrl . '/products/' . $id);

        if ($response->successful()) {
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus');
        }

        return back()->with('error', 'Gagal menghapus produk');
    }
}