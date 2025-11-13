(function ($) {
  "use strict";

  var linkUrl = "DashboardBoBulog/getIndex/";
  var param = "";
  var role = "";
  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();
    loadPagination(0);
  }

  $("#filter-data").on("click", function (e) {
    if ($("#code_manifest").val() != "" &&
        $("#id_filter").val() != "") {
      $("#overlay").fadeIn();
      linkUrl = "DashboardBoBulog/filterIndex/";
      param =
        "value=" +
        $("#code_manifest").val() +
        "&param=" +
        $("#id_filter").val();

      loadPagination(0);
    }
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
          createTable(response.result, response.row, response.warehouse);
        }, 500);
      },

      error: function (jqXHR, exception) {
        $("#overlay").fadeOut().delay(400);

        setTimeout(function () {
          $("#data tbody").empty();

          var tr = "";

          if (jqXHR.status === 0) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 404) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 500) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

            tr += "</tr>";
          } else if (exception === "parsererror") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "timeout") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "abort") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";

            tr += "</tr>";
          } else {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. " +
              jqXHR.responseText +
              "</span></i></td>";

            tr += "</tr>";
          }

          $("#data tbody").append(tr);
        }, 500);
      },
    });
  }

  function createTable(result, sno, warehouse) {
    if (result.length > 0) {
      sno = Number(sno);
      if(sno == 1){
        sno = 0
      }
      $("#data tbody").empty();
      var index;
      for (index in result) {
        sno += 1;
        var type_send = result[index].type_send;
        var provinsi    = result[index].provinsi;
        var kabupaten = result[index].kabupaten;
        var total = result[index].total;
        var totalpaket = result[index].totalpaket;
        var totalpaketBO = result[index].totalpaketBO;
        var totalpaketKel = result[index].totalpaketKel;
        // var edittotal = result[index].edittotal;
        var edittotalpaket = result[index].edittotalpaket;
        var edittotalpaketBO = result[index].edittotalpaketBO;
        var edittotalpaketKel = result[index].edittotalpaketKel;
        var type_send_text = '';

        switch (type_send) {
          case "12":
            type_send_text = "BST & PKH";
            break;
          case "30":
            type_send_text = "BPNT";
            break;
        }
        var button_edit =
            '<button data-toggle="tooltip" title="edit" class="btn btn-default btn-sm btn-edit-row"' +
            'data-provinsi="'+provinsi+'" data-kabupaten="'+kabupaten+'" data-type_send="'+type_send+'">' +
            '<i class="nav-icon fas fa-edit" style="color: blue;"></i>' +
            "</button>";
        var button_save =
            '<button data-toggle="tooltip" title="edit" class="btn btn-default btn-sm btn-save-row"' +
            'data-provinsi="'+provinsi+'" data-kabupaten="'+kabupaten+'" data-type_send="'+type_send+'"' +
            'style="display: none">' +
            '<i class="nav-icon fas fa-save" style="color: blue;"></i>' +
            "</button>";
        var button_cancel =
            '<button data-toggle="tooltip" title="edit" class="btn btn-default btn-sm btn-cancel-row"' +
            'style="display: none">' +
            '<i class="nav-icon fas fa-times" style="color: red;"></i>' +
            "</button>";

        var tr = "<tr data-id='"+sno+"'>";
        tr += "<td data-field='id' class='no'>" + sno + "</td>";
        tr += "<td>" + type_send_text + "</td>";
        tr += "<td>" + provinsi + "</td>";
        tr += "<td>" + kabupaten + "</td>";
        tr += "<td style='text-align: center'>" + parseInt(total).toLocaleString() + "</td>";
        tr += "<td style='text-align: center'>" + parseInt(totalpaket).toLocaleString() + "</td>";
        tr += "<td style='text-align: center'>" + parseInt(totalpaketBO).toLocaleString() + "</td>";
        tr += "<td style='text-align: center'>" + parseInt(totalpaketKel).toLocaleString() + "</td>";
        tr += "<td style='text-align: center'><span class='editVal totalPaketBO'>" + parseInt(edittotalpaketBO).toLocaleString() + "</span><input style='display: none; width: 70%' class='editInput totalPaketBO form-control' type='text' value='"+ parseInt(edittotalpaketBO).toLocaleString() +"'></td>";
        tr += "<td style='text-align: center'><span class='editVal totalpaketKel'>" + parseInt(edittotalpaketKel).toLocaleString() + "</span><input style='display: none; width: 70%' class='editInput totalpaketKel form-control' type='text' value='"+ parseInt(edittotalpaketKel).toLocaleString() +"'></td>";
        tr += "<td>" + button_edit + button_save + button_cancel + "</td>";
        tr += "</tr>";
        $("#data tbody").append(tr);
      }
       // $.ajaxSetup({
        //   type:"get",
        //   cache:false,
        //   dataType: "json"
        // })

        $(document).on("click","td",function(){
          $(this).find("span[class~='caption']").hide();
          $(this).find("input[class~='editor']").fadeIn().focus();
         });


        $(document).on("keydown",".editor",function(e){
          $(this).val($(this).val().toUpperCase());
            if(e.keyCode==13){
            var target=$(e.target);
            var value =target.val();
            var id    =target.attr("data-id");
            var data    ={id:id,value:value};
            if(target.is(".field-priority")){
              data.modul="priority";
            }else if(target.is(".field-email")){
              data.modul="name_warehouse";
              }
        }

        });

    } else {
      $("#data tbody").empty();
      var tr = "<tr>";
      tr +=
        "<td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data empty</span></i></td>";
      tr += "</tr>";
      $("#data tbody").append(tr);
    }
  }

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });

  $(document).on('click', '.btn-edit-row', function (){
    const trEl = $(this).parent().parent();

    trEl.find('.btn-edit-row').hide()
    trEl.find('.editVal').hide()
    trEl.find('.btn-save-row').show()
    trEl.find('.btn-cancel-row').show()
    trEl.find('.editInput').show()

  });

  $(document).on('click', '.btn-cancel-row', function (){
    const trEl = $(this).parent().parent();

    trEl.find('.btn-edit-row').show()
    trEl.find('.editVal').show()
    trEl.find('.btn-save-row').hide()
    trEl.find('.btn-cancel-row').hide()
    trEl.find('.editInput').hide()

  });

  $(document).on('click', '.btn-save-row', function (){
    const trEl = $(this).parent().parent();
    const provinsi = $(this).data('provinsi');
    const kabupaten = $(this).data('kabupaten');
    const type_send = $(this).data('type_send');
    const totalPaketBO = trEl.find('.editInput.totalPaketBO').val().replace(/[.,\s]/g , '');
    const totalpaketKel = trEl.find('.editInput.totalpaketKel').val().replace(/[.,\s]/g , '');


    $.ajax({
      cache:false,
      type: "post",
      dataType: "json",
      data: {
        provinsi : provinsi,
        kabupaten : kabupaten,
        type_send : type_send,
        totalPaketBO : totalPaketBO,
        totalpaketKel : totalpaketKel

      },
      url:base_url+"DashboardBoBulog/updateData",
      success: function(response){
        if(response.status === "success"){
          swal("Sukses!", "Berhasil Update Data!", "success");

          trEl.find('.editVal.totalPaketBO').html(parseInt(totalPaketBO).toLocaleString())
          trEl.find('.editVal.totalpaketKel').html(parseInt(totalpaketKel).toLocaleString())

        } else {
          swal("Gagal!", "Update Data Gagal!", "error");
        }

      },
      error: function (err){
        swal("Gagal!", "Update Data Gagal!", "error");
      }
    })

    trEl.find('.btn-edit-row').show()
    trEl.find('.editVal').show()
    trEl.find('.btn-save-row').hide()
    trEl.find('.btn-cancel-row').hide()
    trEl.find('.editInput').hide()

  });

  $(document).on('keypress', '.editInput', function (evt){
    // Only ASCII character in that range allowed
    var ASCIICode = (evt.which) ? evt.which : evt.keyCode
    if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
      return false;
    return true;
  })

})(jQuery);
