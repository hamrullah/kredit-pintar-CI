<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/kialap/style/order.css"> -->
<!--  <link href="<?php echo base_url(); ?>assets/css/select2.min.css" rel="stylesheet" /> -->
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

<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#send_edit").click(function() {
            if ($('#username').val().length == 0) {
                $('#txt_username').text('Username tidak boleh kosong');
            } else {
                $('#txt_username').text('');
            }

            if ($('#email').val().length == 0) {
                $('#txt_email').text('Email tidak boleh kosong');
            } else {
                $('#txt_email').text('');
            }
            if ($('#reseller').val() == 0) {
                $('#txt_reseller').text('seller tidak boleh kosong');
            } else {
                $('#txt_reseller').text('');
            }
            
            if ($('#komisi').val() == 0) {
                $('#txt_komisi').text('Gudang tidak boleh kosong');
            } else {
                $('#txt_komisi').text('');
            }

           

            if ($('#username').val().length > 0 &&
                $('#email').val().length > 0 &&
                $('#phone').val().length > 1 &&
                $('#reseller').val() >  &&
                $('#komisi').val().length > 0) {
                $("#kirim_edit").click();
            }else{
                alert('aaaa');
                // alert($('#gudang').val().length);
            }
        });

    })
</script>

<link href="<?php echo base_url(); ?>assets/css/gijgo.min.css" rel="stylesheet" type="text/css" />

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

                            <h3 class="card-title">Add Users</h3>

                        </div>

                        <div class="card-body">
                            <form role="form" action="<?php echo base_url('Boroco/addData') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off">

                                <div class="row clearfix">
                                    <div class="col-sm-4">
                                        <label>Name</label>
                                        <input name="username" id="username" class="form-control" placeholder="username">
                                        <span class="text-error" id="txt_username"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>email</label>
                                        <input type="email" name="email" id="email" class="form-control" placeholder="email">
                                        <span class="text-error" id="txt_password"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>phone</label>
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="phone">
                                        <span class="text-error" id="txt_password"></span>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-sm-6">
                                        <label>Reseller</label>
                                        <select name="reseller" class="form-control" id="reseller">
                                            <option value="0">-select-</option>
                                            <?php foreach ($mlm as $list_role) { ?>
                                                <option value="<?php echo $list_role->id ?>"><?php echo $list_role->name ?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-error" id="txt_role"></span>
                                    </div>

                                     <div class="col-sm-6">
                                        <label>Komisi</label>
                                        <input type="text" name="komisi" id="komisi" class="form-control" placeholder="Komisi">
                                        <span class="text-error" id="txt_password"></span>
                                    </div>
                                    
                                    
                                </div>

                                <p>
                                    <div class="row clearfix">
                                        <div class="col-sm-2">
                                            <a href="<?php echo base_url('Boroco') ?>" class="btn btn-danger" style="margin-left: 5px;">Back</a>

                                            <button type="submit" class="btn bg-blue waves-effect" id="send_edit">Save</button>
                                           
                                        </div>
                                    </div>
                                    <p>
                            </form>


                        </div>

                    </div>
                </div>
            </div>
        </div>
</div><!-- /.container-fluid -->

</section>