@extends('layouts.app')

@section('title','การ์ดถึง' .$to)

@section('content')
    <style>
        body {
            margin: 0;
        }

        .greeting-page {
            --ink: #193b2d;
            --muted: #777968;
            --paper: #fbf7e9;
            --coral: #a64b4b;
            --leaf: #315c43;
            position: relative;
            display: grid;
            min-height: 100svh;
            place-items: center;
            overflow: hidden;
            padding: 48px 20px;
            color: var(--ink);
            background-color: #f2ecd9;
            background-image: radial-gradient(#315c4314 0.8px, transparent 0.8px);
            background-size: 15px 15px;
            font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
        }

        .greeting-page,
        .greeting-page * {
            box-sizing: border-box;
        }

        .greeting-card {
            position: relative;
            width: min(100%, 620px);
            padding: clamp(32px, 7vw, 66px);
            border: 1px solid #dfd4ba;
            background: var(--paper);
            box-shadow: 0 24px 70px #28433220, 0 4px 12px #2843320d;
            text-align: center;
            animation: card-arrive 850ms cubic-bezier(.2, .75, .25, 1) both;
        }

        .greeting-card::before,
        .greeting-card::after {
            position: absolute;
            width: 18px;
            height: 18px;
            border-color: #c2a56d;
            content: "";
        }

        .greeting-card::before {
            top: 14px;
            left: 14px;
            border-top: 1px solid;
            border-left: 1px solid;
        }

        .greeting-card::after {
            right: 14px;
            bottom: 14px;
            border-right: 1px solid;
            border-bottom: 1px solid;
        }

        .greeting-mark {
            display: grid;
            width: 54px;
            aspect-ratio: 1;
            place-items: center;
            margin: 0 auto 22px;
            border: 1px solid #c2a56d;
            border-radius: 50%;
            color: var(--coral);
            font-size: 25px;
            animation: mark-arrive 900ms 250ms both;
        }

        .greeting-eyebrow {
            margin: 0 0 16px;
            color: var(--leaf);
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 12px;
            font-weight: 600;
        }

        .greeting-title {
            margin: 0;
            font-size: 50px;
            font-weight: 400;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .greeting-rule {
            width: 52px;
            height: 1px;
            margin: 25px auto;
            background: #b99559;
        }

        .greeting-wish {
            margin: 0 auto;
            color: #405b45;
            font-size: 21px;
            line-height: 1.85;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .greeting-signature {
            margin: 32px 0 0;
            color: var(--muted);
            font-size: 15px;
        }

        .greeting-signature strong {
            display: block;
            margin-top: 7px;
            color: var(--ink);
            font-size: 21px;
            font-weight: 400;
            overflow-wrap: anywhere;
        }

        .greeting-link {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 36px;
            padding: 0 19px;
            border: 1px solid #315c43;
            color: #315c43;
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 14px;
            text-decoration: none;
            transition: color 180ms ease, background-color 180ms ease, transform 180ms ease;
        }

        .greeting-link:hover {
            transform: translateY(-2px);
            background: #244a35;
            color: #fbf7e9;
        }

        .greeting-link:focus-visible {
            outline: 3px solid #a64b4b80;
            outline-offset: 4px;
        }

        .greeting-confetti {
            position: fixed;
            z-index: 2;
            top: 50%;
            left: 50%;
            width: 7px;
            height: 11px;
            pointer-events: none;
            background: var(--tone);
            animation: confetti-drift 1300ms cubic-bezier(.12, .65, .25, 1) forwards;
        }

        @keyframes card-arrive {
            from { opacity: 0; transform: translateY(24px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes mark-arrive {
            0% { opacity: 0; transform: scale(.5) rotate(-30deg); }
            70% { transform: scale(1.12) rotate(7deg); }
            100% { opacity: 1; transform: scale(1) rotate(0); }
        }

        @keyframes confetti-drift {
            from { opacity: 1; transform: translate(0, 0) rotate(0); }
            to {
                opacity: 0;
                transform: translate(var(--drift-x), var(--drift-y)) rotate(var(--spin));
            }
        }

        @media (max-width: 480px) {
            .greeting-page { padding: 24px 16px; }
            .greeting-card { padding: 42px 25px; }
            .greeting-title { font-size: 36px; }
            .greeting-wish { font-size: 18px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .greeting-card,
            .greeting-mark,
            .greeting-confetti {
                animation: none;
            }

            .greeting-link { transition: none; }
        }
    </style>

    <main class="greeting-page">
        <article class="greeting-card" aria-labelledby="greeting-title">
            <div class="greeting-mark" aria-hidden="true">✳</div>
            <p class="greeting-eyebrow">ส่งความรู้สึกดี ๆ ถึงคุณ</p>
            <h1 class="greeting-title" id="greeting-title">ถึง {{ $to }}</h1>
            <div class="greeting-rule" aria-hidden="true"></div>
            <p class="greeting-wish">{{ $wish }}</p>
            <p class="greeting-signature">ด้วยความคิดถึงจาก<strong>{{ $from }}</strong></p>
            <a class="greeting-link" href="{{ route('card.index') }}">
                สร้างการ์ดใหม่ <span aria-hidden="true">→</span>
            </a>
        </article>
    </main>

    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const confettiColors = ['#315c43', '#a64b4b', '#c2a56d', '#fbf7e9'];

            for (let index = 0; index < 26; index += 1) {
                const particle = document.createElement('span');
                const angle = (Math.PI * 2 * index) / 26;
                const distance = 90 + Math.random() * 150;

                particle.className = 'greeting-confetti';
                particle.setAttribute('aria-hidden', 'true');
                particle.style.setProperty('--tone', confettiColors[index % confettiColors.length]);
                particle.style.setProperty('--drift-x', `${Math.cos(angle) * distance}px`);
                particle.style.setProperty('--drift-y', `${Math.sin(angle) * distance}px`);
                particle.style.setProperty('--spin', `${Math.random() * 420 - 210}deg`);
                document.body.append(particle);
                window.setTimeout(() => particle.remove(), 1400);
            }
        }
    </script>

@endsection