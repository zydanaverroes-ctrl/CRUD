<?php
include 'action.php';
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Inventory Management - Warung Averroes</title>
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
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
            line-height: 1;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fb;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        tr { transition: background-color 0.15s ease-in-out; }
    </style>
</head>

<body class="bg-surface text-on-surface flex min-h-screen">

    <!-- SideNavBar (Shared Component) -->
    <?php require_once '../layout/sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- TopNavBar (Shared Component) -->
        <?php require_once '../layout/topnavbar.php'; ?>

        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-container-padding space-y-stack-lg">

            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter">
                <div class="space-y-1">
                    <nav class="flex items-center gap-2 font-label-md text-on-surface-variant mb-2">
                        <span>Dashboard</span>
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                        <span class="text-primary">Inventory Management</span>
                    </nav>
                    <h2 class="font-display text-display text-on-surface">Inventory</h2>
                    <p class="font-body-md text-on-surface-variant">Kelola kategori dan stok produk Warung Averroes.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="flex items-center gap-2 px-5 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest text-on-surface font-semibold hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined">download</span>
                        <span>Export</span>
                    </button>
                    <a href="insert.php">
                        <button class="flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary text-on-primary font-semibold hover:bg-primary-container transition-all shadow-md">
                            <span class="material-symbols-outlined">add</span>
                            <span>Add New Product</span>
                        </button>
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 rounded-lg bg-primary/10 text-primary">
                            <span class="material-symbols-outlined">inventory_2</span>
                        </div>
                        <span class="text-green-600 font-label-md bg-green-50 px-2 py-1 rounded">Active</span>
                    </div>
                    <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Total Products</p>
                    <h3 class="font-display text-headline-lg">1,284</h3>
                </div>

                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 rounded-lg bg-tertiary-container/20 text-tertiary">
                            <span class="material-symbols-outlined">warning</span>
                        </div>
                        <span class="text-orange-600 font-label-md bg-orange-50 px-2 py-1 rounded">Alert</span>
                    </div>
                    <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Low Stock</p>
                    <h3 class="font-display text-headline-lg">3</h3>
                </div>

                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 rounded-lg bg-error-container/30 text-error">
                            <span class="material-symbols-outlined">error</span>
                        </div>
                        <span class="text-green-600 font-label-md bg-green-50 px-2 py-1 rounded">OK</span>
                    </div>
                    <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Out of Stock</p>
                    <h3 class="font-display text-headline-lg">0</h3>
                </div>

                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 rounded-lg bg-secondary-container/20 text-on-secondary-container">
                            <span class="material-symbols-outlined">payments</span>
                        </div>
                    </div>
                    <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Total Value</p>
                    <h3 class="font-display text-headline-lg">Rp 42.5M</h3>
                </div>
            </div>

            <!-- Controls: Search & Filter -->
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="relative flex-1 max-w-md group">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">search</span>
                            <input class="w-full bg-surface-container-low border-none rounded-xl py-2 pl-10 pr-4 text-body-md focus:ring-2 focus:ring-primary transition-all" placeholder="Search product name, SKU..." type="text" />
                        </div>
                        <select class="bg-surface-container-low border-none rounded-lg text-body-md focus:ring-2 focus:ring-primary py-2 px-4">
                            <option>All Categories</option>
                            <option>Food</option>
                            <option>Drinks</option>
                            <option>Staple</option>
                            <option>Dairy</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="p-2 rounded-lg border border-outline-variant hover:bg-surface-container-high text-on-surface-variant">
                            <span class="material-symbols-outlined">filter_list</span>
                        </button>
                        <button class="p-2 rounded-lg border border-outline-variant hover:bg-surface-container-high text-on-surface-variant">
                            <span class="material-symbols-outlined">download</span>
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-surface-container-low sticky top-0">
                            <tr>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant uppercase tracking-wider">Nama Kategori</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $data = readCategory($conn);
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($data)) :
                            ?>
                                <tr class="hover:bg-surface-container-low/50">
                                    <td class="px-6 py-4 font-body-md text-on-surface-variant">
                                        <?= $no++ ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded bg-secondary-container flex items-center justify-center text-on-secondary-container">
                                                <span class="material-symbols-outlined text-[18px]">category</span>
                                            </div>
                                            <span class="font-body-md font-semibold text-on-surface">
                                                <?= htmlspecialchars($row['nama']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="edit.php?action=edit&id=<?= $row['id'] ?>"
                                                class="p-2 rounded-lg text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors"
                                                title="Edit">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <a href="action.php?aksi=delete&id=<?= $row['id'] ?>"
                                                class="p-2 rounded-lg text-on-surface-variant hover:bg-error/10 hover:text-error transition-colors"
                                                title="Delete"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-between">
                    <p class="font-caption text-on-surface-variant">
                        Showing <span class="font-semibold text-on-surface">1 - 10</span> of <span class="font-semibold text-on-surface">1,284</span> results
                    </p>
                    <div class="flex items-center gap-2">
                        <button class="p-2 rounded-lg border border-outline-variant text-on-surface-variant disabled:opacity-50" disabled>
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <div class="flex items-center px-2">
                            <span class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary font-label-md">1</span>
                            <span class="w-8 h-8 flex items-center justify-center rounded text-on-surface-variant font-label-md hover:bg-surface-container-high cursor-pointer">2</span>
                            <span class="w-8 h-8 flex items-center justify-center rounded text-on-surface-variant font-label-md hover:bg-surface-container-high cursor-pointer">3</span>
                            <span class="w-8 h-8 flex items-center justify-center rounded text-on-surface-variant font-label-md">...</span>
                            <span class="w-8 h-8 flex items-center justify-center rounded text-on-surface-variant font-label-md hover:bg-surface-container-high cursor-pointer">129</span>
                        </div>
                        <button class="p-2 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-high">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>

</html>