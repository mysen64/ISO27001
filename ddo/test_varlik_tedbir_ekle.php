<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetimdeki Varlık Gruplarına Uygulanan Tedbirler
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="dosya_okuma_ismi" id="dosya_okuma_ismi" value="oranlar/<?php echo $dosya_ismi;?>">
                                <div class="form-group">
                                    <label>Denetim Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="denetim" id="denetim">
                                        <?php
                                        $denetim_kontrol = $db->listele("denetim", "*", "durum=?", array(1));
                                        if(count($denetim_kontrol)>0)
                                        {
                                            foreach($denetim_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.tarih_cevir($d["denetim_tarihi"]).'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Dosya Seçiniz</label>
                                    <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <button  type="submit" id="varlik_ekle" name="varlik_ekle" class=" btn btn-primary btn-block">Yükle</button>
                                </div>
                                <div id="loading" style="align: center">

                                </div>
                                <div id="err"></div>
                                <div id="durum"></div>
                                <div id="hata"></div>
                            </form>

                        </div>

                    </div>
                </section>

            </div>

        </div>




    <!-- /.content -->
</div>






<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>



    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
<script>
    $(document).ready(function(){



        $("#durum").html("");
        $("#err").html("");
        $("#loading").html("");

        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            var sss=setInterval(function() { $("#durum").load('oran_oku.php');},3000);
            $("#err").html('');
            $("#durum").html("");
            $("#hata").html("");

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=excel_varlik_tedbir_atama",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {

                    $("#hata").html(data);

                },
                error: function(e)
                {
                    $("#err").html(e);
                }
            });
        }));



    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>