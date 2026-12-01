<div class="content-wrapper">
    <section class="content">
    	<div class="full-screen" style="min-height: 549px; background: #fff; border-radius: 10px;">
			<div class="center text-center" style="padding: 8% 20px;">
				<?php if (!empty($is_404)): ?>
					<h1 style="font-size: 56px; font-weight: 800; color: #d70018; margin-bottom: 10px;">404</h1>
					<h3 style="color: #1e293b; font-weight: 700; margin-top: 0;">Rất tiếc, trang bạn tìm không tồn tại !</h3>
					<p style="color: #64748b; margin: 12px 0 22px;">Đường dẫn quản trị bạn truy cập không hợp lệ hoặc đã bị thay đổi.</p>
				<?php else: ?>
					<h1 style="font-size: 56px; font-weight: 800; color: #d70018; margin-bottom: 10px;">403</h1>
					<h3 style="color: #1e293b; font-weight: 700; margin-top: 0;">403 - Không có quyền truy cập</h3>
					<p style="color: #64748b; margin: 12px 0 22px;">Tài khoản của bạn không có quyền thực hiện chức năng này. Vui lòng liên hệ Quản trị viên cấp cao.</p>
				<?php endif; ?>
				<a href="<?php echo base_url() ?>admin" class="btn btn-danger">
					<i class="fa fa-home"></i> Quay lại trang chủ quản trị
				</a>
			</div>
		</div>
    </section>
</div>