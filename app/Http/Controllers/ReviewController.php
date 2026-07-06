<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        // ponytail: one review per borrowing, no edit
        if (Review::where('borrowing_id', $data['borrowing_id'])->exists()) {
            return back()->with('error', 'Anda sudah memberi review untuk peminjaman ini.');
        }

        // verify borrowing is returned and belongs to user
        $borrowing = \App\Models\Borrowing::where('id', $data['borrowing_id'])
            ->where('user_id', auth()->id())
            ->where('status', 'returned')
            ->first();

        if (!$borrowing) {
            return back()->with('error', 'Hanya peminjaman yang sudah dikembalikan yang bisa direview.');
        }

        Review::create($data);
        return back()->with('success', 'Terima kasih atas feedback Anda.');
    }
}
