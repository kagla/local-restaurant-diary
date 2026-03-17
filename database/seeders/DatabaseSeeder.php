<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $restaurants = [
            [
                'name' => '할머니 손칼국수',
                'address' => '서울시 마포구 망원동 123-45',
                'category' => '한식',
                'rating' => 4.5,
                'visited_at' => '2026-03-10',
                'memo' => '면이 쫄깃하고 국물이 시원함. 김치도 맛있다.',
                'is_revisit' => true,
            ],
            [
                'name' => '용용선생',
                'address' => '서울시 강남구 역삼동 678-90',
                'category' => '중식',
                'rating' => 4.0,
                'visited_at' => '2026-03-08',
                'memo' => '마라탕 국물 농도 조절 가능. 양이 푸짐하다.',
                'is_revisit' => false,
            ],
            [
                'name' => '스시히로',
                'address' => '서울시 종로구 삼청동 55-2',
                'category' => '일식',
                'rating' => 4.5,
                'visited_at' => '2026-03-05',
                'memo' => '오마카세 런치가 가성비 좋음. 예약 필수.',
                'is_revisit' => true,
            ],
            [
                'name' => '트라토리아 몬테',
                'address' => '서울시 용산구 이태원동 34-12',
                'category' => '양식',
                'rating' => 3.5,
                'visited_at' => '2026-02-28',
                'memo' => '파스타는 괜찮은데 피자는 좀 짠 편.',
                'is_revisit' => false,
            ],
            [
                'name' => '카페 온도',
                'address' => '서울시 성동구 성수동 88-3',
                'category' => '카페',
                'rating' => 5.0,
                'visited_at' => '2026-03-15',
                'memo' => '인테리어가 예쁘고 크루아상이 맛있다. 조용해서 작업하기 좋음.',
                'is_revisit' => true,
            ],
            [
                'name' => '백종원의 원조 쌈밥',
                'address' => '서울시 서대문구 연희동 201-7',
                'category' => '한식',
                'rating' => 3.0,
                'visited_at' => '2026-02-20',
                'memo' => '반찬 가짓수가 많아서 좋다. 된장찌개 추천.',
                'is_revisit' => false,
            ],
            [
                'name' => '도쿄라멘 신주쿠',
                'address' => '서울시 마포구 홍대입구 77-1',
                'category' => '일식',
                'rating' => 4.0,
                'visited_at' => '2026-03-12',
                'memo' => '돈코츠 라멘 진한 국물. 차슈가 두툼하다.',
                'is_revisit' => false,
            ],
            [
                'name' => '동네 분식집',
                'address' => '서울시 관악구 봉천동 512-3',
                'category' => '기타',
                'rating' => 4.0,
                'visited_at' => '2026-03-01',
                'memo' => '떡볶이 매운맛이 중독성 있음. 순대도 꼭 같이 시키기.',
                'is_revisit' => true,
            ],
        ];

        foreach ($restaurants as $data) {
            Restaurant::create($data);
        }
    }
}
