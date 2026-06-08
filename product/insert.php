<?php include 'action.php' ?>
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
    <!-- SideNavBar (Shared Component) -->
    <?php
    require_once '../layout/sidebar.php';
    ?>
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- TopNavBar (Shared Component) -->
        <?php
        require_once '../layout/topnavbar.php';
        ?>
        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-surface-container-lowest">

            <div class="w-full max-w-5xl">
                <!-- Header Section -->
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-lg gap-4">
                    <div>
                        <h1 class="font-headline-lg text-on-surface">Add New Product</h1>
                        <p class="text-body-md text-on-surface-variant">Create a new entry for your store's product.</p>
                    </div>

                </div>
                <!-- Form Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-1 gap-lg">
                    <!-- Left Column: Details -->
                    <div class="lg:col-span-1 space-y-lg">
                        <!-- Basic Information Card -->
                        <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                                <div class="md:col-span-2 flex flex-col gap-xs">
                                    <form action="action.php?aksi=insert" method="post" enctype="multipart/form-data">
                                        <label class="font-label-md text-on-surface-variant">Product Name</label>
                                        <input class="w-full p-md border border-outline-variant rounded-lg font-body-md focus:ring-2 focus:ring-primary-container focus:outline-none" placeholder="e.g. Nike" type="text" name="nama_product" />
                                        <label class="font-label-md text-on-surface-variant">Price</label>
                                        <input class="w-full p-md border border-outline-variant rounded-lg font-body-md focus:ring-2 focus:ring-primary-container focus:outline-none" placeholder="e.g. Rp 2000" type="text" name="price" />
                                        <label class="font-label-md text-on-surface-variant">Deskripsi</label>
                                        <input class="w-full p-md border border-outline-variant rounded-lg font-body-md focus:ring-2 focus:ring-primary-container focus:outline-none" placeholder="e.g. Nike" type="text" name="deskripsi" />
                                        <label class="font-label-md text-on-surface-variant">Image Product</label>

                                        <input class="w-full p-md border border-outline-variant rounded-lg font-body-md focus:ring-2 focus:ring-primary-container focus:outline-none" placeholder="e.g. Nike" type="file" name="image_product" />

                                        <label class="font-label-md text-on-surface-variant">Stock</label>
                                        <input class="w-full p-md border border-outline-variant rounded-lg font-body-md focus:ring-2 focus:ring-primary-container focus:outline-none" placeholder="e.g. Nike" type="text" name="stok" />
                                        <label class="font-label-md text-on-surface-variant">Category</label>
                                        <select class="w-full p-md border border-outline-variant rounded-lg font-body-md focus:ring-2 focus:ring-primary-container focus:outline-none" name="id_category" id="">
                                            <?php
                                            $dataCategory = showDataCategory($conn);

                                            while ($row = $dataCategory->fetch_assoc()) {
                                            ?>

                                                <option value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>

                                            <?php }


                                            ?>
                                        </select>

                                </div>

                            </div>
                            <div class="flex gap-3 mt-3 hidden md:flex">
                                <a href="index.php" class="px-lg py-3 rounded-xl border border-outline font-label-lg text-on-surface hover:bg-surface-container-high transition-colors">
                                    Cancel
                                </a>
                                <button type="submit" class="px-lg py-3 rounded-xl bg-primary text-on-primary font-label-lg hover:opacity-90 transition-opacity flex items-center gap-2">
                                    <span class="material-symbols-outlined" data-icon="save">save</span>
                                    Save Role
                                </button>

                            </div>
                        </section>

                    </div>

                </div>
                <!-- Footer Actions Mobile -->
                <div class="md:hidden mt-lg space-y-3 pb-xl">
                    <button class="w-full py-4 bg-primary text-on-primary rounded-xl font-label-lg shadow-lg">
                        <span class="material-symbols-outlined" data-icon="save">save</span>
                        Simpan
                    </button>
                    <button class="w-full py-4 bg-white border border-outline text-on-surface rounded-xl font-label-lg">
                        <span class="material-symbols-outlined" data-icon="cancel">cancel</span>
                        Batal
                    </button>
                    </form>
                </div>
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