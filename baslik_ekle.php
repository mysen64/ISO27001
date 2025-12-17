<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Doküman Başlıkları Ekleme Paneli
            <small> Doküman Başlıkları Ekleme Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="kullanici_index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Doküman Başlıkları Ekleme Paneli</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
        $tur=$_GET["tur"];


        if (isset($_POST["guncelle"])) {
            if (empty($_POST["baslik"])) {
                red_alert("Lütfen tüm alanları doldurunuz");
            } else {
                $baslik = guvenlik($_POST["baslik"]);


                $baslik_kontrol = $db->listele($tur, "*", "baslik=? AND durum=? AND id<>?", array($baslik, 1,$id));
                if (count($baslik_kontrol) == 0) {
                    $trh = date("Y-m-d H:i:s");
                    $db->ekle("deg_bilgi", "tarih,ip,kul_id", "?,?,?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                    $kayit_bilgi = $db->listele("deg_bilgi", "*", "tarih=? AND ip=? AND kul_id=?", array(date("Y-m-d H:i:s"), $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                    if (count($kayit_bilgi) > 0) {

                        $ekleme_sonuc = $db->guncelle($tur, "baslik=?,deg_bilgi=?",
                            array($baslik,$kayit_bilgi[0]["id"],$id),"id=?");

                        if ($ekleme_sonuc == 0) {
                            red_alert("Başlık güncellenemedi");
                        } else {
                            success_alert("Başlık başarılı bir şekilde güncellendi");
                        }
                    }

                } else {
                    warning_alert("Aynı isimde kayıtlı başlık bulunmaktadır.");
                }

            }
        }


        $baslikk_bilgi_dizi=$db->listele($tur,"*","id=?",array($id));
        if(count($baslikk_bilgi_dizi)>0)
        {

            $baslik=$baslikk_bilgi_dizi[0]["baslik"];
        }



        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Başlık Güncelleme Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <label> Başlık </label>
                                <input type="text" id="baslik1" name="baslik" value="<?php echo $baslik;?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="guncelle" class="btn btn-warning btn-block" value="Güncelle">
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
                    <h3 class="box-title"> Doküman Başlıkları Ekleme Paneli</h3>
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
                                    <label>Başlık Türü:</label>
                                    <select class="form-control select2" style="width: 100%;" name="baslik_turu" id="baslik_turu">
                                    <option value="politika_basliklari">Politika</option>
                                        <option value="prosedur_basliklari">Prosedür</option>
                                        <option value="talimat_basliklari">Talimat</option>
                                        <option value="gorev_tanimi_basliklari">Görev Tanımı</option>
                                        <option value="form_basliklari">Form</option>
                                        <option value="liste_baslik">Listeler</option>
                                        <option value="sozlesme_baslik">Sözleşmeler</option>
                                        <option value="rapor_baslik">Raporlar</option>
                                        <option value="plan_baslik">Planlar</option>
                                        <option value="sema_baslik">Şemalar</option>
                                        <option value="taahhutname_baslik">Taahhütnameler</option>
                                        <option value="surec_baslik">Süreçler</option>
                                        <option value="genel_dokuman_baslik">Genel Dokümanlar</option>
                                        <option value="kayit_baslik">Kayıtlar</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <table class="table table-bordered table-striped" id="eklenecek_tablo">
                                <tr>
                                    <td><div class="form-group"><label>Başlık</label> <input type="text"  name="baslik[]" class="form-control"></div></td>
                                    <td><button type="button"  class="btn btn-danger inputsil" ><i  class="fa fa-minus"></i></button></td>
                                    <td><button type="button"  class="btn btn-success inputekle" ><i  class="fa fa-plus"></i></button></td>
                                </tr>
                            </table>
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
                        if(count($_POST["baslik"])==0)
                        {
                            red_alert("Lütfen tüm alanları doldurunuz");
                        }
                        else
                        {

                            $kayit_bilgi_degeri=1;

                            foreach($_POST["baslik"] as $b)
                            {
                                if(empty(trim($b)))
                                {
                                    continue;
                                }
                                $baslik_degeri=guvenlik($b);
                                $baslik_kontrol=$db->listele($_POST["baslik_turu"],"*","baslik=? AND durum=?",array($baslik_degeri,1));
                                if(count($baslik_kontrol)==0)
                                {

                                        $ekleme_sonuc=$db->ekle($_POST["baslik_turu"],"baslik,kayit_bilgi,durum","?,?,?",array($b,$kayit_bilgi_degeri,1));

                                        if($ekleme_sonuc==0)
                                        {
                                            red_alert($b." başlığı eklenemedi");
                                        }
                                        else
                                        {
                                            success_alert($b." başlığı başarılı bir şekilde eklendi");
                                        }
                                }
                                else
                                {
                                    warning_alert($baslik_degeri." Başlığı kayıtlıdır.");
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
                <h3 class="box-title">Başlık Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Başlık Türü</th>
                        <th>Başlık</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $poltika_baslik_tablo=$db->listele("politika_basliklari","*","durum=?",array(1));
                    if(count($poltika_baslik_tablo)>0)
                    {
                        foreach($poltika_baslik_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Politika Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=politika_basliklari&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="politika_basliklari" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $prosedur_basliklari_tablo=$db->listele("prosedur_basliklari","*","durum=?",array(1));
                    if(count($prosedur_basliklari_tablo)>0)
                    {
                        foreach($prosedur_basliklari_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Prosedür Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=prosedur_basliklari&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="prosedur_basliklari" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $talimat_basliklari_tablo=$db->listele("talimat_basliklari","*","durum=?",array(1));
                    if(count($talimat_basliklari_tablo)>0)
                    {
                        foreach($talimat_basliklari_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Talimat Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=talimat_basliklari&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="talimat_basliklari" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $gorev_tanimi_basliklari_tablo=$db->listele("gorev_tanimi_basliklari","*","durum=?",array(1));
                    if(count($gorev_tanimi_basliklari_tablo)>0)
                    {
                        foreach($gorev_tanimi_basliklari_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Görev Tanımı Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=gorev_tanimi_basliklari&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="gorev_tanimi_basliklari" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $form_baslik_tablo=$db->listele("form_basliklari","*","durum=?",array(1));
                    if(count($form_baslik_tablo)>0)
                    {
                        foreach($form_baslik_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Form Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=form_basliklari&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="form_basliklari" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $liste_tablo=$db->listele("liste_baslik","*","durum=?",array(1));
                    if(count($liste_tablo)>0)
                    {
                        foreach($liste_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Liste Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=liste_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="liste_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $sozlesme_tablo=$db->listele("sozlesme_baslik","*","durum=?",array(1));
                    if(count($sozlesme_tablo)>0)
                    {
                        foreach($sozlesme_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Sözleşme Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=sozlesme_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="sozlesme_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $plan_tablo=$db->listele("plan_baslik","*","durum=?",array(1));
                    if(count($plan_tablo)>0)
                    {
                        foreach($plan_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Plan Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=plan_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="plan_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $rapor_tablo=$db->listele("rapor_baslik","*","durum=?",array(1));
                    if(count($rapor_tablo)>0)
                    {
                        foreach($rapor_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Rapor Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=rapor_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="rapor_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $sema_tablo=$db->listele("sema_baslik","*","durum=?",array(1));
                    if(count($sema_tablo)>0)
                    {
                        foreach($sema_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Şema Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=sema_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="sema_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $taahhutname_tablo=$db->listele("taahhutname_baslik","*","durum=?",array(1));
                    if(count($taahhutname_tablo)>0)
                    {
                        foreach($taahhutname_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Taahhutname Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=taahhutname_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="taahhutname_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $surec_baslik_tablo=$db->listele("surec_baslik","*","durum=?",array(1));
                    if(count($surec_baslik_tablo)>0)
                    {
                        foreach($surec_baslik_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Süreç Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=surec_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="surec_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $genel_dokuman_baslik_tablo=$db->listele("genel_dokuman_baslik","*","durum=?",array(1));
                    if(count($genel_dokuman_baslik_tablo)>0)
                    {
                        foreach($genel_dokuman_baslik_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Genel Doküman Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=genel_dokuman_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="genel_dokuman_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    $kayit_baslik_tablo=$db->listele("kayit_baslik","*","durum=?",array(1));
                    if(count($kayit_baslik_tablo)>0)
                    {
                        foreach($kayit_baslik_tablo as $st)
                        {


                            echo '<tr>';
                            echo '<td>Kayıt Başlığı</td>';
                            echo '<td>'.$st["baslik"].'</td>';
                            echo '<td><a class="btn btn-link" href="baslik_ekle.php?tur=kayit_baslik&islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-tur="kayit_baslik" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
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
                <p>Başlığı Silmek İstiyor musunuz?</p>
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
            var tur=$(this).attr("data-tur");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=baslik",
                    data:"id="+x+"&tur="+tur,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="baslik_ekle.php";
                        })

                    }

                })
            })
        })

    });

</script>
<script type="text/javascript">

    $(function() {

        $('#kaynak').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
        $('#sonuc').monthpicker();

    });
    (function() {
        $(document).on('click', '.inputekle', function(e) {
            e.preventDefault();
            return   $("#eklenecek_tablo").append('<tr> <td><div class="form-group"><label>Başlık</label> <input type="text"  name="baslik[]" class="form-control"></div></td><td><button type="button"  class="btn btn-danger inputsil" ><i  class="fa fa-minus"></i></button></td><td><button type="button"  class="btn btn-success inputekle" ><i  class="fa fa-plus"></i></button></td></tr>');
        });

        $(document).on('click', '.inputsil', function(e) {
            e.preventDefault();
            return $(this).parent().parent().remove();
        });
    }).call(this);
</script>