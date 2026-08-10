<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::with('churches')->get();

        return view('groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email'],
        ]);

        Group::create($data);

        return back()->with('success', 'Group created successfully!');
    }

    public function zones()
    {
        $groups = Group::with('churches')->get();
        $churches = Church::orderBy('name')->get();

        return view('groups.zones', compact('groups', 'churches'));
    }
}
