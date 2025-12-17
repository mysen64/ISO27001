<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Birim İşlemleri
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Birim Oluşturma</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);

        $birim_bilgi_dizi=$db->listele("birim","*","id=?",array($id));
        if(count($birim_bilgi_dizi)>0)
        {

            $adi=$birim_bilgi_dizi[0]["adi"];
            $ust_birim=$birim_bilgi_dizi[0]["ust_birim_id"];


        }
        if(isset($_POST["guncelle"]))
        {
            if(!empty($_POST["birim"]))
            {
                $trh=date("Y-m-d H:i:s");
                $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                if(count($kayit_bilgi)>0)
                {
                    $kb=$kayit_bilgi[0]["id"];
                }
                $birim=guvenlik(trim(ucwords_tr($_POST["birim"])));

                $birim_kontrol=$db->listele("birim","*","adi=? AND ust_birim_id=? AND durum=? AND id<>?",array($birim,$_POST["ustbirim"],1,$id));
                if(count($birim_kontrol)==0)
                {
                    $sonuc_ekleme=$db->guncelle("birim","adi=?,ust_birim_id=?,deg_id=?",array($birim,$_POST["ustbirim"],$kb,$id),"id=?");
                    if($sonuc_ekleme==1)
                    {
                        success_alert("Başarılı bir şekilde birim güncellendi");
                    }
                    else
                    {
                        red_alert("Birim güncellenemedi");
                    }
                }
                else
                {
                    warning_alert($birim." birimi kayıtlıdır.");
                }
            }

        }








        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Birim  Güncelleme Paneli</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">

                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Bağlı Olduğu Birim Seçimi</label>

                                    <select class="form-control select2" style="width: 100%;" name="ustbirim" id="ustbirim">
                                        <option value="0">Birim Yok</option>';
                                        <?php
                                        $birim_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($birim_kontrol)>0)
                                        {
                                            foreach($birim_kontrol as $d)
                                            {
                                                $brm_dizi=birim_hiyerarsi($db, $d["id"]);
                                                $brm_adi="";
                                                $s=0;
                                                foreach($brm_dizi as $ff)
                                                {
                                                    if(!empty($ff))
                                                    {
                                                        if($s==0)
                                                        {
                                                            $brm_adi=$ff;
                                                        }
                                                        else
                                                        {
                                                            $brm_adi.=" / ".$ff;
                                                        }
                                                        $s++;
                                                    }

                                                }
                                                $ek="";
                                                if($d["id"]==$ust_birim)
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$brm_adi.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Birim Adı</label>
                                        <input id="birim" name="birim" type="text" class="form-control" value="<?php echo $adi;?>">
                                    </div>
                                </div>
                            </div>




                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="guncelle" class="btn btn-success btn-block" value="Güncelle">
                            </div>
                        </div>
                    </form>

                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
    <?php
    }
    else
    {
    ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Birim Oluşturma Alanı </h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Bağlı Olduğu Birim Seçimi</label>

                                    <select class="form-control select2" style="width: 100%;" name="ustbirim" id="ustbirim">
                                        <option value="0">Birim Yok</option>';
                                        <?php
                                        $birim_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($birim_kontrol)>0)
                                        {
                                            foreach($birim_kontrol as $d)
                                            {
                                                $brm_dizi=birim_hiyerarsi($db, $d["id"]);
                                                $brm_adi="";
                                                $s=0;
                                                foreach($brm_dizi as $ff)
                                                {
                                                    if(!empty($ff))
                                                    {
                                                        if($s==0)
                                                        {
                                                            $brm_adi=$ff;
                                                        }
                                                        else
                                                        {
                                                            $brm_adi.=" / ".$ff;
                                                        }
                                                        $s++;
                                                    }

                                                }

                                                echo '<option value="'.$d["id"].'">'.$brm_adi.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Birim Adı</label>
                                        <table class="table table-bordered table-striped" id="eklenecek_tablo">
                                            <tr>
                                                <td>Birim Adı:</td>
                                                <td><input id="birim" name="birim[]" type="text" class="form-control"></td>
                                                <td><button type="button"  class="btn btn-danger inputsil" ><i  class="fa fa-minus"></i></button></td>
                                                <td><button type="button"  class="btn btn-success inputekle" ><i  class="fa fa-plus"></i></button></td>
                                            </tr>
                                        </table>

                                    </div>
                                </div>

                            </div>



                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="kaydet" class="btn btn-success btn-block" value="Kaydet">
                            </div>
                        </div>
                    </form>
                    <?php
                    if(isset($_POST["kaydet"]))
                    {
                        $say=0;
                       foreach($_POST["birim"] as $br)
                       {
                           if (!empty($br)) {
                               $say++;
                           }
                       }
                       if($say>0)
                       {
                           $trh=date("Y-m-d H:i:s");
                           $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                           $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                           if(count($kayit_bilgi)>0)
                           {
                               $kb=$kayit_bilgi[0]["id"];
                           }
                           foreach($_POST["birim"] as $br)
                           {

                               if(!empty($br))
                               {
                                $birim=guvenlik(trim(ucwords_tr($br)));

                                $birim_kontrol=$db->listele("birim","*","adi=? AND ust_birim_id=? AND durum=?",array($birim,$_POST["ustbirim"],1));
                                   if(count($birim_kontrol)==0)
                                   {
                                       $sonuc_ekleme=$db->ekle("birim","adi,ust_birim_id,durum,kayit_id","?,?,?,?",array($birim,$_POST["ustbirim"],1,$kb));
                                       if($sonuc_ekleme==1)
                                       {
                                           success_alert("Başarılı bir şekilde birim kaydedildi");
                                       }
                                       else
                                       {
                                           red_alert("Birim kaydedilmedi");
                                       }
                                   }
                                   else
                                   {
                                       warning_alert($birim." birimi kayıtlıdır.");
                                   }
                               }



                           }

                       }
                       else
                       {
                           warning_alert("En az bir birim ismi giriniz");
                       }





                    }
                    ?>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    ?>
    <!-- Main content -->

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Görev Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Üst Birim</th>
                        <th>Birim</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $birim_tablo=$db->listele("birim","*","durum=? AND ust_birim_id>?",array(1,0));
                    if(count($birim_tablo)>0)
                    {
                        foreach($birim_tablo as $bt)
                        {

                            echo '<tr>';
                            if(empty($bt["ust_birim_id"]>0))
                            {
                                echo '<td></td>';
                            }
                            else
                            {
                                $ustbirim_tablo=$db->listele("birim","*","id=?",array($bt["ust_birim_id"]));
                                echo '<td>'.$ustbirim_tablo[0]["adi"].'</td>';
                            }
                            echo '<td>'.$bt["adi"].'</td>';
                            echo '<td><a class="btn btn-link" href=birim.php?islem=1&id='.sifrele($bt["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($bt["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>

                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="modal fade" id="sil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Birimi Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left silhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary silevet">Evet</button>
                <button type="button" class="btn btn-primary silaltbirim">Alt Birimlerini de Sil</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="sonuc_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme Sonucu</h4>
            </div>
            <div class="modal-body" id="ss">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary kapat">Kapat</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $("document").ready(function(){



        $('#gorevli').tagsInput({width:'auto'});
        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $.ajax({
                url:"sil.php?islem=birim_kontrol",
                data:"id="+x,
                method:"POST",
                success:function(f)
                {

                    if(f.trim()=="1")
                    {
                        $("#sil_model").modal();
                        $(".silevet").click(function(){
                            $.ajax({
                                url:"sil.php?islem=birim",
                                data:"id="+x,
                                method:"POST",
                                success:function(e)
                                {
                                    $("#sil_model").modal('hide');
                                    $("#sonuc_model #ss").html("<p>"+e+"<p>");
                                    $("#sonuc_model").modal();
                                    $(".kapat").click(function(){
                                        window.location.href="birim.php";
                                    })

                                }

                            })
                        });
                        $(".silaltbirim").click(function(){
                            $.ajax({
                                url:"sil.php?islem=birim_ve_altbirim",
                                data:"id="+x,
                                method:"POST",
                                success:function(e)
                                {
                                    $("#sil_model").modal('hide');
                                    $("#sonuc_model #ss").html("<p>"+e+"<p>");
                                    $("#sonuc_model").modal();
                                    $(".kapat").click(function(){
                                        window.location.href="birim.php";
                                    })

                                }

                            })
                        });

                    }
                    else
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+f+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="birim.php";
                        })
                    }


                }

            })


        })

    });
    (function() {
        $(document).on('click', '.inputekle', function(e) {
            e.preventDefault();
            return   $("#eklenecek_tablo").append('<tr><td>Birim Adı:</td><td><input id="birim" name="birim[]" type="text" class="form-control"></td><td><button type="button"  class="btn btn-danger inputsil" ><i  class="fa fa-minus"></i></button></td><td><button type="button"  class="btn btn-success inputekle" ><i  class="fa fa-plus"></i></button></td></tr>');
        });

    $(document).on('click', '.inputsil', function(e) {
        e.preventDefault();
        return $(this).parent().parent().remove();
    });
    }).call(this);
</script>