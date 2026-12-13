<?php
/**
 * ------------------------------------------------------------------
 *  UNDER CONSTRUCTION — Professional Landing Page
 *  File: index.php
 *  Features: Dynamic countdown, progress, visit counter, timezone,
 *            user greeting, email collector, social links, and more.
 * ------------------------------------------------------------------
 */

// ---------- 1. CONFIGURATION ----------
date_default_timezone_set('Europe/Paris'); // change to your timezone

$config = [
    'launch_date'      => '2026-06-01 12:00:00', // target launch date
    'company_name'     => 'NovaStack',
    'company_tagline'  => 'Building the future, one line at a time.',
    'contact_email'    => 'hello@novastack.dev',
    'progress_percent' => 72,                    // static fallback
];

// ---------- 2. PHP: DYNAMIC TIME & COUNTDOWN ----------
$now       = new DateTime();
$launch    = new DateTime($config['launch_date']);
$interval  = $now->diff($launch);
$is_past   = $now > $launch;

$countdown = [
    'days'    => $is_past ? 0 : $interval->days,
    'hours'   => $is_past ? 0 : $interval->h,
    'minutes' => $is_past ? 0 : $interval->i,
    'seconds' => $is_past ? 0 : $interval->s,
];

// ---------- 3. PHP: DYNAMIC PROGRESS (auto-computed if launch date set) ----------
$start_date   = new DateTime('2025-01-01 00:00:00'); // when project started
$total_span   = max(1, $launch->getTimestamp() - $start_date->getTimestamp());
$elapsed      = max(0, $now->getTimestamp() - $start_date->getTimestamp());
$auto_progress = min(100, max(0, round(($elapsed / $total_span) * 100)));
$progress      = $is_past ? 100 : max($config['progress_percent'], $auto_progress);

// ---------- 4. PHP: USER GREETING BASED ON TIME OF DAY ----------
$hour = (int)$now->format('H');
if ($hour < 12)      $greeting = 'Good morning';
elseif ($hour < 18)  $greeting = 'Good afternoon';
else                 $greeting = 'Good evening';

// ---------- 5. PHP: VISIT COUNTER (simple text-file based) ----------
$counter_file = __DIR__ . '/visits.txt';
$visits = 0;
if (file_exists($counter_file)) {
    $visits = (int)file_get_contents($counter_file);
}
$visits++;
@file_put_contents($counter_file, $visits, LOCK_EX);

// ---------- 6. PHP: EMAIL SUBSCRIPTION HANDLER ----------
$subscribe_message = '';
$subscribe_class   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    if ($email) {
        $subs_file = __DIR__ . '/subscribers.txt';
        file_put_contents($subs_file, $email . PHP_EOL, FILE_APPEND | LOCK_EX);
        $subscribe_message = '🎉 Thanks! We\'ll notify you the moment we launch.';
        $subscribe_class   = 'text-emerald-400';
    } else {
        $subscribe_message = '⚠️ Please enter a valid email address.';
        $subscribe_class   = 'text-rose-400';
    }
}

