@extends('layouts.app')

@section('title', '맛집 추가 - 동네 맛집 지도')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">맛집 추가</h1>

    <form action="{{ route('restaurants.store') }}" method="POST"
          class="bg-white rounded-xl shadow-sm border p-6 space-y-6">
        @csrf

        {{-- 식당 이름 --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">식당 이름 <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                   placeholder="예: 할머니 손칼국수">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 주소 --}}
        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">주소 <span class="text-red-500">*</span></label>
            <input type="text" name="address" id="address" value="{{ old('address') }}" required
                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                   placeholder="예: 서울시 마포구 망원동 123-45">
            @error('address')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 카테고리 --}}
        <div>
            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">카테고리 <span class="text-red-500">*</span></label>
            <select name="category" id="category" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                <option value="">선택해주세요</option>
                @foreach (['한식', '중식', '일식', '양식', '카페', '기타'] as $cat)
                    <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 별점 (Alpine.js) --}}
        <div x-data="{
            rating: {{ old('rating', 0) }},
            hoverRating: 0,
            get activeRating() { return this.hoverRating || this.rating; }
        }">
            <label class="block text-sm font-medium text-gray-700 mb-1">별점 <span class="text-red-500">*</span></label>
            <input type="hidden" name="rating" :value="rating">
            <div class="flex items-center gap-0.5" @mouseleave="hoverRating = 0">
                @for ($i = 1; $i <= 5; $i++)
                    <div class="relative text-3xl cursor-pointer select-none" style="width:1.2em;height:1.2em">
                        {{-- 왼쪽 반 (0.5) --}}
                        <div class="absolute inset-0 w-1/2 overflow-hidden z-10"
                             @click="rating = {{ $i - 0.5 }}"
                             @mouseenter="hoverRating = {{ $i - 0.5 }}">
                            <span :class="activeRating >= {{ $i - 0.5 }} ? 'text-yellow-400' : 'text-gray-300'" class="transition">&#9733;</span>
                        </div>
                        {{-- 오른쪽 반 (1.0) --}}
                        <div class="absolute inset-0 z-0"
                             @click="rating = {{ $i }}"
                             @mouseenter="hoverRating = {{ $i }}">
                            <span :class="activeRating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300'" class="transition">&#9733;</span>
                        </div>
                    </div>
                @endfor
                <span class="ml-3 text-sm font-medium text-gray-700" x-text="rating > 0 ? rating.toFixed(1) + '점' : '선택해주세요'"></span>
            </div>
            @error('rating')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 방문 날짜 --}}
        <div>
            <label for="visited_at" class="block text-sm font-medium text-gray-700 mb-1">방문 날짜 <span class="text-red-500">*</span></label>
            <input type="date" name="visited_at" id="visited_at" value="{{ old('visited_at', date('Y-m-d')) }}" required
                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            @error('visited_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 메모 --}}
        <div>
            <label for="memo" class="block text-sm font-medium text-gray-700 mb-1">메모</label>
            <textarea name="memo" id="memo" rows="3"
                      class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                      placeholder="맛, 분위기, 추천 메뉴 등 자유롭게 작성해주세요.">{{ old('memo') }}</textarea>
            @error('memo')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 재방문 여부 --}}
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_revisit" id="is_revisit" value="1"
                   @checked(old('is_revisit'))
                   class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
            <label for="is_revisit" class="text-sm text-gray-700">재방문한 식당입니다</label>
        </div>

        {{-- 버튼 --}}
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-6 py-2.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium">
                저장
            </button>
            <a href="{{ route('restaurants.index') }}"
               class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                취소
            </a>
        </div>
    </form>
</div>
@endsection
