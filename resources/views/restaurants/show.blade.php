@extends('layouts.app')

@section('title', $restaurant->name . ' - 동네 맛집 지도')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- 뒤로가기 --}}
    <a href="{{ route('restaurants.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 mb-4">
        &larr; 목록으로
    </a>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        {{-- 헤더 --}}
        <div class="p-6 border-b">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $restaurant->name }}</h1>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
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
                        @if ($restaurant->is_revisit)
                            <span class="px-2.5 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">재방문</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('restaurants.edit', $restaurant) }}"
                       class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                        수정
                    </a>
                    <form action="{{ route('restaurants.destroy', $restaurant) }}" method="POST"
                          onsubmit="return confirm('정말 삭제하시겠습니까?\n{{ $restaurant->name }}을(를) 삭제하면 복구할 수 없습니다.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 text-sm bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium">
                            삭제
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 상세 정보 --}}
        <div class="p-6 space-y-4">
            {{-- 별점 --}}
            <div class="flex items-center gap-1">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= floor($restaurant->rating))
                        <span class="text-yellow-400 text-xl">&#9733;</span>
                    @elseif ($i - 0.5 <= $restaurant->rating)
                        <span class="text-yellow-400 text-xl">&#9733;</span>
                    @else
                        <span class="text-gray-300 text-xl">&#9733;</span>
                    @endif
                @endfor
                <span class="ml-2 text-lg font-semibold text-gray-700">{{ $restaurant->rating }}</span>
            </div>

            {{-- 주소 --}}
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">주소</h3>
                <p class="text-gray-900">{{ $restaurant->address }}</p>
            </div>

            {{-- 방문 날짜 --}}
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">방문 날짜</h3>
                <p class="text-gray-900">{{ $restaurant->visited_at->format('Y년 m월 d일') }}</p>
            </div>

            {{-- 메모 --}}
            @if ($restaurant->memo)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">메모</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $restaurant->memo }}</p>
                </div>
            @endif

            {{-- 등록일 --}}
            <div class="pt-4 border-t text-sm text-gray-400">
                등록: {{ $restaurant->created_at->format('Y.m.d H:i') }}
                @if ($restaurant->updated_at->gt($restaurant->created_at))
                    &middot; 수정: {{ $restaurant->updated_at->format('Y.m.d H:i') }}
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
