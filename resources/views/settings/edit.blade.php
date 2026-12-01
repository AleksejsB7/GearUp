<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">
    <x-navbar />
    <div class="max-w-2xl mx-auto px-4 py-10">
        <a href="{{ route('listings.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Atpakaļ uz sludinājumiem</a>

        <h1 class="text-3xl font-bold mt-4 mb-8">Settings</h1>

        <section>
            <h2 class="text-xl font-semibold mb-4">Mani dati</h2>

            <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Vārds</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-pasts</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-6 py-2 text-sm rounded bg-gray-900 text-white hover:bg-gray-700">Saglabāt</button>
                    @if (session('status') === 'settings-updated')
                        <p class="text-sm text-gray-600">Saglabāts</p>
                    @endif
                </div>
            </form>
        </section>

        <section class="mt-10 border-t border-gray-200 pt-8">
            <h2 class="text-xl font-semibold mb-4">Mainīt paroli</h2>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Esošā parole</label>
                    <input type="password" name="current_password" id="current_password" autocomplete="current-password" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @if ($errors->updatePassword->first('current_password')) <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p> @endif
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Jaunā parole</label>
                    <input type="password" name="password" id="password" autocomplete="new-password" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @if ($errors->updatePassword->first('password')) <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('password') }}</p> @endif
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Jaunā parole vēlreiz</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @if ($errors->updatePassword->first('password_confirmation')) <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p> @endif
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-6 py-2 text-sm rounded bg-gray-900 text-white hover:bg-gray-700">Saglabāt</button>
                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-gray-600">Parole nomainīta</p>
                    @endif
                </div>
            </form>
        </section>
    </div>
</body>
</html>
