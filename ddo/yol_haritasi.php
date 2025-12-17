<?php
require_once 'head.php';
require_once 'menu.php';
?>

<div class="content-wrapper">
    <div class="row">

        <?php
        if(isset($_GET["islem"]))
        {
            switch ($_GET["islem"])
            {
                case 'guncelle':
                    if(isset($_GET["id"]) && is_numeric($_GET["id"]))
                    {
                        $degerler=$db->listele("paket_hedef","*","id=?",array($_GET["id"]));
                        if(count($degerler)>0)
                        {
                            $denetim_id_eski=$degerler[0]["denetim_id"];
                            $paket_id_eski=$degerler[0]["paket_id"];
                            $ay_eski=$degerler[0]["ay"];
                            $hedef_eski=$degerler[0]["hedef"];
                            ?>
                            <div class="col-md-12">
                                <section class="content-header">
                                    <h3>
                                        Rehber Uygulama Yol Haritası Güncelleme
                                    </h3>
                                    <ol class="breadcrumb">
                                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                                        <li class="active">  Rehber Uygulama Yol Haritası Güncelleme İşlemleri</li>
                                    </ol>
                                </section>
                                <section class="content">
                                    <div class="box">
                                        <!-- /.box-header -->
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-12">

                                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                                        <div class="form-group">
                                                            <label>Denetim Seçiniz</label>
                                                            <select class="form-control select2" name="denetim">
                                                                <?php
                                                                $denetimler=$db->listele("denetim","*","durum=?",array(1));
                                                                if(count($denetimler)>0)
                                                                {
                                                                    foreach ($denetimler as $denetim)
                                                                    {
                                                                        $ek="";
                                                                        if($denetim_id_eski==$denetim["id"])
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                        echo '<option value="'.$denetim["id"].'" '.$ek.'>'.tarih_cevir($denetim["denetim_tarihi"]).'  '.$denetim["kurum_adi"].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>İş Paketi Seçiniz</label>
                                                            <select class="form-control select2" name="is_paketi">
                                                                <?php
                                                                $is_paketleri=$db->listele("is_paketleri","*","durum=?",array(1));
                                                                if(count($is_paketleri)>0)
                                                                {
                                                                    foreach ($is_paketleri as $is_paketi)
                                                                    {
                                                                        $ek="";
                                                                        if($is_paketi["id"]==$paket_id_eski)
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                        echo '<option value="'.$is_paketi["id"].'" '.$ek.'>'.$is_paketi["paket_no"].' - '.$is_paketi["paket_adi"].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>İş Paket Süresi:</label>
                                                            <select class="form-control select2" name="is_paketi_sure">
                                                                <?php
                                                                $is_paket_sureleri=array();
                                                                for($i=3;$i<=24;$i=$i+3)
                                                                {
                                                                    $is_paket_sureleri[]=$i.'.Ay';
                                                                }

                                                                if(count($is_paket_sureleri)>0)
                                                                {
                                                                    foreach ($is_paket_sureleri as $is_paket_sure)
                                                                    {
                                                                        $ek="";
                                                                        if($is_paket_sure==$ay_eski)
                                                                            {
                                                                                $ek="selected";
                                                                            }
                                                                        echo '<option value="'.$is_paket_sure.'" '.$ek.'>'.$is_paket_sure.'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                            <div class="form-group">
                                                                <label> İş Paketi Hedefleri</label>
                                                                <input type="text" name="hedef" class="form-control" value="<?php echo $hedef_eski;?>">
                                                            </div>


                                                        <div class="form-group">
                                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="guncelle" value="GÜNCELLE">
                                                        </div>
                                                    </form>
                                                    <?php
                                                    if(isset($_POST["guncelle"]))
                                                    {
                                                        if(!empty($_POST["denetim"]) && !empty($_POST["is_paketi"]) && !empty($_POST["is_paketi_sure"])  && !empty($_POST["hedef"]) )
                                                        {
                                                            $deg_id=deg_bilgi_getir($db);
                                                            $hedef=guvenlik($_POST["hedef"]);
                                                                if(!empty($hedef))
                                                                {
                                                                    $paket_hedef_kontrol=$db->listele("paket_hedef","*","paket_id=? AND denetim_id=? AND ay=? AND hedef=? AND durum=? AND id<>?",array($_POST["is_paketi"],$_POST["denetim"],$_POST["is_paketi_sure"],$hedef,1,$_GET["id"]));
                                                                    if(count($paket_hedef_kontrol)>0)
                                                                    {
                                                                        sweet_mesaj("UYARI","warning","Hedef kayıtlıdır.","");
                                                                    }
                                                                    else
                                                                    {
                                                                        $db->guncelle("paket_hedef","paket_id=?,denetim_id=?,ay=?,hedef=?,deg_bilgi=?",array($_POST["is_paketi"],$_POST["denetim"],$_POST["is_paketi_sure"],$hedef,$deg_id,$_GET["id"]),"id=?");
                                                                        sweet_mesaj("BAAŞRILı","success","Başarıyla hedef güncellendi.",$_SERVER['PHP_SELF']);
                                                                    }
                                                                }

                                                        }
                                                        else
                                                        {
                                                            sweet_mesaj("UYARI","warning","Tüm alanları doldurunuz","");
                                                        }
                                                    }
                                                    ?>


                                                </div>
                                                <div class="col-md-12">


                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </section>


                            </div>
                            <?php
                        }

                    }

                    break;
                case 'sil':
                    if(isset($_GET["id"]) && is_numeric($_GET["id"]))
                    {
                        $degerler=$db->listele("paket_hedef","*","id=?",array($_GET["id"]));
                        if(count($degerler)>0)
                        {
                            $denetim_bilgi=$db->listele("denetim","*","id=?",array($degerler[0]["denetim_id"]));
                            $ispaketi_bilgi=$db->listele("is_paketleri","*","id=?",array($degerler[0]["paket_id"]));
                            $paket_no_eski=$ispaketi_bilgi[0]["paket_no"];
                            $paket_adi_eski=$ispaketi_bilgi[0]["paket_adi"];



                        }


                        ?>
                        <div class="col-md-12">
                            <section class="content-header">
                                <h3>
                                    Rehber Uygulama Yol Haritası Hedef Silme
                                </h3>
                                <ol class="breadcrumb">
                                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                                    <li class="active">  Rehber Uygulama Yol Haritası Hedef Silme İşlemleri</li>
                                </ol>
                            </section>
                            <section class="content">
                                <div class="box">
                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col-md-12">

                                                <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                                    <div class="info-box">
                                                        <span class="info-box-icon bg-aqua"><i class="fa fa-close"></i></span>

                                                        <div class="info-box-content">
                                                            <span class=""><?php echo $denetim_bilgi[0]["denetim_tarihi"].' tarihli denetim için hazırlanan rehber yol haritasında bulunan '.$paket_no_eski;?> Numaralı <?php echo $paket_adi_eski;?> isimli iş paketinin  <b><?php echo  $degerler[0]["ay"];?> </b> hedefi olan  <b> <?php echo  $degerler[0]["hedef"];?> </b> hedefini silmek istiyor musunuz?</span>
                                                            <p><input type="submit" id="sil_btn" class="btn btn-danger" value="SİL" name="sil_btn">
                                                            <button type="button" id="silme_btn" onclick="window.location.href='<?php echo $_SERVER["PHP_SELF"];?>'" class="btn btn-success">SİLME</button></p>
                                                        </div>
                                                        <!-- /.info-box-content -->
                                                    </div>

                                                </form>
                                                <?php
                                                if(isset($_POST["sil_btn"]))
                                                {
                                                  $db->guncelle("paket_hedef","durum=?",array(0,$_GET["id"]),"id=?");
                                                  sweet_mesaj("BAŞARILI","success","Başarıyla silindi",$_SERVER['PHP_SELF']);
                                                }

                                                ?>


                                            </div>
                                            <div class="col-md-12">


                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </section>


                        </div>
                        <?php
                    }

                    break;
            }
        }
        else
        {
            ?>
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Rehber Uygulama Yol Haritası Oluşturma
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Rehber Uygulama Yol Haritası Oluşturma İşlemleri</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">

                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                        <div class="form-group">
                                            <label>Denetim Seçiniz</label>
                                            <select class="form-control select2" name="denetim">
                                                <?php
                                                $denetimler=$db->listele("denetim","*","durum=?",array(1));
                                                if(count($denetimler)>0)
                                                {
                                                    foreach ($denetimler as $denetim)
                                                    {
                                                        echo '<option value="'.$denetim["id"].'">'.tarih_cevir($denetim["denetim_tarihi"]).'  '.$denetim["kurum_adi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>İş Paketi Seçiniz</label>
                                           <select class="form-control select2" name="is_paketi">
                                               <?php
                                               $is_paketleri=$db->listele("is_paketleri","*","durum=?",array(1));
                                              if(count($is_paketleri)>0)
                                               {
                                                   foreach ($is_paketleri as $is_paketi)
                                                   {
                                                       echo '<option value="'.$is_paketi["id"].'">'.$is_paketi["paket_no"].' - '.$is_paketi["paket_adi"].'</option>';
                                                   }
                                               }
                                               ?>
                                           </select>
                                        </div>
                                        <div class="form-group">
                                            <label>İş Paket Süresi:</label>
                                            <select class="form-control select2" name="is_paketi_sure">
                                                <?php
                                                $is_paket_sureleri=array();
                                                for($i=3;$i<=24;$i=$i+3)
                                                {
                                                    $is_paket_sureleri[]=$i.'.Ay';
                                                }

                                                if(count($is_paket_sureleri)>0)
                                                {
                                                    foreach ($is_paket_sureleri as $is_paket_sure)
                                                    {
                                                        echo '<option value="'.$is_paket_sure.'">'.$is_paket_sure.'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <?php
                                        for($j=0;$j<10;$j++)
                                        {
                                            ?>
                                            <div class="form-group">
                                                <label><span class="badge badge-info"><?php echo ($j+1);?></span> İş Paketi Hedefleri</label>
                                                <input type="text" name="hedef[]" class="form-control">
                                            </div>
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="kaydet" value="Kaydet">
                                        </div>
                                    </form>
                                    <?php
                                    if(isset($_POST["kaydet"]))
                                    {
                                        $bso=0;
                                    foreach($_POST["hedef"] as $hedef)
                                    {
                                        if(empty($hedef))
                                        {
                                            $bso++;
                                        }
                                    }

                                        if(!empty($_POST["denetim"]) && !empty($_POST["is_paketi"]) && !empty($_POST["is_paketi_sure"])  && $bso<10 )
                                        {
                                            $kayit_id=kayit_bilgi_getir($db);
                                            $basarili=array();
                                            $uyarilarr=array();
                                            foreach($_POST["hedef"] as $hedef)
                                            {
                                                if(!empty($hedef))
                                                {
                                                    $paket_hedef_kontrol=$db->listele("paket_hedef","*","paket_id=? AND denetim_id=? AND ay=? AND hedef=? AND durum=?",array($_POST["is_paketi"],$_POST["denetim"],$_POST["is_paketi_sure"],guvenlik($hedef),1));
                                                    if(count($paket_hedef_kontrol)>0)
                                                    {
                                                        $uyarilarr[]=guvenlik($hedef);
                                                    }
                                                    else
                                                    {
                                                        $basarili[]=$db->ekle("paket_hedef","paket_id,denetim_id,ay,hedef,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["is_paketi"],$_POST["denetim"],$_POST["is_paketi_sure"],guvenlik($hedef),1,$kayit_id));

                                                    }
                                                }
                                            }
                                            if(count($basarili)>0)
                                            {
                                                sweet_mesaj("BAŞARILI","success","Başarıyla kayıt gerçekleşti",$_SERVER['PHP_SELF']);
                                            }
                                            if(count($uyarilarr)>0)
                                            {
                                                $uyari_msj="";
                                                foreach($uyarilarr as $uyari)
                                                {
                                                    $uyari_msj.='<p><b>'.$uyari.'</b> Hedefi  iş paketi için kayıt edilmiştir.</p>';

                                                }
                                                sweet_mesaj("UYARI","warning",$uyari_msj,"");
                                            }


                                        }
                                        else
                                        {
                                            sweet_mesaj("UYARI","warning","En az bir hedef doldurunuz","");
                                        }
                                    }
                                    ?>


                                </div>
                                <div class="col-md-12">


                                </div>
                            </div>

                        </div>

                    </div>

                </section>


            </div>
        <?php
        }
        ?>

        <div class="col-md-12">
            <div class="box">
                <div class="box-body">
                    <table class="table table-bordered table-striped datatables">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Denetlenen Kurum Adı</th>
                            <th>Denetim Tarihi</th>
                            <th>Paket No</th>
                            <th>Paket Adı</th>
                            <th>Dönem</th>
                            <th>Hedef</th>
                            <th>Güncelle</th>
                            <th>Sil</th>
                        </tr>
                        </thead>


                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /.content -->
</div>
<script>



    $(document).ready(function() {
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=yol_haritasi",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'paket_no'},
                    {data: 'paket_adi'},
                    {data: 'ay'},
                    {data: 'hedef'}


                ],
            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var id = row.id;
                            var html = ` <a href="<?php echo $_SERVER['PHP_SELF'];?>?islem=guncelle&id=${id}" class="btn btn-success">Güncelle</a>`;
                            return html;
                        }, targets: 7
                    },
                    {
                        render: function (data, type, row) {
                            var id = row.id;
                            var html = ` <a href="<?php echo $_SERVER['PHP_SELF'];?>?islem=sil&id=${id}" class="btn btn-warning">Sil</a>`;
                            return html;
                        }, targets: 8
                    }


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });



</script>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>

