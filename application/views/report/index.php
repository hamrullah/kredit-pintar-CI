<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<link rel='stylesheet' href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
                <form id="form" role="form" action="<?php echo base_url('Report/export') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off" target="_blank">
                  <div class="row">
                    <div class="col-md-1">
                      <div class="form-group">
                        <select class="form-control form-control-sm" name="tahun" id="tahun">
                            <option value="2022">2022</option>
                            <option value="2033">2023</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-2">
                      <div class="form-group">
                        <select class="form-control form-control-sm" name="bulan" id="bulan">
                          <option value="0">--Filter--</option>
                          <option value="01">Januari</option>
                          <option value="02">Febuari</option>
                          <option value="03">Maret</option>
                          <option value="04">April</option>
                          <option value="05">Mei</option>
                          <option value="06">Juni</option>
                          <option value="07">Juli</option>
                          <option value="08">Agustus</option>
                          <option value="09">September</option>
                          <option value="10">Oktober</option>
                          <option value="11">November</option>
                          <option value="12">Desember</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="row float-center">
                        <div class="col-md-4">
                        <button type="submit" class="btn btn-custon-four btn-default btn-sm" id="filter-manifest">
                              <i class="fa fa-download" aria-hidden="true"></i> Download
                            </button>
                        </div>
                      </div>
                    </div>

                  </div>
                  </form>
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
                        <th data-field="code_product"  align="center"><b>Kode</b></th>
                        <th data-field="code_product"  align="center"><b>Nama Pegawai</b></th>
                        <th data-field="phone" data-editable="true" class="berat">Gaji Pokok</th>
                        <th data-field="email" data-editable="true" class="name_product">Periode</th>
                        <th data-field="email" data-editable="true" class="name_product">Tanggal</th>
                        <th data-field="email" data-editable="true" class="name_product">Bruto</th>
                        <th data-field="email" data-editable="true" class="name_product">Netto</th>
                        <th data-field="email" data-editable="true" class="name_product">Status</th>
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
          <form id="add-product" action="<?php echo base_url('Gaji/delete_data') ?>" method="POST" enctype="multipart/form-data" class="add-department" autocomplete="off">
            <center>
              <p style="font-size: 16px;">
                  <input type="hidden" name="id_del" id="id_del"></span></a>
              </p>


              <div class="custom-control custom-checkbox">
                <p style="font-size: 25px;">Are you sure you want to Delete Data ?&emsp;&emsp;&emsp;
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

  <div id="my-modal" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Warning</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="add-product" action="<?php echo base_url('Gaji/konfirmasi_data') ?>" method="POST" enctype="multipart/form-data" class="add-department" autocomplete="off">
            <center>
              <p style="font-size: 16px;">
                  <input type="hidden" name="id" id="id"></span></a>
              </p>


              <div class="custom-control custom-checkbox">
                <p style="font-size: 25px;">Are you sure you want to Konfirmasi ?&emsp;&emsp;&emsp;</p>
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
  <script src="<?php echo base_url(); ?>assets/js-data/report/get-index.js?v=1.0.8"></script>
  <script type="text/javascript">
    setTimeout(function() {
      $("div.alert").remove();
    }, 5000);
  </script>