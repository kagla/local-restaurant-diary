@extends('layouts.app')

@section('title', '동네 맛집 지도 - 홈')

@section('content')
<div class="text-center py-16">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">동네 맛집 지도</h1>
    <p class="text-lg text-gray-600 mb-8">나만의 동네 맛집을 기록하고 관리하세요.</p>
    <div class="flex justify-center gap-4">
        <a href="{{ url('/restaurants/create') }}"
           class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium">
            맛집 추가하기
        </a>
        <a href="{{ url('/restaurants') }}"
           class="px-6 py-3 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium">
            전체 목록 보기
        </a>
    </div>
</div>
@endsection
