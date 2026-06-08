<?php
include '../connection.php';
include 'action.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_category = $_POST['nama_category'];
    insertCategory($conn, $nama_category);
}
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Tambah Category - Warung Averroes</title>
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

<body class="bg-background text-on-surface font-body-md overflow-hidden h-screen flex">

    <!-- SideNavBar -->
    <?php require_once '../layout/sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- TopNavBar -->
        <?php require_once '../layout/topnavbar.php'; ?>

        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-gutter lg:p-12 flex items-start justify-center">

            <div class="w-full max-w-3xl">

                <!-- Form Container -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 form-container-glow">

                    <!-- Form Header -->
                    <header class="mb-10">
                        <nav class="flex items-center gap-2 font-label-md text-on-surface-variant mb-4">
                            <a href="index.php" class="hover:text-primary transition-colors">Inventory Management</a>
                            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                            <span class="text-primary">Tambah Category</span>
                        </nav>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="material-symbols-outlined text-primary">category</span>
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Tambah Category Baru</h2>
                        </div>
                        <p class="text-on-surface-variant font-body-md">Buat kategori baru untuk mengorganisasi produk di Warung Averroes.</p>
                    </header>

                    <!-- Form -->
                    <form id="formInsertRole" method="POST" action="insert.php" class="space-y-stack-lg">

                        <!-- Section Header -->
                        <div class="flex items-center gap-3 pb-4 border-b border-outline-variant">
                            <div class="p-2 rounded-lg bg-primary/10 text-primary">
                                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">manage_accounts</span>
                            </div>
                            <div>
                                <p class="font-label-md text-on-surface font-semibold">Informasi Category</p>
                                <p class="font-caption text-on-surface-variant">Isi detail kategori yang akan ditambahkan</p>
                            </div>
                        </div>

                        <!-- Nama Category Field -->
                        <div class="flex flex-col gap-2">
                            <label for="nama_category" class="font-label-md text-on-surface-variant">
                                Nama Category <span class="text-error ml-0.5">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">badge</span>
                                <input
                                    id="nama_category"
                                    name="nama_category"
                                    type="text"
                                    required
                                    placeholder="Contoh: Makanan, Minuman, Snack..."
                                    class="w-full pl-10 pr-4 py-[10px] rounded-lg border border-outline-variant bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:border-primary font-body-md transition-all outline-none" />
                            </div>
                            <p class="font-caption text-on-surface-variant">Gunakan nama yang singkat, jelas, dan mudah dikenali oleh tim.</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-6 mt-2 flex items-center justify-end gap-stack-md border-t border-outline-variant">
                            <a href="index.php"
                                class="px-6 py-[10px] bg-surface-container-lowest border border-outline-variant text-on-surface font-semibold rounded-lg hover:bg-surface-container-low transition-colors duration-200 flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Kembali
                            </a>
                            <button type="submit"
                                class="px-8 py-[10px] bg-primary text-on-primary font-semibold rounded-lg hover:shadow-lg hover:shadow-primary/20 transition-all duration-200 flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">save</span>
                                Simpan Category
                            </button>
                        </div>

                    </form>
                </div>

                <!-- Contextual Helper Card (side panel gaya DataCore) -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-gutter">

                    <!-- Tips Card -->
                    <div class="bg-primary-container p-6 rounded-xl text-on-primary-container relative overflow-hidden">
                        <div class="relative z-10">
                            <span class="material-symbols-outlined mb-2 block">lightbulb</span>
                            <h4 class="font-label-md text-label-md mb-2">Tips Penamaan Category</h4>
                            <ul class="space-y-2">
                                <li class="flex items-start gap-2 font-caption opacity-90">
                                    <span class="material-symbols-outlined text-[14px] mt-0.5">check_circle</span>
                                    Gunakan nama singkat dan deskriptif.
                                </li>
                                <li class="flex items-start gap-2 font-caption opacity-90">
                                    <span class="material-symbols-outlined text-[14px] mt-0.5">check_circle</span>
                                    Hindari spasi berlebih atau karakter khusus.
                                </li>
                                <li class="flex items-start gap-2 font-caption opacity-90">
                                    <span class="material-symbols-outlined text-[14px] mt-0.5">cancel</span>
                                    Hindari duplikasi nama yang sudah ada.
                                </li>
                            </ul>
                        </div>
                        <div class="absolute -right-4 -bottom-4 opacity-10">
                            <span class="material-symbols-outlined text-[100px]">category</span>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-surface-container-high p-6 rounded-xl border border-outline-variant">
                        <h4 class="font-label-md text-on-surface mb-3">Status</h4>
                        <div class="flex items-center gap-2 font-caption text-on-surface-variant">
                            <div class="w-2 h-2 rounded-full bg-primary"></div>
                            <span>Draft Mode Enabled</span>
                        </div>
                        <div class="mt-4 pt-4 border-t border-outline-variant">
                            <p class="font-caption text-on-surface-variant italic leading-tight">
                                Category yang ditambahkan dapat langsung digunakan saat menambah produk baru.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.parentElement.querySelector('label')?.classList.add('text-primary');
                });
                input.addEventListener('blur', () => {
                    input.parentElement.querySelector('label')?.classList.remove('text-primary');
                });
            });
        });
    </script>

</body>
</html>