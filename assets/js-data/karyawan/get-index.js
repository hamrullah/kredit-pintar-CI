(function ($) {
    "use strict";
  
    let linkUrl = "Karyawan/getIndex/";
    let param = "";
    let role = "";
  
    callIndex();
  
    function callIndex() {
      $("#overlay").fadeIn();
  
      loadPagination(0);
    }
  
    $("#filter-manifest").on("click", function (e) {
      if ($("#code_manifest").val() != "" && $("#id_filter").val() != "") {
        $("#overlay").fadeIn();
  
        linkUrl = "Bastmtg/filterManifest/";
        param =`value=${$("#code_manifest").val()}&param=${$("#id_filter").val()}`;
        loadPagination(0);
      }
    });
  
    $(document).on('click', 'button.edit_data',function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        $.ajax({
          type  : 'POST',
          url   : base_url + "Bastmtg/get_edit",
          async: true,
          data: {
              id : id,
          },
          dataType : 'json',
          success: function (response) {
            // console.log(response.data);
            let res = response.data;
            $('#form')[0].reset(); // reset form on modals
            let date = res.date_shipping;
            $('input[name="date_shipping"]').daterangepicker({
              startDate: `${date}`,
              autoApply: true,
              singleDatePicker: true,
              timePicker: true,
              timePicker24Hour: true,
              timePickerSeconds: true,
              showDropdowns: true,
              drops: "up",
              // maxDate: `${date}`,
              locale: {
                format: 'DD-MM-YYYY HH:mm:ss'
              }
            });
  
            $('#id_bast').val(res.id);
            $('#bast_no').val(res.code_bast);
            $('#kecamatan').val(res.kecamatan);
            $('#driver').val(res.name_driver);
            $('#type_send').val(res.type_send);
            $('#provinsi').val(res.provinsi);
            $('#kelurahan').val(res.kelurahan);
            $('#gd1k').val(res.gd1k);
            $('#qty').val(res.qty);
            $('#expedition').val(res.expedition);
            $('#kabupaten').val(res.kabupaten);
            $('#warehouse').val(res.name_warehouse);
            $('#no_police').val(res.no_police);
            $('#date_shipping').val(res.date_shipping);
            if (role == "BACK-OFFICE" || role == "SUPER ADMIN" ) {
              $("#date_shipping").prop('disabled', false);
            }else{
              $("#date_shipping").prop('disabled', true);
            }
            $('#gd1k').val(res.gd1k_no);
          }
      });
    });
  
    $(document).on('click', 'button.deletebast',function(e) {
      e.preventDefault();
      let href = $(this).data('href');
      let message = $(this).data('message');
      let name = $(this).data('name');
      $('#add-product')[0].reset();
      $('#modal-message').text(message);
      $('#modal-name').text(name);
      $('#modal-href').val(href);
  });
  
  
    $("#btnUpdate").on("click", function(e) {
      e.preventDefault();
      $('#btnUpdate').text('Update...');
      $('#btnUpdate').attr('disabled', true);
  
      let url;
      url = base_url + "Bastmtg/UpdateBast";
  
      let formData = new FormData($('#form')[0]);
      $.ajax({
          url: url,
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          dataType: "JSON",
          success: function (data) {
          if (data.status) {
                  Swal.fire(
                      'Update Data',
                      'Sukses',
                      'success'
                  )
                  window.setTimeout( function(){
                    window.location.href = window.location.href;
                }, 200 );
          }else {
                  Swal.fire(
                      'Gagal',
                      'GD1K TIDAK BOLEH KOSONG',
                      'error'
                  );
              }
              $('#btnUpdate').text('Update');
              $('#btnUpdate').attr('disabled', false);
  
          },
          error: function(jqXHR, textStatus, errorThrown) {
              Swal.fire(
                  'Gagal',
                  'Update Data',
                  'error'
              );
              $('#btnUpdate').text('Update');
              $('#btnUpdate').attr('disabled', false);
          }
      });
  });
  
    function loadPagination(pagno) {
      $.ajax({
        url: linkUrl + pagno,
        type: "get",
        dataType: "json",
        data: param,
        success: function (response) {
          linkUrl = response.url;
          param = response.params;
          role = response.role;
          $("#overlay").fadeOut().delay(400);
          setTimeout(function () {
            $("#pagination").html(response.pagination);
            createTable(response.result, response.row, response.role);
          }, 500);
        },
  
        error: function (jqXHR, exception) {
          $("#overlay").fadeOut().delay(400);
          setTimeout(function () {
            $("#data tbody").empty();
            let tr = "";
              if (jqXHR.status === 0) {
                tr = `<tr>
  
                          <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>
                      </tr>`;
              } else if (jqXHR.status == 404) {
                  tr = `<tr>
                          <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>
                      </tr>`;
              } else if (jqXHR.status == 500) {
                  tr = `<tr>
                          <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>
                      </tr>`
              } else if (exception === "parsererror") {
                  tr = `<tr>
                          <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>
                      </tr>`;
              } else if (exception === "timeout") {
                  tr = `<tr>
                          <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>
                      </tr>`;
              } else if (exception === "abort") {
                  tr = `<tr>
                          <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>
                      </tr>`;
              } else {
                  tr = `<tr>
                          <td colspan='12' class='text-center' > <i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. ${jqXHR.responseText}</span></i></td>
                          </tr>`;
              }
            $("#data tbody").append(tr);
          }, 500);
        },
      });
    }
  
    function createTable(result, sno, role) {
      if (result.length > 0) {
        sno = Number(sno);
        $("#data tbody").empty();
        let index;
        let button_delete;
        let button_edit;
        let ket_status;
  
        for (index in result) {
          let id = result[index].id;
          let nik = result[index].nik;
          let name_karyawan = result[index].name_karyawan;
          let phone = result[index].phone;
          let address = result[index].address;
          let nip = result[index].nip;
          let gaji_pokok = result[index].gaji_pokok;
          let jabatan = result[index].jabatan;
          let status_name = result[index].status_name;
          let button_edit  = `<a href="Karyawan/getEdit/?id=${id}" style="margin-left: 5px;" >
          <button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">
          <i class="nav-icon fas fa-edit" style="color: blue;"></i>
          </button>
          </a>`;
          let button_edit_no  = `<button  data-toggle="modal" data-target="#myModalNotifikasi" class="btn btn-sm btn-default" type="button" title="Edit GD1K" data-id='${id}'><i class="fas fa-edit"  style="color: blue;"></i></button>`;
  
          let button_delete =`<button data-toggle="modal" data-target="#konfirmasi_hapus"
          data-href="${id}"
          data-message="Are you sure you want to cancel bast driver "
          data-name="${name_karyawan}" class="btn btn-sm btn-default deletebast" data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">
          <i class="fa fa-times" style="color: blue;"></i></button>`;

  
  
          let button_view =`<a href="Bastmtg/getBastMtgDetail/?id=${id}" style="margin-left: 5px;" >
          <button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">
          <i class="nav-icon fas fa-download" style="color: blue;"></i>
          </button>
          </a>`;
  
  
  
          sno += 1;
          let tr = `<tr>
          <td data-field='id' class='no'>${sno}</td>
          <td align='center'><a href='Bastmtg/getBastMtgDetail/?id=${id}'>${nip}</a></td>
          <td>${name_karyawan}</td>
          <td>${nik}</td>
          <td>${phone}</td>
          <td align='center'>${address}</td>
          <td>${jabatan}</td>";
          <td>${gaji_pokok}</td>";
          <td>${status_name}</td>";
          <td align='center'>${button_edit} ${button_delete}</td>
          </tr>`;
  
          $("#data tbody").append(tr);
        }
      } else {
        $("#data tbody").empty();
  
        let tr = "<tr>";
  
        tr +=
          "<td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";
  
        tr += "</tr>";
  
        $("#data tbody").append(tr);
      }
    }
  
    $("#pagination").on("click", "a", function (e) {
      $("#overlay").fadeIn();
  
      e.preventDefault();
  
      let pageno = $(this).attr("data-ci-pagination-page");
  
      loadPagination(pageno);
    });
  })(jQuery);
  