<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?>
<section class="error-404-section" style="padding: 70px 15px; background: #f8fafc; min-height: 60vh;">
    <div class="container">
        <div style="max-width: 560px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 45px 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: 1px solid #eef2f6;">
            <div style="font-size: 72px; font-weight: 900; line-height: 1; color: #d70018; margin-bottom: 10px;">404</div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 12px;">Không tìm thấy trang yêu cầu</h1>
            <p style="font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 28px;">
                Liên kết bạn truy cập có thể đã thay đổi, bị xóa hoặc không tồn tại trên hệ thống NDN Mobile.
            </p>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo base_url(); ?>" class="btn btn-danger" style="background: #d70018; border-color: #d70018; border-radius: 8px; padding: 10px 22px; font-weight: 700;">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
                <a href="<?php echo base_url('san-pham'); ?>" class="btn btn-default" style="border-radius: 8px; padding: 10px 22px; font-weight: 600;">
                    <i class="fas fa-mobile-alt"></i> Xem sản phẩm
                </a>
            </div>
        </div>
    </div>
</section>

