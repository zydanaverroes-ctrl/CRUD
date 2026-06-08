<?php
include 'action.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data role berdasarkan ID
$data = showDataEditCategory($conn, $id);
$row  = $data->fetch_assoc();

// Jika data tidak ditemukan, redirect
if (!$row) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Edit Role - Warung Averroes</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "outline-variant": "#bbcabf",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                        "primary-container": "#10b981",
                        "surface-bright": "#f7f9fb",
                        "primary": "#006c49",
                        "outline": "#6c7a71",
                        "tertiary": "#855300",
                        "error": "#ba1a1a",
                        "on-primary-container": "#00422b",
                        "on-background": "#191c1e",
                        "surface-container": "#eceef0",
                        "surface-container-high": "#e6e8ea",
                        "on-surface": "#191c1e",
                        "on-primary": "#ffffff",
                        "background": "#f7f9fb",
                        "error-container": "#ffdad6",
                        "surface": "#f7f9fb",
                        "surface-dim": "#d8dadc",
                        "secondary": "#505f76",
                        "on-secondary": "#ffffff",
                        "on-surface-variant": "#3c4a42",
                        "secondary-container": "#d0e1fb"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "headline-sm": ["20px", {
                            lineHeight: "28px",
                            fontWeight: "600"
                        }],
                        "headline-md": ["24px", {
                            lineHeight: "32px",
                            letterSpacing: "-0.01em",
                            fontWeight: "600"
                        }],
                        "label-md": ["12px", {
                            lineHeight: "16px",
                            fontWeight: "500"
                        }],
                        "label-lg": ["14px", {
                            lineHeight: "20px",
                            letterSpacing: "0.05em",
                            fontWeight: "600"
                        }],
                        "body-sm": ["14px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],
                        "body-md": ["16px", {
                            lineHeight: "24px",
                            fontWeight: "400"
                        }],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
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
                <span class="text-on-surface font-medium">Edit Role</span>
            </div>

            <!-- Page Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-headline-md text-on-surface">Edit Role</h1>
                    <p class="text-body-sm text-slate-500 mt-1">Ubah nama role yang sudah ada</p>
                </div>
                <a href="index.php"
                    class="flex items-center space-x-2 px-4 py-2.5 rounded-lg border border-slate-200
                           text-slate-600 text-body-sm font-medium hover:bg-slate-50 transition-all">
                    <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Form Card -->
            <div class="max-w-xl bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">

                <!-- Card Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined"
                            style="font-variation-settings:'FILL' 1;">manage_accounts</span>
                    </div>
                    <div>
                        <p class="text-label-lg text-on-surface">Form Edit Role</p>
                        <p class="text-label-md text-slate-400">ID: #<?= htmlspecialchars($id) ?></p>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6">

                    <!-- Form: sesuai logika kamu → action.php?aksi=update -->
                    <form action="action.php?aksi=update" method="POST">

                        <!-- Hidden ID -->
                        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                        <!-- Field Nama Role -->
                        <div class="mb-6">
                            <label for="nama" class="block text-label-lg text-on-surface mb-1.5">
                                Nama Role
                                <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2
                                             text-slate-400" style="font-size:18px;">badge</span>
                                <input
                                    id="nama"
                                    name="nama"
                                    type="text"
                                    value="<?= htmlspecialchars($row['nama']) ?>"
                                    placeholder="Masukkan nama role..."
                                    required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-200
                                           text-body-sm text-on-surface
                                           focus:ring-2 focus:ring-primary focus:border-primary
                                           transition-all outline-none" />
                            </div>
                            <p class="text-label-md text-slate-400 mt-1.5">
                                Gunakan nama yang jelas, contoh: Admin, Kasir, Gudang.
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                            <a href="index.php"
                                class="px-5 py-2.5 rounded-lg border border-slate-200 text-slate-600
                                       text-body-sm font-medium hover:bg-slate-50 transition-all">
                                Batal
                            </a>
                            <button
                                type="submit"
                                class="flex items-center space-x-2 px-6 py-2.5 rounded-lg bg-primary text-white
                                       text-label-lg hover:bg-emerald-700 active:scale-95 transition-all
                                       shadow-md shadow-emerald-200">
                                <span class="material-symbols-outlined" style="font-size:18px;">save</span>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </main>
</body>

</html>