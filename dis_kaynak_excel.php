<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Dış Kaynaklı Doküman
        </h1>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);


        if(isset($_POST["guncelle"]))
        {
            $birim=$_POST["birim"];


            if(!empty($_POST["dokuman"]))
            {
                $dokuman_bilgi=guvenlik($_POST["dokuman"]);
                $izleme_bilgi=guvenlik($_POST["izleme"]);
                $guncelleme_bilgi=guvenlik($_POST["guncelleme"]);
                $gereksinim_bilgi=guvenlik($_POST["gereksinim"]);

                $kontrol=$db->listele("dis_kaynak","*","dokuman=? AND durum=? AND birim_id=? AND id<>?",array($dokuman_bilgi,1,$_SESSION["kullanici_bilgi"]["kul_birim_id"],$id));
                if(count($kontrol)>0)
                {
                    warning_alert("Kaynak kayıtlıdır");
                }
                else
                {
                    $dt=date("Y-m-d H:i:s");
                    $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($dt,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["kul_id"]));
                    $deg_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($dt,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["kul_id"]));

                    $snc=$db->guncelle("dis_kaynak","dokuman=?,izleme_metodu=?,bolum_id=?,guncelleme_tarihi=?,gereksinimi_karsilama_durumu=?,deg_bilgi=?",
                        array($dokuman_bilgi,$izleme_bilgi,$birim,$guncelleme_bilgi,$gereksinim_bilgi,$deg_bilgi[0]["id"],$id),"id=?");
                    if($snc)
                    {
                        success_alert("Başarılı bir şekilde güncellendi");
                    }
                    else
                    {
                        red_alert("Hata!");
                    }


                }
            }
            else
            {
                warning_alert("Dokuman alanını doldurunuz");
            }


        }


        $dis_kaynak_dizi=$db->listele("dis_kaynak","*","id=?",array($id));
        if(count($dis_kaynak_dizi)>0)
        {

            $birim_idd=$dis_kaynak_dizi[0]["bolum_id"];
            $dokuman_g=$dis_kaynak_dizi[0]["dokuman"];
            $izleme_metodu_g=$dis_kaynak_dizi[0]["izleme_metodu"];
            $guncelleme_tarihi_g=$dis_kaynak_dizi[0]["guncelleme_tarihi"];
            $gereksinimi_karsilama_durumu_g=$dis_kaynak_dizi[0]["gereksinimi_karsilama_durumu"];
        }



        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Varlık Envanteri Güncelleme Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">


                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                        <div class="row" style="font-size: 16px;">
                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <label>Birim Seçiniz</label>
                                <select class="form-control select2" id="birim" style="width: 100%;" name="birim">

                                    <?php
                                    $birim_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                    if(count($birim_kontrol)>0)
                                    {
                                        foreach($birim_kontrol as $d)
                                        {
                                            $ek="";
                                            if($birim_idd==$d["id"])
                                            {
                                                $ek="selected";
                                            }
                                            echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].'</option>';


                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Lütfen Birim Ekleyiniz");
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row" style="border:1px solid black;padding:10px;margin:10px;">
                            <div class="col-md-3" >
                                <label>Dış Kaynaklı Doküman:</label>
                                <input type="text" name="dokuman" class="form-control" style="width: 100%;" value="<?php echo $dokuman_g;?>">
                            </div>
                            <div class="col-md-3" >
                                <label>İzleme Metodu</label>
                                <textarea name="izleme" class="form-control" rows="2" style="width: 100%;"><?php echo $izleme_metodu_g;?></textarea>
                            </div>
                            <div class="col-md-3" >
                                <label>Güncelleme Tarihleri</label>
                                <input type="text" name="guncelleme" class="form-control tags_inpt" style="width: 100%;" value="<?php echo $guncelleme_tarihi_g;?>">
                                <span style="font-size: 12px;color:red;">Her tarih sonrası Enter a basınız </span>


                            </div>
                            <div class="col-md-3" >
                                <label>Gereksinimi Karşılama Durumu</label>
                                <textarea name="gereksinim" class="form-control" rows="2" style="width: 100%;"><?php echo $gereksinimi_karsilama_durumu_g;?></textarea>
                            </div>
                        </div>

                        <input type="submit" name="guncelle" value="GÜNCELLE" class="btn btn-success btn-block">
                    </form>
                    <div class="callout callout-info sonuc hidden">
                    </div>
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
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Dış Kaynaklı Doküman Yükleme Alanı</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">

                    <?php

                    if(isset($_POST["kaydet"]))
                    {
                        if(isset($_FILES["dosya"]["name"]) && !yasakli_kontrol($_FILES["dosya"]["name"]))
                        {
                            $uzantilar_kabul=array("xls","xlsx");
                            $boyut=$_FILES["dosya"]["size"];
                            $file_name_array=explode(".",$_FILES["dosya"]["name"]);
                            $uzanti=end($file_name_array);
                            $uyarilar="";
                            if(in_array($uzanti,$uzantilar_kabul))
                            {
                                $dosyalar=glob("excel_dosya\*.*");


                                do{
                                    $prefix="excel_dosya/";
                                    $bugun=Date("Y-m-dTH-i-s");
                                    $fulldosya=  $prefix.$bugun.".".$uzanti;
                                }
                                while(in_array($fulldosya,$dosyalar));

                                $prefix="excel_dosya/";
                                $fulldosya=  $prefix.basename($bugun.".".$uzanti);
                                if(move_uploaded_file($_FILES["dosya"]["tmp_name"],$fulldosya)>0)
                                {
                                    require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                                    if ( $xlsx = SimpleXLSX::parse($fulldosya))
                                    {
                                        $sheets=$xlsx->sheetNames();

                                        $dim = $xlsx->dimension(0);
                                        $num_cols = $dim[0];//tablo başlığı sütunlar
                                        $num_rows = $dim[1];//satırlar
                                        $datas=$xlsx->rows(0);

                                        for($row_count=1;$row_count<$num_rows;$row_count++)
                                        {

                                            $ilgilibirim=trim($datas[$row_count][3]);

                                            if(!empty($ilgilibirim))
                                            {
                                                $ilgilibirimler= explode(",",$ilgilibirim);
                                                foreach($ilgilibirimler as $ib)
                                                {
                                                    if(!empty(trim($ib)))
                                                    {
                                                        $birim_kontrol=$db->listele("birim","*","adi= ? AND durum=?",array(trim($ib),1));
                                                        if(count($birim_kontrol)==0)
                                                        {
                                                            $db->ekle("birim","adi,ust_birim_id,durum,kayit_id","?,?,?,?",array(trim($ib),1,1,1));
                                                        }
                                                    }
                                                }


                                            }

                                        }
                                        for($row_count=1;$row_count<$num_rows;$row_count++)
                                        {
                                            $dosya_adi=trim($datas[$row_count][1]);
                                            $izleme_metodu=trim($datas[$row_count][2]);

                                            $yur_tarih=trim($datas[$row_count][4]);
                                            $rev_tarih=(string)trim($datas[$row_count][5]);
                                            if(!empty($dosya_adi))
                                            {
                                                $ilgili_birim=trim($datas[$row_count][3]);
                                                if(!empty($ilgili_birim))
                                                {
                                                    $ilgili_birimler=explode(",",$ilgili_birim);
                                                    foreach($ilgili_birimler as $ib)
                                                    {
                                                        if(!empty(trim($ib)))
                                                        {
                                                            $birim_kontrol=$db->listele("birim","*","adi=? AND durum=?",array(trim($ib),1));
                                                            $dis_kaynak_kontrol=$db->listele("dis_kaynak","*","dokuman=? AND durum=?",array($dosya_adi,1));
                                                            if(count($dis_kaynak_kontrol)==0)
                                                            {
                                                                $db->ekle("dis_kaynak","dokuman,izleme_metodu,bolum_id,guncelleme_tarihi,durum,kayit_bilgi,donem_id","?,?,?,?,?,?,?",array($dosya_adi,$izleme_metodu,$birim_kontrol[0]["id"],$rev_tarih,1,1,$_SESSION["kullanici_bilgi"]["donem_id"]));
                                                            }
                                                            else
                                                            {
                                                                $uyarilar.='<p>Dış kaynak kayıtlıdır.</p>';
                                                            }
                                                        }

                                                    }
                                                }
                                                else
                                                {
                                                    $birim_kontrol=$db->listele("birim","*","adi=? AND durum=?",array(trim($ib),1));
                                                    $dis_kaynak_kontrol=$db->listele("dis_kaynak","*","dokuman=? AND durum=?",array($dosya_adi,1));
                                                    if(count($dis_kaynak_kontrol)==0)
                                                    {
                                                        $db->ekle("dis_kaynak","dokuman,izleme_metodu,bolum_id,guncelleme_tarihi,durum,kayit_bilgi,donem_id","?,?,?,?,?,?,?",array($dosya_adi,$izleme_metodu,1,$rev_tarih,1,1,$_SESSION["kullanici_bilgi"]["donem_id"]));
                                                    }
                                                    else
                                                    {
                                                        $uyarilar.='<p>Dış kaynak kayıtlıdır.</p>';
                                                    }
                                                }

                                            }
                                            else
                                            {
                                                $uyarilar.='<p>Doküman Adı Boş Olamaz</p>';
                                            }

                                        }
                                        if($uyarilar=="")
                                        {
                                            echo "<div class='alert alert-success'>Başarıyla kayıt gerçekleşti</div>";
                                        }
                                        else
                                        {
                                            echo "<div class='alert alert-danger'".$uyarilar."</div>";
                                        }

                                    }
                                    unlink($fulldosya);
                                }
                                else
                                {
                                    echo "Dosya alma işleminde hata oluştu";
                                }



                            }
                            else
                            {
                                echo "<div class='alert alert-danger' style='color:black'>Dosya Excel dosyası değil veya Dosya Boyutu 10 MB dan büyük</div>";
                            }
                        }



                    }
                    ?>

                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">

                        <div class="row" style="font-size: 16px;">
                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <label>Dış Kaynak Dosyası Seçiniz</label>
                              <input type="file" class="form-control" name="dosya">
                            </div>
                        </div>

                        <input type="submit" name="kaydet" value="KAYDET" class="btn btn-success btn-block">
                    </form>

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
                <h3 class="box-title">Dış Kaynak Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped display datatable_class" style="width:100%;">
                    <thead>
                    <tr>

                        <th>Birimi</th>
                        <th>Doküman</th>
                        <th>İzleme Metodu</th>
                        <th>Güncelleme Tarihleri</th>
                        <th>Gereksinimi Karşılama Durumu</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $madde_tablo=$db->listele("dis_kaynak","*","durum=?",array(1));
                    if(count($madde_tablo)>0)
                    {
                        foreach($madde_tablo as $mt)
                        {
                            $t_birim="";
                            if(!empty($mt["bolum_id"]))
                            {
                                $birim_bilgi=$db->listele("birim","*","id=?",array($mt["bolum_id"]));

                                if(count($birim_bilgi)>0)
                                {
                                    $t_birim=$birim_bilgi[0]["adi"];
                                }
                            }


                            echo '<tr>';
                            echo '<td>'.$t_birim.'</td>';
                            echo '<td>'.$mt["dokuman"].'</td>';
                            echo '<td>'.$mt["izleme_metodu"].'</td>';
                            $trh_metin="";
                            if(!empty($mt["guncelleme_tarihi"]))
                            {
                                $g_tarihi_dizi=explode(",",$mt["guncelleme_tarihi"]);
                                foreach ($g_tarihi_dizi as $r=>$g)
                                {
                                    if($r==0)
                                    {
                                        $trh_metin=$g;
                                    }
                                    else
                                    {
                                        $trh_metin.="<br>".$g;
                                    }

                                }
                            }
                            echo '<td>'.$trh_metin.'</td>';
                            echo '<td>'.$mt["gereksinimi_karsilama_durumu"].'</td>';



                            echo '<td><a class="btn btn-link" href="kullanici_dis_kaynak.php?islem=1&id='.sifrele($mt["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($mt["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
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
    <!-- /.content -->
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
                <p>Dış Kaynağı Silmek İstiyor musunuz?</p>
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
        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=dis_kaynak",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="kullanici_dis_kaynak.php";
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
<script type="text/javascript">

    $(function() {

        $('#uygulamalar').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
    });

</script>