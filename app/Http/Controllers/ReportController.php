<?php

namespace App\Http\Controllers;

use App\Models\Church;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $churches = $user->isSuperAdmin() ? Church::orderBy('name')->get() : collect();

        $recent = [
            ['name' => 'Weekly Report – Current Week', 'date' => now()->subDays(2)->format('M j, Y'), 'size' => '1.2 MB'],
            ['name' => 'Monthly Report – Last Month', 'date' => now()->subDays(20)->format('M j, Y'), 'size' => '3.4 MB'],
            ['name' => 'First Timer Register', 'date' => now()->subDays(5)->format('M j, Y'), 'size' => '0.8 MB'],
            ['name' => 'Retention Analysis', 'date' => now()->subDays(10)->format('M j, Y'), 'size' => '2.1 MB'],
        ];

        return view('reports.index', compact('churches', 'recent'));
    }
}
