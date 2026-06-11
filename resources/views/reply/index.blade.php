<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Replies</title>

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
            width: 100%;
            height: 95px;
            background: #d9d9d9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .logo-section img {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .brand-title {
            font-family:'Syne', 'Poppins', sans-serif;
            font-size:48px;
            font-weight:800;
            color:#667896;
            letter-spacing:2px;
            text-align:center;
            flex:1 1 auto;
            min-width:200px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-link,
        .button-primary,
        .user-btn {
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
        }

        .nav-link {
            color: #111;
        }
        .category-request,
        .user-request{
            font-size:16px;
            font-weight:600;
            text-decoration:none;
            padding:10px 16px;
            border-radius:10px;
            transition:background 0.2s ease, transform 0.2s ease;
            display:inline-block;
            background:#667896;
            color:white;
            white-space:nowrap;
        }

        .category-request:hover,
        .user-request:hover{
            background:#505d73;
            transform:translateY(-2px);
        }

        .button-primary,
        .user-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
        }

        .button-primary {
            background: #31c854;
            color: #fff;
        }

        .user-btn {
            background: #4f5d73;
            color: #fff;
        }

        .dropdown-menu{
            position:absolute;
            top:calc(100% + 12px);
            right:0;
            min-width:190px;
            background:#ffffff;
            border:1px solid #d8dce2;
            border-radius:14px;
            box-shadow:0 18px 36px rgba(15,23,42,0.14);
            padding:8px 0;
            margin:0;
            list-style:none;
            display:none;
            decoration:none;
            z-index:10;
        }

        .user-dropdown:hover .dropdown-menu,
        .user-dropdown:focus-within .dropdown-menu{
            display:block;
        }

        .dropdown-item{
            width:100%;
            background:none;
            border:none;
            padding:12px 18px;
            font-size:16px;
            color:#111;
            text-align:left;
            cursor:pointer;
            display:flex;
            decoration:none;
            align-items:center;
            gap:10px;
        }

        .dropdown-item:hover{
            background:#f2f5fa;
        }

        .dropdown-divider{
            margin:0;
            border:none;
            border-top:1px solid #e6e9ee;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .page-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .section-heading {
            font-size: 24px;
            font-weight: 700;
            margin: 32px 0 12px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 24px;
        }

        .message-box {
            padding: 18px 20px;
            border-radius: 14px;
            background: #e6f5e7;
            color: #1f5e2a;
            margin-bottom: 24px;
        }

        .reply-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .reply-table th,
        .reply-table td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid #f0f3f7;
        }

        .reply-table th {
            background: #f8fafc;
            font-size: 15px;
            font-weight: 700;
            color: #4b5563;
        }

        .reply-table tr:last-child td {
            border-bottom: none;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-link,
        .delete-btn {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .action-link {
            background: #405a8b;
            color: #fff;
        }

        .delete-btn {
            background: #f87171;
            color: #fff;
        }

        .empty-row {
            padding: 28px 20px;
            text-align: center;
            color: #6b7280;
        }

        @media (max-width: 900px) {
            .navbar {
                flex-direction: column;
                height: auto;
                padding: 20px;
                gap: 18px;
            }

            .brand-title {
                font-size: 38px;
            }

            .container {
                padding: 0 20px;
            }

            .toolbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo-section">
            <img src="{{ asset('img/logo.png') }}" alt="logo">
        </div>
        <div class="brand-title">HELPDESK</div>
        <div class="nav-right">
            <a href="{{ route('dashboard') }}" class="nav-link">My Request</a>
            <a href="{{ route('reply.create') }}" class="button-primary">New Reply</a>

            @if(Auth::user()->can('create-users') || Auth::user()->hasAnyRole(['admin']))
            <a href="{{ route('user.index') }}" class="button-primary">User Create Dashboard</a>
            @endif

            @if(Auth::user()->can('create-categories') || Auth::user()->hasAnyRole(['admin']))
            <a href="{{ route('category.index') }}" class="category-request">
                See Categories
            </a>
            @endif

            <div class="user-dropdown" style="position:relative;">
                <button class="user-btn">{{ auth()->user()->name }}</button>

                <ul class="dropdown-menu">
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout')}}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <div>Logout</div>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="toolbar">
            <h1 class="page-title">Replies</h1>
        </div>

        @if(session('Success'))
            <div class="message-box">{{ session('Success') }}</div>
        @endif

        <h2 class="section-heading">All Tickets</h2>
        <table class="reply-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>User</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->ticket_id }}</td>
                        <td>{{ $ticket->title }}</td>
                        <td>{{ optional($ticket->category)->name ?? 'Uncategorized' }}</td>
                        <td>{{ optional($ticket->user)->name ?? 'Unknown' }}</td>
                        <td>{{ ucfirst($ticket->status) }}</td>
                        <td>{{ ucfirst($ticket->priority) }}</td>
                        <td>{{ $ticket->created_at->format('M d, Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('ticket.show', $ticket->id)}}" class="action-link">Details</a>
                            <a href="{{ route('reply.create', ['ticket_id' => $ticket->id]) }}" class="action-link">Reply</a>
                            <form action="{{ route('ticket.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Delete this ticket?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">No tickets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <h2 class="section-heading">Replies</h2>
        <table class="reply-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ticket</th>
                    <th>Category</th>
                    <th>User</th>
                    <th>Request</th>
                    <th>Reply</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($replies as $reply)
                    <tr>
                        <td>#{{ $reply->ticket_id }}</td>
                        <td>{{ $reply->ticket->title ?? 'Unknown' }}</td>
                        <td>{{ optional($reply->ticket->category)->name ?? 'Uncategorized' }}</td>
                        <td>{{ $reply->user->name ?? 'Unknown' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($reply->ticket->description ?? 'No request text', 90) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($reply->message, 90) }}</td>
                        <td>{{ $reply->created_at->format('M d, Y') }}</td>
                        <td class="actions">
                            @if($reply->ticket_id && $reply->ticket)
                                <a href="{{ route('ticket.show', $reply->ticket_id) }}" class="action-link">Details</a>
                            @else
                                <span style="color:#9ca3af;font-size:14px;">Ticket deleted</span>
                            @endif
                            <form action="{{ route('reply.destroy', $reply) }}" method="POST" onsubmit="return confirm('Delete this reply?');" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">No replies found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>