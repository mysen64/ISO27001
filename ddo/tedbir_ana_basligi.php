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
 $tedbir_ana_baslik_bilgi=$db->listele("tedbir_ana_baslik","*","id=?",array($id));
        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Ana Başlığı Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Ana Başlığı Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>Tedbir Ana Başlığı </label>
                                    <input type="text" name="baslik" class="form-control" value="<?php echo $tedbir_ana_baslik_bilgi[0]["baslik_adi"];?>">
                                </div>
                                <div class="form-group">
                                    <input type="submit" id="baslik_guncelle" class=" btn btn-primary" name="baslik_guncelle" value="Güncelle">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["baslik_guncelle"]))
                            {
                                if(empty($_POST["baslik"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {

                                    $baslik=guvenlik($_POST["baslik"]);
                                    $kayit_id=deg_bilgi_getir($db);

                                    $tedbir_ana_baslik_kontrol=$db->listele("tedbir_ana_baslik","*","baslik_adi=? AND durum=? AND id<>?",array($baslik,1,$id));
                                    if(count($tedbir_ana_baslik_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("tedbir_ana_baslik","baslik_adi=?,deg_bilgi=?",array($baslik,$kayit_id,$id),"id=?");
                                        if($sonuc)
                                        {
                                            sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt güncellendi","tedbir_ana_basligi.php");
                                        }
                                        else
                                        {
                                            sweet_mesaj("Uyarı!","warning","Kayıt Oluşturma işlemi başarısız","");

                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı!","warning","Tedbir Ana Başlığı eklidir","");

                                    }


                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>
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
    $tedbir_ana_baslik_bilgi=$db->listele("tedbir_ana_baslik","*","id=?",array($id));
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Ana Başlığı Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Ana Başlığı Silme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="alert alert-secondary">
                                    <?php
                                    $tedbir_baslik_kontrol=$db->listele("tedbir_baslik","*","ana_baslik_id=? AND durum=?",array($id,1));
                                    if(count($tedbir_baslik_kontrol)>0)
                                    {
                                        echo '<p style="font-size:16px;font-weight: bold;">Alt Başlıkları bulunmaktadır. Eğer silerseniz alt başlıklar ve başlıklara atanmış tedbirler de silinecektir.</p>';
                                    }
                                    echo $tedbir_ana_baslik_bilgi[0]["baslik_adi"];?> Başlığını silmek istiyor musunuz?</div>
                                <div class="form-group">
                                    <input type="submit" id="baslik_sil" class=" btn btn-danger" name="baslik_sil" value="SİL">
                                    <button type="button" id="baslik_silme" class=" btn btn-success" onclick="window.location.href='tedbir_ana_basligi.php'">SİLME</button>
                                </div>

                            </form>
                            <?php
                            if(isset($_POST["baslik_sil"]))
                            {
                                    $kayit_id=deg_bilgi_getir($db);

                                    $tedbir_baslik_kontrol=$db->listele("tedbir_baslik","*","ana_baslik_id=? AND durum=?",array($id,1));
                                    if(count($tedbir_baslik_kontrol)==0)
                                    {
                                        $sonuc = $db->guncelle("tedbir_ana_baslik", "durum=?", array(0, $id), "id=?");
                                        if ($sonuc) {
                                            sweet_mesaj("Başarılı", "success", "Başarılı bir şekilde kayıt silindi", "tedbir_ana_basligi.php");
                                        } else {
                                            sweet_mesaj("Uyarı!", "warning", "Kayıt Silme işlemi başarısız", "");

                                        }
                                    }
                                    else
                                        {
                                            $sonuc = $db->guncelle("tedbir_ana_baslik", "durum=?", array(0, $id), "id=?");
                                            foreach($tedbir_baslik_kontrol as $tbk)
                                                {
                                                    $sonuc2=$db->guncelle("tedbir_baslik", "durum=?", array(0, $tbk["id"]), "id=?");

                                                    $tedbirler_kontrol=$db->listele("tedbirler","*","tedbir_baslik_id=? AND durum=?",array($tbk["id"],1));
                                                   if(count($tedbirler_kontrol)>0)
                                                   {
                                                       foreach($tedbirler_kontrol as $tk)
                                                           {
                                                               $sonuc2=$db->guncelle("tedbirler", "durum=?", array(0, $tk["id"]), "id=?");
                                                           }
                                                   }
                                                }
                                            sweet_mesaj("Başarılı", "success", "Başarılı bir şekilde kayıt silindi", "tedbir_ana_basligi.php");
                                        }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>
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
                        Tedbir Ana Başlığı Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Ana Başlığı Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <?php

                                ?>
                                <div class="form-group">
                                    <label>Güvenlik Tedbiri Başlığı </label>
                                    <select class="form-control" name="tedbir_turu">
                                        <option value="3">VARLIK GRUPLARINA YÖNELİK GÜVENLİK TEDBİRLERİ</option>
                                        <option value="4">UYGULAMA VE TEKNOLOJİ ALANLARINA YÖNELİK GÜVENLİK TEDBİRLERİ</option>
                                        <option value="5">SIKILAŞTIRMA TEDBİRLERİ</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tedbir Ana Başlığı </label>
                                    <input type="text" name="baslik" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Bulgu Tablosu Kısaltması </label>
                                    <input type="text" name="kisaltma" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <input type="submit" id="baslik_ekle" class=" btn btn-primary" name="baslik_ekle" value="Kaydet">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["baslik_ekle"]))
                            {
                                if(empty($_POST["tedbir_turu"]) || empty($_POST["baslik"]) || empty($_POST["kisaltma"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {

                                    $numnbers=array(1,2,3,4,5,6,7,8,9);

                                    $tedbir_ana_basliklar=$db->listele("tedbir_ana_baslik","*","durum=? AND guvenlik_tedbiri_turu=?",array(1,$_POST["tedbir_turu"]));
                                    if(count($tedbir_ana_basliklar)>0)
                                    {
                                        $enbuyuk=0;
                                        foreach ($tedbir_ana_basliklar as $tab)
                                        {
                                            $baslik_parcali=explode(".",$tab["baslik_no"]);
                                            if($enbuyuk<trim($baslik_parcali[1]))
                                            {
                                                $enbuyuk=trim($baslik_parcali[1]);
                                            }

                                            $dgr=($enbuyuk+1);
                                            if(in_array($dgr,$numnbers))
                                            {
                                                $eklenecek="0".$dgr;
                                            }
                                            else
                                            {
                                                $eklenecek=$dgr;
                                            }
                                        }

                                        $baslik_no=$_POST["tedbir_turu"].".".$dgr;

                                    }
                                    else
                                    {
                                        $baslik_no=$_POST["tedbir_turu"].".1";

                                    }


                                    $baslik=guvenlik($_POST["baslik"]);
                                    $kisaltma=guvenlik($_POST["kisaltma"]);
                                    $kayit_id=kayit_bilgi_getir($db);

                                    $tedbir_ana_baslik_kontrol=$db->listele("tedbir_ana_baslik","*","(baslik_no=? OR baslik_adi=?) AND durum=?",array($baslik_no,$baslik,1));
                                    if(count($tedbir_ana_baslik_kontrol)==0)
                                    {
                                        $sonuc=$db->ekle("tedbir_ana_baslik","bulgu_kisaltmasi,baslik_no,baslik_adi,durum,kayit_bilgi,guvenlik_tedbiri_turu","?,?,?,?,?,?",array($kisaltma,$baslik_no,$baslik,1,$kayit_id,$_POST["tedbir_turu"]));
                                        if($sonuc)
                                        {
                                            sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt gerçekleşti",$_SERVER['PHP_SELF']);
                                        }
                                        else
                                        {
                                            sweet_mesaj("Uyarı!","warning","Kayıt Oluşturma işlemi başarısız","");

                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı!","warning","Tedbir Ana Başlığı eklidir","");

                                    }


                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>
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

        $('.datatables').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=tedbir_ana_baslik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'baslik_no'},
                    {data:'baslik_adi'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:3
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:4
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]






        } );

    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>