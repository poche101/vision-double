<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\Group;
use App\Models\KpiDay1;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ChurchController extends Controller
{
    public function index()
    {
        $churches = Church::with('group')->orderBy('name')->get();
        $groups = Group::orderBy('name')->get();

        return view('churches.index', compact('churches', 'groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'group_id' => ['required', 'exists:groups,id'],
            'admin_email' => ['required', 'email', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:6'],
        ]);

        $church = Church::create([
            'name' => $data['name'],
            'group_id' => $data['group_id'],
        ]);

        User::create([
            'name' => $data['name'].' Admin',
            'email' => $data['admin_email'],
            'password' => Hash::make($data['admin_password']),
            'role' => 'church',
            'church_id' => $church->id,
        ]);

        KpiDay1::create(['church_id' => $church->id]);

        return back()->with('success', 'Church created successfully! Credentials sent to admin.');
    }
}
