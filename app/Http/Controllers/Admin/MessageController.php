<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /** Inbox: list all unique resident conversations (shared staff inbox) */
    public function index()
    {
        $staffIds = User::whereHas('role', fn($q) => $q->whereIn('name', ['admin','captain','staff','treasurer']))
            ->pluck('id');

        // All messages where one side is a resident (not staff)
        $conversations = Message::where(function ($q) use ($staffIds) {
                $q->whereIn('sender_id', $staffIds)->whereNotIn('receiver_id', $staffIds);
            })->orWhere(function ($q) use ($staffIds) {
                $q->whereNotIn('sender_id', $staffIds)->whereIn('receiver_id', $staffIds);
            })
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->groupBy(function ($m) use ($staffIds) {
                // Key by the resident's user id
                return $staffIds->contains($m->sender_id) ? $m->receiver_id : $m->sender_id;
            })
            ->map(fn($msgs) => $msgs->first());

        $unreadCount = Message::whereNotIn('sender_id', $staffIds)
            ->whereIn('receiver_id', $staffIds)
            ->whereNull('read_at')
            ->count();

        return view('admin.messages.index', compact('conversations', 'unreadCount'));
    }

    /** Show full thread with a specific resident */
    public function show(User $user)
    {
        $staffIds = User::whereHas('role', fn($q) => $q->whereIn('name', ['admin','captain','staff','treasurer']))
            ->pluck('id');

        $messages = Message::where(function ($q) use ($staffIds, $user) {
                $q->where('sender_id', $user->id)->whereIn('receiver_id', $staffIds);
            })->orWhere(function ($q) use ($staffIds, $user) {
                $q->whereIn('sender_id', $staffIds)->where('receiver_id', $user->id);
            })
            ->with(['sender', 'receiver'])
            ->oldest()
            ->get();

        // Mark all incoming from this resident as read
        Message::where('sender_id', $user->id)
            ->whereIn('receiver_id', $staffIds)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('admin.messages.show', compact('user', 'messages'));
    }

    /** Send a reply to a resident */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'required|string|max:2000',
        ]);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ]);

        return redirect()->route('admin.messages.show', User::find($request->receiver_id))
            ->with('success', 'Message sent.');
    }
}
