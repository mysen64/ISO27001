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

        $varlik_tedbir_iliskisi_bilgii=$db->listele("varlik_grubu_tedbir","*","id=?",array(intval($id)));

        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetimdeki Tedbirleri Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetimki Tedbirleri Silme Alanı</li>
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

                                $sonuc222=$db->guncelle("varlik_grubu_tedbir","durum=?",array(0,$idd),"denetim_id=?");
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
                                        <?php echo "Denetimdeki tüm tedbirleri silmek İstiyor musunuz?";?>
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
                        Varlıklara Uygulanan Tedbirler
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Varlıklara Uygulanan Tedbirleri Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php


                            ?>
                            <div class="row">
                                <div class="col-md-3">
                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                        <div class="form-group">
                                            <label>Denetim Seçiniz:</label>
                                            <select name="denetim" id="denetim" class="form-control select2">
                                                <?php
                                                $denetimler=$db->listele("denetim","*","durum=?",array(1));
                                                if(count($denetimler)>0)
                                                {
                                                    echo '<option value="">Seçiniz</option>';
                                                    foreach ($denetimler as $dentim)
                                                    {
                                                        $ek='';
                                                        $ek= isset($_POST["denetim"]) && $_POST["denetim"]==$dentim["id"] ? 'selected' : '';
                                                        echo '<option value="'.$dentim["id"].'" '.$ek.'>'.$dentim["kurum_adi"].' - '.$dentim["denetim_tarihi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Varlık Ana Grubu Seçiniz:</label>
                                            <select name="varlik_ana_grubu" id="varlik_ana_grubu" class="form-control select2">
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Varlık Grubu Seçiniz:</label>
                                            <select name="varlik_alt_grubu" id="varlik_alt_grubu" class="form-control select2">

                                            </select>
                                        </div>


                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="Seçiniz">
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-9">
                                    <?php
                                    if(isset($_POST["sec"]))
                                    {

                                        if(isset($_POST["varlik_alt_grubu"]) && isset($_POST["varlik_ana_grubu"])  && isset($_POST["denetim"]))
                                        {
                                            ?>
                                            <script>
                                                $.ajax({
                                                    url:'ajaxislemler.php?islem=denetim_ana_gruplari_getir' ,
                                                    type:'POST',
                                                    data:'denetim_id=<?php echo $_POST["denetim"];?>&ana_grup_selected=<?php echo $_POST["varlik_ana_grubu"];?>',
                                                    success:function(e){
                                                        $("#varlik_ana_grubu").html(e);
                                                        $("#varlik_alt_grubu").html("");
                                                    }
                                                });
                                                $.ajax({
                                                    url:'ajaxislemler.php?islem=altgrupgetir_son' ,
                                                    type:'POST',
                                                    data:'ana_grup_id=<?php echo $_POST["varlik_ana_grubu"];?>&alt_grup_selected=<?php echo $_POST["varlik_alt_grubu"];?>',
                                                    success:function(e){
                                                        $("#varlik_alt_grubu").html(e);
                                                    }
                                                });
                                            </script>
                                        <?php

                                            $varlik_grubu_tedbir=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($_POST["denetim"],$_POST["varlik_alt_grubu"],1));
                                            $tedbir_diziler=array();
                                            if(count($varlik_grubu_tedbir)>0)
                                            {
                                                foreach($varlik_grubu_tedbir as $vgd)
                                                {
                                                    if(!in_array($vgd["tedbir_id"],$tedbir_diziler))
                                                    {
                                                        $tedbir_diziler[]=$vgd["tedbir_id"];
                                                    }

                                                }
                                            }

                                            ?>
                                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="ekleme_form">
                                                <input type="hidden" value="<?php echo $_POST["denetim"];?>" name="denetim2" id="denetim2">
                                                <input type="hidden" value="<?php echo $_POST["varlik_alt_grubu"];?>" id="varlik_alt_grubu2" name="varlik_alt_grubu2">
                                                <input type="hidden" value="<?php echo $_POST["varlik_ana_grubu"];?>" id="varlik_ana_grubu2" name="varlik_ana_grubu2">
                                                <div class="box box-solid">
                                                    <div class="box-header with-border">
                                                        <h3 class="box-title">Tedbir Ana Başlıkları</h3>
                                                    </div>
                                                    <!-- /.box-header -->
                                                    <div class="box-body">
                                                        <div class="box-group" id="accordion">
                                                            <?php
                                                            $tedbir_ana_basliklari=$db->listele("tedbir_ana_baslik","*","durum=?",array(1));
                                                            if(count($tedbir_ana_basliklari)>0)
                                                            {
                                                                foreach ($tedbir_ana_basliklari as $tab)
                                                                {
                                                                    ?>
                                                                    <div class="panel box box-success">
                                                                        <div class="box-header with-border">
                                                                            <h4 class="box-title">
                                                                                <a style="text-decoration: none;" class="text-black" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $tab["id"];?>">
                                                                                    <?php echo $tab["baslik_no"].' - '.$tab["baslik_adi"];?>
                                                                                </a>
                                                                            </h4>
                                                                        </div>
                                                                        <div id="collapse<?php echo $tab["id"];?>" class="panel-collapse collapse">
                                                                            <div class="box-body">
                                                                                <div class="nav-tabs-custom">
                                                                                    <ul class="nav nav-tabs">
                                                                                        <?php
                                                                                        $tedbir_alt_basliklari=$db->listele("tedbir_baslik","*","ana_baslik_id=? AND durum=?",array($tab["id"],1));
                                                                                        if(count($tedbir_alt_basliklari)>0)
                                                                                        {
                                                                                            foreach($tedbir_alt_basliklari as $ss=>$alt_baslik_bilgi)
                                                                                            {
                                                                                                $ek="";
                                                                                                if($ss==0)
                                                                                                {
                                                                                                    $ek='class="active"';

                                                                                                }
                                                                                                echo '<li '.$ek.'><a href="#tab_'.$alt_baslik_bilgi["id"].'" data-toggle="tab">'.$alt_baslik_bilgi["baslik_no"].' '.$alt_baslik_bilgi["baslik"].'</a></li>';

                                                                                            }
                                                                                        }
                                                                                        ?>
                                                                                    </ul>
                                                                                    <div class="tab-content">

                                                                                        <?php
                                                                                        if(count($tedbir_alt_basliklari)>0)
                                                                                        {
                                                                                            foreach($tedbir_alt_basliklari as $ss=>$alt_baslik_bilgi)
                                                                                            {
                                                                                                $ek2="";
                                                                                                if($ss==0)
                                                                                                {
                                                                                                    $ek2='active';

                                                                                                }
                                                                                                echo '<div class="tab-pane '.$ek2.'" id="tab_'.$alt_baslik_bilgi["id"].'">
                                                                            <h3>'.$alt_baslik_bilgi["baslik_no"].' '.$alt_baslik_bilgi["baslik"].' Tedbirleri</h3>
                                                                           <div class="form-group">';
                                                                                                $tedbirler=$db->listele("tedbirler","*","tedbir_baslik_id=? AND durum=?",array($alt_baslik_bilgi["id"],1));
                                                                                                if(count($tedbirler)>0)
                                                                                                {
                                                                                                    foreach($tedbirler as $tedbir)
                                                                                                    {
                                                                                                        $ekkk="";
                                                                                                        if(in_array($tedbir["id"],$tedbir_diziler))
                                                                                                        {
                                                                                                            $ekkk="checked";
                                                                                                        }
                                                                                                        echo '<div class="checkbox">
                                                                            <label>
                                                                              <input type="checkbox" name="tedbirler[]" value="'.$tedbir["id"].'" '.$ekkk.'>
                                                                             '.$tedbir["tedbir_adi"].'
                                                                            </label>
                                                                          </div>';
                                                                                                    }
                                                                                                }


                                                                                                echo '</div>
                                                                        </div>';

                                                                                            }
                                                                                        }
                                                                                        ?>


                                                                                        <!-- /.tab-pane -->
                                                                                    </div>
                                                                                    <!-- /.tab-content -->
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php

                                                                }
                                                            }
                                                            ?>
                                                            <!-- we are adding the .panel class so bootstrap.js collapse plugin detects it -->


                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                </div>
                                                <div class="form-group">
                                                    <input type="submit" id="ekle" class=" btn btn-primary btn-block" name="ekle" value="Kaydet">
                                                </div>
                                            </form>
                                            <script>
                                                $("#ekleme_form").submit(function(e){
                                                    $.ajax({
                                                        url:'ajaxislemler.php?islem=denetim_ana_gruplari_getir' ,
                                                        type:'POST',
                                                        data:'denetim_id='+ $("#denetim2").val()+'&ana_grup_selected='+$("#varlik_ana_grubu2").val(),
                                                        success:function(e){
                                                            $("#varlik_ana_grubu").html(e);
                                                            $("#varlik_alt_grubu").html("");
                                                        }
                                                    });
                                                    $.ajax({
                                                        url:'ajaxislemler.php?islem=altgrupgetir_son' ,
                                                        type:'POST',
                                                        data:'ana_grup_id='+$("#varlik_ana_grubu2").val()+'&alt_grup_selected='+$("#varlik_alt_grubu2").val(),
                                                        success:function(e){
                                                            $("#varlik_alt_grubu").html(e);
                                                        }
                                                    });
                                                    e.preventDefault();
                                                    $.ajax({
                                                        url:'ajaxislemler.php?islem=denetim_tedbir_ekle',
                                                        type:'POST',
                                                        data: $("#ekleme_form").serialize(),
                                                        success:function(e)
                                                        {
                                                            Swal.fire({
                                                                icon: 'success',
                                                                title: 'İşlem Sonucu',
                                                                text: e,
                                                                footer: '<a href="<?php echo $_SERVER['PHP_SELF'];?>">Ana Sayfaya Dön</a>'
                                                            });
                                                        }
                                                    });

                                                })
                                            </script>
                                            <?php
                                        }
                                        else
                                        {
                                            echo '<div class="alert alert-warning">Denetim ve Varlık Grubu Seçiniz</div>';
                                        }

                                    }
                                    ?>

                                </div>
                            </div>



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
                                    <th>Denetimdeki Tüm Tedbirleri Sil</th>
                                    <th>Varlık Grup Denetim Dosyası İndir</th>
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
                url: "fetch_data.php?islem=varlik_grubu_tedbirler",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'}

                ],


            "columnDefs":
                [


                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="<?php echo $_SERVER["PHP_SELF"];?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;;

                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="excel-varlık_grubu-tedbir.php?id=${idd}" class="btn btn-success btn-sm"> <i class="fa  fa-file-excel-o "></i> İndir</a>`;;

                            return html;
                        }, targets: 4
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
        $("#denetim").change(function(){
            $("#varlik_ana_grubu").html("");
            $("#varlik_alt_grubu").html("");
            if($("#denetim").val()!="")
            {
                $.ajax({
                    url:'ajaxislemler.php?islem=denetim_ana_gruplari_getir' ,
                    type:'POST',
                    data:'denetim_id='+ $("#denetim").val(),
                    success:function(e){
                        $("#varlik_ana_grubu").html(e);
                        $("#varlik_alt_grubu").html("");
                    }
                });
            }

        });
        $("#varlik_ana_grubu").change(function(){
            $("#varlik_alt_grubu").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=altgrupgetir_son' ,
                type:'POST',
                data:'ana_grup_id='+$("#varlik_ana_grubu").val(),
                success:function(e){
                    $("#varlik_alt_grubu").html(e);
                }
            });
        });
        $("#varlik_ana_grubu2").change(function(){
            $("#varlik_alt_grubu2").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=varligi_olan_alt_grup_select2' ,
                type:'POST',
                data:'ana_grup_id='+$("#varlik_ana_grubu2").val()+'&denetim_id='+$("#denetim2").val(),
                success:function(e){
                    $("#varlik_alt_grubu2").html(e);
                }
            });
        });
    });




</script>