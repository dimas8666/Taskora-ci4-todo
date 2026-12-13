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
                    "surface-container-highest": "#2a3548",
                    "primary-container": "#0f172a",
                    "secondary": "#ffca45",
                    "on-secondary-fixed": "#251a00",
                    "secondary-container": "#e4ae00",
                    "on-primary": "#283044",
                    "on-tertiary": "#2f3131",
                    "on-error": "#690005",
                    "outline-variant": "#45464d",
                    "outline": "#909097",
                    "on-tertiary-fixed-variant": "#454747",
                    "on-surface": "#d8e3fb",
                    "surface-variant": "#2a3548",
                    "surface-container-high": "#1f2a3c",
                    "surface-dim": "#081425",
                    "on-tertiary-container": "#808181",
                    "error-container": "#93000a",
                    "inverse-primary": "#565e74",
                    "on-secondary-fixed-variant": "#5a4300",
                    "surface-container-low": "#111c2d",
                    "tertiary": "#c6c6c7",
                    "inverse-surface": "#d8e3fb",
                    "tertiary-fixed": "#e2e2e2",
                    "on-secondary-container": "#5b4400",
                    "surface-container-lowest": "#040e1f",
                    "secondary-fixed": "#ffdf9a",
                    "primary": "#bec6e0",
                    "on-surface-variant": "#c6c6cd",
                    "on-primary-fixed-variant": "#3f465c",
                    "on-background": "#d8e3fb",
                    "surface-bright": "#2f3a4c",
                    "secondary-fixed-dim": "#f7be1d",
                    "on-tertiary-fixed": "#1a1c1c",
                    "background": "#081425",
                    "error": "#ffb4ab",
                    "on-error-container": "#ffdad6",
                    "tertiary-fixed-dim": "#c6c6c7",
                    "tertiary-container": "#161818",
                    "on-primary-fixed": "#131b2e",
                    "on-primary-container": "#798098",
                    "surface": "#081425",
                    "primary-fixed-dim": "#bec6e0",
                    "on-secondary": "#3f2e00",
                    "surface-tint": "#bec6e0",
                    "surface-container": "#152031",
                    "inverse-on-surface": "#263143",
                    "primary-fixed": "#dae2fd"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "element-padding-md": "16px",
                    "stack-gap": "20px",
                    "element-padding-sm": "12px",
                    "element-padding-lg": "24px",
                    "container-margin": "24px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "label-caps": ["Inter"],
                    "headline-xl": ["Inter"],
                    "headline-lg": ["Inter"],
                    "body-lg": ["Inter"],
                    "headline-md": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["14px", {"lineHeight": "1.5", "letterSpacing": "0.01em", "fontWeight": "400"}],
                    "label-caps": ["12px", {"lineHeight": "1.0", "letterSpacing": "0.15em", "fontWeight": "600"}],
                    "headline-xl": ["32px", {"lineHeight": "1.2", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-lg": ["24px", {"lineHeight": "1.3", "letterSpacing": "0.04em", "fontWeight": "500"}],
                    "body-lg": ["16px", {"lineHeight": "1.6", "letterSpacing": "0.01em", "fontWeight": "400"}],
                    "headline-md": ["20px", {"lineHeight": "1.4", "letterSpacing": "0.03em", "fontWeight": "500"}]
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
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        html.light {
            filter: invert(1) hue-rotate(180deg);
            background-color: white; /* fallback */
        }
        html.light img, html.light svg {
            filter: invert(1) hue-rotate(180deg);
        }
    </style>
</head>
<body class="flex min-h-screen">
<!-- SideNavBar -->
<aside class="h-screen w-16 lg:w-64 border-r border-white/10 bg-surface-container-low/40 backdrop-blur-xl flex flex-col p-2 lg:p-element-padding-lg sticky top-0 shrink-0">
<div class="mb-10">
<h1 class="hidden lg:block font-headline-md text-headline-md font-bold text-secondary">Taskora</h1>
<p class="hidden lg:block font-body-md text-body-md text-on-surface-variant opacity-70">Manajemen Tugas</p>
</div>
<nav class="flex-grow space-y-2">
<a class="sidebar-link flex items-center gap-3 p-3 text-on-secondary-fixed bg-secondary rounded-lg font-bold Active: scale-95 transition-all duration-300" href="#tab-beranda" onclick="switchTab('tab-beranda', this); return false">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="hidden lg:inline font-body-md text-body-md">Beranda</span>
</a>
<a class="sidebar-link flex items-center gap-3 p-3 text-on-surface-variant hover:text-on-surface hover:bg-white/5 transition-all duration-300 rounded-lg" href="#tab-tugas" onclick="switchTab('tab-tugas', this); return false">
<span class="material-symbols-outlined" data-icon="checklist">checklist</span>
<span class="hidden lg:inline font-body-md text-body-md">Tugas Saya</span>
</a>
<a class="sidebar-link flex items-center gap-3 p-3 text-on-surface-variant hover:text-on-surface hover:bg-white/5 transition-all duration-300 rounded-lg" href="#tab-kalender" onclick="switchTab('tab-kalender', this); return false">
<span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
<span class="hidden lg:inline font-body-md text-body-md">Kalender</span>
</a>
<a class="sidebar-link flex items-center gap-3 p-3 text-on-surface-variant hover:text-on-surface hover:bg-white/5 transition-all duration-300 rounded-lg" href="#tab-statistik" onclick="switchTab('tab-statistik', this); return false">
<span class="material-symbols-outlined" data-icon="insights">insights</span>
<span class="hidden lg:inline font-body-md text-body-md">Statistik</span>
</a>
<a class="sidebar-link flex items-center gap-3 p-3 text-on-surface-variant hover:text-on-surface hover:bg-white/5 transition-all duration-300 rounded-lg" href="#tab-pengaturan" onclick="switchTab('tab-pengaturan', this); return false">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="hidden lg:inline font-body-md text-body-md">Pengaturan</span>
</a>
</nav>
<div class="mt-auto pt-6 border-t border-white/5">
<button onclick="document.getElementById('taskModal').classList.toggle('hidden')" class="w-full bg-secondary text-on-secondary-fixed font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 hover:opacity-90 transition-all">
<span class="material-symbols-outlined text-xl" data-icon="add">add</span>
<span class="hidden lg:inline">Tugas Baru</span>
</button>
<div class="mt-6 flex items-center gap-3">
<img alt="User Premium Profile" class="w-10 h-10 rounded-full border border-secondary/30" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC5jITkx0c7OlbjnJv6-a-LOvxktL8B1-WUe8fpouN3hZ1zOOd0fZ4ZMSIyF1RUZa-3swzFIukpmWZvCmGXcEaqi2jH_u1vZ6J1pDVkAsTmKJZkpNGE5x0CgKoDuWHthWHqHVPNu--LU4PTk-GVu_AvZEqzoxta6y_ThII6iKB3pxLXFAJkAq_ac11qNkWaC7vBVfj7WJquUfwfMCIi7ccYAd8h-3QlfKvgpmDBZDr20xrWvTd9cC48zaj_aC5ds2H4xCKSBmIyi0I"/>
<div class="overflow-hidden">
<p class="hidden lg:block font-body-md text-body-md font-bold truncate"><?= esc($username) ?></p>
<p class="hidden lg:block text-[10px] text-secondary uppercase tracking-widest">Workspace Pribadi</p>
</div>
</div>
</div>
</aside>
<!-- Main Canvas -->
<main class="flex-grow flex flex-col min-w-0">
<!-- TopNavBar -->
<header class="flex justify-between items-center px-container-margin w-full h-20 bg-surface/10 backdrop-blur-md sticky top-0 z-50 border-b border-white/5">
<div class="flex items-center gap-8">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl" data-icon="search">search</span>
<form action="<?= base_url('dashboard') ?>" method="GET">
<input name="search" value="<?= esc($search) ?>" class="bg-surface-container-low/50 border-none rounded-full pl-10 pr-4 py-2 w-36 sm:w-64 text-body-md focus:ring-1 focus:ring-secondary/50 placeholder:text-on-surface-variant/50" placeholder="Cari tugas..." type="text"/>
</form>
</div>
</div>
<div class="flex items-center gap-6">
<button class="text-on-surface-variant hover:text-secondary cursor-pointer transition-all" onclick="showNotifications()">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="text-on-surface-variant hover:text-secondary cursor-pointer transition-all" onclick="toggleTheme()">
<span id="theme-icon" class="material-symbols-outlined" data-icon="dark_mode">dark_mode</span>
</button>
<form action="<?= base_url('logout') ?>" method="POST">
<?= csrf_field() ?>
<button type="submit" class="text-on-surface-variant hover:text-error cursor-pointer transition-all" title="Logout">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
</button>
</form>
<div class="h-8 w-[1px] bg-white/10 mx-2"></div>
<div class="flex items-center gap-3">
<span class="font-body-md text-body-md font-medium text-on-surface">Pusat Kendali</span>
<img alt="Profil Pengguna" class="w-10 h-10 rounded-full bg-surface-container-high border border-white/10" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDApL_oWYi5SnO-H3f6sXXln4oIbYsE2IYK8s4B-8XCGnvkIQ68Ibv_PWHtChrakuS3_VuRPg5QQC2LOIlksEPCulr1MhIvPHoVQDZiOjx6NO-910tKybfBp4FWy7OUyFLtHT8DTjBdhGRgc49VQi8IetNBdMGXF6YuNn8S69R_A2Q5RaOvjcet-CHK_4biCvgj_XKDi_lzLYKo7MH6bTntSZ5G-1x7CzoOz_G0mAu6tkS3oXTT1Bk7mdLu9cgBPmZGiWDRQxtYit0"/>
</div>
</div>
</header>
<!-- Content Canvas -->
<div id="tab-beranda" class="tab-content block p-container-margin space-y-10 max-w-[1400px] mx-auto w-full">
<?php if (session()->getFlashdata('error')): ?>
<p role="alert" class="glass-card border-error/30 text-error p-4 rounded-xl"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
<p role="status" class="glass-card border-secondary/30 text-secondary p-4 rounded-xl"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>
<?php if (session()->getFlashdata('settings_success')): ?>
<p role="status" class="glass-card border-secondary/30 text-secondary p-4 rounded-xl"><?= esc(session()->getFlashdata('settings_success')) ?></p>
<?php endif; ?>
<!-- Hero: Kemajuan Hari Ini -->
<section class="relative overflow-hidden glass-card rounded-[2rem] p-element-padding-lg flex items-center justify-between shadow-2xl">
<div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-secondary/5 blur-[100px] rounded-full"></div>
<div class="relative z-10 max-w-xl">
<div class="flex items-center gap-2 mb-4">
<span class="w-8 h-[1px] bg-secondary"></span>
<span class="text-secondary font-label-caps text-label-caps">RINGKASAN HARIAN</span>
</div>
<h2 class="font-headline-xl text-headline-xl mb-4">Kemajuan Hari Ini</h2>
<p class="text-on-surface-variant text-body-lg mb-8 leading-relaxed">Anda telah menyelesaikan <?= $percentage ?>% dari target prioritas Anda. Pertahankan ritme ini untuk mencapai kejelasan mental yang total.</p>
<div class="flex gap-4">
<div class="glass-card bg-white/5 rounded-2xl p-4 flex flex-col items-center min-w-[100px]">
<span class="text-headline-md font-bold text-secondary"><?= str_pad($completed, 2, '0', STR_PAD_LEFT) ?></span>
<span class="text-[10px] text-on-surface-variant uppercase">Selesai</span>
</div>
<div class="glass-card bg-white/5 rounded-2xl p-4 flex flex-col items-center min-w-[100px]">
<span class="text-headline-md font-bold text-primary"><?= str_pad($pending, 2, '0', STR_PAD_LEFT) ?></span>
<span class="text-[10px] text-on-surface-variant uppercase">Pending</span>
</div>
<div class="glass-card bg-white/5 rounded-2xl p-4 flex flex-col items-center min-w-[100px]">
<span class="text-headline-md font-bold text-error"><?= str_pad($total, 2, '0', STR_PAD_LEFT) ?></span>
<span class="text-[10px] text-on-surface-variant uppercase">Total</span>
</div>
</div>
</div>
<div class="relative z-10 flex flex-col items-center justify-center p-8">
<!-- Circular Progress Visual -->
<div class="relative w-48 h-48 flex items-center justify-center">
<svg class="w-full h-full transform -rotate-90">
<circle class="text-white/5" cx="96" cy="96" fill="transparent" r="80" stroke="currentColor" stroke-width="8"></circle>
<circle class="text-secondary" cx="96" cy="96" fill="transparent" r="80" stroke="currentColor" stroke-dasharray="502.6" stroke-dashoffset="<?= 502.6 - (502.6 * $percentage / 100) ?>" stroke-linecap="round" stroke-width="10"></circle>
</svg>
<div class="absolute flex flex-col items-center">
<span class="text-headline-xl font-extrabold text-on-surface"><?= $percentage ?>%</span>
<span class="text-[10px] text-secondary font-bold uppercase tracking-tighter">Produktivitas</span>
</div>
</div>
</div>
</section>
<!-- Bento Grid: Daftar Tugas -->
<section class="space-y-6">
<div class="flex items-center justify-between">
<h3 class="font-headline-lg text-headline-lg">Daftar Tugas</h3>
<div class="flex gap-2">
<button onclick="toggleFilter(this)" class="p-2 rounded-lg bg-surface-container-high text-on-surface-variant hover:text-on-surface transition-colors relative" title="Saring Tugas">
<span class="material-symbols-outlined" id="filter-icon" data-icon="filter_list">filter_list</span>
<span id="filter-badge" class="absolute -top-1 -right-1 bg-secondary text-on-secondary-fixed text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold hidden">0</span>
</button>
<button onclick="toggleViewMode(this)" class="p-2 rounded-lg bg-surface-container-high text-on-surface-variant hover:text-on-surface transition-colors" title="Ubah Tampilan">
<span class="material-symbols-outlined" id="view-icon" data-icon="grid_view">grid_view</span>
</button>
</div>
</div>
<div id="task-container" class="grid grid-cols-1 md:grid-cols-3 gap-6 transition-all duration-500">
    <?php if (empty($todos)): ?>
        <p class="text-on-surface-variant col-span-3 text-center py-10">Belum ada tugas. Tambahkan tugas baru!</p>
    <?php else: ?>
        <?php foreach ($todos as $todo): ?>
            <div class="task-card glass-card rounded-3xl p-element-padding-lg group hover:border-secondary/30 transition-all duration-500 flex flex-col h-full <?= $todo['status'] === 'Completed' ? 'opacity-60 grayscale-[0.5]' : '' ?>" data-status="<?= $todo['status'] ?>">
                <div class="flex justify-between items-start mb-6">
                    <?php if ($todo['status'] === 'Completed'): ?>
                        <span class="bg-white/10 text-on-surface px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Selesai</span>
                        <span class="material-symbols-outlined text-secondary" data-icon="check_circle" data-weight="fill" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <?php else: ?>
                        <span class="<?= $todo['priority'] === 'High' ? 'bg-error-container/20 text-error' : 'bg-secondary/10 text-secondary' ?> px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"><?= esc($todo['priority']) ?></span>
                        <div class="flex gap-2">
                            <form action="<?= base_url('todo/toggle/' . $todo['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="material-symbols-outlined text-on-surface-variant hover:text-secondary transition-colors" aria-label="Tandai tugas selesai">check</button>
                            </form>
                            <form action="<?= base_url('todo/delete/' . $todo['id']) ?>" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="material-symbols-outlined text-on-surface-variant hover:text-error transition-colors" aria-label="Hapus tugas">delete</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
                <h4 class="font-headline-md text-headline-md mb-3 <?= $todo['status'] === 'Completed' ? 'line-through decoration-secondary/50' : 'group-hover:text-secondary transition-colors' ?>"><?= esc($todo['task']) ?></h4>
                <p class="text-on-surface-variant text-body-md mb-8 flex-grow"><?= $todo['status'] === 'Completed' ? 'Selesai dikerjakan.' : 'Tugas ini berstatus prioritas ' . strtolower($todo['priority']) . '.' ?></p>
                <details class="mb-4">
                    <summary class="cursor-pointer text-sm text-secondary hover:underline">Edit tugas</summary>
                    <form action="<?= base_url('todo/update/' . $todo['id']) ?>" method="POST" class="mt-4 flex flex-col gap-3">
                        <?= csrf_field() ?>
                        <label class="text-xs text-on-surface-variant" for="task-edit-name-<?= (int) $todo['id'] ?>">Nama tugas</label>
                        <input id="task-edit-name-<?= (int) $todo['id'] ?>" name="task" value="<?= esc($todo['task'], 'attr') ?>" maxlength="255" required class="w-full bg-surface-container-high border-none rounded-xl py-3 px-4 text-on-surface" type="text"/>
                        <label class="text-xs text-on-surface-variant" for="task-edit-priority-<?= (int) $todo['id'] ?>">Prioritas</label>
                        <select id="task-edit-priority-<?= (int) $todo['id'] ?>" name="priority" class="w-full bg-surface-container-high border-none rounded-xl py-3 px-4 text-on-surface">
                            <option value="Low" <?= $todo['priority'] === 'Low' ? 'selected' : '' ?>>Rendah</option>
                            <option value="Medium" <?= $todo['priority'] === 'Medium' ? 'selected' : '' ?>>Sedang</option>
                            <option value="High" <?= $todo['priority'] === 'High' ? 'selected' : '' ?>>Tinggi</option>
                        </select>
                        <label class="text-xs text-on-surface-variant" for="task-edit-date-<?= (int) $todo['id'] ?>">Tenggat</label>
                        <input id="task-edit-date-<?= (int) $todo['id'] ?>" name="due_date" value="<?= esc($todo['due_date'] ?? '', 'attr') ?>" class="w-full bg-surface-container-high border-none rounded-xl py-3 px-4 text-on-surface" type="date"/>
                        <button type="submit" class="bg-secondary text-on-secondary-fixed font-bold py-3 rounded-xl">Simpan perubahan</button>
                    </form>
                </details>
                <div class="flex items-center justify-between pt-6 border-t border-white/5 mt-auto">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                        <span class="text-[12px]">Dibuat: <?= date('d M Y', strtotime($todo['created_at'] ?? 'now')) ?></span>
                    </div>
                </div>
                <?php if (! empty($todo['due_date'])): ?>
                    <p class="mt-2 text-xs <?= $todo['status'] === 'Pending' && $todo['due_date'] < date('Y-m-d') ? 'text-error' : 'text-on-surface-variant' ?>">
                        Tenggat: <?= date('d M Y', strtotime($todo['due_date'])) ?>
                        <?= $todo['status'] === 'Pending' && $todo['due_date'] < date('Y-m-d') ? '(Terlambat)' : '' ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</section>
<!-- Bottom Section: Calendar & Quick Notes -->
<section class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-10">
<div class="lg:col-span-2 glass-card rounded-3xl p-element-padding-lg">
<div class="flex items-center justify-between mb-8">
<h3 class="font-headline-md text-headline-md">Aktivitas Mingguan</h3>
<div class="text-[12px] font-bold text-secondary uppercase tracking-widest"><?= esc(strtoupper(date('F Y'))) ?></div>
</div>
<div class="flex justify-between items-end h-40 gap-4">
<?php foreach ($weeklyActivity as $day => $percent): ?>
<div class="flex flex-col items-center gap-3 flex-1 h-full justify-end">
<div class="w-full bg-white/5 rounded-t-lg relative overflow-hidden" style="height: <?= $percent ?>%;">
<div class="absolute bottom-0 w-full bg-secondary h-full <?= $percent <= 15 ? 'opacity-20' : ($percent < 50 ? 'opacity-40' : '') ?>"></div>
</div>
<span class="text-[10px] <?= $todayDay === $day ? 'text-secondary font-bold' : 'text-on-surface-variant' ?>"><?= esc(strtoupper($day)) ?></span>
</div>
<?php endforeach; ?>
</div>
</div>
<div class="glass-card rounded-3xl overflow-hidden relative group">
<img class="w-full h-full object-cover opacity-40 group-hover:scale-110 transition-transform duration-1000" data-alt="A macro photograph of an architectural glass structure reflecting deep navy and gold lights. The composition is abstract and minimalist, focusing on clean lines, smooth textures, and the interplay of light on a frosted surface. The mood is opulent, serene, and technologically sophisticated, aligning with a premium executive dark-themed interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoLKn3fE_oVJifviOWhK7HIR13fMFo9kzihNCE6GmbMAwtXT7u7C37SGdLFrLYspXjovzepAcjIQ_3iXHifkLnXP2x5FR617XC8b5h3WcmktvXJuMIC1lfhRiXPwlRAkpRxzzhb0ua5nEh1MPlTP0ZkO7RqoP7n0hxsB6-hvXVFsoy71L0aaAczuC9rLP7BBWFfoOXO7JOU5gPT4k87GzTSQib7DoHYWh2xUpfdaAs_KGpiVpfwMdGAWzzte6zQvJOr_NmmZ-gcz4"/>
<div class="absolute inset-0 bg-gradient-to-t from-background via-background/40 to-transparent p-element-padding-lg flex flex-col justify-end">
<span class="text-secondary font-label-caps text-[10px] mb-2">CATATAN CEPAT</span>
<div class="overflow-y-auto max-h-32 mb-4 space-y-2 no-scrollbar">
<?php if(!empty($notes)): ?>
    <?php foreach($notes as $note): ?>
    <div class="flex justify-between items-center bg-surface/30 p-2 rounded-lg backdrop-blur-md border border-white/5">
        <p class="text-on-surface text-body-sm line-clamp-2"><?= esc($note['content']) ?></p>
        <form action="<?= base_url('note/delete/' . $note['id']) ?>" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
            <?= csrf_field() ?>
            <button type="submit" class="material-symbols-outlined text-error text-sm hover:opacity-80 transition-opacity ml-2" aria-label="Hapus catatan">delete</button>
        </form>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-on-surface-variant text-body-sm italic">Belum ada catatan.</p>
<?php endif; ?>
</div>
<form action="<?= base_url('note/add') ?>" method="POST" class="flex gap-2 relative z-20">
<?= csrf_field() ?>
<input name="content" required placeholder="Tulis catatan..." class="flex-grow bg-surface/50 border border-white/10 rounded-lg py-2 px-3 text-on-surface text-sm focus:ring-1 focus:ring-secondary outline-none backdrop-blur-md placeholder:text-on-surface-variant/50"/>
<button type="submit" class="bg-secondary text-on-secondary-fixed px-3 rounded-lg hover:opacity-90 transition-all"><span class="material-symbols-outlined text-sm">send</span></button>
</form>
</div>
</div>
</section>
</div>

<!-- Tab Tugas Saya -->
<div id="tab-tugas" class="tab-content hidden p-container-margin space-y-10 max-w-[1400px] mx-auto w-full">
    <div class="glass-card rounded-[2rem] p-element-padding-lg shadow-2xl">
        <h2 class="font-headline-xl text-headline-xl mb-6">Semua Tugas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if (empty($todos)): ?>
                <p class="text-on-surface-variant col-span-3 text-center py-10">Belum ada tugas.</p>
            <?php else: ?>
                <?php foreach ($todos as $todo): ?>
                    <div class="glass-card rounded-3xl p-element-padding-lg group hover:border-secondary/30 transition-all duration-500 relative flex flex-col h-full <?= $todo['status'] === 'Completed' ? 'opacity-60 grayscale-[0.5]' : '' ?>">
                        <div class="flex justify-between items-start mb-6">
                            <?php if ($todo['status'] === 'Completed'): ?>
                                <span class="bg-white/10 text-on-surface px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Selesai</span>
                            <?php else: ?>
                                <span class="<?= $todo['priority'] === 'High' ? 'bg-error-container/20 text-error' : 'bg-secondary/10 text-secondary' ?> px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"><?= esc($todo['priority']) ?></span>
                            <?php endif; ?>
                            <div class="flex gap-2 <?= $todo['status'] !== 'Completed' ? 'opacity-0 group-hover:opacity-100 transition-opacity' : '' ?>">
                                <form action="<?= base_url('todo/toggle/' . $todo['id']) ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="material-symbols-outlined text-secondary hover:text-white transition-colors" aria-label="<?= $todo['status'] === 'Completed' ? 'Tandai belum selesai' : 'Tandai selesai' ?>"><?= $todo['status'] === 'Completed' ? 'undo' : 'check' ?></button>
                                </form>
                                <form action="<?= base_url('todo/delete/' . $todo['id']) ?>" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="material-symbols-outlined text-error hover:text-white transition-colors" aria-label="Hapus tugas">delete</button>
                                </form>
                            </div>
                        </div>
                        <h4 class="font-headline-md text-headline-md mb-3 <?= $todo['status'] === 'Completed' ? 'line-through decoration-secondary/50' : 'group-hover:text-secondary transition-colors' ?>"><?= esc($todo['task']) ?></h4>
                        <details class="mb-4">
                            <summary class="cursor-pointer text-sm text-secondary hover:underline">Edit tugas</summary>
                            <form action="<?= base_url('todo/update/' . $todo['id']) ?>" method="POST" class="mt-4 flex flex-col gap-3">
                                <?= csrf_field() ?>
                                <label class="text-xs text-on-surface-variant" for="list-task-edit-name-<?= (int) $todo['id'] ?>">Nama tugas</label>
                                <input id="list-task-edit-name-<?= (int) $todo['id'] ?>" name="task" value="<?= esc($todo['task'], 'attr') ?>" maxlength="255" required class="w-full bg-surface-container-high border-none rounded-xl py-3 px-4 text-on-surface" type="text"/>
                                <label class="text-xs text-on-surface-variant" for="list-task-edit-priority-<?= (int) $todo['id'] ?>">Prioritas</label>
                                <select id="list-task-edit-priority-<?= (int) $todo['id'] ?>" name="priority" class="w-full bg-surface-container-high border-none rounded-xl py-3 px-4 text-on-surface">
                                    <option value="Low" <?= $todo['priority'] === 'Low' ? 'selected' : '' ?>>Rendah</option>
                                    <option value="Medium" <?= $todo['priority'] === 'Medium' ? 'selected' : '' ?>>Sedang</option>
                                    <option value="High" <?= $todo['priority'] === 'High' ? 'selected' : '' ?>>Tinggi</option>
                                </select>
                                <label class="text-xs text-on-surface-variant" for="list-task-edit-date-<?= (int) $todo['id'] ?>">Tenggat</label>
                                <input id="list-task-edit-date-<?= (int) $todo['id'] ?>" name="due_date" value="<?= esc($todo['due_date'] ?? '', 'attr') ?>" class="w-full bg-surface-container-high border-none rounded-xl py-3 px-4 text-on-surface" type="date"/>
                                <button type="submit" class="bg-secondary text-on-secondary-fixed font-bold py-3 rounded-xl">Simpan perubahan</button>
                            </form>
                        </details>
                        <div class="flex items-center justify-between pt-6 border-t border-white/5 mt-auto">
                            <div class="flex items-center gap-2 text-on-surface-variant">
                                <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                                <span class="text-[12px]"><?= date('d M Y', strtotime($todo['created_at'] ?? 'now')) ?></span>
                            </div>
                        </div>
                        <?php if (! empty($todo['due_date'])): ?>
                            <p class="mt-2 text-xs <?= $todo['status'] === 'Pending' && $todo['due_date'] < date('Y-m-d') ? 'text-error' : 'text-on-surface-variant' ?>">
                                Tenggat: <?= date('d M Y', strtotime($todo['due_date'])) ?>
                                <?= $todo['status'] === 'Pending' && $todo['due_date'] < date('Y-m-d') ? '(Terlambat)' : '' ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tab Kalender -->
<div id="tab-kalender" class="tab-content hidden max-w-4xl mx-auto space-y-8 w-full pb-10">
    <!-- Month Switcher -->
    <section class="flex justify-between items-center bg-surface/5 backdrop-blur-3xl rounded-xl p-element-padding-sm border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.4)]">
        <a href="<?= base_url('dashboard') . '?' . http_build_query(['month' => $previousMonth, 'search' => $search]) ?>#tab-kalender" aria-label="Bulan sebelumnya" class="text-on-surface-variant hover:text-secondary transition-colors p-2 rounded-full">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">chevron_left</span>
        </a>
        <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-widest uppercase"><?= esc($monthLabel) ?></h2>
        <a href="<?= base_url('dashboard') . '?' . http_build_query(['month' => $nextMonth, 'search' => $search]) ?>#tab-kalender" aria-label="Bulan berikutnya" class="text-on-surface-variant hover:text-secondary transition-colors p-2 rounded-full">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">chevron_right</span>
        </a>
    </section>

    <!-- Calendar Grid -->
    <section class="bg-surface/5 backdrop-blur-2xl rounded-2xl border border-white/10 p-element-padding-lg shadow-[0_10px_40px_rgba(0,0,0,0.4)]">
        <div class="grid grid-cols-7 gap-2 mb-4 text-center">
            <div class="font-label-caps text-label-caps text-on-surface-variant/80">Sen</div>
            <div class="font-label-caps text-label-caps text-on-surface-variant/80">Sel</div>
            <div class="font-label-caps text-label-caps text-on-surface-variant/80">Rab</div>
            <div class="font-label-caps text-label-caps text-on-surface-variant/80">Kam</div>
            <div class="font-label-caps text-label-caps text-on-surface-variant/80">Jum</div>
            <div class="font-label-caps text-label-caps text-on-surface-variant/50">Sab</div>
            <div class="font-label-caps text-label-caps text-on-surface-variant/50">Min</div>
        </div>
        <div class="grid grid-cols-7 gap-y-4 gap-x-2 text-center">
            <?php foreach($calendarDays as $cell): ?>
                <?php if ($cell === null): ?>
                    <div class="h-10 w-10 mx-auto flex flex-col items-center justify-center relative"></div>
                <?php else: ?>
                    <div onclick="selectDate('<?= $cell['date'] ?>')" id="cal-day-<?= $cell['date'] ?>" class="cal-day-box h-10 w-10 mx-auto flex flex-col items-center justify-center relative cursor-pointer rounded-full transition-all <?= $cell['isToday'] ? 'text-surface bg-secondary shadow-[0_0_15px_rgba(234,179,8,0.5)]' : 'text-on-surface-variant hover:text-on-surface' ?>">
                        <span class="font-body-md text-body-md <?= $cell['isToday'] ? 'font-semibold' : '' ?>"><?= $cell['day'] ?></span>
                        <?php if(!empty($cell['tasks'])): ?>
                            <div class="absolute bottom-1 flex gap-0.5">
                                <?php $maxDots = min(3, count($cell['tasks'])); ?>
                                <?php for($i=0; $i<$maxDots; $i++): ?>
                                    <span class="w-1 h-1 bg-<?= $cell['isToday'] ? 'surface' : 'secondary' ?> rounded-full"></span>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Tasks for Selected Date -->
    <section class="space-y-6 mt-8" id="selected-date-tasks">
        <!-- Rendered via JS -->
    </section>
</div>

<!-- Tab Statistik -->
<div id="tab-statistik" class="tab-content hidden p-container-margin space-y-10 max-w-[1400px] mx-auto w-full">
    <div class="glass-card rounded-[2rem] p-element-padding-lg shadow-2xl">
        <h2 class="font-headline-xl text-headline-xl mb-6">Statistik Detail</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-surface/30 p-8 rounded-3xl text-center border border-white/5">
                <span class="text-4xl font-extrabold text-secondary mb-2 block"><?= $completed ?></span>
                <span class="text-sm text-on-surface-variant uppercase tracking-widest">Tugas Diselesaikan</span>
            </div>
            <div class="bg-surface/30 p-8 rounded-3xl text-center border border-white/5">
                <span class="text-4xl font-extrabold text-primary mb-2 block"><?= $pending ?></span>
                <span class="text-sm text-on-surface-variant uppercase tracking-widest">Tugas Tertunda</span>
            </div>
            <div class="bg-surface/30 p-8 rounded-3xl text-center border border-white/5">
                <span class="text-4xl font-extrabold text-on-surface mb-2 block"><?= $total ?></span>
                <span class="text-sm text-on-surface-variant uppercase tracking-widest">Total Dibuat</span>
            </div>
        </div>
    </div>
</div>

<!-- Tab Pengaturan -->
<div id="tab-pengaturan" class="tab-content hidden p-container-margin space-y-10 max-w-[1400px] mx-auto w-full">
    <div class="glass-card rounded-[2rem] p-element-padding-lg shadow-2xl max-w-xl">
        <h2 class="font-headline-xl text-headline-xl mb-6">Keamanan & Profil</h2>
        <?php if(session()->getFlashdata('settings_success')): ?>
            <div class="bg-secondary/20 text-secondary border border-secondary/50 p-4 rounded-xl mb-6">
                <?= esc(session()->getFlashdata('settings_success')) ?>
            </div>
        <?php endif; ?>
        <form action="<?= base_url('settings/update') ?>" method="POST" class="flex flex-col gap-6">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Username Anda</label>
                <input type="text" value="<?= esc($username) ?>" disabled class="w-full bg-surface-container-low/50 border border-white/5 rounded-xl py-4 px-4 text-on-surface/50 outline-none cursor-not-allowed"/>
            </div>
            <div class="space-y-4">
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider">Ganti Kata Sandi</label>
                <input name="current_password" required minlength="8" maxlength="72" autocomplete="current-password" placeholder="Kata sandi saat ini" class="w-full bg-surface-container-high border border-white/10 rounded-xl py-4 px-4 text-on-surface focus:ring-1 focus:ring-secondary outline-none placeholder:text-on-surface-variant/30" type="password"/>
                <input name="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Kata sandi baru (minimal 8 karakter)" class="w-full bg-surface-container-high border border-white/10 rounded-xl py-4 px-4 text-on-surface focus:ring-1 focus:ring-secondary outline-none placeholder:text-on-surface-variant/30" type="password"/>
                <input name="password_confirm" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full bg-surface-container-high border border-white/10 rounded-xl py-4 px-4 text-on-surface focus:ring-1 focus:ring-secondary outline-none placeholder:text-on-surface-variant/30" type="password"/>
            </div>
            <button type="submit" class="mt-2 w-full bg-secondary text-on-secondary-fixed font-bold py-4 rounded-xl hover:opacity-90 transition-all shadow-[0_10px_30px_rgba(234,179,8,0.15)] active:scale-[0.98]">
                Perbarui Keamanan
            </button>
        </form>
    </div>
</div>

<?php
$pendingTasks = array_filter($todos, fn($todo) => $todo['status'] === 'Pending');
$pendingTaskNames = array_map(static fn (array $todo): string => $todo['task'], $pendingTasks);
?>
<script>
const pendingTasks = <?= json_encode(array_values($pendingTaskNames), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>;
const tasksByDate = <?= json_encode($tasksByDate ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>;

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);
}

function showNotifications() {
    if (pendingTasks.length > 0) {
        alert("🔔 NOTIFIKASI TUGAS:\n\nAnda memiliki " + pendingTasks.length + " tugas yang belum diselesaikan:\n\n- " + pendingTasks.slice(0,3).join("\n- ") + (pendingTasks.length > 3 ? "\n...dan " + (pendingTasks.length - 3) + " tugas lainnya." : "") + "\n\nSegera selesaikan tugas Anda!");
    } else {
        alert("✨ Luar biasa! Tidak ada tugas yang tertunda. Anda sudah menyelesaikan semuanya!");
    }
}

function selectDate(dateStr) {
    document.querySelectorAll('.cal-day-box').forEach(el => {
        if (!el.classList.contains('bg-secondary')) {
            el.classList.remove('border-[0.5px]', 'border-white/30', 'bg-white/5', 'shadow-[0_4px_10px_rgba(0,0,0,0.3)]', '-translate-y-[2px]', 'text-on-surface');
            el.classList.add('text-on-surface-variant');
        }
    });

    const selectedEl = document.getElementById('cal-day-' + dateStr);
    if (selectedEl && !selectedEl.classList.contains('bg-secondary')) {
        selectedEl.classList.remove('text-on-surface-variant');
        selectedEl.classList.add('border-[0.5px]', 'border-white/30', 'bg-white/5', 'shadow-[0_4px_10px_rgba(0,0,0,0.3)]', '-translate-y-[2px]', 'text-on-surface');
    }

    const container = document.getElementById('selected-date-tasks');
    const tasks = tasksByDate[dateStr] || [];
    
    const d = new Date(dateStr);
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    const dateFormatted = d.toLocaleDateString('id-ID', options);

    let html = `
        <div class="flex items-center gap-4">
            <h3 class="font-headline-md text-headline-md text-on-surface">${dateFormatted}</h3>
            <div class="h-[1px] flex-grow bg-white/10"></div>
        </div>
    `;

    if (tasks.length === 0) {
        html += `<p class="text-on-surface-variant text-center py-4">Tidak ada tugas pada tanggal ini.</p>`;
    } else {
        tasks.forEach(task => {
            const isCompleted = task.status === 'Completed';
            const priorityLabel = task.priority === 'High' ? 'Tinggi' : (task.priority === 'Medium' ? 'Sedang' : 'Rendah');
            const icon = isCompleted ? 'check_circle' : (task.priority === 'High' ? 'warning' : 'task');
            
            html += `
            <div class="group bg-surface/5 backdrop-blur-xl border-[0.5px] border-white/${isCompleted ? '5' : '10'} rounded-xl p-element-padding-md shadow-[0_10px_40px_rgba(0,0,0,0.${isCompleted ? '2' : '4'})] flex items-start gap-4 transition-all hover:bg-surface/10 hover:border-white/20 ${isCompleted ? 'opacity-60' : ''}">
                <div class="w-12 h-12 rounded-full bg-surface-bright/${isCompleted ? '10' : '30'} flex items-center justify-center border border-white/10 flex-shrink-0">
                    <span class="material-symbols-outlined text-${isCompleted ? 'on-surface-variant' : 'secondary'}" style="font-variation-settings: 'FILL' ${isCompleted ? '1' : '0'};">${icon}</span>
                </div>
                <div class="flex-grow">
                    <div class="flex justify-between items-start mb-1">
                        <h4 class="font-body-lg text-body-lg font-medium ${isCompleted ? 'text-on-surface-variant line-through' : 'text-on-surface'}">${escapeHtml(task.task)}</h4>
                        <span class="font-label-caps text-label-caps text-on-surface-variant px-2 py-1 rounded-full border border-white/5 bg-white/5">${isCompleted ? 'Selesai' : priorityLabel}</span>
                    </div>
                </div>
            </div>`;
        });
    }

    container.innerHTML = html;
}

document.addEventListener("DOMContentLoaded", () => {
    const todayStr = '<?= date('Y-m-d') ?>';
    selectDate(todayStr);
    const activeTab = window.location.hash.slice(1);
    if (activeTab && document.getElementById(activeTab)) {
        switchTab(activeTab, document.querySelector(`[href="#${activeTab}"]`));
    }

    if (localStorage.getItem('taskora-theme') === 'light') {
        document.documentElement.classList.remove('dark');
        document.documentElement.classList.add('light');
        document.getElementById('theme-icon').textContent = 'light_mode';
    }
});

function toggleTheme() {
    const html = document.documentElement;
    const icon = document.getElementById('theme-icon');
    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        html.classList.add('light');
        localStorage.setItem('taskora-theme', 'light');
        icon.innerText = 'light_mode';
        icon.setAttribute('data-icon', 'light_mode');
    } else {
        html.classList.remove('light');
        html.classList.add('dark');
        localStorage.setItem('taskora-theme', 'dark');
        icon.innerText = 'dark_mode';
        icon.setAttribute('data-icon', 'dark_mode');
    }
}

function switchTab(tabId, el) {
    window.history.replaceState(null, '', '#' + tabId);
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
        tab.classList.remove('block');
    });
    document.getElementById(tabId).classList.remove('hidden');
    document.getElementById(tabId).classList.add('block');
    
    if(el) {
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.classList.remove('bg-secondary', 'text-on-secondary-fixed');
            link.classList.add('text-on-surface-variant', 'hover:text-on-surface', 'hover:bg-white/5');
        });
        el.classList.remove('text-on-surface-variant', 'hover:text-on-surface', 'hover:bg-white/5');
        el.classList.add('bg-secondary', 'text-on-secondary-fixed');
    }
}

