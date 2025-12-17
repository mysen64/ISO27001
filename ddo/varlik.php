<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <?php
    if(isset($_GET["islem"]))
    {
    switch($_GET["islem"])
    {

    case 'varlik_guncelle':

    if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
    {
    $id=base64_decode($_GET["id"]);
    $varlik_bilgi=$db->listele("varlik","*","id=?",array($id));
    ?>
    <div class="row">
        <div class="col-md-12">
            <section class="content-header">
                <h3>
                    Varlık İşlemleri
                </h3>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                    <li class="active"> Varlık Ekleme Alanı</li>
                </ol>
            </section>
            <section class="content">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">

                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="varlik_form_guncelle">
                            <input type="hidden" name="id" value="<?php echo $id;?>"
                            <div class="row">
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Ana Kategori Seçimi</label>
                                        <select class="form-control select2" style="width: 100%;" name="ana_grup_id" id="ana_grup_id">
                                            <?php
                                            $anagrup_kontrol = $db->listele("varlik_ana_grup", "*", "durum=?", array(1));
                                            if(count($anagrup_kontrol)>0)
                                            {

                                                foreach($anagrup_kontrol as $d)
                                                {
                                                    $ek='';
                                                    if($d["id"]==$varlik_bilgi[0]["ana_grup_id"])
                                                    {
                                                        $ek='selected';
                                                    }
                                                    echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].'</option>';
                                                }
                                                ?>

                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Grubu</label>
                                        <select class="form-control select2" style="width: 100%;" name="grup_id" id="grup_id">
                                            <?php
                                            $altgrup_kontrol = $db->listele("varlik_alt_gruplari", "*", "durum=? AND ana_grup_id=?", array(1,$varlik_bilgi[0]["ana_grup_id"]));
                                            if(count($altgrup_kontrol)>0)
                                            {

                                                foreach($altgrup_kontrol as $e)
                                                {
                                                    $ek='';
                                                    if($e["id"]==$varlik_bilgi[0]["grup_id"])
                                                    {
                                                        $ek='selected';
                                                    }
                                                    echo '<option value="'.$e["id"].'" '.$ek.'>'.$e["grup_adi"].'</option>';
                                                }
                                                ?>

                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Adı</label>
                                        <input type="text" id="varlik" name="varlik" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["varlik"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Lokasyonu</label>
                                        <input type="text" id="lokasyon" name="lokasyon" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["lokasyon"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Açıklama</label>
                                        <input type="text" id="aciklama" name="aciklama" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["aciklama"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Gizlilik</label>
                                        <input type="number" id="gizlilik" name="gizlilik" class="form-control" min="1" max="5" value="<?php echo $varlik_bilgi[0]["gizlilik"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Bütünlük</label>
                                        <input type="number" id="butunluk" name="butunluk" class="form-control" min="1" max="5" value="<?php echo $varlik_bilgi[0]["butunluk"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Erişilebilirlik</label>
                                        <input type="number" id="erisilebilirlik" name="erisilebilirlik" class="form-control" min="1" max="5" value="<?php echo $varlik_bilgi[0]["erisilebilirlik"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Kritiklik Derecesi</label>
                                        <input type="number" id="kritiklik_derecesi" name="kritiklik_derecesi" class="form-control" min="0" max="100" value="<?php echo $varlik_bilgi[0]["kritiklik_derecesi"];?>">
                                    </div></div>
                                <div class="col-md-3"> <div class="form-group">
                                        <label>Varlık Sayısı</label>
                                        <input type="number" id="miktar" name="miktar" class="form-control" value="<?php echo $varlik_bilgi[0]["miktar"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Sahibi</label>
                                        <input type="text" id="varlik_sahibi" name="varlik_sahibi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["varlik_sahibi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>IP Adresi</label>
                                        <input type="text" id="ip_adresi" name="ip_adresi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["ip_adresi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>İşletim Sistemi</label>
                                        <input type="text" id="isletim_sistemi" name="isletim_sistemi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["isletim_sistemi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Birimi</label>
                                        <input type="text" id="varlik_birimi" name="varlik_birimi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["varlik_birimi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Operasyonel Sorumlusu</label>
                                        <input type="text" id="varligin_operasyonel_sorumlusu" name="varligin_operasyonel_sorumlusu" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["varligin_operasyonel_sorumlusu"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Kullanım Durumu</label>
                                        <input type="text" id="kullanim_durumu" name="kullanim_durumu" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["kullanim_durumu"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Varlık Hizmet Sınıfı</label>
                                        <select class="form-control" name="varlik_sinifi">
                                            <option value="0">Yok</option>
                                            <?php
                                            $siniflar=$db->listele("varlik_sinifi","*","durum=?",array(1));
                                            if(count($siniflar)>0)
                                            {
                                                foreach($siniflar as $sinifi)
                                                {
                                                    $ek='';
                                                    if($sinifi["id"]==$varlik_bilgi[0]["varlik_sinifi"])
                                                    {
                                                        $ek='selected';
                                                    }
                                                    echo '<option value="'.$sinifi["id"].'" '.$ek.'>'.$sinifi["gizlilik_sinifi"].'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Destek Alınan Sözleşme Türü</label>
                                        <input type="text" id="destek_alinan_sozlesme_turu" name="destek_alinan_sozlesme_turu" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["destek_alinan_sozlesme_turu"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Destek Alınan Sözleşme Süresi</label>
                                        <input type="text" id="destek_alinan_sozlesme_suresi" name="destek_alinan_sozlesme_suresi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["destek_alinan_sozlesme_suresi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>MAC Adresi</label>
                                        <input type="text" id="mac_adresi" name="mac_adresi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["mac_adresi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Seri No</label>
                                        <input type="text" id="seri_no" name="seri_no" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["seri_no"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Yazılım Sürümü</label>
                                        <input type="text" id="surumu" name="surumu" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["surumu"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Yazılım Yayıncısı</label>
                                        <input type="text" id="yayincisi" name="yayincisi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["yayincisi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Lisans Bilgileri</label>
                                        <input type="text" id="lisans_bilgileri" name="lisans_bilgileri" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["lisans_bilgileri"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Yazılım Sunucusu</label>
                                        <input type="text" id="yazilim_sunucusu" name="yazilim_sunucusu" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["yazilim_sunucusu"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Yazılım Edinim Tarihi</label>
                                        <input type="text" id="yazilim_edinim_tarihi" name="yazilim_edinim_tarihi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["yazilim_edinim_tarihi"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Kullanım Amacı</label>
                                        <input type="text" id="kullanim_amaci" name="kullanim_amaci" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["kullanim_amaci"];?>">
                                    </div></div>
                                <div class="col-md-3"><div class="form-group">
                                        <label>Üretici Desteği</label>
                                        <input type="text" id="uretici_destegi" name="uretici_destegi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["uretici_destegi"];?>">
                                    </div></div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class=" btn btn-primary btn-block">Güncelle</button>
                            </div>

                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <?php
    }
    break;
    case 'varlik_sil':

    if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
    {
    $id=base64_decode($_GET["id"]);
    if(isset($_POST["sil"]))
    {

            $db->guncelle("varlik","durum=?",array(0,$id),"id=?");

        success_alert("Başarılı bir şekilde silindi");
        sweet_mesaj("BAŞARILI",'success',"Silme işlemi Başarıyla yapıldı",$_SERVER['PHP_SELF']);
    }

    ?>
        <form action="<?php echo $_SERVER['REQUEST_URI'];?>" method="post">
            <input type="hidden" name="grup_id" value="<?php echo $id;?>">
            <div class="form-group">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> UYARI!</h4>

                    <p>Varlığı Silmek İstiyor musunuz?</p>
                    <div style="margin:20px;">
                        <input type="submit" id="sil" class=" btn btn-secondary" name="sil" value="SİL" style="color:black;">
                        <button type="button" id="silme" class=" btn btn-primary" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'">SİLME</button>
                    </div>

                </div>
            </div>


        </form>
    <?php

    }
    break;
    case 'varlik_ayrinti':
    if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
    {
    $id=base64_decode($_GET["id"]);
    $varlik_bilgi=$db->listele("varlik","*","id=?",array($id));
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Bilgileri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Bilgileri</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <table class="table table-bordered table-striped">
                                <tr>
                                    <?php
                                    $anagrup_kontrol = $db->listele("varlik_ana_grup", "*", "id=?", array($varlik_bilgi[0]["ana_grup_id"]));
                                    $altgrup_kontrol = $db->listele("varlik_alt_gruplari", "*", "id=?", array($varlik_bilgi[0]["grup_id"]));
                                    ?>
                                    <th>Varlık Ana Kategori Seçimi</th>
                                    <td><?php echo $anagrup_kontrol[0]["adi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Grubu</th>
                                    <td><?php echo $altgrup_kontrol[0]["grup_adi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Adı</th>
                                    <td><?php echo $varlik_bilgi[0]["varlik"];?></td>
                                </tr>
                                <tr>
                                    <th>Lokasyon</th>
                                    <td><?php echo $varlik_bilgi[0]["lokasyon"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Açıklama</th>
                                    <td><?php echo $varlik_bilgi[0]["aciklama"];?></td>
                                </tr>
                                <tr>
                                    <th>Gizlilik</th>
                                    <td><?php echo $varlik_bilgi[0]["gizlilik"];?></td>
                                </tr>
                                <tr>
                                    <th>Bütünlük</th>
                                    <td><?php echo $varlik_bilgi[0]["butunluk"];?></td>
                                </tr>
                                <tr>
                                    <th>Erişilebilirlik</th>
                                    <td><?php echo $varlik_bilgi[0]["erisilebilirlik"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Değeri</th>
                                    <td><?php echo $varlik_bilgi[0]["varlik_degeri"];?></td>
                                </tr>
                                <tr>
                                    <th>Kritiklik Derecesi</th>
                                    <td><?php echo $varlik_bilgi[0]["kritiklik_derecesi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Sayısı</th>
                                    <td><?php echo $varlik_bilgi[0]["miktar"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Sahibi</th>
                                    <td><?php echo $varlik_bilgi[0]["varlik_sahibi"];?></td>
                                </tr>
                                <tr>
                                    <th>IP Adresi</th>
                                    <td><?php echo $varlik_bilgi[0]["ip_adresi"];?></td>
                                </tr>
                                <tr>
                                    <th>İşletim Sistemi</th>
                                    <td><?php echo $varlik_bilgi[0]["isletim_sistemi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Birimi</th>
                                    <td><?php echo $varlik_bilgi[0]["varlik_birimi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Operasyonel Sorumlusu</th>
                                    <td><?php echo $varlik_bilgi[0]["varligin_operasyonel_sorumlusu"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Kullanım Durumu</th>
                                    <td><?php echo $varlik_bilgi[0]["kullanim_durumu"];?></td>
                                </tr>
                                <tr>
                                    <?php
                                       $siniflar=$db->listele("varlik_sinifi","*","id=?",array($varlik_bilgi[0]["varlik_sinifi"]));
                                      ?>
                                    <th>Varlık Hizmet Sınıfı</th>
                                    <td><?php echo count($siniflar)>0 ? $siniflar[0]["gizlilik_sinifi"] :'';?></td>
                                </tr>
                                <tr>
                                    <th>Destek Alınan Sözleşme Türü</th>
                                    <td><?php echo $varlik_bilgi[0]["destek_alinan_sozlesme_turu"];?></td>
                                </tr>
                                <tr>
                                    <th>Destek Alınan Sözleşme Süresi</th>
                                    <td><?php echo $varlik_bilgi[0]["destek_alinan_sozlesme_suresi"];?></td>
                                </tr>
                                <tr>
                                    <th>MAC Adresi</th>
                                    <td><?php echo $varlik_bilgi[0]["mac_adresi"];?></td>
                                </tr>
                                <tr>
                                    <th>Seri No</th>
                                    <td><?php echo $varlik_bilgi[0]["seri_no"];?></td>
                                </tr>
                                <tr>
                                    <th>Yazılım Sürümü</th>
                                    <td><?php echo $varlik_bilgi[0]["surumu"];?></td>
                                </tr>
                                <tr>
                                    <th>Yazılım Yayıncısı</th>
                                    <td><?php echo $varlik_bilgi[0]["yayincisi"];?></td>
                                </tr>
                                <tr>
                                    <th>Lisans Bilgileri</th>
                                    <td><?php echo $varlik_bilgi[0]["lisans_bilgileri"];?></td>
                                </tr>
                                <tr>
                                    <th>Yazılım Sunucusu</th>
                                    <td><?php echo $varlik_bilgi[0]["yazilim_sunucusu"];?></td>
                                </tr>
                                <tr>
                                    <th>Yazılım Edinim Tarihi</th>
                                    <td><?php echo $varlik_bilgi[0]["yazilim_edinim_tarihi"];?></td>
                                </tr>
                                <tr>
                                    <th>Kullanım Amacı</th>
                                    <td><?php echo $varlik_bilgi[0]["kullanim_amaci"];?></td>
                                </tr>
                                <tr>
                                    <th>Üretici Desteği</th>
                                    <td><?php echo $varlik_bilgi[0]["uretici_destegi"];?></td>
                                </tr>
                            </table>


                        </div>
                    </div>
                </section>
            </div>
        </div>
    <?php
    }
        break;

    default:
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    break;
    }
    }
    else
    {
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="varlik_form">
<div class="row">
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Ana Kategori Seçimi</label>
            <select class="form-control select2" style="width: 100%;" name="ana_grup_id" id="ana_grup_id">
                <?php
                $anagrup_kontrol = $db->listele("varlik_ana_grup", "*", "durum=?", array(1));
                if(count($anagrup_kontrol)>0)
                {
                    foreach($anagrup_kontrol as $d)
                    {
                        echo '<option value="'.$d["id"].'">'.$d["adi"].'</option>';
                    }
                    ?>

                    <?php
                }
                ?>
            </select>
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Grubu</label>
            <select class="form-control select2" style="width: 100%;" name="grup_id" id="grup_id">

            </select>
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Adı</label>
            <input type="text" id="varlik" name="varlik" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Lokasyonu</label>
            <input type="text" id="lokasyon" name="lokasyon" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Açıklama</label>
            <input type="text" id="aciklama" name="aciklama" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Gizlilik</label>
            <input type="number" id="gizlilik" name="gizlilik" class="form-control" min="1" max="5">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Bütünlük</label>
            <input type="number" id="butunluk" name="butunluk" class="form-control" min="1" max="5">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Erişilebilirlik</label>
            <input type="number" id="erisilebilirlik" name="erisilebilirlik" class="form-control" min="1" max="5">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Kritiklik Derecesi</label>
            <input type="number" id="kritiklik_derecesi" name="kritiklik_derecesi" class="form-control" min="0" max="100">
        </div></div>
    <div class="col-md-3"> <div class="form-group">
            <label>Varlık Sayısı</label>
            <input type="number" id="miktar" name="miktar" class="form-control">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Sahibi</label>
            <input type="text" id="varlik_sahibi" name="varlik_sahibi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>IP Adresi</label>
            <input type="text" id="ip_adresi" name="ip_adresi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>İşletim Sistemi</label>
            <input type="text" id="isletim_sistemi" name="isletim_sistemi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Birimi</label>
            <input type="text" id="varlik_birimi" name="varlik_birimi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Operasyonel Sorumlusu</label>
            <input type="text" id="varligin_operasyonel_sorumlusu" name="varligin_operasyonel_sorumlusu" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Kullanım Durumu</label>
            <input type="text" id="kullanim_durumu" name="kullanim_durumu" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Varlık Hizmet Sınıfı</label>
          <select class="form-control" name="varlik_sinifi">
              <option value="0">Yok</option>
              <?php
              $siniflar=$db->listele("varlik_sinifi","*","durum=?",array(1));
              if(count($siniflar)>0)
              {
                  foreach($siniflar as $sinifi)
                  {
                      echo '<option value="'.$sinifi["id"].'">'.$sinifi["gizlilik_sinifi"].'</option>';
                  }
              }
              ?>
          </select>
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Destek Alınan Sözleşme Türü</label>
            <input type="text" id="destek_alinan_sozlesme_turu" name="destek_alinan_sozlesme_turu" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Destek Alınan Sözleşme Süresi</label>
            <input type="text" id="destek_alinan_sozlesme_suresi" name="destek_alinan_sozlesme_suresi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>MAC Adresi</label>
            <input type="text" id="mac_adresi" name="mac_adresi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Seri No</label>
            <input type="text" id="seri_no" name="seri_no" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Yazılım Sürümü</label>
            <input type="text" id="surumu" name="surumu" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Yazılım Yayıncısı</label>
            <input type="text" id="yayincisi" name="yayincisi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Lisans Bilgileri</label>
            <input type="text" id="lisans_bilgileri" name="lisans_bilgileri" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Yazılım Sunucusu</label>
            <input type="text" id="yazilim_sunucusu" name="yazilim_sunucusu" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Yazılım Edinim Tarihi</label>
            <input type="text" id="yazilim_edinim_tarihi" name="yazilim_edinim_tarihi" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Kullanım Amacı</label>
            <input type="text" id="kullanim_amaci" name="kullanim_amaci" class="form-control" placeholder="">
        </div></div>
    <div class="col-md-3"><div class="form-group">
            <label>Üretici Desteği</label>
            <input type="text" id="uretici_destegi" name="uretici_destegi" class="form-control" placeholder="">
        </div></div>
</div>

                                <div class="form-group">
                                    <button type="submit" class=" btn btn-primary btn-block">Kaydet</button>
                                </div>

                            </form>

                            <table class="table table-bordered table-striped" id="varlik_table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Varlık Ana Grubu</th>
                                    <th>Varlık Grubu</th>
                                    <th>Varlık ID</th>
                                    <th>Varlık Adı</th>
                                    <th>Varlık Değeri</th>
                                    <th>Ayrıntı</th>
                                    <th>Güncelle</th>
                                    <th>Sil</th>
                                </tr>
                                </thead>

                            </table>
                        </div>

                    </div>
                </section>

            </div>
        </div>
        <?php
    }
    ?>



    <!-- /.content -->
</div>

<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $(document).ready(function(){

        $('#varlik_table').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=varlik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'ana_grup_adi'},
                    {data:'grup_adi'},
                    {data:'varlik_id'},
                    {data:'varlik'},
                    {data:'varlik_degeri'}


                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_ayrinti&id=${idd}" class="btn btn-info btn-sm"> Ayrıntı</a>`;

                            return html;
                        },targets:6
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_guncelle&id=${idd}" class="btn btn-warning btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:7
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:8
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]






        } );

    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
<script>
    $(document).ready(function(){

        $("#ana_grup_id").change(function(){

            $.ajax({
                url:"ajaxislemler.php?islem=grupgetir",
                data:"ana_grup_id="+$("#ana_grup_id").val(),
                method:"POST",
                success:function(e)
                {
                    $("#grup_id").html(e);
                }

            })

        });

        $(".grupsil").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model").modal();
            $(".grupsilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=anagrup",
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
                    url:"sil.php?islem=altgrup",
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

    $("#varlik_form").submit(function(e){
        e.preventDefault();
        $.ajax({
            type:'POST',
            data:$("#varlik_form").serialize(),
            url:'ajaxislemler.php?islem=varlik_olustur',
            success:function(response)
            {
                var title='UYARI';
                var icon='warning';
                var mesaj=response;
               if(response.trim()=='1')
               {
                    title='BAŞARILI';
                    icon='success';
                    mesaj='Başarılı bir şekilde kayıt gerçekleşti';
               }

                Swal.fire({
                    title: title,
                    icon: icon,
                    html:mesaj,
                    confirmButtonText: 'KAPAT',
                }).then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                        window.location.href='varlik.php';

                    }
                });
            }
        })
    });
    $("#varlik_form_guncelle").submit(function(e){
        e.preventDefault();
        $.ajax({
            type:'POST',
            data:$("#varlik_form_guncelle").serialize(),
            url:'ajaxislemler.php?islem=varlik_guncelle',
            success:function(response)
            {
                var title='UYARI';
                var icon='warning';
                var mesaj=response;
                if(response.trim()=='1')
                {
                    title='BAŞARILI';
                    icon='success';
                    mesaj='Başarılı bir şekilde kayıt güncellendi';
                }

                Swal.fire({
                    title: title,
                    icon: icon,
                    html:mesaj,
                    confirmButtonText: 'KAPAT',
                }).then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                        window.location.href='varlik.php';

                    }
                });
            }
        })
    })

</script>