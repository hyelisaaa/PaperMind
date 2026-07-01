<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - PaperMind</title>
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
            background: #fff;
        }

        .register-box {
            width: 380px;
        }

        .social-login {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .social-btn {
            flex: 1;
            padding: 10px 8px;
            border-radius: 8px;
            border: 1px solid #d8d8d8;
            background: white;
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
            margin-bottom: 12px;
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
            border: 1px solid #bdbdbd;
            border-radius: 5px;
            font-size: 14px;
        }

        .register-btn {
            display: block;
            margin: 20px auto;
            background: #a8c6cf;
            color: white;
            border: none;
            padding: 12px 50px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .login-link {
            text-align: center;
            font-size: 13px;
        }

        .login-link a {
            text-decoration: none;
            color: #8db5c0;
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
            font-size: 90px;
            color: white;
            margin-bottom: 20px;
            position: relative;
        }

        .content h2 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #111;
        }

        .content p {
            line-height: 1.8;
            color: #333;
            font-size: 14px;
        }

        /* BACK */

        .back {
            position: absolute;
            left: 20px;
            bottom: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #d4d4d4;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #444;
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

            <div class="register-box">

                <h1 style="font-size: 28px; font-weight: bold; margin-bottom: 25px; color: #111; text-align:center;">
                    Sign Up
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

                @if ($errors->any())
                    <div
                        style="background:#fdecea; color:#b71c1c; padding:10px; border-radius:6px; margin-bottom:15px; font-size:13px;">
                        <ul style="margin-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="input-group">
                        <i class="ti ti-user"></i>
                        <input type="text" name="name" placeholder="Name" required>
                    </div>

                    <div class="input-group">
                        <i class="ti ti-mail"></i>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>

                    <div class="input-group">
                        <i class="ti ti-lock"></i>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <button type="submit" class="register-btn">
                        Sign Up
                    </button>
                </form>

                <div class="login-link">
                    Already a member?
                    <a href="/papermind-login">Sign In</a>
                </div>

            </div>

        </div>

        <div class="right">

            <div class="content">

                <div class="icon">
                    <i class="ti ti-user-plus"></i>
                </div>

                <h2>Register first</h2>

                <p>
                    Join PaperMind today and start organizing your thoughts.
                    Create your workspace in seconds — it's free to get started.
                </p>

            </div>

        </div>

    </div>

    <a href="/" class="back">◀</a>

</body>

</html>