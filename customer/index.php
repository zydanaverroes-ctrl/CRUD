<?php include './action.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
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

    <!-- SideNavBar Implementation -->
    <?php require_once '../layout/sidebar.php' ?>
    <!-- Main Content Canvas -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden mr-[239px]">
        <!-- TopNavBar Implementation -->
        <?php require_once '../layout/topnavbar.php' ?>
        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            <!-- Category Filter Chips -->
            <div class="flex items-center gap-3 mb-lg overflow-x-auto pb-2 scrollbar-hide">
                <button class="px-6 py-2 bg-emerald-600 text-white rounded-full font-label-lg shadow-md whitespace-nowrap">All Items</button>
                <?php
                $dataCategory = showDataCategory($conn);

                while ($row = $dataCategory->fetch_assoc()) {

                ?>
                    <button class="px-6 py-2 bg-white text-slate-600 border border-slate-200 rounded-full font-label-lg hover:bg-slate-50 transition-colors whitespace-nowrap"><?= $row['nama'] ?></button>
                <?php
                }

                ?>

            </div>
            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter">

                <?php
                $dataProduct = readProduct($conn);

                while ($product = $dataProduct->fetch_assoc()) {

                ?>
                    <!-- Product Card 1 -->
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden hover:shadow-lg transition-shadow cursor-pointer flex flex-col group">
                        <div class="aspect-square bg-slate-100 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A high-quality studio shot of premium long-grain jasmine rice in a rustic burlap sack, positioned on a clean white background. The lighting is bright and airy, typical of a modern e-commerce platform, with soft shadows. The overall aesthetic is clean, minimalist, and dependable, conveying high-quality agricultural products." src="../product/image_product/<?= $product['image'] ?>" />
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded">STOCK: <?= $product['stok'] ?></div>
                        </div>
                        <div class="p-md flex flex-col flex-1">
                            <h3 class="font-headline-sm text-on-surface mb-1"><?= $product['nama'] ?></h3>
                            <p class="text-body-sm text-slate-500 mb-4"><?= $product['nama_category'] ?></p>
                            <div class="mt-auto flex justify-between items-center">
                                <span class="font-headline-sm text-emerald-600">Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
                                <a href="action.php?aksi=insertCart&id_user=1&id_product=<?= $product['id'] ?>" class="w-10 h-10 bg-primary-container text-on-primary-container rounded-lg flex items-center justify-center hover:brightness-95 active:scale-90 transition-all">
                                    <span class="material-symbols-outlined" data-icon="add">add</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                }

                ?>
            </div>
        </div>
    </main>
    <!-- Right Sidebar: Current Order -->
    <?php require_once './sidebar_right.php' ?>

</body>

</html>