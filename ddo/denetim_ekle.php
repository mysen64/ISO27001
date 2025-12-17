<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
<div class="row">
    <div class="col-md-6"><section class="content-header">
            <h3>
                Denetim Ekle
            </h3>
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                <li class="active">Denetim Ekleme Alanı</li>
            </ol>
        </section>
        <section class="content">
            <div class="box">
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                        <div class="form-group">
                            <label>Denetim Yapılacak Kurum</label>
                            <input type="text" name="kurum" class="form-control" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>Denetim Tarihi:</label>

                            <div class="input-group date">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control pull-right tarih" name="denetim_tarihi">
                            </div>

                            <!-- /.input group -->
                        </div>
                        <table class="table table-bordered">
<tr>
    <td colspan="2"><h3>Denetleyen:</h3></td>
</tr>

                            <tr>
                                <td>
                                  <label>
                                   <div>
                                   <div style="float: left; margin-right:10px;">Kurum Personeli</div>
                                   <div style="float: left;"><input type="checkbox" class="minimal-red" value="1" name="kurum_personeli"></div>
                                    </div>
                                    </label>
                                </td>
                                <td>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label>
                                        <div>
                                            <div style="float: left; margin-right:10px;">Kurum Dışı Geçici Görevlendirme</div>
                                            <div style="float: left;"><input type="checkbox" class="minimal-red" value="2" name="kurum_disi_gorevlendirme"></div>
                                        </div>
                                    </label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <label>Kurum Adı:</label>
                                        <input type="text" name="kurum_adi" class="form-control" placeholder="">
                                    </div>

                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label>
                                        <div>
                                            <div style="float: left; margin-right:10px;">Firma</div>
                                            <div style="float: left;"><input type="checkbox" class="minimal-red" value="2" name="firma"></div>
                                        </div>
                                    </label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <label>Firma Adı:</label>
                                        <input type="text" name="firma_adi" class="form-control" placeholder="">
                                    </div>

                                </td>
                            </tr>

                        </table>
                        <div class="form-group">
                            <input type="submit" id="denetim_ekle" class=" btn btn-primary" name="denetim_kaydet" value="Kaydet">
                        </div>
                    </form>
                    <?php
                    if(isset($_POST["denetim_kaydet"]))
                    {
                        if(empty($_POST["denetim_tarihi"]) || empty($_POST["kurum"]))
                        {
                            if(empty($_POST["kurum_personeli"]) )
                           red_alert("Lütfen Tüm alanları doldurunuz");
                        }
                        else
                        {
                            $kurum=guvenlik($_POST["kurum"]);
                            $kayit_id=kayit_bilgi_getir($db);
                            $denetim_tarihi=date("Y-m-d",strtotime(trim($_POST["denetim_tarihi"])));
                            $sonuc=$db->ekle("denetim_bilgi","denetim_tarihi,kurum,durum,kayit_bilgi","?,?,?,?",array($denetim_tarihi,$kurum,1,$kayit_id));
                            if($sonuc)
                            {
                                success_alert("Başarılı bir şekilde kayıt gerçekleşti");
                            }
                            else
                            {
                                red_alert("Ekleme işlemi başarısız");
                            }

                        }
                    }
                    ?>

                </div>

            </div>
        </section></div>
    <div class="col-md-6"><section class="content-header">
            <h3>
                Denetim Ekle
            </h3>
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                <li class="active">Denetim Ekleme Alanı</li>
            </ol>
        </section>
        <section class="content">
            <div class="box">
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                        <div class="form-group">
                            <label>Denetim Seçiniz</label>
                            <select class="form-control select2" style="width: 100%;" name="denetim" id="denetim">
                                <?php
                                $denetim_kontrol = $db->listele("denetim_bilgi", "*", "durum=?", array(1));
                                if(count($denetim_kontrol)>0)
                                {
                                    foreach($denetim_kontrol as $d)
                                    {
                                        echo '<option value="'.$d["id"].'">'.$d["kurum"].' '.tarih_cevir($d["denetim_tarihi"]).'</option>';
                                    }
                                    ?>

                                    <?php
                                }
                                ?>
                            </select>
                        </div>




                        <div class="form-group">
                            <button type="button" id="denetim_ekle" class=" btn btn-primary">Kaydet</button>
                        </div>
                    </form>
                </div>

            </div>
        </section></div>
