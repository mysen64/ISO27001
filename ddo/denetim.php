<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>
    .swal-wide{
        width:850px !important;
        font-size: 16px!important;
    }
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

        $denetim_cevap_bilgii=$db->listele("denetim_cevap","*","denetim_id=?",array(intval($id)));

        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Soru Değerlendirmesini Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Soru Değerlendirmesini Silme Alanı</li>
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

                                $sonuc222=$db->guncelle("denetim_cevap","durum=?",array(0,$idd),"denetim_id=?");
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
                                        <?php echo "Denetimin değerlendirmelerini silmek İstiyor musunuz?";?>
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
                        Denetim Değerlendir
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Denetim Değerlendirme  Alanı</li>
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
                                                        $ek=isset($_POST["denetim"]) && $_POST["denetim"]==$dentim["id"] ? 'selected' :'';
                                                        echo '<option value="'.$dentim["id"].'" '.$ek.'>'.$dentim["kurum_adi"].' - '.$dentim["denetim_tarihi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Varlık Ana Grubu Seçiniz:</label>
                                            <select name="varlik_ana_grubu" id="varlik_ana_grubu" class="form-control select2">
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
                                <div class="col-md-9">
                                    <?php
                                    if(isset($_POST["sec"]))
                                    {
                                        if(isset($_POST["varlik_alt_grubu"]) && isset($_POST["varlik_ana_grubu"])  && isset($_POST["denetim"]))
                                        {
                                            ?>
                                            <script>
                                                $.ajax({
                                                    url:'ajaxislemler.php?islem=denetim_ana_gruplari_getir' ,
                                                    type:'POST',
                                                    data:'denetim_id=<?php echo $_POST["denetim"];?>&ana_grup_selected=<?php echo $_POST["varlik_ana_grubu"];?>',
                                                    success:function(e){
                                                        $("#varlik_ana_grubu").html(e);
                                                        $("#varlik_alt_grubu").html("");
                                                    }
                                                });
                                            </script>
                                            <script>
                                                $("#varlik_alt_grubu").html("");
                                                $.ajax({
                                                    url:'ajaxislemler.php?islem=altgrupgetir_son' ,
                                                    type:'POST',
                                                    data:'ana_grup_id=<?php echo $_POST["varlik_ana_grubu"];?>&alt_grup_selected=<?php echo $_POST["varlik_alt_grubu"];?>',
                                                    success:function(e){
                                                        $("#varlik_alt_grubu").html(e);
                                                    }
                                                });
                                            </script>
                                                <?php

                                            $denetim_varlik_gruplari=$db->listele("denetim_varlik","grup_id","denetim_id=? GROUP BY grup_id ",array($_POST["denetim"]));
                                           $olmayan_gruplar=array();
                                            if(count($denetim_varlik_gruplari)>0)
                                            {
                                                foreach($denetim_varlik_gruplari as $dvg)
                                                {
                                                    $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($_POST["denetim"],$dvg["grup_id"],1));
                                                    if(count($varlik_grubu_tedbir_kontrol)==0)
                                                    {
                                                        $olmayan_gruplar[]=$dvg["grup_id"];
                                                    }
                                                }
                                            }
                                            if(count($olmayan_gruplar)==0)
                                            {

                                            $varlik_grubu_tedbir=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($_POST["denetim"],$_POST["varlik_alt_grubu"],1));
                                            $tedbir_diziler=array();
                                            if(count($varlik_grubu_tedbir)>0)
                                            {
                                                foreach($varlik_grubu_tedbir as $vgd)
                                                {
                                                    if(!in_array($vgd["tedbir_id"],$tedbir_diziler))
                                                    {
                                                        $tedbir_diziler[]=$vgd["tedbir_id"];
                                                    }

                                                }
                                            }



                                            ?>
                                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="ekleme_form">
                                                <?php
                                                $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array( $_POST["varlik_ana_grubu"]));
                                                $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array( $_POST["varlik_alt_grubu"]));
                                                $denetim_bilgi=$db->listele("denetim","*","id=?",array( $_POST["denetim"]));
                                                ?>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="info-box">
                                                            <span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

                                                            <div class="info-box-content">
                                                                <span class="info-box-text">Denetim Tarihi:</span>
                                                                <span class="info-box-number"><?php echo tarih_cevir($denetim_bilgi[0]["denetim_tarihi"]);?></span>
                                                            </div>
                                                            <!-- /.info-box-content -->
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="info-box">
                                                            <span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

                                                            <div class="info-box-content">
                                                                <span class="info-box-text">Varlık Ana Grubu:</span>
                                                                <span class="info-box-number"><?php echo $varlik_ana_grup_bilgi[0]["adi"];?></span>
                                                            </div>
                                                            <!-- /.info-box-content -->
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="info-box">
                                                            <span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

                                                            <div class="info-box-content">
                                                                <span class="info-box-text">Varlık Alt Grubu:</span>
                                                                <span class="info-box-number"><?php echo $varlik_alt_gruplari_bilgi[0]["grup_adi"];?></span>
                                                            </div>
                                                            <!-- /.info-box-content -->
                                                        </div>
                                                    </div>
                                                </div>

                                                <input type="hidden" value="<?php echo $_POST["denetim"];?>" name="denetim2">
                                                <input type="hidden" value="<?php echo $_POST["varlik_alt_grubu"];?>" name="varlik_alt_grubu2">
                                                <input type="hidden" value="<?php echo $_POST["varlik_ana_grubu"];?>" name="varlik_ana_grubu2">
                                                <?php
                                                $bulgu_kritiklik_seviyeleri=$db->listele("bulgu_kritiklik_seviyeleri","*","durum;?",array(1));
                                                $dizi_uygulanma=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","K"=>"Kısmen","H"=>"Hiç","UD"=>"Uygulanamaz");
                                                echo '<table class="table table-bordered">';
                                                echo '<tr><th>#</th><th>Denetim Sorusu</th><th>Tedbirin Uygulanma Durumu</th><th>Bulgu</th><th>Kritiklik Seviyesi</th></tr>';
                                                $s=0;
                                                foreach($tedbir_diziler as $tedbir_id)
                                                {
                                                    $denetim_soruları=$db->listele("denetim_soru","*","tedbir_no=? AND durum=?",array($tedbir_id,1));
                                                    $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($tedbir_id));
                                                    $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","id=?",array($tedbir_bilgi[0]["tedbir_baslik_id"]));
                                                    if(count($denetim_soruları)>0)
                                                    {

                                                        foreach($denetim_soruları as $soru)
                                                        {
                                                            echo '<input type="hidden" value="'.$tedbir_baslik_bilgi[0]["id"].'" name="tedbir_baslik[]">';
                                                            echo '<input type="hidden" value="'.$tedbir_id.'" name="tedbirler[]">';
                                                            echo '<input type="hidden" value="'.$soru["id"].'" name="sorular[]">';
                                                           $cevaplar_sorgu=$db->listele("denetim_cevap","*","soru_id=? AND denetim_id=? AND tedbir_id=? AND varlik_alt_grup_id=? AND durum=?",
                                                            array($soru["id"],$_POST["denetim"],$tedbir_id,$_POST["varlik_alt_grubu"],1)
                                                            );
                                                            echo ' <tr>
                                                        <td style="width:5%"><span class="label bg-yellow" style="font-size: 16px;">'.($s+1).'</span></td>
                                                   <td style="width:25%">'.$soru["soru"].'</td>
                                                   <td style="width:20%">  <div class="form-group">
                                                            <label>Tedbirin Uygulanma Durumu</label>';
                                                                    echo '<select class="form-control select2" style="width: 100%;" name="uygulanma_durumu[]">';

                                                                        foreach($dizi_uygulanma as $ky=>$du)
                                                                        {   $ek="";
                                                                        if($cevaplar_sorgu[0]["uygunluk"]==$du)
                                                                        {
                                                                            $ek="selected";
                                                                        }
                                                                            echo '<option value="'.$du.'" '.$ek.'>'.$du.'</option>';
                                                                        }
                                                                    echo '</select>
                                                                </div></td>
                                                   <td style="width:35%"> <div class="form-group">
                                                                    <label>Bulgu</label>
                                                                    <textarea name="bulgu[]" d-val="k'.$s.'" class="form-control blgu">'.$cevaplar_sorgu[0]["bulgu"].'</textarea>
                                                                </div></td>
                                                                 <td style="width:15%">
                                                                   <div class="form-group">
                                                                   <label>Bulgu Kritiklik Seviyesi</label>
                                                                 <select id="k'.$s.'" name="kritiklik_seviyesi[]" class="form-control select2">';
                                                                        echo '<option value="0">Bulgu Yok</option>';
                                                        foreach($bulgu_kritiklik_seviyeleri as $seviye)
                                                        {
                                                            $ek="";
                                                            if($cevaplar_sorgu[0]["bulgu_kritiklik_seviyesi"]==$seviye["id"])
                                                            {
                                                                $ek="selected";
                                                            }
                                                        echo '<option value="'.$seviye["id"].'" '.$ek.'>'.$seviye["seviye"].'</option>';
                                                        }
                                                        echo '</select>
                                                        </div></td>
                                               </tr>';
                                                            $s++;
                                                        }
                                                    }

                                                }
                                                echo '</table>';
                                                ?>

                                                <div class="form-group">
                                                    <input type="submit" id="ekle" class=" btn btn-primary btn-block" name="ekle" value="Kaydet">
                                                </div>
                                            </form>
                                            <script>

                                                $("#ekleme_form").submit(function(e){
                                                    e.preventDefault();
                                                    $.ajax({
                                                        url:'ajaxislemler.php?islem=denetim_cevap_ekle',
                                                        type:'POST',
                                                        data: $("#ekleme_form").serialize(),
                                                        success:function(e)
                                                        {
                                                            Swal.fire({
                                                                icon: 'success',
                                                                title: 'İşlem Sonucu',
                                                                html: e,
                                                                customClass: 'swal-wide',
                                                                footer: '<a href="<?php echo $_SERVER['PHP_SELF'];?>">Ana Sayfaya Dön</a>'
                                                            });
                                                        }
                                                    });

                                                })
                                            </script>
                                            <?php
                                        }
                                            else
                                            {
                                                foreach($olmayan_gruplar as $og)
                                                {
                                                    $grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($og));
                                                    echo '<div class="alert alert-warning">'.$grup_bilgi[0]["grup_adi"].' Varlık Gruplarına Tedbir atayınız.</div>';
                                                }

                                            }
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
                                    <th>Bitme Oranı</th>
                                    <th>Denetimdeki Tüm Değerlendirmeleri Sil</th>
                                    <th>Denetim Değerlendirme Dosyası İndir</th>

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
                url: "fetch_data.php?islem=denetim_cevaplar",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'bitme_orani'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row, meta) {

                            return type === 'display'
                                ? '<progress value="' + row.bitme_orani +'" max="100"></progress>'
                                : row.bitme_orani;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="<?php echo $_SERVER["PHP_SELF"];?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 4
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="denetim_cevaplar.php?id=${idd}" class="btn btn-success btn-sm"> <i class="fa  fa-file-excel-o "></i> İndir</a>`;

                            return html;
                        }, targets: 5
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
        $("#denetim").change(function(){
            $("#varlik_ana_grubu").html("");
            $("#varlik_alt_grubu").html("");
            if($("#denetim").val()!="")
            {

                $.ajax({
                    url:'ajaxislemler.php?islem=denetim_ana_gruplari_getir' ,
                    type:'POST',
                    data:'denetim_id='+ $("#denetim").val(),
                    success:function(e){
                        $("#varlik_ana_grubu").html(e);
                        $("#varlik_alt_grubu").html("");
                    }
                });
            }

        });
        $("#varlik_ana_grubu").change(function(){
            $("#varlik_alt_grubu").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=altgrupgetir_son' ,
                type:'POST',
                data:'ana_grup_id='+$("#varlik_ana_grubu").val(),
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
    });




</script>