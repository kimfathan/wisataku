<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Simpan ulasan (jika pengguna sudah pernah mengulas, ulasan lama diperbarui)
    public function store(Request $request, Destination $destination): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'rating.integer' => 'Rating tidak valid.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
            'comment.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        Review::updateOrCreate(
            ['destination_id' => $destination->id, 'user_id' => $request->user()->id],
            $data
        );

        return redirect()
            ->to(route('destinations.show', $destination).'#ulasan')
            ->with('status', 'Ulasan Anda berhasil disimpan.');
    }

    // Hapus ulasan milik sendiri
    public function destroy(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $destination = $review->destination;
        $review->delete();

        return redirect()
            ->to(route('destinations.show', $destination).'#ulasan')
            ->with('status', 'Ulasan Anda telah dihapus.');
    }
}
