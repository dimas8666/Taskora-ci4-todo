<!DOCTYPE html>

<html class="dark" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
                    "error": "#ffb4ab",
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
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 0.5px solid rgba(255, 255, 255, 0.12);
        }
        .glass-input {
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            border-color: #ffca45;
            background: rgba(255, 255, 255, 0.08);
            outline: none;
        }
        body {
            background-color: #081425;
            overflow-x: hidden;
        }
        .bg-glow {
            position: fixed;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(234, 179, 8, 0.05) 0%, rgba(8, 20, 37, 0) 70%);
            z-index: -1;
            top: -100px;
            right: -100px;
        }
        .bg-glow-bottom {
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(190, 198, 224, 0.03) 0%, rgba(8, 20, 37, 0) 70%);
            z-index: -1;
            bottom: -200px;
            left: -200px;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="font-body-md text-on-surface">
<div class="bg-glow"></div>
<div class="bg-glow-bottom"></div>
<main class="min-h-screen flex flex-col px-container-margin pt-20 pb-12">
<!-- Brand Identity Section -->
<div class="flex flex-col items-center mb-12">
<div class="w-16 h-16 mb-6 relative">
<div class="absolute inset-0 bg-secondary rounded-xl opacity-20 blur-xl"></div>
<div class="relative w-full h-full glass-card rounded-xl flex items-center justify-center border-secondary/30">
<span class="material-symbols-outlined text-secondary text-[32px]" style="font-variation-settings: 'FILL' 1;">
                        bolt
                    </span>
</div>
</div>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-2">Daftar Akun</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant text-center px-4">
                Bangun workspace produktivitasmu sekarang.
            </p>
</div>
<!-- Registration Form Section -->
<form action="<?= base_url('register') ?>" method="POST" class="flex flex-col gap-stack-gap flex-1">
<?= csrf_field() ?>
<!-- Success/Error Area (Dynamic Placeholder) -->
<?php if (session()->getFlashdata('error')): ?>
<div class="glass-card border-error/20 bg-error/5 p-element-padding-md rounded-xl flex items-center gap-3 mb-2">
<span class="material-symbols-outlined text-error text-[20px]">error</span>
<p class="text-error font-body-md"><?= session()->getFlashdata('error') ?></p>
</div>
<?php endif; ?>
<!-- Inputs -->
<div class="flex flex-col gap-5">
<div class="flex flex-col gap-2">
<label class="font-label-caps text-label-caps text-on-surface-variant ml-1 uppercase">Username</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-secondary transition-colors">
                            person
                        </span>
<input name="username" value="<?= old('username') ?>" required class="w-full h-14 pl-12 pr-4 glass-input rounded-xl text-on-surface placeholder:text-on-surface-variant/40 font-body-md" placeholder="Masukkan username Anda" type="text"/>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-caps text-label-caps text-on-surface-variant ml-1 uppercase">Password</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-secondary transition-colors">
                            lock
                        </span>
<input name="password" required class="w-full h-14 pl-12 pr-12 glass-input rounded-xl text-on-surface placeholder:text-on-surface-variant/40 font-body-md" placeholder="••••••••" type="password"/>
<button class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
</div>
<!-- Primary Action -->
<div class="mt-4">
<button type="submit" class="w-full bg-secondary text-on-secondary h-14 rounded-xl font-headline-md text-headline-md active:scale-[0.98] transition-transform flex items-center justify-center gap-2 shadow-[0_10px_30px_rgba(234,179,8,0.15)]">
                    Register
                </button>
<div class="flex items-center gap-4 my-8">
<div class="h-[0.5px] flex-1 bg-white/10"></div>
<span class="font-label-caps text-label-caps text-on-surface-variant/40">ATAU</span>
<div class="h-[0.5px] flex-1 bg-white/10"></div>
</div>
<div class="flex flex-col gap-4">
<button class="w-full glass-card h-14 rounded-xl font-body-md text-on-surface flex items-center justify-center gap-3 hover:bg-white/5 transition-colors border-white/5">
<img alt="Google" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDPUf88Eb47-GwTG8LZd8V6H8_p8I_R9PYNx4tb1HQ1oQq4lO871dKxJfO2xDxAmbjIKtp9xFTnXA1k98AW5HRMpPH1WgmrzPvb9yncWdVZByj18MrNFGIHWtgJvY-zfa8Kf7bdWm_bO3P1glnqy6UIEqDgkUaBzWyAQmOe_hgdpu_10eSt6D9ALSmzRCy5u9XuY301kcpBqvt9qopV04rjSRdMu_nKmUT0e2Kpoc-XB3vlwo-c1ocv9JP1M7O5sXbCcF4xNOfJiQg"/>
                        Lanjut dengan Google
                    </button>
</div>
</div>
</form>
<!-- Footer -->
<footer class="mt-auto pt-10 text-center">
<p class="font-body-md text-on-surface-variant">
                Sudah punya akun? 
                <a class="text-secondary font-semibold hover:underline decoration-secondary/30 underline-offset-4 ml-1 transition-all" href="<?= base_url('login') ?>">Login</a>
</p>
<div class="mt-8 opacity-20 grayscale flex justify-center">
<img alt="Trusted Partner" class="h-6" data-alt="A collection of minimalist corporate logos representing security and trust, rendered in a translucent white style to match a high-end dark mode mobile interface. The logos are subtle, thin-lined, and arranged horizontally with elegant spacing, suggesting professional-grade workspace software partnerships. The background is a deep midnight navy with a soft sapphire blue ambient glow." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC68NeyF6a3yGCwdQ-QU-n18dxPXlB8Q1y30coYDBSOJL-RBwLxT2jvYM1tslP46NfMb_Hp9thQVPyRnCeKsujIpUObftoFriZDG9WUF4axE1T0m_uZgmhXZFixaGwLn0Ja46b65LWqUV5tVEjcsCwnhZ-OPSvLkO-u9tNK50NV4Zc7wrIm43Abxa0TSliTPA459BGmIogXgEoA5w49elAASPLptfVUilDZL6AStLLeTQkzHnWn_xhqNkGhomF6VA3sZNbv7MTfnh0"/>
</div>
</footer>
</main>
<!-- Decorative Bottom Card Element for visual continuity with Screen 9/11 -->
<div class="fixed -bottom-48 left-1/2 -translate-x-1/2 w-[120%] h-64 glass-card rounded-[100%] opacity-20 pointer-events-none"></div>
</body></html>