let currentFilter = 'All';
function toggleFilter(btn) {
    const states = ['All', 'Pending', 'Completed'];
    currentFilter = states[(states.indexOf(currentFilter) + 1) % states.length];
    
    const badge = document.getElementById('filter-badge');
    if(currentFilter === 'All') {
        badge.classList.add('hidden');
        btn.classList.remove('bg-secondary', 'text-on-secondary-fixed');
        btn.classList.add('bg-surface-container-high', 'text-on-surface-variant');
    } else {
        badge.classList.remove('hidden');
        badge.innerText = currentFilter === 'Pending' ? 'P' : 'S';
        btn.classList.add('bg-secondary', 'text-on-secondary-fixed');
        btn.classList.remove('bg-surface-container-high', 'text-on-surface-variant');
    }

    document.querySelectorAll('.task-card').forEach(card => {
        if(currentFilter === 'All' || card.getAttribute('data-status') === currentFilter) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function toggleViewMode(btn) {
    const container = document.getElementById('task-container');
    const icon = document.getElementById('view-icon');
    
    if(container.classList.contains('md:grid-cols-3')) {
        // Switch to List view
        container.classList.remove('md:grid-cols-3');
        container.classList.add('grid-cols-1', 'md:max-w-3xl', 'md:mx-auto', 'w-full');
        icon.innerText = 'view_list';
        document.querySelectorAll('.task-card').forEach(card => {
            card.classList.remove('h-full');
        });
    } else {
        // Switch to Grid view
        container.classList.add('md:grid-cols-3');
        container.classList.remove('grid-cols-1', 'md:max-w-3xl', 'md:mx-auto', 'w-full');
        icon.innerText = 'grid_view';
        document.querySelectorAll('.task-card').forEach(card => {
            card.classList.add('h-full');
        });
    }
}
</script>
</main>
<!-- Task Modal -->
<div id="taskModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-background/80 backdrop-blur-sm p-4">
    <div class="glass-card rounded-[2rem] p-8 w-full max-w-md shadow-2xl relative">
        <button onclick="document.getElementById('taskModal').classList.add('hidden')" class="absolute top-6 right-6 text-on-surface-variant hover:text-error transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
        <h2 class="font-headline-md text-headline-md mb-6">Tugas Baru</h2>
        <form action="<?= base_url('todo/add') ?>" method="POST" class="flex flex-col gap-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Nama Tugas</label>
                <input name="task" required class="w-full bg-surface-container-high border-none rounded-xl py-4 px-4 text-on-surface focus:ring-1 focus:ring-secondary outline-none placeholder:text-on-surface-variant/50" placeholder="Apa yang ingin Anda capai?" type="text"/>
            </div>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Prioritas</label>
                <select name="priority" class="w-full bg-surface-container-high border-none rounded-xl py-4 px-4 text-on-surface focus:ring-1 focus:ring-secondary outline-none appearance-none">
                    <option value="Low">Rendah</option>
                    <option value="Medium" selected>Sedang</option>
                    <option value="High">Tinggi</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Tenggat (opsional)</label>
                <input name="due_date" class="w-full bg-surface-container-high border-none rounded-xl py-4 px-4 text-on-surface focus:ring-1 focus:ring-secondary outline-none" type="date"/>
            </div>
            <button type="submit" class="mt-4 w-full bg-secondary text-on-secondary-fixed font-bold py-4 rounded-xl hover:opacity-90 transition-all shadow-[0_10px_30px_rgba(234,179,8,0.15)] active:scale-[0.98]">
                Simpan Target
            </button>
        </form>
    </div>
</div>
</body></html>