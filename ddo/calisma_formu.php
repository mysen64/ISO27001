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
        case 'ek':

        $calisma_formu_ek_bilgii=$db->listele("calisma_formu_ek","*","form_id=? AND durum=?",array(coz($_GET["id"]),1));
            ?>
              <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Çalışma Formu Ek İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">   Çalışma Formu Ekleri Güncelleme  Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="dokuman_ekle" enctype="multipart/form-data">
                                        <input type="hidden" name="form_id" value="<?php echo $_GET["id"];?>">
                                        <div class="form-group">
                                            <label>Ekler</label>
                                            <input type="file" class="form-control" name="ekler[]" multiple>
                                        </div>
                                        <div class="form-group">
                                        <button type="submit" class=" btn btn-info"> FORMA DOKÜMAN EKLE </button>
                                        </div>
                                    </form>
                                    <script>
                                        $("#dokuman_ekle").submit(function(e)
                                        {
                                            e.preventDefault();
                                            $.ajax({
                                                url:'ajaxislemler.php?islem=ekekle',
                                                type:'POST',
                                                data: new FormData(this), // Form ile gelen verilerimiz
                                                contentType: false,
                                                processData: false,
                                                success:function(e){
                                                    Swal.fire({
                                                        title: 'Sonuçlar',
                                                        html: e,
                                                        icon: 'info',
                                                        customClass: 'swal-wide',
                                                        confirmButtonText: 'TAMAM',
                                                    }).then((result) => {

                                                        if (result.isConfirmed) {
                                                            window.location.href='<?php echo $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'];?>';
                                                        } else if (result.isDenied) {
                                                            Swal.fire('Changes are not saved', '', 'info')
                                                        }



                                                    });
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                                    <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <?php
                                        if(count($calisma_formu_ek_bilgii)>0)
                                        {
                                            foreach($calisma_formu_ek_bilgii as $cfek)
                                            {
                                                echo '<tr>';
                                                echo'<td><a href="calisma_formu_dokuman/'.$cfek["ek"].'" target="_blank">Görüntüle</a></td>';
                                                echo'<td>   <button type="button" v-data="'.$cfek["id"].'" class=" btn btn-danger dokumansil">SİL</button></td>';
                                                echo '</tr>';
                                            }
                                        }
                                        ?>

                                    </table>
                                    <script>
                                        $(".dokumansil").click(function(e){
                                            $.ajax({
                                            url:'ajaxislemler.php?islem=ekcikar',
                                                data:'id='+$(this).attr("v-data"),
                                                type:'POST',
                                                success:function(e)
                                                {
                                                    Swal.fire({
                                                        title: 'Başarılı',
                                                        html: '<h4> Başarıyla doküman silindi.</h4>',
                                                        icon: 'success',
                                                        customClass: 'swal-wide',
                                                        confirmButtonText: 'TAMAM',
                                                    }).then((result) => {

                                                        if (result.isConfirmed) {
                                                            window.location.href='<?php echo $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'];?>';
                                                        } else if (result.isDenied) {
                                                            Swal.fire('Changes are not saved', '', 'info')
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
        <?php
            break;
    case 'sil':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);

        $calisma_formu_bilgii=$db->listele("calisma_formu","*","id=?",array(intval($id)));

        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Çalışma Formu Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Çalışma Formu Silme Alanı</li>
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
                                $calisma_formu_ek_kontrol=$db->listele("calisma_formu_ek","*","form_id=? AND durum=?",array($idd,1));
                                  if(count($calisma_formu_ek_kontrol)>0)
                                    {
                                        foreach($calisma_formu_ek_kontrol as $cform)
                                            {
                                                unlink("calisma_formu_dokuman/".$cform["ek"]);
                                            }
                                        $sonuc111=$db->guncelle("calisma_formu_ek","durum=?",array(0,$idd),"form_id=?");
                                    }
                                $calisma_formu_surec_kontrol=$db->listele("calisma_formu_surec","*","form_id=? AND durum=?",array($idd,1));
                                if(count($calisma_formu_surec_kontrol)>0)
                                {
                                    $sonuc333=$db->guncelle("calisma_formu_surec","durum=?",array(0,$idd),"form_id=?");
                                }
                                $calisma_formu_tedbir_kontrol=$db->listele("calisma_formu_tedbir","*","form_id=? AND durum=?",array($idd,1));
                                if(count($calisma_formu_tedbir_kontrol)>0)
                                {
                                    $sonuc444=$db->guncelle("calisma_formu_tedbir","durum=?",array(0,$idd),"form_id=?");
                                }
                                $calisma_formu_varlik_grubu_kontrol=$db->listele("calisma_formu_varlik_grubu","*","form_id=? AND durum=?",array($idd,1));
                                if(count($calisma_formu_varlik_grubu_kontrol)>0)
                                {
                                    $sonuc555=$db->guncelle("calisma_formu_varlik_grubu","durum=?",array(0,$idd),"form_id=?");
                                }
                                $sonuc222=$db->guncelle("calisma_formu","durum=?",array(0,$idd),"id=?");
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
                                        <?php echo "Çalışma Formunu silmek İstiyor musunuz?";?>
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
                        Çalışma Formu Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">   Çalışma Formu Güncelleme  Alanı</li>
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

                                        if(isset($_GET["id"]) && is_numeric(base64_decode(($_GET["id"]))))
                                        {
                                            $id=coz($_GET["id"]);
                                           $calisma_formu_bilgileri= $db->listele("calisma_formu","*","id=?",array($id));
                                            $denetim_id=$calisma_formu_bilgileri[0]["denetim_id"];





                                            ?>
                                            <form id="calisma_formu_guncelle_form" enctype="multipart/form-data">
                                                <input type="hidden" name="denetim" value="<?php echo $_POST["denetim"];?>">
                                                <input type="hidden" name="denetim_turu" value="<?php echo $calisma_formu_bilgileri[0]["form_turu"];?>">
                                                <?php
                                                if($calisma_formu_bilgileri[0]["form_turu"]==1)
                                                    {
                                                        $calisma_formu_tedbir= $db->listele("calisma_formu_tedbir","*","form_id=? AND durum=?",array($id,1));
                                                        $tedbirler_dizi=array();
                                                        if(count($calisma_formu_tedbir)>0)
                                                        {
                                                            foreach($calisma_formu_tedbir as$cft)
                                                            {
                                                                $tedbirler_dizi[]=$cft["tedbir_id"];
                                                            }
                                                        }
                                                        $calisma_formu_varlik_grubu= $db->listele("calisma_formu_varlik_grubu","*","form_id=? AND durum=?",array($id,1));
                                                        $varlik_gruplari_dizi=array();
                                                        if(count($calisma_formu_varlik_grubu)>0)
                                                        {
                                                            foreach ($calisma_formu_varlik_grubu as $cfvg)
                                                            {
                                                                $varlik_gruplari_dizi[]=$cfvg["varlik_grubu_id"];
                                                            }
                                                        }


                                                        $kayitli_tedbirler=array();
                                                        $kayitli_tedbirler_bilgi=$db->listele("varlik_grubu_tedbir","tedbir_id","denetim_id=? AND durum=? GROUP BY tedbir_id",array($denetim_id,1));
                                                        if(count($kayitli_tedbirler_bilgi)>0)
                                                        {
                                                            foreach($kayitli_tedbirler_bilgi as $tkb22)
                                                            {
                                                                $kayitli_tedbirler[]=$tkb22["tedbir_id"];
                                                            }
                                                        }
                                                        $cvp="";
                                                        $cvp2="";
                                                        $denetim_varlik_anagruplar=$db->listele("denetim_varlik","ana_grup_id","denetim_id=? AND durum=? GROUP BY ana_grup_id",array($denetim_id,1));
                                                        if(count($denetim_varlik_anagruplar)>0)
                                                        {
                                                            $cvp.= '<div class="nav-tabs-custom" style="border:1px solid blue">
                   <ul class="nav nav-tabs">';

                                                            foreach ($denetim_varlik_anagruplar as $ky=>$dv_anagrup)
                                                            {
                                                                $anagrup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($dv_anagrup["ana_grup_id"]));
                                                                $ek="";
                                                                if($ky==0)
                                                                {
                                                                    $ek=' class="active"';
                                                                }
                                                                $cvp.= '   
               <li '.$ek.'><a href="#tab_'.$dv_anagrup["ana_grup_id"].'" data-toggle="tab">'.$anagrup_bilgi[0]["adi"].'</a></li>';
                                                            }
                                                            $cvp.= '</ul><div class="tab-content" style="border:1px solid blue">';
                                                            foreach ($denetim_varlik_anagruplar as $ky2=>$dv_anagrup2)
                                                            {
                                                                $ek2="";
                                                                $anagrup_bilgi2=$db->listele("varlik_ana_grup","*","id=?",array($dv_anagrup2["ana_grup_id"]));
                                                                $denetim_varlik_altgruplar=$db->listele("denetim_varlik","*","denetim_id=? AND durum=? AND ana_grup_id=? ",array($denetim_id,1,$dv_anagrup2["ana_grup_id"]));
                                                                if($ky2==0)
                                                                {
                                                                    $ek2="active";
                                                                }
                                                                if(count($denetim_varlik_altgruplar)>0)
                                                                {
                                                                    $cvp.='<div class="tab-pane '.$ek2.'" id="tab_'.$dv_anagrup2["ana_grup_id"].'">';
                                                                    $cvp.= '<b>'.$anagrup_bilgi2[0]["adi"].'</b>';
                                                                    foreach ($denetim_varlik_altgruplar as $dv_altgrup)
                                                                    {
                                                                        $ek="";
                                                                        if(in_array($dv_altgrup["grup_id"],$varlik_gruplari_dizi))
                                                                        {
                                                                            $ek="checked";
                                                                        }
                                                                        $altgrup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($dv_altgrup["grup_id"]));
                                                                        $cvp.='<div class="form-group">
                  <div class="radio">
                    <label>
                      <input class="grup" type="checkbox" name="gruplar[]" value="'.$dv_altgrup["grup_id"].'" '.$ek.'>
                      '.$altgrup_bilgi[0]["grup_adi"].'
                       </label>
                  </div>
                </div>';
                                                                    }
                                                                    $cvp.='</div>';
                                                                }
                                                            }
                                                            $cvp.= '</div> </div>';
                                                        }

                                                        $sorgu1=$db->prepare("SELECT tedbir_baslik_id FROM tedbirler WHERE id IN(SELECT tedbir_id FROM varlik_grubu_tedbir WHERE durum=? GROUP BY tedbir_id) GROUP BY tedbir_baslik_id");
                                                        $sorgu1->execute(array(1));
                                                        $tedbir_basliklari=$sorgu1->fetchAll(PDO::FETCH_ASSOC);
                                                        if(count($tedbir_basliklari)>0)
                                                        {
                                                            $cvp2.= '<div class="nav-tabs-custom" style="border:1px solid blue">
                                                     <ul class="nav nav-tabs">';
                                                            foreach( $tedbir_basliklari as $ky3=>$tb)
                                                            {
                                                                $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","id=?",array($tb["tedbir_baslik_id"]));
                                                                $ek3="";
                                                                if($ky3==0)
                                                                {
                                                                    $ek3=' class="active"';
                                                                }
                                                                $cvp2.= '   
                                 <li '.$ek3.'><a href="#tab2_'.$tb["tedbir_baslik_id"].'" data-toggle="tab">'.$tedbir_baslik_bilgi[0]["baslik"].'</a></li>';
                                                            }
                                                            $cvp2.='</ul><div class="tab-content" style="border:1px solid blue">';
                                                            foreach ($tedbir_basliklari as $ky4=>$tb2)
                                                            {   $tedbir_baslik_bilgi2=$db->listele("tedbir_baslik","*","id=?",array($tb2["tedbir_baslik_id"]));
                                                                $ek4="";
                                                                if($ky4==0)
                                                                {
                                                                    $ek4="active";
                                                                }
                                                                $tedbirler_bilgi2=$db->listele("tedbirler","*","tedbir_baslik_id=?",array($tb2["tedbir_baslik_id"]));
                                                                if(count($tedbirler_bilgi2)>0)
                                                                {
                                                                    $cvp2.='<div class="tab-pane '.$ek4.'" id="tab2_'.$tb2["tedbir_baslik_id"].'">';
                                                                    $cvp2.= '<b>'.$tedbir_baslik_bilgi2[0]["baslik"].'</b>';
                                                                    foreach($tedbirler_bilgi2 as $tedbirbilgi)
                                                                    {
                                                                        if(in_array($tedbirbilgi["id"],$kayitli_tedbirler))
                                                                        {
                                                                            $ek="";
                                                                            if(in_array($tedbirbilgi["id"],$tedbirler_dizi))
                                                                            {
                                                                                $ek="checked";
                                                                            }

                                                                            $tdbr_bilgi=$db->listele("tedbirler","*","id=?",array($tedbirbilgi["id"]));
                                                                            $cvp2.='<div class="form-group">
                  <div class="radio">
                    <label>
                      <input class="grup" type="checkbox" name="tedbirler[]" value="'.$tdbr_bilgi[0]["id"].'" '.$ek.'>
                      '.$tdbr_bilgi[0]["tedbir_adi"].'
                       </label>
                  </div>
                </div>';
                                                                        }
                                                                    }
                                                                    $cvp2.='</div>';
                                                                }

                                                            }
                                                            $cvp2.= '</div> </div>';
                                                        }
                                                        ?>
                                                        <div class="form-group"><label>Varlık Grubu Seçiniz</label><?php echo $cvp;?></div>
                                                        <div class="form-group"><label>Tedbir Seçiniz</label><?php echo $cvp2;?></div>
                                                        <?php
                                                    }
                                                 if($calisma_formu_bilgileri[0]["form_turu"]==2)
                                                    {
                                                        $calisma_formu_surec= $db->listele("calisma_formu_surec","*","form_id=? AND durum=?",array($id,1));
                                                        $surecler_dizi=array();
                                                        if(count($calisma_formu_surec)>0)
                                                        {
                                                            foreach($calisma_formu_surec as$cfs)
                                                            {
                                                                $surecler_dizi[]=$cfs["surec_id"];
                                                            }
                                                        }
                                                        ?>
                                                        <div class="form-group">
                                                            <label>Süreç Seçiniz</label>
                                                            <div style="border:1px solid blue;padding: 10px;">
                                                                <?php
                                                                $uygulama_sureci_basliklari=$db->listele("denetim_programi_hedef_surec","*","durum=?",array(1));
                                                                if(count($uygulama_sureci_basliklari)>0)
                                                                {
                                                                    foreach($uygulama_sureci_basliklari as $baslik)
                                                                    {
                                                                        $ek="";
                                                                        if(in_array($baslik["id"],$surecler_dizi))
                                                                        {
                                                                            $ek="checked";
                                                                        }
                                                                        echo ' <div class="radio">
                                                    <label>
                                                        <input class="grup" type="checkbox" name="surecler[]" value="'.$baslik["id"].'" '.$ek.'>
                                                        '.$baslik["surec"].'
                                                    </label>
                                                </div>';
                                                                    }
                                                                }
                                                                ?>
                                                            </div>


                                                        </div>
                                                        <?php
                                                    }
                                                ?>




                                                <div class="form-group">
                                                    <label>Oluşturan Denetçi:</label>
                                                    <select name="olusturan" id="olusturan" class="form-control select2">
                                                        <?php
                                                        $denetci_bilgiler=$db->listele("denetci_bilgi","*","durum=?",array(1));
                                                        if(count($denetci_bilgiler)>0)
                                                        {
                                                            foreach ($denetci_bilgiler as $denetci)
                                                            {
                                                                $ek="";
                                                                if($calisma_formu_bilgileri[0]["olusturan_denetci"]==$denetci["id"])
                                                                    {
                                                                        $ek="selected";
                                                                    }
                                                                echo '<option value="'.$denetci["id"].'" '.$ek.'>'.$denetci["isim"].' '.$denetci["soyisim"].'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Oluşturma Tarihi:</label>

                                                    <div class="input-group date">
                                                        <div class="input-group-addon">
                                                            <i class="fa fa-calendar"></i>
                                                        </div>
                                                        <input type="text" class="form-control pull-right datepicker" name="olusturma_tarihi" value="<?php echo tarih_cevir_noktali($calisma_formu_bilgileri[0]["olusturma_tarihi"]);?>">
                                                    </div>
                                                    <!-- /.input group -->
                                                </div>
                                                <div class="form-group">
                                                    <label>Gözden Geçiren Denetçi:</label>
                                                    <select name="gozdengeciren" id="gozdengeciren" class="form-control select2">
                                                        <?php
                                                        $denetci_bilgiler2=$db->listele("denetci_bilgi","*","durum=?",array(1));
                                                        if(count($denetci_bilgiler2)>0)
                                                        {


                                                            foreach ($denetci_bilgiler2 as $denetci2)
                                                            {
                                                                $ek="";
                                                                if($calisma_formu_bilgileri[0]["gozden_geciren_denetci"]==$denetci2["id"])
                                                                {
                                                                    $ek="selected";
                                                                }
                                                                echo '<option value="'.$denetci2["id"].'" '.$ek.'>'.$denetci2["isim"].' '.$denetci2["soyisim"].'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Gözden Geçirme Tarihi:</label>

                                                    <div class="input-group date">
                                                        <div class="input-group-addon">
                                                            <i class="fa fa-calendar"></i>
                                                        </div>
                                                        <input type="text" class="form-control pull-right datepicker" name="gozdengecirme_tarihi" value="<?php echo tarih_cevir_noktali($calisma_formu_bilgileri[0]["gozden_gecirme_tarihi"]);?>">
                                                    </div>
                                                    <!-- /.input group -->
                                                </div>
                                                <div class="row"><div class="col-md-6"> <div class="form-group">
                                                            <label>Başlangıç Tarihi:</label>

                                                            <div class="input-group date">
                                                                <div class="input-group-addon">
                                                                    <i class="fa fa-calendar"></i>
                                                                </div>
                                                                <input type="text" class="form-control pull-right datepicker" name="baslangic_tarihi" value="<?php echo tarih_cevir_noktali($calisma_formu_bilgileri[0]["baslangic_tarihi"]);?>">
                                                            </div>
                                                            <!-- /.input group -->
                                                        </div></div>
                                                    <div class="col-md-6"> <div class="form-group">
                                                            <label>Bitiş Tarihi:</label>

                                                            <div class="input-group date">
                                                                <div class="input-group-addon">
                                                                    <i class="fa fa-calendar"></i>
                                                                </div>
                                                                <input type="text" class="form-control pull-right datepicker" name="bitis_tarihi" value="<?php echo tarih_cevir_noktali($calisma_formu_bilgileri[0]["bitis_tarihi"]);?>">
                                                            </div>
                                                            <!-- /.input group -->
                                                        </div></div>
                                                </div>
                                                <div class="form-group">
                                                    <label>Örneklem Seçimi Hakkında Bilgi</label>
                                                    <textarea class="form-control" rows="3" name="orneklem_hakkinda_bilgi"><?php echo $calisma_formu_bilgileri[0]["orneklem_secimi_hakkinda_bilgi"];?></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label>Referans Çalışma Formları</label>
                                                    <select name="referans_calisma_formlari[]" id="referans_calisma_formlari" class="form-control select2" multiple="multiple">
                                                        <option value="0">YOK</option>
                                                        <?php
                                                        $referanslar=explode(" , ",$calisma_formu_bilgileri[0]["referans_calisma_formlari"]);
                                                        $calisma_formu=$db->listele("calisma_formu","*","durum=?",array(1));
                                                        if(count($calisma_formu)>0)
                                                        {
                                                            echo '<option value="">Seçiniz</option>';
                                                            foreach ($calisma_formu as $form)
                                                            {
                                                                $ek="";
                                                                if(in_array($form["id"],$referanslar))
                                                                    {
                                                                        $ek="selected";
                                                                    }
                                                                echo '<option value="'.$form["id"].'" '.$ek.'>'.$form["form_no"].' - '.tarih_cevir($form["olusturma_tarihi"]).'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Kanıtlar</label>
                                                    <textarea class="form-control" rows="3" name="kanit"><?php echo $calisma_formu_bilgileri[0]["kanitlar"];?></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label>Değerlendirmeler</label>
                                                    <textarea class="form-control" rows="3" name="degerlendirme"><?php echo $calisma_formu_bilgileri[0]["degerlendirmeler"];?></textarea>
                                                </div>
                                                 <input name="form_id" value="<?php echo $id;?>" type="hidden">
                                                <div class="form-group">
                                                    <input type="submit" id="guncelle" class=" btn btn-primary btn-block" name="guncelle" value="GÜNCELLE">
                                                </div>
                                            </form>

                                            <?php
                                        }

                                    ?>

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
                        Çalışma Formu
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">   Çalışma Formu Oluşturma  Alanı</li>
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
                                                       echo '<option value="">Seçiniz</option>';
                                                       foreach ($denetimler as $dentim)
                                                       {
                                                           echo '<option value="'.$dentim["id"].'">'.$dentim["kurum_adi"].' - '.$dentim["denetim_tarihi"].'</option>';
                                                       }
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                           <div class="form-group">
                                               <label>Çalışma Formu için Süreç veya Tedbir Seçimi:</label>
                                               <select name="denetim_turu" id="denetim_turu" class="form-control select2">
                                                   <?php

                                                           echo '<option value=1>Tedbir İçin Çalışma Formu Oluştur</option>';
                                                           echo '<option value=2>Süreç İçin Çalışma Formu Oluştur</option>';

                                                   ?>
                                               </select>
                                           </div>
                                           <div class="form-group">
                                               <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="SEÇİNİZ">
                                           </div>
                                       </form>


                                </div>
                                <div class="col-md-9">
                                    <?php
                                    if(isset($_POST["sec"]))
                                    {
                                        if(isset($_POST["denetim"]) && !empty($_POST["denetim"]) && isset($_POST["denetim_turu"]))
                                        {
                                    ?>
                                        <form id="calisma_formu_form" enctype="multipart/form-data">
                                            <input type="hidden" name="denetim" value="<?php echo $_POST["denetim"];?>">
                                            <input type="hidden" name="denetim_turu" value="<?php echo $_POST["denetim_turu"];?>">
                                            <?php
                                            if($_POST["denetim_turu"]==1)
                                            {
                                                $kayitli_tedbirler=array();
                                                $kayitli_tedbirler_bilgi=$db->listele("varlik_grubu_tedbir","tedbir_id","denetim_id=? AND durum=? GROUP BY tedbir_id",array($_POST["denetim"],1));
                                                if(count($kayitli_tedbirler_bilgi)>0)
                                                {
                                                    foreach($kayitli_tedbirler_bilgi as $tkb22)
                                                    {
                                                        $kayitli_tedbirler[]=$tkb22["tedbir_id"];
                                                    }
                                                }
                                                $cvp="";
                                                $cvp2="";
                                                $denetim_varlik_anagruplar=$db->listele("denetim_varlik","ana_grup_id","denetim_id=? AND durum=? GROUP BY ana_grup_id",array($_POST["denetim"],1));
                                                if(count($denetim_varlik_anagruplar)>0)
                                                {
                                                    $cvp.= '<div class="nav-tabs-custom" style="border:1px solid blue">
                   <ul class="nav nav-tabs">';

                                                    foreach ($denetim_varlik_anagruplar as $ky=>$dv_anagrup)
                                                    {
                                                        $anagrup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($dv_anagrup["ana_grup_id"]));
                                                        $ek="";
                                                        if($ky==0)
                                                        {
                                                            $ek=' class="active"';
                                                        }
                                                        $cvp.= '   
               <li '.$ek.'><a href="#tab_'.$dv_anagrup["ana_grup_id"].'" data-toggle="tab">'.$anagrup_bilgi[0]["adi"].'</a></li>';
                                                    }
                                                    $cvp.= '</ul><div class="tab-content" style="border:1px solid blue">';
                                                    foreach ($denetim_varlik_anagruplar as $ky2=>$dv_anagrup2)
                                                    {
                                                        $ek2="";
                                                        $anagrup_bilgi2=$db->listele("varlik_ana_grup","*","id=?",array($dv_anagrup2["ana_grup_id"]));
                                                        $denetim_varlik_altgruplar=$db->listele("denetim_varlik","*","denetim_id=? AND durum=? AND ana_grup_id=? ",array($_POST["denetim"],1,$dv_anagrup2["ana_grup_id"]));
                                                        if($ky2==0)
                                                        {
                                                            $ek2="active";
                                                        }
                                                        if(count($denetim_varlik_altgruplar)>0)
                                                        {
                                                            $cvp.='<div class="tab-pane '.$ek2.'" id="tab_'.$dv_anagrup2["ana_grup_id"].'">';
                                                            $cvp.= '<b>'.$anagrup_bilgi2[0]["adi"].'</b>';
                                                            foreach ($denetim_varlik_altgruplar as $dv_altgrup)
                                                            {
                                                                $altgrup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($dv_altgrup["grup_id"]));
                                                                $cvp.='<div class="form-group">
                  <div class="radio">
                    <label>
                      <input class="grup" type="checkbox" name="gruplar[]" value="'.$dv_altgrup["grup_id"].'">
                      '.$altgrup_bilgi[0]["grup_adi"].'
                       </label>
                  </div>
                </div>';
                                                            }
                                                            $cvp.='</div>';
                                                        }
                                                    }
                                                    $cvp.= '</div> </div>';
                                                }

                                                $sorgu1=$db->prepare("SELECT tedbir_baslik_id FROM tedbirler WHERE id IN(SELECT tedbir_id FROM varlik_grubu_tedbir WHERE durum=? GROUP BY tedbir_id) GROUP BY tedbir_baslik_id");
                                                $sorgu1->execute(array(1));
                                                $tedbir_basliklari=$sorgu1->fetchAll(PDO::FETCH_ASSOC);
                                                if(count($tedbir_basliklari)>0)
                                                {
                                                    $cvp2.= '<div class="nav-tabs-custom" style="border:1px solid blue">
                                                     <ul class="nav nav-tabs">';
                                                    foreach( $tedbir_basliklari as $ky3=>$tb)
                                                    {
                                                        $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","id=?",array($tb["tedbir_baslik_id"]));
                                                        $ek3="";
                                                        if($ky3==0)
                                                        {
                                                            $ek3=' class="active"';
                                                        }
                                                        $cvp2.= '   
                                 <li '.$ek3.'><a href="#tab2_'.$tb["tedbir_baslik_id"].'" data-toggle="tab">'.$tedbir_baslik_bilgi[0]["baslik"].'</a></li>';
                                                    }
                                                    $cvp2.='</ul><div class="tab-content" style="border:1px solid blue">';
                                                    foreach ($tedbir_basliklari as $ky4=>$tb2)
                                                    {   $tedbir_baslik_bilgi2=$db->listele("tedbir_baslik","*","id=?",array($tb2["tedbir_baslik_id"]));
                                                        $ek4="";
                                                        if($ky4==0)
                                                        {
                                                            $ek4="active";
                                                        }
                                                        $tedbirler_bilgi2=$db->listele("tedbirler","*","tedbir_baslik_id=?",array($tb2["tedbir_baslik_id"]));
                                                        if(count($tedbirler_bilgi2)>0)
                                                        {
                                                            $cvp2.='<div class="tab-pane '.$ek4.'" id="tab2_'.$tb2["tedbir_baslik_id"].'">';
                                                            $cvp2.= '<b>'.$tedbir_baslik_bilgi2[0]["baslik"].'</b>';
                                                            foreach($tedbirler_bilgi2 as $tedbirbilgi)
                                                            {
                                                                if(in_array($tedbirbilgi["id"],$kayitli_tedbirler))
                                                                {
                                                                    $tdbr_bilgi=$db->listele("tedbirler","*","id=?",array($tedbirbilgi["id"]));
                                                                    $cvp2.='<div class="form-group">
                  <div class="radio">
                    <label>
                      <input class="grup" type="checkbox" name="tedbirler[]" value="'.$tdbr_bilgi[0]["id"].'">
                      '.$tdbr_bilgi[0]["tedbir_adi"].'
                       </label>
                  </div>
                </div>';
                                                                }
                                                            }
                                                            $cvp2.='</div>';
                                                        }

                                                    }
                                                    $cvp2.= '</div> </div>';
                                                }
                                                ?>
                                                <div class="form-group"><label>Varlık Grubu Seçiniz</label><?php echo $cvp;?></div>
                                                <div class="form-group"><label>Tedbir Seçiniz</label><?php echo $cvp2;?></div>
                                                    <?php
                                            }
                                          if($_POST["denetim_turu"]==2)
                                            {
                                                ?>
                                                <div class="form-group">
                                                    <label>Süreç Seçiniz</label>
                                                    <div style="border:1px solid blue;padding: 10px;">
                                                        <?php
                                                        $uygulama_sureci_basliklari=$db->listele("denetim_programi_hedef_surec","*","durum=?",array(1));
                                                        if(count($uygulama_sureci_basliklari)>0)
                                                        {
                                                            foreach($uygulama_sureci_basliklari as $baslik)
                                                            {
                                                                echo ' <div class="radio">
                                                    <label>
                                                        <input class="grup" type="checkbox" name="surecler[]" value="'.$baslik["id"].'">
                                                        '.$baslik["surec"].'
                                                    </label>
                                                </div>';
                                                            }
                                                        }
                                                        ?>
                                                    </div>


                                                </div>
                                                <?php
                                            }

                                            ?>





                                            <div class="form-group">
                                                <label>Oluşturan Denetçi:</label>
                                                <select name="olusturan" id="olusturan" class="form-control select2">
                                                    <?php
                                                    $denetci_bilgiler=$db->listele("denetci_bilgi","*","durum=?",array(1));
                                                    if(count($denetci_bilgiler)>0)
                                                    {
                                                        foreach ($denetci_bilgiler as $denetci)
                                                        {
                                                            echo '<option value="'.$denetci["id"].'">'.$denetci["isim"].' '.$denetci["soyisim"].'</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Oluşturma Tarihi:</label>

                                                <div class="input-group date">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                    <input type="text" class="form-control pull-right datepicker" name="olusturma_tarihi">
                                                </div>
                                                <!-- /.input group -->
                                            </div>
                                            <div class="form-group">
                                                <label>Gözden Geçiren Denetçi:</label>
                                                <select name="gozdengeciren" id="gozdengeciren" class="form-control select2">
                                                    <?php
                                                    $denetci_bilgiler2=$db->listele("denetci_bilgi","*","durum=?",array(1));
                                                    if(count($denetci_bilgiler2)>0)
                                                    {
                                                        foreach ($denetci_bilgiler2 as $denetci2)
                                                        {
                                                            echo '<option value="'.$denetci2["id"].'">'.$denetci2["isim"].' '.$denetci2["soyisim"].'</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Gözden Geçirme Tarihi:</label>

                                                <div class="input-group date">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                    <input type="text" class="form-control pull-right datepicker" name="gozdengecirme_tarihi">
                                                </div>
                                                <!-- /.input group -->
                                            </div>
                                            <div class="row"><div class="col-md-6"> <div class="form-group">
                                                        <label>Başlangıç Tarihi:</label>

                                                        <div class="input-group date">
                                                            <div class="input-group-addon">
                                                                <i class="fa fa-calendar"></i>
                                                            </div>
                                                            <input type="text" class="form-control pull-right datepicker" name="baslangic_tarihi">
                                                        </div>
                                                        <!-- /.input group -->
                                                    </div></div>
                                                <div class="col-md-6"> <div class="form-group">
                                                        <label>Bitiş Tarihi:</label>

                                                        <div class="input-group date">
                                                            <div class="input-group-addon">
                                                                <i class="fa fa-calendar"></i>
                                                            </div>
                                                            <input type="text" class="form-control pull-right datepicker" name="bitis_tarihi">
                                                        </div>
                                                        <!-- /.input group -->
                                                    </div></div>
                                            </div>
                                            <div class="form-group">
                                                <label>Örneklem Seçimi Hakkında Bilgi</label>
                                                <textarea class="form-control" rows="3" name="orneklem_hakkinda_bilgi"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Referans Çalışma Formları</label>
                                                <select name="referans_calisma_formlari[]" id="referans_calisma_formlari" class="form-control select2" multiple="multiple">
                                                    <option value="0">YOK</option>
                                                    <?php
                                                    $calisma_formu=$db->listele("calisma_formu","*","durum=?",array(1));
                                                    if(count($calisma_formu)>0)
                                                    {
                                                        echo '<option value="">Seçiniz</option>';
                                                        foreach ($calisma_formu as $form)
                                                        {
                                                            echo '<option value="'.$form["id"].'">'.$form["form_no"].' - '.tarih_cevir($form["olusturma_tarihi"]).'</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Kanıtlar</label>
                                                <textarea class="form-control" rows="3" name="kanit"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Değerlendirmeler</label>
                                                <textarea class="form-control" rows="3" name="degerlendirme"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Ekler</label>
                                                <input type="file" class="form-control" name="ekler[]" multiple>
                                            </div>


                                            <div class="form-group">
                                                <input type="submit" id="kaydet" class=" btn btn-primary btn-block" name="kaydet" value="KAYDET">
                                            </div>
                                        </form>

                                    <?php
                                        }
                                    }
                                    ?>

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
                                    <th>Form No</th>
                                    <th>Oluşturan Denetçi</th>
                                    <th>Oluşturma tarihi</th>
                                    <th>Gözden Geçiren Denetçi</th>
                                    <th>Gözden Geçirme Tarihi</th>
                                    <th>Başlangıç Tarihi</th>
                                    <th>Bitiş Tarihi</th>
                                    <th>Örneklem Bilgisi</th>
                                    <th>Kanıtlar</th>
                                    <th>Değerlendirme</th>
                                    <th>Güncelle</th>
                                    <th>Sil</th>
                                    <th>Ek İşlemleri</th>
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
                url: "fetch_data.php?islem=calisma_formu",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'form_no'},
                    {data: 'denetci_ismi'},
                    {data: 'olusturma_tarihi'},
                    {data: 'gozdengeciren_ismi'},
                    {data: 'gozden_gecirme_tarihi'},
                    {data: 'baslangic_tarihi'},
                    {data: 'bitis_tarihi'},
                    {data: 'orneklem_secimi_hakkinda_bilgi'},
                    {data: 'kanitlar'},
                    {data: 'degerlendirmeler'}


                ],


            "columnDefs":
                [


                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-info btn-sm"> Güncelle</a>`;

                            return html;
                        }, targets: 11
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 12
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=ek&id=${idd}" class="btn btn-danger btn-sm"> Ek İşlemleri</a>`;

                            return html;
                        }, targets: 13
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });

    });




</script>
<script>
    $("#calisma_formu_form").submit(function(e)
    {
        e.preventDefault();
        $.ajax({
            url:'ajaxislemler.php?islem=calisma_formu_kaydet',
            type:'POST',
            data: new FormData(this), // Form ile gelen verilerimiz
            contentType: false,
            processData: false,
            success:function(e){
                if(e.trim()=="1")
                {
                    Swal.fire({
                        icon:'Success',
                        title:'Başarılı',
                        html:'<p>BAşarıyla oluşturuludu</p>',
                    }).then(function(){
                        window.location.href='calisma_formu.php';
                    });
                }
                else
                {
                    Swal.fire({
                        icon:'Warning',
                        title:'Uyarı',
                        html:'<p>'+e+'</p>',
                    });
                }
            }
        });
    });
    $("#calisma_formu_guncelle_form").submit(function(e){
        e.preventDefault();
        $.ajax({
            url:'ajaxislemler.php?islem=calisma_formu_guncelle',
            type:'POST',
            data: new FormData(this), // Form ile gelen verilerimiz
            contentType: false,
            processData: false,
            success:function(e){
                if(e.trim()=="1")
                {
                    Swal.fire({
                        icon:'Success',
                        title:'Başarılı',
                        html:'<p>BAşarıyla güncellendi</p>',
                    }).then(function(){
                        window.location.href='calisma_formu.php';
                    })
                }
                else
                {
                    Swal.fire({
                        icon:'Warning',
                        title:'Uyarı',
                        html:'<p>'+e+'</p>',
                    });
                }
            }
        });
    });


</script>