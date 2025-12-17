<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Boşluk Analizi Maddeye Atanmış Soru İşlemleri
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">  Boşluk Analizi Maddeye Atanmış Soru İşlemleri</li>
        </ol>
    </section>
    <?php


        require_once 'Crypt.php';
        $crypt_obj=new Crypt($_GET["id"]);
        $id=$crypt_obj->decrypt();
        if(isset($_GET["islem"]))
        {
            switch ($_GET["islem"])
            {
                case 'goruntule':
                    if(isset($_GET["id"]) && isset($_GET["gorev_id"])  && isset($_GET["gorev_kul_id"]))
                    {
                        $totalpuan=0;
                        $sayilacak_soru=0;
                        $crypt_obj=new Crypt($_GET["gorev_id"]);
                        $gorev_id=$crypt_obj->decrypt();
                        require_once 'Gap.php';
                        $gap_obj=new Gap();
                        $gap_obj->setGorevId($gorev_id);
                        $gorev_bilgi=$gap_obj->gorev_getir_from_id();
                        $soru_bilgileri=$gap_obj->madde_soru_goruntule($id);
                        if(is_array($soru_bilgileri))
                        {

                            foreach ($soru_bilgileri as $sira=>$sb)
                            {
                                if(!empty($sb["cevap_id"]))
                                {
                                    $cevap_bilgi=$db->listele('gap_analizi_secenekler','*','id=?',array($sb["cevap_id"]));
                                    if(count($cevap_bilgi)>0)
                                    {

                                        if(is_numeric($cevap_bilgi[0]["puan"]))
                                        {
                                            $totalpuan+=$cevap_bilgi[0]["puan"];
                                            $sayilacak_soru++;
                                        }
                                    }
                                }
                                $basari_orani=$sayilacak_soru== 0 ? 0 : (int)($totalpuan/$sayilacak_soru*25);
                                $class=$basari_orani>50 ? 'bg-success' : 'bg-warning';
                                $color=$basari_orani>50 ? 'green' : 'orange';
                            }
                            ?>
                            <section class="content">
                                <div class="box box-default">
                                    <div class="box-header with-border">
                                        <h3 class="box-title"> Boşluk Analizi Görevi Maddeye Atanan Soru İşlemleri</h3>

                                        <div class="box-tools pull-right">
                                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                        </div>
                                    </div>
                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="info-box mb-3" style="width: 400px;border:1px solid <?php echo $color;?>" >
                                            <span class="info-box-icon <?php echo $class;?> elevation-1" style="background-color: <?php echo $color;?>"><i class="fa fa-star" style="color:white"></i></span>

                                            <div class="info-box-content">
                                                <h4>Uygunluk Oranı: % <?php echo $basari_orani;?></h4>
                                            </div>
                                            <!-- /.info-box-content -->
                                        </div>
                                        <a href="gap_analizi_kullanici_islemleri.php?id=<?php echo $_GET["gorev_id"];?>&islem=maddeekle&gap_kul_id=<?php echo $_GET["gorev_kul_id"];?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Önceki Sayfa</a>
                                        <?php
                                        if(is_array($soru_bilgileri))
                                        {


                                            echo '<table class="table table-bordered table-striped">';
                                            echo '<tr><th>#</th><th>Madde</th><th>Kontrol İsmi</th><th>Soru</th><th>Kullanıcı Cevabı</th><th>Puan</th><th>Bulgu</th><th>Açıklama</th><th>Aktif / Pasif Yap</th></tr>';
                                            foreach ($soru_bilgileri as $sira=>$sb)
                                            {
                                                $crypt_obj->setData($sb["id"]);
                                                $id_sifreli=$crypt_obj->encrypt();
                                                echo '<tr><td>'.($sira+1).'</td><td>'.$sb["madde"].'</td><td>'.$sb["kontrol_ismi"].'</td><td>'.$sb["soru"].'</td>';
                                                $cvp='';
                                                $puan=0;
                                                if(!empty($sb["cevap_id"]))
                                                {
                                                    $cevap_bilgi=$db->listele('gap_analizi_secenekler','*','id=?',array($sb["cevap_id"]));

                                                    if(count($cevap_bilgi)>0)
                                                    {
                                                        $cvp=$cevap_bilgi[0]["secenek"];
                                                        $puan=$cevap_bilgi[0]["puan"];
                                                    }
                                                }

                                                echo '<td>'.$cvp.'</td>';
                                                echo '<td>'.$puan.'</td>';
                                                echo '<td>'.$sb["bulgu"].'</td>';
                                                echo '<td>'.$sb["aciklama"].'</td>';
                                                if(is_array($gorev_bilgi) && $gorev_bilgi[0]["bitme_durumu"]==0)
                                                {
                                                    if($sb["durum"]==1)
                                                    {
                                                        echo '<td><a class="btn btn-danger" href="gap_analizi_kullanici_madde_soru.php?islem=pasifyap&id='.$id_sifreli.'&gorev_id='.$_GET["gorev_id"].'&gap_kul_id='.$_GET["gorev_kul_id"].'&gap_kul_madde_id='.$_GET["id"].'">Pasif Yap</a>';
                                                    }
                                                    if($sb["durum"]==0)
                                                    {
                                                        echo '<td><a class="btn btn-success" href="gap_analizi_kullanici_madde_soru.php?islem=aktifyap&id='.$id_sifreli.'&gorev_id='.$_GET["gorev_id"].'&gap_kul_id='.$_GET["gorev_kul_id"].'&gap_kul_madde_id='.$_GET["id"].'">Aktif Yap</a>';
                                                    }

                                                    echo '</td></tr>';
                                                }
                                                else
                                                {
                                                    echo '<td><span class="badge" style="background-color: red;color:white;">Görev Sonlandırılmış İşlem yapılamaz</span></td></tr>';
                                                }

                                            }
                                            echo '</table>';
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

                    break;
                case'pasifyap':
                    if(isset($_GET["id"]) && isset($_GET["gap_kul_madde_id"]) && isset($_GET["gorev_id"]) && isset($_GET["gap_kul_id"]))
                    {
                        $crypt_obj->setData($_GET["id"]);
                        $id=$crypt_obj->decrypt();
                        require_once 'Gap.php';
                        $gap_obj=new Gap();
                        $soru_bilgi=$gap_obj->soru_goruntule($id);
                        ?>
                        <section class="content">
                            <div class="box box-default">
                                <div class="box-header with-border">
                                    <h3 class="box-title"> Soru Çıkarma İşlemleri</h3>

                                    <div class="box-tools pull-right">
                                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                    </div>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <a href="gap_analizi_kullanici_madde_soru.php?id=<?php echo $_GET["gap_kul_madde_id"];?>&islem=goruntule&gorev_id=<?php echo $_GET["gorev_id"];?>&gorev_kul_id=<?php echo $_GET["gap_kul_id"];?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Önceki Sayfa</a>
                                    <?php
                                    if(is_array($soru_bilgi))
                                    {
                                        echo '<h4>'.$soru_bilgi[0]["soru"].'</h4> sorusunu silmek istiyor musunuz?';
                                    }
                                    ?>
                                    <form action="<?php echo $_SERVER["REQUEST_URI"];?>" method="POST">
                                        <input type="hidden" name="id" value="<?php echo $_GET["id"];?>">
                                        <input type="submit" class="btn btn-success" name="sil" value="ÇIKAR">
                                        <button type="button" class="btn btn-danger" onclick='window.location.href="gap_analizi_kullanici_madde_soru.php?id=<?php echo $_GET["gap_kul_madde_id"];?>&islem=goruntule&gorev_id=<?php echo $_GET["gorev_id"];?>&gorev_kul_id=<?php echo $_GET["gap_kul_id"];?>"'>Çıkarma</button>
                                    </form>
                                    <?php
                                    if(isset($_POST["sil"]))
                                    {
                                        $crypt_obj->setData($_POST["id"]);
                                        $id=$crypt_obj->decrypt();
                                        $gap_obj->soru_pasif_yap($id);
                                        $don_adres="gap_analizi_kullanici_madde_soru.php?id=".$_GET["gap_kul_madde_id"]."&islem=goruntule&gorev_id=".$_GET["gorev_id"]."&gorev_kul_id=".$_GET["gap_kul_id"];
                                        sweet_mesaj('BAŞARILI','success','Başarıyla soru çıkarıldı',$don_adres);
                                    }
                                    else
                                    {
                                        ?>
                                        <script>
                                            window.location.href=<?php echo "gap_analizi_kullanici_madde_soru.php?id=".$_GET["gap_kul_madde_id"]."&islem=goruntule&gorev_id=".$_GET["gorev_id"]."&gorev_kul_id=".$_GET["gap_kul_id"];?>
                                        </script>
                                            <?php
                                    }
                                    ?>
                                    <!-- /.row -->
                                </div>
                                <!-- /.box-body -->

                            </div>

                        </section>
    <?php
                    }


                    break;
                case'aktifyap':
                    if(isset($_GET["id"]) && isset($_GET["gap_kul_madde_id"]) && isset($_GET["gorev_id"]) && isset($_GET["gap_kul_id"]))
                    {
                        $crypt_obj->setData($_GET["id"]);
                        $id=$crypt_obj->decrypt();
                        require_once 'Gap.php';
                        $gap_obj=new Gap();
                        $soru_bilgi=$gap_obj->soru_goruntule($id);
                        ?>
                        <section class="content">
                            <div class="box box-default">
                                <div class="box-header with-border">
                                    <h3 class="box-title"> Soru Çıkarma İşlemleri</h3>

                                    <div class="box-tools pull-right">
                                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                    </div>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <a href="gap_analizi_kullanici_madde_soru.php?id=<?php echo $_GET["gap_kul_madde_id"];?>&islem=goruntule&gorev_id=<?php echo $_GET["gorev_id"];?>&gorev_kul_id=<?php echo $_GET["gap_kul_id"];?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Önceki Sayfa</a>
                                    <?php
                                    if(is_array($soru_bilgi))
                                    {
                                        echo '<h4>'.$soru_bilgi[0]["soru"].'</h4> sorusunu aktif hale getirmek istiyor musunuz?';
                                    }
                                    ?>
                                    <form action="<?php echo $_SERVER["REQUEST_URI"];?>" method="POST">
                                        <input type="hidden" name="id" value="<?php echo $_GET["id"];?>">
                                        <input type="submit" class="btn btn-success" name="sil" value="AKTİFLEŞTİR">
                                        <button type="button" class="btn btn-danger" onclick='window.location.href="gap_analizi_kullanici_madde_soru.php?id=<?php echo $_GET["gap_kul_madde_id"];?>&islem=goruntule&gorev_id=<?php echo $_GET["gorev_id"];?>&gorev_kul_id=<?php echo $_GET["gap_kul_id"];?>"'>AKTİFLEŞTİRME</button>
                                    </form>
                                    <?php
                                    if(isset($_POST["sil"]))
                                    {
                                        $crypt_obj->setData($_POST["id"]);
                                        $id=$crypt_obj->decrypt();
                                        $gap_obj->soru_aktif_yap($id);
                                        $don_adres="gap_analizi_kullanici_madde_soru.php?id=".$_GET["gap_kul_madde_id"]."&islem=goruntule&gorev_id=".$_GET["gorev_id"]."&gorev_kul_id=".$_GET["gap_kul_id"];
                                        sweet_mesaj('BAŞARILI','success','Başarıyla soru aktifleştirildi',$don_adres);
                                    }
                                    else
                                    {
                                        ?>
                                        <script>
                                            window.location.href=<?php echo "gap_analizi_kullanici_madde_soru.php?id=".$_GET["gap_kul_madde_id"]."&islem=goruntule&gorev_id=".$_GET["gorev_id"]."&gorev_kul_id=".$_GET["gap_kul_id"];?>
                                        </script>
                                        <?php
                                    }
                                    ?>
                                    <!-- /.row -->
                                </div>
                                <!-- /.box-body -->

                            </div>

                        </section>
                        <?php
                    }


                    break;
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
            data:'aranan='+aranan+'&start='+start+'&gap_kul_id='+kulid,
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