# 동네 맛집 지도 (local-restaurant-diary)

나만의 동네 맛집을 기록하고 관리하는 웹 애플리케이션입니다.

## 기술 스택

- Laravel 12.x (PHP)
- SQLite
- Tailwind CSS 4.0
- Alpine.js 3.x

## 설치 방법

```bash
# 저장소 클론
git clone <repository-url>
cd local-restaurant-diary

# PHP 의존성 설치
composer install

# 환경 설정
cp .env.example .env
php artisan key:generate

# SQLite 데이터베이스 생성 및 마이그레이션
touch database/database.sqlite
php artisan migrate

# Node.js 의존성 설치 및 프론트엔드 빌드
npm install
npm run build
```

## 실행 방법

```bash
# 개발 서버 실행
php artisan serve

# 프론트엔드 개발 서버 (별도 터미널)
npm run dev
```

브라우저에서 `http://localhost:8000` 으로 접속합니다.

## 주요 기능

- 맛집 등록 / 조회 / 수정 / 삭제 (CRUD)
- 카테고리별 필터 (한식, 중식, 일식, 양식, 카페, 기타)
- 별점순 / 최신순 정렬
- 재방문 여부 기록
- 모바일 반응형 디자인

## 프로젝트 구조

```
app/Models/Restaurant.php          # 식당 모델
app/Http/Controllers/
  RestaurantController.php         # RESTful 컨트롤러
resources/views/
  layouts/app.blade.php            # 공통 레이아웃
  restaurants/
    index.blade.php                # 목록 페이지
    create.blade.php               # 등록 폼
routes/web.php                     # 라우트 정의
```

## 라이선스

MIT
