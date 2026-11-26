<nav class="main-header" aria-label="Global">
    <div class="main-header-container !px-[0.85rem]">
        <div class="header-content-left">
            <div class="header-element">
                <div class="horizontal-logo">
                    <a href="{{ route('dashboard') }}" class="header-logo flex items-center gap-2">
                        <span class="font-bold text-primary text-base">PharmaCare</span>
                    </a>
                </div>
            </div>

            <div class="header-element !items-center">
                <a aria-label="Hide Sidebar"
                    class="inline-flex items-center sidemenu-toggle animated-arrow header-link hor-toggle horizontal-navtoggle"
                    href="javascript:void(0);"><i class="header-icon fe fe-align-left"></i></a>
                <form method="GET" action="{{ route('medicines.index') }}" class="hidden main-header-center lg:block">
                    <input name="search" value="{{ request('search') }}"
                        class="form-control placeholder:!text-headerprimecolor placeholder:opacity-70 placeholder:font-thin placeholder:text-sm"
                        placeholder="Search medicine or generic name..." type="search">
                    <button type="submit" class="btn"><i class="fa fa-search hidden md:block opacity-[0.5]"></i></button>
                </form>
            </div>
        </div>

        <div class="header-content-right">
            <!-- Quick POS Shortcut -->
            <div class="header-element hidden sm:flex !items-center px-2">
                <a href="{{ route('sales.create') }}" class="ti-btn ti-btn-sm ti-btn-primary-full !mb-0">
                    <i class="ri-shopping-cart-2-line me-1"></i> New Sale
                </a>
            </div>

            <!-- Light and dark theme -->
            <div class="header-element header-theme-mode hidden !items-center sm:block !py-[1rem] !px-[0.65rem]">
                <a aria-label="Dark mode"
                    class="flex items-center justify-center flex-shrink-0 gap-2 text-xs font-medium transition-all rounded-full hs-dark-mode-active:hidden hs-dark-mode group"
                    href="javascript:;" data-hs-theme-click-value="dark">
                    <i class="ri-moon-line header-link-icon text-[1.25rem]"></i>
                </a>
                <a aria-label="Light mode"
                    class="items-center justify-center flex-shrink-0 hidden gap-2 text-xs font-medium transition-all rounded-full hs-dark-mode-active:flex hs-dark-mode group"
                    href="javascript:;" data-hs-theme-click-value="light">
                    <i class="ri-sun-line header-link-icon text-[1.25rem]"></i>
                </a>
            </div>

            <!-- Fullscreen -->
            <div class="header-element header-fullscreen py-[1rem] md:px-[0.65rem] px-2">
                <a aria-label="Fullscreen" onclick="openFullscreen();" href="javascript:void(0);"
                    class="inline-flex flex-shrink-0 justify-center items-center gap-2 !rounded-full font-medium">
                    <i class="bx bx-fullscreen full-screen-open header-link-icon"></i>
                    <i class="hidden bx bx-exit-fullscreen full-screen-close header-link-icon"></i>
                </a>
            </div>

            <!-- Header Profile -->
            <div class="header-element md:!px-[0.5rem] px-2 hs-dropdown profile-dropdown !items-center ti-dropdown [--placement:bottom-left]">
                <button id="dropdown-profile" type="button"
                    class="hs-dropdown-toggle ti-dropdown-toggle !gap-2 !p-0 flex items-center me-0 !rounded-full !shadow-none text-xs align-middle !border-0 !shadow-transparent">
                    <span class="avatar avatar-sm avatar-rounded bg-primary text-white font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </span>
                    <div class="hidden md:block text-start ms-1">
                        <p class="mb-0 text-xs font-semibold text-defaulttextcolor leading-none">{{ Auth::user()->name }}</p>
                        <span class="text-[0.68rem] text-textmuted capitalize">{{ Auth::user()->role }}</span>
                    </div>
                </button>
                <div class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu bg-white !border-0 border-defaultborder hidden !m-0"
                    aria-labelledby="dropdown-profile">
                    <ul class="pt-0 dropdown-menu header-profile-dropdown dropdown-menu-end main-profile-menu">
                        <li>
                            <div class="text-white main-header-profile bg-primary menu-header-content">
                                <div class="my-auto">
                                    <h6 class="mb-0 leading-none text-white">{{ Auth::user()->name }}</h6>
                                    <span class="text-[.6875rem] opacity-[0.8] leading-none">{{ Auth::user()->email }} ({{ ucfirst(Auth::user()->role) }})</span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a class="flex dropdown-item text-defaulttextcolor" href="{{ route('profile.edit') }}">
                                <i class="bx bx-user-circle text-[1.125rem] me-2 opacity-[0.7]"></i>Profile Settings
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item text-defaulttextcolor !rounded-bl-md !rounded-br-md flex"
                                    href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="bx bx-log-out text-[1.125rem] me-2 opacity-[0.7]"></i>Sign Out
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Switcher Icon -->
            <div class="header-element px-[0.48rem]">
                <button aria-label="Theme Switcher" type="button"
                    class="inline-flex items-center justify-center flex-shrink-0 gap-2 text-xs font-medium align-middle transition-all rounded-full hs-dropdown-toggle switcher-icon"
                    data-hs-overlay="#hs-overlay-switcher">
                    <i class="ri-settings-3-line header-link-icon text-[1.2rem]"></i>
                </button>
            </div>
        </div>
    </div>
</nav>
