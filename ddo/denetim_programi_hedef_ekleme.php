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
                        Denetime Programı için Hedef Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetime Programı için Hedef Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php

                            if(isset($_POST["ekle"]))
                            {
                                $hedefler_dizi=array();
                                foreach ($_POST["hedef"] as $hedef)
                                {
                                    $hedef_degeri=guvenlik($hedef);
                                    if(!empty($hedef_degeri))
                                    {
                                        $hedefler_dizi[]=$hedef_degeri;
                                    }
                                }
                                if(count($hedefler_dizi)==0)
                                {
                                    sweet_mesaj("UYARI!","warning","Lütfen Tüm alanları doldurunuz","");
                                }
                                else
                                {
                                    $uyari_mesajlar_dizi=array();
                                    $kayit_bilgi=kayit_bilgi_getir($db);
                                    $s_olumlu=0;
                                    foreach ($hedefler_dizi as $deger)
                                    {
                                        $kontrol_hedef=$db->listele("denetim_programi_hedef","*","hedef=?",array($deger));
                                        if(count($kontrol_hedef)==0)
                                        {
                                            $db->ekle("denetim_programi_hedef","hedef,durum,kayit_bilgi","?,?,?",array($deger,1,$kayit_bilgi));
                                            $s_olumlu++;
                                        }
                                        else
                                        {
                                            $uyari_mesajlar_dizi[]=$deger." Hedefi kayıtlıdır";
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
                                <?php
                                for($i=0;$i<5;$i++)
                                {
                                    ?>
                                    <div class="form-group">
                                        <label>Hedef Yazınız:</label>
                                        <textarea class="form-control" name="hedef[]" rows="5"></textarea>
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
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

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




</script>