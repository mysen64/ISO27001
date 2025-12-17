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
    case '1':
        if(isset($_GET["id"]))
        {
            $id=coz($_GET["id"]);
            $ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($id));
            if(count($ana_grup_bilgi)>0)
            {
                $anagrup_adi=$ana_grup_bilgi[0]["adi"];
                $baslik_no=$ana_grup_bilgi[0]["baslik_no"];
            }
            else
            {
                ?>
        <script>

            window.location.href=adresdondur();
        </script>
                <?php
            }
        }
        else
        {
        ?>
        <script>

            window.location.href=adres;
        </script>
    <?php
        }
        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Grubu Ekle
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Varlık Ana Grubu Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Varlık Grubu Ana Başlığı No</label>
                                    <input type="text" name="baslik_no" class="form-control" placeholder="" value="<?php echo $baslik_no;?>">
                                </div>
                                <div class="form-group">
                                    <label>Grup Adı</label>
                                    <input type="text" name="ana_grup" class="form-control" placeholder="" value="<?php echo $anagrup_adi;?>">
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="ana_grup_guncelle" class=" btn btn-primary" name="anagrup_guncelle" value="Güncelle">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["anagrup_guncelle"]))
                            {
                                if(empty($_POST["ana_grup"]) || empty($_POST["baslik_no"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $ana_grup=guvenlik($_POST["ana_grup"]);
                                    $baslik_no=guvenlik($_POST["baslik_no"]);
                                    $deg_id=deg_bilgi_getir($db);

                                    $ana_grup_kontrol=$db->listele("varlik_ana_grup","*","(adi=? OR baslik_no=?) AND id<>?",array($ana_grup,$baslik_no,$id));
                                    if(count($ana_grup_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("varlik_ana_grup","adi=?,deg_bilgi=?,baslik_no=?",array($ana_grup,$deg_id,$baslik_no,$id),"id=?");
                                        if($sonuc)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt güncellendi");
                                        }
                                        else
                                        {
                                            red_alert("Güncelleme işlemi başarısız");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Varlık Ana Grubu eklidir");
                                    }


                                }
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
                            ?>

                        </div>

                    </div>

                </section>


            </div>

        </div>
    <?php
        break;
    case '2':
    if(isset($_GET["id"]))
    {
        $vid=coz($_GET["id"]);
        $varlik_grup_bilgi=$db->listele("varlik_grubu","*","id=?",array($vid));
    if(count($varlik_grup_bilgi)>0)
    {
        $ana_grup_id=$varlik_grup_bilgi[0]["ana_grup_id"];
        $grup_no=$varlik_grup_bilgi[0]["grup_no"];
        $grupadi=$varlik_grup_bilgi[0]["adi"];



    }
    else
    {
    ?>
        <script>
            window.location.href=yeni_adres(window.location.pathname);
        </script>
    <?php
    }
    }
    else
    {
    ?>
        <script>
            window.location.href=yeni_adres(window.location.pathname);
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Grubu Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Grubu Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">

                                    <select class="form-control select2" style="width: 100%;" name="ana_grupp" id="ana_grupp">
                                        <?php
                                        $anagrup_kontrol = $db->listele("varlik_ana_grup", "*", "durum=?", array(1));
                                        if(count($anagrup_kontrol)>0)
                                        {
                                            foreach($anagrup_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$ana_grup_id)
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Varlık Grubu No</label>
                                    <input type="text" name="grup_no" class="form-control" placeholder="" value="<?php echo $grup_no;?>">
                                </div>
                                <div class="form-group">
                                    <label>Varlık Sayısı</label>
                                    <input type="number" name="varlik_sayi" class="form-control" min="0" placeholder="" value="<?php echo $varlik_sayisi;?>">
                                </div>
                                <div class="form-group">
                                    <label>Varlık Grubu Adı</label>
                                    <input type="text" name="grup_adi" class="form-control" placeholder="" value="<?php echo $grupadi;?>">
                                </div>
                                <div class="form-group">
                                    <label>Kritiklik Derecesi</label>
                                    <select class="form-control select2" style="width: 100%;" name="kritik_derece" id="kritik_derece">
                                        <?php
                                        $kritik_degerler=array("1","2","3");
                                        foreach($kritik_degerler as $kd)
                                            {
                                                $ek="";
                                                if($kd==$kritik_derecesi)
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$kd.'" '.$ek.'>'.$kd.'</option>';
                                            }
                                        ?>

                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Kapsamında mı?
                                        Evet – E
                                        Hayır – H
                                    </label>
                                    <?php
                                    if($denetim_durumu=="1")
                                        {
                                            ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="denetim" id="denetim_evet" value="1" checked>
                                                <label class="form-check-label" for="denetim_evet">
                                                    Evet
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="denetim" id="denetim_hayir" value="2">
                                                <label class="form-check-label" for="denetim_hayir">
                                                    Hayır
                                                </label>
                                            </div>
                                            <?php
                                        }
                                    else if($denetim_durumu=="0")
                                        {
                                            ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="denetim" id="denetim_evet" value="1" >
                                                <label class="form-check-label" for="denetim_evet">
                                                    Evet
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="denetim" id="denetim_hayir" value="2" checked>
                                                <label class="form-check-label" for="denetim_hayir">
                                                    Hayır
                                                </label>
                                            </div>
                                            <?php
                                        }
                                    else
                                        {
                                            ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="denetim" id="denetim_evet" value="1" >
                                                <label class="form-check-label" for="denetim_evet">
                                                    Evet
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="denetim" id="denetim_hayir" value="0">
                                                <label class="form-check-label" for="denetim_hayir">
                                                    Hayır
                                                </label>
                                            </div>
                                            <?php
                                        }
                                    ?>

                                </div>
                                <div class="form-group">
                                    <button type="submit" id="varlik_grup_guncelle" name="grup_guncelle" class=" btn btn-primary">Güncelle</button>
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["grup_guncelle"]))
                            {
                                if(empty($_POST["grup_no"]) || empty($_POST["grup_adi"]) || empty($_POST["ana_grupp"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $grup_no=guvenlik($_POST["grup_no"]);
                                    $grup_adi=guvenlik($_POST["grup_adi"]);
                                    $deg_id2=deg_bilgi_getir($db);

                                    $grup_kontrol3=$db->listele("varlik_grubu","*","grup_no=? AND id<>?",array($grup_no,$vid));
                                    if(count($grup_kontrol3)==0)
                                    {
                                        $sonuc=$db->guncelle("varlik_grubu","grup_no=?,adi=?,ana_grup_id=?,deg_bilgi=?",array($grup_no,$grup_adi,$_POST["ana_grupp"],$deg_id2,$vid),"id=?");
                                        if($sonuc)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt güncellendi");
                                        }
                                        else
                                        {
                                            red_alert("Güncelleme işlemi başarısız");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Grup No  kayıtlıdır");
                                    }



                                }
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
                            ?>

                        </div>

                    </div>
                </section>
            </div>

        </div>
    <?php
    break;
    case 'varlik_grup_guncelle':

        if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
            {
                $id=base64_decode($_GET["id"]);
                $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($id));
            ?>
        <section class="content-header">
            <h3>
                Varlık Alt Grup Güncelleme
            </h3>
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                <li class="active"> Varlık Alt Grup Güncelleme Alanı</li>
            </ol>
        </section>
        <section class="content">
            <div class="box">
                <!-- /.box-header -->
                <div class="box-body">
                    <form id="alt_grup_form_guncelle" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
<input type="hidden" name="id" value="<?php echo $id;?>">
                        <div class="form-group">
                            <label>Varlık Grubu</label>
                            <select class="form-control select2" style="width: 100%;" name="anagrup_id" id="anagrup_id">
                                <?php
                                $anagrup_kontrol = $db->listele("varlik_ana_grup", "*", "durum=?", array(1));
                                if(count($anagrup_kontrol)>0)
                                {
                                    foreach($anagrup_kontrol as $d)
                                    {
                                        $ek='';
                                        if($varlik_alt_gruplari_bilgi[0]["ana_grup_id"]==$d["id"])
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
                        </div>
                        <div class="form-group">
                            <label>Varlık Alt Grubunun Bağlı Olduğu Alt Grup</label>
                            <select class="form-control select2" style="width: 100%;" name="ust_grupp" id="ust_grupp">
                                <option value="-1">Seçiniz</option>
                                <option value="0" selected>Üst Grubu Yok</option>
                                <?php
                                $altgrup_kontrol = $db->listele("varlik_alt_gruplari", "*", "durum=?", array(1));
                                if(count($altgrup_kontrol)>0)
                                {
                                    foreach($altgrup_kontrol as $e)
                                    {
                                        $ek='';
                                        if($varlik_alt_gruplari_bilgi[0]["ust_grup_id"]==$e["id"])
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
                        </div>
                        <div class="form-group">
                            <label>Varlık Grubu Adı</label>
                            <input type="text" id="grup_adi" name="grup_adi" class="form-control" placeholder="" value="<?php echo $varlik_alt_gruplari_bilgi[0]["grup_adi"];?>">

                        </div>
                        <div class="form-group">
                            <label>Varlık Grubu No</label>
                            <input type="text" id="grup_no" name="grup_no" class="form-control" placeholder="" value="<?php echo $varlik_alt_gruplari_bilgi[0]["grup_no"];?>">
                        </div>

                        <div class="form-group">
                            <button type="submit"  class=" btn btn-primary">Güncelle</button>
                        </div>

                    </form>

                </div>

            </div>
        </section>
            <?php
            }
        break;
        case 'varlik_grup_sil':

            if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
            {
            $id=base64_decode($_GET["id"]);
            if(isset($_POST["grup_sil"]))
            {
                $ust_grup_id=$_POST["grup_id"];
                $ust_grubu_oldugu_varliklar=$db->listele("varlik_alt_gruplari","*","ust_grup_id=? AND durum=?",array($ust_grup_id,1));
                 if(count($ust_grubu_oldugu_varliklar)>0)
                  {
                      $db->guncelle("varlik_alt_gruplari","durum=?",array(0,$ust_grup_id),"ust_grup_id=?");
                  }

              $db->guncelle("varlik_alt_gruplari","durum=?",array(0,$ust_grup_id),"id=?");
              success_alert("Başarılı bir şekilde silindi");
             sweet_mesaj("BAŞARILI",'success',"Silme işlemi Başarıyla yapıldı",$_SERVER['PHP_SELF']);
            }
            $varlik_bilgi_sayi=0;
            $varlik_altbilgi_sayi=0;
            $varlik_kontrol_bilgi=$db->listele("varlik","*","grup_id=? AND durum=?",array($id,1));
            if(count($varlik_kontrol_bilgi)>0)
                {
                    $varlik_bilgi_sayi=1;
                }
            $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($id));
            $ust_grubu_oldugu_varliklar=$db->listele("varlik_alt_gruplari","*","ust_grup_id=? AND durum=?",array($id,1));
            if(count($ust_grubu_oldugu_varliklar)>0)
                {
                    foreach ($ust_grubu_oldugu_varliklar as $grp_id)
                        {
                            $varlik_kontrol_bilgi2=$db->listele("varlik","*","grup_id=? AND durum=?",array($grp_id["id"],1));
                            if(count($varlik_kontrol_bilgi2)>0)
                                {
                                    $varlik_altbilgi_sayi=1;
                                }

                        }
                }
            if($varlik_altbilgi_sayi==0 && $varlik_bilgi_sayi==0 )
                {
?>
        <form action="<?php echo $_SERVER['REQUEST_URI'];?>" method="post">
            <input type="hidden" name="grup_id" value="<?php echo $id;?>">
            <div class="form-group">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> UYARI!</h4>
                    <?php
                    if(count($ust_grubu_oldugu_varliklar)>0)
                    {
                        echo '<p style="font-size: 16px;">Gruba bağlı alt gruplar bulunmaktadır. Grubu silerseniz gruba bağlı tüm gruplar silinecektir.</p>';
                    }
                    ?>
                    <p>Grubu Silmek İstiyor musunuz?</p>
                    <div style="margin:20px;">
                        <input type="submit" id="grup_sil" class=" btn btn-secondary" name="grup_sil" value="SİL" style="color:black;">
                        <button type="button" id="grup_silme" class=" btn btn-primary" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'">SİLME</button>
                    </div>

                </div>
            </div>


        </form>
<?php
                }
            else
                {
                    echo '<div class="callout callout-info">
                <h4>UYARI</h4>

                <p>Varlık grubuna veya alt gruplarına ait varlıklar bulunmaktadır. Varlıkları başka bir gruba atayın veya varlıkları silin.</p>
              </div>';
                }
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
                        Varlık Alt Grubu Yükleme İşlemleri
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                            $s=0;
                            do{
                                $dosya_ismi=uniqid().'.txt';
                                $dosya_kontrol_dizi=glob("oranlar/".$dosya_ismi);
                                if($dosya_kontrol_dizi==0)
                                {
                                    $s=1;
                                }
                            }
                            while($s=0);
                            touch("oranlar/".$dosya_ismi);
                            ?>
                            <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="dosya_okuma_ismi" id="dosya_okuma_ismi" value="oranlar/<?php echo $dosya_ismi;?>">
                                <div class="form-group">
                                    <label>Varlık Grubu</label>
                                    <select class="form-control select2" style="width: 100%;" name="ana_grupp" id="ana_grupp">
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
                            </form>

                        </div>

                    </div>
                </section>

            </div>
            <div class="col-md-6">
                <section class="content-header">
                    <h3>
                        Varlık Grubu Ekle
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Varlık  Grubu Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Grup Adı</label>
                                    <input type="text" name="ana_grup" class="form-control" placeholder="">
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="ana_grup_ekle" class=" btn btn-primary" name="anagrup_kaydet" value="Kaydet">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["anagrup_kaydet"]))
                            {
                                if(empty($_POST["ana_grup"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $ana_grup=guvenlik($_POST["ana_grup"]);
                                    $kayit_id=kayit_bilgi_getir($db);

                                    $baslik_nokontrol=$db->listele("varlik_ana_grup","*","durum=? ORDER BY baslik_no DESC",array(1));
if(count($baslik_nokontrol)>0)
{
    $en_buyuk=0;
    foreach($baslik_nokontrol as $bno)
    {
        $baslik_no_dizi=explode(".",$bno["baslik_no"]);
        if($en_buyuk<$baslik_no_dizi[1])
        {
            $en_buyuk=$baslik_no_dizi[1];
        }

    }
    $baslik_no="3.".($en_buyuk+1);

}
else
{
    $baslik_no="3.1";
}
                                    $ana_grup_kontrol=$db->listele("varlik_ana_grup","*","(adi=? OR baslik_no=?) AND durum=?",array($ana_grup,$baslik_no,1));
                                    if(count($ana_grup_kontrol)==0)
                                    {
                                        $sonuc=$db->ekle("varlik_ana_grup","adi,baslik_no,durum,kayit_bilgi","?,?,?,?",array($ana_grup,$baslik_no,1,$kayit_id));
                                        if($sonuc)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt gerçekleşti");
                                        }
                                        else
                                        {
                                            red_alert("Ekleme işlemi başarısız");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Varlık Ana Grubu eklidir");
                                    }


                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatable_class">
                                <thead>
                                <tr>
                                    <th>Varlık Grubu Ana Başlığı No</th>
                                    <th>Grup Adı</th>
                                    <th>Güncelle</th>
                                    <th>Sil</th>
                                </tr>
                                </thead>
                                <tbody>

                                <?php

                                $anagrup_tablo=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                if(count($anagrup_tablo)>0)
                                {
                                    foreach($anagrup_tablo as $at)
                                    {
                                        echo '<tr>';
                                        echo '<td>'.$at["baslik_no"].'</td>';
                                        echo '<td>'.$at["adi"].'</td>';
                                        echo '<td><a class="btn btn-link" href="'.$_SERVER['REQUEST_URI'].'?islem=1&id='.sifrele($at["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                        echo '<td><a class="btn btn-link grupsil" data-id="'.sifrele($at["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                                        echo '</tr>';
                                    }
                                }
                                ?>

                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Varlık Grubu  No</th>
                                    <th>Varlık Grup Adı</th>
                                    <th>Güncelle</th>
                                    <th>Sil</th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>

                </section>


            </div>
            <div class="col-md-6">
                <section class="content-header">
                    <h3>
                        Varlık Alt Grupları İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Alt Grubu Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form id="alt_grup_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>Varlık Grubu</label>
                                    <select class="form-control select2" style="width: 100%;" name="anagrup_id" id="anagrup_id">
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
                                </div>
                                <div class="form-group">
                                    <label>Varlık Alt Grubunun Bağlı Olduğu Alt Grup</label>
                                    <select class="form-control select2" style="width: 100%;" name="ust_grupp" id="ust_grupp">
                                        <option value="-1">Seçiniz</option>
                                        <option value="0" selected>Üst Grubu Yok</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Varlık Grubu Adı</label>
                                    <input type="text" id="grup_adi" name="grup_adi" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Varlık Grubu No</label>
                                    <input type="text" id="grup_no" name="grup_no" class="form-control" placeholder="">
                                </div>

                                <div class="form-group">
                                    <button type="submit"  class=" btn btn-primary">Kaydet</button>
                                </div>

                            </form>

                            <table class="table table-bordered table-striped datatables" id="tabel1">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Bağlı Olduğu Grup Adı</th>
                                    <th>Grup No</th>
                                    <th>Alt Grup Adı</th>
                                    <th>Kritiklik Derecesi</th>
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

<div class="modal fade" id="groupsil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Ana Grubu Silmek İstiyor musunuz?</p>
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

<div class="modal fade" id="groupsil_model2">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Varlık Grubunu Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left grupsilhayir2" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary grupsilevet2">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="grupsonuc_model2">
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

        var dtable=$('.datatables').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=alt_grup",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'adi'},
                    {data:'grup_no'},
                    {data:'grup_adi'},
                    {data:'kritik_derecesi'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik_grubu_ekle.php?islem=varlik_grup_guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:5
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik_grubu_ekle.php?islem=varlik_grup_sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:6
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'pdf', 'print','excel'
            ]






        } );
        dtable.buttons().container()
            .appendTo( $('.col-sm-6:eq(0)', dtable.table().container() ) );

        $("#ana_grupp").change(function (){
            $.ajax({
                url:"ajaxislemler.php?islem=varlikgrupgetir",
                data:"id="+ $("#ana_grupp").val(),
                method:"POST",
                success:function(e)
                {
                    $("#varlik_grup").html(e);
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

</script>
<script>
    $(document).ready(function(){

        $("#anagrup_id").change(function (){
            $("#varlik_grubu_no").val("");
            $.ajax({
                url:"ajaxislemler.php?islem=altgrupgetir",
                data:"id="+ $("#anagrup_id").val(),
                method:"POST",
                success:function(e)
                {
                    $("#ust_grupp").html(e);

                }

            })
        });
$("#varlikgrup_ekle").click(function(){
    $.ajax({
        url:"ajaxislemler.php?islem=varlik_grubu_ekle",
        data:"ust_grup_id="+ $("#ust_grupp").val()+"&ana_grup_id="+$("#anagrup_id").val()+"&grup_adi="+$("#grup_adi").val()+"&kritiklik_derecesi="+$("#kritiklik_derecesi").val(),
        method:"POST",
        success:function(e)
        {
            alert(e);
        }

    })

});
$("#alt_grup_form").submit(function(e){
    e.preventDefault();
    $.ajax({
        url:"ajaxislemler.php?islem=varlik_grubu_ekle",
        data:$("#alt_grup_form").serialize(),
        method:"POST",
        success:function(e)
        {
            var icon='warning';
            var title='UYARI!';
            var mesaj=e;
            if(e.trim()=='1')
            {
                icon='success';
                title='BAŞARILI';
                mesaj='Başarıyla kayıt gerçekleşti';
            }
            Swal.fire({
                icon:icon,
                title: title,
                html:'<p>'+mesaj+'</p>',
                confirmButtonText: 'Tamam'

            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
              window.location.href='varlik_grubu_ekle.php';
                }
            });

        }

    })

});
$("#alt_grup_form_guncelle").submit(function(e){
e.preventDefault();
    $.ajax({
        url:"ajaxislemler.php?islem=varlik_grubu_guncelle",
        data:$("#alt_grup_form_guncelle").serialize(),
        method:"POST",
        success:function(e)
        {
            var icon='warning';
            var title='UYARI!';
            var mesaj=e;
            if(e.trim()=='1')
            {
                icon='success';
                title='BAŞARILI';
                mesaj='Başarıyla kayıt güncellendi';
            }
            Swal.fire({
                icon:icon,
                title: title,
                html:'<p>'+mesaj+'</p>',
                confirmButtonText: 'Tamam'

            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    window.location.href='varlik_grubu_ekle.php';
                }
            });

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
                url: "ajaxislemler.php?islem=excel_kontrol_varlik_grubu",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {
                    $("#excel_form")[0].reset();
                    if(data.trim()==1)
                    {
                        $.ajax({
                            url: "ajaxislemler.php?islem=excel_varlik_grubu",
                            type: "POST",
                            data:  datform,
                            contentType: false,
                            cache: false,
                            processData:false,

                            success: function(data)
                            {

                                $("#excel_form")[0].reset();
                                clearInterval(sss);
                                $("#durum2").hide();
                                $("#loading").html("<div class='alert alert-success'>Başarıyla varlıklar yüklendi</div>");
                                $("#loading").append('<div class="progress"><div class="progress-bar" role="progressbar" style="width: 100%">100%</div></div>');



                            }
                        });
                    }
                    else
                    {
                        $("#loading").html("");
                        $("#durum").html("");
                        var data_dizi=data.split("+");
                        $("#err").html('');
                        for(i=0;i<data_dizi.length;i++)
                        {
                            $("#err").append('<p style="font-size: 12px;font-weight: bold;">'+data_dizi[i]+'</p>');

                        }

                    }


                },
                error: function(e)
                {
                    $("#err").html(e).fadeIn();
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