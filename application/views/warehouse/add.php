<link rel="stylesheet" href="<?php echo base_url(); ?>assets/kialap/style/order.css">
<div class="section__content section__content--p30">
	<div class="container-fluid">
		<div class="row">
			<!--<br><br> -->
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="breadcome-list single-page-breadcome shadow">
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<div class="breadcome-heading"> </div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<ul class="breadcome-menu"> </ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div><!-- Main content -->
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<!-- left column -->
				<div class="col-md-12">
					<!-- general form elements -->
					<div class="card card-primary">
						<div class="card-header">
							<h3 class="card-title">Add Warehouse</h3>
						</div>
						<form id="add-product" role="form" action="<?php echo base_url('Warehouse/add_data') ?>" method="post" enctype="multipart/form-data" class="add-warehouse" autocomplete="off">
							<div class="card-body">
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label>Code Warehouse</label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22"> <input name="code_warehouse" type="text" class="form-control" placeholder="Code Warehouse"> <small class="form-text text-muted"><?php echo form_error('code_warehouse');  ?></small> </div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label>Name Warehouse</label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22"> <input name="name_warehouse" type="text" class="form-control" placeholder="Name Warehouse"> <small class="form-text text-muted"><?php echo form_error('name_warehouse');  ?></small> </div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label>Name Company</label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22"> <input name="name_company" type="text" class="form-control" placeholder="Name Company"> <small class="form-text text-muted"><?php echo form_error('name_company');  ?></small> </div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label>Limit Antrian</label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22"> <input name="limit_queue" type="text" class="form-control" placeholder="Limit Antrian"> <small class="form-text text-muted"><?php echo form_error('limit_queue');  ?></small> </div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label>Toleran Antrian</label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22"> <input name="tolerant_queue" type="text" class="form-control" placeholder="Toleran Antrian"> <small class="form-text text-muted"><?php echo form_error('tolerant_queue');  ?></small> </div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label>Gudang Induk</label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22">
											<select name="view_parent" class="form-control" id="view_parent" disabled>
												<option value="0">-select-</option>
												<?php foreach ($parent_list as $parent) { ?>
													<option value="<?php echo $parent->id ?>" <?php if ($parent->id == $id) echo ("selected") ?>><?php echo $parent->name_warehouse ?></option>
												<?php } ?>
											</select> <span class="text-error" id="txt_parent_warehouse"></span>
											<input type="hidden" id="parent_warehouse" name="parent_warehouse" value="<?php echo $id ?>" />
										</div>
									</div>
								</div> <br>
								<div class="row">
									<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
										<div class="input-mask-title"> <label></label> </div>
									</div>
									<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
										<div class="input-mark-inner mg-b-22"> <a href="<?php echo base_url('Warehouse') ?>" class="btn btn-danger" style="margin-left: 5px;">Cancel</a> <button type="submit" class="btn btn-primary waves-effect waves-light">Add</button> </div>
									</div>
								</div>
						</form>
					</div> <!-- /.card -->
					<!-- /.card -->
				</div>
				<!--/.col (left) -->
				<!-- /.card -->
			</div>
			<!--/.col (right) -->
		</div> <!-- /.row -->
	</section>
</div>
<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/gijgo.min.js"></script>
<link href="<?php echo base_url(); ?>assets/css/gijgo.min.css" rel="stylesheet" type="text/css" /><!-- <link href="https://cdn.jsdelivr.net/npm/gijgo@1.9.10/css/gijgo.min.css" rel="stylesheet" type="text/css" /> -->
<script>
	var loadFile = function(event) {
		var output = document.getElementById('output');
		output.src = URL.createObjectURL(event.target.files[0]);
	};
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$('#price_product').autoNumeric('init', {
			decimalCharacterAlternative: '&',
			aSep: '.',
			aDec: ',',
			aForm: true,
			vMax: '999999999',
			vMin: '-999999999'
		});
		$('#cogs').autoNumeric('init', {
			decimalCharacterAlternative: '&',
			aSep: '.',
			aDec: ',',
			aForm: true,
			vMax: '999999999',
			vMin: '-999999999'
		});
		$('#weight').autoNumeric('init', {
			decimalCharacterAlternative: '&',
			aSep: '.',
			aDec: ',',
			aForm: true,
			vMax: '9999',
			vMin: '-9999'
		});
		$('#stock').autoNumeric('init', {
			decimalCharacterAlternative: '&',
			aSep: '.',
			aDec: ',',
			aForm: true,
			vMax: '9999',
			vMin: '-9999'
		});
		$('#grosir').autoNumeric('init', {
			decimalCharacterAlternative: '&',
			aSep: '.',
			aDec: ',',
			aForm: true,
			vMax: '999999999',
			vMin: '-999999999'
		});
	});
</script>