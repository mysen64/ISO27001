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
                        $degerler=$db->listele("is_paketleri","*","id=?",array($_GET["id"]));
                        if(count($degerler)>0)
                        {
                            $paket_no_eski=$degerler[0]["paket_no"];
                            $paket_adi_eski=$degerler[0]["paket_adi"];
                            $paket_faaliyet_eski=$degerler[0]["paket_faaliyet"];
                        }


                        ?>
                        <div class="col-md-12">
                            <section class="content-header">
                                <h3>
                                    Rehber Uygulama Yol Haritası İçin İş Paketi Güncelleme
                                </h3>
                                <ol class="breadcrumb">
                                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                                    <li class="active"> İş Paketi Güncelleme İşlemleri</li>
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
                                                        <label>İş Paket No:</label>
                                                        <input type="text" name="paket_no" class="form-control" value="<?php echo $paket_no_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>İş Paket Adı:</label>
                                                        <input type="text" name="paket_adi" class="form-control" value="<?php echo $paket_adi_eski;?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>İş Paketinin Kapsadığı Faaliyetler</label>
                                                        <textarea name="paket_faaliyet" class="form-control" rows="5"><?php echo $paket_adi_eski;?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="submit" id="guncelle" class=" btn btn-primary btn-block" name="guncelle" value="Güncelle">
                                                    </div>
                                                </form>
                                                <?php
                                                if(isset($_POST["guncelle"]))
                                                {
                                                    if(!empty($_POST["paket_no"]) && !empty($_POST["paket_adi"])  && !empty($_POST["paket_faaliyet"]) )
                                                    {
                                                        $paket_no=guvenlik($_POST["paket_no"]);
                                                        $paket_adi=guvenlik($_POST["paket_adi"]);
                                                        $paket_faaliyet=guvenlik($_POST["paket_faaliyet"]);
                                                        $is_paketleri_kontrol=$db->listele("is_paketleri","*","durum=? AND (paket_no=? OR paket_adi=?) AND id<>?",array(1,$paket_no,$paket_adi,$_GET["id"]));
                                                        if(count($is_paketleri_kontrol)>0)
                                                        {
                                                            sweet_mesaj("UYARI","warning","Paket no veya Paket adı kayıtlıdır.","");
                                                        }
                                                        else
                                                        {
                                                            $db->guncelle("is_paketleri","paket_no=?,paket_adi=?,paket_faaliyet=?,deg_bilgi=?",array($paket_no,$paket_adi,$paket_faaliyet,deg_bilgi_getir($db),$_GET["id"]),"id=?");
                                                            sweet_mesaj("BAŞARILI","success","Başarıyla kayıt güncellendi",htmlspecialchars($_SERVER["PHP_SELF"]));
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

                    break;
                case 'sil':
                    if(isset($_GET["id"]) && is_numeric($_GET["id"]))
                    {
                        $degerler=$db->listele("is_paketleri","*","id=?",array($_GET["id"]));
                        if(count($degerler)>0)
                        {
                            $paket_no_eski=$degerler[0]["paket_no"];
                            $paket_adi_eski=$degerler[0]["paket_adi"];
                            $paket_faaliyet_eski=$degerler[0]["paket_faaliyet"];
                        }


                        ?>
                        <div class="col-md-12">
                            <section class="content-header">
                                <h3>
                                    Rehber Uygulama Yol Haritası İçin İş Paketi Silme
                                </h3>
                                <ol class="breadcrumb">
                                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                                    <li class="active"> İş Paketi Silme İşlemleri</li>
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
                                                            <span class=""><?php echo $paket_no_eski;?> Numaralı <?php echo $paket_adi_eski;?> iş paketini silmek istiyor musunuz?</span>
                                                            <p><input type="submit" id="sil_btn" class="btn btn-danger" value="SİL" name="sil_btn">
                                                                <button type="button" id="silme_btn" onclick="window.location.href='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>'" class="btn btn-success">SİLME</button></p>
                                                        </div>
                                                        <!-- /.info-box-content -->
                                                    </div>

                                                </form>
                                                <?php
                                                if(isset($_POST["sil_btn"]))
                                                {
                                                    $db->guncelle("is_paketleri","durum=?",array(0,$_GET["id"]),"id=?");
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
                        Rehber Uygulama Yol Haritası İçin İş Paketi Oluşturma
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> İş Paketi Oluşturma İşlemleri</li>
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
                                            <label>İş Paket No:</label>
                                            <input type="text" name="paket_no" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>İş Paket Adı:</label>
                                            <input type="text" name="paket_adi" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>İş Paketinin Kapsadığı Faaliyetler</label>
                                            <textarea name="paket_faaliyet" class="form-control" rows="5"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="kaydet" value="Kaydet">
                                        </div>
                                    </form>
                                    <?php
                                    if(isset($_POST["kaydet"]))
                                    {
                                        if(!empty($_POST["paket_no"]) && !empty($_POST["paket_adi"])  && !empty($_POST["paket_faaliyet"]) )
                                        {
                                            $paket_no=guvenlik($_POST["paket_no"]);
                                            $paket_adi=guvenlik($_POST["paket_adi"]);
                                            $paket_faaliyet=guvenlik($_POST["paket_faaliyet"]);
                                            $is_paketleri_kontrol=$db->listele("is_paketleri","*","durum=? AND (paket_no=? OR paket_adi=?)",array(1,$paket_no,$paket_adi));
                                            if(count($is_paketleri_kontrol)>0)
                                            {
                                                sweet_mesaj("UYARI","warning","Paket no veya Paket adı kayıtlıdır.","");
                                            }
                                            else
                                            {
                                                $db->ekle("is_paketleri","paket_no,paket_adi,paket_faaliyet,durum,kayit_bilgi","?,?,?,?,?",array($paket_no,$paket_adi,$paket_faaliyet,1,kayit_bilgi_getir($db)));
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
                            <th>Paket No</th>
                            <th>Paket Adı</th>
                            <th>Paket Faaliyeti</th>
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
                url: "fetch_data.php?islem=is_paketi",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'paket_no'},
                    {data: 'paket_adi'},
                    {data: 'paket_faaliyet'},


                ],
            "columnDefs":
                [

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



</script>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>

