<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Birim Yükleme İşlemleri
        </h1>
    </section>
    <?php
    if(isset($_GET["islem"]))
    {
    switch($_GET["islem"])
    {

    case 'varlik_guncelle':

    if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
    {
        $id=base64_decode($_GET["id"]);
        $varlik_bilgi=$db->listele("varlik_envanteri","*","id=?",array($id));
        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="" method="post" id="varlik_form_guncelle">
                                <input type="hidden" name="id" value="<?php echo $id;?>">
                                <div class="row">
                                    <div class="col-md-3"><div class="form-group">
                                            <label>Varlık Birimi</label>
                                            <select class="form-control select2" style="width: 100%;" name="birim_id" id="birim_id">
                                                <?php
                                                $birimler = $db->listele("birim", "*", "durum=?", array(1));
                                                if(count($birimler)>0)
                                                {
                                                    foreach($birimler as $birim)
                                                    {
                                                        $ek="";
                                                        if($birim["id"]==$varlik_bilgi[0]["birim_id"])
                                                        {
                                                            $ek='selected';
                                                        }
                                                        echo '<option value="'.$birim["id"].'" '.$ek.'>'.$birim["adi"].'</option>';
                                                    }
                                                    ?>

                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div></div>
                                    <div class="col-md-3"><div class="form-group">
                                            <label>Varlık Ana Kategori Seçimi</label>
                                            <select class="form-control select2" style="width: 100%;" name="ana_kat_id" id="ana_kat_id">
                                                <?php
                                                $anagrup_kontrol = $db->listele("varlik_kategorileri", "*", "durum=? AND ust_kat_id=?", array(1,0));
                                                if(count($anagrup_kontrol)>0)
                                                {
                                                    foreach($anagrup_kontrol as $d)
                                                    {
                                                        $ek="";
                                                        if($d["id"]==$varlik_bilgi[0]["ana_kat_id"])
                                                        {
                                                            $ek='selected';
                                                        }

                                                        echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].' - '.$d["kod"].'</option>';
                                                    }
                                                    ?>

                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div></div>
                                    <div class="col-md-3"><div class="form-group">
                                            <label>Varlık Grubu</label>
                                            <select class="form-control select2" style="width: 100%;" name="alt_kat_id" id="alt_kat_id">
                                                <?php
                                                $altgrup_kontrol = $db->listele("varlik_kategorileri", "*", "durum=? AND ust_kat_id=?", array(1,$varlik_bilgi[0]["ana_kat_id"]));
                                                if(count($altgrup_kontrol)>0)
                                                {
                                                    foreach($altgrup_kontrol as $d)
                                                    {
                                                        $ek="";
                                                        if($d["id"]==$varlik_bilgi[0]["alt_kat_id"])
                                                        {
                                                            $ek='selected';
                                                        }

                                                        echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].' - '.$d["kod"].'</option>';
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
                                            <input type="text" id="konum" name="konum" class="form-control" placeholder=""  value="<?php echo $varlik_bilgi[0]["konum"];?>">
                                        </div></div>
                                    <div class="col-md-3"><div class="form-group">
                                            <label>Varlık Açıklama</label>
                                            <input type="text" id="aciklama" name="aciklama" class="form-control" placeholder=""  value="<?php echo $varlik_bilgi[0]["aciklama"];?>">
                                        </div></div>
                                    <div class="col-md-3"><div class="form-group">
                                            <label>Gizlilik</label>
                                            <input type="number" id="gizlilik" name="gizlilik" class="form-control" min="1" max="5"  value="<?php echo $varlik_bilgi[0]["gizlilik"];?>">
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
                                            <input type="text" id="ip" name="ip" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["ip"];?>">
                                        </div></div>
                                    <div class="col-md-3"><div class="form-group">
                                            <label>İşletim Sistemi</label>
                                            <input type="text" id="isletim" name="isletim" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["isletim"];?>">
                                        </div></div>

                                    <div class="col-md-3"><div class="form-group">
                                            <label>Varlık Operasyonel Sorumlusu</label>
                                            <input type="text" id="sorumlu_metin" name="sorumlu_metin" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["sorumlu_metin"];?>">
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
                                                        if($sinifi["id"]==$varlik_bilgi[0]['varlik_sinifi'])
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
                                            <input type="text" id="destek_alinan_sozlesme_sure" name="destek_alinan_sozlesme_sure" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["destek_alinan_sozlesme_sure"];?>">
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
                                            <input type="text" id="lisans" name="lisans" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["lisans"];?>">
                                        </div></div>
                                    <div class="col-md-3"><div class="form-group">
                                            <label>Yazılım Sunucusu</label>
                                            <input type="text" id="yazilim_sunucu_adresi" name="yazilim_sunucu_adresi" class="form-control" placeholder="" value="<?php echo $varlik_bilgi[0]["yazilim_sunucu_adresi"];?>">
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

    $db->guncelle("varlik_envanteri","durum=?",array(0,$id),"id=?");
    ?>
        <script>
            Swal.fire({
                title: 'BAŞARILI',
                icon: 'success',
                html:'Başarıyla silindi',
                confirmButtonText: 'KAPAT',
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    window.location.href='kullanici_varlik_ekle.php';

                }
            });
        </script>
    <?php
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
    $varlik_bilgi=$db->listele("varlik_envanteri","*","id=?",array($id));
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
                                    $anagrup_kontrol = $db->listele("varlik_kategorileri", "*", "id=?", array($varlik_bilgi[0]["ana_kat_id"]));
                                    $altgrup_kontrol = $db->listele("varlik_kategorileri", "*", "id=?", array($varlik_bilgi[0]["alt_kat_id"]));
                                    $birim_kontrol = $db->listele("birim", "*", "id=?", array($varlik_bilgi[0]["birim_id"]));
                                    ?>
                                    <th>Varlık Ana Kategori Seçimi</th>
                                    <td><?php echo $anagrup_kontrol[0]["adi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Grubu</th>
                                    <td><?php echo $altgrup_kontrol[0]["adi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Adı</th>
                                    <td><?php echo $varlik_bilgi[0]["varlik"];?></td>
                                </tr>
                                <tr>
                                    <th>Lokasyon</th>
                                    <td><?php echo $varlik_bilgi[0]["konum"];?></td>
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
                                    <td><?php echo $varlik_bilgi[0]["ip"];?></td>
                                </tr>
                                <tr>
                                    <th>İşletim Sistemi</th>
                                    <td><?php echo $varlik_bilgi[0]["isletim"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Birimi</th>
                                    <td><?php echo $birim_kontrol[0]["adi"];?></td>
                                </tr>
                                <tr>
                                    <th>Varlık Operasyonel Sorumlusu</th>
                                    <td><?php echo $varlik_bilgi[0]["sorumlu_metin"];?></td>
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
                                    <td><?php echo $varlik_bilgi[0]["destek_alinan_sozlesme_sure"];?></td>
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
                                    <td><?php echo $varlik_bilgi[0]["lisans"];?></td>
                                </tr>
                                <tr>
                                    <th>Yazılım Sunucusu</th>
                                    <td><?php echo $varlik_bilgi[0]["yazilim_sunucu_adresi"];?></td>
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
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Birim Yükleme Alanı</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">

                    <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Dosya Seçiniz</label>
                            <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                        </div>
                        <div class="form-group">
                            <button  type="submit" id="ekle" name="ekle" class=" btn btn-primary btn-block">Yükle</button>
                        </div>
                        <div id="loading" style="align: center">

                        </div>
                        <div id="err"></div>
                        <div id="durum"></div>
                    </form>
                    <div id="sonuc"></div>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    ?>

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
                <p>Varlığı Silmek İstiyor musunuz?</p>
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

        $("#durum").html("");
        $("#err").html("");
        $("#loading").html("");

        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            var sss=setInterval(function() { $("#durum").load('oran_oku.php');},3000);
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=birim_yukle",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {
                    if(data.trim()==1) {
                        $("#excel_form")[0].reset();
                        $("#loading").html("<div class='alert alert-success'>Başarıyla birimler yüklendi</div>");
                    }

                    else
                    {
                        $("#loading").html("");
                        $("#durum").html("");
                        $("#err").html(data);

                    }
                },
                error: function(e)
                {
                    $("#err").html(e).fadeIn();
                }
            });
        }));




        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=varlik_envanter",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="kullanici_varlik_ekle.php";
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
