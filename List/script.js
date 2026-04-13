$(document).ready(function () {
  $("#carirekod").click(function () {
    var rekod_pintu = $("#rekod_pintu").val();
    var rekod_tarikhisih_awal = $(".datepickstart").val();
    var rekod_tarikhisih_akhir = $(".datepickstop").val();
    var rekod_namafirma = $("#rekod_namafirma").val();
    var rekod_norujukan = $("#rekod_norujukan").val();
    var rekod_daerah_kod = $("#daerah").val();
    var rekod_emel = $("#rekod_emel").val();
    // alert(rekod_daerah_kod);

    $.ajax({
      url: "./ajax_manager_carian_rekod_pungutan.php",
      method: "GET",
      data: {
        rekod_pintu: rekod_pintu,
        rekod_norujukan: rekod_norujukan,
        rekod_namafirma: rekod_namafirma,
        rekod_tarikhisih_awal: rekod_tarikhisih_awal,
        rekod_tarikhisih_akhir: rekod_tarikhisih_akhir,
        rekod_daerah_kod: rekod_daerah_kod,
        rekod_emel: rekod_emel,
      },
      success: function (data) {
        $("#carian_table").html(data);
      },
    });
  });

  $("#btnReset").click(function () {
    $("#rekod_pintu").val("");
    $(".datepickstart").val("");
    $("#rekod_namafirma").val("");
    $("#rekod_norujukan").val("");
    $("#rekod_emel").val("");

    $("#carian_table").html("");
  });
});
