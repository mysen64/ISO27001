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
        $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","id=?",array($id));
        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Alt Başlığı Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Alt Başlığı Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">

                                    <label>Tedbir Alt Başlığı </label>
                                    <input type="text" name="baslik" class="form-control" value="<?php echo $tedbir_baslik_bilgi[0]["baslik"];?>">
                                </div>
                                <div class="form-group">

                                    <label>Tedbir Kritiklik Derecesi </label>
                                    <select class="form-control select2" name="kritiklik_derecesi">
                                        <?php
                                        $degerler=array("1","2","3");
                                        $ek="";
                                        foreach($degerler as $deger)
                                            {
                                                $ek="";
                                                if($tedbir_baslik_bilgi[0]["kritik_derecesi"]==$deger)
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$deger.'" '.$ek.'>'.$deger.'</option>';
                                            }
                                        ?>
                                     
                                        
                                    </select>

                                </div>

                                <div class="form-group">
                                    <input type="submit" id="baslik_guncelle" class=" btn btn-primary" name="baslik_guncelle" value="Güncelle">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["baslik_guncelle"]))
                            {
                                if( empty($_POST["baslik"]))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen Tüm alanları doldurunuz","");
                                }
                                else
                                {

                                    $baslik=guvenlik($_POST["baslik"]);
                                    $kayit_id=deg_bilgi_getir($db);
                                    $kritiklik_derecesi=guvenlik($_POST["kritiklik_derecesi"]);

                                    $tedbir_baslik_kontrol=$db->listele("tedbir_baslik","*","ana_baslik_id=? AND baslik=? AND durum=? AND id<>?",array($tedbir_baslik_bilgi[0]["ana_baslik_id"],$baslik,1,$id));
                                    if(count($tedbir_baslik_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("tedbir_baslik","baslik=?,kritik_derecesi=?,deg_bilgi=?",array($baslik,$kritiklik_derecesi,$kayit_id,$id),"id=?");
                                        if($sonuc)
                                        {
                                            sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt güncellendi","tedbir_alt_basligi.php");
                                        }
                                        else
                                        {
                                            sweet_mesaj("Uyarı!","warning","GÜncelleme işlemi başarısız","");

                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı!","warning","Tedbir Alt Başlığı eklidir","");

                                    }


                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ana Başlık</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>
                                    <th>Kritiklik Derecesi</th>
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
    $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","id=?",array($id));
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
                                    $tedbirler_kontrol=$db->listele("tedbirler","*","tedbir_baslik_id=? AND durum=?",array($id,1));
                                    if(count($tedbirler_kontrol)>0)
                                    {
                                        echo '<p style="font-size:16px;font-weight: bold;">Başlığa atanmış tedbirler de silinecektir.</p>';
                                    }
                                    echo $tedbir_baslik_bilgi[0]["baslik"];?> Başlığını silmek istiyor musunuz?</div>
                                <div class="form-group">
                                    <input type="submit" id="baslik_sil" class=" btn btn-danger" name="baslik_sil" value="SİL">
                                    <button type="button" id="baslik_silme" class=" btn btn-success" onclick="window.location.href='tedbir_alt_basligi.php'">SİLME</button>
                                </div>

                            </form>
                            <?php
                            if(isset($_POST["baslik_sil"]))
                            {
                                $kayit_id=deg_bilgi_getir($db);

                                $tedbir_kontrol=$db->listele("tedbirler","*","tedbir_baslik_id=? AND durum=?",array($id,1));
                                if(count($tedbir_kontrol)==0)
                                {
                                    $sonuc = $db->guncelle("tedbir_baslik", "durum=?", array(0, $id), "id=?");
                                    if ($sonuc) {
                                        sweet_mesaj("Başarılı", "success", "Başarılı bir şekilde kayıt silindi", "tedbir_alt_basligi.php");
                                    } else {
                                        sweet_mesaj("Uyarı!", "warning", "Kayıt Silme işlemi başarısız", "");

                                    }
                                }
                                else
                                {
                                    $sonuc = $db->guncelle("tedbir_baslik", "durum=?", array(0, $id), "id=?");
                                    foreach($tedbir_kontrol as $tbk)
                                    {
                                        $sonuc2=$db->guncelle("tedbirler", "durum=?", array(0, $tbk["id"]), "id=?");
                                    }
                                    sweet_mesaj("Başarılı", "success", "Başarılı bir şekilde kayıt silindi", "tedbir_alt_basligi.php");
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
                        Tedbir Alt Başlığı Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Alt Başlığı Ekleme Alanı</li>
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

                                    <label>Tedbir Ana Başlığı </label>
                                    <select class="form-control select2" name="ana_baslik">
                                        <?php
                                        $tedbir_ana_basliklar=$db->listele("tedbir_ana_baslik","*","durum=?",array(1));
                                        if(count($tedbir_ana_basliklar)>0)
                                        {
                                            foreach($tedbir_ana_basliklar as $tab)
                                            {
                                                echo '<option value="'.$tab["id"].'">'.$tab["baslik_adi"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <?php
                                for($i=0;$i<20;$i++)
                                {
                                    ?>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label>Tedbir Alt Başlığı </label>
                                                <input type="text" name="baslik[]" class="form-control" placeholder="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label>Tedbir Kritiklik Derecesi </label>
                                                <select class="form-control select2" name="kritiklik_derecesi[]">
                                                    <option value="0">Yok</option>';
                                                    <option value="1">1</option>';
                                                    <option value="2">2</option>';
                                                    <option value="3">3</option>';
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>




                                <div class="form-group">
                                    <input type="submit" id="baslik_ekle" class=" btn btn-primary" name="baslik_ekle" value="Kaydet">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["baslik_ekle"]))
                            {
                                $hata=array();
                                foreach ($_POST["baslik"] as $key=>$baslik)
                                {
                                    if(empty($baslik))
                                    {
                                        $hata[]=($key+1)." nolu başlık alanı boştur";
                                    }
                                }

                                if(empty($_POST["ana_baslik"]) || count($hata)==20)
                                {

                                    red_alert("Lütfen Tedbir Ana başlığını seçiniz veya en az bir alt başlık değeri giriniz");
                                }
                                else
                                {
                                    $kayit_id=kayit_bilgi_getir($db);
                                    foreach ($_POST["baslik"] as $key=>$baslik)
                                    {
                                        if(!empty($baslik))
                                        {
                                            $tedbir_ana_baslik_bilgi=$db->listele("tedbir_ana_baslik","*","id=?",array($_POST["ana_baslik"]));
                                            $tedbir_alt_basliklar=$db->listele("tedbir_baslik","*","durum=? AND ana_baslik_id=?",array(1,$_POST["ana_baslik"]));
                                            if(count($tedbir_alt_basliklar)>0)
                                            {
                                                $enbuyuk=0;
                                                foreach ($tedbir_alt_basliklar as $tab)
                                                {
                                                    $baslik_parcali=explode(".",$tab["baslik_no"]);
                                                    if($enbuyuk<trim($baslik_parcali[2]))
                                                    {
                                                        $enbuyuk=trim($baslik_parcali[2]);
                                                    }
                                                }
                                                $baslik_no=$tedbir_ana_baslik_bilgi[0]["baslik_no"].'.'.($enbuyuk+1);
                                            }
                                            else
                                            {

                                                $baslik_no=$tedbir_ana_baslik_bilgi[0]["baslik_no"].'.1';
                                            }



                                            $kritiklik_derecesi=guvenlik($_POST["kritiklik_derecesi"][$key]);

                                            $tedbir_baslik_kontrol=$db->listele("tedbir_baslik","*","ana_baslik_id=? AND baslik=? AND durum=?",array($_POST["ana_baslik"],$baslik,1));
                                            if(count($tedbir_baslik_kontrol)==0)
                                            {
                                                $sonuc=$db->ekle("tedbir_baslik","ana_baslik_id,baslik_no,baslik,kritik_derecesi	,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["ana_baslik"],$baslik_no,$baslik,$kritiklik_derecesi,1,$kayit_id));
                                                if($sonuc)
                                                {
                                                    sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt gerçekleşti","tedbir_alt_basligi.php");
                                                }
                                                else
                                                {
                                                    sweet_mesaj("Uyarı!","warning","Kayıt Oluşturma işlemi başarısız","");

                                                }
                                            }
                                            else
                                            {
                                                sweet_mesaj("Uyarı!","warning","Tedbir Alt Başlığı eklidir","");

                                            }
                                        }
                                    }




                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ana Başlık</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>
                                    <th>Kritiklik Derecesi</th>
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
                url:"fetch_data.php?islem=tedbir_alt_baslik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'baslik_adi'},
                    {data:'baslik_no'},
                    {data:'baslik'},
                    {data:'kritik_derecesi'}

                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=`${row.anabaslik_no} ${row.baslik_adi}`;

                            return html;
                        },targets:1
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:5
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:6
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