<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            İç Denetim Ek-A Soru işlemleri
            <small> İç Denetim Ek-A Soru işlemleri Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> İç Denetim Ek-A Soru işlemleri</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title"> İç Denetim Ek-A Soru Ekleme Alanı</h3>

                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                    <div class="row">

                        <!-- /.col -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Excel Dosya</label>
                                <input type="file" name="excel_file" style="form-control">
                            </div>
                        </div>

                        <!-- /.col -->
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <input type="submit" name="kaydet" class="btn btn-success btn-block" value="Kaydet">
                        </div>
                    </div>
                </form>
                <?php

                if(isset($_POST["kaydet"]))
                {
                    if(isset($_FILES["excel_file"]["name"]) && !yasakli_kontrol($_FILES["excel_file"]["name"]))
                    {
                        $uzantilar_kabul=array("xls","xlsx");
                        $boyut=$_FILES["excel_file"]["size"];
                        $file_name_array=explode(".",$_FILES["excel_file"]["name"]);
                        $uzanti=end($file_name_array);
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
                            if(move_uploaded_file($_FILES["excel_file"]["tmp_name"],$fulldosya)>0)
                            {
                                require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                                if ( $xlsx = SimpleXLSX::parse($fulldosya))
                                {
                                    $sheets=$xlsx->sheetNames();

                                    $dim = $xlsx->dimension(1);
                                    $num_cols = $dim[0];//tablo başlığı sütunlar
                                    $num_rows = $dim[1];//satırlar
                                    $datas=$xlsx->rows(1);
                                    $gecerli_kategori="";
                                    for($row_count=0;$row_count<$num_rows;$row_count++)
                                    {
                                        $ust_madde=trim($datas[$row_count][0]);
                                        $madde=trim($datas[$row_count][1]);
                                        $kontrol_ismi=trim($datas[$row_count][2]);
                                        $amac=trim($datas[$row_count][3]);
                                        if( empty($madde) || empty($kontrol_ismi) || empty($ust_madde))
                                        {
                                            break;
                                        }
                                        else
                                        {
                                            if(empty($amac))
                                            {
                                                $amac="Bilinmiyor";
                                            }
                                            $anamadde_kat_kontrol=$db->listele("ic_tetkik_standart_eka_ana_madde","*","madde= ? AND durum=?",array($ust_madde,1));
                                            if(count($anamadde_kat_kontrol)>0)
                                            {
                                                $ortamadde_kat_kontrol=$db->listele("ic_tetkik_standart_eka_orta_madde","*","madde= ? AND durum=? AND ana_madde_id=?",array($madde,1,$anamadde_kat_kontrol[0]["id"]));
                                                if(count($ortamadde_kat_kontrol)==0)
                                                {
                                                    $db->ekle("ic_tetkik_standart_eka_orta_madde","madde,kontrol_ismi,ana_madde_id,amac,durum,kayit_bilgi","?,?,?,?,?,?",array($madde,$kontrol_ismi,$anamadde_kat_kontrol[0]["id"],$amac,1,1));
                                                }
                                                else
                                                {
                                                    echo $madde." kayıtlıdır<br>";
                                                }


                                            }
                                            else
                                            {
                                                echo $ust_madde." bulunamadı<br>";
                                            }
                                        }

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
                <!-- /.row -->
            </div>
            <!-- /.box-body -->

        </div>

    </section>

    <!-- Main content -->

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Standart Alt Madde Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Ana Maddesi</th>
                        <th>Madde</th>
                        <th>Kontrol İsmi</th>
                        <th>Amaç</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $madde_tablo=$db->listele("ic_tetkik_standart_eka_orta_madde","*","durum=?",array(1));
                    if(count($madde_tablo)>0)
                    {
                        foreach($madde_tablo as $st)
                        {
                            $maddeana=$db->listele("ic_tetkik_standart_eka_ana_madde","*","id=?",array($st["ana_madde_id"]));
                            echo '<tr>';
                            echo '<td>'.$maddeana[0]["madde"].'</td>';
                            echo '<td>'.$st["madde"].'</td>';
                            echo '<td>'.$st["kontrol_ismi"].'</td>';
                            echo '<td>'.$st["amac"].'</td>';
                            echo '<td><a class="btn btn-link" href="ic_denetim_standart_alt_madde.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Ana Maddesi</th>
                        <th>Madde</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </tfoot>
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
                <p>iç Denetim Standart Ana Maddesini Silmek İstiyor musunuz?</p>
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
                    url:"sil.php?islem=ic_denetim_saltm",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="ic_denetim_standart_alt_madde.php";
                        })

                    }

                })
            })
        })

    });

    $("#anamadde").change(function(){
        $.ajax({
            url:"ajaxislemler.php?islem=altmaddegetir",
            data:"anamaddeid="+$("#anamadde").val(),
            method:"POST",
            success:function(e)
            {

                $("#altmadde").html();
                $("#altmadde").html(e);

            }

        })
    });

</script>
