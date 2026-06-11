<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reply</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
        body{background:#f1f2f4;color:#111;}
        .navbar{width:100%;height:95px;background:#d9d9d9;display:flex;align-items:center;justify-content:space-between;padding:0 35px;}
        .logo-section img{width:75px;height:75px;object-fit:contain;}
        .brand-title{font-size:64px;font-weight:700;color:#667896;letter-spacing:2px;}
        .nav-right{display:flex;align-items:center;gap:15px;}
        .nav-link{color:#111;text-decoration:none;font-size:16px;font-weight:600;}
        .button-secondary{display:inline-flex;align-items:center;justify-content:center;padding:14px 20px;border-radius:12px;background:#fff;color:#111;border:1px solid #bcc3cf;text-decoration:none;}
        .container{width:100%;max-width:700px;margin:40px auto;padding:0 30px;}
        .page-title{font-size:42px;font-weight:700;margin-bottom:14px;}
        .form-card{background:#fff;border:1px solid #dbe2ea;border-radius:20px;padding:32px;box-shadow:0 12px 30px rgba(15,23,42,0.08);}
        .form-group{margin-bottom:22px;}
        .form-group label{display:block;margin-bottom:10px;font-size:16px;font-weight:700;color:#111;}
        .form-input,.form-select,.form-textarea{width:100%;border:1px solid #8e99a9;border-radius:12px;padding:14px 16px;font-size:16px;outline:none;}
        .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:#667896;}
        .form-textarea{min-height:140px;resize:vertical;}
        .submit-btn{width:100%;height:55px;border:none;border-radius:12px;background:#31c854;color:#fff;font-size:18px;font-weight:700;cursor:pointer;}
        .submit-btn:hover{background:#27ae46;}
        .back-link{display:inline-flex;align-items:center;gap:10px;color:#405a8b;text-decoration:none;font-weight:600;margin-bottom:24px;}
        .message-box{padding:18px 20px;border-radius:14px;background:#e6f5e7;color:#1f5e2a;margin-bottom:24px;}
        .error-text{margin-top:10px;color:#b91c1c;font-size:14px;}
        @media(max-width:900px){.navbar{flex-direction:column;height:auto;padding:20px;gap:18px;}.brand-title{font-size:38px;}.container{padding:0 20px;}}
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
            <button class="button-secondary" style="border-color:#667896;cursor:default;">{{ auth()->user()->name }}</button>
        </div>
    </nav>

    <div class="container">
        <a href="{{ route('reply.index') }}" class="back-link">← Back to Replies</a>

        <div class="form-card">
            <h1 class="page-title">Edit Reply</h1>

            @if(session('Success'))
                <div class="message-box">{{ session('Success') }}</div>
            @endif

            <form action="{{ route('reply.update', $reply) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="ticket_id">Ticket</label>
                    <select id="ticket_id" name="ticket_id" class="form-select" required>
                        <option value="">Select ticket</option>
                        @foreach($tickets as $ticket)
                            <option value="{{ $ticket->id }}" {{ old('ticket_id', $reply->ticket_id) == $ticket->id ? 'selected' : '' }}>{{ $ticket->title }}</option>
                        @endforeach
                    </select>
                    @error('ticket_id')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="user_id">Author</label>
                    <select id="user_id" name="user_id" class="form-select" required>
                        <option value="">Select user</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $reply->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-textarea" required>{{ old('message', $reply->message) }}</textarea>
                    @error('message')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="status">
                    <input type="hidden" name="status" value="open">
                    <label><input type="checkbox" name="status" value="in_progress" {{ old('status', $reply->status) == 'in_progress' ? 'checked' : '' }}> Mark ticket as in progress</label>
                    <label><input type="checkbox" name="status" value="closed" {{ old('status', $reply->status) == 'closed' ? 'checked' : '' }}> Mark ticket as closed</label>
                </div>
                <button type="submit" class="submit-btn">Update Reply</button>
            </form>
        </div>
    </div>
</body>
</html>