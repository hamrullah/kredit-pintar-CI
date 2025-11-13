<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<div class="content-header">
  <div class="container-fluid" style="margin-top: 8px;">
    <div class="row mb-2">
      <div class="col-lg-4">
        <ol class="breadcrumb">
          <li class="breadcrumbs-joy"><a style="font-family: 'Source Sans Pro',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol'; font-size: 32px;  font-weight: bold;" href="#"><?php echo $title; ?></a></li>
        </ol>
      </div>
      <div class="col-lg-8">
        <div class="row float-right">
          <a href="<?php echo base_url('Warehouse/addWarehouseParent') ?>">
            <button type="button" class="btn btn-default btn-sm">
              <i class="fa fa-add" aria-hidden="true"></i> Add Warehouse
            </button>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card card-secondary card-outline card-outline-tabs">
          <!-- <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">Status</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">Pembayaran</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-tabs-one-messages-tab" data-toggle="pill" href="#custom-tabs-one-messages" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="false">Wilayah</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#custom-tabs-one-settings" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Setting</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#custom-tabs-one-uploads" role="tab" aria-controls="custom-tabs-one-uploads" aria-selected="false">Import</a>
              </li>
            </ul>
          </div> -->
          <div class="card-body">
            <div class="tab-content" id="custom-tabs-one-tabContent">
              <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                <div class="col-lg-12">
                  <div class="row">
                    <div class="col-md-3">
                      <input type="text" class="form-control form-control-sm" id="name_warehouse" name="name_warehouse" placeholder="Name Warehouse">
                    </div>
                    <div class="col-md-2">
                      <button type="submit" class="btn btn-custon-four btn-default btn-sm" id="search-data-by-name-warehouse">
                        <i class="fa fa-filter" aria-hidden="true"></i> Search
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /.card -->
      </div>
    </div>
  </div>
  <?php echo $this->session->flashdata('notice'); ?>
  <div class="row">
    <div class="col-md-12">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-striped projects" id="data">
                  <thead>
                    <tr>
                      <th data-field="id" class="no">No</th>
                      <th data-field="name" data-editable="true" class="code_warehouse">Code Warehouse</th>
                      <th data-field="email" data-editable="true" class="name_warehouse">Name Warehouse</th>
                      <th data-field="email" data-editable="true" class="name_warehouse">Company</th>
                      <th data-field="email" data-editable="true" class="name_warehouse">Limit Antrian</th>
                      <th data-field="email" data-editable="true" class="name_warehouse">Toleran Antrian</th>
                      <th data-field="email" data-editable="true" class="created_date">Created Date</th>
                      <th data-field="email" data-editable="true" class="updated_date">Status</th>
                      <th data-field="action">Action</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
              <div class="card-tools text-center" id="pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="konfirmasi_hapus" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-close-area modal-close-df">
          <a class="close" data-dismiss="modal" href="#" style="margin: 1rem 1rem 0 0;"><i class="fa fa-times"></i></a>
        </div>
        <div class="modal-body">
          <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>
          <h2>Warning</h2>
          <p style="font-size: 18px;">
            <span id="modal-message"></span><b id="modal-name"></b><span>?</span>
          </p>
        </div>
        <div class="modal-footer">
          <a class="btn btn-danger btn-ok" style="background-color: red; cursor:pointer;" id="hapus_data">Submit</a>
          <a class="btn btn-primary" style=" cursor:pointer;" data-dismiss="modal">Cancel</a>
        </div>
      </div>
    </div>
  </div>

  <div id="konfirmasi_hapus_aktif" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-close-area modal-close-df">
          <a class="close" data-dismiss="modal" href="#" style="margin: 1rem 1rem 0 0;"><i class="fa fa-times"></i></a>
        </div>
        <div class="modal-body">
          <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>
          <h2>Warning</h2>
          <p style="font-size: 18px;">
            <span id="modal-message_aktif"></span><b id="modal-name_aktif"></b><span>?</span>
          </p>
        </div>
        <div class="modal-footer">
          <a class="btn btn-danger btn-ok" style="background-color: red; cursor:pointer;" id="hapus_data_aktif">Submit</a>
          <a class="btn btn-primary" style=" cursor:pointer;" data-dismiss="modal">Cancel</a>
        </div>
      </div>
    </div>
  </div>
  <div id="PrimaryModalhdbgclEdit" class="modal modal-adminpro-general default-popup-PrimaryModal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header header-color-modal bg-color-1">
          <h4 class="modal-title">Tambah Qty Gudang</h4>
          <div class="modal-close-area modal-close-df">
            <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
          </div>
        </div>
        <div class="modal-body">
          <form id="add-product" action="<?php echo base_url('Warehouse/updateQty') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off">
            <div class="row clearfix">

              <div class="col-sm-12" align="left">
                <a>Qty <font color=red>*</font> </a>
                <p>
                  <input type="text" class="form-control" name="qty" id="qty" placeholder="Qty">
                  <span class="text-error" id="txt_qty"></span>

              </div>

              <div class="col-sm-12" align="left">

                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <span class="text-error" id="txt_alamat_edit"></span>
                <input type="hidden" name="id_wr" id="id_wr">
              </div>
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn bg-blue waves-effect" data-dismiss="modal" href="#">Kembali</button>
          <button type="button" class="btn bg-blue waves-effect" id="send_edit">Tambah</button>
          <button type="submit" class="btn bg-blue waves-effect" style="display:none;" id="kirim_edit">Tambah</button>
        </div>
        </form>
      </div>
    </div>
  </div>

</section>

<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js-data/warehouse/get-index.js" id="date" data-start="<?php echo date('d-m-Y', strtotime($start)); ?>" data-end="<?php echo date('d-m-Y', strtotime($end)); ?>"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/xlsx.full.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/jszip.js"></script>
<script type="text/javascript">
  setTimeout(function() {
    $("div.alert").remove();
  }, 5000);

  $('#PrimaryModalhdbgclEdit').on('show.bs.modal', function(e) {
    var id = $(e.relatedTarget).data('id');

    $(e.currentTarget).find('#id_wr').val(id);
  });

  $("#send_edit").click(function() {
    if ($('#qty').val().length < 1) {
      $('#txt_qty').text('Qty is empty');
    } else {
      $('#txt_qty').text('');
    }
    if ($('#qty').val().length > 0) {
      $("#kirim_edit").click();
    }
  });
</script>