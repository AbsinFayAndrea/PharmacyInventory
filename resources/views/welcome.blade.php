<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PharmaCare | Pharmacy Inventory &amp; POS System</title>
    <link rel="shortcut icon" href="{{ asset('backend/assets/images/brand-logos/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
</head>
<body class="bg-bodybg min-h-screen p-4 sm:p-8">
    <main class="mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-6xl items-center">
        <div class="box w-full">
            <div class="box-body p-6 sm:p-8 lg:p-10">

                <header class="flex flex-col gap-5 border-b border-defaultborder pb-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <span class="avatar avatar-lg flex items-center justify-center rounded-lg bg-primary text-white">
                            <i class="ri-capsule-line text-2xl"></i>
                        </span>

                        <div>
                            <h1 class="mb-1 text-xl font-bold text-defaulttextcolor sm:text-2xl">
                                PharmaCare Inventory &amp; POS
                            </h1>
                            <p class="mb-0 text-sm text-textmuted">
                                CS06: Object-Oriented Programming — Group 14 Final Project
                            </p>
                        </div>
                    </div>

                    <nav class="flex gap-3" aria-label="Account">
                        <a href="{{ route('login') }}" class="ti-btn ti-btn-primary-full !mb-0 px-6 text-white">
                            Log In
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ti-btn ti-btn-light !mb-0 px-6">
                                Register
                            </a>
                        @endif
                    </nav>
                </header>

                <section class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="rounded-lg border border-defaultborder bg-light p-6">
                        <h2 class="mb-4 text-base font-semibold text-defaulttextcolor">
                            Key System Modules
                        </h2>

                        <ul class="mb-0 list-disc space-y-3 ps-5 text-sm text-textmuted">
                            <li>User management and role-based access for admins and pharmacists</li>
                            <li>Medicine and supplier records with prescription flags</li>
                            <li>Batch stock control with automatic FEFO allocation</li>
                            <li>POS transactions, discounts, payments, and cancellations</li>
                            <li>Sales, expiry, and low-stock reports with an audit trail</li>
                        </ul>
                    </div>

                    <div class="rounded-lg border border-defaultborder bg-light p-6">
                        <h2 class="mb-4 text-base font-semibold text-defaulttextcolor">
                            Seeded Demo Accounts
                        </h2>

                        <div class="space-y-5 text-sm text-textmuted">
                            <div>
                                <p class="mb-1 font-semibold text-defaulttextcolor">Admin</p>
                                <p class="mb-1">Email: <code>admin@pharmacy.local</code></p>
                                <p class="mb-0">Password: <code>password</code></p>
                            </div>

                            <div>
                                <p class="mb-1 font-semibold text-defaulttextcolor">Pharmacist / Cashier</p>
                                <p class="mb-1">Email: <code>pharmacist@pharmacy.local</code></p>
                                <p class="mb-0">Password: <code>password</code></p>
                            </div>
                        </div>
                    </div>
                </section>

                <footer class="mt-8 border-t border-defaultborder pt-5 text-center text-sm text-textmuted">
                    Built with Laravel, Blade, Tailwind CSS, and Pest automated tests.
                </footer>
            </div>
        </div>
    </main>
</body>
</html>