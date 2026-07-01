<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - PaperMind</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            background: #fff;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        /* LEFT */

        .left {
            width: 55%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .login-box {
            width: 380px;
        }

        .login-box p.subtitle {
            text-align: center;
            color: #666;
            font-size: 13.5px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
            margin-bottom: 15px;
        }

        .input-group i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9b9b9b;
            font-size: 16px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 14px 14px 40px;
            border: 1px solid #bfbfbf;
            border-radius: 6px;
            font-size: 14px;
        }

        .login-btn {
            display: block;
            margin: 25px auto 0;
            background: #9fc3cd;
            color: white;
            border: none;
            padding: 12px 60px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .register {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
        }

        .register a {
            color: #9fc3cd;
            text-decoration: none;
        }

        .status-msg {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
            text-align: center;
        }

        .error-msg {
            background: #fdecea;
            color: #b71c1c;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .error-msg ul {
            margin-left: 18px;
        }

        /* RIGHT */

        .right {
            width: 45%;
            background: #a8c6cf;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content {
            width: 70%;
            text-align: center;
        }

        .icon {
            font-size: 100px;
            color: white;
            margin-bottom: 30px;
        }

        .content h1 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #111;
        }

        .content p {
            line-height: 1.8;
            color: #222;
            font-size: 14px;
        }

        /* BACK BUTTON */

        .back {
            position: absolute;
            left: 20px;
            bottom: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #cfcfcf;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #333;
            font-size: 20px;
        }

        @media(max-width:768px) {

            .container {
                flex-direction: column;
            }

            .left,
            .right {
                width: 100%;
            }

            .right {
                min-height: 300px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="left">

            <div class="login-box">

                <h1 style="font-size: 28px; font-weight: bold; margin-bottom: 15px; color: #111; text-align:center;">
                    Forgot Password
                </h1>

                <p class="subtitle">
                    No worries, we'll send you reset instructions.
                    Enter the email associated with your account.
                </p>

                @if (session('status'))
                    <div class="status-msg">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-msg">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="input-group">
                        <i class="ti ti-mail"></i>
                        <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}"
                            required>
                    </div>

                    <button type="submit" class="login-btn">
                        Send Reset Link
                    </button>

                </form>

                <div class="register">
                    Remember your password?
                    <a href="/papermind-login">
                        Back to Sign In
                    </a>
                </div>

            </div>

        </div>

        <div class="right">

            <div class="content">

                <div class="icon">
                    <i class="ti ti-key"></i>
                </div>

                <h1>
                    Let's get you back in
                </h1>

                <p>
                    Don't worry, it happens to everyone. We'll help you
                    reset your password and get back to your workspace.
                </p>

            </div>

        </div>

    </div>

    <a href="/papermind-login" class="back">◀</a>

</body>

</html>