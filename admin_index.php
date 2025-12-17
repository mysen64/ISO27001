<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Görevler
        </h1>
        <ol class="breadcrumb">
            <li><a href="gorev_ata.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Görevler</li>
        </ol>
    </section>
    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Görev Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form method="post" action="admin_index.php">
                    <div class="col-md-2">
                        <select class="form-control select2" name="birim">
                            <option value="0">Birim Seçiniz</option>
                            <?php
                            $birimler=$db->listele('birim','*','durum=?',array(1));
                            if(count($birimler)>0)
                            {
                                foreach($birimler as $birim)
                                {
                                    echo '<option value="'.$birim["id"].'">'.$birim["adi"].'</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control select2" name="kullanici">
                            <option value="0">Kullanıcı Seçiniz</option>
                            <?php
                            $sorgu= $db->prepare('SELECT kullanici FROM kullanici_gorevleri_kul_gorev GROUP BY kullanici');
                            $sorgu->execute();
                            $kullanicilar=$sorgu->fetchAll(PDO::FETCH_ASSOC);

                            if(count($kullanicilar)>0)
                            {
                                foreach($kullanicilar as $kullanici)
                                {
                                    $kulalnici_blgi= $db->listele('kullanici','*','id=?',array($kullanici["kullanici"]));
                                    echo '<option value="'.$kulalnici_blgi[0]["id"].'">'.$kulalnici_blgi[0]["isim"].' '.$kulalnici_blgi[0]["soyisim"].'</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control select2" name="gorev_tamamlayan_kullanici">
                            <option value="">Seçiniz</option>
                            <option value="0">Görevi Devam Eden Kullanıcılar</option>
                            <option value="1">Görevi Tamamlayan Kullanıcılar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control select2" name="gorev_onaylama_durumu">
                            <option value="">Seçiniz</option>
                            <option value="0">Görevi Onaylamadıklarım</option>
                            <option value="1">Görevi Onayladıklarım</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-success" value="SEÇ" name="sec">
                    </div>
                </form>
                <?php
                $start=0;
                $length=2;
                $birim='';
                $kulid='';
                $where='durum=? ';
                $gorev_tamam_kullanici='';
                $gorev_onay_kullanici='';
                $wheredizi=array(1);
                if(isset($_GET["start"]))
                {
                    $start=$_GET["start"];
                }
                if(isset($_POST["birim"]) && !empty($_POST["birim"]) && is_numeric($_POST["birim"]))
                {
                    $birim=$_POST["birim"];
                }
                if(isset($_GET["birim"]) && !empty($_GET["birim"]) && is_numeric($_GET["birim"]))
                {
                    $birim=$_GET["birim"];
                }
                if(isset($_POST["kullanici"]) && !empty($_POST["kullanici"]) && is_numeric($_POST["kullanici"]))
                {
                    $kulid=$_POST["kullanici"];
                }
                if(isset($_GET["kullanici"]) && !empty($_GET["kullanici"]) && is_numeric($_GET["kullanici"]))
                {
                    $kulid=$_GET["kullanici"];
                }
                if(isset($_POST["gorev_tamamlayan_kullanici"]) && is_numeric($_POST["gorev_tamamlayan_kullanici"]))
                {
                    $gorev_tamam_kullanici=$_POST["gorev_tamamlayan_kullanici"];
                }
                if(isset($_GET["gorev_tamamlayan_kullanici"]) && is_numeric($_GET["gorev_tamamlayan_kullanici"]))
                {
                    $gorev_tamam_kullanici=$_GET["gorev_tamamlayan_kullanici"];
                }
                if(isset($_POST["gorev_onaylama_durumu"]) && is_numeric($_POST["gorev_onaylama_durumu"]))
                {
                    $gorev_onay_kullanici=$_POST["gorev_onaylama_durumu"];
                }
                if(isset($_GET["gorev_onaylama_durumu"]) && is_numeric($_GET["gorev_onaylama_durumu"]))
                {
                    $gorev_onay_kullanici=$_GET["gorev_onaylama_durumu"];
                }

                $get='';
                if(is_numeric($birim))
                {
                    $get.='&birim='.$birim;
                    $kullanicilar_birime_gore=$db->listele('kullanici','*','birim=?',array($birim));
                    if(count($kullanicilar_birime_gore)>0)
                    {
                        $where.='AND ( ';
                        foreach($kullanicilar_birime_gore as $s=>$kul_brm)
                        {
                            if($s==0)
                            {
                                $where.='kullanici=? ';
                            }
                            else
                            {
                                $where.=' OR kullanici=? ';
                            }
                            $wheredizi[]=$kul_brm["id"];

                        }
                        $where.=' ) ';
                    }
                    else
                    {
                        $where.=' AND kullanici=? ';
                        $wheredizi[]=0;
                    }
                }

                if(is_numeric($kulid))
                {
                    $get.='&kullanici='.$kulid;

                    $where.='AND kullanici=? ';
                    $wheredizi[]=$kulid;
                }
                if(is_numeric($gorev_tamam_kullanici))
                {
                    $get.='&gorev_tamamlayan_kullanici='.$gorev_tamam_kullanici;

                    $where.='AND bitirme_durumu_kullanici=? ';
                    $wheredizi[]=$gorev_tamam_kullanici;
                }
                if(is_numeric($gorev_onay_kullanici))
                {
                    $get.='&gorev_onaylama_durumu='.$gorev_onay_kullanici;

                    $where.='AND bitirme_durumu_admin=? ';
                    $wheredizi[]=$gorev_onay_kullanici;
                }
                $kullanici_gorevleri2 = $db->listele('kullanici_gorevleri_kul_gorev', '*', $where.' ORDER BY id DESC', $wheredizi);
                $kullanici_gorevleri = $db->listele('kullanici_gorevleri_kul_gorev', '*', $where.' ORDER BY id DESC LIMIT '.$start.','.$length, $wheredizi);


                if (count($kullanici_gorevleri) > 0) {
                    echo '<table class="table table-bordered table-striped">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>#</th>';
                    echo '<th>Görev</th>';
                    echo '<th>Görev Başlama Tarihi</th>';
                    echo '<th>Görev Bitiş Tarihi</th>';
                    echo '<th>Göreve Atanan Kullanıcı</th>';
                    echo '<th>Görev Mesajı</th>';
                    echo '<th>Görev Açıklaması</th>';
                    echo '<th>Görev Bağlantıları</th>';
                    echo '<th>Görevi Bitir</th>';
                    echo '<th>Admin Onay Durumu</th>';
                    echo '</tr>';
                    echo '<thead>';
                    $sira=1+$start;

                    foreach ($kullanici_gorevleri as $key => $kul_gorev) {

                        $kullanici_bilgi=$db->listele('kullanici','*','id=?',array($kul_gorev["kullanici"]));
                        $birim_bilgi=$db->listele('birim','*','id=?',array($kullanici_bilgi[0]["birim"]));
                        $kullanici_bitirme_durumu = '<span class="badge bg-green text-white text-uppercase text-lg-center" >Kullanıcı Görevi Bitirdi</span>';
                        if (empty($kul_gorev["bitirme_durumu_kullanici"])) {
                            $kullanici_bitirme_durumu = '<span class="badge bg-red text-white text-uppercase text-lg-center" >Görev Devam Ediyor</span>';
                        }
                        $admin_bitirme_durumu = '<span class="badge bg-green text-white text-uppercase text-lg-center" >Görev Bitirildi</span>';
                        if (empty($kul_gorev["bitirme_durumu_admin"])) {
                            $admin_bitirme_durumu = '<button type="button" class="btn btn-primary" onclick="gorev_bitir('.$kul_gorev["id"].')">Bitir</button>';
                        }
                        $gorev_bilgi = $db->listele('kullanici_gorevleri', '*', 'id=?', array($kul_gorev["gorev_id"]));
                        $gorev_turu_bilgi = $db->listele('gorev_turleri', '*', 'id=?', array($gorev_bilgi[0]["gorev_turu"]));
                        $gorev_menu_bilgi = $db->listele('gorev_menu', '*', 'gorev_turu_id=?', array($gorev_bilgi[0]["gorev_turu"]));
                        if (count($gorev_menu_bilgi) > 0) {
                            $menuler = '';
                            foreach ($gorev_menu_bilgi as $gmb) {
                                $menu_bilgi = $db->listele('menu_liste', '*', 'id=?', array($gmb["menu_id"]));
                                $menuler .= '<p><a href="' . $menu_bilgi[0]["menu_link"] . '">' . $menu_bilgi[0]["menu_adi"] . '</a></p>';
                            }
                        }

                        echo '<tr>';
                        echo '<td>' . $sira . '</td>';
                        echo '<td>' . $gorev_turu_bilgi[0]["gorev"] . '</td>';
                        echo '<td>' . tarih_cevir($gorev_bilgi[0]["bas_tarihi"]) . '</td>';
                        echo '<td>' . tarih_cevir($gorev_bilgi[0]["bitis_tarihi"]) . '</td>';
                        echo '<td>' . $birim_bilgi[0]["adi"].' - '.$kullanici_bilgi[0]["isim"].' '.$kullanici_bilgi[0]["soyisim"]. '</td>';
                        echo '<td>' . $gorev_bilgi[0]["aciklama"] . '</td>';
                        echo '<td>' . $gorev_turu_bilgi[0]["aciklama"] . '</td>';
                        echo '<td>' . $menuler . '</td>';
                        echo '<td>' . $kullanici_bitirme_durumu . '</td>';
                        echo '<td>' . $admin_bitirme_durumu . '</td>';
                        echo '</tr>';
                        $sira++;
                    }
                    echo '</table>';
                    echo '<div class="left">Toplam Veri Sayısı: '.count($kullanici_gorevleri2).'</div>';
                    echo '<nav aria-label="Page navigation example"><ul class="pagination">';

                    $safyasayisi=(int)(count($kullanici_gorevleri2)/$length);
                    echo' <li class="page-item"><a class="page-link" href="admin_index.php?start=0'.$get.'">İlk</a></li>';
                    if($start>0)
                    {
                        $sayfa_sira=$start/$length;
                        $sayfa_sira=$sayfa_sira-1;
                        echo ' <li class="page-item">
      <a class="page-link" href="admin_index.php?start='.($sayfa_sira*$length).$get.'" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
        <span class="sr-only">Önceki</span>
      </a>
    </li>';
                    }
                    $sayfa_sira=$start/$length;
                    $sayfa_sira=$sayfa_sira+1;
                    if(count($kullanici_gorevleri2)>($sayfa_sira*$length))
                    {

                        echo ' <li class="page-item">
      <a class="page-link" href="admin_index.php?start='.($sayfa_sira*$length).$get.'" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
        <span class="sr-only">Sonraki</span>
      </a>
    </li>';
                        echo' <li class="page-item"><a class="page-link" href="admin_index.php?start='.($sayfa_sira*$length).$get.'">Son</a></li>';
                    }



                    echo ' </ul></nav>';


                }

                ?>

            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <section class="content-header">
        <h3>
            Sisteme Giriş Yetkisi Olan Kullanıcılar
        </h3>
        <ol class="breadcrumb">
            <li><a href="gorev_ata.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Kullanıcılar</li>
        </ol>
    </section>
    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Kullanıcı Listesi</h3>
                <button type="button" class="btn btn-default" data-toggle="modal" data-target="#kullanici_ekleme" style="margin-right:20px;float: right;"><i class="fa fa-plus"></i></button>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Birim</th>
                        <th>İsim-Soyisim</th>
                        <th>Mail Adresi</th>
                        <th>Kullanıcı Rolü</th>
                        <th>Kayıt Bilgisi</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                        <th>Şifre Güncelle</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $kullanici_tablo=$db->listele("kullanici","*","durum=? AND rol>?",array(1,0));
                    if(count($kullanici_tablo)>0)
                    {
                        foreach($kullanici_tablo as $st)
                        {


                            $birim_bilgi=$db->listele("birim","*","id=?",array($st["birim"]));
                            $rol_bilgi=$db->listele("roller","*","id=?",array($st["rol"]));
                            $kayit_bilgi=$db->listele("kayit_bilgi","*","id=?",array($st["kayit_id"]));
                            $trhhh='';
                            if(count($kayit_bilgi)>0)
                            {
                                $trhhh=tarih_saat_cevir($kayit_bilgi[0]["tarih"]);
                            }
                            echo '<tr>';
                            echo '<td>'.$birim_bilgi[0]["adi"].'</td>';
                            echo '<td>'.$st["isim"].' '.$st["soyisim"].'</td>';
                            echo '<td>'.$st["mail"].'</td>';
                            echo '<td>'.$rol_bilgi[0]["rol"].'</td>';
                            echo '<td>'.$trhhh.'</td>';
                            echo '<td><a class="btn btn-link" href="kullanici.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link" href="kullanici.php?islem=3&id='.sifrele($st["id"]).'"><i class="fa fa-lock" style="font-size: 18px;"></i></a></td>';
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
                                            $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                            $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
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
</script>
<script>
    function gorev_bitir(id)
    {
        $.ajax({
            type:'POST',
            url:'ajaxislemler.php?islem=gorevbitiradmin',
            data:'id='+id,
            success:function (e){
                swal.fire({
                    icon:'success',
                    title:'BAŞARILI',
                    html:'Başarıyla görev tamamlandı'
                }).then(function(){
                    window.location.href='admin_index.php';
                });

            }
        });
    }
</script>