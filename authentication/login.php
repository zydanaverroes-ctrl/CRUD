<?php include './actionAuth.php' ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login | Warung Averroes POS</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error": "#ba1a1a",
                        "on-secondary-container": "#5c666e",
                        "outline": "#717786",
                        "on-tertiary": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "on-secondary": "#ffffff",
                        "inverse-on-surface": "#eaf1ff",
                        "secondary-fixed-dim": "#bec8d1",
                        "on-tertiary-container": "#fffbff",
                        "error-container": "#ffdad6",
                        "outline-variant": "#c1c6d7",
                        "on-surface-variant": "#414755",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#fefcff",
                        "tertiary-container": "#c64f00",
                        "on-surface": "#0b1c30",
                        "tertiary-fixed-dim": "#ffb595",
                        "surface-container": "#e5eeff",
                        "inverse-primary": "#adc6ff",
                        "surface-container-highest": "#d3e4fe",
                        "on-error-container": "#93000a",
                        "surface-tint": "#005bc1",
                        "primary-container": "#0070eb",
                        "primary-fixed-dim": "#adc6ff",
                        "on-tertiary-fixed": "#351000",
                        "on-error": "#ffffff",
                        "primary-fixed": "#d8e2ff",
                        "secondary-fixed": "#dae4ee",
                        "on-tertiary-fixed-variant": "#7c2e00",
                        "on-primary": "#ffffff",
                        "secondary-container": "#dae4ee",
                        "secondary": "#566068",
                        "background": "#f8f9ff",
                        "tertiary-fixed": "#ffdbcc",
                        "on-background": "#0b1c30",
                        "surface-bright": "#f8f9ff",
                        "surface-dim": "#cbdbf5",
                        "primary": "#0058bc",
                        "surface-container-high": "#dce9ff",
                        "inverse-surface": "#213145",
                        "tertiary": "#9e3d00",
                        "on-primary-fixed": "#001a41",
                        "surface": "#f8f9ff",
                        "on-secondary-fixed-variant": "#3e4850",
                        "on-primary-fixed-variant": "#004493",
                        "on-secondary-fixed": "#131d24"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "base": "8px",
                        "form-width": "400px",
                        "xs": "4px",
                        "md": "24px",
                        "container-max-width": "1200px",
                        "sm": "12px",
                        "xl": "80px",
                        "lg": "48px"
                    },
                    "fontFamily": {
                        "body-sm": ["Hanken Grotesk"],
                        "headline-md": ["Hanken Grotesk"],
                        "headline-lg-mobile": ["Hanken Grotesk"],
                        "headline-lg": ["Hanken Grotesk"],
                        "button-text": ["Hanken Grotesk"],
                        "body-md": ["Hanken Grotesk"],
                        "label-md": ["Hanken Grotesk"]
                    },
                    "fontSize": {
                        "body-sm": ["14px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "headline-md": ["20px", { "lineHeight": "1.4", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "1.2", "fontWeight": "600" }],
                        "headline-lg": ["32px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "button-text": ["16px", { "lineHeight": "1", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "label-md": ["14px", { "lineHeight": "1", "letterSpacing": "0.01em", "fontWeight": "500" }]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Hanken Grotesk', sans-serif; }
        .form-shadow { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
        input:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 122, 255, 0.2);
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md selection:bg-primary-fixed-dim selection:text-on-primary-fixed min-h-screen flex flex-col">

    <!-- TopNavBar -->
    <header class="bg-surface sticky top-0 z-50">
        <nav class="flex justify-between items-center w-full px-md md:px-xl py-base max-w-container-max-width mx-auto">
            <div class="flex items-center gap-xl">
                <a class="text-headline-md font-headline-md font-bold text-primary" href="#">KAWAN KORAN</a>
                <div class="hidden md:flex items-center gap-lg">
                    <a class="text-secondary hover:text-primary transition-colors duration-200 text-label-md font-label-md" href="#">Features</a>
                    <a class="text-secondary hover:text-primary transition-colors duration-200 text-label-md font-label-md" href="#">Support</a>
                </div>
            </div>
            <div class="flex items-center gap-md">
                <a href="./register.php" class="text-primary text-label-md font-label-md px-md py-xs rounded-lg hover:bg-surface-container-low transition-colors duration-200">
                    Create Account
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content: Login Split Screen -->
    <main class="flex-grow flex items-stretch overflow-hidden">

        <!-- Left Side: Visual Anchor -->
        <section class="hidden lg:flex flex-1 relative bg-surface-container-low items-center justify-center p-xl">
            <div class="relative z-10 max-w-lg text-center">
                <div class="mb-lg inline-flex p-md rounded-full bg-primary/10">
                    <span class="material-symbols-outlined text-primary text-[48px]" style="font-variation-settings: 'wght' 300;">coffee</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface mb-md">KAWAN KORAN</h1>
                <p class="font-body-md text-body-md text-secondary leading-relaxed">
                    Solusi modern untuk manajemen warung Anda. Dapatkan kontrol penuh atas inventori, penjualan, dan laporan keuangan. Efisiensi dimulai hari ini.
                </p>
                <!-- Floating Card -->
                <div class="mt-lg p-base bg-white/80 backdrop-blur-md rounded-xl border border-white/40 shadow-xl inline-block">
                    <div class="flex items-center gap-md text-left">
                        <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-[20px]">verified_user</span>
                        </div>
                        <div>
                            <p class="text-label-md font-label-md text-on-surface">Sistem Aman & Terpercaya</p>
                            <p class="text-body-sm font-body-sm text-secondary">Enkripsi aktif & terverifikasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Side: Login Form -->
        <section class="flex-1 bg-white flex flex-col justify-center items-center px-md py-xl">
            <div class="w-full max-w-form-width">

                <!-- Mobile Branding -->
                <div class="lg:hidden mb-lg text-center">
                    <span class="text-headline-md font-headline-md font-bold text-primary">KAWAN KORAN</span>
                </div>

                <div class="mb-lg">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Sign In</h2>
                    <p class="font-body-md text-body-md text-secondary">Masukkan kredensial untuk mengakses POS terminal.</p>
                </div>

                <!-- Login Form -->
                <form action="actionAuth.php?aksi=login" class="space-y-md" id="loginForm" method="post">

                    <!-- Username Field -->
                    <div class="space-y-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="username">Email or Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-outline text-[20px]">mail</span>
                            </div>
                            <input class="w-full h-[48px] pl-[48px] pr-md bg-white border border-outline-variant rounded-lg font-body-md text-on-surface placeholder:text-outline/50 transition-all focus:border-primary"
                                id="username" name="username" placeholder="john_doe" type="text" />
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-xs">
                        <div class="flex justify-between items-center">
                            <label class="font-label-md text-label-md text-on-surface" for="password">Password</label>
                            <a class="text-label-md font-label-md text-primary hover:underline" href="#">Forgot Password?</a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-outline text-[20px]">lock</span>
                            </div>
                            <input class="w-full h-[48px] pl-[48px] pr-md bg-white border border-outline-variant rounded-lg font-body-md text-on-surface placeholder:text-outline/50 transition-all focus:border-primary"
                                id="password" name="password" placeholder="••••••••" type="password" />
                            <button class="absolute inset-y-0 right-0 pr-md flex items-center text-outline hover:text-on-surface" onclick="togglePassword()" type="button">
                                <span class="material-symbols-outlined text-[20px]" id="passwordIcon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center gap-base">
                        <input class="w-4 h-4 rounded-[4px] border-outline-variant text-primary focus:ring-primary/20" id="remember" name="remember" type="checkbox" />
                        <label class="font-body-sm text-body-sm text-secondary select-none cursor-pointer" for="remember">Remember me</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full h-[48px] bg-primary text-white rounded-lg flex items-center justify-center gap-base">
                        Sign In
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>

                <!-- Footer Link -->
                <p class="mt-lg text-center text-body-sm font-body-sm text-secondary">
                    Don't have an account? <a class="text-primary font-bold hover:underline" href="./register.php">Register Store</a>
                </p>

            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-background border-t border-outline-variant/10">
        <div class="flex flex-col md:flex-row justify-between items-center w-full px-md md:px-xl py-lg max-w-container-max-width mx-auto gap-base">
            <div class="flex items-center gap-md">
                <span class="text-label-md font-label-md font-bold text-on-background">Warung Averroes</span>
                <span class="text-body-sm font-body-sm text-secondary">© 2024 All rights reserved.</span>
            </div>
            <div class="flex items-center gap-lg">
                <a class="text-secondary hover:text-primary transition-colors text-body-sm font-body-sm" href="#">Privacy Policy</a>
                <a class="text-secondary hover:text-primary transition-colors text-body-sm font-body-sm" href="#">Terms of Service</a>
                <a class="text-secondary hover:text-primary transition-colors text-body-sm font-body-sm" href="#">Support</a>
            </div>
        </div>
    </footer>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.innerText = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                passwordIcon.innerText = 'visibility';
            }
        }

        const loginBtn = document.querySelector('button[type="submit"]');
        loginBtn.addEventListener('click', function() {
            if (!document.getElementById('username').value || !document.getElementById('password').value) {
                this.classList.add('bg-error');
                setTimeout(() => this.classList.remove('bg-error'), 500);
            }
        });
    </script>

</body>
</html>