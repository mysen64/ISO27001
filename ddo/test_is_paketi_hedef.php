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
                    İş Paket Hedefi Ekleme
                </h3>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                    <li class="active"> İş Paketi Hedefi Ekleme Alanı</li>
                </ol>
            </section>
            <section class="content">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form id="excel_form"  enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Denetim Seçiniz:</label>
                                <select name="denetim" id="denetim" class="form-control select2">
                                    <?php
                                    $denetim_liste=$db->listele("denetim","*","durum=?",array(1));
                                    if(count($denetim_liste)>0)
                                    {

                                        foreach ($denetim_liste as $dntm_blg)
                                        {
                                            echo '<option value="'.$dntm_blg["id"].'">'.tarih_cevir($dntm_blg["denetim_tarihi"]).'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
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
                url: 'ajaxislemler.php?islem=is_paketi_hedef', // Verileri Post Ettiğimiz dosya adı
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
    });



</script>
