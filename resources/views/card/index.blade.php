@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพร')

@section('content')
    <style>
        body { margin: 0; }

        .compose-page {
              --ink: #193b2d;
              --muted: #777968;
              --leaf: #315c43;
              --coral: #a64b4b;
            min-height: 100svh;
            padding: 28px 34px 70px;
            color: var(--ink);
            background-color: #f2ecd9;
            background-image: radial-gradient(#315c4314 0.8px, transparent 0.8px);
            background-size: 15px 15px;
            font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
        }

        .compose-page,
        .compose-page * { box-sizing: border-box; }

        .compose-header {
            display: flex;
            max-width: 1160px;
            align-items: center;
            justify-content: space-between;
            margin: 0 auto;
            padding-bottom: 18px;
                border-bottom: 1px solid #d8cfb9;
            color: var(--leaf);
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 12px;
        }

        .compose-brand { display: flex; align-items: center; gap: 10px; font-weight: 600; }

        .compose-brand-mark,
        .compose-preview-mark {
            display: grid;
            aspect-ratio: 1;
            place-items: center;
            border: 1px solid #d9b39a;
            border-radius: 50%;
            color: var(--coral);
        }

        .compose-brand-mark { width: 28px; font-family: Georgia, serif; font-size: 16px; }
        .compose-edition { color: var(--muted); }

        .compose-intro {
            max-width: 1160px;
            margin: 54px auto 0;
            animation: intro-arrive 650ms ease-out both;
        }

        .compose-kicker {
            margin: 0 0 14px;
            color: var(--coral);
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 12px;
            font-weight: 600;
        }

        .compose-title {
            max-width: 760px;
            margin: 0;
            font-size: 48px;
            font-weight: 400;
            line-height: 1.12;
            overflow-wrap: anywhere;
        }

        .compose-title em { color: var(--leaf); font-weight: 400; }

        .compose-description {
            margin: 16px 0 0;
            color: #647168;
            font-size: 17px;
            line-height: 1.7;
        }

        .compose-workspace {
            display: grid;
            max-width: 1060px;
            grid-template-columns: minmax(0, 1.05fr) minmax(320px, .95fr);
            align-items: center;
            gap: 82px;
            margin: 42px auto 0;
        }

        .compose-form { display: grid; gap: 26px; animation: intro-arrive 700ms 100ms ease-out both; }
        .compose-field { display: grid; gap: 8px; }

        .compose-label-row { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; }

        .compose-label {
            color: #3d5145;
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 14px;
            font-weight: 600;
        }

        .compose-count { color: #8a938c; font-family: "Segoe UI", Tahoma, sans-serif; font-size: 12px; }

        .compose-input,
        .compose-textarea {
            width: 100%;
            border: 0;
            border-bottom: 1px solid #aeb9ad;
            border-radius: 0;
                    color: #657365;
            padding: 10px 0 12px;
            background: transparent;
            color: var(--ink);
            font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
            font-size: 18px;
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }

        .compose-input::placeholder,
        .compose-textarea::placeholder { color: #a0a69e; }

        .compose-input:focus,
        .compose-textarea:focus { border-color: var(--leaf); box-shadow: 0 1px 0 var(--leaf); }

        .compose-textarea { min-height: 112px; resize: vertical; line-height: 1.65; }

        .compose-submit {
            display: flex;
            min-height: 54px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 4px;
            padding: 0 20px;
            border: 1px solid var(--leaf);
            background: var(--leaf);
            color: #fbf7e9;
            cursor: pointer;
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 15px;
            transition: background-color 180ms ease, transform 180ms ease;
        }

        .compose-submit:hover { transform: translateY(-2px); background: #244a35; }

        .compose-submit:focus-visible { outline: 3px solid #a64b4b80; outline-offset: 4px; }
        .compose-submit span { font-size: 20px; line-height: 1; }

        .compose-preview-wrap {
            display: grid;
            justify-items: center;
            gap: 15px;
            animation: note-arrive 800ms 160ms cubic-bezier(.2, .75, .25, 1) both;
        }
                    color: #9c9888; 
        .compose-preview-label {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            margin: 0;
            color: #65756a;
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 12px;
        }

        .compose-preview-label::after { width: 52px; height: 1px; background: #c4cdbf; content: ""; }

        .compose-preview-card {
            position: relative;
            display: flex;
            width: min(100%, 410px);
            min-height: 390px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 46px 38px;
            border: 1px solid #dfd4ba;
            background-color: #fbf7e9;
            background-image: repeating-linear-gradient(0deg, #78834d0a 0, #78834d0a 1px, transparent 1px, transparent 5px);
            box-shadow: 0 20px 50px #28433220, 0 3px 10px #2843320d;
            text-align: center;
        }

        .compose-preview-card::before,
        .compose-preview-card::after {
            position: absolute;
            width: 18px;
            height: 18px;
            border-color: #c2a56d;
            content: "";
        }

        .compose-preview-card::before { top: 14px; left: 14px; border-top: 1px solid; border-left: 1px solid; }
        .compose-preview-card::after { right: 14px; bottom: 14px; border-right: 1px solid; border-bottom: 1px solid; }

        .compose-preview-mark { width: 46px; margin-bottom: 20px; font-size: 22px; }
                    color: #536755;
        .compose-preview-to {
            margin: 0;
            color: var(--ink);
            font-size: 34px;
            font-weight: 400;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .compose-preview-rule { width: 42px; height: 1px; flex: 0 0 auto; margin: 20px 0; background: #b99559; }

        .compose-preview-wish {
            width: 100%;
            min-height: 72px;
            margin: 0;
            color: #657168;
                    background-color: #fbf7e9;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .compose-preview-from { margin: 24px 0 0; color: #849087; font-size: 13px; }

        .compose-preview-from strong {
            display: block;
            margin-top: 5px;
            color: var(--ink);
            font-size: 18px;
            font-weight: 400;
            overflow-wrap: anywhere;
        }

        @keyframes intro-arrive {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes note-arrive {
            from { opacity: 0; transform: translateY(20px) rotate(1deg); }
            to { opacity: 1; transform: translateY(0) rotate(0); }
        }

        @media (max-width: 760px) {
            .compose-page { padding: 22px 22px 48px; }
            .compose-intro { margin-top: 40px; }
            .compose-workspace { grid-template-columns: minmax(0, 1fr); gap: 44px; margin-top: 32px; }
            .compose-preview-wrap { grid-row: 1; }
            .compose-preview-card { min-height: 340px; }
        }

        @media (max-width: 480px) {
            .compose-page { padding: 18px 18px 40px; }
            .compose-edition { display: none; }
            .compose-intro { margin-top: 34px; }
            .compose-title { font-size: 38px; }
            .compose-description { font-size: 16px; }
            .compose-workspace { gap: 34px; }
            .compose-preview-card { min-height: 320px; padding: 38px 26px; }
            .compose-preview-to { font-size: 30px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .compose-intro,
            .compose-form,
            .compose-preview-wrap { animation: none; }

            .compose-input,
            .compose-textarea,
            .compose-submit { transition: none; }
        }
    </style>

    <main class="compose-page">
        <header class="compose-header">
            <div class="compose-brand">
                <span class="compose-brand-mark" aria-hidden="true">✳</span>
                <span>จดหมายเล็ก ๆ</span>
            </div>
            <span class="compose-edition">การ์ดอวยพร · เขียนด้วยใจ</span>
        </header>

        <section class="compose-intro" aria-labelledby="compose-title">
            <p class="compose-kicker">เขียนความรู้สึกดี ๆ ลงบนกระดาษ</p>
            <h1 class="compose-title" id="compose-title">การ์ดใบนี้<br><em>เขียนถึงใคร?</em></h1>
            <p class="compose-description">เติมคำจากใจ แล้วส่งต่อให้ใครสักคน</p>
        </section>

        <div class="compose-workspace">
            <form class="compose-form" action="{{ route('card.index') }}" method="get">
                <div class="compose-field">
                    <label class="compose-label" for="recipient">ส่งถึง</label>
                    <input class="compose-input" id="recipient" type="text" name="to" maxlength="100" placeholder="ชื่อคนพิเศษ" autocomplete="off" required>
                </div>

                <div class="compose-field">
                    <label class="compose-label" for="sender">จาก</label>
                    <input class="compose-input" id="sender" type="text" name="from" maxlength="100" placeholder="ชื่อของคุณ" autocomplete="name" required>
                </div>

                <div class="compose-field">
                    <div class="compose-label-row">
                        <label class="compose-label" for="wish">คำอวยพร</label>
                        <span class="compose-count"><span id="wish-count">0</span>/280</span>
                    </div>
                    <textarea class="compose-textarea" id="wish" name="wish" maxlength="280" placeholder="เขียนคำดี ๆ ที่อยากบอก..." required></textarea>
                </div>

                <button class="compose-submit" type="submit">
                    สร้างการ์ดอวยพร <span aria-hidden="true">→</span>
                </button>
            </form>

            <aside class="compose-preview-wrap" aria-label="ตัวอย่างการ์ด">
                <p class="compose-preview-label">ตัวอย่างการ์ด</p>
                <article class="compose-preview-card">
                    <div class="compose-preview-mark" aria-hidden="true">✳</div>
                    <h2 class="compose-preview-to" id="preview-recipient">ชื่อผู้รับ</h2>
                    <div class="compose-preview-rule" aria-hidden="true"></div>
                    <p class="compose-preview-wish" id="preview-wish">คำอวยพรของคุณจะปรากฏตรงนี้</p>
                    <p class="compose-preview-from">ด้วยความคิดถึงจาก<strong id="preview-sender">ชื่อผู้ส่ง</strong></p>
                </article>
            </aside>
        </div>
    </main>

    <script>
        const recipientInput = document.getElementById('recipient');
        const senderInput = document.getElementById('sender');
        const wishInput = document.getElementById('wish');

        recipientInput.addEventListener('input', () => {
            document.getElementById('preview-recipient').textContent = recipientInput.value.trim() || 'ชื่อผู้รับ';
        });

        senderInput.addEventListener('input', () => {
            document.getElementById('preview-sender').textContent = senderInput.value.trim() || 'ชื่อผู้ส่ง';
        });

        wishInput.addEventListener('input', () => {
            document.getElementById('preview-wish').textContent = wishInput.value.trim() || 'คำอวยพรของคุณจะปรากฏตรงนี้';
            document.getElementById('wish-count').textContent = wishInput.value.length;
        });
    </script>
@endsection


