<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="glyphicon glyphicon-picture"></i> Thùng rác sliders</h1>
		<div class="breadcrumb">
			<a class="btn btn-primary btn-sm" href="<?php echo base_url('admin/sliders'); ?>" role="button">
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
					<div class="box-body">
						<?php  if($this->session->flashdata('success')):?>
	                        <div class="row">
	                            <div class="alert alert-success">
	                                <?php echo $this->session->flashdata('success'); ?>
	                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	                            </div>
	                        </div>
	                    <?php  endif;?>
						<div class="row">
							<!--ND-->
							<div class="table-responsive">
								<table class="table table-hover table-bordered">
									<thead>
										<tr>
											<th class="text-center">ID</th>
											<th>Hình</th>
											<th>Tên sliders</th>
											<th>Liên kết</th>
											<th class="text-center">Khôi phục</th>
											<th class="text-center">Xóa VV</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($list as $row): ?>
										<tr>
											<td class="text-center"><?php echo $row['id'] ?></td>
											<td style="width:100px">
												<img src="<?php echo base_url('public/images/banners/' . $row['img']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="img-responsive">
											</td>
											<td><?php echo htmlspecialchars($row['title']); ?></td>
											<td><?php echo htmlspecialchars($row['link']); ?></td>
											<?php if($user['role']==1): ?>
												<td class="text-center">
													<a class="btn btn-success btn-xs" href="<?php echo base_url('admin/sliders/restore/'.$row['id']); ?>" role="button">
														<span class="glyphicon glyphicon-edit"></span> Khôi phục
													</a>
												</td>
												<td class="text-center">
													<a class="btn btn-danger btn-xs" href="<?php echo base_url('admin/sliders/delete/'.$row['id']); ?>" onclick="return confirm('Xác nhận xóa vĩnh viễn slider này?');" role="button">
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