<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MediaAsset;
use App\Models\Review;
use App\Models\SiteContent as Content;
use App\Support\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ContentController extends Controller
{
    public function dashboard()
    {
        return view('desa-salam.cms.dashboard', [
            'title' => 'Dashboard',
            'audit' => AuditLog::orderByDesc('id')->limit(8)->get(),
            'data' => SiteContent::publicData(),
            'pending' => Review::where('status', 'pending')->count(),
            'summary' => Review::summary(),
        ]);
    }

    public function edit(string $section)
    {
        abort_unless(isset(SiteContent::definitions()[$section]), 404);
        Gate::authorize('manage-content', $section);
        $row = Content::where('section', $section)->firstOrFail();

        return view('desa-salam.cms.editor', ['title' => SiteContent::definitions()[$section]['title'], 'section' => $section, 'row' => $row, 'definition' => ['defaults' => SiteContent::editorTemplate($section)], 'labels' => SiteContent::labels(), 'media' => MediaAsset::where('section', $section)->latest()->get(), 'originals' => collect(glob(public_path('assets/desa-salam/images/*')))->map(fn ($p) => basename($p))->reject(fn ($name) => $name === 'qr-demo.svg')->all()]);
    }

    public function update(Request $r, string $section)
    {
        abort_unless(isset(SiteContent::definitions()[$section]), 404);
        Gate::authorize('manage-content', $section);
        $r->validate(['revision' => 'required|integer|min:1', 'data' => 'required|array']);
        DB::transaction(function () use ($r, $section) {
            $row = Content::where('section', $section)->lockForUpdate()->firstOrFail();
            if ($row->revision !== (int) $r->input('revision')) {
                throw ValidationException::withMessages(['revision' => 'Konten telah diubah pengguna lain. Buka ulang halaman ini sebelum menyimpan.']);
            }
            $data = SiteContent::mergeEditable($section, $r->input('data'), $row->data);
            $row->update(['data' => $data, 'revision' => $row->revision + 1, 'updated_by' => $r->user()->id]);
            AuditLog::create(['user_id' => $r->user()->id, 'action' => 'update', 'section' => $section, 'description' => 'Memperbarui konten '.SiteContent::definitions()[$section]['title']]);
        });

        return back()->with('status', 'Konten tersimpan di database dan tampil pada website.');
    }

    public function upload(Request $r, string $section)
    {
        abort_unless(isset(SiteContent::definitions()[$section]), 404);
        Gate::authorize('manage-content', $section);
        $r->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120|dimensions:max_width=6000,max_height=6000']);
        $path = $r->file('image')->store('cms/'.$section, 'public');
        try {
            $asset = MediaAsset::create(['section' => $section, 'path' => $path, 'name' => mb_substr($r->file('image')->getClientOriginalName(), 0, 180), 'uploaded_by' => $r->user()->id]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return response()->json(['path' => $asset->path, 'url' => SiteContent::image($asset->path), 'name' => $asset->name]);
    }
}
