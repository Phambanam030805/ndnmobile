<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="glyphicon glyphicon-text-background"></i> Thùng rác bài viết</h1>
		<div class="breadcrumb">
			<a class="btn btn-primary btn-sm" href="<?php echo base_url('admin/content'); ?>" role="button">
				<span class="glyphicon glyphicon-remove do_nos"></span> Thoát
			</a>
		</div>
	</section>
	<!-- Main content -->
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box" id="view">
					<div class="box-header with-border">
						<!-- /.box-header -->
						<div class="box-body">
							<?php  if($this->session->flashdata('success')):?>
								<div class="row">
									<div class="alert alert-success">
										<?php echo $this->session->flashdata('success'); ?>
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
									</div>
								</div>
							<?php  endif;?>
							<div class="row" style='padding:0px; margin:0px;'>
								<!--ND-->
								<div class="table-responsive">
									<table class="table table-hover table-bordered">
										<thead>
											<tr>
												<th class="text-center">ID</th>
												<th class="text-center" style="width: 150px;">Hình</th>
												<th class="text-center">Tên bài viết</th>
												<th class="text-center">Ngày đăng</th>
												<th class="text-center">Người đăng</th>
												<th class="text-center" colspan="2">Thao tác</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($list as $row): 
												$imgSrc = (!empty($row['img']) && (strpos($row['img'], 'http://') === 0 || strpos($row['img'], 'https://') === 0))
													? $row['img']
													: (!empty($row['img']) ? base_url('public/images/posts/' . $row['img']) : base_url('public/images/favicon.svg'));
											?>
												<tr>
													<td class="text-center"><?php echo $row['id'] ?></td>
													<td>
														<img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="img-responsive">
													</td>
													<td><?php echo htmlspecialchars($row['title']); ?></td>
													<td><?php echo !empty($row['created_at']) ? $row['created_at'] : '---'; ?></td>
													<td><?php $name=$this->Mnguoidung->user_name($row['created_by']); echo htmlspecialchars($name); ?></td>
													<?php if($user['role']==1): ?>
														<td class="text-center">
															<a class="btn btn-success btn-xs" href="<?php echo base_url('admin/content/restore/'.$row['id']); ?>" role="button">
																<span class="glyphicon glyphicon-edit"></span> Khôi phục
															</a>
														</td>
														<td class="text-center">
															<a class="btn btn-danger btn-xs" href="<?php echo base_url('admin/content/delete/'.$row['id']); ?>" onclick="return confirm('Xác nhận xóa vĩnh viễn bài viết này?');" role="button">
																<span class="glyphicon glyphicon-trash"></span> Xóa VV
															</a>
														</td>
													<?php else: ?>
														<td class="text-center" colspan="2">
															<p class="fa fa-lock" style="color:red"> Không đủ quyền</p>
														</td>
													<?php endif; ?>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
								<div class="row">
									<div class="col-md-12 text-center">
										<ul class="pagination">
											<?php echo $strphantrang ?>
										</ul>
									</div>
								</div>
								<!-- /.ND -->
							</div>
						</div><!-- ./box-body -->
					</div><!-- /.box -->
				</div>
				<!-- /.col -->
			</div>
			<!-- /.row -->
		</section>
		<!-- /.content -->
</div><!-- /.content-wrapper -->