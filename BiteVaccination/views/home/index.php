<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="base-url" content="<?php echo BASE_URL; ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Bite Center Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900 overflow-x-hidden">
    <header class="bg-gradient-to-r from-blue-700 via-sky-600 to-cyan-500 text-white">
        <div class="max-w-7xl mx-auto px-4 py-6 flex items-center justify-between gap-6">
            <a href="<?php echo BASE_URL; ?>" class="flex items-center gap-3 font-semibold text-2xl">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/20 text-white text-lg">
                    <i class="fas fa-paw"></i>
                </span>
                BiteCare System
            </a>
            <nav class="hidden md:flex items-center gap-8 text-base tracking-wide">
                <a href="#features" class="hover:text-cyan-200">Features</a>
                <a href="#about" class="hover:text-cyan-200">About</a>
                <a href="#statistics" class="hover:text-cyan-200">Statistics</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="<?php echo BASE_URL; ?>auth/login" class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="<?php echo BASE_URL; ?>auth/register" class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 transition">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.32), rgba(0,0,0,0.32)), url('<?php echo BASE_URL; ?>image/animal.webp');">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/35 via-slate-950/25 to-slate-950/35"></div>
            <div class="relative max-w-7xl mx-auto px-4 py-24 lg:py-32">
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                    <div class="space-y-6 text-white">
                        <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Animal Bite Center Management</p>
                        <h1 class="text-4xl sm:text-5xl xl:text-6xl font-extrabold leading-tight">
                            Animal Bite Center Management<br class="hidden md:block"> <span class="text-yellow-300">and Scheduling System</span>
                        </h1>
                        <p class="max-w-2xl text-lg text-slate-100 leading-relaxed">
                            A digital healthcare solution for efficient patient management, vaccination scheduling, and treatment monitoring.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="<?php echo BASE_URL; ?>auth/register" class="inline-flex items-center gap-2 bg-yellow-400 text-slate-900 font-semibold px-6 py-3 rounded-full shadow-lg shadow-slate-900/10 hover:bg-yellow-300 transition">
                                <i class="fas fa-rocket"></i> Get Started
                            </a>
                            <a href="<?php echo BASE_URL; ?>auth/login" class="inline-flex items-center gap-2 border border-white/20 px-6 py-3 rounded-full text-white hover:bg-white/10 transition">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        <div class="w-full max-w-xl rounded-[2rem] border border-white/10 bg-white/10 p-8 backdrop-blur-xl shadow-2xl shadow-slate-950/10">
                            <div class="grid gap-4">
                                <div class="rounded-3xl bg-slate-950/80 p-6 text-white">
                                    <h2 class="text-xl font-semibold">Secure access for staff and patients</h2>
                                    <p class="mt-2 text-slate-200">Log in to manage appointments, vaccination records, and patient data.</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="rounded-3xl bg-white/90 p-5">
                                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Patients</p>
                                        <p class="mt-2 font-semibold text-lg">Track vaccinations</p>
                                    </div>
                                    <div class="rounded-3xl bg-white/90 p-5">
                                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Staff</p>
                                        <p class="mt-2 font-semibold text-lg">Manage schedules</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="max-w-7xl mx-auto px-4 py-20">
            <div class="text-center mb-12">
                <p class="text-sm text-slate-500 uppercase tracking-[0.35em]">Features</p>
                <h2 class="text-3xl font-bold text-slate-900 mt-3">What the system helps you do</h2>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
                    <h3 class="text-xl font-semibold mb-3">Patient Management</h3>
                    <p class="text-slate-600">Store records, monitor treatment progress, and search patient history quickly.</p>
                </div>
                <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
                    <h3 class="text-xl font-semibold mb-3">Appointment Scheduling</h3>
                    <p class="text-slate-600">Create appointments, manage bite follow-ups, and keep vaccination timelines on track.</p>
                </div>
                <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
                    <h3 class="text-xl font-semibold mb-3">Vaccination Tracking</h3>
                    <p class="text-slate-600">Track vaccination status and follow-up doses for every patient.</p>
                </div>
            </div>
        </section>

        <section id="about" class="bg-slate-950 text-white py-20">
            <div class="max-w-5xl mx-auto px-4 text-center">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-300">About Animal Bite Management</p>
                <h2 class="mt-4 text-3xl md:text-4xl font-bold">Prevent infection with organized care</h2>
                <p class="mt-6 text-slate-300 leading-relaxed text-lg">Rabies is a preventable viral disease that affects the central nervous system. Proper bite management and timely vaccination are crucial for saving lives.</p>
            </div>
        </section>

        <section id="statistics" class="max-w-7xl mx-auto px-4 py-20">
            <div class="text-center mb-12">
                <p class="text-sm text-slate-500 uppercase tracking-[0.35em]">Statistics</p>
                <h2 class="text-3xl font-bold text-slate-900 mt-3">Trusted by healthcare teams</h2>
            </div>
            <div class="grid gap-6 md:grid-cols-4">
                <div class="rounded-3xl bg-white p-8 shadow-sm text-center">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Registered Patients</p>
                    <p data-target="1250" class="mt-6 text-4xl font-bold text-slate-900">0</p>
                </div>
                <div class="rounded-3xl bg-white p-8 shadow-sm text-center">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Vaccinations</p>
                    <p data-target="3750" class="mt-6 text-4xl font-bold text-slate-900">0</p>
                </div>
                <div class="rounded-3xl bg-white p-8 shadow-sm text-center">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Appointments</p>
                    <p data-target="850" class="mt-6 text-4xl font-bold text-slate-900">0</p>
                </div>
                <div class="rounded-3xl bg-white p-8 shadow-sm text-center">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Active Staff</p>
                    <p data-target="45" class="mt-6 text-4xl font-bold text-slate-900">0</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-400 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm">
            &copy; 2024 BiteCare System. All rights reserved.
        </div>
    </footer>

    <script>window.BASE_URL = "<?php echo BASE_URL; ?>";</script>
    <script src="<?php echo BASE_URL; ?>js/script.js"></script>
</body>
</html>
