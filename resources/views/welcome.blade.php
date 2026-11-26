<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PharmaCare | Pharmacy Inventory & POS System</title>
    <link rel="shortcut icon" href="{{ asset('backend/assets/images/brand-logos/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
</head>
<body class="bg-bodybg min-h-screen flex items-center justify-center p-6">
    <div class="max-w-3xl w-full">
        <div class="box">
            <div class="box-body p-8">
                <div class="flex items-center justify-between flex-wrap gap-4 border-b border-defaultborder pb-5 mb-6">
                    <div class="flex items-center gap-3">
                        <span class="avatar avatar-lg bg-primary text-white rounded-md flex items-center justify-center">
                            <i class="ri-capsule-line text-2xl"></i>
                        </span>
                        <div>
                            <h1 class="text-xl font-bold text-defaulttextcolor mb-0">PharmaCare Inventory &amp; POS</h1>
                            <p class="text-xs text-textmuted mb-0">CS06: Object-Oriented Programming &mdash; Group 14 Final Project</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="ti-btn ti-btn-primary-full text-white !mb-0">Log In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ti-btn ti-btn-light !mb-0">Register</a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-4 mb-6">
                    <div class="col-span-12 md:col-span-6">
                        <div class="p-4 rounded-md bg-light border border-defaultborder">
                            <h6 class="font-semibold text-sm mb-2 text-defaulttextcolor">Key System Modules</h6>
                            <ul class="text-xs text-textmuted space-y-1 list-disc ps-4 mb-0">
                                <li>User Management &amp; Role-Based Access (Admin / Pharmacist)</li>
                                <li>Medicines &amp; Suppliers Master Data with Prescription Flag</li>
                                <li>Batch Stock Control with Automatic FEFO Allocation</li>
                                <li>POS Transactions, Discounts, Payments &amp; Cancellations</li>
                                <li>Sales &amp; Expiry/Low-Stock Reports + Audit Trail</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <div class="p-4 rounded-md bg-light border border-defaultborder">
                            <h6 class="font-semibold text-sm mb-2 text-defaulttextcolor">Seeded Demo Accounts</h6>
                            <div class="text-xs text-textmuted space-y-2">
                                <div>
                                    <span class="font-semibold text-defaulttextcolor">Admin:</span> <code>admin@pharmacy.local</code><br>
                                    <span>Password: <code>password</code></span>
                                </div>
                                <div>
                                    <span class="font-semibold text-defaulttextcolor">Pharmacist / Cashier:</span> <code>pharmacist@pharmacy.local</code><br>
                                    <span>Password: <code>password</code></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center text-xs text-textmuted">
                    Built with Laravel MVC, Blade, Tailwind CSS (Valex UI), and Pest automated business-rule tests.
                </div>
            </div>
        </div>
    </div>
</body>
</html>
