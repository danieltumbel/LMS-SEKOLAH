<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $teacherId = Auth::id();
        $keyword   = trim((string) $request->query('q', ''));

        $subjects = Subject::query()
            ->where('teacher_id', $teacherId)
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%")
                      ->orWhere('kelas', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('Guru.mata-pelajaran.index', [
            'subjects' => $subjects,
            'keyword'  => $keyword,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:150'],
            'kelas' => ['nullable', 'string', 'max:255'],
        ]);

        Subject::create([
            'teacher_id' => Auth::id(),
            'nama'       => $validated['nama'],
            'kelas'      => $validated['kelas'] ?? null,
        ]);

        return redirect()
            ->route('guru.mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Subject $mata_pelajaran)
    {
        abort_if($mata_pelajaran->teacher_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:150'],
            'kelas' => ['nullable', 'string', 'max:255'],
        ]);

        $mata_pelajaran->update([
            'nama'  => $validated['nama'],
            'kelas' => $validated['kelas'] ?? null,
        ]);

        return redirect()
            ->route('guru.mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $mata_pelajaran)
    {
        abort_if($mata_pelajaran->teacher_id !== Auth::id(), 403);

        $mata_pelajaran->delete();

        return redirect()
            ->route('guru.mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil dihapus.');
    }
}