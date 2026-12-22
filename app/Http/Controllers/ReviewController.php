<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('desa-salam.pages.ulasan', [
            'cms' => SiteContent::all(),
            'title' => 'Ulasan Pengguna',
            'active' => 'ulasan',
            'headerClass' => '',
            'bodyClass' => 'reviews-page',
            'summary' => Review::summary(),
            'reviews' => Review::published()->orderByDesc('id')->paginate(6, ['name', 'rating', 'comment', 'created_at'])->fragment('daftar-ulasan'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->only('name', 'rating', 'comment', 'website'), [
            'name' => ['nullable', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:600'],
            'website' => ['prohibited'],
        ], [
            'name.string' => 'Masukkan nama yang valid.',
            'name.max' => 'Nama maksimal 60 karakter.',
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'rating.integer' => 'Pilih antara 1 dan 5 bintang.',
            'rating.between' => 'Pilih antara 1 dan 5 bintang.',
            'comment.required' => 'Tulis pengalaman Anda terlebih dahulu.',
            'comment.string' => 'Masukkan teks ulasan yang valid.',
            'comment.min' => 'Tulis sedikitnya 5 karakter.',
            'comment.max' => 'Ulasan maksimal 600 karakter.',
            'website.prohibited' => 'Ulasan tidak dapat dikirim. Muat ulang halaman dan coba lagi.',
        ]);
        if ($validator->fails()) {
            return redirect()->route('desa-salam.ulasan')->withFragment('tulis-ulasan')
                ->withErrors($validator)->withInput($request->only('name', 'rating', 'comment'));
        }

        Review::create($validator->safe()->only('name', 'rating', 'comment'));

        return redirect()->route('desa-salam.ulasan')->withFragment('tulis-ulasan')
            ->with('review_sent', 'Terima kasih! Ulasan Anda akan tampil setelah disetujui admin desa.');
    }
}
