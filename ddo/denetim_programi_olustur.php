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
        case 'goruntule':
            ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Programı Görüntüle
                    </h3>

                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Programı Görüntüleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                           $id=base64_decode($_GET["id"]);
                            $denetim_programi_hedef_bilgileri=$db->listele("denetim_programi_hedef","*","durum=?",array(1));

                            ?>
<table class="table table-bordered">
    <?php
    if(count($denetim_programi_hedef_bilgileri)>0)
        {

            foreach($denetim_programi_hedef_bilgileri as $kyy=>$hedef_bilgi)
                {

                    $denetim_programi_bilgileri=$db->listele("denetim_programi","*","denetim_id=? AND durum=? AND hedef_id=?",array($id,1,$hedef_bilgi["id"]));
                    if(count($denetim_programi_bilgileri)>0)
                    {

                   $s=0;
                    echo '<tr><td colspan="5"><h4 style="font-weight: bold;">HEDEF'.($kyy+1).': '.$hedef_bilgi["hedef"].'</h4></td></tr>';
                    if($s==0)
                        {
                            echo '<tr style="background: #f5f5f5">
                      <th>Denetlenecek Süreç</th><th>Denetçi(ler) / Uzman(lar)</th><th>Bilgi Alınacak Birim / Personel</th><th>Hazırlanması Gereken Bilgi,
                                                                Belge, Doküman</th><th>Öngörülen Denetim Zamanı</th></tr>';
                        }
                    foreach($denetim_programi_bilgileri as $dpb)
                        {
                            $denetim_programi_hedef_surec_bilgileri=$db->listele("denetim_programi_hedef_surec","*"," id=? AND hedef_id=? AND durum=?",array($dpb["surec_id"],$dpb["hedef_id"],1));
                           $denetciler_id_dizi=explode("+",$dpb["denetci_id"]);
                           $denetciler_metin="";
                           foreach($denetciler_id_dizi as $key=>$denetci_id)
                               {
                                $denetci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($denetci_id));
                                if($key==0)
                                    {
                                        $denetciler_metin=$denetci_bilgi[0]["isim"]." ".$denetci_bilgi[0]["soyisim"]." ( ".$denetci_bilgi[0]["mail"]." )";
                                    }
                                else
                                    {
                                        $denetciler_metin.= "<br>".$denetci_bilgi[0]["isim"]." ".$denetci_bilgi[0]["soyisim"]." ( ".$denetci_bilgi[0]["mail"]." )";
                                    }
                               }
                            echo '<tr>';
                            echo '<td>'.$denetim_programi_hedef_surec_bilgileri[0]["surec"].'</td>';
                            echo '<td>'.$denetciler_metin.'</td>';
                            echo '<td>'.$dpb["bilgi_alinacak_personel"].'</td>';
                            echo '<td>'.$dpb["hazirlanmasi_gereken_belge"].'</td>';
                            echo '<td>'.$dpb["denetim_zamani"].'</td>';
                            echo '</tr>';
                        }

                        }
                }
        }
    ?>

