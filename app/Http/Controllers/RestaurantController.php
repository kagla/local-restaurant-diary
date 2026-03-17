<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $sort = $request->get('sort', 'latest');
        $query = match ($sort) {
            'rating_high' => $query->orderByDesc('rating'),
            'rating_low' => $query->orderBy('rating'),
            default => $query->latest(),
        };

        $restaurants = $query->get();

        return view('restaurants.index', compact('restaurants', 'sort'));
    }

    public function create()
    {
        return view('restaurants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'category' => 'required|in:한식,중식,일식,양식,카페,기타',
            'rating' => 'required|numeric|min:1.0|max:5.0',
            'visited_at' => 'required|date',
            'memo' => 'nullable|string',
            'is_revisit' => 'boolean',
        ]);

        $validated['is_revisit'] = $request->has('is_revisit');

        Restaurant::create($validated);

        return redirect()->route('restaurants.index')
            ->with('success', '맛집이 등록되었습니다!');
    }

    public function show(Restaurant $restaurant)
    {
        return view('restaurants.show', compact('restaurant'));
    }

    public function edit(Restaurant $restaurant)
    {
        return view('restaurants.edit', compact('restaurant'));
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'category' => 'required|in:한식,중식,일식,양식,카페,기타',
            'rating' => 'required|numeric|min:1.0|max:5.0',
            'visited_at' => 'required|date',
            'memo' => 'nullable|string',
            'is_revisit' => 'boolean',
        ]);

        $validated['is_revisit'] = $request->has('is_revisit');

        $restaurant->update($validated);

        return redirect()->route('restaurants.show', $restaurant)
            ->with('success', '맛집 정보가 수정되었습니다!');
    }

    public function destroy(Restaurant $restaurant)
    {
        $restaurant->delete();

        return redirect()->route('restaurants.index')
            ->with('success', '맛집이 삭제되었습니다.');
    }
}
