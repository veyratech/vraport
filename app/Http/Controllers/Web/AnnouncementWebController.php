<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementWebController extends Controller
{
    protected function getEffectiveSchoolId(): ?int
    {
        $user = Auth::user();
        if ($user->role === 'super_admin') {
            return session('superadmin_active_school_id')
                ? (int) session('superadmin_active_school_id')
                : (School::first()?->id ?? null);
        }
        return $user->school_id;
    }

    public function index(Request $request)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $school = School::findOrFail($schoolId);

        $announcements = Announcement::with('author')
            ->where('school_id', $schoolId)
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.announcements.index', compact('school', 'announcements'));
    }

    public function store(Request $request)
    {
        $schoolId = $this->getEffectiveSchoolId();

        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'content'     => 'required|string',
            'category'    => 'required|in:akademik,ujian,rapor,libur,umum',
            'target_role' => 'required|in:all,teacher,student',
            'event_date'  => 'nullable|date',
            'is_pinned'   => 'nullable|boolean',
        ]);

        Announcement::create([
            'school_id'   => $schoolId,
            'author_id'   => Auth::id(),
            'title'       => $validated['title'],
            'content'     => $validated['content'],
            'category'    => $validated['category'],
            'target_role' => $validated['target_role'],
            'event_date'  => $validated['event_date'] ?? null,
            'is_pinned'   => $request->has('is_pinned') && $request->is_pinned,
        ]);

        return redirect()->route('school-announcements.index')->with('success', 'Pengumuman sekolah berhasil dipublikasikan!');
    }

    public function update(Request $request, int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $announcement = Announcement::where('school_id', $schoolId)->findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'content'     => 'required|string',
            'category'    => 'required|in:akademik,ujian,rapor,libur,umum',
            'target_role' => 'required|in:all,teacher,student',
            'event_date'  => 'nullable|date',
            'is_pinned'   => 'nullable|boolean',
        ]);

        $announcement->update([
            'title'       => $validated['title'],
            'content'     => $validated['content'],
            'category'    => $validated['category'],
            'target_role' => $validated['target_role'],
            'event_date'  => $validated['event_date'] ?? null,
            'is_pinned'   => $request->has('is_pinned') && $request->is_pinned,
        ]);

        return redirect()->route('school-announcements.index')->with('success', 'Pengumuman sekolah berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $announcement = Announcement::where('school_id', $schoolId)->findOrFail($id);
        $announcement->delete();

        return redirect()->route('school-announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
