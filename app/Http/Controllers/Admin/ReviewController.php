<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('moderate-reviews');
        $status = $request->query('status', 'pending');
        abort_unless(is_string($status) && isset(Review::STATUSES[$status]), 404);

        return view('desa-salam.cms.reviews', [
            'title' => 'Ulasan Pengguna',
            'section' => 'ulasan',
            'summary' => Review::summary(),
            'status' => $status,
            'statuses' => Review::STATUSES,
            'counts' => Review::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'reviews' => Review::with('moderator:id,name')->where('status', $status)
                ->orderByDesc('id')->paginate(10)->appends(['status' => $status]),
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('moderate-reviews');
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'previous' => ['required', Rule::in(array_keys(Review::STATUSES))],
        ]);

        $message = DB::transaction(function () use ($review, $data, $request): string {
            $current = Review::lockForUpdate()->findOrFail($review->id);
            if ($data['previous'] !== $current->status || $current->status === $data['status']) {
                return 'Status ulasan telah berubah. Periksa kembali daftar ulasan.';
            }
            $current->status = $data['status'];
            $current->moderated_by = $request->user()->id;
            $current->moderated_at = now();
            $current->save();

            $approved = $current->status === 'approved';
            AuditLog::create([
                'user_id' => $request->user()->id, 'section' => 'ulasan', 'action' => $current->status,
                'description' => ($approved ? 'Menerbitkan' : 'Menolak').' ulasan #'.$current->id,
            ]);

            return $approved ? 'Ulasan diterbitkan dan masuk dalam rata-rata.' : 'Ulasan ditolak dan tidak ditampilkan di website.';
        });

        return redirect()->route('admin.reviews.index', ['status' => $data['previous']])->with('status', $message);
    }
}
