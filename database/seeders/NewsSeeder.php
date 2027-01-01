<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run()
    {
        // Get first user or create one
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now()
            ]);
        }

        $newsData = [
            [
                'title' => 'Khai trương showroom gốm sứ mới tại Hà Nội',
                'summary' => 'Chúng tôi vui mừng thông báo khai trương showroom gốm sứ mới với không gian trưng bày hiện đại và đa dạng sản phẩm từ các thương hiệu nổi tiếng trong và ngoài nước.',
                'content' => 'Với diện tích 500m2, showroom mới được thiết kế hiện đại, trưng bày hơn 1000 sản phẩm gốm sứ cao cấp từ các thương hiệu nổi tiếng trong và ngoài nước. Không gian được chia thành nhiều khu vực chuyên biệt: khu vực gốm sứ trang trí, khu vực đồ gia dụng, khu vực quà tặng và khu vực triển lãm các tác phẩm nghệ thuật gốm độc đáo. 

Showroom mới không chỉ là nơi trưng bày và bán hàng mà còn là không gian văn hóa, nơi khách hàng có thể tìm hiểu về lịch sử, kỹ thuật và nghệ thuật làm gốm truyền thống Việt Nam. Chúng tôi cũng tổ chức các workshop và lớp học làm gốm cho những ai yêu thích nghệ thuật này.

Đặc biệt, nhân dịp khai trương, chúng tôi có chương trình ưu đãi lớn với mức giảm giá lên đến 30% cho tất cả sản phẩm trong tháng đầu tiên.',
                'category' => 'events',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'views' => 156
            ],
            [
                'title' => 'Khuyến mãi 50% toàn bộ sản phẩm gốm sứ trang trí',
                'summary' => 'Nhân dịp Tết Nguyên Đán, chúng tôi áp dụng chương trình khuyến mãi lớn với mức giảm giá lên đến 50% cho tất cả sản phẩm gốm sứ trang trí.',
                'content' => 'Chương trình khuyến mãi "Tết sum vầy - Ưu đãi rộn ràng" được áp dụng từ ngày 1/2 đến 28/2, với mức giảm giá lên đến 50% cho tất cả sản phẩm gốm sứ trang trí bao gồm:

- Lọ hoa, bình hoa trang trí các loại
- Tượng phong thủy, tượng trang trí
- Đĩa, chén, bát nghệ thuật
- Đồ thờ cúng bằng gốm sứ
- Quà tặng lưu niệm

Ngoài ra, khách hàng mua từ 2 triệu đồng trở lên sẽ được tặng thêm 1 bộ ấm chén cao cấp. Mua từ 5 triệu đồng trở lên sẽ được miễn phí giao hàng tận nơi trong nội thành Hà Nội.

Đây là cơ hội tuyệt vời để bạn trang trí ngôi nhà hoặc tìm mua quà tặng ý nghĩa cho gia đình, bạn bè trong dịp Tết Nguyên Đán.',
                'category' => 'promotions',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'views' => 289
            ],
            [
                'title' => 'Workshop làm gốm thủ công cho trẻ em',
                'summary' => 'Tổ chức workshop làm gốm thủ công dành cho trẻ em từ 6-15 tuổi, giúp các bé phát triển tính sáng tạo và kỹ năng thực hành với nghệ thuật gốm truyền thống.',
                'content' => 'Workshop "Bàn tay nhỏ - Ước mơ lớn" được tổ chức vào các ngày cuối tuần, với sự hướng dẫn của các nghệ nhân gốm có kinh nghiệm. Chương trình được thiết kế phù hợp với lứa tuổi trẻ em từ 6-15 tuổi.

Nội dung workshop bao gồm:
- Giới thiệu về lịch sử và kỹ thuật làm gốm
- Hướng dẫn cách nhào đất sét và tạo hình cơ bản
- Thực hành làm những sản phẩm đơn giản như chén, đĩa nhỏ, tượng động vật
- Trang trí và vẽ họa tiết lên sản phẩm
- Nung và hoàn thiện sản phẩm (sau 1 tuần)

Mỗi buổi workshop kéo dài 3 tiếng, tối đa 15 trẻ em/buổi để đảm bảo chất lượng hướng dẫn. Phí tham gia 500.000đ/trẻ, bao gồm nguyên liệu, dụng cụ và sản phẩm hoàn thiện.

Hãy đăng ký ngay để con em bạn có cơ hội trải nghiệm nghệ thuật gốm truyền thống Việt Nam!',
                'category' => 'community',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'views' => 134
            ],
            [
                'title' => 'Triển lãm gốm sứ Việt Nam qua các thời kỳ',
                'summary' => 'Triển lãm đặc biệt giới thiệu về lịch sử phát triển của nghệ thuật gốm sứ Việt Nam từ thời cổ đại đến hiện đại với hơn 200 hiện vật quý hiếm.',
                'content' => 'Triển lãm "Gốm sứ Việt Nam - Hành trình qua thời gian" là sự kiện văn hóa quan trọng được tổ chức tại showroom chính của chúng tôi, với sự hợp tác của Bảo tàng Dân tộc học Việt Nam.

Triển lãm trưng bày hơn 200 hiện vật quý hiếm, chia thành các giai đoạn:

1. Thời kỳ tiền sử và cổ đại (3000 TCN - 939 SCN)
2. Thời kỳ phong kiến (939 - 1858)
3. Thời kỳ cận đại (1858 - 1945)  
4. Thời kỳ hiện đại (1945 - nay)

Đặc biệt, triển lãm còn có khu vực thể nghiệm nơi du khách có thể tự tay thử làm gốm theo các kỹ thuật truyền thống. Ngoài ra còn có các buổi thuyết minh chuyên sâu vào cuối tuần.

Thời gian: 15/3 - 15/5/2026
Địa điểm: Showroom chính - 123 Phố Hàng Bông, Hà Nội
Vé vào cửa: 50.000đ/người (miễn phí cho trẻ em dưới 12 tuổi)',
                'category' => 'events',
                'status' => 'published',
                'published_at' => now()->subDays(7),
                'views' => 87
            ],
            [
                'title' => 'Chương trình ưu đãi thành viên VIP mùa xuân',
                'summary' => 'Ra mắt chương trình thành viên VIP với nhiều ưu đãi đặc biệt dành cho khách hàng thân thiết trong mùa xuân 2026.',
                'content' => 'Nhằm tri ân khách hàng đã luôn tin tưởng và ủng hộ, chúng tôi chính thức ra mắt chương trình thành viên VIP với 3 hạng thành viên:

**THÀNH VIÊN ĐỒNG**
- Điều kiện: Mua hàng từ 2 triệu đồng
- Ưu đãi: Giảm 5% mọi đơn hàng, tích điểm x1.2

**THÀNH VIÊN BẠC**  
- Điều kiện: Mua hàng từ 5 triệu đồng
- Ưu đãi: Giảm 8% mọi đơn hàng, tích điểm x1.5, miễn phí giao hàng

**THÀNH VIÊN VÀNG**
- Điều kiện: Mua hàng từ 10 triệu đồng
- Ưu đãi: Giảm 12% mọi đơn hàng, tích điểm x2, ưu tiên mua sản phẩm giới hạn

Tất cả thành viên VIP đều được:
- Nhận thông tin sản phẩm mới trước 48h
- Tham gia các sự kiện độc quyền
- Hỗ trợ tư vấn 24/7
- Bảo hành mở rộng cho sản phẩm

Đăng ký ngay hôm nay để trở thành thành viên VIP và tận hưởng những ưu đãi đặc biệt!',
                'category' => 'promotions',
                'status' => 'published',
                'published_at' => now()->subDays(10),
                'views' => 245
            ]
        ];

        foreach ($newsData as $data) {
            News::create(array_merge($data, [
                'slug' => Str::slug($data['title']),
                'user_id' => $user->id
            ]));
        }

        // Tạo thêm một vài bài draft
        News::create([
            'title' => 'Hướng dẫn chăm sóc và bảo quản gốm sứ',
            'summary' => 'Các tips hữu ích để bảo quản và chăm sóc đồ gốm sứ luôn như mới.',
            'content' => 'Nội dung chi tiết về cách bảo quản gốm sứ...',
            'category' => 'community',
            'status' => 'draft',
            'slug' => 'huong-dan-cham-soc-va-bao-quan-gom-su',
            'user_id' => $user->id,
            'views' => 0
        ]);

        $this->command->info('News seeder completed successfully!');
    }
}
