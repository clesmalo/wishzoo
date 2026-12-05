<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FamilyController extends Controller
{
    public function index(): Response
    {
        $members = User::query()->select('id', 'name', 'avatar', 'color')->withCount('wishes')->orderBy('id')->get();

        return Inertia::render('Family', ['members' => $members]);
    }

    public function wishes(Request $request, User $member): Response
    {
        $isOwner = $member->is($request->user());
        $query = $member->wishes()->latest('id');

        if (! $isOwner) {
            $query->with('reservation.reserver:id,name,avatar,color');
        }

        $items = $query->get()->map(function (Wish $wish) use ($isOwner) {
            $item = $wish->card();

            if (! $isOwner) {
                $item['reserved_by'] = $wish->reservation?->reserver->card();
            }

            return $item;
        });

        return Inertia::render('Wishlist', ['member' => $member->card(), 'items' => $items, 'isOwner' => $isOwner]);
    }

    public function gifts(Request $request): Response
    {
        $reservations = Reservation::query()->where('reserved_by', $request->user()->id)
            ->with('wish.owner:id,name,avatar,color')->latest('created_at')->get();
        $items = $reservations->map(fn (Reservation $reservation) => $reservation->wish->card()
            + ['recipient' => $reservation->wish->owner->card()]);

        return Inertia::render('Gifts', [
            'items' => $items,
            'total' => $items->sum('price_cents'),
            'unpriced' => $items->whereNull('price_cents')->count(),
        ]);
    }
}
