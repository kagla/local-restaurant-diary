@extends('layouts.app')

@section('title', '맛집 목록 - 동네 맛집 지도')

@section('content')
<div class="space-y-6">

    {{-- 헤더 --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900">맛집 목록</h1>
        <a href="{{ route('restaurants.create') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium">
            + 맛집 추가
        </a>
    </div>

    {{-- 필터 & 정렬 --}}
    <div class="bg-white rounded-xl shadow-sm border p-4 space-y-4">
        {{-- 카테고리 필터 --}}
        <div class="flex flex-wrap gap-2">
            @php
                $categories = ['전체', '한식', '중식', '일식', '양식', '카페', '기타'];
                $currentCategory = request('category');
            @endphp
            @foreach ($categories as $cat)
                @php
                    $isActive = ($cat === '전체' && !$currentCategory) || $currentCategory === $cat;
                    $href = $cat === '전체'
                        ? route('restaurants.index', ['sort' => $sort])
                        : route('restaurants.index', ['category' => $cat, 'sort' => $sort]);
                @endphp
                <a href="{{ $href }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition
                          {{ $isActive
                              ? 'bg-orange-500 text-white'
                              : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        {{-- 정렬 --}}
        <div class="flex items-center gap-2 text-sm">
            <span class="text-gray-500">정렬:</span>
            @php
                $sorts = [
                    'latest' => '최신순',
                    'rating_high' => '별점 높은 순',
                    'rating_low' => '별점 낮은 순',
                ];
            @endphp
            @foreach ($sorts as $key => $label)
                <a href="{{ route('restaurants.index', array_merge(request()->only('category'), ['sort' => $key])) }}"
                   class="px-3 py-1 rounded-md transition
                          {{ $sort === $key
                              ? 'bg-gray-800 text-white'
                              : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- 식당 카드 그리드 --}}
    @if ($restaurants->isEmpty())
        <div class="text-center py-20">
            <p class="text-5xl mb-4">🍽️</p>
            <p class="text-lg text-gray-500 mb-2">등록된 맛집이 없습니다.</p>
            <p class="text-gray-400 mb-6">첫 번째 맛집을 등록해보세요!</p>
            <a href="{{ route('restaurants.create') }}"
               class="inline-flex items-center px-5 py-2.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium">
                + 맛집 추가
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($restaurants as $restaurant)
                <a href="{{ route('restaurants.show', $restaurant) }}"
                   class="block bg-white rounded-xl shadow-sm border hover:shadow-md transition group">
                    <div class="p-5 space-y-3">
                        {{-- 이름 & 카테고리 --}}
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-lg font-semibold text-gray-900 group-hover:text-orange-600 transition">
                                {{ $restaurant->name }}
                            </h2>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full text-xs font-medium
                                @switch($restaurant->category)
                                    @case('한식') bg-red-100 text-red-700 @break
                                    @case('중식') bg-yellow-100 text-yellow-700 @break
                                    @case('일식') bg-blue-100 text-blue-700 @break
                                    @case('양식') bg-purple-100 text-purple-700 @break
                                    @case('카페') bg-pink-100 text-pink-700 @break
                                    @default bg-gray-100 text-gray-700
                                @endswitch">
                                {{ $restaurant->category }}
                            </span>
                        </div>

                        {{-- 별점 --}}
                        <div class="flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= floor($restaurant->rating))
                                    <span class="text-yellow-400">&#9733;</span>
                                @elseif ($i - 0.5 <= $restaurant->rating)
                                    <span class="text-yellow-400">&#9733;</span>
                                @else
                                    <span class="text-gray-300">&#9733;</span>
                                @endif
                            @endfor
                            <span class="text-sm text-gray-500 ml-1">{{ $restaurant->rating }}</span>
                        </div>

                        {{-- 주소 --}}
                        <p class="text-sm text-gray-500 truncate">{{ $restaurant->address }}</p>

                        {{-- 방문 날짜 & 재방문 --}}
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-400">{{ $restaurant->visited_at->format('Y.m.d') }} 방문</span>
                            @if ($restaurant->is_revisit)
                                <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">재방문</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

</div>
@endsection
