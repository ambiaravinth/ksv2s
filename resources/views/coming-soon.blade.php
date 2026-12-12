<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#070b1b" />
  <meta name="description" content="Something beautiful is on its way. Stay tuned." />
  <title>KavinSV2Samayal</title>

  <style>
    :root {
      color-scheme: dark;
      --bg: #070b1b;
      --text: #f6f7ff;
      --muted: #a8b0ca;
      --pink: #ff5bbd;
      --mint: #5fffd0;
      --violet: #9b7bff;
      --line: rgba(255,255,255,.13);
    }
    * { box-sizing: border-box; }
    html { min-height: 100%; }
    body {
      margin: 0;
      min-height: 100vh;
      min-height: 100svh;
      overflow-x: hidden;
      display: grid;
      place-items: center;
      padding: 32px 20px;
      background: var(--bg);
      color: var(--text);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }
    .aurora, .aurora::before, .aurora::after {
      position: fixed;
      inset: -25%;
      z-index: -2;
      pointer-events: none;
      content: "";
    }
    .aurora {
      background:
        radial-gradient(ellipse at 18% 24%, rgba(50, 92, 255, .30), transparent 38%),
        radial-gradient(ellipse at 82% 22%, rgba(255, 63, 175, .22), transparent 35%),
        radial-gradient(ellipse at 60% 85%, rgba(25, 230, 170, .19), transparent 38%),
        #070b1b;
      filter: saturate(125%);
    }
    .aurora::before {
      inset: 0;
      background: conic-gradient(from 180deg at 50% 50%, transparent 0deg, rgba(74, 102, 255, .12) 75deg, rgba(255, 77, 188, .15) 150deg, rgba(69, 255, 203, .12) 230deg, transparent 310deg);
      filter: blur(75px);
      animation: aurora-drift 18s ease-in-out infinite alternate;
    }
    .aurora::after {
      inset: 0;
      background-image: radial-gradient(rgba(255,255,255,.55) .7px, transparent .9px);
      background-size: 58px 58px;
      opacity: .17;
      mask-image: linear-gradient(to bottom, black, transparent 90%);
    }
    @keyframes aurora-drift {
      from { transform: rotate(-12deg) scale(1.05) translate3d(-2%, -1%, 0); }
      to { transform: rotate(15deg) scale(1.2) translate3d(3%, 2%, 0); }
    }
    .orb {
      position: fixed;
      z-index: -1;
      width: 260px;
      aspect-ratio: 1;
      border-radius: 50%;
      filter: blur(75px);
      opacity: .2;
      pointer-events: none;
      animation: float 12s ease-in-out infinite alternate;
    }
    .orb.one { background: var(--pink); top: 8%; right: 8%; }
    .orb.two { background: var(--mint); bottom: 3%; left: 5%; animation-delay: -5s; }
    @keyframes float { to { transform: translate(35px, -25px) scale(1.15); } }

    .shell { width: min(100%, 920px); }
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin: 0 auto 26px;
      width: min(100%, 820px);
    }
    .brand { display: inline-flex; align-items: center; gap: 10px; font-size: .88rem; font-weight: 750; letter-spacing: .12em; text-transform: uppercase; }
    .brand-mark {
      width: 30px; height: 30px; border-radius: 10px;
      background: linear-gradient(135deg, var(--pink), var(--violet) 52%, var(--mint));
      box-shadow: 0 0 25px rgba(174, 112, 255, .35);
      transform: rotate(-8deg);
    }
    .status { display: inline-flex; align-items: center; gap: 8px; color: #c7d2e9; font-size: .75rem; letter-spacing: .12em; text-transform: uppercase; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--mint); box-shadow: 0 0 12px var(--mint); }

    .panel {
      position: relative;
      isolation: isolate;
      overflow: hidden;
      width: min(100%, 820px);
      margin: 0 auto;
      padding: clamp(36px, 7vw, 76px) clamp(22px, 7vw, 76px) 42px;
      text-align: center;
      border: 1px solid var(--line);
      border-radius: 30px;
      background: linear-gradient(145deg, rgba(18, 26, 54, .82), rgba(10, 15, 34, .68));
      box-shadow: 0 30px 100px rgba(0,0,0,.38), inset 0 1px 0 rgba(255,255,255,.07);
      backdrop-filter: blur(22px);
      -webkit-backdrop-filter: blur(22px);
    }
    .panel::before {
      content: ""; position: absolute; z-index: -1; inset: 0 15% auto; height: 1px;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.55), transparent);
    }
    .eyebrow {
      display: inline-flex; align-items: center; gap: 9px;
      padding: 8px 13px; margin-bottom: 27px;
      border: 1px solid rgba(255,255,255,.14); border-radius: 999px;
      background: rgba(255,255,255,.045); color: #d7d9f4;
      font-size: .72rem; font-weight: 650; letter-spacing: .16em; text-transform: uppercase;
    }
    .eyebrow span { color: var(--mint); font-size: .95rem; }
    h1 {
      max-width: 700px; margin: 0 auto;
      font-size: clamp(3.1rem, 9.2vw, 5.8rem);
      line-height: .98; letter-spacing: -.075em; font-weight: 820;
    }
    h1 .gradient {
      display: block;
      padding: 0 .02em .12em;
      background: linear-gradient(100deg, #fff 8%, #d9d3ff 36%, #ff8bd0 67%, #76ffda 100%);
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .intro { max-width: 510px; margin: 25px auto 0; color: var(--muted); font-size: clamp(.96rem, 2vw, 1.08rem); line-height: 1.8; }
    .divider {
      width: 72px; height: 2px; margin: 31px auto;
      border-radius: 5px; background: linear-gradient(90deg, var(--pink), var(--violet), var(--mint));
      box-shadow: 0 0 18px rgba(190, 115, 255, .5);
    }
    .notify-label { margin-bottom: 13px; color: #e9eafa; font-size: .88rem; font-weight: 650; }
    .notify-form {
      display: flex; gap: 9px; width: min(100%, 470px); margin: 0 auto;
      padding: 6px; border: 1px solid rgba(255,255,255,.15); border-radius: 15px;
      background: rgba(2, 7, 22, .45); box-shadow: inset 0 1px 5px rgba(0,0,0,.2);
    }
    .notify-form input {
      min-width: 0; flex: 1; padding: 0 12px; border: 0; outline: 0;
      color: var(--text); background: transparent; font: inherit; font-size: .9rem;
    }
    .notify-form input::placeholder { color: #78839f; }
    .notify-form:focus-within { border-color: rgba(133, 255, 222, .65); box-shadow: 0 0 0 3px rgba(95,255,208,.08); }
    .notify-form button {
      flex: 0 0 auto; border: 0; border-radius: 10px; padding: 13px 19px;
      color: #07121d; background: linear-gradient(105deg, #78f9d5, #a5f6c6);
      font: inherit; font-size: .84rem; font-weight: 800; cursor: pointer;
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .notify-form button:hover { transform: translateY(-1px); box-shadow: 0 7px 24px rgba(95,255,208,.2); }
    .notify-form button:focus-visible, input:focus-visible { outline: 2px solid white; outline-offset: 3px; }
    .form-note { min-height: 22px; margin: 11px 0 0; color: #8f9bb8; font-size: .74rem; }
    .form-note.success { color: var(--mint); }
    .bottom {
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
      width: min(100%, 820px); margin: 22px auto 0; color: #78839f; font-size: .72rem;
    }
    .socials { display: flex; gap: 8px; }
    .socials a {
      display: grid; place-items: center; width: 32px; height: 32px; border-radius: 50%;
      border: 1px solid rgba(255,255,255,.13); color: #b6bfd7; text-decoration: none;
      background: rgba(255,255,255,.035); transition: .2s ease;
    }
    .socials a:hover { color: white; border-color: rgba(255,255,255,.4); transform: translateY(-2px); }
    @media (max-width: 520px) {
      body { padding: 22px 14px; }
      .topbar { margin-bottom: 18px; }
      .panel { border-radius: 23px; padding-top: 43px; padding-bottom: 31px; }
      .eyebrow { margin-bottom: 23px; font-size: .64rem; }
      .intro { margin-top: 19px; line-height: 1.7; }
      .notify-form { flex-direction: column; padding: 7px; }
      .notify-form input { min-height: 44px; padding: 0 10px; }
      .notify-form button { min-height: 46px; }
      .bottom { align-items: flex-start; flex-direction: column; margin-top: 17px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>

</head>
<body>
  <div class="aurora" aria-hidden="true"></div>
  <div class="orb one" aria-hidden="true"></div>
  <div class="orb two" aria-hidden="true"></div>

  <main class="shell">
    <header class="topbar">
      <div class="brand"><span class="brand-mark" aria-hidden="true"></span><span>KavinSV2Samayal</span></div>
      <div class="status"><span class="status-dot" aria-hidden="true"></span> In Progress</div>
    </header>

    <section class="panel" aria-labelledby="headline">
      <div class="eyebrow"><span aria-hidden="true">✦</span> A little something is brewing</div>
      <h1 id="headline">KavinSV2Samayal is <span class="gradient">coming soon.</span></h1>
      <p class="intro">We’re putting the finishing touches on something special. A fresh experience, made to inspire. Stay close — the reveal is coming soon.</p>
      <div class="divider" aria-hidden="true"></div>
      <p class="notify-label">Be the first to know when we launch</p>
    </section>

    <footer class="bottom">
      <span>© <span id="year"></span> kavinsv2samayal. Made for what’s next.</span>
      <!-- <nav class="socials" aria-label="Social links">
        <a href="#" aria-label="Instagram" title="Instagram">ig</a>
        <a href="#" aria-label="X" title="X">𝕏</a>
        <a href="#" aria-label="LinkedIn" title="LinkedIn">in</a>
      </nav> -->
    </footer>
  </main>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
    document.getElementById('notifyForm').addEventListener('submit', function (event) {
      event.preventDefault();
      const email = document.getElementById('email');
      const note = document.getElementById('formNote');
      if (!email.checkValidity()) {
        email.reportValidity();
        return;
      }
      note.textContent = 'Thanks! This demo form is ready to connect to your mailing-list service.';
      note.classList.add('success');
      email.value = '';
    });
  </script>
</body>
</html>
