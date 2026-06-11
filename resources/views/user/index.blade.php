
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            height:110px;
            background:#d9d9d9;

            display:flex;
            align-items:center;
            justify-content:space-between;

            padding:0 40px;
        }

        .logo-section{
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
            font-size:72px;
            font-weight:700;
            color:#667896;
            letter-spacing:2px;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:28px;
        }

        .submit-request{
            font-size:20px;
            font-weight:600;
            color:#111111;
            text-decoration:none;
        }

        .user-dropdown{
            position:relative;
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
            display:none;
            z-index:10;
            list-style:none;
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
            padding:60px 110px;
        }

        .page-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:50px;
        }

        .page-title{
            font-size:48px;
            font-weight:300;
            color:black;
        }

        .btn-create{
            background:#10b981;
            color:white;
            border:none;
            padding:14px 28px;
            border-radius:10px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:8px;
            transition:background 0.2s ease, transform 0.2s ease;
        }

        .btn-create:hover{
            background:#059669;
            transform:translateY(-2px);
        }

        .users-table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:14px;
            overflow:hidden;
            box-shadow:0 12px 28px rgba(15, 23, 42, 0.08);
        }

        .users-table thead{
            background:#f8fafc;
            border-bottom:2px solid #e2e8f0;
        }

        .users-table th{
            padding:18px 24px;
            text-align:left;
            font-size:14px;
            font-weight:700;
            color:#475569;
            text-transform:uppercase;
            letter-spacing:0.05em;
        }

        .users-table tbody tr{
            border-bottom:1px solid #e2e8f0;
            transition:background 0.15s ease;
        }

        .users-table tbody tr:hover{
            background:#f8fafc;
        }

        .users-table td{
            padding:18px 24px;
            font-size:15px;
            color:#1f2937;
        }

        .user-name{
            font-weight:600;
            color:#111827;
        }

        .user-email{
            color:#6b7280;
            font-size:14px;
        }

        .role-badge{
            display:inline-block;
            padding:6px 12px;
            border-radius:6px;
            font-size:13px;
            font-weight:600;
            text-transform:capitalize;
        }

        .role-admin{
            background:#fecaca;
            color:#7f1d1d;
        }

        .role-staff{
            background:#bfdbfe;
            color:#1e40af;
        }

        .role-user{
            background:#d1d5db;
            color:#374151;
        }

        .actions{
            display:flex;
            gap:12px;
            align-items:center;
        }

        .action-btn{
            background:none;
            border:none;
            padding:8px 12px;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
            transition:background 0.2s ease;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            color:white;
        }

        .btn-view{
            background:#3b82f6;
        }

        .btn-view:hover{
            background:#2563eb;
        }

        .btn-edit{
            background:#f59e0b;
        }

        .btn-edit:hover{
            background:#d97706;
        }

        .btn-delete{
            background:#ef4444;
        }

        .btn-delete:hover{
            background:#dc2626;
        }

        .empty-state{
            text-align:center;
            padding:60px 40px;
            background:white;
            border-radius:14px;
            box-shadow:0 12px 28px rgba(15, 23, 42, 0.08);
        }

        .empty-state-text{
            font-size:28px;
            font-weight:300;
            color:#9ca3af;
        }

        /* =========================
            RESPONSIVE
        ========================== */

        @media(max-width:1000px){

            .brand-title{
                font-size:40px;
            }

            .container{
                padding:50px 30px;
            }

            .page-title{
                font-size:32px;
            }

            .page-header{
                flex-direction:column;
                gap:20px;
                align-items:flex-start;
            }

            .navbar{
                flex-direction:column;
                height:auto;
                padding:20px;
                gap:20px;
            }

            .nav-right{
                width:100%;
                justify-content:center;
            }

            .users-table th,
            .users-table td{
                padding:12px 16px;
                font-size:13px;
            }

            .actions{
                gap:8px;
            }

            .action-btn{
                padding:6px 10px;
                font-size:14px;
            }
        }

    </style>

</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar">

        {{-- LEFT --}}
        <div class="logo-section">
            <img src="{{ asset('img/logo.png') }}" alt="logo">
        </div>

        {{-- CENTER --}}
        <div class="brand-title">
            HELPDESK
        </div>

        {{-- RIGHT --}}
        <div class="nav-right">

            <a href="{{ route('dashboard')}}" class="submit-request">
                Dashboard
            </a>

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

        <div class="page-header">
            <h1 class="page-title">User Management</h1>
            @can('create-users')
                <a href="{{ route('user.create') }}" class="btn-create">
                    + Add New User
                </a>
            @endcan
        </div>

        @if(isset($users) && $users->count() > 0)
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="user-name">{{ $user->name }}</div>
                            </td>
                            <td>
                                <div class="user-email">{{ $user->email }}</div>
                            </td>
                            <td>
                                @foreach($user->getRoleNames() as $role)
                                    <span class="role-badge role-{{ strtolower($role) }}">
                                        {{ ucfirst($role) }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <div class="actions">
                                    @can('view-users')
                                        <a href="{{ route('user.show', $user->id) }}" class="action-btn btn-view">
                                            👁
                                        </a>
                                    @endcan
                                    @can('edit-users')
                                        <a href="{{ route('user.edit', $user->id) }}" class="action-btn btn-edit">
                                            ✏️
                                        </a>
                                    @endcan
                                    @can('delete-users')
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-delete">
                                                🗑️
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <p class="empty-state-text">No users found</p>
            </div>
        @endif

    </div>

</body>
</html>