// ---------- 7. PHP: SERVER INFO (nice for "professionals") ----------
$server_info = [
    'PHP'     => PHP_VERSION,
    'Server'  => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'Time'    => $now->format('H:i:s'),
    'Date'    => $now->format('l, F j, Y'),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($config['company_name']) ?> — Under construction. <?= htmlspecialchars($config['company_tagline']) ?>">
  <title>🚧 <?= htmlspecialchars($config['company_name']) ?> — Under Construction</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['"Space Grotesk"', 'sans-serif'],
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'shimmer': 'shimmer 3s linear infinite',
            'pulse-slow': 'pulse 4s cubic-bezier(0.4,0,0.6,1) infinite',
          },
          keyframes: {
            float: {
              '0%,100%': { transform: 'translateY(0px)' },
              '50%': { transform: 'translateY(-10px)' },
            },
            shimmer: {
              '0%': { backgroundPosition: '-200% 0' },
              '100%': { backgroundPosition: '200% 0' },
            },
          },
        },
      },
    };
  </script>

  <style>
    html, body { background-color: #070b14; }
    .grid-bg {
      background-image:
        linear-gradient(rgba(59,130,246,0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(59,130,246,0.06) 1px, transparent 1px);
      background-size: 40px 40px;
    }
    .glass {
      background: rgba(255,255,255,0.04);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(255,255,255,0.08);
    }
    .progress-fill {
      background: linear-gradient(90deg,#3b82f6,#8b5cf6,#ec4899,#3b82f6);
      background-size: 200% 100%;
      animation: shimmer 3s linear infinite;
    }
    .glow-text {
      text-shadow: 0 0 30px rgba(59,130,246,0.5);
    }
    .social-btn:hover {
      transform: translateY(-4px) scale(1.05);
      box-shadow: 0 10px 30px -10px rgba(59,130,246,0.6);
    }
    .social-btn { transition: all .3s cubic-bezier(.4,0,.2,1); }
    input:focus { outline: none; }
    ::selection { background: #3b82f6; color: #fff; }
  </style>
</head>

<body class="font-sans text-gray-200 min-h-screen grid-bg relative overflow-x-hidden">

  <!-- Ambient glow blobs -->
  <div class="fixed top-[-10%] left-[-10%] w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[120px] pointer-events-none"></div>
  <div class="fixed bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[120px] pointer-events-none"></div>
  <div class="fixed top-1/3 left-1/2 w-[400px] h-[400px] bg-pink-600/10 rounded-full blur-[120px] pointer-events-none"></div>

  <!-- ======================= HEADER BAR ======================= -->
  <header class="relative z-20 max-w-7xl mx-auto px-6 pt-8 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-900/40">
        <i class="fa-solid fa-cube text-white text-lg"></i>
      </div>
      <span class="font-display font-bold text-xl tracking-tight text-white">
        <?= htmlspecialchars($config['company_name']) ?>
      </span>
    </div>
    <div class="hidden sm:flex items-center gap-2 text-sm text-gray-400">
      <i class="fa-solid fa-circle text-emerald-400 text-[8px] animate-pulse"></i>
      <span>System online · <?= $now->format('H:i') ?></span>
    </div>
  </header>

  <!-- ======================= MAIN GRID ======================= -->
  <main class="relative z-10 max-w-7xl mx-auto px-6 py-12 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

    <!-- HERO — span 8 cols -->
    <section class="lg:col-span-8 glass rounded-3xl p-8 md:p-12 shadow-2xl shadow-black/50 animate-float">

      <!-- Badge -->
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-400/30 text-blue-300 text-xs font-semibold uppercase tracking-wider mb-6">
        <i class="fa-solid fa-hammer"></i> Under Construction
      </div>

      <!-- Greeting -->
      <p class="text-gray-400 mb-2 text-sm">
        <?= $greeting ?>, visitor 👋 — you're seeing us at <span class="text-blue-300"><?= $now->format('H:i') ?></span>
      </p>

      <!-- Headline -->
      <h1 class="font-display font-bold text-5xl md:text-6xl lg:text-7xl leading-[1.05] tracking-tight text-white glow-text">
        Something<br>
        <span class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
          big is coming.
        </span>
      </h1>

      <p class="mt-6 text-lg text-gray-400 max-w-xl leading-relaxed">
        <?= htmlspecialchars($config['company_tagline']) ?>
        We're putting the final touches on a brand-new experience — sign up below to be the first to know.
      </p>

      <!-- Countdown -->
      <div class="mt-10">
        <p class="text-xs uppercase tracking-[0.2em] text-gray-500 mb-3 font-semibold">
          <?= $is_past ? 'We are live!' : 'Estimated launch in' ?>
        </p>
        <div class="grid grid-cols-4 gap-3 max-w-md" id="countdown">
          <?php foreach (['days','hours','minutes','seconds'] as $unit): ?>
            <div class="rounded-2xl bg-white/[0.03] border border-white/10 p-3 text-center">
              <div class="font-display font-bold text-2xl md:text-3xl text-white tabular-nums" data-unit="<?= $unit ?>">
                <?= str_pad($countdown[$unit], 2, '0', STR_PAD_LEFT) ?>
              </div>
              <div class="text-[10px] uppercase tracking-widest text-gray-500 mt-1">
                <?= $unit ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Progress -->
      <div class="mt-10">
        <div class="flex items-center justify-between text-sm mb-2">
          <span class="text-gray-400 font-medium">Development progress</span>
          <span class="font-display font-bold text-white"><?= $progress ?>%</span>
        </div>
        <div class="h-3 w-full bg-white/[0.05] rounded-full overflow-hidden border border-white/5">
          <div class="progress-fill h-full rounded-full transition-all duration-1000"
               style="width: <?= $progress ?>%"></div>
        </div>
      </div>

      <!-- Email subscribe -->
      <div class="mt-10">
        <form method="POST" action="" class="flex flex-col sm:flex-row gap-3 max-w-lg">
          <div class="relative flex-1">
            <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
            <input
              type="email"
              name="email"
              required
              placeholder="you@example.com"
              class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-white/[0.05] border border-white/10 text-white placeholder-gray-500 focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20 transition"
            >
          </div>
          <button type="submit"
            class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 font-semibold text-white shadow-lg shadow-blue-900/40 hover:from-blue-400 hover:to-purple-500 hover:-translate-y-0.5 active:translate-y-0 transition-all">
            Notify Me <i class="fa-solid fa-arrow-right ml-1.5 text-sm"></i>
          </button>
        </form>
        <?php if ($subscribe_message): ?>
          <p class="mt-3 text-sm <?= $subscribe_class ?> flex items-center gap-2">
            <i class="fa-solid <?= str_contains($subscribe_class,'emerald') ? 'fa-check-circle' : 'fa-triangle-exclamation' ?>"></i>
            <?= htmlspecialchars($subscribe_message) ?>
          </p>
        <?php endif; ?>
      </div>
    </section>

    <!-- SIDEBAR — span 4 cols -->
    <aside class="lg:col-span-4 space-y-6">

      <!-- Live stats card -->
      <div class="glass rounded-3xl p-6 shadow-xl shadow-black/40">
        <h3 class="font-display font-bold text-white text-lg mb-4 flex items-center gap-2">
          <i class="fa-solid fa-chart-line text-blue-400"></i> Live Stats
        </h3>
        <ul class="space-y-3 text-sm">
          <li class="flex items-center justify-between">
            <span class="text-gray-400"><i class="fa-solid fa-eye w-4 mr-2 text-gray-500"></i>Page visits</span>
            <span class="font-mono text-white"><?= number_format($visits) ?></span>
          </li>
          <li class="flex items-center justify-between">
            <span class="text-gray-400"><i class="fa-solid fa-calendar w-4 mr-2 text-gray-500"></i>Today</span>
            <span class="font-mono text-white"><?= $now->format('M j, Y') ?></span>
          </li>
          <li class="flex items-center justify-between">
            <span class="text-gray-400"><i class="fa-solid fa-clock w-4 mr-2 text-gray-500"></i>Server time</span>
            <span class="font-mono text-white" id="serverTime"><?= $now->format('H:i:s') ?></span>
          </li>
          <li class="flex items-center justify-between">
            <span class="text-gray-400"><i class="fa-solid fa-server w-4 mr-2 text-gray-500"></i>PHP</span>
            <span class="font-mono text-white"><?= $server_info['PHP'] ?></span>
          </li>
        </ul>
      </div>

      <!-- Tech stack card -->
      <div class="glass rounded-3xl p-6 shadow-xl shadow-black/40">
        <h3 class="font-display font-bold text-white text-lg mb-4 flex items-center gap-2">
          <i class="fa-solid fa-layer-group text-purple-400"></i> What's brewing
        </h3>
        <div class="flex flex-wrap gap-2">
          <?php
          $stack = ['PHP 8', 'TailwindCSS', 'MySQL', 'Redis', 'Docker', 'REST API', 'JWT', 'CI/CD'];
          foreach ($stack as $tech):
          ?>
            <span class="px-3 py-1.5 rounded-lg bg-white/[0.04] border border-white/10 text-xs font-medium text-gray-300 hover:border-purple-400/40 hover:text-white transition">
              <?= $tech ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Contact card -->
      <div class="glass rounded-3xl p-6 shadow-xl shadow-black/40">
        <h3 class="font-display font-bold text-white text-lg mb-4 flex items-center gap-2">
          <i class="fa-solid fa-headset text-pink-400"></i> Reach us
        </h3>
        <a href="mailto:<?= htmlspecialchars($config['contact_email']) ?>"
           class="flex items-center gap-3 text-sm text-gray-300 hover:text-white transition group">
          <span class="w-9 h-9 rounded-lg bg-white/[0.04] border border-white/10 flex items-center justify-center group-hover:border-blue-400/40">
            <i class="fa-solid fa-envelope text-blue-400"></i>
          </span>
          <?= htmlspecialchars($config['contact_email']) ?>
        </a>
        <div class="flex gap-2 mt-4">
          <?php
          $socials = [
            ['fa-x-twitter', 'Twitter'],
            ['fa-linkedin-in', 'LinkedIn'],
            ['fa-github', 'GitHub'],
            ['fa-discord', 'Discord'],
          ];
          foreach ($socials as $s):
          ?>
            <a href="#" aria-label="<?= $s[1] ?>"
               class="social-btn w-10 h-10 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center text-gray-400 hover:text-white hover:border-blue-400/40">
              <i class="fa-brands <?= $s[0] ?>"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

    </aside>
  </main>

  <!-- ======================= FOOTER ======================= -->
  <footer class="relative z-10 max-w-7xl mx-auto px-6 pb-10 pt-4 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-gray-500">
    <p>© <?= date('Y') ?> <?= htmlspecialchars($config['company_name']) ?>. All rights reserved.</p>
    <p class="flex items-center gap-2">
      <i class="fa-solid fa-shield-halved text-emerald-500/70"></i>
      Secured · Built with PHP <?= PHP_VERSION ?>
    </p>
  </footer>

  <!-- ======================= COUNTDOWN SCRIPT ======================= -->
  <script>
    // Live countdown pulled from PHP-seeded launch timestamp
    const launchTs = <?= $launch->getTimestamp() * 1000 ?>;
    const els = {
      days: document.querySelector('[data-unit="days"]'),
      hours: document.querySelector('[data-unit="hours"]'),
      minutes: document.querySelector('[data-unit="minutes"]'),
      seconds: document.querySelector('[data-unit="seconds"]'),
    };
    function pad(n){ return String(n).padStart(2,'0'); }
    function tick(){
      const diff = launchTs - Date.now();
      if (diff <= 0) {
        Object.values(els).forEach(el => el && (el.textContent = '00'));
        return;
      }
      const d = Math.floor(diff / 86400000);
      const h = Math.floor(diff % 86400000 / 3600000);
      const m = Math.floor(diff % 3600000 / 60000);
      const s = Math.floor(diff % 60000 / 1000);
      if (els.days)    els.days.textContent    = pad(d);
      if (els.hours)   els.hours.textContent   = pad(h);
      if (els.minutes) els.minutes.textContent = pad(m);
      if (els.seconds) els.seconds.textContent = pad(s);
    }
    tick();
    setInterval(tick, 1000);

    // Live server-clock (client-side approximation from PHP seed)
    const startServer = new Date(<?= $now->getTimestamp() * 1000 ?>).getTime();
    const startClient = Date.now();
    const clockEl = document.getElementById('serverTime');
    if (clockEl) {
      setInterval(() => {
        const elapsed = Date.now() - startClient;
        const t = new Date(startServer + elapsed);
        clockEl.textContent = t.toLocaleTimeString('en-GB', { hour12: false });
      }, 1000);
    }
  </script>
</body>
</html>
