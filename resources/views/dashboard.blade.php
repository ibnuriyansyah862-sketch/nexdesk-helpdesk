{{-- resources/views/dashboard.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexDesk Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f1f2f4;
        }

        /* =========================
            NAVBAR
        ========================== */

        .navbar{
            width:100%;
            background:#d9d9d9;

            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;

            padding:20px 40px;
            flex-wrap:wrap;
        }

        .logo-section{
            display:flex;
            align-items:center;
            gap:15px;
            flex:0 0 auto;
        }

        .logo-section img{
            width:70px;
            height:70px;
            object-fit:contain;
        }

        .brand-title{
            font-family:'Syne', sans-serif;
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
            gap:15px;
            flex:0 1 auto;
            flex-wrap:wrap;
            justify-content:flex-end;
        }

        .submit-request{
            font-size:16px;
            font-weight:600;
            color:white;
            text-decoration:none;
            background:#4f5d73;
            padding:10px 16px;
            border-radius:10px;
            transition:background 0.2s ease, transform 0.2s ease;
            white-space:nowrap;
        }

        .submit-request:hover{
            background:#38455b;
            transform:translateY(-2px);
        }

        

        .user-dropdown{
            position:relative;
        }

        .nav-link{
            font-size:16px;
            font-weight:600;
            color:#111;
            text-decoration:none;
            transition:color 0.2s ease;
        }

        .user-button{
            background:#4f5d73;
            color:white;

            min-width:160px;
            height:55px;
            padding:0 20px;

            border:none;
            border-radius:14px;
            box-shadow:0 10px 24px rgba(0,0,0,0.08);

            font-size:18px;
            font-weight:600;
            letter-spacing:0.02em;

            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;

            cursor:pointer;
            transition:background 0.2s ease, transform 0.2s ease;
        }

        .user-button:hover{
            background:#38455b;
            transform:translateY(-1px);
        }

        .user-button span{
            display:inline-block;
            max-width:110px;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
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

        /* =========================
            CONTENT
        ========================== */

        .container{
            padding:80px 110px;
        }

        .page-title{
            font-size:64px;
            font-weight:300;
            color:black;

            margin-bottom:70px;
        }

        .status-label{
            font-size:32px;
            font-weight:400;
            margin-bottom:10px;
        }

        .status-select{
            width:100%;
            height:70px;

            border:1px solid #444;
            background:white;

            padding:0 20px;

            font-size:22px;
            color:#222;

            outline:none;

            appearance:none;

            background-image:url("data:image/svg+xml;utf8,<svg fill='gray' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat:no-repeat;
            background-position:right 20px center;
        }

        .empty-text{
            margin-top:90px;

            font-size:58px;
            font-weight:300;

            color:#767676;
        }

        .filter-section{
            margin-bottom:30px;
        }

        .tickets-list{
            display:grid;
            gap:20px;
        }

        .ticket-card{
            display:block;
            text-decoration:none;
            background:white;
            border:1px solid #d0d7e2;
            border-radius:18px;
            padding:24px;
            box-shadow:0 12px 28px rgba(15, 23, 42, 0.08);
            color:#111827;
        }

        .ticket-card:hover{
            border-color:#667896;
        }

        .ticket-header{
            display:flex;
            justify-content:space-between;
            gap:20px;
            align-items:flex-start;
            margin-bottom:12px;
        }

        .ticket-category{
            font-size:14px;
            font-weight:600;
            color:#667896;
            text-transform:uppercase;
            letter-spacing:0.05em;
            margin-bottom:6px;
        }

        .ticket-title{
            font-size:24px;
            font-weight:700;
        }

        .ticket-status{
            border-radius:999px;
            padding:8px 14px;
            font-size:14px;
            font-weight:700;
            white-space:nowrap;
        }

        .status-open{
            background:#dcfce7;
            color:#166534;
        }

        .status-in_progress{
            background:#fef3c7;
            color:#92400e;
        }

        .status-solved{
            background:#dbeafe;
            color:#1d4ed8;
        }

        .status-closed{
            background:#fee2e2;
            color:#b91c1c;
        }

        .ticket-description{
            font-size:16px;
            color:#374151;
            margin-bottom:16px;
            line-height:1.6;
        }

        .ticket-meta{
            display:flex;
            gap:16px;
            flex-wrap:wrap;
            font-size:14px;
            color:#4b5563;
            font-weight:600;
        }

       .btn-show{
            align-self:flex-start;
            width:100%;
            margin-top:8px;
        }


        .empty-state{
            margin-top:40px;
            padding:30px;
            border-radius:18px;
            background:white;
            color:#6b7280;
            font-size:28px;
            font-weight:300;
        }

        /* =========================
            RESPONSIVE
        ========================== */

        @media(max-width:1000px){

            .brand-title{
                font-size:32px;
            }

            .container{
                padding:50px 30px;
            }

            .page-title{
                font-size:42px;
            }

            .empty-text{
                font-size:36px;
            }

            .navbar{
                padding:15px 20px;
            }

            .logo-section{
                flex:0 0 auto;
            }

            .brand-title{
                flex:1 1 100%;
                order:3;
                min-width:100%;
            }

            .nav-right{
                flex:1 1 100%;
                order:4;
                justify-content:center;
                gap:10px;
            }

            .submit-request,
            .category-request,
            .user-request{
                font-size:14px;
                padding:8px 12px;
            }
        }

        @media(max-width:600px){
            .brand-title{
                font-size:24px;
            }

            .logo-section img{
                width:50px;
                height:50px;
            }

            .submit-request,
            .category-request,
            .user-request{
                font-size:12px;
                padding:6px 10px;
            }
        }

    </style>

</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar">

        {{-- LEFT --}}
        <div class="logo-section">

            {{-- LOGO HELPDESK --}}
            <img src="{{ asset('img/logo.png') }}" alt="logo">

        </div>

        {{-- CENTER --}}
        <div class="brand-title">
            HELPDESK
        </div>

        {{-- RIGHT --}}
        <div class="nav-right">

            <a href="{{ route('ticket.create')}}" class="submit-request">
                Submit Request
            </a>

            

            @if(Auth::user()->can('create-users') || Auth::user()->hasRole(['admin']))
            <a href="{{ route('user.index') }}" class="user-request">
                Add new User
            </a>
            @endif

            @if(Auth::user()->can('view-reply') || Auth::user()->hasRole(['admin', 'staff']))
            <a href="{{ route('reply.index') }}" class="nav-link">
                User Requst Reply
            </a>
            @endif

            <div class="user-dropdown">
                <button class="user-button" type="button">
                    <span>{{ Auth::user()->name }}</span>
                </button>

                <ul class="dropdown-menu">
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout')}}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <div><i class=""></i></div>
                                <div>Logout</div>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>

    </nav>

    {{-- CONTENT --}}
    <div class="container">

        <h1 class="page-title">
            My Request
        </h1>   


        <form method="GET" action="{{ route('dashboard') }}" class="filter-section">

            <div class="status-label">
                Status:
            </div>

            <select class="status-select" name="status" onchange="this.form.submit()">
                <option value="any" {{ request('status') == 'any' || !request('status') ? 'selected' : '' }}>
                    Any
                </option>
                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>
                    Open
                </option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>
                <option value="solved" {{ request('status') == 'solved' ? 'selected' : '' }}>
                    Solved
                </option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>
                    Closed
                </option>
            </select>
        </form>

        @if(isset($tickets) && $tickets->count() > 0)
            <div class="tickets-list">
                @foreach($tickets as $ticket)
                    <a href="{{ route('ticket.show', $ticket->id) }}" class="ticket-card">
                        <div class="ticket-header">
                            <div>
                                <div class="ticket-id">
                                    {{ $ticket->id}}
                                </div>
                                <div class="ticket-ticket-id">
                                    {{ $ticket->ticket_id }}
                                </div>
                                <div class="ticket-category">
                                    {{ $ticket->category->name ?? 'Uncategorized' }}
                                </div>
                                <div class="ticket-title">
                                    {{ $ticket->title }}
                                </div>
                            </div>
                            <span class="ticket-status status-{{ $ticket->status }}">
                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                        </div>

                        <p class="ticket-description">
                            {{ \Illuminate\Support\Str::limit($ticket->description, 160) }}
                        </p>

                        <div class="ticket-meta">
                            <div>Priority: {{ ucfirst($ticket->priority) }}</div>
                            <div>{{ $ticket->created_at->format('M d, Y') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                No tickets found.
            </div>
        @endif

    </div>
</body>
</html>