<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply Details</title>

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
            font-family:'Syne', 'Poppins', sans-serif;
            font-size:48px;
            font-weight:800;
            color:#667896;
            letter-spacing:2px;
            text-align:center;
            flex:1 1 auto;
            min-width:200px;
        }

        .logo-section img {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .brand-title {
            font-size: 64px;
            font-weight: 700;
            color: #667896;
            letter-spacing: 2px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-link {
            color: #111;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
        }

        .button-secondary,
        .user-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px;
            border-radius: 12px;
            text-decoration: none;
            border: 1px solid #bcc3cf;
            background: #fff;
            color: #111;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .user-btn {
            border-color: #667896;
            cursor: default;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .page-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .card {
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .field {
            margin-bottom: 20px;
        }

        .field-label {
            font-size: 16px;
            font-weight: 700;
            color: #4b5563;
            margin-bottom: 8px;
            display: block;
        }

        .field-value {
            font-size: 18px;
            color: #111;
            line-height: 1.7;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .action-link {
            padding: 12px 18px;
            border-radius: 12px;
            background: #405a8b;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
        }

        .message-box {
            padding: 18px 20px;
            border-radius: 14px;
            background: #e6f5e7;
            color: #1f5e2a;
            margin-bottom: 24px;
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
        <div class="logo-section">
            <img src="{{ asset('img/logo.png') }}" alt="logo">
        </div>
        <div class="brand-title">HELPDESK</div>
        <div class="nav-right">
            <a href="{{ route('dashboard') }}" class="nav-link">My Request</a>
            <a href="{{ route('reply.index') }}" class="button-secondary">All Replies</a>
            <button class="user-btn">{{ auth()->user()->name }}</button>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">Reply Details</h1>

        <div class="card">
            <div class="field">
                <span class="field-label">Ticket</span>
                <div class="field-value">{{ $reply->ticket->title ?? 'Unknown Ticket' }}</div>
            </div>
            <div class="field">
                <span class="field-label">Author</span>
                <div class="field-value">{{ $reply->user->name ?? 'Unknown User' }}</div>
            </div>
            <div class="field">
                <span class="field-label">Message</span>
                <div class="field-value">{{ $reply->message }}</div>
            </div>
            <div class="field">
                <span class="field-label">Created At</span>
                <div class="field-value">{{ $reply->created_at->format('M d, Y H:i') }}</div>
            </div>
            <div class="actions">
                <a href="{{ route('reply.edit', $reply) }}" class="action-link">Edit Reply</a>
                <a href="{{ route('reply.index') }}" class="action-link" style="background:#6b7280;">Back to Replies</a>
            </div>
        </div>
    </div>
</body>
</html>