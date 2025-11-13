<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/lightbox.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<link rel='stylesheet' href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css">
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

                            <h3 class="card-title">Edit Input Gaji Karyawan</h3>

                        </div>

                        <div class="card-body">
                           
                            <form id="form" role="form" action="<?php echo base_url('Gaji/edit_data') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off">
                                <div style="padding-bottom:10px">
                                    <div class="row clearfix">
                                      <div class="col-sm-3">
                                            <label>Bulan</label>
                                            <input type="text" id="bulan" class="form-control" readonly/>
                                            <input type="hidden" id="id" name="id" class="form-control" readonly/>
                                            <span class="text-error" id="txt_nip"></span>
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Nama Karyawan</label>
                                            <input type="text" id="karyawan_id" class="form-control" readonly/>
                                            <!-- <select class="form-control" name="karyawan_id" id="karyawan_id">
                                                <option value="0">-pilih-</option>
                                            </select> -->
                                            <span class="text-error" id="txt_nip"></span>
                                        </div>
                                       
                                        <div class="col-sm-3">
                                            <label>Jabatan</label>
                                            <input type="text" id="jabatan" name="jabatan" class="form-control" placeholder="Jabatan" readonly>
                                            <span class="text-error" id="txt_nama"></span>
                                        </div>
                                        <div class="col-sm-3">
                                            <label>NIP</label>
                                            <input type="text" class="form-control" name="nip" id="nip" placeholder="nip" readonly>
                                            <span class="text-error" id="txt_nik"></span>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-12">
                                            <h2>--------------------------------------------------------------------------------------------------------------------------------</h2>
                                        </div>
                                       
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label>Gaji Pokok</label>
                                            <input type="text" id="gaji_pokok" value="0" name="gaji_pokok" class="form-control" placeholder="Gaji Pokok" readonly>
                                            <span class="text-error" id="txt_phone"></span>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>TPP Prestasi</label>
                                            <input type="text" id="tpp_prestasi" value="0" name="tpp_prestasi" class="form-control" placeholder="Tpp Prestasi"  >
                                            <span class="text-error" id="txt_alamat"></span>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label>Tpp Beban kerja</label>
                                            <input type="text" id="tpp_beban_kerja" value="0" name="tpp_beban_kerja" class="form-control" placeholder="Tpp Beban Kerja" >
                                            <span class="text-error" id="txt_phone"></span>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>TPP lainnya</label>
                                            <input type="text" id="tpp_lainnya" value="0" name="tpp_lain" class="form-control" placeholder="Tpp Lainnnya"  >
                                            <span class="text-error" id="txt_alamat"></span>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-12">
                                            <h2>--------------------------------------------------------------------------------------------------------------------------------</h2>
                                        </div>
                                       
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label>Potongan Bank</label>
                                            <input type="text" id="potongan_bank" value="0" name="potongan_bank" class="form-control" placeholder="Potongan Bank">
                                            <span class="text-error" id="txt_phone"></span>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Potongan Arisan</label>
                                            <input type="text" id="potongan_arisan" value="0" name="potongan_arisan" class="form-control" placeholder="Potongan Arisan"  >
                                            <span class="text-error" id="txt_alamat"></span>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label>Potang Koperasi</label>
                                            <input type="text" id="potongan_koperasi" value="0" name="potongan_koperasi" class="form-control" placeholder="Potongan Koperasi" >
                                            <span class="text-error" id="txt_phone"></span>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Potongan lainnya</label>
                                            <input type="text" id="potongan_lainnya" value="0" name="potongan_lain" class="form-control" placeholder="Potongan_lainnya"  >
                                            <span class="text-error" id="txt_alamat"></span>
                                        </div>
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-12">
                                            <h2>--------------------------------------------------------------------------------------------------------------------------------</h2>
                                        </div>
                                       
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label></label>
                                            
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Total Bruto : Rp. <span id="total_bruto">0</span></label>
                                        </div>
                                       
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label></label>
                                            
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Potongan : Rp. <span id="potongan">0</span></label>
                                        </div>
                                       
                                    </div>
                                    <div class="row clearfix">
                                        <div class="col-sm-6">
                                            <label></label>
                                            
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Total Netto : Rp.  <span id="total_netto">0</span></label>
                                            <input type="hidden" id="tt_bruto" name="bruto" value="0"> 
                                            <input type="hidden" id="tt_netto" name="netto" value="0"> 
                                        </div>
                                        
                                    </div>
                                    <p>
                                    <div class="row clearfix" align="right">
                                        <div class="col-sm-12">
                                            <a href="<?php echo base_url('Gaji') ?>" class="btn btn-danger" style="margin-left: 5px;">Back</a>
                                            <button type="button" class="btn bg-blue waves-effect" id="send_false">Save</button>
                                            <button type="submit" class="btn bg-blue waves-effect" style="display:none;" id="kirim_edit">Save</button>
                                        </div>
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
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>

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

    $(document).ready(function() {
        var id = getId('id');
        getDataById(id);
        $("#bulan").change(function(){
            $("#overlay").fadeIn();
           const bulan = $('#bulan option:selected').val();
           getPegawai(bulan);
            $('#jabatan').val('');
            $('#nip').val('');
            $('#gaji_pokok').val('');
            $('#tpp_prestasi').val(0);
            $('#tpp_beban_kerja').val(0);
            $('#tpp_lainnya').val(0);
            $('#potongan_bank').val(0);
            $('#potongan_arisan').val(0);
            $('#potongan_koperasi').val(0);
            $('#potongan_lainnya').val(0);

           
        });

        $("#karyawan_id").change(function(){
            $("#overlay").fadeIn();
              const id = $('#karyawan_id option:selected').val();
              getDetailPegawai(id);
              

           
        });

        $("#tpp_prestasi").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });

        $("#tpp_beban_kerja").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });
        $("#tpp_lainnya").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });

        $("#potongan_bank").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });

        $("#potongan_arisan").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });

        $("#potongan_koperasi").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });

        $("#potongan_lainnya").change(function(){
            $("#overlay").fadeIn();
           let gaji = $('#gaji_pokok').val();
           let prestasi =  $('#tpp_prestasi').val();
           let beban_kerja = $('#tpp_beban_kerja').val();
           let tpp_lain = $('#tpp_lainnya').val();
           let bank = $('#potongan_bank').val();
           let arisan = $('#potongan_arisan').val();
           let pot_koperasi = $('#potongan_koperasi').val();
           let pot_lain = $('#potongan_lainnya').val();
            getTotal(gaji,prestasi,beban_kerja,tpp_lain,bank,arisan,pot_koperasi,pot_lain);
           
        });

        $("#send_false").on("click", function(e) {
                e.preventDefault();
                $('#send_false').text('diProses...');
                $('#send_false').attr('disabled', true);
            
                let url;
                let baseurl = "<?php echo base_url();?>"
                url = baseurl + "Gaji/edit_data";
            
                let formData = new FormData($('#form')[0]);
            //    let formData = {
            //         "bulan" : $('#bulan option:selected').val(),
            //         "karyawan_id" : $('#karyawan_id option:selected').val(),
            //          "gaji_pokok" : $('#gaji_pokok').val(),
            //         "tpp_prestasi" : $('#tpp_prestasi').val(),
            //         "tpp_beban_kerja" : $('#tpp_beban_kerja').val(),
            //         "tpp_lain" : $('#tpp_lainnya').val(),
            //         "potongan_bank" : $('#potongan_bank').val(),
            //         "potongan_arisan" : $('#potongan_arisan').val(),
            //         "potongan_koperasi" : $('#potongan_koperasi').val(),
            //         "potongan_lain" : $('#potongan_lainnya').val(),
            //         "bruto" : $('#total_bruto').text(),
            //         "netto" : $('#total_netto').text()

            //    }
               console.log(formData)
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    contentType: false,
                    processData: false,
                   // dataType: "JSON",
                    success: function (data) {
                        console.log('response',data);
                    if (data.code == 200) {
                            Swal.fire(
                                'Input Gaji Berhasil..',
                                'Sukses',
                                'success'
                            )
                            window.setTimeout( function(){
                                //window.location.href = window.location.href;
                                window.location.href = baseurl + "Gaji";
                            }, 200 );
                    }else {
                            Swal.fire(
                                'Gagal',
                                'GD1K TIDAK BOLEH KOSONG',
                                'error'
                            );
                        }
                        $('#send_false').text('Update');
                        $('#send_false').attr('disabled', false);
            
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        Swal.fire(
                            'Gagal',
                            'Update Data',
                            'error'
                        );
                        $('#send_false').text('Save');
                        $('#send_false').attr('disabled', false);
                    }
                });
            });
        

       
    });
    function getId(name){
        var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(window.location.href);
	    return results[1] || 0;
    }

    function getDataById(id) {
        var id = getId('id');
        let baseurl = "<?php echo base_url();?>"+'Gaji/getDataById/?id='+id;
        $.ajax({
            url: baseurl,
            type: "get",
            dataType: "json",
            success: function (response) {
                console.log('res',response);
                $("#gaji_pokok").val(response.data.gaji_pokok);
                $('#jabatan').val(response.data.jabatan);
                $('#nip').val(response.data.nip);
                $('#tpp_prestasi').val(response.data.tpp_prestasi);
                $('#tpp_beban_kerja').val(response.data.tpp_beban_kerja);
                $('#tpp_lainnya').val(response.data.tpp_objektif);
                $('#potongan_bank').val(response.data.potongan_bank);
                $('#potongan_arisan').val(response.data.potongan_arisan);
                $('#potongan_koperasi').val(response.data.potongan_koperasi);
                $('#potongan_lainnya').val(response.data.potongan_lainnya);
                let potongan = parseInt(response.data.total_netto) - parseInt(response.data.total_bruto);
                $('#total_bruto').text(response.data.total_bruto);
                $('#potongan').text(potongan);
                $('#total_netto').text(response.data.total_netto);
                $('#tt_bruto').val(response.data.total_bruto);
                $('#tt_netto').val(response.data.total_netto);
                $('#karyawan_id').val(response.data.name_karyawan);
                $('#bulan').val(getStringMonth(response.data.periode));
                $('#id').val(id);
                // $("#status_id").append(
                //         "<option selected value=" + response.data.status_id + ">" + response.data.status_name+ "</option>");
               
                
            },
        });
}

    function getPegawai(bulan) {
        let baseurl = "<?php echo base_url();?>"+'Gaji/getDataPegawai';
        $.ajax({
            url: baseurl,
            type: "POST",
            dataType: "json",
            data: { 
                bulan: bulan
            },
            success: function (response) {
                $("#overlay").fadeOut().delay(400);
                setTimeout(function () {
                    $('#karyawan_id').empty();
                    $("#karyawan_id").append(
                            "<option value="+"0"+">" + "-select-"+ "</option>");
                   
                    $.each(response.data, function(i, val) {
                    $("#karyawan_id").append(
                            "<option value=" + val.id + ">" + val.name_karyawan+ "</option>");
                    });
                }, 500);
               
            },
        });

    } 

