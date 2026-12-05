<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Wish;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function store(Request $request, Wish $wish): RedirectResponse
    {
        abort_if($wish->user_id === $request->user()->id, 403);

        try {
            DB::transaction(function () use ($request, $wish) {
                $current = Wish::query()->lockForUpdate()->findOrFail($wish->id);
                Reservation::query()->create(['wish_id' => $current->id, 'reserved_by' => $request->user()->id]);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['reservation' => 'Alguien ya apartó este regalo.']);
        }

        return back()->with('notice', 'Regalo apartado.');
    }

    public function destroy(Request $request, Wish $wish): RedirectResponse
    {
        abort_if($wish->user_id === $request->user()->id, 403);

        $deleted = Reservation::query()->where('wish_id', $wish->id)
            ->where('reserved_by', $request->user()->id)->delete();

        abort_unless($deleted, 404);

        return back()->with('notice', 'Apartado cancelado.');
    }
}
