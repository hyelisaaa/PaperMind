<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - PaperMind</title>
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

        .social-login {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .social-btn {
            flex: 1;
            border: 1px solid #d8d8d8;
            background: white;
            padding: 10px 8px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #333;
        }

        .social-btn i.fb-icon {
            color: #1877f2;
            font-size: 16px;
        }

        .social-btn i.google-icon {
            color: #ea4335;
            font-size: 16px;
        }

        .social-btn i.apple-icon {
            color: #000;
            font-size: 16px;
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

        .forgot {
            text-align: center;
            margin: 15px 0;
        }

        .forgot a {
            color: #9fc3cd;
            text-decoration: none;
            font-size: 13px;
        }

        .login-btn {
            display: block;
            margin: auto;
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

                <h1 style="font-size: 28px; font-weight: bold; margin-bottom: 25px; color: #111; text-align:center;">
                    Sign In
                </h1>

                <div class="social-login">

                    <button class="social-btn">
                        <i class="ti ti-brand-facebook fb-icon"></i> Facebook
                    </button>

                    <button class="social-btn">
                        <i class="ti ti-brand-google google-icon"></i> Google
                    </button>

                    <button class="social-btn">
                        <i class="ti ti-brand-apple apple-icon"></i> Apple
                    </button>

                </div>

                <form method="POST" action="/login">
                    @csrf

                    <div class="input-group">
                        <i class="ti ti-mail"></i>
                        <input type="email" name="email" placeholder="Enter your email">
                    </div>

                    <div class="input-group">
                        <i class="ti ti-lock"></i>
                        <input type="password" name="password" placeholder="Password">
                    </div>

                    <div class="forgot">
                        <a href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    </div>

                    <button type="submit" class="login-btn">
                        Sign In
                    </button>

                </form>

                <div class="register">
                    Don't have an account?
                    <a href="/papermind-register">
                        Create one
                    </a>
                </div>

            </div>

        </div>

        <div class="right">

            <div class="content">

                <div class="icon">
                    <i class="ti ti-door-exit"></i>
                </div>

                <h1>
                    Enter your office
                </h1>

                <p>
                    Pick up right where you left off. Your notes, ideas, and
                    documents are all saved and ready for you.
                </p>

            </div>

        </div>

    </div>

    <a href="/" class="back">◀</a>

</body>

</html>