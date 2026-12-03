<?php

namespace App\Http\Controllers\Api;

use App\Events\DataChanged;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    // Helper broadcast WebSocket ke channel 'biodata'
    private function notifyChange(string $action): void
    {
        try {
            event(new DataChanged($action));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    // 1. GET: Membaca Semua Data Karyawan
    public function index(Request $request)
    {
        $query = DB::table('karyawans');

        if ($request->has('pendidikan')) {
            $query->where('pendidikan', $request->query('pendidikan'));
        }

        $karyawans = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $karyawans
        ], 200);
    }

    // 2. GET: Membaca Satu Data Karyawan berdasarkan ID
    public function show(string $id)
    {
        $karyawan = DB::table('karyawans')->where('id', $id)->first();

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Karyawan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $karyawan
        ], 200);
    }

    // 3. POST: Menyimpan Data Karyawan Baru (version awal = 1)
    public function store(Request $request)
    {
        $clientApp = $request->header('X-Client-App');

        if (!$request->has('nama') || !$request->has('telp')) {
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: Field nama dan telp wajib diisi'
            ], 400);
        }

        $newId = DB::table('karyawans')->insertGetId([
            'nama'       => $request->input('nama'),
            'alamat'     => $request->input('alamat', null),
            'telp'       => $request->input('telp'),
            'umur'       => $request->input('umur', 18),
            'pendidikan' => $request->input('pendidikan', 'SMA/SMK'),
            'version'    => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newKaryawan = DB::table('karyawans')->where('id', $newId)->first();

        // Kirim event WebSocket 'created'
        $this->notifyChange('created');

        return response()->json([
            'success'       => true,
            'message'       => 'Data karyawan berhasil dibuat',
            'client_source' => $clientApp ?? 'Unknown',
            'data'          => $newKaryawan
        ], 201);
    }

    // 4. PUT: Full Replacement + Pemeriksaan Versi (Optimistic Locking)
    public function updatePut(Request $request, string $id)
    {
        if (!$request->has('nama') || !$request->has('telp') || !$request->has('version')) {
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: PUT mewajibkan field nama, telp, dan version'
            ], 400);
        }

        $version = (int) $request->input('version');

        // Update hanya jika id DAN version cocok
        $updated = DB::table('karyawans')
            ->where('id', $id)
            ->where('version', $version)
            ->update([
                'nama'       => $request->input('nama'),
                'alamat'     => $request->input('alamat', null),
                'telp'       => $request->input('telp'),
                'umur'       => $request->input('umur', 18),
                'pendidikan' => $request->input('pendidikan', 'SMA/SMK'),
                'version'    => $version + 1,
                'updated_at' => now(),
            ]);

        // Jika 0 baris terupdate, berarti data sudah diubah perangkat lain atau terhapus
        if ($updated === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Data telah berubah atau dihapus.'
            ], 409);
        }

        $updatedData = DB::table('karyawans')->where('id', $id)->first();

        // Kirim event WebSocket 'updated'
        $this->notifyChange('updated');

        return response()->json([
            'method' => 'PUT (Full Replace)',
            'data'   => $updatedData
        ], 200);
    }

    // 5. PATCH: Partial Modification
    public function updatePatch(Request $request, string $id)
    {
        $karyawan = DB::table('karyawans')->where('id', $id)->first();

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan'
            ], 404);
        }

        $updateFields = [];
        if ($request->has('nama'))       $updateFields['nama']       = $request->input('nama');
        if ($request->has('alamat'))     $updateFields['alamat']     = $request->input('alamat');
        if ($request->has('telp'))       $updateFields['telp']       = $request->input('telp');
        if ($request->has('umur'))       $updateFields['umur']       = $request->input('umur');
        if ($request->has('pendidikan')) $updateFields['pendidikan'] = $request->input('pendidikan');

        if (!empty($updateFields)) {
            $updateFields['version']    = $karyawan->version + 1;
            $updateFields['updated_at'] = now();
            DB::table('karyawans')->where('id', $id)->update($updateFields);
            $this->notifyChange('updated');
        }

        $updatedKaryawan = DB::table('karyawans')->where('id', $id)->first();

        return response()->json([
            'method' => 'PATCH (Partial Update)',
            'data'   => $updatedKaryawan
        ], 200);
    }

    // 6. DELETE: Menghapus Data Karyawan
    public function destroy(string $id)
    {
        $karyawan = DB::table('karyawans')->where('id', $id)->first();

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan'
            ], 404);
        }

        DB::table('karyawans')->where('id', $id)->delete();

        // Kirim event WebSocket 'deleted'
        $this->notifyChange('deleted');

        return response()->noContent();
    }

    // 7. POST: Pengecekan Header Authorization
    public function bonus(Request $request)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader) {
            return response()->json([
                'success' => false,
                'message' => 'Token autentikasi tidak ditemukan'
            ], 401);
        }

        if ($authHeader === 'Bearer user-token') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Hanya Admin/HRD yang boleh memberikan bonus'
            ], 403);
        }

        if ($authHeader === 'Bearer admin-token') {
            return response()->json([
                'success' => true,
                'message' => 'Bonus karyawan berhasil diterapkan'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Token autentikasi tidak valid'
        ], 401);
    }
}