<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\User;
use App\Models\Favorite;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'dashboard');
        $places = Place::orderBy('name')->get();
        $users = User::orderByDesc('created_at')->get();
        $totalFavs = Favorite::count();
        $totalReviews = Review::count();
        $avgRating = round(Review::avg('rating') ?? 0, 1);

        // Category breakdown
        $categories = Place::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        // Top rated places
        $topPlaces = Place::select('places.*')
            ->join('reviews', 'places.id', '=', 'reviews.place_id')
            ->selectRaw('AVG(reviews.rating) as avg_rating, COUNT(reviews.id) as review_count')
            ->groupBy('places.id')
            ->orderByDesc('avg_rating')
            ->limit(5)
            ->get();

        // Recent reviews
        $recentReviews = Review::with(['user', 'place'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $googleMapsApiKey = config('dalili.google_maps_api_key');

        return view('admin', compact(
            'tab', 'places', 'users', 'totalFavs',
            'totalReviews', 'avgRating', 'categories',
            'topPlaces', 'recentReviews', 'googleMapsApiKey'
        ));
    }

    public function storePlace(Request $request)
    {
        $request->validate([
            'id' => 'required|string|max:50|unique:places,id',
            'name' => 'required|string|max:200',
            'place_images.*' => 'image|max:5120',
        ]);

        $data = $request->only([
            'id', 'name', 'name_ar', 'city', 'city_ar',
            'category', 'category_ar', 'lat', 'lng',
            'year_established', 'era', 'era_ar',
            'image', 'description', 'description_ar',
        ]);
        $data['id'] = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '-', trim($data['id'])));

        // Handle image uploads
        $uploadedImages = [];
        if ($request->hasFile('place_images')) {
            foreach ($request->file('place_images') as $file) {
                $path = $file->store('places', 'public');
                $uploadedImages[] = '/storage/' . $path;
            }
        }

        // Set main image from first upload if no URL provided
        if (empty($data['image']) && count($uploadedImages) > 0) {
            $data['image'] = $uploadedImages[0];
        }
        $data['images'] = $uploadedImages;

        Place::create($data);

        return redirect()->route('admin', ['tab' => 'places'])
            ->with('success', t('Place created successfully!', 'تم إنشاء المكان بنجاح!'));
    }

    public function updatePlace(Request $request)
    {
        $request->validate([
            'original_id' => 'required|string|exists:places,id',
            'name' => 'required|string|max:200',
            'place_images.*' => 'image|max:5120',
        ]);

        $place = Place::findOrFail($request->original_id);

        $updateData = $request->only([
            'name', 'name_ar', 'city', 'city_ar',
            'category', 'category_ar', 'lat', 'lng',
            'year_established', 'era', 'era_ar',
            'image', 'description', 'description_ar',
        ]);

        // Handle image uploads — append to existing
        $existingImages = $place->images ?? [];
        // Remove images user unchecked
        $keepImages = $request->input('keep_images', []);
        $existingImages = array_values(array_intersect($existingImages, $keepImages));

        if ($request->hasFile('place_images')) {
            foreach ($request->file('place_images') as $file) {
                $path = $file->store('places', 'public');
                $existingImages[] = '/storage/' . $path;
            }
        }
        $updateData['images'] = $existingImages;

        // Update main image
        if (empty($updateData['image']) && count($existingImages) > 0) {
            $updateData['image'] = $existingImages[0];
        }

        $place->update($updateData);

        return redirect()->route('admin', ['tab' => 'places'])
            ->with('success', t('Place updated successfully!', 'تم تحديث المكان بنجاح!'));
    }

    public function deletePlace(Request $request)
    {
        $request->validate(['place_id' => 'required|string|exists:places,id']);
        Place::destroy($request->place_id);

        return redirect()->route('admin', ['tab' => 'places'])
            ->with('success', t('Place deleted.', 'تم حذف المكان.'));
    }

    public function updateUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'role' => 'required|in:user,admin',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        if ($request->filled('new_password')) {
            $user->update(['password' => $request->new_password]);
        }

        return redirect()->route('admin', ['tab' => 'users'])
            ->with('success', t('User updated successfully!', 'تم تحديث المستخدم بنجاح!'));
    }

    public function deleteUser(Request $request)
    {
        $request->validate(['user_id' => 'required|integer|exists:users,id']);

        if ((int) $request->user_id === $request->user()->id) {
            return redirect()->route('admin', ['tab' => 'users'])
                ->with('error', t('Cannot delete your own account.', 'لا يمكنك حذف حسابك الخاص.'));
        }

        User::destroy($request->user_id);

        return redirect()->route('admin', ['tab' => 'users'])
            ->with('success', t('User deleted.', 'تم حذف المستخدم.'));
    }

    public function deleteReview(Request $request)
    {
        $request->validate(['review_id' => 'required|integer|exists:reviews,id']);

        Review::destroy($request->review_id);

        return redirect()->route('admin', ['tab' => 'reviews'])
            ->with('success', t('Review deleted.', 'تم حذف المراجعة.'));
    }
}
