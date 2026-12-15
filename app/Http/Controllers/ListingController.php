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
            ->filter(request()->only([
                'vehicle_type', 'make', 'year_from', 'year_to', 'fuel_type',
                'price_from', 'price_to', 'mileage_from', 'mileage_to',
                'engine_from', 'engine_to',
            ]))
            ->with(['images' => fn ($q) => $q->orderBy('id'), 'user'])
            ->paginate(12)
            ->withQueryString();

        return view('listings.index', compact('listings'));
    }

    public function show(Listing $listing)
    {
        $listing->registerView(auth()->id());
        $isSaved = $listing->isSavedBy(auth()->user());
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
        $data = $request->validate($this->listingRules() + [
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $listing = auth()->user()->listings()->create(Arr::except($data, ['images']));
        $listing->addImages($request->file('images', []));
        $listing->notifyMatchingAlerts();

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

        $data = $request->validate($this->listingRules());
        $listing->updateWithPriceTracking($data);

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

    private function listingRules(): array
    {
        return [
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'price' => ['required', 'numeric', 'min:0'],
            'fuel_type' => ['required', 'in:benzīns,dīzelis,elektro,hibrīds'],
            'mileage' => ['required', 'integer', 'min:0'],
            'vehicle_type' => ['nullable', 'in:auto,motocikls'],
            'engine_volume' => ['nullable', 'numeric', 'min:0'],
            'vin' => ['nullable', 'string', 'max:17'],
            'car_number' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
        ];
    }
}
