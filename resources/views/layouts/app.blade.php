<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', '동네 맛집 지도')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">

    {{-- 네비게이션 바 --}}
    <nav class="bg-white shadow" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                {{-- 로고 --}}
                <a href="{{ url('/') }}" class="text-xl font-bold text-orange-600 shrink-0">
                    🍽️ 동네 맛집 지도
                </a>

                {{-- 데스크톱 메뉴 --}}
                <div class="hidden sm:flex items-center gap-4">
                    <a href="{{ url('/restaurants') }}" class="text-gray-600 hover:text-gray-900">전체 목록</a>
                    <a href="{{ url('/restaurants/create') }}"
                       class="inline-flex items-center px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                        + 맛집 추가
                    </a>
                </div>

                {{-- 모바일 햄버거 버튼 --}}
                <button @click="open = !open" class="sm:hidden p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- 모바일 메뉴 --}}
        <div x-show="open" x-transition class="sm:hidden border-t">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ url('/restaurants') }}" class="block text-gray-600 hover:text-gray-900 py-1">전체 목록</a>
                <a href="{{ url('/restaurants/create') }}"
                   class="block text-center px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                    + 맛집 추가
                </a>
            </div>
        </div>
    </nav>

    {{-- 플래시 메시지 --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
             x-transition.opacity class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-green-500 hover:text-green-700">&times;</button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition.opacity class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="text-red-500 hover:text-red-700">&times;</button>
            </div>
        </div>
    @endif

    {{-- 메인 콘텐츠 --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    {{-- 푸터 --}}
    <footer class="bg-white border-t mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} 동네 맛집 지도 &middot; Laravel {{ app()->version() }}로 제작
        </div>
    </footer>

</body>
</html>
