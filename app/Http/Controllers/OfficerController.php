<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\FollowUpOfficer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OfficerController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $officers = FollowUpOfficer::with(['church', 'firstTimers', 'user'])
            ->when($user->isChurch(), fn ($q) => $q->where('church_id', $user->church_id))
            ->orderBy('name')
            ->get();

        $churches = $user->isSuperAdmin() ? Church::orderBy('name')->get() : collect([$user->church]);

        return view('officers.index', compact('officers', 'churches'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'church_id' => ['required', 'exists:churches,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($user->isChurch() && (int) $data['church_id'] !== (int) $user->church_id) {
            abort(403);
        }

        $officer = FollowUpOfficer::create([
            'church_id' => $data['church_id'],
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'officer',
            'church_id' => $data['church_id'],
            'follow_up_officer_id' => $officer->id,
            'phone' => $data['phone'] ?? null,
        ]);

        return back()->with('success', 'Follow-up officer added and login credentials created!');
    }
}
