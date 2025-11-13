<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<link rel='stylesheet' href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css">


<style>
  a.nav-link {

    color: #a5a5a5;

    text-decoration: none;

    background-color: transparent;

  }


  .card-secondary.card-outline-tabs>.card-header a.active {

    border-top: 3px solid #505254;

    color: #505254;

  }
</style>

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

          <a href="<?php echo base_url('Karyawan/getAdd'); ?>">

            <button type="button" class="btn btn-default btn-sm">

              <i class="fa fa-add" aria-hidden="true"></i> Tambah Pegawai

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

          <div class="card-header p-0 border-bottom-0">

            <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">

              <li class="nav-item">

                <a class="nav-link" id="custom-tabs-one-messages-tab" data-toggle="pill" href="#custom-tabs-one-messages" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="false"><i class="fas fa-city"></i></a>

              </li>







            </ul>

          </div>

          <div class="card-body">

            <div class="tab-content" id="custom-tabs-one-tabContent">

              <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">

                <div class="col-lg-12">

                  <div class="row">

                    <div class="col-md-3">

                      <div class="form-group">

                        <input type="text" class="form-control form-control-sm" id="code_manifest" name="code_manifest" placeholder="Parameter">

                      </div>

                    </div>

                    <div class="col-md-2">

                      <div class="form-group">

                        <select class="form-control form-control-sm" name="status" id="id_filter">

                          <option value="">--Filter--</option>

                          <option value="1">Bast Pengiriman</option>
                          <?php if ($this->session->userdata('role') == "SUPER ADMIN") : ?>
                            <option value="8">Provinsi</option>
                          <?php endif ?>

                          <option value="2">Kabupaten</option>
                          <option value="3">Kecamatan</option>
                          <option value="4">Kelurahan</option>
                          <option value="5">Driver</option>
                          <option value="6">Truck</option>
                          <option value="7">Gudang</option>

                        </select>

                      </div>

                    </div>

                    <div class="col-md-4">

                      <div class="row float-center">

                        <div class="col-md-4 col-6">

                          <div class="form-group">

                            <button type="submit" class="btn btn-custon-four btn-default btn-sm" id="filter-manifest">

                              <i class="fa fa-filter" aria-hidden="true"></i> Search

                            </button>

                          </div>

                        </div>



                      </div>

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



    <div class="row">

      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

        <?php echo $this->session->flashdata('notice'); ?>

        <?php echo $this->session->flashdata('successMessageInsert'); ?>

        <?php echo $this->session->flashdata('errorMessageInsert'); ?>

        <?php echo $this->session->flashdata('successMessageUpdate'); ?>

        <?php echo $this->session->flashdata('errorMessageUpdate'); ?>

        <?php echo $this->session->flashdata('errorMessageDataNotfound'); ?>

        <?php if ($this->session->flashdata('errorMessageDataNotfoundArray')) {

          $errorMessageDataNotfound = $this->session->flashdata('errorMessageDataNotfoundArray');

          echo '<div class="alert alert-danger alert-mg-b alert-success-style4 alert-st-bg3">

                                <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">

                                    <span class="icon-sc-cl" aria-hidden="true">&times;</span>

                                </button>

                                <i class="fa fa-times edu-danger-error admin-check-pro admin-check-pro-clr3" aria-hidden="true"></i>';

          for ($i = 0; $i < count($errorMessageDataNotfound); $i++) {

            echo '<p><strong>Danger! </strong> nama product <span style="color: red;">' . $errorMessageDataNotfound[$i]['name_product'] . '</span> dan variant <span style="color: red;">' . $errorMessageDataNotfound[$i]['variant'] . '</span> tidak ditemukan di Master Product.</p>';
          }

          echo '</div>';
        } ?>

        <div class="product-status-wrap shadow">





        </div>

      </div>

    </div>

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
                        <th data-field="id"  align="center" class="no"><b>No</b></th>
                        <th data-field="code_product"  align="center"><b>NIP</b></th>
                        <th data-field="phone" data-editable="true" class="berat">Nama Pegawai</th>
                        <th data-field="phone" data-editable="true" class="berat">NIK</th>
                        <th data-field="phone" data-editable="true" class="berat">Phone</th>
                        <th data-field="phone" data-editable="true" class="berat">Alamat</th>
                        <th data-field="email" data-editable="true" class="name_product">Jabatan</th>
                        <th data-field="email" data-editable="true" class="name_product">Gaji Pokok</th>
                        <th data-field="email" data-editable="true" class="name_product">Status</th>
                        <th data-field="action"><b>Action</b></th>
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
  </div>


  <div id="konfirmasi_hapus" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Warning</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="add-product" action="<?php echo base_url('Bastmtg/deleteBastMtg') ?>" method="get" enctype="multipart/form-data" class="add-department" autocomplete="off">
            <center>
              <p style="font-size: 16px;">
                <span id="modal-message"></span><b id="modal-name"></b><span> ?<br>
                  <input type="hidden" name="id" id="modal-href"></span></a>
              </p>


              <div class="custom-control custom-checkbox">
                <p style="font-size: 16px;">Are you sure you want to cancel Antrian ?&emsp;&emsp;&emsp;
                  <input type="checkbox" class="custom-control-input" id="customCheck1" name="queue" value="1">
                  <label class="custom-control-label" for="customCheck1">Yes</label>
                <p>
              </div>
            </center>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger btn-ok" style="background-color: red; cursor:pointer;" type="submit">Submit</button>
          <a class="btn btn-primary" style=" cursor:pointer;" data-dismiss="modal">Cancel</a>
        </div>
        </form>
      </div>
    </div>
  </div>


  <div class="modal fade" id="gd1kmodal">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">
            UPDATE DATA
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="form" class="form-horizontal" action="">
          <div class="modal-body">

            <div class="row">
              <input type="hidden" name="id">
              <div class="col-sm-4">
                <label class="col-sm-12 control-label">Nomor Bast</label>
                <input type="text" id="bast_no" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">Kecamatan</label>
                <input type="text" id="kecamatan" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">Driver</label>
                <input type="text" id="driver" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">Warehouse</label>
                <input type="text" id="warehouse" class="form-control" disabled>
                <br>
              </div>
              <div class="col-sm-4">
                <label class="col-sm-12 control-label">Provinsi</label>
                <input type="text" id="provinsi" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">Kelurahan</label>
                <input type="text" id="kelurahan" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">No Truck</label>
                <input type="text" id="no_police" class="form-control" disabled>
                <br>

                <label class="col-sm-12 control-label">Date Shipping</label>
                <input type="text" id="date_shipping" name="date_shipping" class="form-control" disabled>
              </div>

              <div class="col-sm-4">
                <label class="col-sm-12 control-label">Kabupaten</label>
                <input type="text" id="kabupaten" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">Quantity</label>
                <input type="text" id="qty" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">Expedisi</label>
                <input type="text" id="expedition" class="form-control" disabled>
                <br>
                <label class="col-sm-12 control-label">GD1K NO</label>
                <input type="text" id="gd1k" name="gd1k_no" class="form-control">
                <input type="hidden" id="id_bast" name="id" class="form-control">
              </div>

            </div>
          </div>
          <div class="modal-footer">
            <button type="button" id="btnUpdate" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>



  <div id="myModalNotifikasi" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Warning</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="notifikasi_bast">Tidak Bisa Melakukan Aksi Karena Bast Telah Terkirim</div>
        </div>
      </div>
    </div>

</section>
<div id="myModalNotifikasiAksi" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Warning</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="notifikasi_bast">Tidak Bisa Melakukan Aksi Karena Anda Tidak Punya Akses</div>
      </div>
    </div>
  </div>



  <script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
  <script>
    const base_url = "<?php echo base_url(); ?>";
  </script>
  <script src="<?php echo base_url(); ?>assets/js-data/karyawan/get-index.js?v=1.0.8"></script>
  <script type="text/javascript">
    setTimeout(function() {
      $("div.alert").remove();
    }, 5000);
  </script>