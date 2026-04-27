<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $staffIds = User::whereHas('role', fn($q) => $q->whereIn('name', ['admin','captain','staff','treasurer']))
            ->pluck('id');

        // All messages between this resident and any staff
        $messages = Message::where(function ($q) use ($userId, $staffIds) {
                $q->where('sender_id', $userId)->whereIn('receiver_id', $staffIds);
            })->orWhere(function ($q) use ($userId, $staffIds) {
                $q->whereIn('sender_id', $staffIds)->where('receiver_id', $userId);
            })
            ->with(['sender', 'receiver'])
            ->oldest()
            ->get();

        // Mark staff replies to this resident as read
        Message::whereIn('sender_id', $staffIds)
            ->where('receiver_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Pick any admin/captain to send to (prefer admin/captain)
        $admin = User::whereHas('role', fn($q) => $q->whereIn('name', ['admin','captain']))->first()
            ?? User::whereHas('role', fn($q) => $q->whereIn('name', ['staff','treasurer']))->first();

        return view('resident.messages.index', compact('messages', 'admin'));
    }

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

        return back()->with('success', 'Message sent.');
    }
}
