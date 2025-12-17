<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Birim Sorumlusu İşlemleri
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Birim Sorumlusu Oluşturma</li>
        </ol>
    </section>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Birim Sorumlusu Oluşturma</h3>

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

                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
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
                                <label>Sorumlu Seçimi</label>

                                <select name="sorumlu" class="form-control select2">
                                    <?php
                                    $kul_dizi=$db->listele("kullanici","*","durum=?",array(1));
                                    if(count($kul_dizi)>0)
                                    {
                                        foreach ($kul_dizi as $fcd)
                                        {
                                            echo '<option value="'.$fcd["id"].'">'.$fcd["isim"].' '.$fcd["soyisim"];'"</option>';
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
                                    <label>Vekalet Eden kişi</label>

                                    <select name="vekil" class="form-control select2">
                                        echo '<option value="0">Vekili Yok</option>';
                                        <?php
                                        $kul_dizi2=$db->listele("kullanici","*","durum=?",array(1));
                                        if(count($kul_dizi2)>0)
                                        {
                                            foreach ($kul_dizi2 as $fcd)
                                            {
                                                echo '<option value="'.$fcd["id"].'">'.$fcd["isim"].' '.$fcd["soyisim"];'"</option>';
                                            }
                                        }
                                        ?>
                                    </select>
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
                            $trh=date("Y-m-d H:i:s");
                            $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                            $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                            if(count($kayit_bilgi)>0)
                            {
                                $kb=$kayit_bilgi[0]["id"];
                            }
if($_POST["vekil"]=="0")
{
    $vkl=null;
}
else
{
    $vkl=$_POST["vekil"];
}

                                        $sonuc_ekleme=$db->guncelle("birim","amir_id=?,vekil_id=?,deg_id=?",array($_POST["sorumlu"],$vkl,$kb,$_POST["birim"]),"id=?");
                                        if($sonuc_ekleme==1)
                                        {
                                            success_alert("Başarılı bir şekilde sorumlu ve vekil güncellendi");
                                        }
                                        else
                                        {
                                            red_alert("Sorumlu ve vekil güncellenemedi");
                                        }

                    }
                    ?>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>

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

                        <th>Birim</th>
                        <th>Sorumlusu</th>
                        <th>Vekil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $birim_tablo=$db->listele("birim","*","durum=?",array(1));
                    if(count($birim_tablo)>0)
                    {
                        foreach($birim_tablo as $bt)
                        {
                            $brm_dizi=birim_hiyerarsi($db, $bt["id"]);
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
                            if(!empty($bt["amir_id"]))
                            {
                                $amir_bilgi=$db->listele("kullanici","*","id=?",array($bt["amir_id"]));
                                $amir=$amir_bilgi[0]["isim"].' '.$amir_bilgi[0]["soyisim"];
                            }
                            else
                            {
                                $amir="";
                            }


                            if(!empty($bt["vekil_id"]))
                            {  $vekil_bilgi=$db->listele("kullanici","*","id=?",array($bt["vekil_id"]));
                                $vekil=$vekil_bilgi[0]["isim"].' '.$vekil_bilgi[0]["soyisim"];
                            }
                            else
                            {
                                $vekil="";
                            }
                            echo '<tr>';

                            echo '<td>'.$brm_adi.'</td>';
                            echo '<td>'.$amir.'</td>';
                            echo '<td>'.$vekil.'</td>';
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
            })
        })

    });


</script>