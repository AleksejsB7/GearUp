<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ListingController extends Controller
{
    public function index()
    {
        $listings = Listing::query()
            ->when(request('vehicle_type'), fn ($q, $vt) => $q->where('vehicle_type', $vt))
            ->when(request('make'), fn ($q, $make) => $q->where('make', 'like', "%{$make}%"))
            ->when(request('year_from'), fn ($q, $year) => $q->where('year', '>=', $year))
            ->when(request('year_to'), fn ($q, $year) => $q->where('year', '<=', $year))
            ->when(request('fuel_type'), fn ($q, $ft) => $q->where('fuel_type', $ft))
            ->when(request('price_from'), fn ($q, $price) => $q->where('price', '>=', $price))
            ->when(request('price_to'), fn ($q, $price) => $q->where('price', '<=', $price))
            ->when(request('mileage_from'), fn ($q, $km) => $q->where('mileage', '>=', $km))
            ->when(request('mileage_to'), fn ($q, $km) => $q->where('mileage', '<=', $km))
            ->when(request('engine_from'), fn ($q, $vol) => $q->where('engine_volume', '>=', $vol))
            ->when(request('engine_to'), fn ($q, $vol) => $q->where('engine_volume', '<=', $vol))
            ->with(['images' => fn ($q) => $q->orderBy('id'), 'user'])
            ->paginate(12)
            ->withQueryString();

        return view('listings.index', compact('listings'));
    }

    public function show(Listing $listing)
    {
        $isSaved = auth()->check()
            && $listing->savedByUsers()->whereKey(auth()->id())->exists();
        $hasSimilarListings = $listing->similarListings()->exists();

        return view('listings.show', compact('listing', 'isSaved', 'hasSimilarListings'));
    }

    public function similar(Listing $listing)
    {
        $similarListings = $listing->similarListings()
            ->with(['images' => fn ($q) => $q->orderBy('id')])
            ->paginate(12);

        return view('listings.similar', compact('listing', 'similarListings'));
    }

    public function save(Listing $listing)
    {
        auth()->user()->savedListings()->syncWithoutDetaching($listing->id);

        return back();
    }

    public function unsave(Listing $listing)
    {
        auth()->user()->savedListings()->detach($listing->id);

        return back();
    }

    public function saved()
    {
        $listings = auth()->user()
            ->savedListings()
            ->with(['images' => fn ($q) => $q->orderBy('id'), 'user'])
            ->orderByDesc('saved_listings.created_at')
            ->paginate(12)
            ->withQueryString();

        return view('listings.saved', compact('listings'));
    }

    public function create()
    {
        return view('listings.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'make'           => ['required', 'string', 'max:255'],
            'model'          => ['required', 'string', 'max:255'],
            'year'           => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'price'          => ['required', 'numeric', 'min:0'],
            'fuel_type'      => ['required', 'in:benzīns,dīzelis,elektro,hibrīds'],
            'mileage'        => ['required', 'integer', 'min:0'],
            'vehicle_type'   => ['nullable', 'in:auto,motocikls'],
            'engine_volume'  => ['nullable', 'numeric', 'min:0'],
            'vin'            => ['nullable', 'string', 'max:17'],
            'car_number'     => ['nullable', 'string', 'max:20'],
            'phone'          => ['nullable', 'string', 'max:30'],
            'description'    => ['nullable', 'string'],
            'images'         => ['nullable', 'array', 'max:6'],
            'images.*'       => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $listing = auth()->user()->listings()->create(Arr::except($data, ['images']));

        foreach ($request->file('images', []) as $image) {
            $listing->images()->create([
                'image_path' => $image->store('listings', 'public'),
            ]);
        }

        return redirect()->route('my-listings');
    }

    public function edit(Listing $listing)
    {
        abort_unless($listing->user_id === auth()->id(), 403);

        return view('listings.edit', compact('listing'));
    }

    public function update(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === auth()->id(), 403);

        $data = $request->validate([
            'make'           => ['required', 'string', 'max:255'],
            'model'          => ['required', 'string', 'max:255'],
            'year'           => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'price'          => ['required', 'numeric', 'min:0'],
            'fuel_type'      => ['required', 'in:benzīns,dīzelis,elektro,hibrīds'],
            'mileage'        => ['required', 'integer', 'min:0'],
            'vehicle_type'   => ['nullable', 'in:auto,motocikls'],
            'engine_volume'  => ['nullable', 'numeric', 'min:0'],
            'vin'            => ['nullable', 'string', 'max:17'],
            'car_number'     => ['nullable', 'string', 'max:20'],
            'phone'          => ['nullable', 'string', 'max:30'],
            'description'    => ['nullable', 'string'],
        ]);

        $listing->update($data);

        return redirect()->route('my-listings');
    }

    public function destroy(Listing $listing)
    {
        abort_unless($listing->user_id === auth()->id(), 403);

        $listing->delete();

        return redirect()->route('my-listings');
    }

    public function myListings()
    {
        $listings = auth()->user()
            ->listings()
            ->with(['images' => fn ($q) => $q->orderBy('id'), 'user'])
            ->paginate(12);

        return view('listings.my-listings', compact('listings'));
    }
}
