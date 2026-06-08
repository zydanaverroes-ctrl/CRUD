<?php include './actionAuth.php' ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Register - Warung Averroes</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed": "#131d24",
                        "surface-variant": "#d3e4fe",
                        "secondary-fixed": "#dae4ee",
                        "on-error-container": "#93000a",
                        "surface-container-highest": "#d3e4fe",
                        "primary-fixed": "#d8e2ff",
                        "primary": "#0058bc",
                        "on-error": "#ffffff",
                        "surface": "#f8f9ff",
                        "inverse-surface": "#213145",
                        "tertiary-fixed": "#ffdbcc",
                        "error": "#ba1a1a",
                        "secondary-fixed-dim": "#bec8d1",
                        "on-secondary": "#ffffff",
                        "on-primary": "#ffffff",
                        "error-container": "#ffdad6",
                        "background": "#f8f9ff",
                        "surface-tint": "#005bc1",
                        "on-primary-container": "#fefcff",
                        "surface-container": "#e5eeff",
                        "tertiary": "#9e3d00",
                        "surface-dim": "#cbdbf5",
                        "on-primary-fixed": "#001a41",
                        "surface-container-high": "#dce9ff",
                        "inverse-primary": "#adc6ff",
                        "primary-fixed-dim": "#adc6ff",
                        "on-primary-fixed-variant": "#004493",
                        "secondary": "#566068",
                        "on-background": "#0b1c30",
                        "on-surface-variant": "#414755",
                        "surface-container-low": "#eff4ff",
                        "outline": "#717786",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-container": "#fffbff",
                        "secondary-container": "#dae4ee",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#ffb595",
                        "on-surface": "#0b1c30",
                        "on-secondary-container": "#5c666e",
                        "surface-bright": "#f8f9ff",
                        "primary-container": "#0070eb",
                        "on-tertiary-fixed": "#351000",
                        "tertiary-container": "#c64f00",
                        "on-tertiary-fixed-variant": "#7c2e00",
                        "on-secondary-fixed-variant": "#3e4850",
                        "inverse-on-surface": "#eaf1ff",
                        "outline-variant": "#c1c6d7"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max-width": "1200px",
                        "md": "24px",
                        "xl": "80px",
                        "xs": "4px",
                        "lg": "48px",
                        "sm": "12px",
                        "form-width": "400px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Hanken Grotesk"],
                        "label-md": ["Hanken Grotesk"],
                        "body-md": ["Hanken Grotesk"],
                        "button-text": ["Hanken Grotesk"],
                        "body-sm": ["Hanken Grotesk"],
                        "headline-md": ["Hanken Grotesk"],
                        "headline-lg-mobile": ["Hanken Grotesk"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "label-md": ["14px", { "lineHeight": "1", "letterSpacing": "0.01em", "fontWeight": "500" }],
                        "body-md": ["16px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "button-text": ["16px", { "lineHeight": "1", "fontWeight": "600" }],
                        "body-sm": ["14px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "headline-md": ["20px", { "lineHeight": "1.4", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "1.2", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }
        body { font-family: 'Hanken Grotesk', sans-serif; }
        .ambient-shadow { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
        input:focus {
            box-shadow: 0 0 0 2px rgba(0, 112, 235, 0.2);
            outline: none;
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col">

    <!-- TopNavBar -->
    <header class="bg-surface sticky top-0 z-50">
        <nav class="flex justify-between items-center w-full px-md md:px-xl py-base max-w-container-max-width mx-auto">
            <div class="text-headline-md font-headline-md font-bold text-primary">
                KAWAN KORAN
            </div>
            <div class="hidden md:flex gap-lg items-center">
                <a class="text-secondary hover:text-primary text-label-md font-label-md transition-colors duration-200" href="#">Features</a>
                <a class="text-secondary hover:text-primary text-label-md font-label-md transition-colors duration-200" href="#">Support</a>
            </div>
            <div class="flex items-center gap-md">
                <a href="./login.php" class="text-primary text-label-md font-label-md px-4 py-2 rounded-lg hover:bg-surface-container-low transition-colors">
                    Log In
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content: Split Screen -->
    <main class="flex-grow flex flex-col md:flex-row">

        <!-- Left Side: Visual/Branding -->
        <section class="hidden md:flex md:w-1/2 bg-surface-container items-center justify-center relative overflow-hidden p-xl">
            <div class="relative z-10 max-w-lg text-center md:text-left">
                <div class="mb-lg inline-flex items-center justify-center p-4 bg-primary-container text-on-primary-container rounded-xl">
                    <span class="material-symbols-outlined text-[48px]" style="font-variation-settings: 'FILL' 1;">coffee</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface mb-md">KAWAN KORAN</h1>
                <p class="text-body-md text-on-surface-variant mb-xl leading-relaxed">
                    Solusi modern untuk manajemen warung Anda. Dapatkan kontrol penuh atas inventori, penjualan, dan laporan keuangan. Efisiensi dimulai hari ini.
                </p>
                <div class="flex flex-col gap-sm">
                    <div class="flex items-center gap-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'wght' 600;">check_circle</span>
                        <span class="text-label-md font-label-md">Manajemen Inventori Real-time</span>
                    </div>
                    <div class="flex items-center gap-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'wght' 600;">check_circle</span>
                        <span class="text-label-md font-label-md">Laporan Penjualan Otomatis</span>
                    </div>
                    <div class="flex items-center gap-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'wght' 600;">check_circle</span>
                        <span class="text-label-md font-label-md">Multi-user & Manajemen Staf</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Side: Registration Form -->
        <section class="w-full md:w-1/2 flex items-center justify-center bg-white p-md md:p-xl">
            <div class="w-full max-w-[400px]">

                <!-- Mobile Branding -->
                <div class="md:hidden mb-lg text-center">
                    <span class="text-headline-md font-headline-md font-bold text-primary">KAWAN KORAN</span>
                </div>

                <div class="mb-lg">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Buat Akun</h2>
                    <p class="text-body-sm text-on-surface-variant">Daftarkan akun admin untuk mulai mengelola warung Anda.</p>
                </div>

                <!-- Registration Form -->
                <form class="space-y-base" action="actionAuth.php?aksi=register" method="post">

                    <!-- Nama -->
                    <div class="space-y-xs">
                        <label class="text-label-md font-label-md text-on-surface" for="nama">Full Name</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">person</span>
                            <input class="w-full h-12 pl-[48px] pr-md bg-white border border-outline-variant rounded-lg focus:border-primary transition-all text-body-md"
                                id="nama" name="nama" placeholder="John Doe" type="text" />
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="space-y-xs">
                        <label class="text-label-md font-label-md text-on-surface" for="alamat">Alamat</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">location_on</span>
                            <input class="w-full h-12 pl-[48px] pr-md bg-white border border-outline-variant rounded-lg focus:border-primary transition-all text-body-md"
                                id="alamat" name="alamat" placeholder="Jl. Contoh No. 1, Kota" type="text" />
                        </div>
                    </div>

                    <!-- No HP -->
                    <div class="space-y-xs">
                        <label class="text-label-md font-label-md text-on-surface" for="no_hp">No HP</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">phone</span>
                            <input class="w-full h-12 pl-[48px] pr-md bg-white border border-outline-variant rounded-lg focus:border-primary transition-all text-body-md"
                                id="no_hp" name="no_hp" placeholder="081234567890" type="text" />
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="space-y-xs">
                        <label class="text-label-md font-label-md text-on-surface" for="username">Username</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">alternate_email</span>
                            <input class="w-full h-12 pl-[48px] pr-md bg-white border border-outline-variant rounded-lg focus:border-primary transition-all text-body-md"
                                id="username" name="username" placeholder="johndoe" type="text" />
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="space-y-xs">
                        <label class="text-label-md font-label-md text-on-surface" for="password">Password</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                            <input class="w-full h-12 pl-[48px] pr-md bg-white border border-outline-variant rounded-lg focus:border-primary transition-all text-body-md"
                                id="password" name="password" placeholder="••••••••" type="password" />
                            <button class="absolute right-md top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" type="button">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="flex items-start gap-base py-2">
                        <input class="mt-1 w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" id="terms" type="checkbox" />
                        <label class="text-body-sm text-on-surface-variant" for="terms">
                            Saya setuju dengan <a class="text-primary font-medium hover:underline" href="#">Syarat & Ketentuan</a> dan <a class="text-primary font-medium hover:underline" href="#">Kebijakan Privasi</a> Warung Averroes.
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button class="w-full h-12 bg-primary hover:bg-primary-container text-white font-button-text text-button-text rounded-lg transition-all duration-200 ambient-shadow mt-4 flex items-center justify-center gap-base" type="submit">
                        Buat Akun
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>

                </form>

                <!-- Footer Link -->
                <p class="mt-lg text-center text-body-sm font-body-sm text-secondary">
                    Sudah punya akun? <a class="text-primary font-bold hover:underline" href="./login.php">Log In</a>
                </p>

            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-background">
        <div class="flex flex-col md:flex-row justify-between items-center w-full px-md md:px-xl py-lg max-w-container-max-width mx-auto gap-base">
            <div class="text-label-md font-label-md font-bold text-on-background">KAWAN KORAN</div>
            <div class="flex gap-md">
                <a class="text-secondary hover:text-primary text-body-sm font-body-sm transition-colors" href="#">Privacy Policy</a>
                <a class="text-secondary hover:text-primary text-body-sm font-body-sm transition-colors" href="#">Terms of Service</a>
                <a class="text-secondary hover:text-primary text-body-sm font-body-sm transition-colors" href="#">Support</a>
            </div>
            <div class="text-secondary text-body-sm font-body-sm">© 2024 KAWAN KORAN. All rights reserved.</div>
        </div>
    </footer>

    <script>
        // Icon focus highlight
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('.material-symbols-outlined')?.classList.add('text-primary');
            });
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('.material-symbols-outlined')?.classList.remove('text-primary');
            });
        });

        // Toggle password visibility
        const toggleBtn = document.querySelector('button[type="button"]');
        const passInput = document.getElementById('password');
        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', () => {
                const isPass = passInput.type === 'password';
                passInput.type = isPass ? 'text' : 'password';
                toggleBtn.querySelector('span').innerText = isPass ? 'visibility_off' : 'visibility';
            });
        }
    </script>

</body>
</html>