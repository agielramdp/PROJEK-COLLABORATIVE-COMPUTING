<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class AnnouncementController extends Controller
{
    /**
     * Daftar Semua Pengumuman (Admin) (Item 25)
     * GET /api/admin/announcements
     */
    public function index(Request $request)
    {
        try {
            $query = Announcement::with('author');

            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }
            if ($request->filled('target_role') && $request->target_role !== 'Semua') {
                $query->where('target_role', $request->target_role);
            }
            if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
            }
            if ($request->filled('search')) {
                $search = trim($request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('content', 'LIKE', "%{$search}%")
                      ->orWhere('category', 'LIKE', "%{$search}%");
                });
            }

            $announcements = $query->orderBy('created_at', 'desc')->get()->map(function ($item) {
                return [
                    'id'           => $item->id,
                    'judul'        => $item->title,
                    'title'        => $item->title,
                    'tanggal'      => $item->published_at ? $item->published_at->format('Y-m-d') : ($item->created_at ? $item->created_at->format('Y-m-d') : date('Y-m-d')),
                    'kategori'     => $item->category ?? 'Akademik',
                    'category'     => $item->category ?? 'Akademik',
                    'target'       => $item->target_role,
                    'target_role'  => $item->target_role,
                    'status'       => $item->is_published ? 'Aktif' : 'Draft',
                    'is_published' => (bool)$item->is_published,
                    'priority'     => $item->priority,
                    'isi'          => $item->content,
                    'content'      => $item->content,
                    'author'       => $item->author ? $item->author->name : 'Admin',
                    'created_at'   => $item->created_at,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $announcements,
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Feed Pengumuman untuk Dashboard Pengguna (Item 25)
     * GET /api/announcements/feed
     */
    public function feed(Request $request)
    {
        try {
            $user = Auth::user();
            $role = $request->input('role', $user ? $user->role : 'Semua');

            $announcements = Announcement::activeForRole($role)
                ->with('author')
                ->take(10)
                ->get();

            return response()->json([
                'success' => true,
                'role'    => $role,
                'data'    => $announcements,
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Buat Pengumuman Baru (Item 25)
     * POST /api/admin/announcements
     */
    public function store(Request $request)
    {
        // Support frontend field names
        $title = $request->input('title', $request->input('judul'));
        $content = $request->input('content', $request->input('isi', '-'));
        $targetRole = $request->input('target_role', $request->input('target', 'Semua'));
        $category = $request->input('category', $request->input('kategori', 'Akademik'));
        $priority = $request->input('priority', 'Biasa');

        // Status mapping
        $isPublished = true;
        if ($request->has('is_published')) {
            $isPublished = $request->boolean('is_published');
        } elseif ($request->has('status')) {
            $isPublished = ($request->input('status') === 'Aktif');
        }

        $publishedAt = $request->input('published_at', $request->input('tanggal'));

        if (empty($title)) {
            return response()->json(['success' => false, 'message' => 'Judul pengumuman wajib diisi.'], 422);
        }

        try {
            $user = Auth::user();

            $announcement = Announcement::create([
                'title'           => trim($title),
                'category'        => $category,
                'slug'            => Str::slug($title) . '-' . time(),
                'content'         => $content ?: '-',
                'target_role'     => in_array($targetRole, ['Semua', 'Mahasiswa', 'Dosen Pengajar', 'Dosen Wali', 'Bendahara', 'Admin']) ? $targetRole : 'Semua',
                'priority'        => in_array($priority, ['Biasa', 'Penting', 'Mendesak']) ? $priority : 'Biasa',
                'author_id'       => $user ? $user->id : null,
                'is_published'    => $isPublished,
                'published_at'    => $publishedAt ? Carbon::parse($publishedAt) : now(),
                'expires_at'      => $request->expires_at ? Carbon::parse($request->expires_at) : null,
                'attachment_path' => $request->attachment_path,
            ]);

            AuditLogger::log('CREATE_ANNOUNCEMENT', 'Announcements', [
                'title'       => $announcement->title,
                'target_role' => $announcement->target_role,
                'priority'    => $announcement->priority,
            ], $announcement->id);

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil dipublikasikan!',
                'data'    => $announcement->load('author'),
            ], 201);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Detail Pengumuman
     * GET /api/admin/announcements/{id}
     */
    public function show($id)
    {
        try {
            $announcement = Announcement::with('author')->find($id);
            if (!$announcement) {
                return response()->json(['success' => false, 'message' => 'Pengumuman tidak ditemukan.'], 404);
            }
            return response()->json(['success' => true, 'data' => $announcement]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update Pengumuman
     * PUT /api/admin/announcements/{id}
     */
    public function update(Request $request, $id)
    {
        $announcement = Announcement::find($id);
        if (!$announcement) {
            return response()->json(['success' => false, 'message' => 'Pengumuman tidak ditemukan.'], 404);
        }

        try {
            $data = [];
            if ($request->filled('title') || $request->filled('judul')) {
                $data['title'] = $request->input('title', $request->input('judul'));
            }
            if ($request->filled('category') || $request->filled('kategori')) {
                $data['category'] = $request->input('category', $request->input('kategori'));
            }
            if ($request->filled('content') || $request->filled('isi')) {
                $data['content'] = $request->input('content', $request->input('isi'));
            }
            if ($request->filled('target_role') || $request->filled('target')) {
                $targetRole = $request->input('target_role', $request->input('target'));
                if (in_array($targetRole, ['Semua', 'Mahasiswa', 'Dosen Pengajar', 'Dosen Wali', 'Bendahara', 'Admin'])) {
                    $data['target_role'] = $targetRole;
                }
            }
            if ($request->filled('priority')) {
                $data['priority'] = $request->input('priority');
            }
            if ($request->has('is_published')) {
                $data['is_published'] = $request->boolean('is_published');
            } elseif ($request->has('status')) {
                $data['is_published'] = ($request->input('status') === 'Aktif');
            }
            if ($request->filled('published_at') || $request->filled('tanggal')) {
                $data['published_at'] = Carbon::parse($request->input('published_at', $request->input('tanggal')));
            }
            if ($request->filled('attachment_path')) {
                $data['attachment_path'] = $request->input('attachment_path');
            }

            $announcement->update($data);

            AuditLogger::log('UPDATE_ANNOUNCEMENT', 'Announcements', ['title' => $announcement->title], $announcement->id);

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil diperbarui!',
                'data'    => $announcement->load('author'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Hapus Pengumuman
     * DELETE /api/admin/announcements/{id}
     */
    public function destroy($id)
    {
        try {
            $announcement = Announcement::find($id);
            if (!$announcement) {
                return response()->json(['success' => false, 'message' => 'Pengguna tidak ditemukan.'], 404);
            }

            $title = $announcement->title;
            $announcement->delete();
            AuditLogger::log('DELETE_ANNOUNCEMENT', 'Announcements', ['title' => $title], $id);

            return response()->json(['success' => true, 'message' => "Pengumuman '{$title}' berhasil dihapus."]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
