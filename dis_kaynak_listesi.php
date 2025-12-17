<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Dış Kaynaklı Doküman
        </h1>
    </section>
    <!-- Main content -->
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);


        if(isset($_POST["guncelle"]))
        {
            $birim=$_POST["birim"];


            if(!empty($_POST["dokuman"]))
            {
                $dokuman_bilgi=guvenlik($_POST["dokuman"]);
                $izleme_bilgi=guvenlik($_POST["izleme"]);
                $guncelleme_bilgi=guvenlik($_POST["guncelleme"]);
                $gereksinim_bilgi=guvenlik($_POST["gereksinim"]);

                $kontrol=$db->listele("dis_kaynak","*","dokuman=? AND durum=? AND id<>?",array($dokuman_bilgi,1,$id));
                if(count($kontrol)>0)
                {
                    warning_alert("Kaynak kayıtlıdır");
                }
                else
                {
                    $dt=date("Y-m-d H:i:s");
                    $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($dt,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["kul_id"]));
                    $deg_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($dt,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["kul_id"]));

                    $snc=$db->guncelle("dis_kaynak","dokuman=?,izleme_metodu=?,bolum_id=?,guncelleme_tarihi=?,gereksinimi_karsilama_durumu=?,deg_bilgi=?",
                        array($dokuman_bilgi,$izleme_bilgi,$birim,$guncelleme_bilgi,$gereksinim_bilgi,$deg_bilgi[0]["id"],$id),"id=?");
                    if($snc)
                    {
                        success_alert("Başarılı bir şekilde güncellendi");
                    }
                    else
                    {
                        red_alert("Hata!");
                    }


                }
            }
            else
            {
                warning_alert("Dokuman alanını doldurunuz");
            }


        }


        $dis_kaynak_dizi=$db->listele("dis_kaynak","*","id=?",array($id));
        if(count($dis_kaynak_dizi)>0)
        {

            $birim_idd=$dis_kaynak_dizi[0]["bolum_id"];
            $dokuman_g=$dis_kaynak_dizi[0]["dokuman"];
            $izleme_metodu_g=$dis_kaynak_dizi[0]["izleme_metodu"];
            $guncelleme_tarihi_g=$dis_kaynak_dizi[0]["guncelleme_tarihi"];
            $gereksinimi_karsilama_durumu_g=$dis_kaynak_dizi[0]["gereksinimi_karsilama_durumu"];
        }



        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Dış Kaynak Güncelleme Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">


                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                        <div class="row" style="font-size: 16px;">
                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <label>Birim Seçiniz</label>
                                <select class="form-control select2" id="birim" style="width: 100%;" name="birim">

                                    <?php
                                    $birim_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                    if(count($birim_kontrol)>0)
                                    {
                                        foreach($birim_kontrol as $d)
                                        {
                                            $ek="";
                                            if($birim_idd==$d["id"])
                                            {
                                                $ek="selected";
                                            }
                                            echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].'</option>';


                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Lütfen Birim Ekleyiniz");
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row" style="border:1px solid black;padding:10px;margin:10px;">
                            <div class="col-md-3" >
                                <label>Dış Kaynaklı Doküman:</label>
                                <input type="text" name="dokuman" class="form-control" style="width: 100%;" value="<?php echo $dokuman_g;?>">
                            </div>
                            <div class="col-md-3" >
                                <label>İzleme Metodu</label>
                                <textarea name="izleme" class="form-control" rows="2" style="width: 100%;"><?php echo $izleme_metodu_g;?></textarea>
                            </div>
                            <div class="col-md-3" >
                                <label>Güncelleme Tarihleri</label>
                                <input type="text" name="guncelleme" class="form-control tags_inpt" style="width: 100%;" value="<?php echo $guncelleme_tarihi_g;?>">
                                <span style="font-size: 12px;color:red;">Her tarih sonrası Enter a basınız </span>


                            </div>
                            <div class="col-md-3" >
                                <label>Gereksinimi Karşılama Durumu</label>
                                <textarea name="gereksinim" class="form-control" rows="2" style="width: 100%;"><?php echo $gereksinimi_karsilama_durumu_g;?></textarea>
                            </div>
                        </div>

                        <input type="submit" name="guncelle" value="GÜNCELLE" class="btn btn-success btn-block">
                    </form>
                    <div class="callout callout-info sonuc hidden">
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    else
    {
    ?>
    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Dış Kaynak Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped display datatable_class" style="width:100%;">
                    <thead>
                    <tr>

                        <th>İlgili Departman</th>
                        <th>Doküman Adı</th>
                        <th>İzleme Metodu</th>
                        <th>Revize Tarihleri</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $madde_tablo=$db->listele("dis_kaynak","*","durum=?",array(1));
                    if(count($madde_tablo)>0)
                    {
                        foreach($madde_tablo as $mt)
                        {
                            $t_birim="";
                            if(!empty($mt["bolum_id"]))
                            {
                                $birim_bilgi=$db->listele("birim","*","id=?",array($mt["bolum_id"]));

                                if(count($birim_bilgi)>0)
                                {
                                    $t_birim=$birim_bilgi[0]["adi"];
                                }
                            }


                            echo '<tr>';
                            echo '<td>'.$t_birim.'</td>';
                            echo '<td>'.$mt["dokuman"].'</td>';
                            echo '<td>'.$mt["izleme_metodu"].'</td>';
                            $trh_metin="";
                            if(!empty($mt["guncelleme_tarihi"]))
                            {
                                $g_tarihi_dizi=explode(",",$mt["guncelleme_tarihi"]);
                                foreach ($g_tarihi_dizi as $r=>$g)
                                {
                                    if($r==0)
                                    {
                                        $trh_metin=$g;
                                    }
                                    else
                                    {
                                        $trh_metin.="<br>".$g;
                                    }

                                }
                            }
                            echo '<td>'.$trh_metin.'</td>';
                            echo '<td><a href="dis_kaynak_listesi.php?islem=1&id='.sifrele($mt["id"]).'">Güncelle</a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($mt["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>

                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <?php
    }
    ?>
    <!-- /.content -->
</div>
<div class="modal fade" id="sil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Dış Kaynağı Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left silhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary silevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="sonuc_model">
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
    $("document").ready(function(){
        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=dis_kaynak",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="dis_kaynak_listesi.php";
                        })

                    }

                })
            });
            $(".silhayir").click(function(){
                $("#sil_model").modal('hide');
            });
        })

    });

</script>
<script type="text/javascript">

    $(function() {

        $('#uygulamalar').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
    });

</script>