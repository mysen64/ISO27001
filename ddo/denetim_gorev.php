<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <?php
    if(isset($_GET["islem"]))
    {
        switch ($_GET["islem"])
        {
            case '2':
                if(isset($_POST["gorev_ekle"]))
                {
                    $kayit_id=kayit_bilgi_getir($db);
                    foreach($_POST["uygulanma_durumu"] as $sira=>$uyg)
                    {
                        $denetim_cevap_dizi2 = $db->listele("denetim_cevap", "*", "tedbir_baslik_id=? AND tedbir_id=? AND soru_id=?", array($_POST["tedbirbaslikid"][$sira],$_POST["tedbirid"][$sira],$_POST["soruid"][$sira]));
                        if(count($denetim_cevap_dizi2)==0)
                        {
                            $snc=$db->ekle("denetim_cevap","denetim_id,tedbir_id,soru_id,uygunluk,bulgu,durum,kayit_bilgi,tedbir_baslik_id","?,?,?,?,?,?,?,?",array($_POST["denetim2"][$sira],$_POST["tedbirid"][$sira],$_POST["soruid"][$sira],$uyg,guvenlik($_POST["bulgu"][$sira]),1,$kayit_id,$_POST["tedbirbaslikid"][$sira]));
                        }
                        else
                        {
                            $snc=$db->guncelle("denetim_cevap","bulgu=?,uygunluk=?",array(guvenlik($_POST["bulgu"][$sira]),$uyg,$denetim_cevap_dizi2[0]["id"]),"id=?");
                        }
                        if($snc==1)
                        {
                            success_alert("Başarılı bir şekilde cevaplar kayıt edildi");
                            ?>
                            <script>
                                var path = window.location.pathname.split('/');
                                var uzunluk=path.length;
                                var adres="";
                                adres=path[(uzunluk-1)];
                                setTimeout(function(){ window.location.href=adres }, 2000);
                            </script>
    <?php
                        }

                    }
                }
                break;
        }
    }

    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Tedbir Değerlendirmesi
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Tedbir Değerlendirmesi</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="row">
                                    <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Denetim Seçiniz</label>
                                        <select class="form-control select2" style="width: 100%;" name="denetim" id="denetim">
                                            <option value="0">Seçiniz</option>';
                                            <?php
                                            $denetim_bilgi_kontrol = $db->listele("denetim_bilgi", "*", "durum=?", array(1));
                                            if(count($denetim_bilgi_kontrol)>0)
                                            {
                                                foreach($denetim_bilgi_kontrol as $d)
                                                {
                                                    echo '<option value="'.$d["id"].'">'.$d["kurum"].' - '.tarih_cevir($d["tarih"]).'</option>';
                                                }

                                            }
                                            ?>
                                        </select>
                                    </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Tedbir No Seçiniz</label>
                                            <select class="form-control select2" style="width: 100%;" name="tedbir_baslik" id="tedbir_baslik">

                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group">
                                    <input type="submit" id="tedbir_sec" class=" btn btn-primary btn-block" name="tedbir_sec" value="Seçiniz">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["tedbir_sec"]))
                            {
                                if(isset($_POST["tedbir_baslik"]) && $_POST["tedbir_baslik"]>0)
                                {
                                    ?>
                                    <form action="<?php $_SERVER['REQUEST_URI'];?>?islem=2" method="post">

                                        <?php
                                        $tedbirler_dizi = $db->listele("denetim_bilgi_tedbir", "*", "tedbir_baslik_id=? AND durum=?", array($_POST["tedbir_baslik"],1));

                                        if(count($tedbirler_dizi)>0)
                                        {
                                            foreach($tedbirler_dizi as $tedbir_id)
                                            {
                                                $tedbir_bilgi_dizi=$db->listele("tedbirler", "*", "id=?", array($tedbir_id["tedbir_id"]));
                                                $soru_dizi = $db->listele("denetim_soru", "*", "tedbir_no=?", array($tedbir_id["tedbir_id"]));
                                                if(count($soru_dizi)>0)
                                                {
                                                    $soru_sayisi=count($soru_dizi);

                                                    ?>
                                                    <div class="row">
                                                        <div class="col-md-12" style="font-weight: bold;font-size: 18px;padding: 10px;margin:10px;border:1px solid red;">
                                                            <?php echo $tedbir_bilgi_dizi[0]["tedbir_no"]." - ".$tedbir_bilgi_dizi[0]["tedbir_adi"];?>
                                                        </div>
                                                        <?php
                                                        foreach($soru_dizi as $sd)
                                                        {
                                                            $denetim_cevap_dizi = $db->listele("denetim_cevap", "*", "tedbir_baslik_id=? AND tedbir_id=? AND soru_id=?", array($_POST["tedbir_baslik"],$tedbir_id["tedbir_id"],$sd["id"]));

                                                            $uygulanma_durumu="";
                                                            $bulgu="";
                                                            if(count($denetim_cevap_dizi)>0)
                                                            {
                                                                $bulgu=$denetim_cevap_dizi[0]["bulgu"];
                                                                $uygulanma_durumu=$denetim_cevap_dizi[0]["uygunluk"];
                                                            }
                                                            ?>
                                                            <div class="col-md-4">
                                                                <?php
                                                                echo $sd["soru"];
                                                                ?>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="hidden" name="tedbirid[]" value="<?php echo $tedbir_id["tedbir_id"];?>">
                                                                <input type="hidden" name="tedbirbaslikid[]" value="<?php echo $_POST["tedbir_baslik"];?>">
                                                                <input type="hidden" name="soruid[]" value="<?php echo $sd["id"];?>">
                                                                <input type="hidden" name="denetim2[]" value="<?php echo $_POST["denetim"];?>">
                                                                <div class="form-group">
                                                                    <label>Tedbirin Uygulanma Durumu</label>
                                                                    <?php
                                                                    $dizi_uygulanma=array("U"=>"Uygulandı","K"=>"Kısmen Uygulandı","Ç"=>"Çoğunlukla Uygulandı","T"=>"Telafi Edici Kontrol Uygulandı","Y"=>"Uygulanmadı","UD"=>"Uygulanabilir Değil");
                                                                    ?>
                                                                    <select class="form-control select2" style="width: 100%;" name="uygulanma_durumu[]">
                                                                        <?php
                                                                        foreach($dizi_uygulanma as $ky=>$du)
                                                                        {   $ek="";
                                                                            if($ky==$uygulanma_durumu)
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                            echo '<option value="'.$ky.'" '.$ek.'>'.$du.'</option>';
                                                                        }
                                                                        ?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label>Bulgu</label>
                                                                    <textarea name="bulgu[]" class="form-control"><?php echo $bulgu;?></textarea>
                                                                </div>
                                                            </div>
                                                            <?php
                                                        }
                                                        ?>


                                                    </div>
                                                    <?php
                                                }
                                            }

                                        }
                                        ?>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="submit" id="gorev_ekle" class=" btn btn-primary btn-block" name="gorev_ekle" value="KAYDET">
                                            </div>
                                        </div>
                                    </form>
                                    <?php
                                }
                            }
                            ?>




                        </div>

                    </div>

                </section>


            </div>

        </div>
        <?php

    ?>



    <!-- /.content -->
</div>

<div class="modal fade" id="groupsil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Denetimi Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left grupsilhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary grupsilevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="grupsonuc_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme Sonucu</h4>
            </div>
            <div class="modal-body" id="ss">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary kapat">Kapat</button>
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
$("#denetim").change(function(){
    $.ajax({
        url:"ajaxislemler.php?islem=denetim_tedbir_getir",
        data:"id="+$("#denetim").val(),
        method:"POST",
        success:function(e)
        {
$("#tedbir_baslik").html(e);
        }

    })
});

        $(".grupsil").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model").modal();
            $(".grupsilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=denetim",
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