</table>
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
                        Denetim Programı Oluşturma
                    </h3>

                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Programı Oluşturma Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php

                            if(isset($_POST["ekle"]))
                            {
                                $surecler_dizi=array();
                                foreach ($_POST["surec"] as $surec)
                                {
                                    $surec_degeri=guvenlik($surec);
                                    if(!empty($surec_degeri))
                                    {
                                        $surecler_dizi[]=$surec_degeri;
                                    }
                                }
                                if(count($surecler_dizi)==0)
                                {
                                    sweet_mesaj("UYARI!","warning","Lütfen Tüm alanları doldurunuz","");
                                }
                                else
                                {
                                    $uyari_mesajlar_dizi=array();
                                    $kayit_bilgi=kayit_bilgi_getir($db);
                                    $s_olumlu=0;
                                    foreach ($surecler_dizi as $deger)
                                    {
                                        $kontrol_denetim_programi_hedef_surec=$db->listele("denetim_programi_hedef_surec","*","hedef_id=? AND surec=? AND durum=?",array($_POST["hedef"],$deger,1));
                                        if(count($kontrol_denetim_programi_hedef_surec)==0)
                                        {
                                            $db->ekle("denetim_programi_hedef_surec","hedef_id,surec,durum,kayit_bilgi","?,?,?,?",array($_POST["hedef"],$deger,1,$kayit_bilgi));
                                            $s_olumlu++;
                                        }
                                        else
                                        {
                                            $uyari_mesajlar_dizi[]=$deger." Süreci seçilen hedefte kayıtlıdır";
                                        }
                                    }
                                    if($s_olumlu>0)
                                    {
                                        sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kayıt veya kayıtlar gerçekleşti",htmlspecialchars($_SERVER["PHP_SELF"]));
                                    }
                                    if(count($uyari_mesajlar_dizi)>0)
                                    {
                                        ?>
                                        <div class="alert alert-warning alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                            <h4><i class="icon fa fa-warning"></i> UYARI!</h4>
                                            <?php
                                            foreach($uyari_mesajlar_dizi as $msj)
                                            {
                                                echo '<p>'.$msj.'</p>';
                                            }
                                            ?>
                                        </div>
                                        <?php
                                    }
                                }
                            }

                             $denetim_programi_denetimicin=$db->listele("denetim_programi","denetim_id","durum=? GROUP BY denetim_id",array(1));
                            if(count($denetim_programi_denetimicin)>0)
                            {
                                $denetim_programinda_olan_denetimler=array();
                                foreach ($denetim_programi_denetimicin as $dpd)
                                {
                                    $denetim_programinda_olan_denetimler[]=$dpd["denetim_id"];
                                }
                            }
                            ?>

                            <?php
                            if(isset($_POST["sec"]))
                            {
                                if(isset($_POST["denetim"]))
                                {
                                    ?>

                                <button type="button" id="testdata" class="btn btn-success">Test Verileri Yükle</button>
                                <script>
                                    $("#testdata").click(function(){
                                        var personel_bilgi_dizi=["Ali Bey","Veli Bey","Ayşe Hanım","Fatma Hanım","Osman Bey"];
                                        var dokuman_bilgi_dizi=["Dokuman1","Dokuman2","Dokuman3","Dokuman4","Dokuman5"];
                                        var denetimzamani_bilgi_dizi=["1 ay","1 yıl","30 gün","3 ay","100 yıl"];
                                        const denetci_bilgileri = document.getElementsByClassName('denetci_bilgi');
                                        var x=denetci_bilgileri[0];
                                        var denetciler_bilgi_dizi=[];
                                        for (i = 0; i < x.length; i++) {
                                            denetciler_bilgi_dizi[i]=x.options[i].value;
                                        }
                                        var max=(x.length);
                                        const denetci_bilgiler = document.getElementsByClassName('denetci_bilgi');
                                        for(i=0;i<denetci_bilgiler.length;i++)
                                        {
                                            var sayi=Math.floor(Math.random() * (max - 0)) + 0;
                                            denetci_bilgiler[i].value=denetciler_bilgi_dizi[sayi];
                                        }

                                        const personeller = document.getElementsByClassName('personel');
                                        for(i=0;i<personeller.length;i++)
                                        {
                                            var sayi=Math.floor(Math.random() * (4 - 0)) + 0;
                                            personeller[i].value=personel_bilgi_dizi[sayi];
                                        }
                                        const dokumnalr = document.getElementsByClassName('dokuman');
                                        for(i=0;i<dokumnalr.length;i++)
                                        {
                                            var sayi2=Math.floor(Math.random() * (4 - 0)) + 0;
                                            dokumnalr[i].value=dokuman_bilgi_dizi[sayi2];
                                        }
                                        const denetimzamanlari = document.getElementsByClassName('denetimzamani');
                                        for(i=0;i<denetimzamanlari.length;i++)
                                        {
                                            var sayi3=Math.floor(Math.random() * (4 - 0)) + 0;
                                            denetimzamanlari[i].value=denetimzamani_bilgi_dizi[sayi3];
                                        }





                                    });
                                </script>
                            <form id="formkayit">
                            <?php
                                    $hedefler_bilgi=$db->listele("denetim_programi_hedef","*","durum=?",array(1));
                            $dntm_bilgi=$db->listele("denetim_denetci","*","durum=? AND denetim_id=?",array(1,$_POST["denetim"]));
                            $personel_bilgi=$db->listele("denetim_personel_bilgi","*","durum=? AND denetim_id=?",array(1,$_POST["denetim"]));
                            $denetciler_dizi=array();
                            if(count($dntm_bilgi)>0)
                            {
                                foreach($dntm_bilgi as $dntmm)
                                {
                                    $denetciler_dizi[]=$dntmm["denetci_id"];
                                }
                            }
                                    if(count($hedefler_bilgi)>0)
                                    {
                                        $sira=0;
                                        foreach($hedefler_bilgi as $ky=>$hb)
                                        {
                                            ?>
                                            <table class="table table-bordered">
                                                <tr style="background: #f5f5f5">
                                                    <td colspan="5"><h4 style="font-weight: bold;">Hedef<?php echo ($ky+1).':'.$hb["hedef"];?></h4></td>
                                                </tr>
                                                <?php

                                                $surecler_bilgi=$db->listele("denetim_programi_hedef_surec","*","durum=? AND hedef_id=?",array(1,$hb["id"]));
                                                if(count($surecler_bilgi)>0)
                                                {   $ss=0;
                                                    if($ss==0)
                                                    {
                                                        ?>
                                                        <tr style="background: #f5f5f5">
                                                            <th>Denetlenecek Süreç</th><th>Denetçi(ler) / Uzman(lar)</th><th>Bilgi Alınacak Birim / Personel</th><th>Hazırlanması Gereken Bilgi,
                                                                Belge, Doküman</th><th>Öngörülen Denetim Zamanı</th></tr>
                                                        <?php
                                                    }
                                                    foreach($surecler_bilgi as $sb)
                                                    {
                                                        echo '<input type="hidden" name="hedef[]" value="'.$hb["id"].'">';
                                                        echo '<input type="hidden" name="surec[]" value="'.$sb["id"].'">';
                                                        echo '<input type="hidden" name="denetim2[]" value="'.$_POST["denetim"].'">';
                                                        echo '<tr>';
                                                        echo '<td style="width: 20%;"><span style="font-size: 12px;">'.$sb["surec"].'</span></td>';
                                                        echo '<td style="width: 20%;"> <div class="form-group">
                                  
                                    <select name="denetci_bilgi['.$sira++.'][]" id="denetci_bilgi" class="form-control select2 denetci_bilgi" multiple>';


                                                        if(count($denetciler_dizi)>0)
                                                        {
                                                            foreach ($denetciler_dizi as $denetci_id)
                                                            {
                                                                $denetci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($denetci_id));
                                                                echo '<option value="'.$denetci_bilgi[0]["id"].'">'.$denetci_bilgi[0]["isim"].' '.$denetci_bilgi[0]["soyisim"].' ( '.$denetci_bilgi[0]["mail"].' ) </option>';
                                                            }
                                                        }
                                                        echo'
                                    </select></div></td>';

                                                        echo '<td style="width: 20%;"> <div class="form-group">
                                    <label>Bilgi Alınacak Birim / Personel:</label>
                                    <select class="form-control personel" name="personel[]">';
                                                        if(count($personel_bilgi)>0)
                                                        {
                                                            foreach ($personel_bilgi as $pb)
                                                            {
                                                                $per_bilgi=$db->listele("bilgi_alinan_personel","*","id=?",array($pb["personel_id"]));
                                                                echo '<option value="'.$per_bilgi[0]["id"].'">'.$per_bilgi[0]["isim"].' '.$per_bilgi[0]["soyisim"].' ( '.$per_bilgi[0]["birim"].'/'.$per_bilgi[0]["unvan"].' ) </option>';
                                                            }
                                                        }
                                                       echo '</select</div></td>';
                                                        echo '<td style="width: 20%;"> <div class="form-group">
                                    <label>Hazırlanması Gereken Bilgi,Belge, Doküman:</label>
                                    <input type="text" name="dokuman[]" id="dokuman" class="form-control dokuman">
                                                        </div></td>';
                                                        echo '<td style="width: 20%;"> <div class="form-group">
                                    <label>Öngörülen Denetim Zamanı:</label>
                                    <input type="text" name="denetimzamani[]" id="denetimzamani" class="form-control denetimzamani">
                                                        </div></td>';
                                                        echo '</tr>';
                                                        $ss++;

                                                    }
                                                }
                                                ?>
                                                </tr>
                                            </table>
                                            <?php
                                        }

                                    }
                                    ?>
                                <div class="form-group">
                                    <input type="submit" id="kaydet" class=" btn btn-primary btn-block" name="kaydet" value="KAYDET">
                                </div>
                            </form>
                                    <script>
                                        $("#formkayit").submit(function(e){
                                            e.preventDefault();
                                            $.ajax({
                                                url:'ajaxislemler.php?islem=denetim_programi_kaydet',
                                                type:'POST',
                                                data:$("#formkayit").serialize(),
                                                success:function(f){
                                                    if(f.trim()!="1")
                                                    {
                                                        Swal.fire({
                                                            title: 'UYARI',
                                                            html: f,
                                                            icon: 'warning',
                                                            width: '800',
                                                            confirmButtonText: 'TAMAM',
                                                        });
                                                    }
                                                    else
                                                    {
                                                        Swal.fire({
                                                            title: 'BAŞARILI',
                                                            html: '<div>Başarılı bir şekilde kayıt gerçekleşti</div>',
                                                            icon: 'success',
                                                            width: '400',
                                                            confirmButtonText: 'TAMAM',
                                                        });
                                                    }

                                                }
                                            })

                                        });

                                    </script>
                                <?php
                                }
                                else
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen denetim seçiniz","");
                                }
                            }
                            else
                            {
                                ?>
                                <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                    <div class="form-group">
                                        <label>Denetim Seçiniz:</label>
                                        <select name="denetim" id="denetim" class="form-control select2">
                                            <?php
                                            $denetim_bilgi=$db->listele("denetim","*","durum=?",array(1));

                                            if(count($denetim_bilgi)>0)
                                            {
                                                foreach ($denetim_bilgi as $dntm)
                                                {
                                                           $denetim_programi_bilgi=$db->listele("denetim_programi","*","denetim_id=? AND durum=?",array($dntm["id"],1));
                                                           if(count($denetim_programi_bilgi)==0)
                                                           {
                                                               echo '<option value="'.$dntm["id"].'">'.$dntm["kurum_adi"].' ( '.$dntm["denetim_tarihi"].' ) </option>';
                                                           }

                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="SEÇİNİZ">
                                    </div>
                                </form>
                            <?php
                            }
                            ?>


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
                                    <th>Program Hedefi</th>
                                    <th>Program Süreci</th>
                                    <th>Denetçi</th>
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
                url: "fetch_data.php?islem=denetim_raporu",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'hedef'},
                    {data: 'surec'},
                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var html =  `${row.denetci_isim+' '+row.denetci_soyisim}`;
                            return html;
                        }, targets: 5
                    }




                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });
    function getir(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=denetim_programi_indir',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }





</script>