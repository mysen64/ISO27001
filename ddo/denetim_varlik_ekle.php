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

    $denetim_varlik_bilgii=$db->listele("denetim_varlik","*","id=?",array(intval($id)));
    if(count($denetim_varlik_bilgii)>0)
    {
        $denetim_bilgi=$db->listele("denetim","*","id=?",array($denetim_varlik_bilgii[0]["denetim_id"]));
        $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($denetim_varlik_bilgii[0]["ana_grup_id"]));
        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($denetim_varlik_bilgii[0]["grup_id"]));
        $ana_grup_adi=$varlik_ana_grup_bilgi[0]["adi"];
        $grup_adi=$varlik_alt_gruplari_bilgi[0]["grup_adi"];
        $kurm_adi=$denetim_bilgi[0]["kurum_adi"];
        $denetim_tarihi=$denetim_bilgi[0]["denetim_tarihi"];

        $msj=$kurm_adi." kurumunda ".tarih_cevir($denetim_tarihi)." tarihinde yapıalcak olan denetiminden ".$ana_grup_adi." varlık ana grubunda bulunan ".$grup_adi." grubunu çıkarmak istiyor musunuz?";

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

                                $sonuc222=$db->guncelle("denetim_varlik","durum=?,deg_bilgi=?",array(0,$kayit_id,$idd),"id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Varlık Grubu başarılı bir şekilde denetimden çıkarıldı",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="idd" class="form-control" value="<?php echo $denetim_varlik_bilgii[0]["id"];;?>">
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
                        Denetime Varlık Grubu Atama
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetime Varlık Grubu Atama Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php

                            if(isset($_POST["grup_ekle"]))
                            {$uyari=array();
                                $basarili=0;

                                if(isset($_POST["gruplar"]) && isset($_POST["denetim"]))
                                {
                                    $denetim_id=guvenlik($_POST["denetim"]);
                                    $kayit_id=kayit_bilgi_getir($db);

                                    foreach($_POST["gruplar"] as $grup)
                                    {
                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($grup));
                                        $varlik_bilgi=$db->listele("varlik","*","grup_id=? AND durum=?",array($grup,1));
                                        $varlik_sayisi=count($varlik_bilgi);
                                        $varlik_ana_grup=$varlik_alt_gruplari_bilgi[0]["ana_grup_id"];
                                        $denetim_varlik_kontrol=$db->listele("denetim_varlik","*","denetim_id=? AND grup_id=? AND durum=?",array($denetim_id,$grup,1));
                                        if(count($denetim_varlik_kontrol)==0)
                                        {
                                            $denetim_varlik_kontrol=$db->ekle("denetim_varlik","denetim_id,ana_grup_id,grup_id,durum,kayit_bilgi,varlik_sayisi","?,?,?,?,?,?",array($denetim_id,$varlik_ana_grup,$grup,1,$kayit_id,$varlik_sayisi));
                                            $basarili++;
                                        }
                                        else
                                        {
                                            $uyari[]=$varlik_alt_gruplari_bilgi[0]["grup_adi"].' zaten denetimde bulunmaktadır';
                                        }
                                    }
                                    if($basarili>0)
                                    {
                                        sweet_mesaj("Başarılı!","success","Başarılı bir şekilde varlık grupları denetime atandı.","");
                                    }

                                }
                                else
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen En az bir adet grup seçiniz ve Denetim Seçiniz","");
                                }

                                if(count($uyari)>0)
                                {
                                    echo '<div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-warning"></i> Uyarı!</h4>';
                                    foreach($uyari as $uy)
                                    {
                                        echo '<p>'.$uy.'</p>';
                                    }
                                    echo '</div>';
                                }
                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Denetim Seçiniz:</label>
                                    <select name="denetim" id="denetim" class="form-control select2">
                                        <?php
                                        $denetimler=$db->listele("denetim","*","durum=?",array(1));
                                        if(count($denetimler)>0)
                                        {
                                            foreach ($denetimler as $denetim)
                                            {
                                                echo '<option value="'.$denetim["id"].'">'.$denetim["kurum_adi"].' ('.$denetim["denetim_tarihi"].')</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <label>Varlık Grubu Seçiniz:</label>
                                <div class="nav-tabs-custom">
                                    <ul class="nav nav-tabs">
                                        <?php
                                        $varlik_ana_gruplar=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                        if(count($varlik_ana_gruplar)>0)
                                        {
                                            foreach ($varlik_ana_gruplar as $key=>$varlik_ana_grup)
                                            {
                                                $active="";
                                                if($key==0)
                                                {
                                                    $active='class="active"';
                                                }
                                                echo '<li '.$active.'><a href="#tab_'.$varlik_ana_grup["id"].'" data-toggle="tab">'.$varlik_ana_grup["baslik_no"].' '.$varlik_ana_grup["adi"].'</a></li>';

                                            }
                                        }
                                        ?>

                                    </ul>
                                    <div class="tab-content">
                                        <?php

                                        foreach ($varlik_ana_gruplar as $key=>$varlik_ana_grup)
                                        {   $cvp="";
                                            $varlik_alt_gruplari=$db->listele("varlik_alt_gruplari","*","ana_grup_id=? AND durum=?",array($varlik_ana_grup["id"],1));


                                            if(count($varlik_alt_gruplari)>0)
                                            {
                                                $sinif="s-".$key;
                                                $cvp.='<div class="form-group" id="alt_grup'.$varlik_ana_grup["id"].'"><label>Hepsini seç</label><input type="checkbox" class="'.$sinif.'" name="gruplar'.$varlik_ana_grup["id"].'"  v-data="'.$sinif.'" value="0"></div>';
                                                foreach($varlik_alt_gruplari as $varlik_alt_grubu)
                                                {
                                                    $cvp.='<div class="form-group '.$sinif.'" id="alt_grup"><label><input type="checkbox" class="'.$sinif.'" name="gruplar[]" value="'.$varlik_alt_grubu["id"].'" >'.$varlik_alt_grubu["grup_adi"].'</label></div>';
                                                }
                                                ?>
                                                <?php

                                            }
                                            else
                                            {
                                                $cvp.='<div class="alert alert-warning">Varlık Grubu Bulunmamaktadır.</div>';
                                            }

                                            $active="";
                                            if($key==0)
                                            {
                                                $active='active';
                                            }
                                            echo '  <div class="tab-pane '.$active.'" id="tab_'.$varlik_ana_grup["id"].'">'.$cvp.'</div>';


                                        }
                                        ?>

                                        <!-- /.tab-pane -->
                                    </div>
                                    <!-- /.tab-content -->
                                </div>
                                <div class="form-group">
                                    <input type="submit" id="grup_ekle" class=" btn btn-primary btn-block" name="grup_ekle" value="Kaydet">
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
                                    <th>Denetlenen Kurum</th>
                                    <th>Denetleme Tarihi</th>
                                    <th>Varlık Ana Grubu</th>
                                    <th>Varlık Grubu Rolü</th>
                                    <th>Varlık Kritiklik Derecesi</th>
                                    <th>Varlık Sayısı</th>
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
                url: "fetch_data.php?islem=denetim_varlik",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'ana_grup_adi'},
                    {data: 'grup_adi'},
                    {data: 'kritik_derecesi'},
                    {data: 'toplam_varlik_sayisi'}



                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo $_SERVER["PHP_SELF"];?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 7
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });

$('.s-0').click(function (){
   if($(this).prop("checked"))
    {
        $('.s-0').attr("checked", true);
    }
   else

    {
        $('.s-0').attr("checked", false);
    }

});
    $('.s-1').click(function (){
        if($(this).prop("checked"))
        {
            $('.s-1').attr("checked", true);
        }
        else

        {
            $('.s-1').attr("checked", false);
        }

    });
    $('.s-2').click(function (){
        if($(this).prop("checked"))
        {
            $('.s-2').attr("checked", true);
        }
        else

        {
            $('.s-2').attr("checked", false);
        }

    });
    $('.s-3').click(function (){
        if($(this).prop("checked"))
        {
            $('.s-3').attr("checked", true);
        }
        else

        {
            $('.s-3').attr("checked", false);
        }

    });
    $('.s-4').click(function (){
        if($(this).prop("checked"))
        {
            $('.s-4').attr("checked", true);
        }
        else

        {
            $('.s-4').attr("checked", false);
        }

    });
    $('.s-5').click(function (){
        if($(this).prop("checked"))
        {
            $('.s-5').attr("checked", true);
        }
        else

        {
            $('.s-5').attr("checked", false);
        }

    });


</script>
