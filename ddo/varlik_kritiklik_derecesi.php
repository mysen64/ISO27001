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
    case 'guncelle':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);

        $soru_bilgi=$db->listele("denetim_soru","*","id=?",array(intval($id)));
    if(count($soru_bilgi)>0)
    {
        $soru_icerik=$soru_bilgi[0]["soru"];
        $tedbir_no=$soru_bilgi[0]["tedbir_no"];
        $denetim_yontem_onerileri=explode("+",$soru_bilgi[0]["denetim_yontem_onerileri"]);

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
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetleme Sorusu  Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Denetleme Sorusu  Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>Denetim Yöntemleri Seçiniz</label>
                                    <select class="form-control select2" multiple="multiple" style="width: 100%;" name="denetim_yontemleri[]" id="denetim_yontemleri">
                                        <?php
                                        $denetim_yontemleri_kontrol = $db->listele("denetim_yontemleri", "*", "durum=?", array(1));
                                        if(count($denetim_yontemleri_kontrol)>0)
                                        {
                                            foreach($denetim_yontemleri_kontrol as $d)
                                            {
                                                $ek="";
                                                if(in_array($d["id"],$denetim_yontem_onerileri))
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["yontem"].' - '.$d["yontem_kisaltma"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru" class="form-control"><?php echo $soru_icerik;?></textarea>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="soru_guncelle" class=" btn btn-primary" name="soru_guncelle" value="Güncelle">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["soru_guncelle"]))
                            {
                                if(empty($_POST["soru"]) || empty($_POST["denetim_yontemleri"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $soruu=guvenlik($_POST["soru"]);
                                    $d_y="";
                                    foreach($_POST["denetim_yontemleri"] as $kk=>$dy)
                                    {
                                        if($kk==0)
                                        {
                                            $d_y=$dy;
                                        }
                                        else
                                        {
                                            $d_y.="+".$dy;
                                        }
                                    }
                                    $kayit_id=deg_bilgi_getir($db);

                                    $soru_kontrol=$db->listele("denetim_soru","*","tedbir_no=? AND soru=? AND id<>?",array( $tedbir_no,$soruu,intval($id)));
                                    if(count($soru_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("denetim_soru","soru=?,denetim_yontem_onerileri=?,deg_bilgi=?",array($soruu,$d_y,$kayit_id,intval($id)),"id=?");
                                        if($sonuc)
                                        {
                                            sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt güncellendi",$_SERVER['PHP_SELF']);

                                        }
                                        else
                                        {
                                            sweet_mesaj("Uyarı","error","Hata!","");
                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı","warning","Soru zaten kayıtlıdır!","");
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
    case 'sil':
    if(isset($_GET["id"]))
    {
    $id=coz($_GET["id"]);

    $soru_bilgi=$db->listele("denetim_soru","*","id=?",array(intval($id)));
    if(count($soru_bilgi)>0)
    {
        $soru_icerik=$soru_bilgi[0]["soru"];
        $tedbir_no=$soru_bilgi[0]["tedbir_no"];
        $denetim_yontem_onerileri=explode("+",$soru_bilgi[0]["denetim_yontem_onerileri"]);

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
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetleme Sorusu  Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Denetleme Sorusu  Silme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">

                                    <input type="hidden" name="soru_id" class="form-control" value="<?php echo $soru_bilgi[0]["id"];?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        Soruyu Silmek istiyor musunuz?
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="soru_sil" name="soru_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="soru_silme" name="tedbir_silme" class=" btn btn-succes">SİLME</button>
                                    </div>
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["soru_sil"]))
                            {
                                if(empty($_POST["soru_id"]))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen Tüm alanları doldurunuz",$_SERVER["PHP_SELF"]);

                                }
                                else
                                {


                                    $kayit_id=deg_bilgi_getir($db);


                                    $sonuc=$db->guncelle("denetim_soru","durum=?,deg_bilgi=?",array(0,$kayit_id,intval($id)),"id=?");
                                    if($sonuc)
                                    {
                                        sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt silindi",$_SERVER['PHP_SELF']);

                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı","error","Hata!","");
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
                        Varlık Grupları Anket Değerleri Yükleme <a href="anket_sablon_olustur.php">İndir</a>
                    </h3>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Anket Seçiniz:</label>
                                            <select name="anket" id="anket" class="form-control select2">
                                                <?php
                                                $anket_liste=$db->listele("anket","*","durum=?",array(2));
                                                if(count($anket_liste)>0)
                                                {

                                                    foreach ($anket_liste as $ankt_blg)
                                                    {
                                                        echo '<option value="'.$ankt_blg["id"].'">'.tarih_cevir($ankt_blg["anket_tarihi"]).' '.$ankt_blg["anket_adi"].'</option>';
                                                    }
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

                        </div>

                    </div>

                </section>


            </div>
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                       Varlık Grupları Anket İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Grupları Anket İşlemleri</li>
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
                                            <label>Anket Seçiniz:</label>
                                            <select name="anket" id="anket" class="form-control select2">
                                                <?php
                                                $anket_liste=$db->listele("anket","*","durum=?",array(2));
                                                if(count($anket_liste)>0)
                                                {

                                                    foreach ($anket_liste as $ankt_blg)
                                                    {
                                                        echo '<option value="'.$ankt_blg["id"].'">'.tarih_cevir($ankt_blg["anket_tarihi"]).' '.$ankt_blg["anket_adi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Varlık Ana Grubu Seçiniz:</label>
                                            <select name="varlik_ana_grubu" id="varlik_ana_grubu" class="form-control select2">
                                                <?php
                                                $varlik_ana_grup_liste=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                                if(count($varlik_ana_grup_liste)>0)
                                                {
                                                    echo '<option value="0">Seçiniz</option>';
                                                    foreach ($varlik_ana_grup_liste as $anagrup)
                                                    {
                                                        echo '<option value="'.$anagrup["id"].'">'.$anagrup["baslik_no"].' '.$anagrup["adi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Varlık Grubu Seçiniz:</label>
                                            <select name="varlik_alt_grubu" id="varlik_alt_grubu" class="form-control select2">

                                            </select>
                                        </div>


                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="Seçiniz">
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-12">
                                    <?php
                                    if(isset($_POST["sec"]))
                                    {
                                        if(isset($_POST["varlik_alt_grubu"]) && isset($_POST["varlik_ana_grubu"]) && isset($_POST["anket"]))
                                        {

                                            ?>
                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="cevap_form_kaydet">
                                        <input type="hidden" name="varlik_alt_grubu" value="<?php echo $_POST["varlik_alt_grubu"];?>">
                                        <input type="hidden" name="varlik_ana_grubu" value="<?php echo $_POST["varlik_ana_grubu"];?>">
                                        <input type="hidden" name="anket_bilgi" value="<?php echo $_POST["anket"];?>">
                                    <?php
                                            echo '<table class="table table-bordered">';
                                            echo '<thead>';
                                            echo '<tr>
                          <th scope="col" width="5%">#</th>
                          <th scope="col" width="30%">Soru</th>
                          <th scope="col" width="35%">Cevap</th>
                          <th scope="col" width="30%">Açıklama</th>
                        </tr>';
                                            echo '</thead >';
                                            $anket_sorular=$db->listele("anket_soru","*","durum=?",array(1));
                                            if(count($anket_sorular)>0)
                                            {
                                                foreach ($anket_sorular as $key=>$soru)
                                                {
                                                    $degerler=$db->listele("anket_degerleri","*","anket_id=? AND varlik_grubu_id=? AND durum=? AND soru_id=?",array($_POST["anket"],$_POST["varlik_alt_grubu"],1,$soru["id"]));
                                                    $anket_secenekler=$db->listele("anket_secenek","*","soru_id=? AND durum=?",array($soru["id"],1));
                                                    if(count($anket_secenekler)>0)
                                                    {   $secenekler="<div class='form-group'>";
                                                        foreach($anket_secenekler as $skey=>$secenek)
                                                        {
                                                            $ek="";

                                                            if(count($degerler)==0)
                                                            {
                                                                if($skey==0)
                                                                {
                                                                    $ek="checked";
                                                                }
                                                            }
                                                            else
                                                            {
                                                                if($degerler[0]["cevap_id"]==$secenek["id"])
                                                                {
                                                                    $ek="checked";
                                                                }
                                                            }

                                                            $secenekler.='<p><label>
                  <input type="radio" name="secenekler['.$key.']" value="'.$secenek["id"].'" class="flat-red" '.$ek.'>
                  '.$secenek["secenek"].'
                </label></p>';

                                                        }
                                                        $secenekler.="</div";
                                                    }


                                                    echo'<tr>';
                                                    echo'<td>'.($key+1).'</td>';
                                                    echo'<td><input type="hidden" value="'.$soru["id"].'" name="sorular['.$key.']"> '.$soru["soru"].'</td>';
                                                    echo'<td>'.$secenekler.'</td>';
                                                    $acklma="";
                                                    if(count($degerler)>0)
                                                    {
                                                        if(isset($degerler[0]["gerekce"]))
                                                        {
                                                            $acklma= $degerler[0]["gerekce"];
                                                        }
                                                    }
                                                    echo'<td><textarea class="form-control" rows="3" name="acikalamalar['.$key.']">'.$acklma.'</textarea></td>';
                                                    echo'</tr>';
                                                }
                                            }

                                            echo '</table>';
                                            ?>
                                        <div class="form-group">
                                            <input type="submit" id="kaydet" class=" btn btn-primary btn-block" name="kaydet" value="KAYDET">
                                        </div>
                                    </form>
                                        <?php
                                        }
                                        else
                                        {
                                            echo '<div class="alert alert-warning">Denetim ve Varlık Grubu Seçiniz</div>';
                                        }

                                    }
                                    ?>

                                </div>
                            </div>

                        </div>

                    </div>

                </section>


            </div>

            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Anket Adı</th>
                                <th>Anket Tarihi</th>
                                <th>Varlık Grubu</th>
                                <th>Soru</th>
                                <th>Cevap</th>
                            </tr>
                            </thead>


                        </table>
                    </div>
                </div>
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
    $(document).ready(function() {
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=anket_cevap",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'anket_adi'},
                    {data: 'anket_tarihi'},
                    {data: 'grup_adi'},
                    {data: 'soru'},
                    {data: 'cevap'}



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });


        $("#varlik_ana_grubu").change(function(){

            $("#varlik_alt_grubu").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=altgrupgetir2' ,
                type:'POST',
                data:'id='+$("#varlik_ana_grubu").val(),
                success:function(e){
                    $("#varlik_alt_grubu").html(e);
                }
            });
        });
        $("#varlik_ana_grubu2").change(function(){
            $("#varlik_alt_grubu2").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=varligi_olan_alt_grup_select2' ,
                type:'POST',
                data:'ana_grup_id='+$("#varlik_ana_grubu2").val()+'&denetim_id='+$("#denetim2").val(),
                success:function(e){
                    $("#varlik_alt_grubu2").html(e);
                }
            });
        });

        $("#cevap_form_kaydet").on('submit',(function(e) {
            e.preventDefault();

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=anket_kaydet",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {
                    if(data.trim()==1)
                    {
                        <?php $title="BAŞARILI";$icerik="Başarıyla kayıt gerçekleşti";$icon="success";$donus_adresi=$_SERVER['PHP_SELF'];
                        ?>
                        Swal.fire({
                            title: '<?php echo $title;?>',
                            html: '<h4><?php echo $icerik;?></h4>',
                            icon: '<?php echo $icon;?>',
                            customClass: 'swal-wide',
                            confirmButtonText: 'TAMAM',
                        }).then((result) => {
                            <?php
                            if(!empty($donus_adresi))
                            {
                            ?>
                            if (result.isConfirmed) {
                                window.location.href='<?php echo $donus_adresi;?>';
                            } else if (result.isDenied) {
                                Swal.fire('Changes are not saved', '', 'info')
                            }
                            <?php
                            }
                            ?>


                        });
                    }
                },
                error: function(e)
                {
                    $("#err").html(e).fadeIn();
                }
            });
        }));

        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            var sss=setInterval(function() { $("#durum").load('oran_oku.php');},3000);
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=excel_kontrol_kritiklik_derecesi",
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
                            url: "ajaxislemler.php?islem=excel_anket",
                            type: "POST",
                            data:  datform,
                            contentType: false,
                            cache: false,
                            processData:false,

                            success: function(data)
                            {
                              if(data.trim()=="1")
                              {


                                  $("#excel_form")[0].reset();

                                  $("#err").html('<div class="callout callout-success">\n' +
                                      '                <h4>Anket Değerleri Başarıyla kaydedildi.</h4>\n' +
                                      '\n' +
                                      '             \n' +
                                      '              </div>');

                                  clearInterval(sss);
                                  $("#durum").html(" ");
                                  $("#loading").html(" ");



                              }
                              else
                              {
                                  alert(data);
                              }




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

</script>