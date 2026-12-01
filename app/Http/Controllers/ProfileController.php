<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {
        $listings = $user->listings()
            ->with(['images' => fn ($q) => $q->orderBy('id')])
            ->paginate(12);

        return view('profile.show', compact('user', 'listings'));
    }
}
