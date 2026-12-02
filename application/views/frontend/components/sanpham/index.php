<section id="product-all" class="collection-page" style="background-color: #f8fafc; padding: 25px 0 50px 0;">
    <div class="container">
        <!-- Breadcrumb Hiện Đại -->
        <div class="breadcrumbs-modern mb-3" style="font-size: 13.5px; color: #64748b; margin-bottom: 20px;">
            <a href="<?php echo base_url(); ?>" style="color: #64748b; text-decoration: none;"><i class="fa fa-home"></i> Trang chủ</a>
            <span style="margin: 0 8px; color: #cbd5e1;">/</span>
            <span style="color: #0f172a; font-weight: 700;"><?php echo isset($page_title_custom) ? $page_title_custom : 'Tất cả sản phẩm'; ?></span>
        </div>

        <?php 
            if(isset($is_sale_page) && $is_sale_page) {
                $base_filter_url = base_url('khuyen-mai');
            } else if(isset($is_hot_page) && $is_hot_page) {
                $base_filter_url = base_url('ban-chay');
            } else {
                $base_filter_url = base_url('san-pham');
            }
        ?>

        <div class="row">
            <!-- Sidebar: Bộ lọc thông minh & hiện đại -->
            <aside class="col-md-3 col-sm-12">
                <!-- 1. Lọc theo thương hiệu nổi bật -->
                <div class="filter-sidebar-card">
                    <div class="filter-sidebar-header">
                        <i class="fa fa-mobile"></i> Thương hiệu
                    </div>
                    <ul class="filter-brand-pills">
                        <?php if(!empty($categories)): ?>
                            <?php foreach($categories as $cat): ?>
                                <li>
                                    <a href="<?php echo base_url('san-pham/'.$cat['link']); ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- 2. Lọc theo mức giá -->
                <div class="filter-sidebar-card">
                    <div class="filter-sidebar-header">
                        <i class="fa fa-filter"></i> Khoảng giá
                    </div>
                    <ul class="filter-price-list">
                        <li class="<?php echo empty($current_price) ? 'active' : ''; ?>">
                            <a href="<?php echo $base_filter_url; ?>">
                                <span>Tất cả mức giá</span>
                                <i class="fa <?php echo empty($current_price) ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                            </a>
                        </li>
                        <li class="<?php echo ($current_price == '0-5000000') ? 'active' : ''; ?>">
                            <a href="<?php echo $base_filter_url; ?>?price=0-5000000">
                                <span>Dưới 5 triệu</span>
                                <i class="fa <?php echo ($current_price == '0-5000000') ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                            </a>
                        </li>
                        <li class="<?php echo ($current_price == '5000000-10000000') ? 'active' : ''; ?>">
                            <a href="<?php echo $base_filter_url; ?>?price=5000000-10000000">
                                <span>5 - 10 triệu</span>
                                <i class="fa <?php echo ($current_price == '5000000-10000000') ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                            </a>
                        </li>
                        <li class="<?php echo ($current_price == '10000000-20000000') ? 'active' : ''; ?>">
                            <a href="<?php echo $base_filter_url; ?>?price=10000000-20000000">
                                <span>10 - 20 triệu</span>
                                <i class="fa <?php echo ($current_price == '10000000-20000000') ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                            </a>
                        </li>
                        <li class="<?php echo ($current_price == '20000000-500000000') ? 'active' : ''; ?>">
                            <a href="<?php echo $base_filter_url; ?>?price=20000000-500000000">
                                <span>Trên 20 triệu</span>
                                <i class="fa <?php echo ($current_price == '20000000-500000000') ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                            </a>
                        </li>
                    </ul>

                    <?php if(!empty($current_price)): ?>
                        <div style="text-align: center; margin-top: 15px;">
                            <a href="<?php echo $base_filter_url; ?>" class="clear-filter-btn">
                                <i class="fa fa-times-circle"></i> Xóa bộ lọc giá
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 3. Cam kết dịch vụ NDN Mobile -->
                <div class="filter-sidebar-card hidden-xs" style="background: linear-gradient(135deg, #fff5f5, #ffffff); border-color: #fee2e2;">
                    <div style="font-weight: 700; color: #d70018; margin-bottom: 10px; font-size: 14px;">
                        <i class="fa fa-shield"></i> Cam kết NDN Mobile
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 12.5px; color: #475569; line-height: 1.8;">
                        <li><i class="fa fa-check text-success" style="color:#10b981; margin-right: 6px;"></i> 100% Chính hãng nguyên seal</li>
                        <li><i class="fa fa-check text-success" style="color:#10b981; margin-right: 6px;"></i> Bảo hành 12 tháng chính hãng</li>
                        <li><i class="fa fa-check text-success" style="color:#10b981; margin-right: 6px;"></i> 1 đổi 1 trong 30 ngày</li>
                        <li><i class="fa fa-check text-success" style="color:#10b981; margin-right: 6px;"></i> Giao hàng hỏa tốc 2 giờ</li>
                    </ul>
                </div>
            </aside>

            <!-- Nội dung chính: Danh sách sản phẩm -->
            <div class="col-md-9 col-sm-12">
                <div class="collection-main-card">
                    <!-- Header bộ sưu tập -->
                    <div class="collection-hero-header">
                        <h1>
                            <?php if(isset($is_sale_page) && $is_sale_page): ?>
                                <i class="fa fa-bolt" style="color: #ff9800;"></i> SẢN PHẨM KHUYẾN MÃI HOT
                            <?php elseif(isset($is_hot_page) && $is_hot_page): ?>
                                <i class="fas fa-crown" style="color: #f59e0b;"></i> TOP SẢN PHẨM BÁN CHẠY
                            <?php else: ?>
                                TẤT CẢ SẢN PHẨM 
                            <?php endif; ?>
                            <span class="product-count-badge">
                                <?php echo isset($total) ? $total : count($list); ?> sản phẩm
                            </span>
                        </h1>
                        
                        <!-- Bộ chọn sắp xếp hiện đại (dùng chung) -->
                        <?php $this->load->view('frontend/components/sanpham/_sort_control'); ?>
                    </div>

                    <!-- Lưới danh sách sản phẩm -->
                    <div id="list-product">
                        <div class="row">
                            <?php if(count($list) == 0): ?>
                                <div class="col-md-12 text-center" style="padding: 60px 20px;">
                                    <div style="width: 80px; height: 80px; line-height: 80px; border-radius: 50%; background: #f1f5f9; margin: 0 auto 15px; color: #94a3b8; font-size: 32px;">
                                        <i class="fa fa-search"></i>
                                    </div>
                                    <h4 style="font-weight: 700; color: #334155;">Không tìm thấy sản phẩm phù hợp</h4>
                                    <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Hãy thử chọn khoảng giá khác hoặc quay lại danh mục tất cả sản phẩm.</p>
                                    <a href="<?php echo base_url('san-pham'); ?>" class="btn btn-danger" style="border-radius: 8px; font-weight: 700; padding: 9px 20px; background: #d70018; border-color: #d70018;">
                                        Xem tất cả sản phẩm
                                    </a>
                                </div>
                            <?php else : ?>
                                <?php foreach ($list as $sp) :?>
                                    <div class="col-md-4 col-sm-6 col-xs-6" style="margin-bottom: 25px;">
                                        <div class="product-card-luxury">
                                            <!-- Floating Actions (Wishlist & So sánh) -->
                                            <div class="card-actions-float">
                                                <button type="button" class="btn-action-circle" title="Thêm vào yêu thích" onclick="toggleWishlist(<?php echo $sp['id']; ?>)">
                                                    <i class="far fa-heart"></i>
                                                </button>
                                                <a href="<?php echo base_url('so-sanh/them/'.$sp['id']); ?>" class="btn-action-circle" title="So sánh cấu hình">
                                                    <i class="fas fa-exchange-alt"></i>
                                                </a>
                                            </div>

                                            <!-- Nhãn giảm giá -->
                                            <?php if($sp['sale'] > 0) :?>
                                                <span class="product-sale-pill">
                                                    Giảm <?php echo $sp['sale']; ?>%
                                                </span>
                                            <?php endif; ?>

                                            <!-- Ảnh sản phẩm -->
                                            <div class="product-img-box">
                                                <a href="<?php echo base_url($sp['alias']); ?>" title="<?php echo htmlspecialchars($sp['name']); ?>" style="display:flex; align-items:center; justify-content:center; width:100%; height:100%;">
                                                    <img src="<?php echo base_url(); ?>public/images/products/<?php echo $sp['avatar']; ?>" alt="<?php echo htmlspecialchars($sp['name']); ?>" loading="lazy">
                                                </a>
                                            </div>

                                            <!-- Tiêu đề sản phẩm -->
                                            <a href="<?php echo base_url($sp['alias']); ?>" title="<?php echo htmlspecialchars($sp['name']); ?>" style="text-decoration: none;">
                                                <h3 class="product-name"><?php echo $sp['name']; ?></h3>
                                            </a>

                                            <!-- Khối giá -->
                                            <div class="product-price-box">
                                                <?php if($sp['sale'] > 0) :?>
                                                    <span class="price-current"><?php echo number_format($sp['price_sale']); ?>₫</span>
                                                    <span class="price-original"><?php echo number_format($sp['price']); ?>₫</span>
                                                <?php else: ?>
                                                    <span class="price-current"><?php echo number_format($sp['price']); ?>₫</span>
                                                <?php endif;?>
                                            </div>

                                            <!-- Footer thẻ: Đã bán & Xem chi tiết -->
                                            <div class="product-footer-bar">
                                                <span>
                                                    <i class="fa fa-shopping-cart" style="color: #94a3b8;"></i> Đã bán: <b><?php echo $sp['number_buy']; ?></b>
                                                </span>
                                                <a href="<?php echo base_url($sp['alias']); ?>" class="btn-view-detail">
                                                    Chi tiết <i class="fa fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Phân trang hiện đại -->
                        <?php if(!empty($strphantrang)): ?>
                            <div class="text-center mt-4" style="margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                                <ul class="pagination-modern">
                                    <?php echo $strphantrang; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>