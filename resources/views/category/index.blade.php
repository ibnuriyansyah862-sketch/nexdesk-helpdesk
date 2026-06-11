<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category List</title>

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
            gap: 25px;
        }

        .nav-link {
            color: #111;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
        }

        .user-btn {
            width: 140px;
            height: 52px;
            background: #666;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: default;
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
            margin-bottom: 16px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .button-primary,
        .button-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .button-primary {
            background: #31c854;
            color: #fff;
        }

        .button-secondary {
            background: #fff;
            color: #111;
            border: 1px solid #bcc3cf;
        }

        .message-box {
            padding: 18px 20px;
            border-radius: 14px;
            background: #e6f5e7;
            color: #1f5e2a;
            margin-bottom: 24px;
        }

        .categories-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .categories-table th,
        .categories-table td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid #f0f3f7;
        }

        .categories-table th {
            background: #f8fafc;
            font-size: 15px;
            font-weight: 700;
            color: #4b5563;
        }

        .categories-table tr:last-child td {
            border-bottom: none;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-btn,
        .delete-btn {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-btn {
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
                font-family: 'Syne', sans-serif;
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
        <div class="logo-section"><img src="{{ asset('img/logo.png') }}" alt="logo"></div>
        <div class="brand-title">HELPDESK</div>
        <div class="nav-right">
            
            <a href="{{ route('dashboard') }}" class="nav-link">My Request</a>
            @if(Auth::user()->can('create-categories') || Auth::user()->hasAnyRole(['admin']))
                <a href="{{ route('category.create') }}" class="nav-link">Categories</a>
            @endif
            
            <button class="user-btn">{{ auth()->user()->name }}</button>
        </div>
    </nav>

    <div class="container">
        <div class="toolbar">
            <h1 class="page-title">Categories</h1>
        </div>

        @if(session('Success'))
            <div class="message-box">{{ session('Success') }}</div>
        @endif

        <table class="categories-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Tickets</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->Tickets()->count() }}</td>
                        <td class="actions">
                            @if(Auth::user()->can('edit-categories') || Auth::user()->hasAnyRole(['admin']))
                                <a href="{{ route('category.edit', $category) }}" class="edit-btn">Edit</a>
                            @endif
                            @if(Auth::user()->can('delete-categories') || Auth::user()->hasAnyRole(['admin']))
                                <form action="{{ route('category.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty-row">There's not a category available. Please create a new category.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
