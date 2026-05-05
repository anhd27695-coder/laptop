<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first();
        if (! $user) {
            if ($this->command) {
                $this->command->warn('PostSeeder: chưa có tài khoản user — hãy tạo user trước hoặc chạy seeder sau khi có dữ liệu users.');
            }

            return;
        }

        $tips = PostCategory::firstOrCreate(
            ['slug' => 'meo-huong-dan'],
            ['name' => 'Mẹo & hướng dẫn']
        );
        $tech = PostCategory::firstOrCreate(
            ['slug' => 'tin-cong-nghe'],
            ['name' => 'Tin công nghệ']
        );
        $promo = PostCategory::firstOrCreate(
            ['slug' => 'khuyen-mai'],
            ['name' => 'Khuyến mãi']
        );

        $samples = [
            [
                'slug' => '5-meo-chon-laptop-cho-sinh-vien',
                'post_category_id' => $tips->id,
                'title' => '5 mẹo chọn laptop cho sinh viên năm 2026',
                'published_at' => Carbon::parse('2026-03-20 09:00:00'),
                'content' => <<<'TXT'
Chọn laptop cho sinh viên không chỉ là nhìn vào thông số RAM hay chip — mà còn cân nhắc thời lượng pin, trọng lượng và nhu cầu học tập thực tế.

Ưu tiên màn hình ít nhất Full HD để đọc tài liệu lâu không mỏi mắt. Nếu học thiết kế hoặc lập trình, nên cân nhắc RAM từ 16 GB trở lên.

Ổ SSD giúp máy khởi động và mở ứng dụng nhanh hơn HDD rất nhiều — đây là khoản đầu tư đáng giá nhất trong tầm giá vừa phải.

Đừng quên kiểm tra chế độ bảo hành và hỗ trợ tại địa phương; sinh viên thường xuyên di chuyển nên một gói bảo hành rõ ràng sẽ yên tâm hơn.

Cuối cùng, so sánh giữa laptop mỏng nhẹ và máy có khả năng nâng cấp: nếu bạn dự định dùng 4–5 năm, chọn dòng có thể thêm RAM hoặc ổ lưu trữ sau này.
TXT
            ],
            [
                'slug' => 'ssd-nvme-va-sata-nen-chon-loai-nao',
                'post_category_id' => $tips->id,
                'title' => 'SSD NVMe và SATA: nên chọn loại nào?',
                'published_at' => Carbon::parse('2026-03-15 14:30:00'),
                'content' => <<<'TXT'
SSD SATA và NVMe đều nhanh hơn ổ cứng truyền thống, nhưng tốc độ và giá thành khác nhau rõ rệt.

SATA SSD phù hợp máy đời còn khe M.2 SATA hoặc ổ 2.5 inch; tốc độ đủ cho văn phòng, lướt web và tác vụ nhẹ.

NVMe gắn qua khe PCIe/M.2 cho băng thông cao — lý tưởng khi cài game nặng, chỉnh sửa video hoặc làm việc với file lớn.

Nếu bo mạch chỉ hỗ trợ một khe M.2 NVMe, hãy chọn dung lượng dư định (512 GB trở lên) để tránh phải thay sớm.

Tóm lại: ngân sách vừa phải và nhu cầu cơ bản → SATA vẫn ổn; cần hiệu năng cao và máy đời mới → ưu tiên NVMe Gen3/Gen4 tùy mainboard hỗ trợ.
TXT
            ],
            [
                'slug' => 'nexttech-tich-diem-2026',
                'post_category_id' => $promo->id,
                'title' => 'NextTech cập nhật chương trình tích điểm 2026',
                'published_at' => Carbon::parse('2026-03-10 10:00:00'),
                'content' => <<<'TXT'
Chúng tôi vui mừng thông báo các điều chỉnh nhỏ giúp bạn tích điểm minh bạch và đổi quà thuận tiện hơn khi mua sắm tại NextTech.

Điểm tích lũy được cộng sau khi đơn hàng hoàn tất (giao hàng thành công), áp dụng cho hầu hết sản phẩm trừ một số mặt hàng đặc biệt được ghi chú trên trang chi tiết.

Bạn có thể dùng điểm để giảm giá trực tiếp hoặc tham gia các đợt ưu đãi dành riêng cho thành viên — thông tin sẽ được gửi qua email đăng ký.

Hãy đăng nhập tài khoản và kiểm tra mục "Tích điểm" trên trang cá nhân để xem lịch sử và số dư hiện tại.

Cảm ơn bạn đã đồng hành cùng NextTech; chúng tôi tiếp tục lắng nghe góp ý để cải thiện trải nghiệm.
TXT
            ],
            [
                'slug' => 'xu-huong-linh-kien-pc-2026',
                'post_category_id' => $tech->id,
                'title' => 'Xu hướng linh kiện PC đáng chú ý năm 2026',
                'published_at' => Carbon::parse('2026-03-05 11:20:00'),
                'content' => <<<'TXT'
Thị trường linh kiện PC tiếp tục chuyển dịch sang hiệu năng trên từng watt điện: card đồ họa và CPU thế hệ mới nhấn mạnh tiết kiệm năng lượng khi chơi game hoặc render.

Bộ nhớ DDR5 ngày càng phổ biến ở phân khúc tầm trung, giúp đa nhiệm và tương lai nâng cấp dễ dàng hơn.

Nguồn máy tính có chứng nhận hiệu suất cao (80 Plus Gold/Platinum) được ưu tiên để đảm bảo ổn định khi cấp điện cho GPU công suất lớn.

Với người build máy lần đầu, nên xác định rõ ngân sách cho GPU và nguồn trước — hai hạng mục thường quyết định khung hiệu năng tổng thể.

Theo dõi blog NextTech để cập nhật bài so sánh và gợi ý cấu hình theo từng mức giá trong các tháng tới.
TXT
            ],
            [
                'slug' => 'bao-mat-tai-khoan-mua-hang-online',
                'post_category_id' => $tips->id,
                'title' => 'Bảo mật tài khoản khi mua hàng trực tuyến',
                'published_at' => Carbon::parse('2026-02-28 16:45:00'),
                'content' => <<<'TXT'
Mua sắm online tiện lợi nhưng bạn nên chủ động bảo vệ tài khoản: dùng mật khẩu mạnh, không trùng với dịch vụ khác, và bật xác thực hai lớp nếu có.

Chỉ đăng nhập trên trình duyệt hoặc ứng dụng chính thức; cảnh giác với link lạ gửi qua tin nhắn hoặc mạng xã hội.

Kiểm tra địa chỉ website (HTTPS, tên miền đúng) trước khi nhập thông tin thanh toán.

Sau mỗi phiên giao dịch, đăng xuất nếu dùng máy tính dùng chung và xóa cookie trình duyệt khi cần.

Nếu nghi ngờ có người truy cập trái phép, đổi mật khẩu ngay và liên hệ bộ phận hỗ trợ khách hàng để được hướng dẫn thêm.
TXT
            ],
        ];

        foreach ($samples as $row) {
            Post::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'post_category_id' => $row['post_category_id'],
                    'user_id' => $user->id,
                    'title' => $row['title'],
                    'content' => trim($row['content']),
                    'thumbnail' => null,
                    'is_published' => true,
                    'published_at' => $row['published_at'],
                ]
            );
        }
    }
}
