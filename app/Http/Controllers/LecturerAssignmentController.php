<?php

namespace App\Http\Controllers;

use App\Models\LecturerAssignment;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class LecturerAssignmentController extends Controller
{
    /**
     * Dapatkan daftar penugasan dosen
     * GET /api/admin/lecturer-assignments
     */
    public function index(Request $request)
    {
        try {
            $query = LecturerAssignment::query();

            if ($request->filled('semester')) {
                $query->where('semester', $request->semester);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nidn', 'like', "%{$search}%")
                      ->orWhere('dosen', 'like', "%{$search}%")
                      ->orWhere('matkul', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%");
                });
            }

            $assignments = $query->orderBy('id', 'desc')->get();

            return response()->json([
                'success' => true,
                'data'    => $assignments,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat penugasan dosen: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simpan penugasan dosen baru
     * POST /api/admin/lecturer-assignments
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nidn'     => 'required|string|max:50',
            'dosen'    => 'required|string|max:150',
            'matkul'   => 'required|string|max:150',
            'kelas'    => 'required|string|max:50',
            'sks'      => 'required|integer|min:1|max:10',
            'semester' => 'required|string|max:50',
        ], [
            'nidn.required'     => 'NIDN dosen wajib diisi.',
            'dosen.required'    => 'Nama dosen wajib diisi.',
            'matkul.required'   => 'Mata kuliah wajib diisi.',
            'kelas.required'    => 'Kelas perkuliahan wajib diisi.',
            'sks.required'      => 'Jumlah SKS wajib diisi.',
            'semester.required' => 'Semester wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // Coba kaitkan dengan akun dosen di tabel users jika ada
            $userLecturer = User::where('identifier', $request->nidn)
                ->orWhere('name', 'like', "%{$request->dosen}%")
                ->first();

            $assignment = LecturerAssignment::create([
                'nidn'        => $request->nidn,
                'dosen'       => $request->dosen,
                'matkul'      => $request->matkul,
                'kelas'       => $request->kelas,
                'sks'         => $request->sks,
                'semester'    => $request->semester,
                'lecturer_id' => $userLecturer?->id,
            ]);

            AuditLogger::log('CREATE_LECTURER_ASSIGNMENT', 'LecturerAssignments', [
                'dosen'  => $assignment->dosen,
                'matkul' => $assignment->matkul,
                'kelas'  => $assignment->kelas,
            ], $assignment->id);

            return response()->json([
                'success' => true,
                'message' => 'Penugasan dosen berhasil ditambahkan!',
                'data'    => $assignment,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan penugasan dosen: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detail penugasan dosen
     * GET /api/admin/lecturer-assignments/{id}
     */
    public function show($id)
    {
        try {
            $assignment = LecturerAssignment::find($id);
            if (!$assignment) {
                return response()->json(['success' => false, 'message' => 'Data penugasan tidak ditemukan.'], 404);
            }
            return response()->json(['success' => true, 'data' => $assignment]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Perbarui penugasan dosen
     * PUT /api/admin/lecturer-assignments/{id}
     */
    public function update(Request $request, $id)
    {
        $assignment = LecturerAssignment::find($id);
        if (!$assignment) {
            return response()->json(['success' => false, 'message' => 'Data penugasan tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nidn'     => 'sometimes|required|string|max:50',
            'dosen'    => 'sometimes|required|string|max:150',
            'matkul'   => 'sometimes|required|string|max:150',
            'kelas'    => 'sometimes|required|string|max:50',
            'sks'      => 'sometimes|required|integer|min:1|max:10',
            'semester' => 'sometimes|required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $assignment->update($request->only(['nidn', 'dosen', 'matkul', 'kelas', 'sks', 'semester']));

            AuditLogger::log('UPDATE_LECTURER_ASSIGNMENT', 'LecturerAssignments', [
                'dosen'  => $assignment->dosen,
                'matkul' => $assignment->matkul,
                'kelas'  => $assignment->kelas,
            ], $assignment->id);

            return response()->json([
                'success' => true,
                'message' => 'Penugasan dosen berhasil diperbarui!',
                'data'    => $assignment,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui penugasan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus penugasan dosen
     * DELETE /api/admin/lecturer-assignments/{id}
     */
    public function destroy($id)
    {
        try {
            $assignment = LecturerAssignment::find($id);
            if (!$assignment) {
                return response()->json(['success' => false, 'message' => 'Data penugasan tidak ditemukan.'], 404);
            }

            $dosen = $assignment->dosen;
            $matkul = $assignment->matkul;
            $assignment->delete();

            AuditLogger::log('DELETE_LECTURER_ASSIGNMENT', 'LecturerAssignments', [
                'dosen'  => $dosen,
                'matkul' => $matkul,
            ], $id);

            return response()->json([
                'success' => true,
                'message' => "Penugasan untuk {$dosen} pada mata kuliah {$matkul} berhasil dihapus.",
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus penugasan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
