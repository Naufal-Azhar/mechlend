<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Requests\UpdateBorrowingStatusRequest;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Cart;
use App\Notifications\BorrowingStatusNotification;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = auth()->user()->isAdmin()
            ? Borrowing::with('user', 'equipments')->latest()->paginate(15)
            : auth()->user()->borrowings()->with('equipments')->latest()->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('user', 'equipments.category', 'review');
        return view('borrowings.show', compact('borrowing'));
    }

    public function store(StoreBorrowingRequest $request)
    {
        $carts = auth()->user()->carts()->with('equipment')->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $borrowing = DB::transaction(function () use ($request, $carts) {
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->return_date,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            foreach ($carts as $cart) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'equipment_id' => $cart->equipment_id,
                    'quantity' => $cart->quantity,
                ]);
            }

            Cart::where('user_id', auth()->id())->delete();

            return $borrowing;
        });

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Pengajuan peminjaman dikirim.');
    }

    public function pdf(Borrowing $borrowing)
    {
        $borrowing->load('user', 'equipments');
        $pdf = Pdf::loadView('borrowings.pdf', compact('borrowing'));
        return $pdf->download("peminjaman-{$borrowing->id}.pdf");
    }

    public function updateStatus(UpdateBorrowingStatusRequest $request, Borrowing $borrowing)
    {
        $status = $request->validated('status');

        DB::transaction(function () use ($borrowing, $status) {
            if ($status === 'approved' && $borrowing->status !== 'approved') {
                foreach ($borrowing->details as $detail) {
                    $detail->equipment->decrement('available_stock', $detail->quantity);
                }
            }

            if ($status === 'returned' && $borrowing->status === 'approved') {
                foreach ($borrowing->details as $detail) {
                    $detail->equipment->increment('available_stock', $detail->quantity);
                }
            }

            // ponytail: rejected has no stock effect; only transition from approved to returned restores stock
            $borrowing->update(['status' => $status]);
        });

        // ponytail: notify student via email after status change
        $borrowing->user->notify(new BorrowingStatusNotification($borrowing));

        return back()->with('success', 'Status peminjaman diubah menjadi ' . $status . '.');
    }
}
