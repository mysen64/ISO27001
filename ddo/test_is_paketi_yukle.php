<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>
    .modal-dialog {
        width: 250px;
    }
    .modal-header {
        background-color: #337AB7;
        padding:16px 16px;
        color:#FFF;
        border-bottom:2px dashed #337AB7;
    }
</style>
<div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        İş Paketi Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> İş Paketi Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form id="excel_form"  enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Excel Dosyası Seçiniz</label>
                                    <input type="file" name="excel_dosya" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <button type="submit" id="excel_ekle_btn" name="excel_ekle_btn" class=" btn btn-primary">Yükle</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
                <div id="result"></div>
            </div>
        </div>





    <!-- /.content -->
</div>



<div class="modal fade" id="loadingmodel">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">
                <div style="align:center;text-align: center;">
                    <img src="dist/img/loading.gif" width="200" height="auto">
                    <h4>Yükleniyor</h4>
                </div>

            </div>

        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>




<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $(document).ready(function(){


        $("#excel_btn_sec").click(function (){
            $("#exce_tedbir").modal();
        });
        $('#excel_form').on('submit',function(e){
            e.preventDefault();
            $.ajax({
                url: 'ajaxislemler.php?islem=is_paketi', // Verileri Post Ettiğimiz dosya adı
                type: 'POST', // Form Metodumuz
                data: new FormData(this), // Form ile gelen verilerimiz
                contentType: false,
                processData: false,
                beforeSend: function(){
                    // Form Post edildikten sonra yapılacak işlem
                    $('#result').html('<div class="progress"><div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width:100%;"><span class="sr-only">Lütfen Bekleyiniz....</span></div></div>');
                },
                success: function(data){
                    // upload.php dosyamıza verilerin gönderildikten sonra işlem başarılı ise upload.php ile gelen sonuç değerini yazdıracağımız satır
                    $('#result').html(data);
                    $('#excel_form')[0].reset(); // İşlem başarılı olduktan sonra formu sıfırlar
                }
            });
        });


        $(".grupsil").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model").modal();
            $(".grupsilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=tedbir_baslik",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#groupsil_model").modal('hide');
                        $("#grupsonuc_model #ss").html("<p>"+e+"<p>");
                        $("#grupsonuc_model").modal();
                        $(".kapat").click(function(){

                            var path = window.location.pathname.split('/');
                            var uzunluk=path.length;
                            var adres="";
                            adres=path[(uzunluk-1)];
                            window.location.href=adres;
                        })

                    }

                })
            });
            $(".grupsilhayir").click(function(){
                $("#groupsil_model").modal('hide');
            });
        });

        $(".grupsil2").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model2").modal();
            $(".grupsilevet2").click(function(){
                $.ajax({
                    url:"sil.php?islem=tedbir",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#groupsil_model2").modal('hide');
                        $("#grupsonuc_model2 #ss").html("<p>"+e+"<p>");
                        $("#grupsonuc_model2").modal();
                        $(".kapat").click(function(){

                            var path = window.location.pathname.split('/');
                            var uzunluk=path.length;
                            var adres="";
                            adres=path[(uzunluk-1)];
                            window.location.href=adres;
                        })

                    }

                })
            });
            $(".grupsilhayir2").click(function(){
                $("#groupsil_model2").modal('hide');
            });
        });


    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
<script>
    $("#tedbir_ana_baslik").change(function(){

        $.ajax({
            url:'ajaxislemler.php?islem=tedbiraltbaslikgetir',
            data:'anabaslik='+ $("#tedbir_ana_baslik").val(),
            type:'POST',
            beforeSend:function(){
                $("#loadingmodel").modal(
                    {
                        backdrop: 'static',
                        keyboard: false
                    }
                )
            },
            success:function(e){
                $("#loadingmodel").modal('hide');
                $("#tedbir_alt_baslik").html(e);
            }
        })

    });
    $("#tedbir_ana_baslik2").change(function(){

        $.ajax({
            url:'ajaxislemler.php?islem=tedbiraltbaslikgetir',
            data:'anabaslik='+ $("#tedbir_ana_baslik2").val(),
            type:'POST',
            beforeSend:function(){
                $("#loadingmodel").modal(
                    {
                        backdrop: 'static',
                        keyboard: false
                    }
                )
            },
            success:function(e){
                $("#loadingmodel").modal('hide');
                $("#tedbir_alt_baslik2").html(e);
            }
        })

    });
</script>