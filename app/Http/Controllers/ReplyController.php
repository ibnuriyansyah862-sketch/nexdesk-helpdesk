<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reply;
use App\Models\User;
use App\Models\Ticket;


class ReplyController extends Controller
{
    protected function authorizeStaffOrAdmin()
    {
        if (! auth()->user() || ! auth()->user()->hasAnyRole(['admin', 'staff'])) {
            abort(403);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $replies = Reply::with([
            'user',
            'ticket.category'
        ])->get();

        $tickets = Ticket::with(['user', 'category'])
            ->where('status', '!=', 'closed')
            ->latest()
            ->get();

        return view('reply.index', compact('replies', 'tickets'));
    }

    

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $this->authorizeStaffOrAdmin();

        $users = User::role(['admin', 'staff'])->get();
        $tickets = Ticket::where('status', '!=', 'closed')->get();
        $selectedTicketId = $request->query('ticket_id');

        return view('reply.create', compact('users', 'tickets', 'selectedTicketId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeStaffOrAdmin();
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'status' => 'required|in:open,in_progress,solved,closed'
        ]);

        $author = User::find($validated['user_id']);

        if (! $author || ! $author->hasAnyRole(['admin', 'staff'])) {
            return redirect()->back()
                ->withErrors(['user_id' => 'Selected author must be an admin or staff member.'])
                ->withInput();
        }

        Reply::create([
            'ticket_id' => $validated['ticket_id'],
            'user_id' => $validated['user_id'],
            'message' => $validated['message'],
        ]);

        $ticket = Ticket::find($validated['ticket_id']);
        if ($ticket) {
            $ticket->status = $validated['status'];
            $ticket->save();
        }

        return redirect()->back()
            ->with('Success', 'Reply created Successfully');
    }

    /**
     * Store a reply submitted directly from the ticket show page (any authenticated user).
     */
    public function storeFromTicket(Request $request, $ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        Reply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $validated['message'],
        ]);

        // If the ticket owner is replying and ticket was solved, re-open it
        if (auth()->id() === $ticket->user_id && $ticket->status === 'solved') {
            $ticket->status = 'open';
            $ticket->save();
        }

        return redirect()->back()->with('Success', 'Reply posted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reply = Reply::with([
            'ticket',
            'user'
        ])->findOrFail($id);
        return view('reply.show', compact('reply'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $this->authorizeStaffOrAdmin();

        $reply = Reply::findOrFail($id);
        $users = User::all();
        $tickets = Ticket::all();

        return view('reply.edit', compact('users', 'tickets', 'reply'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizeStaffOrAdmin();

        $reply = Reply::findOrFail($id);

        $validated = $request->validate([
            'ticket_id'=>'required|exists:tickets,id',
            'user_id'=>'required|exists:users,id',
            'message'=>'required|string'
        ]);

        $reply->update($validated);
    
            return redirect()->back()
            ->with('Success', 'reply updated successfully'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->authorizeStaffOrAdmin();

        $reply = Reply::findOrFail($id);

        $reply->delete();

        return redirect()->back()
            ->with('Success', 'Reply deleted successfully');
    }
}
