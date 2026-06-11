<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->input('status');
        $userid = Auth::id();

        $tickets = Ticket::where('user_id', $userid);

        if (! $request->has('status')) {
            $tickets->where('status', '!=', 'closed');
        }

        if ($status && $status !== 'any') {
            $tickets->where('status', $status);
        }

        $tickets = $tickets->latest()->get();

        return view('dashboard', compact('tickets', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $categories = Category::all();

        return view('ticket.create', compact('users', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'=>'required|exists:users,id',
            'category_id'=>'required|exists:categories,id',
            'title'=>'required|string|max:125',
            'description'=>'required|string|max:225',
            'priority'=>'required|in:low,medium,high',
            'status'=>'required|in:open,in_progress,solved,closed',
            'attachment'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

            $attachment = null;

               if($request->hasfile('attachment')) {
                    $attachment = $request->file('attachment')
                        ->store('attachments', 'public');
                }

        Ticket::create([
            'user_id'=>$validated['user_id'],
            'category_id'=>$validated['category_id'],
            'title'=>$validated['title'],
            'description'=>$validated['description'],
            'priority'=>$validated['priority'],
            'status'=>$validated['status'],
            'attachment'=>$attachment,
        ]);


       


        return redirect()->back()
            ->with('Success', 'Ticket created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $ticket = Ticket::with([
            'user',
            'category',
            'replies'
        ])->findOrFail($id);

        if (Auth::id() === $ticket->user_id && $ticket->status === 'closed') {
            return redirect()->route('dashboard')
                ->with('Success', 'This ticket has been closed.');
        }

        return view('ticket.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::all();
        $categories = Category::all();

        return view('ticket.edit', compact('ticket', 'users','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ticket = Ticket::findOrFail($id);

        $validated = $request->validate([
            'user_id'=>'required|exists:users,id',
            'category_id'=>'required|exists:categories,id',
            'title'=>'required|string|max:225',
            'description'=>'required|string',
            'priority'=>'required|in:low,medium,high',
            'status'=>'required|in:open,in_progress,solved,closed',
            'attachment'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

         $attachment = null;

             if($request->hasFile('attachment')) {
                $attachment = $request->file('attachment')
                    ->store('attachments', 'public');
                $validated['attachment'] = $attachment;
            }

            $ticket->update($validated);

            return redirect()->back()
            ->with('Success', 'ticket updated successfully');

    }

    /**
     * Close the ticket when confirmed by the ticket owner.
     */
    public function close(string $id)
    {
        $ticket = Ticket::findOrFail($id);

        if (Auth::id() !== $ticket->user_id) {
            abort(403);
        }

        if ($ticket->status === 'closed') {
            return redirect()->back()->with('Success', 'Ticket is already closed.');
        }

        $ticket->status = 'closed';
        $ticket->save();

        return redirect()->back()->with('Success', 'Ticket closed successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ticket = Ticket::findOrFail($id);

        $ticket->delete();

        return redirect()->back()
            ->with('Success', 'Ticket deleted successfully');
    }
}
