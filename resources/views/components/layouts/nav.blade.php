    {{-- NAVBAR mobile only --}}
    <x-nav class="border-b bg-base-100 shadow-md" sticky>
        {{-- الشعار أو اسم الموقع --}}
        <x-slot:brand>
            <div class="flex items-center gap-2">
                <x-icon name="o-globe-alt" class="w-6 h-6" />
                <span class="font-bold text-lg">Blogs</span>
            </div>
        </x-slot:brand>

        {{-- أزرار الجانب الأيمن (إجراءات) --}}
        <x-slot:actions>
            {{-- أيقونة الوضع الداكن/الفاتح --}}
            <x-theme-toggle class="me-2" />

            {{-- زر التسجيل --}}
            @yield('nav-btn')
            @guest
                @if (request()->is('login*'))
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary rounded me-2">
                        Register
                    </a>
                @elseif (request()->is('register*'))
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded mx-1">
                        Login
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded mx-1">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary rounded me-2">
                        Register
                    </a>
                @endif
            @endguest
            {{-- زر القائمة الجانبية في الشاشات الصغيرة --}}
            <label for="main-drawer" class="lg:hidden cursor-pointer">
                <x-icon name="o-bars-3" class="w-6 h-6" />
            </label>
        </x-slot:actions>
    </x-nav>