function getDetailPegawai(id){
    let baseurl = "<?php echo base_url();?>"+'Gaji/getDetailPegawai';
        $.ajax({
            url: baseurl,
            type: "POST",
            dataType: "json",
            data: { 
                karyawan_id: id
            },
            success: function (response) {
                $("#overlay").fadeOut().delay(400);
                setTimeout(function () {
                   $('#jabatan').val(response.data.jabatan);
                   $('#nip').val(response.data.nip);
                   $('#gaji_pokok').val(response.data.gaji_pokok);
                   $('#tpp_prestasi').val(0);
                   $('#tpp_beban_kerja').val(0);
                   $('#tpp_lainnya').val(0);
                   $('#potongan_bank').val(0);
                   $('#potongan_arisan').val(0);
                   $('#potongan_koperasi').val(0);
                   $('#potongan_lainnya').val(0);
                }, 500);
               
            },
        });
}

function getTotal(gaji_pokok,tpp_prestasi,tpp_beban_kerja,tpp_lainnya,potongan_bank,potongan_arisan,potongan_koperasi,potongan_lainnya)
{
    $("#overlay").fadeOut().delay(400);
    setTimeout(function () {
        const gaji = parseInt(gaji_pokok) + parseInt(tpp_prestasi) + parseInt(tpp_beban_kerja) + parseInt(tpp_lainnya);
        const potongan = parseInt(potongan_bank) + parseInt(potongan_arisan) + parseInt(potongan_koperasi) + parseInt(potongan_lainnya);

        const bruto = gaji;
        const netto = gaji - potongan;
        $('#total_bruto').text(bruto);
        $('#potongan').text(potongan);
        $('#total_netto').text(netto);
        $('#tt_bruto').val(bruto);
        $('#tt_netto').val(netto);
    }, 500);
   
}

function getStringMonth(bulan)
{
    let txt_bulan = '';
    if(bulan == "01"){
        txt_bulan = "Januari";
    }else if(bulan == "02"){
        txt_bulan = "Febuari";
    }else if(bulan == "03"){
        txt_bulan = "Maret";
    }else if(bulan == "04"){
        txt_bulan = "April";
    }else if(bulan == "05"){
        txt_bulan == "Mei";
    }else if(bulan == "06"){
        txt_bulan = "Juni";
    }else if(bulan == "07"){
        txt_bulan = "Juli";
    }else if(bulan == "08"){
        txt_bulan = "Agustus";
    }else if(bulan == "09"){
        txt_bulan = "September";
    }else if(bulan == "10"){
        txt_bulan = "Oktober"
    }else if(bulan == "11"){
        txt_bulan = "November";
    }else if(bulan == "12"){
        txt_bulan = "Desember";
    }else{
        txt_bulan = "";
    }
    return txt_bulan;
}

</script>