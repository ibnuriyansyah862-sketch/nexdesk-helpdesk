<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f1f2f4;
            color: #111;
        }

        .navbar {
            width:100%;
            height:110px;
            background:#d9d9d9;

            display:flex;
            align-items:center;
            justify-content:space-between;

            padding:0 40px;
        }

        .logo-section {
            display:flex;
            align-items:center;
            gap:15px;
        }

        .logo-section img{
            width:70px;
            height:70px;
            object-fit:contain;
        }

        .brand-title{
            font-family:'Syne', 'Poppins', sans-serif;
            font-size:48px;
            font-weight:800;
            color:#667896;
            letter-spacing:2px;
            text-align:center;
            flex:1 1 auto;
            min-width:200px;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:35px;
        }

        .submit-request{
            font-size:20px;
            font-weight:600;
            color:#111111;
            text-decoration:none;
        }

        .user-button{
            background:#666666;
            color:white;

            width:155px;
            height:55px;

            border:none;
            border-radius:12px;

            font-size:18px;
            font-weight:600;

            cursor:pointer;
        }

        .container {
            padding: 40px;
        }

        .ticket-details {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .ticket-details h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .ticket-details p {
            margin: 5px 0;
            font-size: 16px;
        }

        .reply-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .info-box {
            width: 100%;
            min-height: 120px;
            padding: 14px 16px;
            border-radius: 10px;
            background:#f8fafc;
            border:1px solid #d0d7e2;
            color:#1f2937;
            font-size:15px;
            line-height:1.6;
            white-space:pre-wrap;
        }

        .reply-list {
            display:flex;
            flex-direction:column;
            gap:14px;
        }

        .reply-item {
            border:1px solid #d0d7e2;
            border-radius:10px;
            padding:14px 16px;
            background:#f8fafc;
        }

        .reply-meta {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin-bottom:10px;
            color:#4b5563;
            font-size:12px;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:0.04em;
        }

        .reply-message {
            font-size:15px;
            line-height:1.6;
            color:#1f2937;
            white-space:pre-wrap;
        }

        .attachment-preview {
            margin-top: 14px;
        }

        .attachment-preview img {
            max-width: 200px;
            max-height: 150px;
            width: auto;
            height: auto;
            border-radius: 12px;
            border: 1px solid #d0d7e2;
            margin-top: 10px;
            display: block;
            object-fit: cover;
        }

        .reply-empty {
            border:1px dashed #cbd5e1;
            border-radius:10px;
            padding:14px 16px;
            color:#6b7280;
            background:#fff;
            font-size:14px;
        }

        .reply-section button {
            background: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .reply-section button:hover {
            background: #059669;
        }

        .close-btn {
            background: #facc15;
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .close-btn:hover {
            background: #eab308;
        }

        .reply-form {
            margin-top: 16px;
        }

        .reply-form textarea {
            width: 100%;
            min-height: 110px;
            padding: 14px 16px;
            border: 1px solid #d0d7e2;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            resize: vertical;
            outline: none;
            background: #f8fafc;
            color: #1f2937;
            transition: border-color 0.15s;
        }

        .reply-form textarea:focus {
            border-color: #667896;
            background: #fff;
        }

        .reply-form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
        }

        .reply-submit-btn {
            background: #405a8b;
            color: #fff;
            border: none;
            padding: 11px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s;
        }

        .reply-submit-btn:hover {
            background: #2e4370;
        }

        .success-box {
            padding: 14px 18px;
            border-radius: 10px;
            background: #e6f5e7;
            color: #1f5e2a;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 600;
        }

        .reply-user-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            margin-left: 6px;
            vertical-align: middle;
        }

        .badge-staff  { background: #dbeafe; color: #1d4ed8; }
        .badge-admin  { background: #ede9fe; color: #6d28d9; }
        .badge-user   { background: #f3f4f6; color: #374151; }
    </style>
</head>
<body>
    <nav class="navbar">

        <div class="logo-section">
            <img src="{{ asset('img/logo.png') }}" alt="logo">
        </div>

        <div class="brand-title">
            HELPDESK
        </div>

        <div class="nav-right">
            <a href="{{ route('ticket.create') }}" class="submit-request">
                Submit Request
            </a>

            <button class="user-button">
                {{ optional(Auth::user())->name ?? 'Guest' }}
            </button>
        </div>

    </nav>

    <div class="container">
        <div class="ticket-details">
            <h1>{{ $ticket->title }}</h1>
            <p><strong>Ticket Details</strong></p>
            <p><strong>Requester:</strong> {{ optional($ticket->user)->name ?? 'Unknown requester' }}</p>
            <p><strong>Title:</strong> {{ $ticket->title }}</p>
            <p><strong>Created:</strong> {{ $ticket->created_at->format('M d, Y') }}</p>
            <p><strong>Ticket ID:</strong> {{ $ticket->ticket_id }}</p>
            <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
            <p><strong>Priority:</strong> {{ ucfirst($ticket->priority) }}</p>
            <p><strong>Category:</strong> {{ optional($ticket->category)->name ?? 'Uncategorized' }}</p>
            @if($ticket->attachment)
                <div class="attachment-preview">
                    <p><strong>Attachment:</strong></p>
                    <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Ticket attachment">
                </div>
            @endif
        </div>

        <div class="reply-section">
            <div class="section-title">User Request</div>
            <div class="info-box">{{ $ticket->description }}</div>
        </div>

        <div class="reply-section">
            <div class="section-title">Replies</div>

            @if(session('Success'))
                <div class="success-box">{{ session('Success') }}</div>
            @endif

            @if(isset($ticket->replies) && $ticket->replies->count() > 0)
                <div class="reply-list">
                    @foreach($ticket->replies as $reply)
                        @php
                            $role = optional($reply->user)->roles->pluck('name')->first();
                        @endphp
                        <div class="reply-item">
                            <div class="reply-meta">
                                <span>
                                    {{ $reply->user->name ?? 'Unknown' }}
                                    @if($role === 'admin')
                                        <span class="reply-user-badge badge-admin">Admin</span>
                                    @elseif($role === 'staff')
                                        <span class="reply-user-badge badge-staff">Staff</span>
                                    @else
                                        <span class="reply-user-badge badge-user">User</span>
                                    @endif
                                </span>
                                <span>{{ $reply->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="reply-message">{{ $reply->message }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="reply-empty">No replies yet. Be the first to respond.</div>
            @endif

            @if($ticket->status !== 'closed')
                <div class="reply-form">
                    <form action="{{ route('ticket.reply.store', $ticket->id) }}" method="POST">
                        @csrf
                        <textarea
                            name="message"
                            placeholder="Write your reply..."
                            required
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>
                        @enderror
                        <div class="reply-form-footer">
                            <button type="submit" class="reply-submit-btn">Post Reply</button>
                        </div>
                    </form>
                </div>
            @else
                <p style="margin-top:14px;font-size:14px;color:#6b7280;">This ticket is closed. No further replies can be posted.</p>
            @endif
        </div>

        <div class="reply-section">
            @if(Auth::id() === $ticket->user_id)
            <p>If the problem is solved, please confirm the ticket is closed:</p>
                <form action="{{ route('ticket.close', $ticket) }}" method="POST" onsubmit="return confirm('Would you like to close this ticket?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="close-btn" {{ $ticket->status == 'closed' ? 'disabled' : '' }}>
                        {{ $ticket->status == 'closed' ? 'Closed' : 'Confirm Close' }}
                    </button>
                </form>
            @else
                <button type="button" class="close-btn" disabled>
                    {{ $ticket->status == 'closed' ? 'Closed' : 'Waiting for user confirmation' }}
                </button>
            @endif
        </div>
    </div>
    
</body>
</html>