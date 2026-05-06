<!DOCTYPE html>

<html class="dark" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-secondary-container": "#5b4400",
                    "outline-variant": "#45464d",
                    "inverse-surface": "#d8e3fb",
                    "inverse-on-surface": "#263143",
                    "surface-container-highest": "#2a3548",
                    "outline": "#909097",
                    "error": "#ffb4ab",
                    "surface-container-high": "#1f2a3c",
                    "on-tertiary-fixed-variant": "#454747",
                    "inverse-primary": "#565e74",
                    "background": "#081425",
                    "secondary-fixed-dim": "#f7be1d",
                    "on-primary": "#283044",
                    "on-error-container": "#ffdad6",
                    "on-surface-variant": "#c6c6cd",
                    "on-primary-fixed-variant": "#3f465c",
                    "primary-container": "#0f172a",
                    "on-primary-container": "#798098",
                    "on-secondary": "#3f2e00",
                    "surface-variant": "#2a3548",
                    "secondary": "#ffca45",
                    "primary-fixed-dim": "#bec6e0",
                    "on-surface": "#d8e3fb",
                    "tertiary-fixed": "#e2e2e2",
                    "surface-tint": "#bec6e0",
                    "on-tertiary-fixed": "#1a1c1c",
                    "secondary-fixed": "#ffdf9a",
                    "on-tertiary-container": "#808181",
                    "surface-container": "#152031",
                    "secondary-container": "#e4ae00",
                    "on-primary-fixed": "#131b2e",
                    "tertiary-container": "#161818",
                    "surface-dim": "#081425",
                    "surface-container-lowest": "#040e1f",
                    "tertiary-fixed-dim": "#c6c6c7",
                    "on-tertiary": "#2f3131",
                    "surface": "#081425",
                    "primary": "#bec6e0",
                    "tertiary": "#c6c6c7",
                    "on-secondary-fixed-variant": "#5a4300",
                    "surface-bright": "#2f3a4c",
                    "error-container": "#93000a",
                    "surface-container-low": "#111c2d",
                    "on-error": "#690005",
                    "primary-fixed": "#dae2fd",
                    "on-background": "#d8e3fb",
                    "on-secondary-fixed": "#251a00"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "element-padding-lg": "24px",
                    "element-padding-sm": "12px",
                    "stack-gap": "20px",
                    "container-margin": "24px",
                    "element-padding-md": "16px"
            },
            "fontFamily": {
                    "headline-lg": ["Inter"],
                    "label-caps": ["Inter"],
                    "headline-xl": ["Inter"],
                    "headline-md": ["Inter"],
                    "body-lg": ["Inter"],
                    "body-md": ["Inter"]
            },
            "fontSize": {
                    "headline-lg": ["24px", {"lineHeight": "1.3", "letterSpacing": "0.04em", "fontWeight": "500"}],
                    "label-caps": ["12px", {"lineHeight": "1.0", "letterSpacing": "0.15em", "fontWeight": "600"}],
                    "headline-xl": ["32px", {"lineHeight": "1.2", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-md": ["20px", {"lineHeight": "1.4", "letterSpacing": "0.03em", "fontWeight": "500"}],
                    "body-lg": ["16px", {"lineHeight": "1.6", "letterSpacing": "0.01em", "fontWeight": "400"}],
                    "body-md": ["14px", {"lineHeight": "1.5", "letterSpacing": "0.01em", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 0.5px solid rgba(255, 255, 255, 0.15);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            background: radial-gradient(circle at top right, #111c2d, #081425);
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background text-on-background min-h-screen flex flex-col font-body-md text-body-md">
<!-- Top Bar (Transactional Context: Hidden per Rule) -->
<main class="flex-grow flex flex-col items-center justify-center px-container-margin py-10 relative overflow-hidden">
<!-- Background Atmospheric Element -->
<div class="absolute -top-24 -right-24 w-64 h-64 bg-secondary/10 rounded-full blur-[100px]"></div>
<div class="absolute -bottom-24 -left-24 w-80 h-80 bg-primary/5 rounded-full blur-[120px]"></div>
<div class="w-full max-w-md z-10">
<!-- Branding -->
<div class="text-center mb-12">
<h1 class="font-headline-xl text-headline-xl tracking-widest text-secondary mb-2">TASKORA</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-[280px] mx-auto">Masuk ke workspace produktivitas premium.</p>
</div>
<!-- Login Card -->
<div class="glass-panel rounded-xl p-element-padding-lg shadow-[0_40px_100px_rgba(0,0,0,0.4)]">
<form action="<?= base_url('login') ?>" method="POST" class="flex flex-col gap-stack-gap">
<?= csrf_field() ?>
<!-- Feedback States (Placeholders) -->
<?php if (session()->getFlashdata('error')): ?>
<div class="bg-error-container/20 border border-error/30 p-element-padding-md rounded-lg flex items-center gap-3 mb-2">
<span class="material-symbols-outlined text-error" style="font-size: 20px;">error</span>
<p class="text-error font-body-md"><?= session()->getFlashdata('error') ?></p>
</div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
<div class="bg-secondary/10 border border-secondary/20 p-element-padding-md rounded-lg flex items-center gap-3 mb-2">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<p class="text-secondary font-body-md"><?= session()->getFlashdata('success') ?></p>
</div>
<?php endif; ?>
<!-- Input Fields -->
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant ml-1">USERNAME</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-4 text-on-surface-variant">person</span>
<input name="username" value="<?= old('username') ?>" required class="w-full bg-surface-container-lowest/30 border-0.5 border-white/10 rounded-lg py-4 pl-12 pr-4 text-on-surface placeholder:text-outline-variant focus:ring-1 focus:ring-secondary focus:bg-surface-container-lowest/50 transition-all outline-none" placeholder="Masukkan username Anda" type="text"/>
</div>
</div>
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant ml-1">PASSWORD</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-4 text-on-surface-variant">lock</span>
<input name="password" required class="w-full bg-surface-container-lowest/30 border-0.5 border-white/10 rounded-lg py-4 pl-12 pr-12 text-on-surface placeholder:text-outline-variant focus:ring-1 focus:ring-secondary focus:bg-surface-container-lowest/50 transition-all outline-none" placeholder="••••••••" type="password"/>
<span class="material-symbols-outlined absolute right-4 text-on-surface-variant cursor-pointer hover:text-on-surface">visibility</span>
</div>
<div class="text-right">
<a class="font-body-md text-secondary/80 hover:text-secondary text-[12px] transition-colors" href="#">Lupa Password?</a>
</div>
</div>
<!-- Action Button -->
<button class="w-full bg-secondary text-on-secondary font-bold py-4 rounded-lg shadow-[0_10px_20px_rgba(234,179,8,0.2)] hover:opacity-90 active:scale-[0.98] transition-all flex justify-center items-center gap-2 mt-4" type="submit">
<span class="font-headline-md">Login</span>
<span class="material-symbols-outlined">arrow_forward</span>
</button>
</form>
</div>
<!-- Footer Section -->
<div class="mt-12 text-center">
<p class="font-body-md text-on-surface-variant">
                    Belum punya akun? 
                    <a class="text-secondary font-semibold hover:underline underline-offset-4 ml-1" href="<?= base_url('register') ?>">Register</a>
</p>
</div>
</div>
<!-- Decorative Elements -->
<div class="mt-16 w-full max-w-sm px-container-margin">
<div class="relative h-[200px] w-full rounded-xl overflow-hidden glass-panel">
<img class="w-full h-full object-cover opacity-40 mix-blend-luminosity" data-alt="A high-end, futuristic data visualization center with glowing holographic displays in deep navy and gold tones. The lighting is low and atmospheric, emphasizing a sense of high-security and premium technology. Minimalist architectural lines and glass surfaces reflect the shimmering golden interfaces of a task management dashboard. The overall mood is one of absolute control, precision, and luxury productivity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBd6weDeyzvtnAfXVl809sDa6XtlYw74no5_995ifpzrgu-uaXAMPAF0CfsgGLTd7iJ7UFAGNejtP0eUzerDSCz-Iz5z_0H6ZaHmLcUZKKwcJi5nSchiqFMCwhKZ6VeHkKRyeugHLmVRgmR81Jakj_G_zJ51U0ZQXUv-NMp52O0brAPd4cxY2Ox-Xy3clNfJEADdNryJkK5y2B9eO1mtQCotHpjHEflgpu10wL4yi9HqHCkbzPRxaBSZT7ESZNZigc96ZaCZ-e3He4"/>
<div class="absolute inset-0 bg-gradient-to-t from-background to-transparent"></div>
<div class="absolute bottom-4 left-4 right-4">
<p class="font-label-caps text-secondary text-[10px] mb-1">PRODUKTIVITAS TANPA BATAS</p>
<p class="font-body-md text-on-surface text-[12px] opacity-70 italic">"Presisi adalah kunci dari setiap eksekusi yang sempurna."</p>
</div>
</div>
</div>
</main>
<!-- Bottom Nav (Suppressed for Transactional screen per Rule) -->
</body></html>