</div>




    <section class="content-header">
        <h3>
            Kullanıcı Rolleri
        </h3>
        <ol class="breadcrumb">
            <li><a href="gorev_ata.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Kullanıcı Rolleri</li>
        </ol>
    </section>
    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Rol Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Rol</th>
                        <th>Kayıtlı Menüler</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $rol_tablo=$db->listele("roller","*","durum=?",array(1));
                    if(count($rol_tablo)>0)
                    {

                        foreach($rol_tablo as $st)
                        {
                            if($st["rol"]=="Admin")
                            {
                                continue;
                            }
                            if(!empty($st["menu"]))
                            {
                                $menu_liste2=explode("+",$st["menu"]);
                                $mn="";
                                $katergori_liste=$db->listele("menu_kategori","*","durum=?",array(1));
                                if(count($katergori_liste)>0)
                                {

                                    foreach($katergori_liste as $kl)
                                    {
                                        $menu_liste=$db->listele("menu_liste","*","menu_kat_id=?",array($kl["id"]));
                                        if(count($menu_liste)>0)
                                        {

                                            $mn.='<p> <b>'.$kl["kategori"]." :</b>";
                                            $sira=1;
                                            foreach($menu_liste as $ml)
                                            {

                                                if(in_array($ml["id"],$menu_liste2))
                                                {
                                                    $mn.=" ".$sira++.") ".$ml["menu_adi"]." ";

                                                }

                                            }
                                            $mn.='</p>';

                                        }

                                    }


                                }
                            }
                            else
                            {
                                $mn="";
                            }

                            echo '<tr>';
                            echo '<td>'.$st["rol"].'</td>';
                            echo '<td>'.$mn.'</td>';

                            echo '<td><a class="btn btn-link" href="rol.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link rolsil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Rol</th>
                        <th>Kayıtlı Menüler</th>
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
<div class="modal fade" id="kullanici_ekleme">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Kullanıcı Ekleme Alanı</h4>
            </div>
            <div class="modal-body">
                <section class="content">
                    <div class="box box-default">

                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="kullanici_kayit_formu">
                                <div class="row" style="font-size: 16px;">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Kullanıcı İsmi:</label>
                                            <input type="text" name="kul_ad" class="form-control" style="width: 100%;">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Kullanıcı Soyİsmi:</label>
                                            <input type="text" name="kul_soyad" class="form-control" style="width: 100%;">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Kullanıcı Mail Adresi:</label>
                                            <input type="text" name="kul_mail" class="form-control" style="width: 100%;">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Birim Seçiniz</label>
                                            <select class="form-control select2" style="width: 100%;" name="kul_birim">
                                                <?php
                                                $birimkontrol = $db->listele("birim", "*", "durum=?", array(1));
                                                if(count($birimkontrol)>0)
                                                {
                                                    foreach($birimkontrol as $d)
                                                    {
                                                        if(!empty($d["ust_birim_id"]))
                                                        {
                                                            $birimkontrol2 = $db->listele("birim", "*", "id=?", array($d["ust_birim_id"]));
                                                            $ust_birim_adi=$birimkontrol2[0]["adi"]."/";
                                                        }
                                                        else
                                                        {
                                                            $ust_birim_adi="";
                                                        }

                                                        echo '<option value="'.$d["id"].'">'.$ust_birim_adi.$d["adi"].'</option>';
                                                    }

                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Kullanıcı Rolü Seçiniz</label>
                                            <select class="form-control select2" style="width: 100%;" name="kul_rol">
                                                <?php
                                                $rolkontrol = $db->listele("roller", "*", "durum=?", array(1));
                                                if(count($rolkontrol)>0)
                                                {
                                                    foreach($rolkontrol as $d)
                                                    {
                                                        echo '<option value="'.$d["id"].'">'.$d["rol"].'</option>';
                                                    }

                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Şifre:</label>
                                            <input type="text" name="kul_pass" id="kul_pass" class="form-control" style="width: 100%;">
                                            <button type="button" id="generate_btn" class="btn btn-sm btn-danger">Şifre Üret</button>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                        <input type="button" name="kaydet" id="kaydet" value="Kaydet" class="btn btn-primary btn-block" style="font-size: large">
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </form>
                            <div id="sonuc"></div>

                            <?php
                            if(isset($_POST["kaydet"]))
                            {
                                if(empty($_POST["kul_ad"]) || empty($_POST["kul_soyad"]) || empty($_POST["kul_birim"]) || empty($_POST["kul_mail"]) || empty($_POST["kul_pass"]) || empty($_POST["kul_rol"]))
                                {
                                    red_alert("Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    if(sifrekontrol($_POST["kul_pass"]))
                                    {
                                        $kulad=guvenlik($_POST["kul_ad"]);
                                        $kulsoyad=guvenlik($_POST["kul_soyad"]);
                                        $kulbirim=guvenlik($_POST["kul_birim"]);
                                        $kulmail=guvenlik($_POST["kul_mail"]);
                                        $kulrol=guvenlik($_POST["kul_rol"]);
                                        $kulpass=md5($_POST["kul_pass"]);

                                        $kullanici_kontrol=$db->listele("kullanici","*","mail=? AND durum=?",array($kulmail,1));
                                        if(count($kullanici_kontrol)==0)
                                        {   $trhh=date("Y-m-d H:i:s");
                                            $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["user"]));
                                            $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["user"]));
                                            if(count($kayit_bilgi)>0)
                                            {
                                                $ekleme_sonuc=$db->ekle("kullanici","isim,soyisim,mail,birim,durum,kayit_id,rol,photo","?,?,?,?,?,?,?,?",array($kulad,$kulsoyad,$kulmail,$kulbirim,1,$kayit_bilgi[0]["id"],$kulrol,"avatar5.png"));
                                                if($ekleme_sonuc==0)
                                                {

                                                    red_alert("Kullanıcı eklenemedi");
                                                }
                                                else
                                                {
                                                    $kullanici_bilgi=$db->listele("kullanici","*","mail=? AND durum=?",array($kulmail,1));
                                                    $ekleme_sonuc2=$db->ekle("giris","mail,pass,kul_id,kayit_bilgi,durum","?,?,?,?,?",array($kulmail,$kulpass,$kullanici_bilgi[0]["id"],$kayit_bilgi[0]["id"],1));
                                                    if($ekleme_sonuc2==1){success_alert("Kullanıcı başarılı bir şekilde eklendi");}
                                                }
                                            }

                                        }
                                        else
                                        {
                                            warning_alert("Mail adresi sistemimizde kayıtlıdır.");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Şifre geçersiz.");
                                    }


                                }
                            }
                            ?>
                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->

                    </div>

                </section>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary kapat_model">Kapat</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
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
                <p>Kullanıcıyı Silmek İstiyor musunuz?</p>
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

<div class="modal fade" id="sil_model_rol">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Rolü Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left silhayir_rol" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary silevet_rol">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="sonuc_model_rol">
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
        $("#sonuc").hide();

        $("#generate_btn").click(function(){
            $("#kul_pass").val(generatePassword());
        });
        $("#kul_pass").val(generatePassword());
        $("#kaydet").click(function(){
            var datas=$("#kullanici_kayit_formu").serialize();

            $.ajax({
                url:"ajaxislemler.php?islem=kullanici_kayit",
                type:"POST",
                data:datas,
                success:function(e)
                {
                    $("#sonuc").html("");
                    $("#sonuc").html(e);
                    $("#sonuc").show();
                }

            });
        });
        $(".kapat_model").click(function(){
            window.location.href="index.php";
        });
        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=kullanici",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="kullanici.php";
                        })

                    }

                })
            });
            $(".silhayir").click(function(){
                $("#sil_model").modal('hide');
            });
        });
        $(".rolsil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model_rol").modal();
            $(".silevet_rol").click(function(){
                $.ajax({
                    url:"sil.php?islem=rol",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model_rol").modal('hide');
                        $("#sonuc_model_rol #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model_rol").modal();
                        $(".kapat").click(function(){
                            window.location.href="index.php";
                        })

                    }

                })
            })
        });

    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>