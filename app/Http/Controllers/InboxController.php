<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\MessageThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = MessageThread::with(['church', 'messages' => fn ($q) => $q->latest()->limit(1)]);
        if ($user->isChurch()) {
            $query->where('church_id', $user->church_id);
        }

        $threads = $query->get()->sortByDesc(fn ($t) => optional($t->messages->first())->created_at)->values();
        $active = $threads->first();

        return view('inbox.index', compact('threads', 'active'));
    }

    public function show(Church $church)
    {
        $this->authorizeAccess($church);

        $user = Auth::user();
        $query = MessageThread::with(['church', 'messages' => fn ($q) => $q->latest()->limit(1)]);
        if ($user->isChurch()) {
            $query->where('church_id', $user->church_id);
        }
        $threads = $query->get()->sortByDesc(fn ($t) => optional($t->messages->first())->created_at)->values();

        $active = MessageThread::with('messages')->firstOrCreate(['church_id' => $church->id]);

        if (request()->wantsJson() || request()->ajax()) {
            return view('inbox.partials.thread', compact('active'))->render();
        }

        return view('inbox.index', compact('threads', 'active'));
    }

    public function send(Request $request, Church $church)
    {
        $this->authorizeAccess($church);

        $data = $request->validate(['body' => ['required', 'string']]);

        $thread = MessageThread::firstOrCreate(['church_id' => $church->id]);
        $thread->messages()->create([
            'sender' => Auth::user()->isSuperAdmin() ? 'superadmin' : 'church',
            'body' => $data['body'],
        ]);
        $thread->touch();

        return back()->with('success', 'Message sent!');
    }

    protected function authorizeAccess(Church $church): void
    {
        $user = Auth::user();
        if ($user->isChurch() && $church->id !== $user->church_id) {
            abort(403);
        }
    }
}
