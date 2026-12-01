    <nav class="bg-gray-900 text-white sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <span class="text-lg font-bold">GearUp</span>
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-sm hover:underline">Pieteikties</a>
                    <a href="{{ route('register') }}" class="text-sm hover:underline">Reģistrēties</a>
                @endguest
                @auth
                    @php
                        $unreadNotificationCount = auth()->user()->unreadNotifications->count();
                        $navbarNotifications = auth()->user()->notifications()->latest()->limit(10)->get();
                        $carAlerts = auth()->user()->carAlerts()->latest()->get();
                        $panelOpen = $errors->any() || session('alert_status');
                    @endphp
                    <div x-data="{ open: {{ $panelOpen ? 'true' : 'false' }}, tab: 'inbox' }" @click.outside="open = false" class="relative">
                        <button type="button" @click="open = !open" class="text-sm hover:underline flex items-center gap-2">
                            <span>Paziņojumi</span>
                            @if ($unreadNotificationCount > 0)
                                <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-red-600 text-white text-xs">{{ $unreadNotificationCount }}</span>
                            @endif
                        </button>

                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-80 sm:w-96 bg-white text-gray-900 rounded-lg shadow-lg border border-gray-200 p-4 max-h-[80vh] overflow-y-auto z-50">
                            <div class="flex gap-2 mb-4">
                                <button type="button" @click="tab = 'inbox'" :class="tab === 'inbox' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700'" class="px-3 py-1.5 text-sm rounded">Iesūtne</button>
                                <button type="button" @click="tab = 'alert'" :class="tab === 'alert' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700'" class="px-3 py-1.5 text-sm rounded">Jauns paziņojums</button>
                            </div>

                            <div x-show="tab === 'inbox'">
                                <form method="POST" action="{{ route('notifications.read-all') }}" class="mb-3">
                                    @csrf
                                    <button type="submit" class="text-sm text-gray-700 hover:underline">Atzīmēt visus kā izlasītus</button>
                                </form>

                                <div class="space-y-2">
                                    @forelse ($navbarNotifications as $notification)
                                        @php($data = $notification->data)
                                        <a href="{{ route('notifications.open', $notification->id) }}" class="block border border-gray-200 rounded p-3 hover:bg-gray-50 {{ $notification->read_at ? '' : 'font-semibold' }}">
                                            <div>{{ $data['make'] ?? '' }} {{ $data['model'] ?? '' }} {{ $data['year'] ?? '' }}</div>
                                            <div class="text-sm text-gray-600">€{{ $data['price'] ?? '' }}</div>
                                            <div class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                                        </a>
                                    @empty
                                        <p class="text-sm text-gray-500">Nav jaunu paziņojumu</p>
                                    @endforelse
                                </div>
                            </div>

                            <div x-show="tab === 'alert'">
                                @if (session('alert_status'))
                                    <p class="mb-3 text-sm text-green-700">{{ session('alert_status') }}</p>
                                @endif

                                <form method="POST" action="{{ route('alerts.store') }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Marka</label>
                                        <input type="text" name="make" value="{{ old('make') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                        @error('make')
                                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Modelis</label>
                                        <input type="text" name="model" value="{{ old('model') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                        @error('model')
                                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Gads no</label>
                                            <input type="number" name="year_from" value="{{ old('year_from') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                            @error('year_from')
                                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Gads līdz</label>
                                            <input type="number" name="year_to" value="{{ old('year_to') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                            @error('year_to')
                                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Cena no (€)</label>
                                            <input type="number" step="0.01" name="price_from" value="{{ old('price_from') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                            @error('price_from')
                                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Cena līdz (€)</label>
                                            <input type="number" step="0.01" name="price_to" value="{{ old('price_to') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                            @error('price_to')
                                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <button type="submit" class="w-full bg-gray-900 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">Saglabāt paziņojumu</button>
                                </form>

                                <div class="mt-4 space-y-2">
                                    @forelse ($carAlerts as $alert)
                                        <div class="border border-gray-200 rounded p-3 flex items-start justify-between gap-2">
                                            <div class="text-sm text-gray-700">
                                                {{ $alert->make }} {{ $alert->model }}
                                                @if ($alert->year_from || $alert->year_to)
                                                    , {{ $alert->year_from ?? '...' }}–{{ $alert->year_to ?? '...' }}
                                                @endif
                                                @if ($alert->price_from || $alert->price_to)
                                                    , €{{ $alert->price_from ?? '0' }}–€{{ $alert->price_to ?? '...' }}
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('alerts.destroy', $alert) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-600 hover:underline">Dzēst</button>
                                            </form>
                                        </div>
                                    @empty
                                        <p class="text-sm text-gray-500">Nav saglabātu paziņojumu</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('profile.show', Auth::user()) }}" class="text-sm hover:underline">{{ Auth::user()->name }}</a>
                    <a href="{{ route('my-listings') }}" class="text-sm hover:underline">Mani sludinājumi</a>
                    <a href="{{ route('saved') }}" class="text-sm hover:underline">Saglabātie</a>
                    <a href="{{ route('settings.edit') }}" class="text-sm hover:underline">Iestatījumi</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm hover:underline">Iziet</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>
