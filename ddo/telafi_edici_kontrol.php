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
                        $id=$_GET["id"];
                        $telafi_edici_kontrol_bilgii=$db->listele("telafi_edici_kontrol","*","id=?",array(intval($id)));
                        if(count($telafi_edici_kontrol_bilgii)>0)
                        {
                            $tanim_eski=$telafi_edici_kontrol_bilgii[0]["tanim"];
                            $nitelik_eski=$telafi_edici_kontrol_bilgii[0]["nitelik"];
                            $tekrar_zaman_aralik_eski=$telafi_edici_kontrol_bilgii[0]["tekrar_zaman_aralik"];
                            $tedbir_id_eski=$telafi_edici_kontrol_bilgii[0]["tedbir_id"];
                            $guvenlik_tedbir_eski=$telafi_edici_kontrol_bilgii[0]["guvenlik_tedbir"];
                            $riskler_eski=$telafi_edici_kontrol_bilgii[0]["riskler"];
                            $gerekcesi_eski=$telafi_edici_kontrol_bilgii[0]["gerekcesi"];
                            $dogrulama_yontemi_eski=$telafi_edici_kontrol_bilgii[0]["dogrulama_yontemi"];

                        }


                        ?>
                        <div class="col-md-12">
                            <section class="content-header">
                                <h3>
                                    Telafi Edici Kontrol Güncelleme
                                </h3>
                                <ol class="breadcrumb">
                                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                                    <li class="active">Telafi Edici Kontrol Güncelleme İşlemleri</li>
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
                                                        <label>Telafi Edici Kontrolün Tanımı</label>
                                                        <input type="text" name="tanim" class="form-control" value="<?php echo $tanim_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Telafi Edici Kontrolün Niteliği (Geçici / Kalıcı):</label>
                                                        <select name="nitelik" class="form-control select2">
                                                            <?php
                                                            $degerler=array("Geçici","Kalıcı");
                                                            foreach ($degerler as $deger)
                                                                {
                                                                    $ek="";
                                                                    if($deger==$nitelik_eski)
                                                                        {
                                                                            $ek="selected";
                                                                        }
                                                                    echo ' <option value="'.$deger.'" '.$ek.'>'.$deger.'</option>';
                                                                }
                                                            ?>


                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Telafi Edici Kontrolün Geçici Olması Durumunda Planlanan Uygulama Zaman Aralığı</label>
                                                        <input type="text" name="aralik" class="form-control" value="<?php echo $tekrar_zaman_aralik_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>İlişkili Güvenlik Tedbiri Madde Numarası</label>
                                                        <select name="iliskili_tedbir" class="form-control select2">
                                                            <?php
                                                            $tedbirler=$db->listele("tedbirler","*","durum=?",array(1));
                                                            if(count($tedbirler)>0)
                                                            {
                                                                foreach($tedbirler as $tedbir)
                                                                {
                                                                    $ek2="";
                                                                    if($tedbir["id"]==$tedbir_id_eski)
                                                                        {
                                                                            $ek2="selected";
                                                                        }
                                                                    echo '<option value="'.$tedbir["id"].'" '.$ek2.'>'.$tedbir["tedbir_no"].' '.$tedbir["tedbir_adi"].'</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>İlişkili Güvenlik Tedbiri Gereklilikleri</label>
                                                        <input type="text" name="gereklilikler" class="form-control" value="<?php echo $guvenlik_tedbir_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>İlişkili Güvenlik Tedbirinin Uygulanamamasından Kaynaklanan Riskler</label>
                                                        <input type="text" name="riskler" class="form-control" value="<?php echo $riskler_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>İlişkili Güvenlik Tedbirinin Uygulanamamasının Gerekçeleri</label>
                                                        <input type="text" name="gerekceler" class="form-control" value="<?php echo $gerekcesi_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Telafi Edici Kontrolün Doğrulama Yöntemi</label>
                                                        <input type="text" name="yontem" class="form-control" value="<?php echo $dogrulama_yontemi_eski;?>">
                                                    </div>


                                                    <div class="form-group">
                                                        <input type="submit" id="sec" class=" btn btn-primary btn-block" name="guncelle" value="Güncelle">
                                                    </div>
                                                </form>
                                                <?php
                                                if(isset($_POST["guncelle"]))
                                                {
                                                    if(!empty($_POST["tanim"]) && !empty($_POST["iliskili_tedbir"]))
                                                    {
                                                        $tanim=guvenlik($_POST["tanim"]);
                                                        $nitelik=guvenlik($_POST["nitelik"]);
                                                        $aralik=guvenlik($_POST["aralik"]);
                                                        $iliskili_tedbir=guvenlik($_POST["iliskili_tedbir"]);
                                                        $gereklilikler=guvenlik($_POST["gereklilikler"]);
                                                        $riskler=guvenlik($_POST["riskler"]);
                                                        $gerekceler=guvenlik($_POST["gerekceler"]);
                                                        $yontem=guvenlik($_POST["yontem"]);



                                                        $telafi_edici_kontrol_kontrol=$db->listele("telafi_edici_kontrol","*","durum=? AND tanim=? AND id<>?",array(1,$tanim,$_GET["id"]));
                                                        if(count($telafi_edici_kontrol_kontrol)>0)
                                                        {
                                                            sweet_mesaj("UYARI","warning","Telafi Edici Kontrol kayıtlıdır.","");
                                                        }
                                                        else
                                                        {
                                                            $db->guncelle("telafi_edici_kontrol","tanim=?,nitelik=?,tekrar_zaman_aralik=?,tedbir_id=?,guvenlik_tedbir=?,riskler=?,gerekcesi=?,dogrulama_yontemi=?,deg_bilgi=?",array($tanim,$nitelik,$aralik,$iliskili_tedbir,$gereklilikler,$riskler,$gerekceler,$yontem,deg_bilgi_getir($db),$_GET["id"]),"id=?");
                                                            sweet_mesaj("BAŞARILI","success","Başarıyla güncelleme gerçekleşti",htmlspecialchars($_SERVER["PHP_SELF"]));
                                                        }

                                                    }
                                                    else
                                                    {
                                                        sweet_mesaj("UYARI","warning","Tüm alanları doldurunuz","");
                                                    }
                                                }
                                                ?>


                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </section>


                        </div>
                        <?php
                    }

                    break;
                case 'sil':
                    if(isset($_GET["id"]) && is_numeric($_GET["id"]))
                    {
                        $id=$_GET["id"];
                        $telafi_edici_kontrol_bilgii=$db->listele("telafi_edici_kontrol","*","id=?",array(intval($id)));
                        if(count($telafi_edici_kontrol_bilgii)>0)
                        {
                            $tanimb=$telafi_edici_kontrol_bilgii[0]["tanim"];
                        }


                        ?>
                        <div class="col-md-12">
                            <section class="content-header">
                                <h3>
                                    Telafi Edici Kontrol Silme
                                </h3>
                                <ol class="breadcrumb">
                                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                                    <li class="active"> Telafi Edici Kontrol Silme İşlemleri</li>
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
                                                            <span class=""><b><?php echo $tanimb;?> </b>tanımlı telafi edici kontrolü silmek istiyor musunuz?</span>
                                                            <p><input type="submit" id="sil_btn" class="btn btn-danger" value="SİL" name="sil_btn">
                                                                <button type="button" id="silme_btn" onclick="window.location.href='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>'" class="btn btn-success">SİLME</button></p>
                                                        </div>
                                                        <!-- /.info-box-content -->
                                                    </div>

                                                </form>
                                                <?php
                                                if(isset($_POST["sil_btn"]))
                                                {
                                                    $db->guncelle("telafi_edici_kontrol","durum=?",array(0,$_GET["id"]),"id=?");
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
                        Telafi Edici Kontrol Oluşturma
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Telafi Edici Kontrol Oluşturma İşlemleri</li>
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
                                            <label>Telafi Edici Kontrolün Tanımı</label>
                                            <input type="text" name="tanim" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Telafi Edici Kontrolün Niteliği (Geçici / Kalıcı):</label>
                                            <select name="nitelik" class="form-control select2">
                                                <option value="Geçici">Geçici</option>
                                                <option value="Kalıcı">Kalıcı</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Telafi Edici Kontrolün Geçici Olması Durumunda Planlanan Uygulama Zaman Aralığı</label>
                                            <input type="text" name="aralik" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>İlişkili Güvenlik Tedbiri Madde Numarası</label>
                                            <select name="iliskili_tedbir" class="form-control select2">
                                                <?php
                                                $tedbirler=$db->listele("tedbirler","*","durum=?",array(1));
                                                if(count($tedbirler)>0)
                                                {
                                                    foreach($tedbirler as $tedbir)
                                                    {
                                                        echo '<option value="'.$tedbir["id"].'">'.$tedbir["tedbir_no"].' '.$tedbir["tedbir_adi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>İlişkili Güvenlik Tedbiri Gereklilikleri</label>
                                            <input type="text" name="gereklilikler" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>İlişkili Güvenlik Tedbirinin Uygulanamamasından Kaynaklanan Riskler</label>
                                            <input type="text" name="riskler" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>İlişkili Güvenlik Tedbirinin Uygulanamamasının Gerekçeleri</label>
                                            <input type="text" name="gerekceler" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Telafi Edici Kontrolün Doğrulama Yöntemi</label>
                                            <input type="text" name="yontem" class="form-control">
                                        </div>


                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="kaydet" value="Kaydet">
                                        </div>
                                    </form>
                                    <?php
                                    if(isset($_POST["kaydet"]))
                                    {
                                        if(!empty($_POST["tanim"]) && !empty($_POST["nitelik"])  && !empty($_POST["iliskili_tedbir"]))
                                        {
                                            $tanim=guvenlik($_POST["tanim"]);
                                            $nitelik=guvenlik($_POST["nitelik"]);
                                            $aralik=guvenlik($_POST["aralik"]);
                                            $iliskili_tedbir=guvenlik($_POST["iliskili_tedbir"]);
                                            $gereklilikler=guvenlik($_POST["gereklilikler"]);
                                            $riskler=guvenlik($_POST["riskler"]);
                                            $gerekceler=guvenlik($_POST["gerekceler"]);
                                            $yontem=guvenlik($_POST["yontem"]);



                                            $telafi_edici_kontrol_kontrol=$db->listele("telafi_edici_kontrol","*","durum=? AND tanim=?",array(1,$tanim));
                                            if(count($telafi_edici_kontrol_kontrol)>0)
                                            {
                                                sweet_mesaj("UYARI","warning","Telafi Edici Kontrol kayıtlıdır.","");
                                            }
                                            else
                                            {
                                                $db->ekle("telafi_edici_kontrol","tanim,nitelik,tekrar_zaman_aralik,tedbir_id,guvenlik_tedbir,riskler,gerekcesi,dogrulama_yontemi,durum,kayit_bilgi","?,?,?,?,?,?,?,?,?,?",array($tanim,$nitelik,$aralik,$iliskili_tedbir,$gereklilikler,$riskler,$gerekceler,$yontem,1,kayit_bilgi_getir($db)));
                                                sweet_mesaj("BAŞARILI","success","Başarıyla kayıt gerçekleşti",htmlspecialchars($_SERVER["PHP_SELF"]));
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
        ?>

        <div class="col-md-12">
            <div class="box">
                <div class="box-body">
                    <table class="table table-bordered table-striped datatables">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Telafi edici Kontrol Tanımı</th>
                            <th>Tedbir No</th>
                            <th>Görüntüle</th>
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
                url: "fetch_data.php?islem=telafi_edici_kontrol",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'tanim'},
                    {data: 'tedbir_no'}


                ],
            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var id = row.id;
                            var html = ` <button v-data="${id}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir(${id});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            return html;
                        }, targets: 3
                    },

                    {
                        render: function (data, type, row) {
                            var id = row.id;
                            var html = ` <a href="<?php echo $_SERVER['PHP_SELF'];?>?islem=guncelle&id=${id}" class="btn btn-success">Güncelle</a>`;
                            return html;
                        }, targets: 4
                    },
                    {
                        render: function (data, type, row) {
                            var id = row.id;
                            var html = ` <a href="<?php echo $_SERVER['PHP_SELF'];?>?islem=sil&id=${id}" class="btn btn-warning">Sil</a>`;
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
            url:'ajaxislemler.php?islem=ekc5_raporu',
            type: 'POST',
            data:'id='+dta,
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
<?php
require_once 'footer.php';
require_once 'foot.php';
?>

