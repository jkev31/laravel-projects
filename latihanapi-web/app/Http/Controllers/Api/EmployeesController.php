<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeesController extends Controller
{
    // 1. GET: Membaca Semua Data + Filter Query Parameter (200 OK)
    public function index(Request $request)
    {
        $query = DB::table('employees');

        // Menangkap Query Parameter: /api/employees?jabatan=staff
        if ($request->has('jabatan')) {
            $query->where('jabatan', $request->query('jabatan'));
        }

        $employees = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $employees
        ], 200);
    }

    // 2. GET: Membaca Satu Data berdasarkan ID (200 OK / 404 Not Found)
    public function show(string $id)
    {
        $employee = DB::table('employees')->where('id', $id)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Karyawan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $employee
        ], 200);
    }

    // 3. POST: Menyimpan Data Baru ke Database (201 Created / 400 Bad Request)
    public function store(Request $request)
    {
        // Memeriksa Custom Header
        $clientApp = $request->header('X-Client-App');

        // Validasi Sederhana Request Body (alamat bersifat nullable sehingga tidak wajib)
        if (!$request->has('nama') || !$request->has('telp') || !$request->has('jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: Field nama, telp, dan jabatan wajib diisi'
            ], 400);
        }

        // Insert ke database dan ambil ID barunya
        $newId = DB::table('employees')->insertGetId([
            'nama'       => $request->input('nama'),
            'alamat'     => $request->input('alamat'),
            'telp'       => $request->input('telp'),
            'jabatan'    => $request->input('jabatan'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newEmployee = DB::table('employees')->where('id', $newId)->first();

        return response()->json([
            'success'       => true,
            'message'       => 'Karyawan berhasil dibuat',
            'client_source' => $clientApp ?? 'Unknown',
            'data'          => $newEmployee
        ], 201);
    }

    // 4. PUT: Full Replacement (200 OK / 400 / 404)
    public function updatePut(Request $request, string $id)
    {
        $employee = DB::table('employees')->where('id', $id)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Pada PUT, seluruh field utama wajib dikirim untuk menggantikan data lama
        if (!$request->has('nama') || !$request->has('telp') || !$request->has('jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: PUT mewajibkan pengiriman seluruh data (minimal nama, telp, & jabatan)'
            ], 400);
        }

        DB::table('employees')->where('id', $id)->update([
            'nama'       => $request->input('nama'),
            'alamat'     => $request->input('alamat'),
            'telp'       => $request->input('telp'),
            'jabatan'    => $request->input('jabatan'),
            'updated_at' => now(),
        ]);

        $updatedData = DB::table('employees')->where('id', $id)->first();

        return response()->json([
            'method' => 'PUT (Full Replace)',
            'data'   => $updatedData
        ], 200);
    }

    // 5. PATCH: Partial Modification (200 OK / 404)
    public function updatePatch(Request $request, string $id)
    {
        $employee = DB::table('employees')->where('id', $id)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Kumpulkan hanya field yang dikirimkan di request
        $updateFields = [];
        if ($request->has('nama'))    $updateFields['nama']    = $request->input('nama');
        if ($request->has('alamat'))  $updateFields['alamat']  = $request->input('alamat');
        if ($request->has('telp'))    $updateFields['telp']    = $request->input('telp');
        if ($request->has('jabatan')) $updateFields['jabatan'] = $request->input('jabatan');

        if (!empty($updateFields)) {
            $updateFields['updated_at'] = now();
            DB::table('employees')->where('id', $id)->update($updateFields);
        }

        $updatedEmployee = DB::table('employees')->where('id', $id)->first();

        return response()->json([
            'method' => 'PATCH (Partial Update)',
            'data'   => $updatedEmployee
        ], 200);
    }

    // 6. DELETE: Menghapus Data dari Database (204 No Content / 404)
    public function destroy(string $id)
    {
        $employee = DB::table('employees')->where('id', $id)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('employees')->where('id', $id)->delete();

        return response()->noContent(); // Status Code 204 No Content
    }

    public function update(Request $request, string $id)
    {
        if ($request->isMethod('put')) {
            return $this->updatePut($request, $id);
        }

        if ($request->isMethod('patch')) {
            return $this->updatePatch($request, $id);
        }

        return response()->json([
            'success' => false,
            'message' => 'Method tidak didukung'
        ], 405);
    }
}