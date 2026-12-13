<!DOCTYPE html>

<html class="dark" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-error-container": "#ffdad6",
                    "tertiary-fixed-dim": "#c6c6c7",
                    "secondary-container": "#e4ae00",
                    "background": "#081425",
                    "on-tertiary-fixed-variant": "#454747",
                    "on-primary-container": "#798098",
                    "on-error": "#690005",
                    "tertiary-fixed": "#e2e2e2",
                    "error-container": "#93000a",
                    "secondary-fixed": "#ffdf9a",
                    "primary": "#bec6e0",
                    "secondary": "#ffca45",
                    "on-tertiary": "#2f3131",
                    "on-background": "#d8e3fb",
                    "surface-container-lowest": "#040e1f",
                    "on-primary-fixed": "#131b2e",
                    "on-secondary-container": "#5b4400",
                    "on-error": "#690005",
                    "on-tertiary-fixed": "#1a1c1c",
                    "on-tertiary-container": "#808181",
                    "on-primary": "#283044",
                    "inverse-primary": "#565e74",
                    "primary-fixed-dim": "#bec6e0",
                    "tertiary-container": "#161818",
                    "surface-bright": "#2f3a4c",
                    "secondary-fixed-dim": "#f7be1d",
                    "primary-fixed": "#dae2fd",
                    "on-surface": "#d8e3fb",
                    "inverse-on-surface": "#263143",
                    "surface-variant": "#2a3548",
                    "on-secondary-fixed-variant": "#5a4300",
                    "outline-variant": "#45464d",
                    "surface-container-low": "#111c2d",
                    "on-secondary": "#3f2e00",
                    "surface": "#081425",
                    "primary-container": "#0f172a",
                    "surface-container-highest": "#2a3548",
                    "on-primary-fixed-variant": "#3f465c",
                    "on-surface-variant": "#c6c6cd",
                    "on-secondary-fixed": "#251a00",
                    "surface-container-high": "#1f2a3c",
                    "surface-tint": "#bec6e0",
                    "surface-dim": "#081425",
                    "surface-container": "#152031",
                    "tertiary": "#c6c6c7",
                    "outline": "#909097",
                    "error": "#ffb4ab",
                    "inverse-surface": "#d8e3fb"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "element-padding-md": "16px",
                    "element-padding-lg": "24px",
                    "stack-gap": "20px",
                    "container-margin": "24px",
                    "element-padding-sm": "12px"
            },
            "fontFamily": {
                    "label-caps": ["Inter"],
                    "headline-md": ["Inter"],
                    "body-lg": ["Inter"],
                    "headline-xl": ["Inter"],
                    "headline-lg": ["Inter"],
                    "body-md": ["Inter"]
            },
            "fontSize": {
                    "label-caps": ["12px", {"lineHeight": "1.0", "letterSpacing": "0.15em", "fontWeight": "600"}],
                    "headline-md": ["20px", {"lineHeight": "1.4", "letterSpacing": "0.03em", "fontWeight": "500"}],
                    "body-lg": ["16px", {"lineHeight": "1.6", "letterSpacing": "0.01em", "fontWeight": "400"}],
                    "headline-xl": ["32px", {"lineHeight": "1.2", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-lg": ["24px", {"lineHeight": "1.3", "letterSpacing": "0.04em", "fontWeight": "500"}],
                    "body-md": ["14px", {"lineHeight": "1.5", "letterSpacing": "0.01em", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            background-color: #081425;
            color: #d8e3fb;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 0.5px solid rgba(255, 255, 255, 0.15);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #FFD700 0%, #EAB308 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="min-h-screen pb-32">
<!-- Top AppBar -->
<header class="fixed top-0 w-full z-50 bg-surface/10 backdrop-blur-xl border-b border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.4)] flex justify-between items-center px-container-margin h-16">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
<span class="font-headline-lg text-headline-lg tracking-wider text-on-surface">Prioritas</span>
</div>
<?php if (isset($logged_in) && $logged_in): ?>
<form action="<?= base_url('logout') ?>" method="POST">
<?= csrf_field() ?>
<button type="submit" class="text-primary hover:opacity-80 transition-opacity active:scale-95 duration-200" title="Logout">
<span class="material-symbols-outlined">logout</span>
</button>
</form>
<?php else: ?>
<a href="<?= base_url('login') ?>" class="text-primary hover:opacity-80 transition-opacity active:scale-95 duration-200" title="Login">
<span class="material-symbols-outlined">login</span>
</a>
<?php endif; ?>
</header>
<main class="pt-24 px-container-margin space-y-10">
<!-- Hero Section -->
<section class="relative overflow-hidden rounded-xl p-element-padding-lg flex flex-col items-center text-center space-y-4">
<div class="absolute inset-0 z-0 opacity-20">
<img class="w-full h-full object-cover" data-alt="A macro shot of a complex gold watch mechanism against a deep navy background. The lighting is dramatic and precise, highlighting the metallic textures and intricate gears. The overall atmosphere is luxurious, technical, and serene, embodying a high-end precision design system." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCnL-VYU_7zgPSid7hBB45dkjhO54mQR-C2xYdbUc4RxkFTMaCoFRkYPhOIEXx9fH8xdWM2bLESbeYUsJlawMRJfIaQmNAg5IbB66GG0XK787e4suJSbwaoU9NEccyn9L2UKLJ1sKtcmpP0s8Zm1rdI_PVWExy_nq2QyOcbFsgvDpPUssgPjfPsgz0APoytnruaxx48Ky2PaRJfPbHBGYuZV2zhiebQFMGUy-MAHdaMXAerRS7GYhr-npn_fky3liyJ1-AQDtZcbX4"/>
</div>
<div class="relative z-10 space-y-2">
<h1 class="font-headline-xl text-headline-xl text-gold-gradient font-extrabold uppercase tracking-widest">Taskora</h1>
<p class="font-body-lg text-body-lg text-primary max-w-[280px] mx-auto italic">"Kelola tugas harian, tentukan prioritas, dan pantau progres pekerjaanmu dalam satu aplikasi berbasis cloud."</p>
</div>
<div class="relative z-10 pt-4">
<a href="<?= isset($logged_in) && $logged_in ? base_url('dashboard') : base_url('login') ?>" class="inline-block bg-secondary text-on-secondary px-8 py-3 rounded-full font-label-caps text-label-caps shadow-lg active:scale-95 transition-transform">
                    MULAI SEKARANG
                </a>
</div>
</section>
<!-- Bento Grid Sections -->
<div class="grid grid-cols-1 gap-6">
<!-- Tentang Halaman Ini -->
<div class="glass-card rounded-xl p-element-padding-lg space-y-4">
<div class="flex items-center gap-3 text-secondary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">info</span>
<h2 class="font-headline-md text-headline-md uppercase tracking-tight">Tentang Halaman Ini</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    Taskora adalah aplikasi manajemen tugas sederhana yang dibuat menggunakan CodeIgniter 4. Aplikasi ini membantu pengguna mencatat, mengatur, dan menyelesaikan tugas berdasarkan tingkat prioritas. Dengan konsep berbasis cloud, data tugas dapat dikelola secara lebih fleksibel, efisien, dan mudah diakses.
                           </p>
</div>
        <!-- ===== Fitur Utama Taskora ===== -->
        <div class="space-y-5">
            <!-- Section Header -->
            <div class="text-center space-y-2 pb-1">
                <span class="inline-block font-label-caps text-label-caps text-secondary tracking-widest uppercase mb-1">Fitur</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Fitur Utama Taskora</h2>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed max-w-xs mx-auto">
                    Beberapa fitur utama yang membantu pengguna mengelola tugas secara lebih rapi, terarah, dan efisien.
                </p>
            </div>

            <!-- Feature Cards -->
            <div class="grid grid-cols-1 gap-4">

                <!-- Card 1: Manajemen Tugas -->
                <div class="glass-card rounded-2xl p-5 flex gap-4 items-start border border-white/5 hover:border-secondary/30 transition-colors duration-300 group">
                    <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-secondary/10 border border-secondary/20 flex items-center justify-center group-hover:bg-secondary/20 transition-colors duration-300">
                        <span class="material-symbols-outlined text-secondary text-[22px]" style="font-variation-settings: 'FILL' 1;">task_alt</span>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-headline-md text-headline-md text-on-surface">Manajemen Tugas</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Tambahkan, ubah, hapus, dan kelola daftar tugas harian dengan mudah.
                        </p>
                    </div>
                </div>

                <!-- Card 2: Prioritas Tugas -->
                <div class="glass-card rounded-2xl p-5 flex gap-4 items-start border border-white/5 hover:border-secondary/30 transition-colors duration-300 group">
                    <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-secondary/10 border border-secondary/20 flex items-center justify-center group-hover:bg-secondary/20 transition-colors duration-300">
                        <span class="material-symbols-outlined text-secondary text-[22px]" style="font-variation-settings: 'FILL' 1;">priority_high</span>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-headline-md text-headline-md text-on-surface">Prioritas Tugas</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Atur tugas berdasarkan tingkat prioritas agar pekerjaan penting dapat diselesaikan lebih dulu.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Status Penyelesaian -->
                <div class="glass-card rounded-2xl p-5 flex gap-4 items-start border border-white/5 hover:border-secondary/30 transition-colors duration-300 group">
                    <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-secondary/10 border border-secondary/20 flex items-center justify-center group-hover:bg-secondary/20 transition-colors duration-300">
                        <span class="material-symbols-outlined text-secondary text-[22px]" style="font-variation-settings: 'FILL' 1;">checklist</span>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-headline-md text-headline-md text-on-surface">Status Penyelesaian</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Pantau tugas yang belum dikerjakan, sedang berjalan, dan sudah selesai.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- ===== Cloud Ready ===== -->
        <div class="glass-card rounded-2xl p-6 border border-secondary/20 relative overflow-hidden">
            <!-- Decorative glow -->
            <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full bg-secondary/10 blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex gap-4 items-start">
                <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-secondary/15 border border-secondary/25 flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary text-[22px]" style="font-variation-settings: 'FILL' 1;">cloud</span>
                </div>
                <div class="space-y-2">
                    <h2 class="font-headline-md text-headline-md text-secondary font-semibold">Cloud Ready</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        Taskora dibuat menggunakan CodeIgniter 4, PHP, dan database MySQL. Aplikasi ini dapat dikembangkan untuk berjalan pada server cloud sehingga data tugas dapat dikelola secara terpusat, fleksibel, dan mudah diakses.
                    </p>
                    <!-- Tech tags -->
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="inline-block bg-secondary/10 border border-secondary/20 text-secondary font-label-caps text-label-caps px-3 py-1 rounded-full">CodeIgniter 4</span>
                        <span class="inline-block bg-secondary/10 border border-secondary/20 text-secondary font-label-caps text-label-caps px-3 py-1 rounded-full">PHP</span>
                        <span class="inline-block bg-secondary/10 border border-secondary/20 text-secondary font-label-caps text-label-caps px-3 py-1 rounded-full">MySQL</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="py-4 flex justify-center">
            <div class="w-20 h-[1px] bg-gradient-to-r from-transparent via-secondary/35 to-transparent"></div>
        </div>
        </main>
<!-- Bottom Navigation Bar -->
<nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center h-20 pb-safe px-4 bg-surface/20 backdrop-blur-2xl border-t border-white/10 shadow-[0_-10px_40px_rgba(0,0,0,0.4)] rounded-t-xl">
<a class="flex flex-col items-center justify-center text-secondary font-semibold hover:text-on-surface transition-colors active:translate-y-[-2px] transition-transform" href="<?= base_url('/') ?>">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">home</span>
<span class="font-label-caps text-label-caps mt-1">Beranda</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant/60 hover:text-on-surface transition-colors active:translate-y-[-2px] transition-transform" href="<?= base_url('dashboard') ?>">
<span class="material-symbols-outlined">assignment</span>
<span class="font-label-caps text-label-caps mt-1">Tugas</span>
</a>
</nav>
</body></html>