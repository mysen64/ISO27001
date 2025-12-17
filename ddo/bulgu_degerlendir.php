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
                        BULGU DEĞERLENDİRME
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Bulgu Değerlendirme Alanı</li>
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
                                                    foreach ($denetimler as $dentim)
                                                    {


                                                        echo '<option value="'.$dentim["id"].'">'.$dentim["kurum_adi"].' - '.$dentim["denetim_tarihi"].'</option>';


                                                    }
                                                }
                                                ?>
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
                                        if(isset($_POST["sec"]) && isset($_POST["denetim"]))
                                        {

                                            echo '<input type="hidden" name="denetim_id" value="'.$_POST["denetim"].'">';
                                            $dizi_uygulanma=array("U"=>"Uygulandı","K"=>"Kısmen Uygulandı","Ç"=>"Çoğunlukla Uygulandı","T"=>"Telafi Edici Kontrol Uygulandı","Y"=>"Uygulanmadı","UD"=>"Uygulanabilir Değil");
                                            $dizi_etkinlik_durumu=array("E"=>"Etkin","K"=>"Kısmen Etkin","ED"=>"Etkin Değil");
                                            echo '<table class="table table-bordered">';
                                            echo '<tr>
                                            <th>Bulgu</th>
                                            <th>Kritiklik Seviyesi</th>
                                            </tr>';
                                            $denetim_cevap=$db->listele("denetim_cevap","*","denetim_id=? AND durum=?",array($_POST["denetim"],1));
                                            if(count($denetim_cevap)>0)
                                            {
                                                foreach($denetim_cevap as $dc)
                                                {
                                                    if(!empty($dc["bulgu"]))
                                                    {
                                                        $bulgu_bilgileri_kontrol=$db->listele("bulgu_bilgileri","*","denetim_id=? AND bulgu=? AND denetim_unsuru=? AND denetim_yili=? AND denetim_donemi=? AND sira_no=? AND durum=?",
                                                            array($_POST["denetim"],$dc["bulgu"],$denetim_unsuru,$denetim_yili,$denetim_donemi,($key+1),1));

                                                        echo '<tr>';
                                                        echo '<td><input type="hidden" name="bulgular[]" value="'.$dc["bulgu"].'"> '.$dc["bulgu"].'</td>';
                                                        echo '<input type="hidden" name="ana_grup_id[]" value="'.$dc["varlik_ana_grup_id"].'">';
                                                        echo '<input type="hidden" name="tedbir_id[]" value="'.$dc["tedbir_id"].'">';
                                                        echo '<input type="hidden" name="denetim_cevap_id[]" value="'.$dc["id"].'">';
                                                        $bulgu_kritiklik_seviyeleri=$db->listele("bulgu_kritiklik_seviyeleri","*","durum;?",array(1));
                                                        echo '<td><select name="kritiklik_seviyesi[]" class="form-control select2">';
                                                        foreach($bulgu_kritiklik_seviyeleri as $seviye)
                                                        {
                                                        echo '<option value="'.$seviye["id"].'">'.$seviye["seviye"].'</option>';
                                                        }
                                                        echo '</select>';
                                                        echo '</td>';
                                                        echo '</tr>';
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
                                                url:'ajaxislemler.php?islem=bulgu_kaydet',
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
                url:'ajaxislemler.php?islem=varligi_olan_alt_grup_select' ,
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