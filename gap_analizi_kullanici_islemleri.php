<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Boşluk Analizi Görevi İşlemleri
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Boşluk Analizi Görev İşlemleri</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["id"]))
    {
        require_once 'Crypt.php';
        $crypt_obj=new Crypt($_GET["id"]);
        $id=$crypt_obj->decrypt();
        if(isset($_GET["islem"]))
        {
            switch ($_GET["islem"])
            {
                case 'sil':
                    if(isset($_GET["gap_kul_id"]))
                    {
                        require_once 'Crypt.php';
                        $crypt_obj=new Crypt($_GET["gap_kul_id"]);
                        $gap_kul_id=$crypt_obj->decrypt();
                        require_once 'Gap.php';
                        $gap_obj=new Gap();
                        $gap_obj->setGorevId($id);
                        $gap_obj->setGapGorevKulId($gap_kul_id);
                        $data=$gap_obj->kullanici_gorev_bilgileri();
                        $gorev_bilgi=$gap_obj->gorev_getir_from_id();
                        if($gorev_bilgi[0]["bitme_durumu"]==0)
                        {
                            ?>
                            <section class="content">
                                <div class="box box-default">
                                    <div class="box-header with-border">
                                        <h3 class="box-title"> Boşluk Analizi Görevi Kullanıcı Çıkarma</h3>

                                        <div class="box-tools pull-right">
                                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                        </div>
                                    </div>
                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                            <input type="hidden" name="gap_kul_id" value="<?php echo $_GET["gap_kul_id"];?>">
                                            <div class="row">

                                                <div class="col-md-12">
                                                    <?php
                                                    echo $gap_obj->gorev_kullanici_kunye_getir();
                                                    ?>
                                                    <div class="font-weight-bold">Yukarıdaki bilgilere sahip kullanıcıyı çıkarmak istiyor musunuz?</div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <input type="submit" name="sil" class="btn btn-success" value="Sil">
                                                </div>
                                            </div>
                                        </form>
                                        <?php
                                        if(isset($_POST["sil"]))
                                        {
                                            $gap_obj->kullanici_gorevden_cikar();
                                            sweet_mesaj('BAŞARILI','success','Başarıyla kullanıcı görevden çıkarıldı','gap_analizi_kullanici_islemleri.php?id='.$_GET["id"]);
                                        }
                                        ?>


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
                            <script>
                                window.location.href="gap_analizi_olustur.php";
                            </script>
                             <?php
                             }
                    }
                    break;
                case 'maddeekle':
                    if(isset($_GET["gap_kul_id"]))
                    {
                        require_once 'Crypt.php';
                        $crypt_obj = new Crypt($_GET["gap_kul_id"]);
                        $gap_kul_id = $crypt_obj->decrypt();
                        require_once 'Gap.php';
                        $gap_obj = new Gap();
                        $gap_obj->setGorevId($id);
                        $gap_obj->setGapGorevKulId($gap_kul_id);
                        $gosterilemyecekler=$gap_obj->goreve_eklenmis_maddeleri_getir();
                        $kullanici_maddeleri=$gap_obj->kullanici_maddeleri();
                        $gorev_bilgi=$gap_obj->gorev_getir_from_id();


                    }
                    ?>

                    <section class="content">
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title"> Boşluk Analizi Görevi Kullanıcı Çıkarma</h3>

                                <div class="box-tools pull-right">
                                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                </div>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                             <div class="row">
                                 <div class="col-md-12">
                                     <a href="gap_analizi_kullanici_islemleri.php?id=<?php echo $_GET["id"];?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Kullanıcı Seçimi Sayfasına Dön</a>
                                 </div>
                                 <div class="col-md-6">
                                     <div class="card" style="padding: 5px">
                                         <div class="card-header">
                                             <h3 class="card-title">Eklemiş Olduğunuz Maddeler</h3>
                                         </div>
                                         <!-- /.card-header -->
                                         <div class="card-body">
                                             <?php
                                             if(is_array($gorev_bilgi) && $gorev_bilgi[0]["bitme_durumu"]==0)
                                                {
                                                    ?>
                                                    <button onclick="hepsinisil('<?php echo $_GET["gap_kul_id"];?>','hepsi')" class="btn btn-info btn-sm">Hepsini sil</button>
                                                    <button onclick="hepsinisil('<?php echo $_GET["gap_kul_id"];?>','standart')" class="btn btn-primary btn-sm">Standart Maddeleri sil</button>
                                                    <button onclick="hepsinisil('<?php echo $_GET["gap_kul_id"];?>','eka')" class="btn  btn-secondary">Eka Maddeleri sil</button>
                                                    <?php

                                                }
                                             ?>

                                             <form method="post" id="eklenen_madde_tablo">
                                                 <input type="search" name="aranan" id="aranan" class="form-control">
                                                 <input type="hidden" name="start" id="start" value="0">
                                                 <input type="hidden" name="gap_kul_id" id="gap_kul_id" value="<?php echo $_GET["gap_kul_id"];?>">
                                                 <input type="hidden" name="gorev_id" id="gorev_id" value="<?php echo $_GET["id"];?>">
                                                 <button type="submit" class="btn btn-success">Ara</button>
                                             </form>
                                          <div id="tabloalani">

                                          </div>
                                         </div>
                                         <!-- /.card-body -->
                                     </div>
                                 </div>
                                   <?php
                                if(is_array($gorev_bilgi) && $gorev_bilgi[0]["bitme_durumu"]==0)
                                {
                                 ?>
                                  <div class="col-md-6">
                                                             <div class="card" style="border:1px solid black;padding: 5px">
                                                                 <div class="card-header">
                                                                     <h3 class="card-title">Kullanıcıya Madde Ekleme Alanı</h3>
                                                                 </div>
                                                                 <div class="card-body">
                                                             <div class="row">
                                                                 <div class="col-md-12">
                                                                     <button class="btn btn-warning" type="button" onclick="hepsinisec('<?php echo $_GET["gap_kul_id"];?>','<?php echo $_GET["id"];?>','hepsi')">Hepsini Seç</button>
                                                                     <button class="btn btn-danger" type="button" onclick="hepsinisec('<?php echo $_GET["gap_kul_id"];?>','<?php echo $_GET["id"];?>','standart')">Standart Maddeleri Seç</button>
                                                                     <button class="btn btn-primary" type="button" onclick="hepsinisec('<?php echo $_GET["gap_kul_id"];?>','<?php echo $_GET["id"];?>','eka')">Eka  Maddeleri Seç</button>
                                                                 </div>

                                                             </div>
                                                             <?php
                                                             require_once 'GAPMaddeleriDatatable.php';
                                                             require_once 'Search.php';
                                                             require_once 'SearchForm.php';
                                                             $show_datas[]=array('val'=>10,'text'=>10);
                                                             $show_datas[]=array('val'=>20,'text'=>20);
                                                             $show_datas[]=array('val'=>50,'text'=>50);
                                                             $show_datas[]=array('val'=>100,'text'=>100);
                                                             $searchfields[]=array('type'=>'hidden','name'=>'col','value'=>'o_madde');
                                                             $searchfields[]=array('type'=>'hidden','name'=>'data','value'=>'DESC');
                                                             $searchfields[]=array('type'=>'hidden','name'=>'id','value'=>$_GET["id"]);
                                                             $searchfields[]=array('type'=>'hidden','name'=>'islem','value'=>'maddeekle');
                                                             $searchfields[]=array('type'=>'hidden','name'=>'gap_kul_id','value'=>$_GET["gap_kul_id"]);
                                                             $searchfields[]=array('type'=>'select','name'=>'showdata','value'=>$show_datas,'label'=>'Gösterilecek Veri Sayısı');
                                                             $searchfields[]=array('type'=>'text','name'=>'search','value'=>'','label'=>'Aranacak Veri');
                                                             $order_columns=array('o_id','o_madde','o_kontrolismi');
                                                             $search_column_headers=array('s_madde','s_kontrol_ismi');
                                                             $search_form=new SearchForm($searchfields,$order_columns,$search_column_headers);
                                                             echo $search_form->form_olustur('gap_analizi_kullanici_islemleri.php?id='.$_GET["id"].'&islem=maddeekle&gap_kul_id='.$_GET["gap_kul_id"],'GET');
                                                             $search=$search_form->form_sonrasi_olustur();
                                                             $datatable2=new GAPMaddeleriDatatable($gosterilemyecekler,'gap_analizi_kullanici_islemleri.php?id='.$_GET["id"].'&islem=maddeekle&gap_kul_id='.$_GET["gap_kul_id"],$search->getActivepage(), $search->getShowdata(),$search->set_order_array(), $search->getSearchElements());
                                                                    if($datatable2->datas()>0)
                                                                    {
                                                                        echo $datatable2->html_tablo(3);
                                                                    }


                                                             ?>
                                                         </div>
                                                     </div>
                                                         </div>
                                  <?php
                                }
                                ?>
                             </div>

                                <!-- /.row -->
                            </div>
                            <!-- /.box-body -->

                        </div>

                    </section>
                <?php
                    break;
            }
        }
        else
        {

            require_once 'Gap.php';
            $gap_obj=new Gap();
            $gap_obj->setGorevId($id);
            $gorev_bilgi=$gap_obj->gorev_getir_from_id();
            if(is_array($gorev_bilgi))
            {
                $gorev_adi=$gorev_bilgi[0]["gorev_adi"];
                $bitistarihi=$gorev_bilgi[0]["bitis_tarihi"];
                $aciklama=$gorev_bilgi[0]["aciklama"];
                $kullanicilar=$gap_obj->gorev_kullanici_bilgileri_dizi();
                $kullanici_id_dizi=array();
                if(count($kullanicilar)>0)
                {
                    foreach ($kullanicilar as $kullanici)
                    {
                        $kullanici_id_dizi[]=$kullanici["id"];
                    }
                }

            }
            ?>
            <section class="content">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"> Boşluk Analizi Görevi Kullanıcı İşlemleri Paneli</h3>

                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <a href="gap_analizi_olustur.php" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Önceki Sayfa</a>
                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                            <input type="hidden" name="gorev_id" value="<?php echo $_GET["id"];?>">
                            <div class="row">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Kullanıcı Seçiniz</label>
                                        <select class="form-control select2" style="width: 100%;" name="kullanicilar[]" id="kullanicilar" multiple>
                                            <?php
                                            $kullanicialr = $db->listele("kullanici", "*", "durum=? AND id IN(SELECT kul_id FROM giris WHERE durum=?)", array(1,1));
                                            if(count($kullanicialr)>0)
                                            {
                                                foreach($kullanicialr as $t)
                                                {
                                                    if(!in_array($t["id"],$kullanici_id_dizi))
                                                    {
                                                        echo '<option value="'.$t["id"].'">('.$t["ldap_hesap_adi"].' ) '.$t["isim"].' '.$t["soyisim"].'</option>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <input type="submit" name="sec" class="btn btn-success" value="Ekle">
                                </div>
                            </div>
                        </form>
                        <?php
                        if(isset($_POST["sec"]))
                        {
                            if(isset($_POST["kullanicilar"]) && count($_POST["kullanicilar"])>0)
                            {
                                require_once 'Crypt.php';
                                $crypt_obj=new Crypt($_GET["id"]);
                                $id=$crypt_obj->decrypt();
                                require_once 'GAP.php';
                                $gap_obj=new GAP();
                                $gap_obj->setGorevId($id);
                                $gap_obj->setKullanicilar($_POST["kullanicilar"]);
                                $sonuc=$gap_obj->kullanicilari_goreve_ekle();
                                sweet_mesaj('BİLGİLENDİRME','info',$sonuc,$_SERVER["REQUEST_URI"]);
                            }
                            else
                            {
                                sweet_mesaj('UYARI','warning','Kullanıcı Seçiniz',null);
                            }
                        }
                        require_once 'GAPKullaniciDatatable.php';
                        require_once 'Search.php';
                        require_once 'SearchForm.php';
                        require_once 'TedbirAtananDenetimler.php';
                        $show_datas[]=array('val'=>10,'text'=>10);
                        $show_datas[]=array('val'=>20,'text'=>20);
                        $show_datas[]=array('val'=>50,'text'=>50);
                        $show_datas[]=array('val'=>100,'text'=>100);
                        $searchfields[]=array('type'=>'hidden','name'=>'col','value'=>'o_id');
                        $searchfields[]=array('type'=>'hidden','name'=>'data','value'=>'DESC');
                        $searchfields[]=array('type'=>'hidden','name'=>'id','value'=>$_GET["id"]);
                        $searchfields[]=array('type'=>'select','name'=>'showdata','value'=>$show_datas,'label'=>'Gösterilecek Veri Sayısı');
                        $searchfields[]=array('type'=>'text','name'=>'search','value'=>'','label'=>'Aranacak Veri');
                        $order_columns=array('o_id','o_isim','o_soyisim','o_mail','o_birim');
                        $search_column_headers=array('s_isim','s_soyisim','s_mail','s_birim');
                        $search_form=new SearchForm($searchfields,$order_columns,$search_column_headers);
                        echo $search_form->form_olustur('gap_analizi_kullanici_islemleri.php?id='.$_GET["id"],'GET');
                        $search=$search_form->form_sonrasi_olustur();
                        $datatable=new GAPKullaniciDatatable($id,$search->getActivepage(), $search->getShowdata(),$search->set_order_array(), $search->getSearchElements());

                        echo $datatable->html_tablo(3);
                        ?>

                        <!-- /.row -->
                    </div>
                    <!-- /.box-body -->

                </div>

            </section>
            <?php
        }

    }

    ?>
    <!-- Main content -->


    <!-- /.content -->
</div>

<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>

    $('.maddeler').change(function(){
        var adres=window.location.href;
        if($(this).prop('checked'))
        {
            $.ajax({
               type:'POST',
               data:'madde_id='+$(this).val()+'&gorev_id=<?php echo $_GET["id"];?>&gap_kul_id=<?php echo $_GET["gap_kul_id"];?>',
               url:'ajaxislemler.php?islem=gapmaddeekle',
                success:function(e){
                if(e.trim()=='1')
                {

                    $.toast({
                        text : "Başarıyla madde eklendi",
                        afterShown: function () {
                            window.location.href=adres;
                        },
                        showHideTransition : 'slide',  // It can be plain, fade or slide
                        allowToastClose : false,       // Show the close button or not
                        hideAfter : 5000,              // `false` to make it sticky or time in miliseconds to hide after
                        stack : 5,                     // `fakse` to show one stack at a time count showing the number of toasts that can be shown at once
                        textAlign : 'left',            // Alignment of text i.e. left, right, center
                        position : 'top-center'       // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values to position the toast on page
                    });
                }

                }
            });
        }

    });
    $('#eklenen_madde_tablo').submit(function(e){
        e.preventDefault();
        $.ajax({
            url:'fetch_data.php?islem=gap_eklenen_madde_ara',
            type:'POST',
            data:$(this).serialize(),
            success:function(r)
            {
                $('#tabloalani').html(r);
            }
        });
    });
    function veri_getir(aranan,start,kulid)
    {
        $.ajax({
            url:'fetch_data.php?islem=gap_eklenen_madde_ara',
            type:'POST',
            data:'aranan='+aranan+'&start='+start+'&gap_kul_id='+kulid+'&gorev_id=<?php echo $_GET["id"];?>',
            success:function(r)
            {
                $('#tabloalani').html(r);
            }
        });
    }
    function veri_cikar(id)
    {var adres=window.location.href;
        $.ajax({
            url:'fetch_data.php?islem=gap_eklenen_madde_cikar',
            type:'POST',
            data:'id='+id,
            success:function(r)
            {
                if(r.trim()=='1')
                {
                    $.toast({
                        text : "Başarıyla madde çıkarıldı",
                        afterShown: function () {
                            window.location.href=adres;
                        },
                        showHideTransition : 'slide',  // It can be plain, fade or slide
                        allowToastClose : false,       // Show the close button or not
                        hideAfter : 5000,              // `false` to make it sticky or time in miliseconds to hide after
                        stack : 5,                     // `fakse` to show one stack at a time count showing the number of toasts that can be shown at once
                        textAlign : 'left',            // Alignment of text i.e. left, right, center
                        position : 'top-center'       // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values to position the toast on page
                    });
                }

            }
        });
    }
    $(document).ready(function(){
      veri_getir('',0,'<?php echo $_GET["gap_kul_id"];?>');
    });
    function hepsinisil(kul_id,tur)
    {
        var adres=window.location.href;
        $.ajax({
            url:'ajaxislemler.php?islem=gap_eklenen_toplusil',
            type:'POST',
            data:'kul_id='+kul_id+'&tur='+tur,
            success:function(r)
            {
                if(r.trim()=='1')
                {
                    $.toast({
                        text : "Başarıyla maddeler çıkarıldı",
                        afterShown: function () {
                            window.location.href=adres;
                        },
                        showHideTransition : 'slide',  // It can be plain, fade or slide
                        allowToastClose : false,       // Show the close button or not
                        hideAfter : 5000,              // `false` to make it sticky or time in miliseconds to hide after
                        stack : 5,                     // `fakse` to show one stack at a time count showing the number of toasts that can be shown at once
                        textAlign : 'left',            // Alignment of text i.e. left, right, center
                        position : 'top-center'       // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values to position the toast on page
                    });
                }

            }
        });
    }
    function hepsinisec(kul_id,gorev_id,tur)
    {
        var adres=window.location.href;
        $.ajax({
            url:'ajaxislemler.php?islem=gap_toplu_ekle',
            type:'POST',
            data:'kul_id='+kul_id+'&tur='+tur+'&gorev_id='+gorev_id,
            success:function(r)
            {
                if(r.trim()=='1')
                {
                    $.toast({
                        text : "Başarıyla maddeler eklendi",
                        afterShown: function () {
                            window.location.href=adres;
                        },
                        showHideTransition : 'slide',  // It can be plain, fade or slide
                        allowToastClose : false,       // Show the close button or not
                        hideAfter : 5000,              // `false` to make it sticky or time in miliseconds to hide after
                        stack : 5,                     // `fakse` to show one stack at a time count showing the number of toasts that can be shown at once
                        textAlign : 'left',            // Alignment of text i.e. left, right, center
                        position : 'top-center'       // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values to position the toast on page
                    });
                }

            }
        });
    }
</script>