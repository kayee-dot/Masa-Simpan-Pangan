<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PanganController extends Controller
{
    public function index(): JsonResponse
    {
        $dataPangan = Pangan::orderBy('nama_pangan')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data komoditas pangan berhasil dimuat.',
            'data' => $dataPangan,
            'errors' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'kode_pangan' => ['required', 'string', 'max:30', 'unique:pangans,kode_pangan'],
            'nama_pangan' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:20'],
            'masa_simpan_standar_hari' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi data pangan gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $pangan = Pangan::create($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Komoditas pangan berhasil ditambahkan.',
            'data' => $pangan,
            'errors' => null,
        ], 201);
    }

    public function update(Request $request, Pangan $pangan): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'kode_pangan' => ['required', 'string', 'max:30', Rule::unique('pangans', 'kode_pangan')->ignore($pangan->id)],
            'nama_pangan' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:20'],
            'masa_simpan_standar_hari' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi perubahan data pangan gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $pangan->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Komoditas pangan berhasil diperbarui.',
            'data' => $pangan,
            'errors' => null,
        ]);
    }

    public function destroy(Pangan $pangan): JsonResponse
    {
        if ($pangan->lots()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Komoditas tidak dapat dihapus karena masih digunakan oleh data lot stok.',
                'data' => null,
                'errors' => null,
            ], 422);
        }

        $pangan->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Komoditas pangan berhasil dihapus.',
            'data' => null,
            'errors' => null,
        ]);
    }
}
