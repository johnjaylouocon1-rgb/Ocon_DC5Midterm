<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $rentals = Rental::with('user')
            ->when($q, function ($query, $q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%")
                      ->orWhere('location', 'like', "%{$q}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(6)
            ->withQueryString()
            ->through(fn($r) => [
                'id' => $r->id,
                'title' => $r->title,
                'description' => $r->description,
                'price' => $r->price,
                'location' => $r->location,
                'image_url' => $r->image_url,
                'user' => [
                    'id' => $r->user->id,
                    'name' => $r->user->name,
                ],
            ]);

        return Inertia::render('Rentals/Index', [
            'rentals' => $rentals,
            'filters' => $request->only('q')
        ]);
    }

    public function manage()
    {
        return Inertia::render('Rentals/Manage', [
            'rentals' => Rental::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Rentals/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string|max:255',
            'is_available' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'price', 'location', 'is_available']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rentals', 'public');
        }

        Rental::create($data);

        return redirect()->route('rentals.index');
    }

    public function show(Rental $rental)
    {
        return Inertia::render('Rentals/Show', [
            'rental' => [
                'id' => $rental->id,
                'title' => $rental->title,
                'description' => $rental->description,
                'price' => $rental->price,
                'location' => $rental->location,
                'image_url' => $rental->image_url,
                'user' => [
                    'id' => $rental->user->id,
                    'name' => $rental->user->name,
                    'email' => $rental->user->email,
                ],
            ]
        ]);
    }

    public function edit(Rental $rental)
    {
        $this->authorizeRental($rental);

        return Inertia::render('Rentals/Edit', [
            'rental' => $rental
        ]);
    }

    public function update(Request $request, Rental $rental)
    {
        $this->authorizeRental($rental);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string|max:255',
            'is_available' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'price', 'location', 'is_available']);

        if ($request->hasFile('image')) {
            // delete old image
            if ($rental->image) {
                Storage::disk('public')->delete($rental->image);
            }
            $data['image'] = $request->file('image')->store('rentals', 'public');
        }

        $rental->update($data);

        return redirect()->route('rentals.manage');
    }

    public function destroy(Rental $rental)
    {
        $this->authorizeRental($rental);

        if ($rental->image) {
            Storage::disk('public')->delete($rental->image);
        }

        $rental->delete();

        return redirect()->route('rentals.manage');
    }

    private function authorizeRental(Rental $rental)
    {
        if ($rental->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
