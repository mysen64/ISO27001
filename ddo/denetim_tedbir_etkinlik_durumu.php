<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>

</style>
<div class="content-wrapper">
    <?php
    if(isset($_GET["islem"]))
    {
    switch($_GET["islem"])
    {
    case 'sil':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);

        $denetim_cevap_bilgii=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=?",array(intval($id)));

        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        REHBER UYGULAMA SÜRECİ ETKİNLİK DENETİMİNİ SİLME
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  REHBER UYGULAMA SÜRECİ ETKİNLİK DENETİMİNİ Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["sil"]))
                            {
                                $kayit_id=deg_bilgi_getir($db);
                                $idd=guvenlik($_POST["idd"]);

                                $sonuc222=$db->guncelle("tedbir_etkinlik_durumu","durum=?",array(0,$idd),"denetim_id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Başarılı bir şekilde silindi.",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="idd" class="form-control" value="<?php echo $id;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo "Tedbir Etkinlik Durumu Değerlendirmesini silmek İstiyor musunuz?";?>
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="sil" name="sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="silme" name="silme" class=" btn btn-succes">SİLME</button>
                                    </div>
                                </div>

                            </form>


                            <?php

                            ?>

                        </div>

                    </div>

                </section>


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

        </div>
    <?php
    }
    else
    {
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    break;
    case 'guncelle':

    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        UYGULAMA SÜRECİ ETKİNLİK DURUMU DEĞERLENDİRME GÜNCELLEME
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  UYGULAMA SÜRECİ ETKİNLİK DURUMU GÜNCELLEME Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php


                            ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <?php
                                    if(isset($_POST["guncelle"]))
                                    {
                                        if(isset($_POST["denetim"]))
                                        {

                                            $kayit_id=deg_bilgi_getir($db);
                                            foreach($_POST["sorular"] as $key=>$soru_bilgi)
                                            {
                                                $dntm_yontemleri="";
                                                foreach($_POST["denetim_yontemi"][$key] as $sira=>$dntmyntmi)
                                                {
                                                    if($sira==0)
                                                    {
                                                        $dntm_yontemleri=$dntmyntmi;
                                                    }
                                                    else
                                                    {
                                                        $dntm_yontemleri.='+'.$dntmyntmi;
                                                    }
                                                }

                                                $calisma_formlari="";
                                                if(isset($_POST["calismaformlari"][$key]))
                                                {
                                                    foreach($_POST["calismaformlari"][$key] as $sira2=>$calismaform)
                                                    {
                                                        if($sira2==0)
                                                        {
                                                            $calisma_formlari=$calismaform;
                                                        }
                                                        else
                                                        {
                                                            $calisma_formlari.='+'.$calismaform;
                                                        }
                                                    }
                                                }


                                                $db->guncelle("denetim_uygulama_sureci","calisma_formlari=?,denetim_yontemleri=?,etkinlik_durumu=?,bulgu=?,deg_bilgi=?",array($calisma_formlari,$dntm_yontemleri,$_POST["etkinlik_durumlari"][$key],guvenlik($_POST["bulgular"][$key]),$kayit_id,$_POST["denetim"],$soru_bilgi,1),"denetim_id=? AND soru_id=? AND durum=?"
                                                );

                                            }

                                            sweet_mesaj("BAŞARILI","success","Denetim Güncellendi",htmlspecialchars($_SERVER["PHP_SELF"]));


                                        }
                                        else
                                        {
                                            sweet_mesaj("UYARI","warning","En az bir denetim seçiniz","");
                                        }

                                    }
                                    ?>
                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                        <input type="hidden" name="denetim" value="<?php echo coz($_GET["id"]);?>">
                                        <table class="table table-bordered">

                                            <?php
                                            $sorular=$db->listele("uygulama_sureci_sorulari","*","durum=?",array(1));
                                            if(count($sorular)>0)
                                            {
                                                foreach( $sorular as $ky=>$soru)
                                                {
                                                    $denetim_uygulama_sureci_bilgileri=$db->listele("denetim_uygulama_sureci","*","denetim_id=? AND soru_id=? AND durum=?",array(coz($_GET["id"]),$soru["id"],1));
                                                    $denetim_yontemleri_parcali=explode("+",$denetim_uygulama_sureci_bilgileri[0]["denetim_yontemleri"]);
                                                    $calismaformlari_parcali=explode("+",$denetim_uygulama_sureci_bilgileri[0]["calisma_formlari"]);

                                                    echo '<input type="hidden" name="sorular[]" value="'.$soru["id"].'">';
                                                    echo '<tr>';
                                                    echo '<td>'.$soru["soru"].'</td>';
                                                    echo '<td>';

                                                    echo' <div class="form-group"><label>Denetim Yöntemleri</label><select name="denetim_yontemi['.$ky.'][]" id="y'.$soru["id"].'" class="form-control" multiple="multiple">';
                                                    $denetim_yontemleri=$db->listele("denetim_yontemleri","*","durum=?",array(1));
                                                    foreach($denetim_yontemleri as $keyyy=>$dy)
                                                    {
                                                        $ek="";
                                                        if(in_array($dy["yontem"],$denetim_yontemleri_parcali))
                                                        {
                                                            $ek="selected";
                                                        }
                                                        echo '<option value="'.$dy["yontem"].'" '.$ek.'>'.$dy["yontem"].'</option>';
                                                    }
                                                    echo '</select></div>';
                                                    echo '</td>';
                                                    echo '<td>';

                                                    echo' <div class="form-group"><label>Etkinlik Durumu</label><select name="etkinlik_durumlari[]" id="e'.$soru["id"].'" class="form-control">';
                                                    $etkinlik_durumlari=array("Etkin","Kısmen Etkin","Etkin Değil");
                                                    foreach($etkinlik_durumlari as $etkinlik_durum)
                                                    {
                                                        $ek2="";
                                                        if($denetim_uygulama_sureci_bilgileri[0]["etkinlik_durumu"]==$etkinlik_durum)
                                                        {
                                                            $ek2="selected";
                                                        }
                                                        echo '<option value="'.$etkinlik_durum.'" '.$ek2.'>'.$etkinlik_durum.'</option>';
                                                    }
                                                    echo '</select></div>';
                                                    echo '</td>';
                                                    echo '<td>';

                                                    echo' <div class="form-group"><label>Bulgular</label><textarea name="bulgular[]" class="form-control" rows="3">'.$denetim_uygulama_sureci_bilgileri[0]["bulgu"].'</textarea></div>';
                                                    echo '</td>';

                                                    echo '<td>';

                                                    echo' <div class="form-group"><label>Çalışma Formları</label><select name="calismaformlari['.$ky.'][]" id="c'.$soru["id"].'" class="form-control select2" multiple="multiple">';
                                                    $calisma_formu=$db->listele("calisma_formu","*","durum=? AND form_turu=?",array(1,2));
                                                    foreach($calisma_formu as $keyyy=>$cf)
                                                    {
                                                        $ek="";
                                                        if(in_array($cf["id"],$calismaformlari_parcali))
                                                        {
                                                            $ek="selected";
                                                        }
                                                        echo '<option value="'.$cf["id"].'" '.$ek.'>'.$cf["form_no"].'</option>';
                                                    }
                                                    echo '</select></div>';
                                                    echo '</td>';

                                                    echo '</tr>';

                                                }
                                            }
                                            ?>
                                        </table>



                                        <div class="form-group">
                                            <input type="submit" id="guncelle" class=" btn btn-primary btn-block" name="guncelle" value="GÜNCELLE">
                                        </div>
                                    </form>
                                </div>

                            </div>



                        </div>

                    </div>

                </section>



            </div>

        </div>
    <?php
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
                        TEDBİR ETKİNLİK DURUMU DEĞERLENDİRME
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  TEDBİR ETKİNLİK DURUMU DEĞERLENDİRME Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php


                            ?>
                            <div class="row">
                                <div class="col-md-3">

                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                        <div class="form-group">
                                            <label>Denetim Seçiniz:</label>
                                            <select name="denetim" id="denetim" class="form-control select2">
                                                <?php
                                                $denetimler=$db->listele("denetim","*","durum=?",array(1));
                                                if(count($denetimler)>0)
                                                {
                                                    echo '<option value="0">Seçiniz</option>';
                                                    foreach ($denetimler as $dentim)
                                                    {


                                                            echo '<option value="'.$dentim["id"].'">'.$dentim["kurum_adi"].' - '.$dentim["denetim_tarihi"].'</option>';


                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Tedbir Seçiniz:</label>
                                            <select name="tedbir" id="tedbir" class="form-control select2">

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="SEÇİNİZ">
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-9">
                                    <form id="kaydet_form">
                                    <?php
                                    if(isset($_POST["sec"]) && isset($_POST["denetim"]) && isset($_POST["tedbir"]))
                                    {


                                        $tedbirler_bilgi=$db->listele("tedbirler","*","id=?",array( $_POST["tedbir"]));
                                        $denetim_bilgi=$db->listele("denetim","*","id=?",array( $_POST["denetim"]));
                                        ?>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Denetim Tarihi:</span>
                                                        <span class="info-box-number"><?php echo tarih_cevir($denetim_bilgi[0]["denetim_tarihi"]);?></span>
                                                    </div>
                                                    <!-- /.info-box-content -->
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Tedbir:</span>
                                                        <span class="info-box-number"><?php echo $tedbirler_bilgi[0]["tedbir_no"].' '.$tedbirler_bilgi[0]["tedbir_adi"];?></span>
                                                    </div>
                                                    <!-- /.info-box-content -->
                                                </div>
                                            </div>

                                        </div>
                                        <?php

                                        $dizi_uygulanma=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
                                        $dizi_etkinlik_durumu=array("E"=>"Etkin","ED"=>"Etkin Değil","K"=>"Kısmen Etkin","?"=>"?");

                                        echo '<table class="table table-bordered">';
                                        echo '<tr>
<th>Varlık Grubu Ana Başlığı No</th>
<th>Varlık Grubu No</th>
<th>Tedbir No</th>
<th>Tedbirin Uygulanma Durumu</th>
<th>Telafi Edici Kontrol No</th>
<th>Tedbirin Etkinlik Durumu</th>
<th>Denetim Yöntem(ler)i</th>
<th>Çalışma Formu No</th>
</tr>';
                                    $denetim_cevap_varlik_ana_gruplari=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                        if(count($denetim_cevap_varlik_ana_gruplari)>0)
                                        { $sira=0;
                                            foreach($denetim_cevap_varlik_ana_gruplari as $dcvag)
                                            {
                                                $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($dcvag["id"]));
                                                $varlik_alt_grup_bilgi=$db->listele("varlik_alt_gruplari","*","ana_grup_id=?",array($dcvag["id"]));
                                                if(count($varlik_alt_grup_bilgi)>0)
                                                {
                                                    foreach ($varlik_alt_grup_bilgi as $alt_grup_bilgi)
                                                    {


                                                                $varlik_grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($alt_grup_bilgi["id"]));
                                                                $denetim_cevap_tedbirler=$db->listele("varlik_grubu_tedbir","* ","grup_id=? AND denetim_id=? AND durum=? AND tedbir_id=?",array($alt_grup_bilgi["id"],$_POST["denetim"],1,$_POST["tedbir"]));
                                                                if(count($denetim_cevap_tedbirler)>0)
                                                                {    echo '<input type="hidden" name="denetim_id" value="'.$_POST["denetim"].'">';
                                                                    foreach($denetim_cevap_tedbirler as $dct)
                                                                    {
                                                                        echo '<input type="hidden" name="ana_grup_id['.$sira.']" value="'.$varlik_ana_grup_bilgi[0]["id"].'">';
                                                                        echo '<input type="hidden" name="grup_id['.$sira.']" value="'.$varlik_grup_bilgi[0]["id"].'">';

                                                                        $tedbirler_bilgi=$db->listele("tedbirler","*","id=?",array($dct["tedbir_id"]));
                                                                        echo '<input type="hidden" name="tedbir_id['.$sira.']" value="'.$tedbirler_bilgi[0]["id"].'">';

                                                                        echo '<tr>';
                                                                        echo '<td>'.$varlik_ana_grup_bilgi[0]["baslik_no"].' '.$varlik_ana_grup_bilgi[0]["adi"].'</td>';
                                                                        echo '<td>'.$varlik_grup_bilgi[0]["grup_no"].' '.$varlik_grup_bilgi[0]["grup_adi"].'</td>';
                                                                        echo '<td>'.$tedbirler_bilgi[0]["tedbir_no"].' '.$tedbirler_bilgi[0]["tedbir_adi"].'</td>';
                                                                        $bilgiler=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=? AND ana_grup_id=? AND varlik_grup_id=? AND tedbir_id=?",array($_POST["denetim"],1,$varlik_ana_grup_bilgi[0]["id"],$varlik_grup_bilgi[0]["id"],$tedbirler_bilgi[0]["id"]));
                                                                        $tedbirin_uygulanma_durumu="";
                                                                        $telafi_edici_kontrol_no="";
                                                                        $etkinlik_durumu="";
                                                                        $denetim_yontem="";
                                                                        if(count($bilgiler)>0)
                                                                        {
                                                                            $tedbirin_uygulanma_durumu=$bilgiler[0]["tedbirin_uygulanma_durumu"];
                                                                            $telafi_edici_kontrol_no=$bilgiler[0]["telafi_edici_kontrol_no"];
                                                                            $etkinlik_durumu=$bilgiler[0]["tedbirin_etkinlik_durumu"];
                                                                            $denetim_yontem_dizi=explode(";",$bilgiler[0]["denetim_yontemleri"]);
                                                                            $calismafom_dizi=explode(",",$bilgiler[0]["calisma_formu_no"]);
                                                                        }


                                                                        echo '<td><div class="form-group">
                                                            <label>Tedbirin Uygulanma Durumu</label>';
                                                                        echo '<select class="form-control select2" style="width: 100%;" name="uygulanma_durumu['.$sira.']">';

                                                                        foreach($dizi_uygulanma as $ky=>$du)
                                                                        {
                                                                            $ek="";
                                                                            if($du==$tedbirin_uygulanma_durumu)
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                            echo '<option value="'.$du.'" '.$ek.'>'.$du.'</option>';
                                                                        }
                                                                        echo '</select>
                                                                </div></td>';
                                                                        echo '<td><div class="form-group">
                                                            <label>Telafi Edici Kontrol No</label>';
                                                                        echo '<input type="text" name="telafi_edici_kontrol_no['.$sira.']" class="form-control" value="'. $telafi_edici_kontrol_no.'">';
                                                                        echo '</div></td>';
                                                                        echo '<td><div class="form-group">
                                                            <label>Tedbirin Etkinlik Durumu</label>';
                                                                        echo '<select class="form-control select2" style="width: 100%;" name="etkinlik_durumu['.$sira.']">';

                                                                        foreach($dizi_etkinlik_durumu as $ky=>$du)
                                                                        {
                                                                            $ek="";
                                                                            if($du==$bilgiler[0]["tedbirin_etkinlik_durumu"])
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                            echo '<option value="'.$du.'" '.$ek.'>'.$du.'</option>';
                                                                        }
                                                                        echo '</select>
                                                                </div></td>';

                                                                        echo '<td><div class="form-group">
                                                            <label>Denetim Yöntem(ler)i</label>';
                                                                        $denetim_yontemleri=$db->listele("denetim_yontemleri","*","durum=?",array(1));
                                                                        echo '<select class="form-control select2" style="width: 100%;" name="denetim_yontemleri['.$sira.'][]" multiple="multiple">';

                                                                        foreach($denetim_yontemleri as $ky=>$dy)
                                                                        {
                                                                            $ek="";
                                                                            if(in_array($dy["yontem"],$denetim_yontem_dizi))
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                            echo '<option value="'.$dy["yontem"].'" '.$ek.'>'.$dy["yontem"].'</option>';
                                                                        }
                                                                        echo '</select>
                                                                </div></td>';

                                                                        echo '<td><div class="form-group">
                                                            <label>Çalışma Formu No</label>';
                                                                        $calisma_formu=$db->listele("calisma_formu","*","durum=? AND form_turu=?",array(1,1));
                                                                        echo '<select class="form-control select2" style="width: 100%;" name="calisma_formlari['.$sira.'][]" multiple="multiple">';

                                                                        foreach($calisma_formu as $ky=>$cf)
                                                                        {
                                                                            $ek="";
                                                                            if(in_array($cf["form_no"],$calismafom_dizi))
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                            echo '<option value="'.$cf["form_no"].'" '.$ek.'>'.$cf["form_no"].'</option>';
                                                                        }
                                                                        echo '</select>
                                                                </div></td>';



                                                                        echo '</tr>';
                                                                        $sira++;
                                                                    }
                                                                }

                                                    }
                                                }

                                            }


                                        }
                                        echo '</table>';
                                        echo '   <div class="form-group">
                                                    <input type="submit" id="ekle" class=" btn btn-success btn-block" name="ekle" value="Kaydet">
                                                </div>';
                                    }
                                    ?>
                                    </form>
                                    <div id="sonuclar"></div>
                                    <script>
                                        $("#kaydet_form").submit(function(e)
                                        {
                                            e.preventDefault();
                                            $.ajax({
                                                url:'ajaxislemler.php?islem=tedbir_etkinlik_durumu_kaydet',
                                                type:'POST',
                                                data: new FormData(this), // Form ile gelen verilerimiz
                                                contentType: false,
                                                processData: false,
                                                success:function(e){

                                                   if(e.trim()=="1")
                                                   {

                                                       var title="BAŞARILI";
                                                       var html="<h4>Başarıyla kayıt_edildi.</h4>";
                                                       var icon="success";
                                                   }
                                                   else
                                                   {
                                                       var title="UYARI";
                                                       var html="<h4>"+e+"</h4>";
                                                       var icon="warning";
                                                   }

                                                    Swal.fire({
                                                        title: title,
                                                        html: html,
                                                        icon: icon,
                                                        customClass: 'swal-wide',
                                                        confirmButtonText: 'TAMAM',
                                                    }).then((result) => {

                                                        if (result.isConfirmed) {
                                                            window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'
                                                        }

                                                    });
                                                }
                                            });
                                        });
                                    </script>
                                </div>

                            </div>



                        </div>

                    </div>

                </section>



            </div>

        </div>
        <div class="row">
            <div class="col-md-12">
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Denetlenen Kurum</th>
                                    <th>Denetleme Tarihi</th>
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


        $('.tarih').datepicker({
            format: 'dd-mm-yyyy',
            autoclose:true,
            language:'tr'
        });
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=tedbir_etkinlik_durumu",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 3
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
        $("#denetim").change(function(){

            if($("#denetim").val()!="")
            {
                $.ajax({
                    url:'ajaxislemler.php?islem=denetim_tedbirleri_getir' ,
                    type:'POST',
                    data:'denetim_id='+ $("#denetim").val(),
                    success:function(e){
                        $("#tedbir").html(e);
                    }
                });
            }

        });

    });




</script>