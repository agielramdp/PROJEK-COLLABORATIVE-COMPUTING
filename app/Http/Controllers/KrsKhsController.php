<?php

namespace App\Http\Controllers;

use App\Models\KrsKhs;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class KrsKhsController extends Controller
{
    /**
     * Dapatkan daftar KRS / KHS
     * GET /api/admin/krs-khs
     */
    public function index(Request $request)
    {
        try {
            $query = KrsKhs::query();

            if ($request->filled('type')) {
                $query->where('type', strtoupper($request->type));
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nim', 'like', "%{$search}%")
                      ->orWhere('nama', 'like', "%{$search}%")
                      ->orWhere('prodi', 'like', "%{$search}%")
                      ->orWhere('semester', 'like', "%{$search}%");
                });
            }

            $data = $query->orderBy('id', 'desc')->get();

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data KRS/KHS: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simpan data KRS / KHS baru
     * POST /api/admin/krs-khs
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type'     => 'required|in:KRS,KHS',
            'nim'      => 'required|string|max:30',
            'nama'     => 'required|string|max:150',
            'prodi'    => 'required|string|max:100',
            'semester' => 'required|string|max:30',
            'sks'      => 'required|integer|min:1|max:30',
            'ipk'      => 'nullable|string|max:30',
            'status'   => 'nullable|string|max:50',
        ], [
            'type.required'     => 'Tipe dokumen (KRS/KHS) wajib dipilih.',
            'nim.required'      => 'NIM mahasiswa wajib diisi.',
            'nama.required'     => 'Nama mahasiswa wajib diisi.',
            'prodi.required'    => 'Program studi wajib dipilih.',
            'semester.required' => 'Semester wajib dipilih.',
            'sks.required'      => 'Total SKS wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $record = KrsKhs::create([
                'type'     => $request->type,
                'nim'      => $request->nim,
                'nama'     => $request->nama,
                'prodi'    => $request->prodi,
                'semester' => $request->semester,
                'sks'      => $request->sks,
                'ipk'      => $request->ipk,
                'status'   => $request->status ?? ($request->type === 'KHS' ? 'Diterbitkan' : 'Menunggu'),
            ]);

            AuditLogger::log("CREATE_{$request->type}", 'KRS_KHS', [
                'nim'  => $record->nim,
                'nama' => $record->nama,
                'type' => $record->type,
            ], $record->id);

            return response()->json([
                'success' => true,
                'message' => "Data {$request->type} berhasil ditambahkan!",
                'data'    => $record,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detail data KRS / KHS
     * GET /api/admin/krs-khs/{id}
     */
    public function show($id)
    {
        try {
            $record = KrsKhs::find($id);
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
            }
            return response()->json(['success' => true, 'data' => $record]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Perbarui data KRS / KHS
     * PUT /api/admin/krs-khs/{id}
     */
    public function update(Request $request, $id)
    {
        $record = KrsKhs::find($id);
        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'type'     => 'sometimes|required|in:KRS,KHS',
            'nim'      => 'sometimes|required|string|max:30',
            'nama'     => 'sometimes|required|string|max:150',
            'prodi'    => 'sometimes|required|string|max:100',
            'semester' => 'sometimes|required|string|max:30',
            'sks'      => 'sometimes|required|integer|min:1|max:30',
            'ipk'      => 'nullable|string|max:30',
            'status'   => 'sometimes|required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $record->update($request->only(['type', 'nim', 'nama', 'prodi', 'semester', 'sks', 'ipk', 'status']));

            AuditLogger::log("UPDATE_{$record->type}", 'KRS_KHS', [
                'nim'  => $record->nim,
                'nama' => $record->nama,
            ], $record->id);

            return response()->json([
                'success' => true,
                'message' => "Data {$record->type} berhasil diperbarui!",
                'data'    => $record,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus data KRS / KHS
     * DELETE /api/admin/krs-khs/{id}
     */
    public function destroy($id)
    {
        try {
            $record = KrsKhs::find($id);
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
            }

            $type = $record->type;
            $nama = $record->nama;
            $record->delete();

            AuditLogger::log("DELETE_{$type}", 'KRS_KHS', ['nama' => $nama], $id);

            return response()->json([
                'success' => true,
                'message' => "Data {$type} {$nama} berhasil dihapus.",
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
