<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $listing->make }} {{ $listing->model }} — līdzīgi sludinājumi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">
    <x-navbar />
    <div class="max-w-5xl mx-auto px-4 py-10">
        <a href="{{ route('listings.show', $listing) }}" class="text-sm text-gray-600 hover:underline">&larr; Atpakaļ uz sludinājumu</a>

        <h1 class="text-2xl font-bold mt-4">Līdzīgi sludinājumi</h1>
        <p class="mt-2 text-gray-600">{{ $listing->make }} {{ $listing->model }}, gads no {{ $listing->year - 2 }} līdz {{ $listing->year + 2 }}</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
            @forelse ($similarListings as $similarListing)
                @php($thumb = $similarListing->images->first())
                <div class="border border-gray-200 rounded-lg p-5 flex flex-col">
                    @if ($thumb)
                        <img src="{{ Storage::url($thumb->image_path) }}" alt="{{ $similarListing->make }} {{ $similarListing->model }}" class="mb-4 w-full h-40 object-cover rounded">
                    @else
                        <div class="mb-4 w-full h-40 rounded bg-gray-200 flex items-center justify-center text-sm text-gray-500">
                            Nav bildes
                        </div>
                    @endif

                    <h2 class="text-xl font-semibold">{{ $similarListing->make }} {{ $similarListing->model }}</h2>
                    <p class="mt-2 text-gray-700">Gads: {{ $similarListing->year }}</p>
                    <p class="text-gray-700">Cena: €{{ $similarListing->price }}</p>
                    @if ($similarListing->price_drop_percent)
                        <p class="text-sm text-green-700">Cenas kritums: -{{ $similarListing->price_drop_percent }}% <span class="text-gray-500 line-through">€{{ $similarListing->old_price }}</span></p>
                    @endif
                    <p class="text-gray-700">Degviela: {{ $similarListing->fuel_type }}</p>
                    <p class="text-gray-700">Nobraukums: {{ $similarListing->mileage }} km</p>

                    <a href="{{ route('listings.show', $similarListing) }}" class="mt-auto mt-4 block text-center bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-700">
                        Skatīt
                    </a>
                </div>
            @empty
                <p class="col-span-full text-gray-500">Nav līdzīgu sludinājumu.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $similarListings->links() }}
        </div>
    </div>
</body>
</html>
