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

    $denetim_personel_bilgi=$db->listele("denetim_personel_bilgi","*","id=?",array(intval($id)));
    if(count($denetim_personel_bilgi)>0)
    {
        $personel_bilgi=$db->listele("bilgi_alinan_personel","*","id=?",array($denetim_personel_bilgi[0]["personel_id"]));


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
                            if(isset($_POST["denetci_sil"]))
                            {
                                $denetci_id=guvenlik($_POST["denetci_id"]);

                                $sonuc222=$db->guncelle("denetim_personel_bilgi","durum=?",array(0,$denetci_id),"id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Personel  başarılı bir şekilde denetimden çıkarıldı",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="denetci_id" class="form-control" value="<?php echo $denetim_personel_bilgi[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo $personel_bilgi[0]["isim"].' '.$personel_bilgi[0]["soyisim"];?> isimli personeli denetimden çıkarmak  istiyor musunuz?
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="denetci_sil" name="denetci_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="denetci_silme" name="denetci_silme" class=" btn btn-succes">SİLME</button>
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
                        Denetime Bilgi Alınan Personel Atama
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetime Bilgi Alınan Personel Atama Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["kaydet"]))
                            {
                              if(isset($_POST["personeller"]) && isset($_POST["denetim"]))
                              { $uyari=array();
                                 $basari=0;
                                  foreach($_POST["personeller"] as $personel)
                                  {
                                    $kontrol=$db->listele("denetim_personel_bilgi","*","denetim_id=? AND personel_id=? AND durum=?",array($_POST["denetim"],$personel,1));
                                  if(count($kontrol)==0)
                                  {
                                      $db->ekle("denetim_personel_bilgi","denetim_id,personel_id,durum","?,?,?",array($_POST["denetim"],$personel,1));
                                      $basari++;
                                  }
                                  else
                                  {
                                      $bilgi_alinan_personel=$db->listele("bilgi_alinan_personel","*","durum=? AND id=?",array(1,$personel));
                                      $uyari[]=$bilgi_alinan_personel[0]["isim"]." ".$bilgi_alinan_personel[0]["soyisim"]." ( ".$bilgi_alinan_personel[0]["unvan"]." ) personeli denetime kayıtlıdır.";
                                  }

                                  }
                                  $basari_msj="";
                                  if($basari>0)
                                  {
                                      $basari_msj.="<p>Başarıyla personeller denetime atandı.</p>";
                                  }
                                  $hta_icrik="";
                                  if(count($uyari)>0)
                                  {
                                      foreach($uyari as $u)
                                      {
                                          $hta_icrik.='<p>'.$u.'</p>';
                                      }
                                  }
                                  sweet_mesaj("BAŞARILI","success",$basari_msj.$hta_icrik,htmlspecialchars($_SERVER["PHP_SELF"]));

                              }
                              else
                              {
                                  sweet_mesaj("UYARI","warning","Tüm alanları doldurunuz","");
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
                                <div class="form-group">
                                    <label>Personel Seçiniz:</label>
                                    <select name="personeller[]" id="denetciler" class="form-control select2" multiple="multiple">
                                        <?php
                                        $denetciler=$db->listele("bilgi_alinan_personel","*","durum=?",array(1));
                                        if(count($denetciler)>0)
                                        {
                                            foreach ($denetciler as $denetci)
                                            {
                                                echo '<option value="'.$denetci["id"].'">'.$denetci["isim"].' '.$denetci["soyisim"].' ('.$denetci["unvan"].')</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="kaydet" class=" btn btn-primary btn-block" name="kaydet" value="Kaydet">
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
                                    <th>İsim</th>
                                    <th>Soyisim</th>
                                    <th>Ünvan</th>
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
                url: "fetch_data.php?islem=personel_denetim",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'isim'},
                    {data: 'soyisim'},
                    {data: 'unvan'}
                ],


            "columnDefs":
                [


                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 6
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>