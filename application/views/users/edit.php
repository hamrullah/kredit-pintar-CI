
<style type="text/css">
    .text-error {
        font-size: 12px;
        font-style: italic;
        color: red;
        letter-spacing: 0.7px;
        margin-top: 5px;
    }

    .mandatory {
        font-size: 15px;
        color: red;
    }

    #search-target {
        left: 165px;
    }
</style>




<div class="section__content section__content--p30">

    <div class="container-fluid">

        <div class="row">

            <!--<br><br> -->

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                <div class="breadcome-list single-page-breadcome shadow">

                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                            <div class="breadcome-heading">



                            </div>

                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                            <ul class="breadcome-menu">



                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>



    </div>

    <!-- Main content -->

    <section class="content">

        <div class="container-fluid">

            <div class="row">

                <!-- left column -->

                <div class="col-md-12">

                    <!-- general form elements -->

                    <div class="card card-primary">

                        <div class="card-header">

                            <h3 class="card-title">Edit Role Users</h3>

                        </div>

                        <div class="card-body">
                            <form role="form" action="<?php echo base_url('Boroco/updateData') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off">

                                <div class="row clearfix">
                                    <div class="col-sm-4">
                                        <label>Name</label>
                                        <input type="hidden" name="id" class="form-control" value="<?php echo $data->id ?>" >
                                        <input name="username" id="username" class="form-control" placeholder="username" value="<?php echo $data->name ?>" >
                                    </div>

                                     <div class="col-sm-4">
                                        <label>email</label>
                                        <input name="email" id="email" class="form-control" placeholder="username" value="<?php echo $data->email ?>" >
                                    </div>

                                    <div class="col-sm-4">
                                        <label>Phone</label>
                                        <input name="phone" id="phone" class="form-control" placeholder="phone" value="<?php echo $data->phone ?>" >
                                    </div>
                                    
                                </div>

                                <p>
                                <div class="row clearfix">
                                    <div class="col-sm-2">
                                        <a href="<?php echo base_url('Boroco') ?>" class="btn btn-danger" style="margin-left: 5px;">Back</a>

                                        <button type="button" class="btn bg-blue waves-effect" id="send_edit">Save</button>
                                        <button type="submit" class="btn bg-blue waves-effect" style="display:none;" id="kirim_edit">Update</button>
                                    </div>
                                </div>
                                <p>
                            </form>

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
                        <th width="5%" data-field="id" class="no">No</th>
                        <th data-field="name" data-editable="true" class="username">Jatuh Tempo</th>
                        <th data-field="role" data-editable="true" class="role">Nominal</th>
                        <th data-field="provinsi" data-editable="true" class="status">status</th>
                        <th width="29%" data-field="action">Action</th>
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

                    </div>
                </div>
            </div>
        </div>
</div><!-- /.container-fluid -->

</section>
<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#send_edit").click(function() {
            if ($('#role_name').val() != 0 ) {
                $('#txt_role').text('');
            } else {
                $('#txt_role').text('Role tidak boleh kosong');
            }

            if ($('#provinsi').val() != 0) {
                $('#txt_provinsi').text('');
            } else {
                $('#txt_provinsi').text('Provinsi tidak boleh kosong');
            }
            // console.log($('#provinsi').val().length);
            if ($('#role_name').val() != 0 && $('#provinsi').val() != 0) {
                $("#kirim_edit").click();
            }
        });

    })
</script>