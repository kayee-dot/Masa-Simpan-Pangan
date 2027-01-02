<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GudangController extends Controller
{
    public function index(): JsonResponse
    {
        $dataGudang = Gudang::orderBy('nama_gudang')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data gudang berhasil dimuat.',
            'data' => $dataGudang,
            'errors' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'kode_gudang' => ['required', 'string', 'max:30', 'unique:gudangs,kode_gudang'],
            'nama_gudang' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:150'],
            'suhu_penyimpanan' => ['nullable', 'string', 'max:50'],
            'kapasitas_kg' => ['required', 'numeric', 'gt:0'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi data gudang gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $gudang = Gudang::create($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Gudang penyimpanan berhasil ditambahkan.',
            'data' => $gudang,
            'errors' => null,
        ], 201);
    }

    public function update(Request $request, Gudang $gudang): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'kode_gudang' => ['required', 'string', 'max:30', Rule::unique('gudangs', 'kode_gudang')->ignore($gudang->id)],
            'nama_gudang' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:150'],
            'suhu_penyimpanan' => ['nullable', 'string', 'max:50'],
            'kapasitas_kg' => ['required', 'numeric', 'gt:0'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi perubahan data gudang gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $gudang->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Gudang penyimpanan berhasil diperbarui.',
            'data' => $gudang,
            'errors' => null,
        ]);
    }

    public function destroy(Gudang $gudang): JsonResponse
    {
        if ($gudang->lots()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gudang tidak dapat dihapus karena masih menampung lot stok.',
                'data' => null,
                'errors' => null,
            ], 422);
        }

        $gudang->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Gudang penyimpanan berhasil dihapus.',
            'data' => null,
            'errors' => null,
        ]);
    }
}
