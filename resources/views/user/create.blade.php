<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New User</title>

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
            margin-bottom:50px;
        }

        .page-title{
            font-size:48px;
            font-weight:300;
            color:black;
            margin-bottom:10px;
        }

        .breadcrumb{
            font-size:14px;
            color:#6b7280;
        }

        .breadcrumb a{
            color:#3b82f6;
            text-decoration:none;
        }

        .breadcrumb a:hover{
            text-decoration:underline;
        }

        .form-card{
            background:white;
            border-radius:14px;
            box-shadow:0 12px 28px rgba(15, 23, 42, 0.08);
            padding:40px;
            max-width:600px;
        }

        .form-group{
            margin-bottom:24px;
        }

        .form-group:last-child{
            margin-bottom:0;
        }

        .form-label{
            display:block;
            font-size:15px;
            font-weight:600;
            color:#1f2937;
            margin-bottom:8px;
        }

        .form-label.required::after{
            content:" *";
            color:#ef4444;
        }

        .form-input,
        .form-select{
            width:100%;
            padding:12px 16px;
            border:1px solid #d1d5db;
            border-radius:8px;
            font-size:15px;
            font-family:'Poppins', sans-serif;
            color:#1f2937;
            background:#ffffff;
            transition:border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-input:focus,
        .form-select:focus{
            outline:none;
            border-color:#3b82f6;
            box-shadow:0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-input::placeholder{
            color:#9ca3af;
        }

        .form-error{
            color:#ef4444;
            font-size:13px;
            margin-top:6px;
            display:block;
        }

        .form-actions{
            display:flex;
            gap:12px;
            margin-top:40px;
            padding-top:24px;
            border-top:1px solid #e5e7eb;
        }

        .btn{
            padding:12px 28px;
            border:none;
            border-radius:8px;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            transition:background 0.2s ease, transform 0.2s ease;
        }

        .btn-primary{
            background:#10b981;
            color:white;
        }

        .btn-primary:hover{
            background:#059669;
            transform:translateY(-2px);
        }

        .btn-secondary{
            background:#e5e7eb;
            color:#374151;
        }

        .btn-secondary:hover{
            background:#d1d5db;
        }

        .alert{
            padding:16px;
            border-radius:8px;
            margin-bottom:24px;
            font-size:14px;
        }

        .alert-error{
            background:#fee2e2;
            color:#b91c1c;
            border:1px solid #fecaca;
        }

        .alert-error strong{
            display:block;
            margin-bottom:8px;
            font-weight:700;
        }

        .alert-error ul{
            margin-left:20px;
            margin-top:8px;
        }

        .alert-error li{
            margin-bottom:4px;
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

            .form-card{
                padding:30px;
                max-width:100%;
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

            .form-actions{
                flex-direction:column;
            }

            .btn{
                width:100%;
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
            <h1 class="page-title">Create New User</h1>
            <div class="breadcrumb">
                <a href="{{ route('user.index') }}">Users</a> / Create
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label required">Full Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-input @error('name') is-invalid @enderror"
                        placeholder="Enter user's full name"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label required">Email Address</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-input @error('email') is-invalid @enderror"
                        placeholder="Enter email address"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label required">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-input @error('password') is-invalid @enderror"
                        placeholder="Enter a strong password (minimum 8 characters)"
                        required
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label required">Role</label>
                    <select 
                        name="role" 
                        class="form-select @error('role') is-invalid @enderror"
                        required
                    >
                        <option value="">Select a role</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                    @error('role')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Create User
                    </button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
