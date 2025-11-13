<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\KosFacility;
use App\Models\KosImage;
use App\Models\KosListing;
use App\Models\KosRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KosController extends Controller
{
    public function index()
    {
        $kosListings = KosListing::with(['images', 'facilities'])
            ->where('owner_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('owner.kos.index', compact('kosListings'));
    }

    public function create()
    {
        return view('owner.kos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'gmaps_link' => 'nullable|url',
            'price_per_month' => 'required|numeric|min:0',
            'room_size' => 'required|string',
            'room_type' => 'required|in:putra,putri,campur',
            'bathroom_type' => 'required|in:dalam,luar',
            'total_rooms' => 'required|integer|min:1',
            'available_rooms' => 'required|integer|min:0',
            'facilities' => 'nullable|array',
            'facilities.*.type' => 'nullable|in:room,shared',
            'facilities.*.name' => 'nullable|string|max:255',
            'rules' => 'nullable|array',
            'rules.*.description' => 'nullable|string|max:500',
            'rules.*.type' => 'nullable|in:allowed,prohibited',
            'image_files' => 'required|array|min:1',
            'image_files.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'primary_image_index' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $kos = KosListing::create([
                'owner_id' => auth()->id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'gmaps_link' => $validated['gmaps_link'],
                'price_per_month' => $validated['price_per_month'],
                'room_size' => $validated['room_size'],
                'room_type' => $validated['room_type'],
                'bathroom_type' => $validated['bathroom_type'],
                'total_rooms' => $validated['total_rooms'],
                'available_rooms' => $validated['available_rooms'],
            ]);

            // Add facilities only if name is provided
            if (isset($validated['facilities'])) {
                foreach ($validated['facilities'] as $facility) {
                    if (!empty($facility['name'])) {
                        KosFacility::create([
                            'kos_id' => $kos->id,
                            'facility_type' => $facility['type'] ?? 'room',
                            'name' => $facility['name'],
                            'is_available' => true,
                        ]);
                    }
                }
            }

            // Add rules only if description is provided
            if (isset($validated['rules'])) {
                foreach ($validated['rules'] as $rule) {
                    if (!empty($rule['description'])) {
                        KosRule::create([
                            'kos_id' => $kos->id,
                            'rule_description' => $rule['description'],
                            'rule_type' => $rule['type'] ?? 'allowed',
                        ]);
                    }
                }
            }

            // Add images from file uploads
            if ($request->hasFile('image_files')) {
                $imageFiles = $request->file('image_files');
                $primaryImageIndex = $validated['primary_image_index'] ?? 0;

                foreach ($imageFiles as $index => $imageFile) {
                    if ($imageFile->isValid()) {
                        $path = $imageFile->store('kos-images', 'public');

                        KosImage::create([
                            'kos_id' => $kos->id,
                            'image_url' => Storage::url($path),
                            'is_primary' => $index === $primaryImageIndex,
                            'order_index' => $index,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('owner.kos.index')->with('success', 'Kos berhasil ditambahkan.');
    }

    public function show(KosListing $kos)
    {
        if ($kos->owner_id !== auth()->id()) {
            abort(403);
        }

        $kos->load(['facilities', 'images', 'rules', 'bookings.tenant', 'reviews.tenant']);
        return view('owner.kos.show', compact('kos'));
    }

    public function edit(KosListing $kos)
    {
        if ($kos->owner_id !== auth()->id()) {
            abort(403);
        }

        $kos->load(['facilities', 'images', 'rules']);
        return view('owner.kos.edit', compact('kos'));
    }

    public function update(Request $request, KosListing $kos)
    {
        if ($kos->owner_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'gmaps_link' => 'nullable|url',
            'price_per_month' => 'required|numeric|min:0',
            'room_size' => 'required|string',
            'room_type' => 'required|in:putra,putri,campur',
            'bathroom_type' => 'required|in:dalam,luar',
            'total_rooms' => 'required|integer|min:1',
            'available_rooms' => 'required|integer|min:0',
            'is_available' => 'sometimes|boolean',
            'facilities' => 'nullable|array',
            'facilities.*.type' => 'nullable|in:room,shared',
            'facilities.*.name' => 'nullable|string|max:255',
            'rules' => 'nullable|array',
            'rules.*.description' => 'nullable|string|max:500',
            'rules.*.type' => 'nullable|in:allowed,prohibited',
            'image_files' => 'nullable|array',
            'image_files.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'primary_image_index' => 'nullable|integer|min:0',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'nullable|in:0,1',
            'delete_facilities' => 'nullable|array',
            'delete_facilities.*' => 'nullable|integer',
            'delete_rules' => 'nullable|array',
            'delete_rules.*' => 'nullable|integer',
            'primary_image_id' => 'nullable|integer|exists:kos_images,id',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'nullable|integer|exists:kos_images,id',
        ]);

        DB::transaction(function () use ($validated, $request, $kos) {
            // Update basic kos information
            $kos->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'gmaps_link' => $validated['gmaps_link'],
                'price_per_month' => $validated['price_per_month'],
                'room_size' => $validated['room_size'],
                'room_type' => $validated['room_type'],
                'bathroom_type' => $validated['bathroom_type'],
                'total_rooms' => $validated['total_rooms'],
                'available_rooms' => $validated['available_rooms'],
                'is_available' => $validated['is_available'] ?? $kos->is_available,
            ]);

            // Handle image deletions
            if (isset($validated['delete_images'])) {
                foreach ($validated['delete_images'] as $imageId => $shouldDelete) {
                    if ($shouldDelete == '1') {
                        $image = KosImage::find($imageId);
                        if ($image && $image->kos_id === $kos->id) {
                            // Delete from storage
                            $imagePath = str_replace('/storage/', '', $image->image_url);
                            if (Storage::disk('public')->exists($imagePath)) {
                                Storage::disk('public')->delete($imagePath);
                            }
                            $image->delete();
                        }
                    }
                }
            }

            // Handle facility deletions
            if (isset($validated['delete_facilities'])) {
                KosFacility::where('kos_id', $kos->id)
                    ->whereIn('id', $validated['delete_facilities'])
                    ->delete();
            }

            // Handle rule deletions
            if (isset($validated['delete_rules'])) {
                KosRule::where('kos_id', $kos->id)
                    ->whereIn('id', $validated['delete_rules'])
                    ->delete();
            }

            // Update primary image for existing images
            if (isset($validated['primary_image_id'])) {
                // Reset all images to non-primary
                KosImage::where('kos_id', $kos->id)->update(['is_primary' => false]);

                // Set the selected image as primary
                $primaryImage = KosImage::where('kos_id', $kos->id)
                    ->where('id', $validated['primary_image_id'])
                    ->first();

                if ($primaryImage) {
                    $primaryImage->update(['is_primary' => true]);
                }
            }

            // Add new facilities only if name is provided
            if (isset($validated['facilities'])) {
                foreach ($validated['facilities'] as $facility) {
                    if (!empty($facility['name'])) {
                        KosFacility::create([
                            'kos_id' => $kos->id,
                            'facility_type' => $facility['type'] ?? 'room',
                            'name' => $facility['name'],
                            'is_available' => true,
                        ]);
                    }
                }
            }

            // Add new rules only if description is provided
            if (isset($validated['rules'])) {
                foreach ($validated['rules'] as $rule) {
                    if (!empty($rule['description'])) {
                        KosRule::create([
                            'kos_id' => $kos->id,
                            'rule_description' => $rule['description'],
                            'rule_type' => $rule['type'] ?? 'allowed',
                        ]);
                    }
                }
            }

            // Add new images from file uploads
            if ($request->hasFile('image_files')) {
                $imageFiles = $request->file('image_files');
                $existingImagesCount = $kos->images()->count();
                $primaryImageIndex = $validated['primary_image_index'] ?? null;

                // If we're setting a new image as primary, reset all existing images first
                if ($primaryImageIndex !== null) {
                    KosImage::where('kos_id', $kos->id)->update(['is_primary' => false]);
                }

                foreach ($imageFiles as $index => $imageFile) {
                    if ($imageFile->isValid()) {
                        $path = $imageFile->store('kos-images', 'public');

                        $isPrimary = false;
                        if ($primaryImageIndex !== null && $index == $primaryImageIndex) {
                            $isPrimary = true;
                        }

                        KosImage::create([
                            'kos_id' => $kos->id,
                            'image_url' => Storage::url($path),
                            'is_primary' => $isPrimary,
                            'order_index' => $existingImagesCount + $index,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('owner.kos.index')->with('success', 'Kos berhasil diperbarui.');
    }

    public function destroy(KosListing $kos)
    {
        if ($kos->owner_id !== auth()->id()) {
            abort(403);
        }

        // Delete associated images from storage
        foreach ($kos->images as $image) {
            $imagePath = str_replace('/storage/', '', $image->image_url);
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
        }

        $kos->delete();

        return redirect()->route('owner.kos.index')->with('success', 'Kos berhasil dihapus.');
    }
}