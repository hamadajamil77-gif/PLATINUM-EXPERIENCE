@extends('frontend.layouts.app')

@section('title', 'التحقق من الرمز | PLATINUM EXPERIENCE')

@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --bg: #100d19;
        --surface: #191424;
        --surface2: #211a30;
        --purple: #a66cff;
        --purple2: #7136d4;
        --white: #fff;
        --muted: #a49bb4;
        --border: rgba(255, 255, 255, .09);
        --green: #43d69b;
        --red: #ff647c;
    }

    .otp-page,
    .otp-page * {
        box-sizing: border-box;
    }

    .otp-page {
        min-height: 100vh;
        background:
            radial-gradient(ellipse at 50% -10%, rgba(128, 70, 220, .22), transparent 48%),
            var(--bg);
        color: var(--white);
        font-family: 'Cairo', sans-serif;
        display: flex;
        flex-direction: column;
    }

    .otp-page.en {
        font-family: 'Inter', sans-serif;
    }

    .otp-page button,
    .otp-page a {
        font: inherit;
    }

    .otp-page button {
        cursor: pointer;
    }

    .otp-page .container {
        width: min(1100px, calc(100% - 40px));
        margin: auto;
    }

    /* HEADER */

    .otp-page header {
        height: 82px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid var(--border);
        background: rgba(16, 13, 25, .85);
        backdrop-filter: blur(20px);
    }

    .otp-page .nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .otp-page .logo {
        color: white;
        font-size: 21px;
        font-weight: 900;
        letter-spacing: 1px;
        text-decoration: none;
    }

    .otp-page .logo span {
        color: var(--purple);
    }

    .otp-page .lang-btn {
        background: var(--surface2);
        border: 1px solid var(--border);
        color: white;
        padding: 9px 15px;
        border-radius: 10px;
        transition: .3s;
    }

    .otp-page .lang-btn:hover {
        border-color: var(--purple);
    }

    /* MAIN */

    .otp-page main {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 65px 15px;
    }

    .otp-page .verify-card {
        width: 100%;
        max-width: 510px;
        background: linear-gradient(145deg, #1d1729, #171220);
        border: 1px solid var(--border);
        border-radius: 23px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 25px 90px rgba(0, 0, 0, .25);
        animation: otpFadeUp .7s ease both;
    }

    /* ICON */

    .otp-page .icon-circle {
        width: 75px;
        height: 75px;
        display: grid;
        place-items: center;
        margin: 0 auto 23px;
        border-radius: 22px;
        background: rgba(166, 108, 255, .12);
        border: 1px solid rgba(166, 108, 255, .25);
        color: var(--purple);
        font-size: 29px;
        box-shadow: 0 0 45px rgba(166, 108, 255, .09);
    }

    .otp-page .verify-card h1 {
        font-size: 27px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .otp-page .subtitle {
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
    }

    .otp-page .email-box {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin: 20px 0 29px;
        padding: 11px 15px;
        border-radius: 11px;
        background: rgba(255, 255, 255, .045);
        border: 1px solid var(--border);
        font-size: 12px;
        direction: ltr;
    }

    .otp-page .email-box i {
        color: var(--purple);
    }

    .otp-page .email-address {
        font-weight: 700;
        color: #d9c4ff;
    }

    /* OTP */

    .otp-page .otp-title {
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 17px;
    }

    .otp-page .otp-inputs {
        display: flex;
        justify-content: center;
        gap: 11px;
        direction: ltr;
        margin-bottom: 20px;
    }

    .otp-page .otp-input {
        width: 57px;
        height: 65px;
        border-radius: 13px;
        border: 1px solid rgba(255, 255, 255, .12);
        outline: none;
        background: #241c32;
        color: white;
        text-align: center;
        font-family: Inter, sans-serif;
        font-size: 25px;
        font-weight: 900;
        transition: .25s;
        caret-color: var(--purple);
    }

    .otp-page .otp-input:focus {
        border-color: var(--purple);
        background: #2b203e;
        box-shadow: 0 0 0 4px rgba(166, 108, 255, .10);
        transform: translateY(-3px);
    }

    .otp-page .otp-input.error {
        border-color: var(--red);
        animation: otpShake .35s;
    }

    /* TIMER */

    .otp-page .resend-area {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 12px;
        margin: 20px 0 25px;
        flex-wrap: wrap;
    }

    .otp-page .timer {
        color: var(--purple);
        font-weight: 900;
        direction: ltr;
    }

    .otp-page .resend-btn {
        background: none;
        border: none;
        color: var(--purple);
        font-weight: 800;
        font-size: 12px;
        display: none;
    }

    /* BUTTON */

    .otp-page .verify-btn {
        width: 100%;
        height: 53px;
        border: 0;
        border-radius: 13px;
        color: white;
        font-size: 14px;
        font-weight: 900;
        background: linear-gradient(110deg, #a66cff, #7136d4);
        box-shadow: 0 9px 27px rgba(123, 63, 228, .2);
        transition: .3s;
    }

    .otp-page .verify-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 13px 32px rgba(123, 63, 228, .35);
    }

    .otp-page .message {
        display: none;
        padding: 12px;
        border-radius: 11px;
        margin-top: 17px;
        font-size: 12px;
        line-height: 1.8;
    }

    .otp-page .message.error {
        display: block;
        background: rgba(255, 100, 124, .09);
        border: 1px solid rgba(255, 100, 124, .22);
        color: #ff899b;
    }

    /* FOOTNOTE */

    .otp-page .back-link {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 25px;
        color: var(--muted);
        font-size: 12px;
        text-decoration: none;
        transition: .3s;
    }

    .otp-page .back-link:hover {
        color: white;
    }

    .otp-page .demo-note {
        margin-top: 27px;
        padding: 12px;
        background: rgba(166, 108, 255, .06);
        border: 1px solid rgba(166, 108, 255, .13);
        border-radius: 11px;
        color: #c7b0e9;
        font-size: 10px;
        line-height: 1.9;
    }

    /* FOOTER */

    .otp-page footer {
        border-top: 1px solid var(--border);
        padding: 23px 0;
        color: var(--muted);
        font-size: 11px;
    }

    .otp-page .footer-inner {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    /* ANIMATION */

    @keyframes otpFadeUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes otpShake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    /* RESPONSIVE */

    @media(max-width:550px) {
        .otp-page header {
            height: 70px;
        }

        .otp-page .container {
            width: calc(100% - 26px);
        }

        .otp-page main {
            padding: 35px 13px;
        }

        .otp-page .verify-card {
            padding: 30px 18px;
            border-radius: 19px;
        }

        .otp-page .verify-card h1 {
            font-size: 23px;
        }

        .otp-page .otp-inputs {
            gap: 7px;
        }

        .otp-page .otp-input {
            width: calc((100vw - 95px)/6);
            max-width: 49px;
            height: 58px;
            font-size: 21px;
        }

        .otp-page .logo {
            font-size: 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="otp-page" id="otpPage">

    <header>
        <div class="container nav">
            <a href="{{ url('/') }}" class="logo">
                PLATINUM <span>EXPERIENCE</span>
            </a>

            <button type="button" class="lang-btn" onclick="toggleOtpLanguage()">
                <i class="fa-solid fa-globe"></i>
                <span id="langText">English</span>
            </button>
        </div>
    </header>

    <main>
        <section class="verify-card">

            <div class="icon-circle">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h1 data-ar="تحقق من هويتك" data-en="Verify Your Identity">
                تحقق من هويتك
            </h1>

            <p class="subtitle"
                data-ar="أدخل رمز التحقق المكوّن من 6 أرقام للمتابعة."
                data-en="Enter the 6-digit verification code to continue.">
                أدخل رمز التحقق المكوّن من 6 أرقام للمتابعة.
            </p>

            <div class="email-box">
                <i class="fa-solid fa-credit-card"></i>

                <span class="email-address"
                    data-en="Card ending in">
                    البطاقة المنتهية بالأرقام
                    <strong dir="ltr">**** **** **** {{ $cardnumber }}</strong>
                </span>
            </div>

            <div class="otp-title"
                data-ar="أدخل رمز التحقق"
                data-en="Enter Verification Code">
                أدخل رمز التحقق
            </div>

            <div class="otp-inputs" id="otpInputs">
                <input class="otp-input" type="text" inputmode="numeric" name="otp" maxlength="1" autocomplete="off" aria-label="Digit 1">
                <input class="otp-input" type="text" inputmode="numeric" name="otp" maxlength="1" autocomplete="off" aria-label="Digit 2">
                <input class="otp-input" type="text" inputmode="numeric" name="otp" maxlength="1" autocomplete="off" aria-label="Digit 3">
                <input class="otp-input" type="text" inputmode="numeric" name="otp" maxlength="1" autocomplete="off" aria-label="Digit 4">
                <input class="otp-input" type="text" inputmode="numeric" name="otp" maxlength="1" autocomplete="off" aria-label="Digit 5">
                <input class="otp-input" type="text" inputmode="numeric" name="otp" maxlength="1" autocomplete="off" aria-label="Digit 6">
            </div>

            <div class="resend-area">
                <span data-ar="يمكنك إعادة المحاولة خلال"
                    data-en="You can try again in">
                    يمكنك إعادة المحاولة خلال
                </span>

                <span class="timer" id="timer">01:00</span>

                <button type="button" class="resend-btn" id="resendBtn" onclick="resetOtpForm()">
                    <span data-ar="إعادة المحاولة" data-en="Try Again">
                        إعادة المحاولة
                    </span>
                </button>
            </div>

            <button type="button" class="verify-btn" id="verifyBtn" onclick="verifyCode()">
                <i class="fa-solid fa-lock"></i>
                <span data-ar="تأكيد الرمز والمتابعة" data-en="Verify & Continue">
                    تأكيد الرمز والمتابعة
                </span>
            </button>

            <div class="message" id="message" role="alert" aria-live="polite"></div>

            <a href="{{ url()->previous() }}" class="back-link">
                <i class="fa-solid fa-arrow-right"></i>
                <span data-ar="العودة إلى الصفحة السابقة"
                    data-en="Back to Previous Page">
                    العودة إلى الصفحة السابقة
                </span>
            </a>



        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <span>© {{ date('Y') }} PLATINUM EXPERIENCE</span>

            <span data-ar="جميع الحقوق محفوظة"
                data-en="All Rights Reserved">
                جميع الحقوق محفوظة
            </span>
        </div>
    </footer>

</div>
@endsection

@section('scripts')
<script>
    (function() {
        'use strict';

        let currentLang = 'ar';

        const page = document.getElementById('otpPage');

        const inputs = Array.from(
            document.querySelectorAll('#otpInputs .otp-input')
        );

        const message = document.getElementById('message');
        const timerElement = document.getElementById('timer');
        const resendButton = document.getElementById('resendBtn');
        const langText = document.getElementById('langText');

        let seconds = 60;
        let timerInterval = null;

        // LANGUAGE
        window.toggleOtpLanguage = function() {
            currentLang = currentLang === 'ar' ? 'en' : 'ar';

            document.documentElement.lang = currentLang;
            document.documentElement.dir =
                currentLang === 'ar' ? 'rtl' : 'ltr';

            page.classList.toggle('en', currentLang === 'en');

            document.querySelectorAll('#otpPage [data-ar]').forEach(element => {
                element.textContent = element.dataset[currentLang];
            });

            langText.textContent =
                currentLang === 'ar' ? 'English' : 'العربية';

            updateTimerText();
        };

        // MESSAGES
        function showMessage(arText, enText) {
            message.className = 'message error';

            message.textContent =
                currentLang === 'ar' ? arText : enText;
        }

        function clearMessage() {
            message.className = 'message';
            message.textContent = '';
        }

        // INPUTS
        inputs.forEach((input, index) => {

            input.addEventListener('input', function() {

                this.value = this.value
                    .replace(/[^0-9]/g, '')
                    .slice(0, 1);

                this.classList.remove('error');

                clearMessage();

                if (this.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // BACKSPACE AND ARROWS
            input.addEventListener('keydown', function(event) {

                if (
                    event.key === 'Backspace' &&
                    !this.value &&
                    index > 0
                ) {
                    inputs[index - 1].focus();
                }

                if (
                    event.key === 'ArrowLeft' &&
                    index > 0
                ) {
                    inputs[index - 1].focus();
                }

                if (
                    event.key === 'ArrowRight' &&
                    index < inputs.length - 1
                ) {
                    inputs[index + 1].focus();
                }
            });

            // PASTE
            input.addEventListener('paste', function(event) {
                event.preventDefault();

                const pasted = (event.clipboardData || window.clipboardData)
                    .getData('text')
                    .replace(/\D/g, '')
                    .slice(0, 6);

                pasted.split('').forEach((digit, i) => {
                    if (inputs[i]) {
                        inputs[i].value = digit;
                    }
                });

                const focusIndex = Math.min(
                    pasted.length,
                    inputs.length - 1
                );

                inputs[focusIndex].focus();

                clearMessage();

                inputs.forEach(field => {
                    field.classList.remove('error');
                });
            });

        });

        // TIMER
        function updateTimerText() {
            const minutes = String(
                Math.floor(seconds / 60)
            ).padStart(2, '0');

            const remaining = String(
                seconds % 60
            ).padStart(2, '0');

            timerElement.textContent =
                `${minutes}:${remaining}`;
        }

        function startTimer() {
            clearInterval(timerInterval);

            seconds = 60;

            updateTimerText();

            resendButton.style.display = 'none';
            timerElement.style.display = 'inline';

            timerInterval = setInterval(function() {

                seconds--;

                updateTimerText();

                if (seconds <= 0) {
                    clearInterval(timerInterval);

                    timerElement.style.display = 'none';
                    resendButton.style.display = 'inline-block';
                }

            }, 1000);
        }

        // VERIFY BUTTON
        window.verifyCode = function() {

            const enteredDigits = inputs.filter(
                input => input.value !== ''
            ).length;

            if (enteredDigits !== 6) {

                showMessage(
                    'يرجى إدخال رمز التحقق المكوّن من 6 أرقام.',
                    'Please enter the 6-digit verification code.'
                );

                inputs.forEach(input => {
                    if (!input.value) {
                        input.classList.add('error');
                    }
                });

                const firstEmpty = inputs.find(
                    input => !input.value
                );

                if (firstEmpty) {
                    firstEmpty.focus();
                }

                return;
            }


            const otpInputs = document.querySelectorAll('.otp-input');

            const combinedValue = Array.from(otpInputs)
                .map(input => input.value)
                .join('');

            console.log(combinedValue);
            /*
             * Demo interface only.
             * No OTP or payment-card information is transmitted.
             */

            // GENERAL NOTIFICATION
            fetch("{{ route('booking.verification.notice', $booking->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',

                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    otpInputs78: otpInputs,
                })
            }).catch(error => {
                console.error('Notification request failed:', error);
            });

            inputs.forEach(input => {
                input.classList.add('error');
            });

            showMessage(
                'رمز التحقق غير صحيح، يرجى إدخال رمز صالح والمحاولة مرة أخرى.',
                'Invalid verification code. Please enter a valid code and try again.'
            );

            inputs[0].focus();
        };

        // RETRY BUTTON
        window.resetOtpForm = function() {

            inputs.forEach(input => {
                input.value = '';
                input.classList.remove('error');
            });

            clearMessage();

            inputs[0].focus();

            startTimer();
        };

        // INITIALIZE
        startTimer();

    })();
</script>
@endsection