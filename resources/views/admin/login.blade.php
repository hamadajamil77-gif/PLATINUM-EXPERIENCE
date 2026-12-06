<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#090711">

    <title>Admin Login | PLATINUM EXPERIENCE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(135, 75, 255, .16), transparent 35%),
                radial-gradient(circle at 85% 85%, rgba(99, 42, 180, .13), transparent 35%),
                #090711;

            color: #fff;
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 460px;

            background: rgba(21, 17, 32, .94);

            border: 1px solid rgba(181, 139, 255, .2);

            border-radius: 25px;

            padding: 42px;

            box-shadow: 0 25px 80px rgba(0, 0, 0, .45);

            backdrop-filter: blur(20px);
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-icon {
            width: 65px;
            height: 65px;

            margin: auto auto 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 20px;

            background: linear-gradient(135deg, #a66cff, #5924a5);

            font-size: 28px;
            font-weight: 900;

            box-shadow: 0 10px 35px rgba(139, 76, 255, .3);
        }

        .logo h1 {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .logo h1 span {
            color: #b88cff;
        }

        .logo p {
            color: #898295;
            font-size: 12px;
            margin-top: 8px;
        }

        .form-title {
            margin-bottom: 25px;
        }

        .form-title h2 {
            font-size: 23px;
            margin-bottom: 5px;
        }

        .form-title p {
            color: #918a9e;
            font-size: 13px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            color: #d6cfe1;
        }

        .input-group input {
            width: 100%;
            height: 54px;

            border: 1px solid #352b46;
            border-radius: 12px;

            background: #0e0b17;

            padding: 0 16px;

            color: white;
            font-family: inherit;
            font-size: 14px;

            outline: none;
            transition: .3s;
        }

        .input-group input:focus {
            border-color: #a66cff;
            box-shadow: 0 0 0 3px rgba(166, 108, 255, .1);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;

            color: #aaa1b8;
            font-size: 12px;

            margin-bottom: 25px;
        }

        .remember input {
            accent-color: #a66cff;
        }

        .login-btn {
            width: 100%;
            height: 55px;

            border: 0;
            border-radius: 12px;

            background: linear-gradient(110deg, #a66cff, #7138c5);

            color: white;

            font-family: inherit;
            font-size: 15px;
            font-weight: 800;

            cursor: pointer;
            transition: .3s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(145, 85, 230, .3);
        }

        .error-box {
            background: rgba(220, 50, 70, .1);
            border: 1px solid rgba(220, 50, 70, .3);

            color: #ff8795;

            padding: 12px 15px;
            border-radius: 10px;

            font-size: 12px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;

            color: #716b7d;
            font-size: 11px;
        }

        @media(max-width: 480px) {
            .login-container {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">

            <div class="logo-icon">P</div>

            <h1>PLATINUM <span>EXPERIENCE</span></h1>

            <p>ADMINISTRATION PORTAL</p>

        </div>

        <div class="form-title">

            <h2>مرحباً بعودتك</h2>

            <p>سجل الدخول للوصول إلى لوحة التحكم</p>

        </div>

        @if ($errors->any())

            <div class="error-box">
                {{ $errors->first() }}
            </div>

        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">

            @csrf

            <div class="input-group">

                <label>البريد الإلكتروني</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@example.com"
                    required
                    autofocus
                    autocomplete="username"
                >

            </div>

            <div class="input-group">

                <label>كلمة المرور</label>

                <input
                    type="password"
                    name="password"
                    placeholder="أدخل كلمة المرور"
                    required
                    autocomplete="current-password"
                >

            </div>

            <label class="remember">

                <input type="checkbox" name="remember" value="1">

                تذكر تسجيل الدخول

            </label>

            <button type="submit" class="login-btn">

                تسجيل الدخول

            </button>

        </form>

        <div class="footer">

            © {{ date('Y') }} PLATINUM EXPERIENCE

            <br>

            Secure Administration Portal

        </div>

    </div>

</body>
</html>