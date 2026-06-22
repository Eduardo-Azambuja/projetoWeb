<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show(User $user)
    {
        $user->load('profile');

        return response()->json($user);
    }

    public function store(Request $request, User $user)
    {
        $data = $request->validate([
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'document' => 'nullable|string|max:255',
        ]);

        $profile = $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return response()->json($profile, 201);
    }
}
