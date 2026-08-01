<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use App\Mail\CarPosted;
use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = User::find(id: Auth::id())
            ->cars()
            ->with(['primaryImage', 'maker', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        return view('car.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('car.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $carAtrributes = request()->validate([
            'maker_id' => ['required'],
            'model_id' => ['required'],
            'year' => ['required'],
            'car_type_id' => ['required'],
            'price' => ['required'],
            'vin' => ['required'],
            'mileage' => ['required'],
            'fuel_type_id' => ['required'],
            'state_id' => ['required'],
            'city_id' => ['required'],
            'address' => ['required'],
            'phone' => ['required'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $car = Auth::user()->cars()->create([
            ...Arr::except($carAtrributes, ['images']),
            'description' => request('description'),
            'published_at' => now()
        ]);
        $car->features()->create($this->featureValues());
        $storedPaths = [];
        foreach (request()->file('images', []) as $image => $value) {
            $storedPaths[] = [
                'image_path' => $value->store('images', 'public'),
                'position' => $image + 1
            ];
        }
        $car->images()->createMany($storedPaths);

        // // send email
        Mail::to($car->owner->email)->queue(new CarPosted($car));

        return redirect(route('car.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        return view('car.show', [
            'car' => $car,
            'favorite' => true
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('car.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {

        request()->validate([
            'images' => ['sometimes', 'array'],
            'images.*' => ['image', 'max:5120'],
            'deleted_images' => ['sometimes', 'array'],
            'deleted_images.*' => ['integer'],
        ]);

        // A car must always keep at least one photo. Work out what the
        // final count would be (existing minus removed, plus newly
        // added) before touching anything, and bail out if it's zero.
        $existingCount = $car->images()->count();
        $deletedCount = count(request('deleted_images', []));
        $newCount = count(request()->file('images', []));

        if (($existingCount - $deletedCount + $newCount) < 1) {
            return back()
                ->withErrors(['images' => 'A car must have at least one image. Please keep or add at least one photo.'])
                ->withInput();
        }

        $car->update([
            'maker_id' => request('maker_id'),
            'model_id' => request('model_id'),
            'year' => request('year'),
            'car_type_id' => request('car_type_id'),
            'price' => request('price'),
            'vin' => request('vin'),
            'mileage' => request('mileage'),
            'fuel_type_id' => request('fuel_type_id'),
            'state_id' => request('state_id'),
            'city_id' => request('city_id'),
            'address' => request('address'),
            'phone' => request('phone'),
            "description" => request("description")
        ]);
        $car->features()->updateOrCreate([], $this->featureValues());

        // Delete any existing images the user removed on the edit form.
        // Scoped to this car's own images so a crafted ID can't delete
        // someone else's photo.
        if (request()->filled('deleted_images')) {
            $imagesToDelete = $car->images()->whereIn('id', request('deleted_images'))->get();
            foreach ($imagesToDelete as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        if (request()->hasFile('images')) {
            $nextPosition = ($car->images()->max('position') ?? 0);
            $storedPaths = [];
            foreach (request()->file('images') as $index => $value) {
                $storedPaths[] = [
                    'image_path' => $value->store('images', 'public'),
                    'position' => $nextPosition + $index + 1,
                ];
            }
            $car->images()->createMany($storedPaths);
        }

        return redirect(route('car.index'));
    }

    /**
     * Show the Manage Images page for a car: existing images with
     * delete checkboxes and position inputs, plus a panel to add more.
     */
    public function images(Car $car)
    {
        return view('car.images', compact('car'));
    }

    /**
     * Update a car's images: apply position changes, delete any
     * checked images, and add any newly uploaded ones.
     */
    public function updateImages(Request $request, Car $car)
    {
        request()->validate([
            'images' => ['sometimes', 'array'],
            'images.*' => ['image', 'max:5120'],
            'deleted_images' => ['sometimes', 'array'],
            'deleted_images.*' => ['integer'],
            'positions' => ['sometimes', 'array'],
            'positions.*' => ['integer', 'min:1'],
        ]);

        $existingCount = $car->images()->count();
        $deletedCount = count(request('deleted_images', []));
        $newCount = count(request()->file('images', []));

        if (($existingCount - $deletedCount + $newCount) < 1) {
            return back()
                ->withErrors(['images' => 'A car must have at least one image. Please keep or add at least one photo.'])
                ->withInput();
        }

        if (request()->filled('deleted_images')) {
            $imagesToDelete = $car->images()->whereIn('id', request('deleted_images'))->get();
            foreach ($imagesToDelete as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        if (request()->filled('positions')) {
            foreach (request('positions') as $imageId => $position) {
                $car->images()->where('id', $imageId)->update(['position' => $position]);
            }
        }

        if (request()->hasFile('images')) {
            $nextPosition = ($car->images()->max('position') ?? 0);
            $storedPaths = [];
            foreach (request()->file('images') as $index => $value) {
                $storedPaths[] = [
                    'image_path' => $value->store('images', 'public'),
                    'position' => $nextPosition + $index + 1,
                ];
            }
            $car->images()->createMany($storedPaths);
        }

        return redirect(route('car.images', $car))->with('images_updated', true);
    }
    private function featureValues(): array
    {
        $featureKeys = [
            'abs',
            'air_conditioning',
            'power_windows',
            'power_door_locks',
            'cruise_control',
            'bluetooth_connectivity',
            'remote_start',
            'gps_navigation',
            'heater_seat',
            'climate_control',
            'rear_parking_sensors',
            'leather_seats',
        ];

        return collect($featureKeys)
            ->mapWithKeys(fn($key) => [$key => request()->boolean("features.$key")])
            ->all();
    }

    /**
     * @suppress PHP0418
     */
    public function search(Request $request)
    {
        $orderBy = [
            (object) [
                "id" => "price",
                "name" => "Price"
            ],
            (object) [
                "id" => "year",
                "name" => "year"
            ]
        ];
        $query = Car::where('published_at', '<', now());
        $query->with('primaryImage', 'model', 'city', 'maker', 'carType', 'fuelType');

        // maker
        $query->when(request('maker_id'), function ($query) {
            $query->where('maker_id', request('maker_id'));
        });

        // model
        $query->when(request('model_id'), function ($query) {
            $query->where('model_id', request('model_id'));
        });

        // car type
        $query->when(request('car_type_id'), function ($query) {
            $query->where('car_type_id', request('car_type_id'));
        });

        // fuel type
        $query->when(request('fuel_type_id'), function ($query) {
            $query->where('fuel_type_id', request('fuel_type_id'));
        });

        // state
        $query->when(request('state_id'), function ($query) {
            $query->where('state_id', request('state_id'));
        });

        // city
        $query->when(request('city_id'), function ($query) {
            $query->where('city_id', request('city_id'));
        });

        // year
        $query->when(request('yearFrom') && request('yearTo'), function ($query) {
            $query->whereBetween('year', [request('yearFrom'), request('yearTo')]);
        });

        // price
        $query->when(request('priceFrom') && request('priceTo'), function ($query) {
            $query->whereBetween('price', [request('priceFrom'), request('priceTo')]);
        });

        $query->when(request('orderBy'), function ($query) {
            $query->orderBy(request('orderBy'), 'desc');
        }, function ($query) {
            $query->orderBy('published_at', 'desc');
        });

        // search by input
        $query->when(request('search'), function ($query) {
            $search = request('search');
            $query->where('description', 'like', "%{$search}%")
                ->orWhere('vin', 'like', "%{$search}%")
                ->orWhere('mileage', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
            $query->orWhere(function ($query) use ($search) {
                $query->whereHas('model', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('maker', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('carType', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('fuelType', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('city', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    });
            });
        });


        $cars = $query->paginate(12)->withQueryString();
        return view('car.search', compact('cars', 'orderBy'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('car.index')->with('success', 'Car deleted successfully.');
    }
    public function watchlist()
    {
        $cars = Auth::user()
            ->favouriteCars()
            ->with('primaryImage', 'model', 'city', 'maker', 'carType', 'fuelType')
            ->where('deleted_at', null)
            ->orderBy('published_at', 'desc')
            ->paginate(10);
        return view('car.watchlist', compact('cars'));
    }
    public function toggleFavourite(Car $car)
    {
        $user = Auth::user();

        if ($user->favouriteCars()->where('car_id', $car->id)->exists()) {
            $user->favouriteCars()->detach($car->id);
            $favorited = false;
        } else {
            $user->favouriteCars()->attach($car->id);
            $favorited = true;
        }

        return response()->json(['favorited' => $favorited]);
    }
}
