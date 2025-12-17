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

    case 'sil':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);

        $varlik_tedbir_iliskisi_bilgii=$db->listele("varlik_tedbir_iliskisi","*","id=?",array(intval($id)));

    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetimden Denetçi Çıkarma
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetimden Denetçi Çıkarma Alanı</li>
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

                                $sonuc222=$db->guncelle("varlik_tedbir_iliskisi","durum=?",array(0,$idd),"id=?");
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

                                    <input type="hidden" name="idd" class="form-control" value="<?php echo $varlik_tedbir_iliskisi_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo "Silmek İstiyor musunuz?";?>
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
                        Varlık Ana Gruplarına Denetim Sorusu Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Varlık Ana Gruplarına Denetim Sorusu Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php

                            if(isset($_POST["ekle"]))
                            {
                                $varlik_tedbir_iliskisi_kontrol=$db->listele("varlik_tedbir_iliskisi","*","durum=? AND varlik_id=? AND tedbir_id=?",array(1,$_POST["varlik_ana_grubu"],$_POST["tedbir_ana_baslik"]));
                                if(count($varlik_tedbir_iliskisi_kontrol)==0)
                                {
                                    $db->ekle("varlik_tedbir_iliskisi","varlik_id,tedbir_id,durum","?,?,?",array($_POST["varlik_ana_grubu"],$_POST["tedbir_ana_baslik"],1));
                                    sweet_mesaj("BAŞARILI","success","Başarıyla kaydedildi.",htmlspecialchars($_SERVER["PHP_SELF"]));
                                }
                                else
                                {
                                    sweet_mesaj("UYARI","warning","Varlık ile tedbirin ilişikisi vardır.","");
                                }
                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Varlık Ana Grubu Seçiniz:</label>
                                    <select name="varlik_ana_grubu" id="varlik_ana_grubu" class="form-control select2">
                                        <?php
                                        $varlik_ana_gruplari=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                        if(count($varlik_ana_gruplari)>0)
                                        {
                                            foreach ($varlik_ana_gruplari as $vag)
                                            {
                                                echo '<option value="'.$vag["id"].'">'.$vag["baslik_no"].' - '.$vag["adi"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tedbir Ana Başlığı Seçiniz:</label>
                                    <select name="tedbir_ana_baslik" id="tedbir_ana_baslik" class="form-control select2">
                                        <?php
                                        $tedbir_ana_basliklari=$db->listele("tedbir_ana_baslik","*","durum=?",array(1));
                                        if(count($tedbir_ana_basliklari)>0)
                                        {
                                            foreach ($tedbir_ana_basliklari as $tab)
                                            {
                                                echo '<option value="'.$tab["id"].'">'.$tab["baslik_no"].' - '.$tab["baslik_adi"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="ekle" class=" btn btn-primary btn-block" name="ekle" value="Kaydet">
                                </div>
                            </form>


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
                                    <th>Varlık</th>
                                    <th>Tedbir</th>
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
                url: "fetch_data.php?islem=varlik_tedbir_iliskisi",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'varlik'},
                    {data: 'tedbir'}


                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 3
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>