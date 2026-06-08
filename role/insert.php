<?php
include '../connection.php';
include 'action.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    insertRole($conn, $nama);
}
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Tambah Role - Warung Averroes</title>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-fixed-dim": "#b7c8e1",
                        "surface-container-highest": "#e0e3e5",
                        "secondary-fixed": "#d3e4fe",
                        "primary-container": "#2563eb",
                        "on-tertiary-fixed": "#360f00",
                        "surface-container-low": "#f2f4f6",
                        "on-background": "#191c1e",
                        "surface-container": "#eceef0",
                        "on-surface": "#191c1e",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a",
                        "tertiary-container": "#bc4800",
                        "outline-variant": "#c3c6d7",
                        "on-tertiary": "#ffffff",
                        "primary": "#004ac6",
                        "on-primary-fixed-variant": "#003ea8",
                        "surface-container-high": "#e6e8ea",
                        "secondary": "#505f76",
                        "on-secondary-container": "#54647a",
                        "on-secondary-fixed-variant": "#38485d",
                        "tertiary": "#943700",
                        "tertiary-fixed-dim": "#ffb596",
                        "on-primary": "#ffffff",
                        "secondary-container": "#d0e1fb",
                        "error-container": "#ffdad6",
                        "surface": "#f7f9fb",
                        "tertiary-fixed": "#ffdbcd",
                        "inverse-surface": "#2d3133",
                        "surface-tint": "#0053db",
                        "primary-fixed": "#dbe1ff",
                        "surface-bright": "#f7f9fb",
                        "on-primary-container": "#eeefff",
                        "inverse-primary": "#b4c5ff",
                        "on-surface-variant": "#434655",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed-variant": "#7d2d00",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-primary-fixed": "#00174b",
                        "inverse-on-surface": "#eff1f3",
                        "surface-dim": "#d8dadc",
                        "on-tertiary-container": "#ffede6",
                        "error": "#ba1a1a",
                        "on-secondary-fixed": "#0b1c30",
                        "background": "#f7f9fb",
                        "surface-variant": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#737686"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "stack-sm": "8px",
                        "max-content-width": "1440px",
                        "stack-lg": "32px",
                        "unit": "4px",
                        "container-padding": "24px",
                        "stack-md": "16px",
                        "gutter": "16px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "caption": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "display": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "caption": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "display": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
            line-height: 1;
        }
        body { font-family: 'Inter', sans-serif; background-color: #f7f9fb; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .form-container-glow {
            box-shadow: 0 0 0 1px rgba(0, 74, 198, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c3c6d7; border-radius: 10px; }
    </style>
</head>

<body class="bg-surface text-on-surface flex min-h-screen">

    <!-- SideNavBar -->
    <?php require_once '../layout/sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- TopNavBar -->
        <?php require_once '../layout/topnavbar.php'; ?>

        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-6 bg-surface-container-lowest">

            <!-- Breadcrumb -->
            <div class="flex items-center space-x-2 text-body-sm text-slate-500 mb-6">
                <a href="index.php" class="hover:text-primary transition-colors">Role Management</a>
                <span class="material-symbols-outlined text-slate-300" style="font-size:16px;">chevron_right</span>
                <span class="text-on-surface font-medium">Tambah Role</span>
            </div>

            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
                <div>
                    <h1 class="text-headline-md text-on-surface">Tambah Role Baru</h1>
                    <p class="text-body-sm text-slate-500 mt-1">Buat role baru untuk mengatur hak akses pengguna.</p>
                </div>
                <!-- Action Buttons (Header) -->
                <div class="flex items-center gap-3">
                    <a href="index.php"
                        class="flex items-center space-x-2 px-5 py-2.5 rounded-lg border border-slate-200
                               text-slate-600 text-body-sm font-medium hover:bg-slate-50 transition-all">
                        <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
                        <span>Kembali</span>
                    </a>
                    <button type="submit" form="formInsertRole"
                        class="flex items-center space-x-2 px-6 py-2.5 rounded-lg bg-primary text-white
                               text-label-lg hover:bg-emerald-700 active:scale-95 transition-all
                               shadow-md shadow-emerald-200">
                        <span class="material-symbols-outlined" style="font-size:18px;">save</span>
                        <span>Simpan Role</span>
                    </button>
                </div>
            </div>

            <!-- Form Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left: Form Utama -->
                <div class="lg:col-span-2">
                    <form id="formInsertRole" method="POST" action="insert.php">
                        <section class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">

                            <!-- Section Header -->
                            <div class="px-6 py-4 border-b border-slate-100 flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined"
                                        style="font-variation-settings:'FILL' 1;">manage_accounts</span>
                                </div>
                                <div>
                                    <p class="text-label-lg text-on-surface">Informasi Role</p>
                                    <p class="text-label-md text-slate-400">Isi detail role yang akan ditambahkan</p>
                                </div>
                            </div>

                            <!-- Form Fields -->
                            <div class="p-6 space-y-5">

                                <!-- Nama Role -->
                                <div class="flex flex-col gap-1.5">
                                    <label for="nama" class="text-label-lg text-on-surface">
                                        Nama Role
                                        <span class="text-error ml-0.5">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2
                                                     text-slate-400" style="font-size:18px;">badge</span>
                                        <input
                                            id="nama"
                                            name="nama"
                                            type="text"
                                            required
                                            placeholder="Contoh: Admin, Kasir, Gudang..."
                                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-200
                                                   text-body-sm text-on-surface
                                                   focus:ring-2 focus:ring-primary focus:border-primary
                                                   transition-all outline-none" />
                                    </div>
                                    <p class="text-label-md text-slate-400">
                                        Gunakan nama yang jelas dan mudah dikenali oleh tim.
                                    </p>
                                </div>

                            </div>

                            <!-- Footer Form -->
                            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-3">
                                <a href="index.php"
                                    class="px-5 py-2.5 rounded-lg border border-slate-200 text-slate-600
                                           text-body-sm font-medium hover:bg-white transition-all">
                                    Batal
                                </a>
                                <button type="submit"
                                    class="flex items-center space-x-2 px-6 py-2.5 rounded-lg bg-primary text-white
                                           text-label-lg hover:bg-emerald-700 active:scale-95 transition-all
                                           shadow-md shadow-emerald-200">
                                    <span class="material-symbols-outlined" style="font-size:18px;">save</span>
                                    <span>Simpan Role</span>
                                </button>
                            </div>

                        </section>
                    </form>
                </div>

                <!-- Right: Info Panel -->
                <div class="lg:col-span-1 space-y-4">

                    <!-- Tips Card -->
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center space-x-2">
                            <span class="material-symbols-outlined text-tertiary"
                                style="font-variation-settings:'FILL' 1; font-size:20px;">tips_and_updates</span>
                            <p class="text-label-lg text-on-surface">Tips Penamaan Role</p>
                        </div>
                        <div class="p-5 space-y-3">
                            <div class="flex items-start space-x-2.5">
                                <span class="material-symbols-outlined text-primary mt-0.5"
                                    style="font-size:16px;">check_circle</span>
                                <p class="text-body-sm text-slate-600">Gunakan nama yang singkat dan deskriptif.</p>
                            </div>
                            <div class="flex items-start space-x-2.5">
                                <span class="material-symbols-outlined text-primary mt-0.5"
                                    style="font-size:16px;">check_circle</span>
                                <p class="text-body-sm text-slate-600">Hindari spasi berlebih atau karakter khusus.</p>
                            </div>
                            <div class="flex items-start space-x-2.5">
                                <span class="material-symbols-outlined text-primary mt-0.5"
                                    style="font-size:16px;">check_circle</span>
                                <p class="text-body-sm text-slate-600">Contoh yang baik: <span class="font-medium text-on-surface">Admin</span>, <span class="font-medium text-on-surface">Kasir</span>, <span class="font-medium text-on-surface">Manajer</span>.</p>
                            </div>
                            <div class="flex items-start space-x-2.5">
                                <span class="material-symbols-outlined text-error mt-0.5"
                                    style="font-size:16px;">cancel</span>
                                <p class="text-body-sm text-slate-600">Hindari duplikasi nama role yang sudah ada.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-emerald-50 rounded-xl border border-emerald-100 p-5 flex items-start space-x-3">
                        <span class="material-symbols-outlined text-primary mt-0.5"
                            style="font-variation-settings:'FILL' 1; font-size:20px; flex-shrink:0;">info</span>
                        <p class="text-body-sm text-emerald-800">
                            Role yang ditambahkan dapat langsung ditetapkan ke akun pengguna di halaman
                            <strong>User Management</strong>.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </main>
</body>

</html>