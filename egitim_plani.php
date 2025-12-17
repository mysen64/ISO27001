<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
           Eğitim Planı
            <small>Eğitim Planı İşlemleri Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="surec.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Eğitim Planı</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);


        if (isset($_POST["guncelle"]))
        {

            if(empty($_POST["konu"]) || empty($_POST["katilimci"]) || empty($_POST["egitimci"]) || empty($_POST["ptarih"]))
            {
                red_alert("Lütfen tüm alanları doldurunuz");
            }
            else
            {

                $konu2=guvenlik($_POST["konu"]);

                $katilimci2=guvenlik($_POST["katilimci"]);

                $egitimci2=guvenlik($_POST["egitimci"]);

                $ptarih2=date("Y-m-d",strtotime(trim($_POST["ptarih"])));



                $trh=date("Y-m-d H:i:s");
                $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                if(count($kayit_bilgi)>0)
                {
                    $guncelleme_sonuc=$db->guncelle("egitim_plani","konu=?,katilimcilar=?,egitmen=?,plan_tarihi=?,deg_bilgi=?,birim_id=?",array($konu2,$katilimci2,$egitimci2,$ptarih2,$kayit_bilgi[0]["id"],$_POST["birim"],$id),"id=?");
                    if($guncelleme_sonuc==0)
                    {
                        red_alert("Eğitim  güncellenemedi");
                    }
                    else
                    {
                        success_alert("Eğitim başarılı bir şekilde güncellendi");
                    }
                }



            }

        }


        $egitim_bilgi_dizi=$db->listele("egitim_plani","*","id=?",array($id));
        if(count($egitim_bilgi_dizi)>0)
        {
            $konu=$egitim_bilgi_dizi[0]["konu"];
            $katilimcilar=$egitim_bilgi_dizi[0]["katilimcilar"];
            $egitmen=$egitim_bilgi_dizi[0]["egitmen"];
            $plan_tarihi=tarih_cevir($egitim_bilgi_dizi[0]["plan_tarihi"]);
            $birim=$egitim_bilgi_dizi[0]["birim_id"];
        }



        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Eğitim Planı Güncelleme Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Eğitim Yapılacak Birim</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
                                        <?php
                                        $birim_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($birim_kontrol)>0)
                                        {
                                            foreach($birim_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$birim)
                                                {
                                                    $ek="selected";
                                                }
                                                $birimmmmm_adi="";
                                                $birim_diziiii= birim_hiyerarsi($db,$d["id"]);
                                                if(count($birim_diziiii)==1)
                                                {
                                                    $birimmmmm_adi=$birim_diziiii[0];
                                                }
                                                else
                                                {
                                                    foreach($birim_diziiii as $key=>$bd)
                                                    {
                                                        if($key==0)
                                                        {
                                                            $birimmmmm_adi=$bd;
                                                        }
                                                        else
                                                        {
                                                            $birimmmmm_adi=$birimmmmm_adi."/".$bd;
                                                        }

                                                    }
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$birimmmmm_adi.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Konu</label>
                                    <textarea name="konu" class="form-control" style="width: 100%;"><?php echo $konu;?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Katılımcılar</label>
                                    <input id="katilimci" name="katilimci" type="text" class="tags" value="<?php echo $katilimcilar;?>">
                                    <small>Her katılımcı sonra ENTER tuşuna basın.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Eğitimciler</label>
                                    <input id="egitimci" name="egitimci" type="text" class="tags" value="<?php echo $egitmen;?>">
                                    <small>Her eğitimci sonrası ENTER tuşuna basın.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Plan Tarihi</label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input type="text" class="form-control pull-right date-pickerr" id="ptarih" name="ptarih" value="<?php echo $plan_tarihi;?>">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="guncelle" class="btn btn-success btn-block" value="Güncelle">
                            </div>
                        </div>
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
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Eğitim  Ekleme Alanı</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Eğitim Yapılacak Birim</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
                                        <?php
                                        $birim_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($birim_kontrol)>0)
                                        {
                                            foreach($birim_kontrol as $d)
                                            {
                                                $birimmmmm_adi="";
                                                $birim_diziiii= birim_hiyerarsi($db,$d["id"]);
                                                if(count($birim_diziiii)==1)
                                                {
                                                    $birimmmmm_adi=$birim_diziiii[0];
                                                }
                                                else
                                                {
                                                    foreach($birim_diziiii as $key=>$bd)
                                                    {
                                                        if($key==0)
                                                        {
                                                            $birimmmmm_adi=$bd;
                                                        }
                                                        else
                                                        {
                                                            $birimmmmm_adi=$birimmmmm_adi."/".$bd;
                                                        }

                                                    }
                                                }
                                                echo '<option value="'.$d["id"].'">'.$birimmmmm_adi.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Konu</label>
                                    <textarea name="konu" class="form-control" style="width: 100%;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Katılımcılar</label>
                                    <input id="katilimci" name="katilimci" type="text" class="tags">
                                    <small>Her katılımcı sonra ENTER tuşuna basın.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Eğitimciler</label>
                                    <input id="egitimci" name="egitimci" type="text" class="tags">
                                    <small>Her eğitimci sonrası ENTER tuşuna basın.</small>
                                </div>
                            </div>
                        </div>
                      <div class="row">
                          <div class="col-md-6">
                              <div class="form-group">
                                  <label>Plan Tarihi</label>
                                  <div class="input-group">
                                      <div class="input-group-addon">
                                          <i class="fa fa-calendar"></i>
                                      </div>
                                      <input type="text" class="form-control pull-right date-pickerr" id="ptarih" name="ptarih">
                                  </div>
                              </div>

                          </div>
                      </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="kaydet" class="btn btn-success btn-block" value="Kaydet">
                            </div>
                        </div>
                    </form>

                    <?php
                    if(isset($_POST["kaydet"]))
                    {
                        if(empty($_POST["konu"]) || empty($_POST["katilimci"]) || empty($_POST["egitimci"]) || empty($_POST["ptarih"]))
                        {
                            red_alert("Lütfen tüm alanları doldurunuz");
                        }
                        else
                        {
                            $konu=guvenlik($_POST["konu"]);

                            $katilimci=guvenlik($_POST["katilimci"]);

                            $egitimci=guvenlik($_POST["egitimci"]);

                            $ptarih=date("Y-m-d",strtotime(trim($_POST["ptarih"])));



                                $trh=date("Y-m-d H:i:s");
                                $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array(date("Y-m-d H:i:s"),$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                if(count($kayit_bilgi)>0)
                                {
                                    $ekleme_sonuc=$db->ekle("egitim_plani","konu,katilimcilar,egitmen,plan_tarihi,kayit_bilgi,durum,gerceklesme_durumu,donem_id,birim_id","?,?,?,?,?,?,?,?,?",
                                        array($konu,$katilimci,$egitimci,$ptarih,$kayit_bilgi[0]["id"],1,0,$_SESSION["kullanici_bilgi"]["donem_id"],$_POST["birim"]));
                                    if($ekleme_sonuc==0)
                                    {
                                        red_alert("Eğitim  eklenemedi");
                                    }
                                    else
                                    {
                                        success_alert("Eğitim başarılı bir şekilde eklendi");
                                    }
                                }



                        }
                    }
                    ?>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    ?>
    <!-- Main content -->

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Eğitim Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Dönem</th>
                        <th>Birim</th>
                        <th>Konu</th>
                        <th>Katılımcılar</th>
                        <th>Eğitmen</th>
                        <th>Plan Tarihi</th>
                        <th>Gerçekleşme Tarihi</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $egitim_tablo=$db->listele("egitim_plani","*","durum=? AND donem_id=?",array(1,$_SESSION["kullanici_bilgi"]["donem_id"]));
                    if(count($egitim_tablo)>0)
                    {
                        foreach($egitim_tablo as $st)
                        {

                            $g_tarih="";
                            if(!empty($st["gerceklesme_tarihi"]))
                            {
                                $g_tarih=tarih_cevir($st["gerceklesme_tarihi"]);
                            }
                            $donem_bilgi=$db->listele("donem_bilgi","*","id=?",array($st["donem_id"]));
                             $birim_dizi_hiyerarsi= birim_hiyerarsi($db, $st["birim_id"]);
                             $tum_birim="";
                             foreach ($birim_dizi_hiyerarsi as $ky=>$brm)
                             {
                                 if($ky==0)
                                 {
                                     $tum_birim=$brm;
                                 }
                                 else
                                 {
                                     $tum_birim.=" / ".$brm;
                                 }
                             }
                            $birim_bilgi=$db->listele("birim","*","id=?",array($st["birim_id"]));
                            echo '<tr>';
                            echo '<td>'.$donem_bilgi[0]["donem"].'</td>';
                            echo '<td>'.$tum_birim.'</td>';
                            echo '<td>'.$st["konu"].'</td>';
                            echo '<td>'.$st["katilimcilar"].'</td>';
                            echo '<td>'.$st["egitmen"].'</td>';
                            echo '<td>'.tarih_cevir($st["plan_tarihi"]).'</td>';
                            echo '<td>'.$g_tarih.'</td>';
                            echo '<td><a class="btn btn-link" href="egitim_plani.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Dönem</th>
                        <th>Birim</th>
                        <th>Konu</th>
                        <th>Katılımcılar</th>
                        <th>Eğitmen</th>
                        <th>Plan Tarihi</th>
                        <th>Gerçekleşme Tarihi</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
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
                <p>Eğitimi Silmek İstiyor musunuz?</p>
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
                    url:"sil.php?islem=egitim",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="egitim_plani.php";
                        })

                    }

                })
            })
        })

    });

</script>
<script type="text/javascript">

    $(function() {

        $('#katilimci').tagsInput({width:'auto'});
        $('#egitimci').tagsInput({width:'auto'});


    });

</script>