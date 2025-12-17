<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Hedefler
            <small>Hedef İşlemleri Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Hedef</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="guncelle" && isset($_GET["id"]))
    {

$amac='';
$hedef_tanimi='';
$olcum_metodu='';
$degerlendirme_sorumlusu='';
$degerlendirme_periyodu='';
$aksiyon='';
$kaynak='';
$sorumlu='';
$hedef_tarihi='';
$degerlendirme_tarihi='';
$olcum_periyodu='';
$gerceklesme_tarihi='';
$basari_hedefi='';
$olcum_sonucu='';
$degerlendirme_sonucu='';
        $id=coz($_GET["id"]);
        $hedef_bilgi=$db->listele('hedef','*','id=? AND gerceklesme_tarihi IS ?',array($id,NULL));


         if(isset($_POST["guncelle"]))
         {
             $hata='';
             foreach($_POST as $post_key=>$post_val)
             {
                 if(empty($post_val))
                 {
                     $hata='Tüm alanlar zorunludur';

                 }
             }
             if($hata=='')
             {
                 $alanlar='';

                 $datas=array();
                 $sira=0;
                 $yasaklilar=array('guncelle','id');
                 foreach($_POST as $post_key=>$post_val)
                 {
                     if(!in_array($post_key,$yasaklilar))
                     {
                         if($sira==0)
                         {
                             $alanlar=$post_key.'=?';

                         }
                         else
                         {
                             $alanlar.=','.$post_key.'=?';

                         }
                         $datas[]=guvenlik($post_val);
                         $sira++;
                     }



                 }
                 $alanlar.=',deg_bilgi=?';
                 $datas[]=deg_id_getir($db);
                 $datas[]=$_POST["id"];

                 $kontrol=$db->listele('hedef','*','durum=? AND amac=? AND hedef_tanimi=? AND id<>?',array(1,guvenlik($_POST["amac"]),guvenlik($_POST["hedef_tanimi"]),$_POST["id"]));
                 if(count($kontrol)>0)
                 {
                     echo sweet_mesaj('UYARI','warning','İlgili amaç ile oluşturulan hedef kayıtlıdır.','');
                 }
                 else
                 {


                     $db->guncelle('hedef',$alanlar,$datas,'id=?');
                    echo sweet_mesaj('BAŞARILI','succes','Güncelleme gerçekleşti','hedef.php');

                 }
             }
             else
             {
                  echo sweet_mesaj('UYARI','warning',$hata,'');
             }

         }
        if(count($hedef_bilgi)>0)
        {
            $amacc=$hedef_bilgi[0]["amac"];
            $hedef_tanimi=$hedef_bilgi[0]["hedef_tanimi"];
            $olcum_metodu=$hedef_bilgi[0]["olcum_metodu"];
            $degerlendirme_sorumlusu=$hedef_bilgi[0]["degerlendirme_sorumlusu"];
            $degerlendirme_periyodu=$hedef_bilgi[0]["degerlendirme_periyodu"];
            $aksiyon=$hedef_bilgi[0]["aksiyon"];
            $kaynak=$hedef_bilgi[0]["kaynak"];
            $sorumlu=$hedef_bilgi[0]["sorumlu"];
            $hedef_tarihi=$hedef_bilgi[0]["hedef_tarihi"];
            $degerlendirme_tarihi=$hedef_bilgi[0]["degerlendirme_tarihi"];
            $olcum_periyodu=$hedef_bilgi[0]["olcum_periyodu"];
            $degerlendirme_sorumlusu=$hedef_bilgi[0]["degerlendirme_sorumlusu"];
            $degerlendirme_periyodu=$hedef_bilgi[0]["degerlendirme_periyodu"];
            ?>
            <section class="content">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hedef Güncelleme Alanı</h3>

                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                            <div class="row">
                                <input type="hidden" name="id" value="<?php echo $hedef_bilgi[0]["id"];?>">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>İlişkili Amaç</label><button type="button" onclick="amac_modal_ac()">Amaç kaydet</button>
                                        <select class="form-control select2" name="amac" id="amac">
                                            <?php
                                            $amaclar=$db->listele('hedef_amac','*','durum=?',array(1));
                                            if(count($amaclar)>0)
                                            {
                                                foreach ($amaclar as $amac)
                                                {   $ek='';
                                                    if($amacc==$amac["id"])
                                                    {
                                                        $ek='selected';
                                                    }
                                                    echo '<option value="'.$amac["id"].'" '.$ek.'>'.$amac["amac"].'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Hedef Tanımı </label>
                                        <textarea name="hedef_tanimi" class="form-control" style="width: 100%;"><?php echo $hedef_tanimi;?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Ölçüm Metodu </label>
                                        <textarea name="olcum_metodu" class="form-control" style="width: 100%;"><?php echo $olcum_metodu;?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Alınması Planlanan Aksiyon</label>
                                        <textarea name="aksiyon" class="form-control" style="width: 100%;"><?php echo $aksiyon;?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Gerekli Kaynaklar</label>
                                        <textarea name="kaynak" class="form-control" style="width: 100%;"><?php echo $kaynak;?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Sorumlusu</label>
                                        <input type="text" name="sorumlu" class="form-control" style="width: 100%;" value="<?php echo $sorumlu;?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Hedef oluşturma tarihi</label>
                                        <input type="date" name="hedef_tarihi"  value="<?php echo $hedef_tarihi;?>" class="form-control" style="width: 100%;">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Planlanan Hedef Değerlendirme Tarihi</label>
                                        <input type="date" name="degerlendirme_tarihi"  value="<?php echo $degerlendirme_tarihi;?>" class="form-control" style="width: 100%;">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Ölçüm periyodu</label>
                                        <input type="text" name="olcum_periyodu" class="form-control" style="width: 100%;" value="<?php echo $olcum_periyodu;?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Değerlendirme Sorumlusu</label>
                                        <input type="text" name="degerlendirme_sorumlusu"  class="form-control" style="width: 100%;" value="<?php echo $degerlendirme_sorumlusu;?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Değerlendirme periyodu</label>
                                        <input type="text" name="degerlendirme_periyodu"  class="form-control" style="width: 100%;" value="<?php echo $degerlendirme_periyodu;?>">
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <input type="submit" name="guncelle" class="btn btn-success btn-block" value="Güncelle">
                                </div>
                            </div>
                        </form>


                        <!-- /.row -->
                    </div>
                    <!-- /.box-body -->

                </div>

            </section>
                <?php
        }


    }
    else if(isset($_GET["islem"]) && $_GET["islem"]=="degerlendir" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
        $hedef_bilgi=$db->listele('hedef','*','id=? AND gerceklesme_tarihi IS ?',array($id,NULL));
        if(isset($_POST["degerlendir"]))
        {
            $hata='';
            foreach($_POST as $post_key=>$post_val)
            {
                if(empty($post_val))
                {
                    $hata='Tüm alanlar zorunludur';
                }
            }
            if($hata=='')
            {
                $alanlar='';

                $datas=array();
                $sira=0;
                $yasaklilar=array('degerlendir','id');
                foreach($_POST as $post_key=>$post_val)
                {
                    if(!in_array($post_key,$yasaklilar))
                    {
                        if($sira==0)
                        {
                            $alanlar=$post_key.'=?';

                        }
                        else
                        {
                            $alanlar.=','.$post_key.'=?';

                        }
                        $datas[]=guvenlik($post_val);
                        $sira++;
                    }



                }
                $alanlar.=',deg_bilgi=?';
                $datas[]=deg_id_getir($db);
                $datas[]=$_POST["id"];

                    $db->guncelle('hedef',$alanlar,$datas,'id=?');
                    echo sweet_mesaj('BAŞARILI','succes','Değerlendirme gerçekleşti','hedef.php');
            }
            else
            {
                 echo sweet_mesaj('UYARI','warning',$hata,'');
            }

        }
        if(count($hedef_bilgi)>0)
        {
            $hedef_amac_bilgi=$db->listele('hedef_amac','*','id=?',array($hedef_bilgi[0]["amac"]));
            ?>
            <section class="content">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hedef Değerlendirme Alanı</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table table-bordered">
                            <thead>
                            <tr><th colspan="2" style="background-color: #F0F0F0">HEDEF BİLGİLERİ</th></tr>
                            <tr><th>İlişkili Amaç</th><th>Hedef</th><th>Başarı Hedefi</th></tr>
                            <tr><td><?php echo $hedef_amac_bilgi[0]["amac"];?></td><td><?php echo $hedef_bilgi[0]["hedef_tanimi"];?></td><td><?php echo $hedef_bilgi[0]["basari_hedefi"];?></td></tr>
                            </thead>
                        </table>
                    </div>
                    <div class="box-body">

                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                            <div class="row">
                                <input type="hidden" name="id" value="<?php echo $hedef_bilgi[0]["id"];?>">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Değerlendirme tarihi</label>
                                        <input type="date" name="gerceklesme_tarihi" value="<?php echo date("Y-m-d");?>" class="form-control" style="width: 100%;">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Ölçüm Sonucu </label>
                                        <textarea name="olcum_sonucu" class="form-control" style="width: 100%;"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Değerlendirme Sonucu</label>
                                        <textarea name="degerlendirme_sonucu" class="form-control" style="width: 100%;"></textarea>
                                    </div>
                                </div>

                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <input type="submit" name="degerlendir" class="btn btn-success btn-block" value="Değerlendir">
                                </div>
                            </div>
                        </form>

                        <?php
                        if(isset($_POST["kaydet"]))
                        {
                            $hata='';
                            foreach($_POST as $post_key=>$post_val)
                            {
                                if(empty($post_val))
                                {
                                    $hata='Tüm alanlar zorunludur';

                                }
                            }
                            if($hata=='')
                            {
                                $alanlar='';
                                $fake='';
                                $datas=array();
                                $sira=0;
                                foreach($_POST as $post_key=>$post_val)
                                {
                                    if($post_key!='kaydet')
                                    {
                                        if($sira==0)
                                        {
                                            $alanlar=$post_key;
                                            $fake='?';
                                        }
                                        else
                                        {
                                            $alanlar.=','.$post_key;
                                            $fake.=',?';
                                        }
                                        $datas[]=guvenlik($post_val);
                                        $sira++;
                                    }



                                }
                                $alanlar.=',durum,kayit_bilgi,birim_id,donem_id';
                                $fake.=',?,?,?,?';
                                $datas[]=1;
                                $datas[]=kayit_id_getir($db);
                                $datas[]=$_SESSION["kullanici_bilgi"]["kul_birim_id"];
                                $datas[]=$_SESSION["kullanici_bilgi"]["donem_id"];

                                $kontrol=$db->listele('hedef','*','durum=? AND amac=? AND hedef_tanimi=?',array(1,guvenlik($_POST["amac"]),guvenlik($_POST["hedef_tanimi"])));
                                if(count($kontrol)>0)
                                {
                                    echo sweet_mesaj('UYARI','warning','İlgili amaç ile oluşturulan hedef kayıtlıdır.','');
                                }
                                else
                                {
                                    $db->ekle('hedef',$alanlar,$fake,$datas);
                                    echo sweet_mesaj('BAŞARILI','succes','Kayıt gerçekleşti','hedef.php');

                                }
                            }
                            else
                            {
                                 echo sweet_mesaj('UYARI','warning',$hata,'');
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
    }
    else if(isset($_GET["islem"]) && $_GET["islem"]=="sil" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
        $hedef_bilgi=$db->listele('hedef','*','id=? AND gerceklesme_tarihi IS ?',array($id,NULL));
        if(isset($_POST["sil"]))
        {
                $alanlar='';
                $datas=array();
                $sira=0;
                $yasaklilar=array('sil','id');
                foreach($_POST as $post_key=>$post_val)
                {
                    if(!in_array($post_key,$yasaklilar))
                    {
                        if($sira==0)
                        {
                            $alanlar=$post_key.'=?';

                        }
                        else
                        {
                            $alanlar.=','.$post_key.'=?';

                        }
                        $datas[]=guvenlik($post_val);
                        $sira++;
                    }

                }
                $alanlar.=',deg_bilgi=?';
                $datas[]=deg_id_getir($db);
                $datas[]=$_POST["id"];

                $db->guncelle('hedef',$alanlar,$datas,'id=?');
                echo sweet_mesaj('BAŞARILI','succes','Silme gerçekleşti','hedef.php');


        }
        if(count($hedef_bilgi)>0)
        {
            $hedef_amac_bilgi=$db->listele('hedef_amac','*','id=?',array($hedef_bilgi[0]["amac"]));
            ?>
            <section class="content">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hedef Değerlendirme Alanı</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table table-bordered">
                            <thead>
                            <tr><th colspan="2" style="background-color: #F0F0F0">HEDEF BİLGİLERİ</th></tr>
                            <tr><th>İlişkili Amaç</th><th>Hedef</th><th>Başarı Hedefi</th></tr>
                            <tr><td><?php echo $hedef_amac_bilgi[0]["amac"];?></td><td><?php echo $hedef_bilgi[0]["hedef_tanimi"];?></td><td><?php echo $hedef_bilgi[0]["basari_hedefi"];?></td></tr>
                            </thead>
                        </table>
                    </div>
                    <div class="box-body">

                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                            <div class="row">
                                <input type="hidden" name="id" value="<?php echo $hedef_bilgi[0]["id"];?>">
                                <input type="hidden" name="durum" value="0">
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <input type="submit" name="sil" class="btn btn-danger" value="Sil">
                                    <a href="hedef.php" class="btn btn-primary">Silme</a>
                                </div>
                            </div>
                        </form>

                        <!-- /.row -->
                    </div>
                    <!-- /.box-body -->

                </div>

            </section>
            <?php
        }
    }
    else
    {
        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Hedef Ekleme Alanı</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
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
                </div>
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>İlişkili Amaç</label><button type="button" onclick="amac_modal_ac()">Amaç kaydet</button>
                                    <select class="form-control select2" name="amac" id="amac">
                                        <?php
                                        $amaclar=$db->listele('hedef_amac','*','durum=?',array(1));
                                        if(count($amaclar)>0)
                                        {
                                            foreach ($amaclar as $amac)
                                            {
                                                echo '<option value="'.$amac["id"].'">'.$amac["amac"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Hedef Tanımı </label>
                                    <textarea name="hedef_tanimi" class="form-control" style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Ölçüm Metodu </label>
                                    <textarea name="olcum_metodu" class="form-control" style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Alınması Planlanan Aksiyon</label>
                                    <textarea name="aksiyon" class="form-control" style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Gerekli Kaynaklar</label>
                                    <textarea name="kaynak" class="form-control" style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Sorumlusu</label>
                                    <input type="text" name="sorumlu" class="form-control" style="width: 100%;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Hedef oluşturma tarihi</label>
                                    <input type="date" name="hedef_tarihi" value="<?php echo date("Y-m-d");?>" class="form-control" style="width: 100%;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Planlanan Hedef Değerlendirme Tarihi</label>
                                    <input type="date" name="degerlendirme_tarihi" value="<?php echo date("Y-m-d");?>" class="form-control" style="width: 100%;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Ölçüm periyodu</label>
                                    <input type="text" name="olcum_periyodu" class="form-control" style="width: 100%;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Değerlendirme Sorumlusu</label>
                                    <input type="text" name="degerlendirme_sorumlusu"  class="form-control" style="width: 100%;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Değerlendirme periyodu</label>
                                    <input type="text" name="degerlendirme_periyodu"  class="form-control" style="width: 100%;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Başarı Hedefi</label>
                                    <textarea name="basari_hedefi" class="form-control" style="width: 100%;"></textarea>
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
                        $hata='';
                        foreach($_POST as $post_key=>$post_val)
                        {
                            if(empty($post_val))
                            {
                                $hata='Tüm alanlar zorunludur';

                            }
                        }
                        if($hata=='')
                        {
                            $alanlar='';
                            $fake='';
                            $datas=array();
                            $sira=0;
                            foreach($_POST as $post_key=>$post_val)
                            {
                                if($post_key!='kaydet')
                                {
                                    if($sira==0)
                                    {
                                        $alanlar=$post_key;
                                        $fake='?';
                                    }
                                    else
                                    {
                                        $alanlar.=','.$post_key;
                                        $fake.=',?';
                                    }
                                    $datas[]=guvenlik($post_val);
                                    $sira++;
                                }



                            }
                            $alanlar.=',durum,kayit_bilgi,birim_id,donem_id';
                            $fake.=',?,?,?,?';
                            $datas[]=1;
                            $datas[]=kayit_id_getir($db);
                            $datas[]=$_SESSION["kullanici_bilgi"]["kul_birim_id"];
                            $datas[]=$_SESSION["kullanici_bilgi"]["donem_id"];

                            $kontrol=$db->listele('hedef','*','durum=? AND amac=? AND hedef_tanimi=?',array(1,guvenlik($_POST["amac"]),guvenlik($_POST["hedef_tanimi"])));
                            if(count($kontrol)>0)
                            {
                                echo sweet_mesaj('UYARI','warning','İlgili amaç ile oluşturulan hedef kayıtlıdır.','');
                            }
                            else
                            {
                                $db->ekle('hedef',$alanlar,$fake,$datas);
                                echo sweet_mesaj('BAŞARILI','succes','Kayıt gerçekleşti','hedef.php');

                            }
                        }
                        else
                        {
                             echo sweet_mesaj('UYARI','warning',$hata,'');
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
                <h3 class="box-title">Hedef Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table id="hedef_tablo" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>Hedef No</th>
                        <th>Amaç</th>
                        <th>BGYS Hedefi</th>
                        <th>Değerlendirme Sorumlusu</th>
                        <th>Değerlendirme Periyodu</th>
                        <th>Aksiyon</th>
                        <th>Kaynak</th>
                        <th>Sorumlu</th>
                        <th>Hedef Tarihi</th>
                        <th>Değerlendirme Tarihi</th>
                        <th>Ölçüm periyodu</th>
                        <th>Değerlendirme Sonucu</th>
                        <th>Güncelle</th>
                        <th>Sil</th>

                    </tr>
                    </thead>
                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="modal fade" id="amac_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Amaç Oluşturma İşlemi</h4>
            </div>
            <div class="modal-body">
                <form id="amac_form">
                    <input type="text" name="amac_hedef" class="form-control">
                    <button id="amac_form_kaydet" type="submit" class="btn btn-primary">Kaydet</button>
                </form>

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
                <p>Hedefi Silmek İstiyor musunuz?</p>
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
    $('#amac_form').submit(function(e){
e.preventDefault();
        $.ajax({
            url:"ajaxislemler.php?islem=amac_hedef_kaydet",
            data:$('#amac_form').serialize(),
            method:"POST",
            success:function(r)
            {
                if(r.trim()!='0')
                {
                    $('#amac').html(r);

                }
                else
                {
swal.fire({
    icon:'warning',
    title:'UYARI',
    html:'Amaç kayıtlıdır'
});
                }

                $("#amac_model").modal('hide');
            }

        })

    });
    $("document").ready(function(){

        $('#hedef_tablo').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=hedefler",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'iliskili_amac'},
                    {data: 'hedef_tanimi'},
                    {data: 'degerlendirme_sorumlusu'},
                    {data: 'degerlendirme_periyodu'},
                    {data: 'aksiyon'},
                    {data: 'kaynak'},
                    {data: 'sorumlu'},
                    {data: 'hedef_tarihi'},
                    {data: 'degerlendirme_tarihi'},
                    {data: 'olcum_periyodu'},

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var islem_durumu=row.islem_durumu;

                            if(islem_durumu=="1")
                            {
                                html =  `<span class="badge text-uppercase bg-green-active" style="padding:2px;"> Değerlendirme Sonucu: ${row.degerlendirme_sonucu} </span>`;
                            }
                            else
                            {
                                html =  `<a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=degerlendir&id=${idd}" class="btn btn-info btn-sm"> Değerlendirme</a>`;
                            }


                            return html;
                        }, targets: 11
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var islem_durumu=row.islem_durumu;

                            if(islem_durumu==1)
                            {
                                html =  `Değerlendirme Yapılmış Güncelleme Yapılamaz`;
                            }
                            else
                            {
                                html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-warning btn-sm"> Güncelle</a>`;
                            }


                            return html;
                        }, targets: 12
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var islem_durumu=row.islem_durumu;
                            var html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=degerlendir&id=${idd}" class="btn btn-info btn-sm"> Değerlendirme</a>`;
                            if(islem_durumu==1)
                            {
                                html =  `Değerlendirme Yapılmış Silme Yapılamaz`;
                            }
                            else
                            {
                                html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;
                            }


                            return html;
                        }, targets: 13
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });


        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=hedef",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="hedef.php";
                        })

                    }

                })
            })
        })

    });
    $("#excel_form").on('submit',(function(e) {
        e.preventDefault();

        $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');

        $("#err").html('');
        $("#durum").html("");

        var datform=new FormData(this);
        $.ajax({
            url: "ajaxislemler.php?islem=hedef_yukle",
            type: "POST",
            data:  new FormData(this),
            contentType: false,
            cache: false,
            processData:false,
            success: function(data)
            {
                    $("#loading").html("");
                    $("#durum").html("");
                    $("#err").html(data);


            },
            error: function(e)
            {
                $("#err").html(e).fadeIn();
            }
        });
    }));
</script>
<script type="text/javascript">

    $(function() {

        $('#kaynak').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
        $('#sonuc').monthpicker();

    });
function amac_modal_ac()
{
    $('#amac_model').modal();
}


</script>