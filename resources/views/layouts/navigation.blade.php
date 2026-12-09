<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo dan Menu Navigasi --}}
            <div class="flex items-center">
                <a href="{{ url('/') }}"
                class="text-xl font-bold text-gray-700">
                    Laravel
                </a>

                <div class="hidden sm:flex sm:ms-10 sm:space-x-8">
                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link
                        :href="route('mahasiswa.index')"
                        :active="request()->routeIs('mahasiswa.*')">
                        Mahasiswa
                    </x-nav-link>

                    <x-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.*')">
                        Product
                    </x-nav-link>
                </div>
            </div>

            {{-- Nama User, Role, dan Logout --}}
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <span>
                        {{ in_array(strtolower(Auth::user()->role), ['user', 'guest'])
                            ? 'Guest'
                            : Auth::user()->name
                        }}

                        &nbsp;

                        <strong>
                            {{ in_array(strtolower(Auth::user()->role), ['user', 'guest'])
                                ? 'GUEST'
                                : strtoupper(Auth::user()->role)
                            }}
                        </strong>
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            class="text-red-600"
                            type="submit">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">
                        Login Admin
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>
