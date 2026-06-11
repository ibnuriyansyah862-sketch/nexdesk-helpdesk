<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>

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
            max-width: 620px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .page-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-card {
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #111;
        }

        .form-input {
            width: 100%;
            height: 52px;
            border: 1px solid #8e99a9;
            border-radius: 12px;
            padding: 0 16px;
            font-size: 16px;
            outline: none;
        }

        .form-input:focus {
            border-color: #667896;
        }

        .submit-btn {
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 12px;
            background: #31c854;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #27ae46;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #405a8b;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .message-box {
            padding: 16px 18px;
            border-radius: 14px;
            background: #e6f5e7;
            color: #1f5e2a;
            margin-bottom: 24px;
        }

        .error-text {
            margin-top: 10px;
            color: #b91c1c;
            font-size: 14px;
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
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo-section"><img src="{{ asset('img/logo.png') }}" alt="logo"></div>
        <div class="brand-title">HELPDESK</div>
        <div class="nav-right">
            <a href="{{ route('dashboard') }}" class="nav-link">My Request</a>
            <button class="user-btn">{{ auth()->user()->name }}</button>
        </div>
    </nav>

    <div class="container">
        <a href="{{ route('category.index') }}" class="back-link">← Back to Categories</a>

        <div class="form-card">
            <h1 class="page-title">Create New Category</h1>

            @if(session('Success'))
                <div class="message-box">{{ session('Success') }}</div>
            @endif

            <form action="{{ route('category.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input id="name" type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="Enter category name" required>
                    @error('name')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="submit-btn">Save Category</button>
            </form>
        </div>
    </div>
</body>
</html>
