<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Flower;
use Illuminate\Database\Seeder;

/** Adds the 20 FlowerShop catalog examples and upgrades only matching old demo rows. */
class FlowerCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'category' => 'Hoa tốt nghiệp',
                'name' => 'Hoa hướng dương kèm gấu tốt nghiệp',
                'description' => 'Bó hướng dương tươi sáng kèm gấu đội mũ tốt nghiệp, chúc mừng cột mốc đáng nhớ.',
                'price' => 450000,
                'stock' => 18,
                'image_path' => 'flowers/user-graduation-sunflower-teddy.jpeg',
                'legacy_name' => 'huong-duong-thanh-cong',
            ],
            [
                'category' => 'Hoa tốt nghiệp',
                'name' => 'Hoa hồng vàng',
                'description' => 'Bó hồng vàng rạng rỡ gửi lời chúc thành công và nhiều niềm vui.',
                'price' => 350000,
                'stock' => 16,
                'image_path' => 'flowers/graduation-photo-strip.png',
                'legacy_name' => 'hong-kem-ngay-tot-nghiep',
            ],
            [
                'category' => 'Hoa tốt nghiệp',
                'name' => 'Hoa baby xanh',
                'description' => 'Bó baby xanh nhẹ nhàng, tươi trẻ cho ngày tốt nghiệp.',
                'price' => 280000,
                'stock' => 20,
                'image_path' => 'flowers/graduation-photo-strip.png',
                'legacy_name' => 'cuc-tana-tot-nghiep',
            ],
            [
                'category' => 'Hoa tốt nghiệp',
                'name' => 'Hoa cúc tấn',
                'description' => 'Bó cúc tấn trắng vàng trang nhã, hợp với lời chúc khởi đầu mới.',
                'price' => 300000,
                'stock' => 15,
                'image_path' => 'flowers/graduation-photo-strip.png',
                'legacy_name' => 'tulip-cam-rang-ro',
            ],
            [
                'category' => 'Hoa tốt nghiệp',
                'name' => 'Hoa tulip trắng',
                'description' => 'Bó tulip trắng tinh khôi dành tặng người vừa hoàn thành chặng đường học tập.',
                'price' => 420000,
                'stock' => 12,
                'image_path' => 'flowers/graduation-photo-strip.png',
                'legacy_name' => 'cam-chuong-ngay-moi',
            ],
            [
                'category' => 'Hoa tình yêu',
                'name' => 'Hoa hồng đỏ',
                'description' => 'Bó hồng đỏ cổ điển thay lời yêu thương chân thành.',
                'price' => 400000,
                'stock' => 20,
                'image_path' => 'flowers/love-photo-strip.png',
                'legacy_name' => 'hong-do-nong-nan',
            ],
            [
                'category' => 'Hoa tình yêu',
                'name' => 'Hoa hồng pastel',
                'description' => 'Bó hồng pastel dịu dàng, lãng mạn và tinh tế.',
                'price' => 420000,
                'stock' => 14,
                'image_path' => 'flowers/user-love-pastel-roses.jpeg',
                'legacy_name' => 'hong-ohara-lang-man',
            ],
            [
                'category' => 'Hoa tình yêu',
                'name' => 'Hoa baby trắng',
                'description' => 'Bó baby trắng mềm mại, thuần khiết dành tặng người thương.',
                'price' => 280000,
                'stock' => 16,
                'image_path' => 'flowers/love-photo-strip.png',
                'legacy_name' => 'cam-tu-cau-tinh-yeu',
            ],
            [
                'category' => 'Hoa tình yêu',
                'name' => 'Hoa tulips đỏ',
                'description' => 'Bó tulip đỏ tươi rực rỡ cho một lời tỏ tình thật đặc biệt.',
                'price' => 430000,
                'stock' => 11,
                'image_path' => 'flowers/love-photo-strip.png',
                'legacy_name' => 'tulip-do-yeu-thuong',
            ],
            [
                'category' => 'Hoa tình yêu',
                'name' => 'Hoa hồng tím',
                'description' => 'Bó hồng tím nổi bật, gửi gắm sự say mê và thủy chung.',
                'price' => 450000,
                'stock' => 10,
                'image_path' => 'flowers/love-photo-strip.png',
                'legacy_name' => 'hong-ecuador-do-tham',
            ],
            [
                'category' => 'Hoa sinh nhật',
                'name' => 'Hoa hồng kem',
                'description' => 'Bó hồng kem thanh lịch, dịu dàng cho ngày sinh nhật đáng nhớ.',
                'price' => 380000,
                'stock' => 18,
                'image_path' => 'flowers/birthday-photo-strip.png',
                'legacy_name' => 'bo-hong-pastel-ngot-ngao',
            ],
            [
                'category' => 'Hoa sinh nhật',
                'name' => 'Hoa hướng dương',
                'description' => 'Bó hướng dương vàng rực rỡ mang đến lời chúc tuổi mới tươi vui.',
                'price' => 320000,
                'stock' => 20,
                'image_path' => 'flowers/birthday-photo-strip.png',
                'legacy_name' => 'huong-duong-toa-nang',
            ],
            [
                'category' => 'Hoa sinh nhật',
                'name' => 'Hoa tulips hồng',
                'description' => 'Bó tulip hồng ngọt ngào dành tặng người có sinh nhật đặc biệt.',
                'price' => 420000,
                'stock' => 13,
                'image_path' => 'flowers/birthday-photo-strip.png',
                'legacy_name' => 'tulip-hong-mung-tuoi-moi',
            ],
            [
                'category' => 'Hoa sinh nhật',
                'name' => 'Hoa cẩm tú cầu xanh',
                'description' => 'Bó cẩm tú cầu xanh mát dịu, nổi bật và đầy ý nghĩa.',
                'price' => 450000,
                'stock' => 12,
                'image_path' => 'flowers/birthday-photo-strip.png',
                'legacy_name' => 'baby-trang-diu-em',
            ],
            [
                'category' => 'Hoa sinh nhật',
                'name' => 'Hoa đồng tiền',
                'description' => 'Bó đồng tiền nhiều sắc màu, tượng trưng cho niềm vui và may mắn.',
                'price' => 300000,
                'stock' => 17,
                'image_path' => 'flowers/birthday-photo-strip.png',
                'legacy_name' => 'cam-chuong-ruc-ro',
            ],
            [
                'category' => 'Hoa khai trương',
                'name' => 'Hoa lan Mokara vàng',
                'description' => 'Chậu lan Mokara vàng tươi sáng, chúc khai trương phát đạt.',
                'price' => 450000,
                'stock' => 9,
                'image_path' => 'flowers/opening-photo-strip.png',
                'legacy_name' => 'ke-hoa-phu-quy',
            ],
            [
                'category' => 'Hoa khai trương',
                'name' => 'Hoa lan hồ điệp',
                'description' => 'Chậu lan hồ điệp trang nhã chúc mừng khởi đầu thuận lợi.',
                'price' => 500000,
                'stock' => 8,
                'image_path' => 'flowers/opening-photo-strip.png',
                'legacy_name' => 'lan-ho-diep-vuon-xa',
            ],
            [
                'category' => 'Hoa khai trương',
                'name' => 'Hoa đồng tiền đỏ',
                'description' => 'Giỏ đồng tiền đỏ rực rỡ gửi lời chúc may mắn và thành công.',
                'price' => 350000,
                'stock' => 10,
                'image_path' => 'flowers/opening-photo-strip.png',
                'legacy_name' => 'gio-hoa-khoi-dau',
            ],
            [
                'category' => 'Hoa khai trương',
                'name' => 'Hoa hồng môn đỏ',
                'description' => 'Chậu hồng môn đỏ nổi bật, phù hợp mừng cửa hàng hoặc công ty mới.',
                'price' => 420000,
                'stock' => 7,
                'image_path' => 'flowers/opening-photo-strip.png',
                'legacy_name' => 'ke-hoa-dai-cat',
            ],
            [
                'category' => 'Hoa khai trương',
                'name' => 'Hoa ly vàng',
                'description' => 'Kệ ly vàng sang trọng gửi lời chúc thịnh vượng, phát triển bền lâu.',
                'price' => 450000,
                'stock' => 6,
                'image_path' => 'flowers/opening-photo-strip.png',
                'legacy_name' => 'lan-vang-thinh-vuong',
            ]
        ];

        $categories = [];
        foreach (array_unique(array_column($samples, 'category')) as $categoryName) {
            $categories[$categoryName] = Category::query()->firstOrCreate(
                ['name' => $categoryName],
                ['description' => 'Bộ sưu tập '.$categoryName.' của FlowerShop.', 'status' => Category::STATUS_ACTIVE],
            );
        }

        foreach ($samples as $sample) {
            $category = $categories[$sample['category']];
            $attributes = [
                'category_id' => $category->id,
                'name' => $sample['name'],
                'description' => $sample['description'],
                'price' => $sample['price'],
                'stock' => $sample['stock'],
                'image_path' => $sample['image_path'],
                'status' => Flower::STATUS_ACTIVE,
            ];

            Flower::query()->firstOrCreate(
                ['category_id' => $category->id, 'name' => $sample['name']],
                $attributes,
            );
        }
    }
}
