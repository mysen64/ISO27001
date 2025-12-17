<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <div class="row">

        <div class="col-md-12">
            <section class="content-header">
                <h3>
                    Varlık Gruplarına Yönelik Tedbir Uygulanabilirlik Durumu
                </h3>
                <button type="button" class="btn btn-danger" onclick="indir()">İndir</button>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                    <li class="active"> Varlık Gruplarına Yönelik Tedbir Uygulanabilirlik Durumu İşlemleri</li>
                </ol>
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
                                            $anket_liste=$db->listele("anket","*","durum=?",array(1));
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
                            <div class="col-md-12">
                                <?php
                                if(isset($_POST["kaydet_btn"]))
                                {
                                    $kaydet_id=kayit_bilgi_getir($db);
                                $varlik_alt_gruplari= $db->listele("varlik_alt_gruplari","*","ana_grup_id=? AND durum=?",array($_POST["varlik_grubu_id"],1));
                                if(count($varlik_alt_gruplari)>0)
                                {
                                    foreach ($varlik_alt_gruplari as $s => $alt_grup)
                                    {
                                        $uygulama_tedbir_basliklari=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?,?,?,?) AND durum=?",array('4.1','4.2','4.3','4.4','4.5','4.6',1));
                                        if(count($uygulama_tedbir_basliklari)>0)
                                        {
                                            foreach($uygulama_tedbir_basliklari as $tedbir_anabaslik)
                                            {
                                                $varlik_tedbir_uygulanabilirlik_bilgi= $db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND varlik_grubu_id=? AND tedbir_ana_baslik=? AND durum=?",array($_POST["anket_id"],$alt_grup["id"],$tedbir_anabaslik["id"],1));
                                                if(count($varlik_tedbir_uygulanabilirlik_bilgi)>0)
                                                {
                                                    $db->guncelle("varlik_tedbir_uygulanabilirlik","uygunluk=?",array($_POST['g'.$tedbir_anabaslik["id"].$alt_grup["id"]],$varlik_tedbir_uygulanabilirlik_bilgi[0]["id"]),"id=?");
                                                }
                                                else
                                                {
                                                   $db->ekle("varlik_tedbir_uygulanabilirlik","anket_id,varlik_grubu_id,tedbir_ana_baslik,uygunluk,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["anket_id"],$alt_grup["id"],$tedbir_anabaslik["id"],guvenlik($_POST['g'.$tedbir_anabaslik["id"].$alt_grup["id"]]),1,$kaydet_id));
                                                }

                                            }
                                        }
                                        $uygulama_tedbir_basliklari2=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?) AND durum=?",array('5.1','5.2','5.3',1));
                                        if(count($uygulama_tedbir_basliklari2)>0)
                                        {
                                            foreach($uygulama_tedbir_basliklari2 as $tedbir_anabaslik2)
                                            {

                                                $varlik_tedbir_uygulanabilirlik_bilgi= $db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND varlik_grubu_id=? AND tedbir_ana_baslik=? AND durum=?",array($_POST["anket_id"],$alt_grup["id"],$tedbir_anabaslik2["id"],1));
                                                if(count($varlik_tedbir_uygulanabilirlik_bilgi)>0)
                                                {
                                                    $db->guncelle("varlik_tedbir_uygulanabilirlik","uygunluk=?",array($_POST['g'.$tedbir_anabaslik2["id"].$alt_grup["id"]],$varlik_tedbir_uygulanabilirlik_bilgi[0]["id"]),"id=?");
                                                }
                                                else
                                                {
                                                    $db->ekle("varlik_tedbir_uygulanabilirlik","anket_id,varlik_grubu_id,tedbir_ana_baslik,uygunluk,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["anket_id"],$alt_grup["id"],$tedbir_anabaslik2["id"],guvenlik($_POST['g'.$tedbir_anabaslik2["id"].$alt_grup["id"]]),1,$kaydet_id));
                                                }


                                            }
                                        }

                                    }

                                }


echo "Başarıyla kayıt gerçekleşti";

                                }
                                ?>

                                <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                    <div class="form-group">
                                        <label>Anket Seçiniz:</label>
                                        <select name="anket" id="anket" class="form-control select2">
                                            <?php
                                            $anket_liste=$db->listele("anket","*","durum=?",array(1));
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
                                        <label>Varlık Grubu Seçiniz:</label>
                                        <select name="varlik_grubu" id="varlik_grubu" class="form-control select2">
                                            <?php
                                            $varlik_ana_grup_liste=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                            if(count($varlik_ana_grup_liste)>0)
                                            {

                                                foreach ($varlik_ana_grup_liste as $varlik_ana_grup_blg)
                                                {
                                                    echo '<option value="'.$varlik_ana_grup_blg["id"].'">'.$varlik_ana_grup_blg["baslik_no"].' '.$varlik_ana_grup_blg["adi"].'</option>';
                                                }
                                            }
                                            ?>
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
                                    if(isset($_POST["anket"]) && isset($_POST["varlik_grubu"]))
                                    {
                                        $slect_degerler=array("U"=>"Uygun","UD"=>"Uygun Değil");
                                        ?>
                                            <form method="post" action="<?php $_SERVER['REQUEST_URI'];?>">


                                        <input type="hidden" value="<?php echo $_POST["anket"];?>" id="anket_id" name="anket_id">
                                        <input type="hidden" value="<?php echo $_POST["varlik_grubu"];?>" id="varlik_grubu_id" name="varlik_grubu_id">
                                <div class="table-responsive"><table class="table table-bordered table-sm">
    <thead style="font-size:8px;">
    <tr>
        <th colspan="3">Varlık Grubu Bilgileri</th>
        <th colspan="6">Uygulama ve Teknoloji Alanlarına Yönelik Güvenlik Tedbirleri</th>
        <th colspan="3">Sıkılaştırma Tedbirleri</th>
        <th rowspan="2">Kritiklik Derecesi</th>
    </tr>
    <tr>
        <th>Sıra</th>
        <th>Varlık Grubu No</th>
        <th>Varlık Grubu</th>
        <?php
        $uygulama_tedbir_basliklari=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?,?,?,?) AND durum=?",array('4.1','4.2','4.3','4.4','4.5','4.6',1));
        if(count($uygulama_tedbir_basliklari)>0)
        {
            foreach($uygulama_tedbir_basliklari as $tedbir_anabaslik)
            {
                echo '<th>'.$tedbir_anabaslik["baslik_no"].' '.$tedbir_anabaslik["baslik_adi"].'</th>';
            }
        }
        ?>
        <?php
        $uygulama_tedbir_basliklari2=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?) AND durum=?",array('5.1','5.2','5.3',1));
        if(count($uygulama_tedbir_basliklari2)>0)
        {
            foreach($uygulama_tedbir_basliklari2 as $tedbir_anabaslik2)
            {
                echo '<th>'.$tedbir_anabaslik2["baslik_no"].' '.$tedbir_anabaslik2["baslik_adi"].'</th>';
            }
        }
        ?>
    </tr>
    </thead>
                                        <tbody>
                                        <?php
                                       $varlik_alt_gruplari= $db->listele("varlik_alt_gruplari","*","ana_grup_id=? AND durum=?",array($_POST["varlik_grubu"],1));
                                       if(count($varlik_alt_gruplari)>0)
                                       {
                                           foreach ($varlik_alt_gruplari as $s=>$alt_grup)
                                           {
                                               echo '<tr style="font-size: 8px;">';
                                               echo '<td>'.($s+1).'</td>';
                                               echo '<td>'.$alt_grup["grup_no"].'</td>';
                                               echo '<td>'.$alt_grup["grup_adi"].'</td>';
                                               if(count($uygulama_tedbir_basliklari)>0)
                                               {
                                                   foreach($uygulama_tedbir_basliklari as $tedbir_anabaslik)
                                                   {
                                                      $varlik_tedbir_uygulanabilirlik_bilgi= $db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND varlik_grubu_id=? AND tedbir_ana_baslik=? AND durum=?",array($_POST["anket"],$alt_grup["id"],$tedbir_anabaslik["id"],1));

                                                       echo '<td><select  name="g'.$tedbir_anabaslik["id"].$alt_grup["id"].'" class="custom-select mr-sm-2">';
                                                       foreach($slect_degerler as $key=>$dgr)
                                                       {
                                                           $ek="";
                                                           if(count($varlik_tedbir_uygulanabilirlik_bilgi)>0)
                                                           {
                                                               if($varlik_tedbir_uygulanabilirlik_bilgi[0]["uygunluk"]==$key)
                                                               {
                                                                $ek="selected";
                                                               }
                                                           }
                                                           echo '<option value="'.$key.'" '.$ek.'>'.$dgr.'</option>';
                                                       }

                                                      echo '</select></td>';



                                                   }
                                               }

                                               if(count($uygulama_tedbir_basliklari2)>0)
                                               {
                                                   foreach($uygulama_tedbir_basliklari2 as $tedbir_anabaslik2)
                                                   {
                                                       $varlik_tedbir_uygulanabilirlik_bilgi2= $db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND varlik_grubu_id=? AND tedbir_ana_baslik=? AND durum=?",array($_POST["anket"],$alt_grup["id"],$tedbir_anabaslik2["id"],1));

                                                       echo '<td><select  name="g'.$tedbir_anabaslik2["id"].$alt_grup["id"].'" class="custom-select mr-sm-2">';
                                                       foreach($slect_degerler as $key=>$dgr)
                                                       {
                                                           $ek="";
                                                           if(count($varlik_tedbir_uygulanabilirlik_bilgi2)>0)
                                                           {
                                                               if($varlik_tedbir_uygulanabilirlik_bilgi2[0]["uygunluk"]==$key)
                                                               {
                                                                   $ek="selected";
                                                               }
                                                           }
                                                           echo '<option value="'.$key.'" '.$ek.'>'.$dgr.'</option>';
                                                       }
                                                       echo'</select></td>';
                                                   }
                                               }
                                               echo '<td>'.$alt_grup["kritik_derecesi"].'</td>';
                                               echo '</tr>';
                                           }
                                       }
                                        ?>

                                        </tbody>
                                    </table></div>
                                                <input type="submit" class="btn btn-block btn-success" value="KAYDET" name="kaydet_btn">
                                            </form>
                                        <?php

                                    }
                                    else
                                    {
                                        echo '<div class="alert alert-warning">Anket ve Varlık Grubu Seçiniz</div>';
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
                            <th>Sil</th>
                            <th>İndir</th>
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
                url: "fetch_data.php?islem=varlik_grubu_tedbir_uygunluk",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'anket_adi'},
                    {data: 'anket_tarihi'}



                ],
            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var anket_id = row.id;
                            var html = ` <button onclick='degerlendirmesil("${anket_id}")'  v-anket="${anket_id}" class="btn btn-error btn-sm"> Sil</button>`;
                            return html;
                        }, targets:3
                    },
                    {
                        render: function (data, type, row) {
                            var anket_id = row.id;
                            var html = ` <button onclick='dosyaindir("${anket_id}")'  v-anket="${anket_id}" class="btn btn-info btn-sm"> İndir</button>`;
                            return html;
                        }, targets: 4
                    }


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            var sss=setInterval(function() { $("#durum").load('oran_oku.php');},3000);
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=excel_kontrol_uygulanabilirlik",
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
                            url: "ajaxislemler.php?islem=excel_uygulanabilirlik",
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
function degerlendirmesil(anket_id)
{
    Swal.fire({
        title: 'Seçilen ankete ait varlık gruplarına yönelik tedbir uygulanabilirlik durumu değerlendirmesini silmek istiyor musunuz?',
        showDenyButton: true,
        confirmButtonText: 'Sil',
        denyButtonText: `Silme`,
        customClass: 'swal-wide3',
    }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
        $.ajax({
           type:'POST',
           url:'ajaxislemler.php?islem=varlik_tedbir_uygunluk_sil',
           data:'anketid='+anket_id,
            success:function(e)
            {
                Swal.fire({
                    title:'Başarılı',
                    icon:'success',
                    html:'Başarıyla silindi',
                    confirmButtonText: 'Kapat',


                }).then((result) => {
                    if (result.isConfirmed) {
                       window.location.href='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>'
                    }
                });


            }
        });

        } else if (result.isDenied) {
           window.location.href="<?php echo $_SERVER['PHP_SELF'];?>"
        }
    })
}
    function dosyaindir(anket_id)
    {

        $.ajax({
            type:'POST',
            url:'ajaxislemler.php?islem=varlik_tedbir_uygunluk_excel',
            data:'anketid='+anket_id,
            success:function(e)
            {
                Swal.fire({
                    title:'Başarılı',
                    icon:'success',
                    html:'<a href="'+e+'">İndir</a>',
                    confirmButtonText: 'Kapat',


                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>'
                    }
                });


            }
        });
    }
    function indir()
    {
        $.ajax({
            type:'POST',
            url:'ajaxislemler.php?islem=varlik_uygunluk_sablon',
            data:'durum=1',
            success:function(e)
            {
                Swal.fire({
                    title:'Başarılı',
                    icon:'success',
                    html:'<a href="'+e+'">İndir</a>',
                    confirmButtonText: 'Kapat',


                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>'
                    }
                });


            }
        });

    }

</script>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>

