<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/lightbox.min.css">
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

                            <h3 class="card-title">Edit Karyawan</h3>

                        </div>

                        <div class="card-body">
                           
                            <form id="add-product" role="form" action="<?php echo base_url('Karyawan/postEdit') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off">
                                <div style="padding-bottom:10px">
                                    <div class="row clearfix">
                                        <div class="col-sm-4">
                                            <label>NIP</label>
                                            <input type="text" id="nip" name="nip" class="form-control" placeholder="Nip" readonly>
                                            <span class="text-error" id="txt_nip"></span>
                                        </div>
                                       
                                        <div class="col-sm-4">
                                            <label>Nama Karyawan</label>
                                            <input type="text" id="name_karyawan" name="name_karyawan" class="form-control" placeholder="Nama Karyawan">
                                            <span class="text-error" id="txt_nama"></span>
                                        </div>
                                        <div class="col-sm-4">
                                            <label>Nik</label>
                                            <input type="text" class="form-control" name="nik" id="nik" placeholder="Nik">
                                            <span class="text-error" id="txt_nik"></span>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label>Nomor Telfon</label>
                                            <input type="text" id="phone" name="phone" class="form-control" placeholder="Nomor Telfon">
                                            <span class="text-error" id="txt_phone"></span>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Alamat</label>
                                            <input type="text" id="alamat" name="alamat" class="form-control" placeholder="Alamat" >
                                            <span class="text-error" id="txt_alamat"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-sm-4">
                                        <label>Jabatan</label>
                                        <select class="form-control" id="jabatan" name="jabatan">
                                            <option value="0">-pilih-</option>

                                        </select>
                                        <span class="text-error" id="txt_jabatan"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Status</label>
                                        <select class="form-control" id="status_id" name="status_id">
                                            <option value="0">-pilih-</option>

                                        </select>
                                        <span class="text-error" id="txt_status"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Gaji Pokok</label>
                                        <input type="text" id="gaji_pokok" name="gaji_pokok" class="form-control" placeholder="Gaji Pokok" >
                                        <input type="hidden" id="id" name="id" class="form-control" placeholder="Gaji Pokok" >
                                        <span class="text-error" id="txt_gaji"></span>
                                    </div>
                                </div>
                                
                                <p>
                                <div class="row clearfix" align="right">
                                    <div class="col-sm-12">
                                        <a href="<?php echo base_url('Bastmtg') ?>" class="btn btn-danger" style="margin-left: 5px;">Back</a>
                                        <button type="button" class="btn bg-blue waves-effect" id="send_false">Edit</button>
                                        <button type="submit" class="btn bg-blue waves-effect" style="display:none;" id="kirim_edit">Edit</button>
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

<div class="modal" id="myModalNotifikasi" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notifikasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>
                <div id="notifikasi_bast" class="alert alert-danger" role="alert"></div>
                </p>
            </div>
        </div>
    </div>
</div>

</section>


<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/testing/plugins/select2/js/select2.min.js?>"></script>
<script type="<?php echo base_url(); ?>assets/js/bootbox/bootbox.min.js"></script>

<script type="text/javascript">
    function onlyNumber(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;
        return true;
    }

    $(document).keypress(
        function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });
    function getId(name){
        var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(window.location.href);
	    return results[1] || 0;
    }

    $(document).ready(function() {

       var id = getId('id');
      
        getJabatan();
        getStatus();
        getDataById(id);


        $("#send_false").click(function(){
            
            if ($('#nip').val().length <= 0) {
                $('#txt_nip').text('NIP tidak boleh kosong');
            } else {
                $('#txt_nip').text('');
            }

            if ($('#name_karyawan').val().length <= 0) {
                $('#txt_nama').text('Nama Karyawan tidak boleh kosong');
            } else {
                $('#txt_nama').text('');
            }
            if ($('#nik').val().length <= 0) {
                $('#txt_nik').text('NIK tidak boleh kosong');
            } else {
                $('#txt_nik').text('');
            }

            if ($('#phone').val().length <= 0) {
                $('#txt_phone').text('Phone tidak boleh kosong');
            } else {
                $('#txt_phone').text('');
            }

            if ($('#alamat').val().length <= 0) {
                $('#txt_alamat').text('Alamat tidak boleh kosong');
            } else {
                $('#txt_alamat').text('');
            }

            if ($('#jabatan').val() == 0) {
                $('#txt_jabatan').text('Jabatan tidak boleh kosong');
            } else {
                $('#txt_jabatan').text('');
            }

            if ($('#status_id').val() == 0) {
                $('#txt_status').text('Status tidak boleh kosong');
            } else {
                $('#txt_status').text('');
            }

            if ($('#gaji_pokok').val().length <= 0) {
                $('#txt_gaji').text('Gaji Pokok tidak boleh kosong');
            } else {
                $('#txt_gaji').text('');
            }

            if ($('#nip').val().length > 0 &&
                $('#name_karyawan').val().length > 0 &&
                $('#nik').val().length > 0 &&
                $('#phone').val().length > 0 &&
                $('#alamat').val().length >= 0 &&
                $('#jabatan').val().length != 0 &&
                $('#status_id').val().length != 0)  {
                    
               $("#kirim_edit").click();
            }
        });

       
    });

    function getJabatan() {
        let baseurl = "<?php echo base_url();?>"+'Karyawan/getJabatan';
        $.ajax({
            url: baseurl,
            type: "get",
            dataType: "json",
            success: function (response) {
                $.each(response.data, function(i, val) {
                $("#jabatan").append(
                        "<option value=" + val.id + ">" + val.jabatan+ "</option>");
                  });
            },
        });

} 

function getStatus() {
        let baseurl = "<?php echo base_url();?>"+'Karyawan/getStatus';
        $.ajax({
            url: baseurl,
            type: "get",
            dataType: "json",
            success: function (response) {
                $.each(response.data, function(i, val) {
                $("#status_id").append(
                        "<option value=" + val.id + ">" + val.status_name+ "</option>");
                  });
            },
        });
}

function getDataById(id) {
        let baseurl = "<?php echo base_url();?>"+'Karyawan/getDataById/?id='+id;
        $.ajax({
            url: baseurl,
            type: "get",
            dataType: "json",
            success: function (response) {
                $("#nip").val(response.data.nip);
                $("#name_karyawan").val(response.data.name_karyawan);
                $("#nik").val(response.data.nik);
                $("#phone").val(response.data.phone);
                $("#alamat").val(response.data.alamat);
                $("#gaji_pokok").val(response.data.gaji_pokok);
                $("#id").val(response.data.id);
                $("#status_id").append(
                        "<option selected value=" + response.data.status_id + ">" + response.data.status_name+ "</option>");
                $("#jabatan").append(
                        "<option selected value=" + response.data.jabatan_id + ">" + response.data.jabatan+ "</option>");
                  
                
            },
        });
}
</script>