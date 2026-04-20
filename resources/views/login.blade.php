<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
    /* ✅ GLOBAL FIX */
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: #f5f7fb;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* CARD */
    .login-card {
        width: 360px;
        background: #ffffff;
        padding: 40px 35px;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }

    .title {
        text-align: center;
        font-size: 22px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 6px;
    }

    .subtitle {
        text-align: center;
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 25px;
    }

    /* INPUT GROUP */
    .input-group {
        margin-bottom: 15px;
    }

    .input-group label {
        display: block;
        font-size: 13px;
        color: #374151;
        margin-bottom: 6px;
    }

    /* INPUT */
    .input {
        width: 100%;
        height: 44px;                 /* ✅ same height feel as button */
        padding: 0 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
        background: #fff;
    }

    .input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
    }

    /* BUTTON */
    .btn {
        width: 100%;
        height: 44px;
        border: none;
        border-radius: 8px;
        background: #4f46e5;
        color: white;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.2s;
    }

    .btn:hover {
        background: #3730a3;
    }

    /* ERROR */
    .error {
        margin-bottom: 12px;
        padding: 10px;
        font-size: 12px;
        color: #b91c1c;
        background: #fee2e2;
        border-radius: 6px;
    }

    /* FOOTER */
    .footer {
        text-align: center;
        margin-top: 15px;
        font-size: 12px;
        color: #9ca3af;
    }
</style>
</head>

<body>

<div class="login-card">

    <div class="title">Welcome Back</div>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="input-group">
            <label>Email</label>
            <input class="input" type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input class="input" type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button class="btn" type="submit">Login</button>
    </form>
</div>

</body>
</html>