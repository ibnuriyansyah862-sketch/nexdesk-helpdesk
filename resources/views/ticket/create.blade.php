{{-- resources/views/tickets/create.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Ticket</title>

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
            height:95px;
            background:#d9d9d9;

            display:flex;
            align-items:center;
            justify-content:space-between;

            padding:0 35px;
        }

        .logo-section img{
            width:75px;
            height:75px;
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
            gap:30px;
        }

        .nav-link{
            text-decoration:none;
            color:#111;
            font-size:18px;
            font-weight:600;
        }

        .user-btn{
            width:140px;
            height:52px;

            background:#666;
            color:white;

            border:none;
            border-radius:12px;

            font-size:18px;
            font-weight:600;

            cursor:pointer;
        }

        /* =========================
            FORM
        ========================== */

        .container{
            width:100%;
            max-width:1200px;
            margin:40px auto;
            padding:0 30px;
        }

        .form-row{
            display:flex;
            gap:60px;
            margin-bottom:25px;
        }

        .form-group{
            width:100%;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;

            font-size:16px;
            font-weight:600;

            color:#111;
        }

        .form-input,
        .form-select{
            width:100%;
            height:52px;

            border:1px solid #777;
            background:white;

            padding:0 15px;

            font-size:16px;

            outline:none;
        }

        .textarea{
            width:100%;
            height:180px;

            border:1px solid #777;
            background:white;

            padding:15px;

            font-size:16px;

            resize:none;
            outline:none;
        }

        .upload-box{
            width:100%;
            height:48px;

            background:#d9d9d9;

            display:flex;
            align-items:center;
            justify-content:center;

            margin-bottom:25px;

            font-weight:700;
            cursor:pointer;

            position:relative;
        }

        .upload-box input{
            position:absolute;
            width:100%;
            height:100%;
            opacity:0;
            cursor:pointer;
        }

        .helper-text{
            margin-top:10px;
            font-size:14px;
            color:#333;
        }

        .submit-wrapper{
            width:100%;
            display:flex;
            justify-content:center;
            margin-top:20px;
        }

        .submit-btn{
            width:140px;
            height:55px;

            border:none;
            border-radius:10px;

            background:#31c854;
            color:white;

            font-size:18px;
            font-weight:700;

            cursor:pointer;
        }

        .submit-btn:hover{
            background:#27ae46;
        }

        .error-text{
            color:red;
            font-size:13px;
            margin-top:5px;
        }

        @media(max-width:900px){

            .form-row{
                flex-direction:column;
                gap:25px;
            }

            .brand-title{
                font-size:38px;
            }

            .navbar{
                flex-direction:column;
                height:auto;
                gap:15px;
                padding:20px;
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

            <a href="{{ route('dashboard') }}" class="nav-link">
                My Request
            </a>

            <button class="user-btn">
                {{ auth()->user()->name }}
            </button>

        </div>

    </nav>

    {{-- FORM --}}
    <div class="container">

        <form
            action="{{ route('ticket.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            {{-- FIRST & LAST NAME --}}
            <div class="form-row">

                <div class="form-group">
                    <label>First Name</label>

                    <input
                        type="text"
                        class="form-input"
                        name="users_id"
                        placeholder="First Name"
                    >
                </div>

                <div class="form-group">
                    <label>Title</label>

                    <input
                        type="text"
                        name="title"
                        class="form-input"
                        placeholder="Title"
                    >
                </div>

            </div>

            {{-- EMAIL --}}
            <div class="form-row">

                <div class="form-group">
                    <label>Email Address</label>

                    <input
                        name="email"
                        type="email"
                        class="form-input"
                        placeholder="Email Address"
                    >
                </div>

            </div>

            {{-- CATEGORY & PRIORITY --}}
            <div class="form-row">

                {{-- CATEGORY --}}
                <div class="form-group">

                    <label>Category</label>

                    <select
                        name="category_id"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- PRIORITY --}}
                <div class="form-group">

                    <label>Priority</label>

                    <select
                        name="priority"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Priority
                        </option>

                        <option value="low">
                            Low
                        </option>

                        <option value="medium">
                            Medium
                        </option>

                        <option value="high">
                            High
                        </option>

                    </select>

                    @error('priority')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            {{-- FILE --}}
            <div class="upload-box">

                UPLOAD FILE

                <input
                    type="file"
                    name="attachment"
                >

            </div>

            @error('attachment')
                <div class="error-text">
                    {{ $message }}
                </div>
            @enderror

            {{-- QUESTION --}}
            <div class="form-group">

                <label>Question</label>

                <textarea
                    name="description"
                    class="textarea"
                    placeholder="Describe your issue..."
                    required
                ></textarea>

                <div class="helper-text">
                    Please provide as much information about your issue as possible
                </div>

                @error('description')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- HIDDEN --}}
            <input
                type="hidden"
                name="user_id"
                value="{{ auth()->id() }}"
            >

            <input
                type="hidden"
                name="status"
                value="open"
            >

            {{-- SUBMIT --}}
            <div class="submit-wrapper">

                <button type="submit" class="submit-btn">
                    Submit
                </button>

            </div>

        </form>

    </div>

</body>
</html>