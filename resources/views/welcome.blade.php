<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaperMind</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        /* NAVBAR */
        .navbar {
            background: #a8c6cf;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #111;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .login {
            text-decoration: none;
            color: white;
            font-weight: 600;
        }

        .free-btn {
            text-decoration: none;
            background: white;
            color: #9cbec8;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
        }

        /* HERO */
        .hero {
            max-width: 900px;
            margin: 80px auto;
            text-align: center;
        }

        .hero h1 {
            font-size: 64px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 40px;
            color: #111;
        }

        .hero p {
            font-size: 18px;
            color: #444;
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
        }

        .buttons {
            margin-top: 60px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .signup {
            background: #a8c6cf;
            color: white;
            border: none;
            padding: 16px 35px;
            border-radius: 14px;
            font-size: 16px;
            cursor: pointer;
        }

        .google {
            background: white;
            border: 1px solid #ddd;
            padding: 16px 30px;
            border-radius: 14px;
            cursor: pointer;
            text-decoration: none;
            color: #111;
            display: inline-flex;
            align-items: center;
        }

        .terms {
            margin-top: 30px;
            color: #666;
            font-size: 14px;
            line-height: 1.8;
        }

        .terms a {
            color: #8aaec0;
            text-decoration: none;
        }

        .signup {
            background: #a8c6cf;
            color: white;
            padding: 16px 35px;
            border-radius: 14px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>

<body>

    <nav class="navbar">

        <div class="logo">
            papermind
        </div>

        <div class="nav-right">

            <a href="/papermind-login" class="login">
                Log in
            </a>

            @if(!auth()->check())
                <a href="{{ route('premium') }}" class="free-btn">
                    Get PaperMind It's Free
                </a>
            @elseif(auth()->user()->role !== 'premium')
                <a href="{{ route('premium') }}" class="free-btn">
                    Upgrade Premium
                </a>
            @endif


        </div>

    </nav>

    <section class="hero">

        <h1>
            All Your Academic Writing<br>
            Needs in One Platform.
        </h1>

        <p>
            Capture your ideas, organize your notes, and keep everything in one place.
            PaperMind helps you focus on thinking big, while we take care of the rest.
        </p>

        <div class="buttons">

            <a href="/papermind-register" class="signup">
                Sign Up It's free →
            </a>
            <a href="/papermind-register" class="google">
                <svg width="18" height="18" viewBox="0 0 48 48" style="vertical-align: middle; margin-right: 8px;">
                    <path fill="#FFC107"
                        d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.5 6 29.5 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20s20-8.9 20-20c0-1.3-.1-2.7-.4-3.5z" />
                    <path fill="#FF3D00"
                        d="M6.3 14.7l6.6 4.8C14.5 16 18.9 13 24 13c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.5 6 29.5 4 24 4c-7.7 0-14.3 4.4-17.7 10.7z" />
                    <path fill="#4CAF50"
                        d="M24 44c5.3 0 10.1-2 13.7-5.3l-6.3-5.3C29.4 35.1 26.8 36 24 36c-5.3 0-9.6-3.3-11.3-7.9l-6.6 5.1C9.6 39.6 16.2 44 24 44z" />
                    <path fill="#1976D2"
                        d="M43.6 20.5H42V20H24v8h11.3c-0.8 2.3-2.3 4.3-4.2 5.7l6.3 5.3C40.9 36.3 44 30.6 44 24c0-1.3-.1-2.7-.4-3.5z" />
                </svg>
                Sign up with Google
            </a>

        </div>

        <div class="terms">

            By signing up, you agree to the
            <a href="/terms">Terms and Conditions</a>
            and
            <a href="/privacy-policy">Privacy Policy</a>.

            <br>

        </div>

    </section>

</body>

</html>