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
            if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
            {
                $id=base64_decode($_GET["id"]);
                $datas=$db->listele("denetim_programi_hedef_surec","*","id=?",array($id));
                $hedef_eski=$datas[0]["hedef_id"];
                $surec_eski=$datas[0]["surec"];
                ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetlenecek Süreç Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetlenecek Süreç Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php

                            if(isset($_POST["guncelle"]))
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
                                    $kayit_bilgi=deg_bilgi_getir($db);
                                    $s_olumlu=0;
                                    foreach ($surecler_dizi as $deger)
                                    {
                                        $kontrol_denetim_programi_hedef_surec=$db->listele("denetim_programi_hedef_surec","*","hedef_id=? AND surec=? AND durum=? AND id<>?",array($_POST["hedef"],$deger,1,$id));
                                        if(count($kontrol_denetim_programi_hedef_surec)==0)
                                        {
                                            $db->guncelle("denetim_programi_hedef_surec","hedef_id=?,surec=?,deg_bilgi=?",array($_POST["hedef"],$deger,$kayit_bilgi,$id),"id=?");
                                            $s_olumlu++;
                                        }
                                        else
                                        {
                                            $uyari_mesajlar_dizi[]=$deger." Süreci seçilen hedefte kayıtlıdır";
                                        }
                                    }
                                    if($s_olumlu>0)
                                    {
                                        sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kayıt veya kayıtlar güncellendi",htmlspecialchars($_SERVER["PHP_SELF"]));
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
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Hedef Seçiniz:</label>
                                    <select name="hedef" id="hedef" class="form-control select2">
                                        <?php
                                        $denetim_programi_hedef=$db->listele("denetim_programi_hedef","*","durum=?",array(1));
                                        if(count($denetim_programi_hedef)>0)
                                        {
                                            foreach ($denetim_programi_hedef as $hedef)
                                            {
                                                $ek="";
                                                if($hedef["id"]==$hedef_eski)
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$hedef["id"].'" '.$ek.'>'.$hedef["hedef"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <?php
                                for($i=0;$i<1;$i++)
                                {
                                    ?>
                                    <div class="form-group">
                                        <label>Süreç Yazınız:</label>
                                        <textarea class="form-control" name="surec[]" rows="5"><?php echo $surec_eski;?></textarea>
                                        </select>
                                    </div>
                                    <?php
                                }
                                ?>

                                <div class="form-group">
                                    <input type="submit" id="ekle" class=" btn btn-primary btn-block" name="guncelle" value="Güncelle">
                                </div>
                            </form>


                        </div>

                    </div>

                </section>



            </div>

        </div>
                <?php
            }
            break;
    case 'sil':
                if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
                {
                $id=base64_decode($_GET["id"]);
                $datas=$db->listele("denetim_programi_hedef_surec","*","id=?",array($id));
                $hedef_eski=$datas[0]["hedef_id"];
                $surec_eski=$datas[0]["surec"];

                $msj='<b>'.$datas[0]["surec"].' </b> sürecini silmek istiyor musunuz?';

    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Süreç Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Süreç Silme Alanı</li>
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

                                $sonuc222=$db->guncelle("denetim_programi_hedef_surec","durum=?,deg_bilgi=?",array(0,$kayit_id,$idd),"id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Hedef başarılı bir şekilde silindi",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="idd" class="form-control" value="<?php echo $datas[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo $msj;?>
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
                        Denetlenecek Süreç Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetlenecek Süreç Ekleme Alanı</li>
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
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Hedef Seçiniz:</label>
                                    <select name="hedef" id="hedef" class="form-control select2">
                                        <?php
                                        $denetim_programi_hedef=$db->listele("denetim_programi_hedef","*","durum=?",array(1));
                                        if(count($denetim_programi_hedef)>0)
                                        {
                                            foreach ($denetim_programi_hedef as $hedef)
                                            {
                                                echo '<option value="'.$hedef["id"].'">'.$hedef["hedef"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <?php
                                for($i=0;$i<10;$i++)
                                {
                                    ?>
                                    <div class="form-group">
                                        <label>Süreç Yazınız:</label>
                                        <textarea class="form-control" name="surec[]" rows="5"></textarea>
                                        </select>
                                    </div>
                                    <?php
                                }
                                ?>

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
                                    <th>Hedef</th>
                                    <th>Süreç</th>
                                    <th>Güncelle</th>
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
                url: "fetch_data.php?islem=denetim_programi_hedef_surec",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'hedef'},
                    {data: 'surec'}
                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-info btn-sm"> Güncelle</a>`;

                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 4
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>