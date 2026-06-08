<?php include 'action.php'; ?>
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
    <?php
    require_once '../layout/sidebar.php';
    ?>
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- TopNavBar (Shared Component) -->
        <?php
        $page_name = "Product";
        require_once '../layout/topnavbar.php';
        ?>
        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-surface-container-lowest">

            <!-- Controls: Search & Actions -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                <div class="flex flex-1 items-center space-x-3">
                    <div class="relative flex-1 max-w-md">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" data-icon="search">search</span>
                        <input class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-primary focus:border-primary text-body-sm transition-all" placeholder="Search product name, SKU..." type="text" />
                    </div>
                    <select class="py-2.5 px-4 rounded-lg border border-slate-200 bg-white text-body-sm focus:ring-2 focus:ring-primary focus:border-primary">
                        <option>All Categories</option>
                        <option>Food</option>
                        <option>Drinks</option>
                        <option>Staple</option>
                        <option>Dairy</option>
                    </select>
                    <select class="py-2.5 px-4 rounded-lg border border-slate-200 bg-white text-body-sm focus:ring-2 focus:ring-primary focus:border-primary">
                        <option>All Stock Levels</option>
                        <option>In Stock</option>
                        <option>Low Stock</option>
                        <option>Out of Stock</option>
                    </select>
                </div>
                <a href="insert.php" class="bg-primary text-white font-label-lg px-6 py-3 rounded-lg flex items-center justify-center space-x-2 hover:bg-emerald-700 transition-all active:scale-95 shadow-md shadow-emerald-200">
                    <span class="material-symbols-outlined" data-icon="add">add</span>
                    <span>Add New Product</span>
                </a>
            </div>
            <!-- Inventory Table -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">Nama Product</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">Image</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-4 text-label-md font-label-md text-slate-500 uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php

                            $data = readProduct($conn);
                            $no = 1;

                            while ($row = $data->fetch_assoc()) {
                            ?>
                                <!-- Low Stock Item -->
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <p><?= $no++ ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                            <span class="px-2 py-1"><?= $row['nama'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1"><?= $row['harga'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 "><?= $row['stok'] ?></span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <!-- image -->
                                        <img src="./image_product/<?= $row['image'] ?>" alt="" class="w-20 h-20 object-cover rounded-lg">
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-emerald-50 text-emerald-700 text-label-md rounded-full"><?= $row['nama_category'] ?></span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a class="p-2 text-slate-400 hover:text-primary transition-colors" href="edit.php?aksi=edit&id=<?= $row['id'] ?>"><span class="material-symbols-outlined" data-icon="edit">edit</span></a>
                                            <form action="action.php?aksi=delete" method="post">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="p-2 text-slate-400 hover:text-error transition-colors" onclick="return confirm('Yakin ingin menghapus product ini?')"><span class="material-symbols-outlined" data-icon="delete">delete</span></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            }

                            ?>


                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <!-- <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-body-sm text-slate-500">Showing 1 to 10 of 1,284 results</p>
                    <div class="flex items-center space-x-1">
                        <button class="p-2 rounded border border-slate-200 text-slate-400 hover:bg-white disabled:opacity-50" disabled="">
                            <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
                        </button>
                        <button class="px-3 py-1 rounded bg-primary text-white text-body-sm font-bold">1</button>
                        <button class="px-3 py-1 rounded hover:bg-white text-slate-600 text-body-sm font-medium">2</button>
                        <button class="px-3 py-1 rounded hover:bg-white text-slate-600 text-body-sm font-medium">3</button>
                        <span class="px-2 text-slate-400 text-body-sm">...</span>
                        <button class="px-3 py-1 rounded hover:bg-white text-slate-600 text-body-sm font-medium">129</button>
                        <button class="p-2 rounded border border-slate-200 text-slate-400 hover:bg-white">
                            <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
                        </button>
                    </div>
                </div> -->
            </div>
        </div>
        <!-- BottomNavBar (Shared Component Mobile Only) -->
        <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-2 pb-safe h-16 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 shadow-[0_-2px_10px_rgba(0,0,0,0.05)]">
            <a class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400 hover:text-emerald-500" href="#">
                <span class="material-symbols-outlined" data-icon="shopping_cart">shopping_cart</span>
                <span class="text-[10px] font-semibold">POS</span>
            </a>
            <a class="flex flex-col items-center justify-center bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-100 rounded-2xl px-4 py-1" href="#">
                <span class="material-symbols-outlined" data-icon="inventory" style="font-variation-settings: 'FILL' 1;">inventory</span>
                <span class="text-[10px] font-semibold">Stock</span>
            </a>
            <a class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400 hover:text-emerald-500" href="#">
                <span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                <span class="text-[10px] font-semibold">Orders</span>
            </a>
            <a class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400 hover:text-emerald-500" href="#">
                <span class="material-symbols-outlined" data-icon="menu">menu</span>
                <span class="text-[10px] font-semibold">More</span>
            </a>
        </nav>
    </main>
</body>

</html>