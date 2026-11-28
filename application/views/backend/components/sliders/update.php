<div class="content-wrapper" style="min-height: 454px;">
    <?php echo form_open_multipart('admin/sliders/update/'.$row['id']); ?>
        <section class="content-header">
            <h1><i class="glyphicon glyphicon-picture"></i> Sửa Sliders</h1>
            <div class="breadcrumb">
                <button name="THEM_NEW" type="submit" class="btn btn-primary btn-sm">
                        <span class="glyphicon glyphicon-floppy-save"></span> Lưu[Cập nhật]
                </button>
                <a class="btn btn-primary btn-sm" href="<?php echo base_url('admin/sliders'); ?>" role="button">
                    <span class="glyphicon glyphicon-remove"></span> Thoát
                </a>
            </div>
        </section>
        <section class="content">
          <!-- Info boxes -->
            <div class="row">
                <div class="col-md-12">
                    <div class="box">
                        <div class="box-body">
                           <div class="col-md-9">
                                <!--ND-->
                            <div class="form-group">
                                <label>Tên sliders<span class = "maudo">(*)</span></label>
                                <input type="text" name="name" placeholder="Tên sliders" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>">
                                <div class="error" id="password_error"><?php echo form_error('name')?></div>
                            </div>
                            <div class="form-group">
                                <label>Liên kết <span class = "maudo">(*)</span></label>
                                <input type="text" name="link" class="form-control" placeholder="http://link.com" value="<?php echo htmlspecialchars($row['link']); ?>">
                                <div class="error" id="password_error"><?php echo form_error('link')?></div>
                            </div>

                            <!--/.ND-->
                           </div>
                           <div class="col-md-3">
                               <div class="form-group">
                                <label>Hình ảnh <span class = "maudo">(*)</span></label>
                                <input type="file" name="img" class="form-control">
                                <div class="error" id="password_error"><?php echo form_error('img')?></div>
                            </div>
                            <div class="form-group">
                                <label>Trạng thái</label>
                                <select name="status" class="form-control">
                                    <option value="1" <?php if($row['status'] == 1) {echo 'selected';}?> >Hoạt động</option>
                                    <option value="0" <?php if($row['status'] == 0) {echo 'selected';}?>>Ngừng hoạt động</option>
                                </select>
                            </div>
                           </div>
                        </div>
                    </div><!-- /.box -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </section><!-- /.content -->
    <?php echo form_close(); ?>         
</div>