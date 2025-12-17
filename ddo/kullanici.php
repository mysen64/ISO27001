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
    case 'kullanici_guncelle':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);
        $kullanici_bilgi=$db->listele("kullanici","*","id=?",array($id));
    if(count($kullanici_bilgi)>0)
    {
        $isim_eski=$kullanici_bilgi[0]["isim"];
        $soyisim_eski=$kullanici_bilgi[0]["soyisim"];
        $birim_eski=$kullanici_bilgi[0]["birim"];
        $mail_eski=$kullanici_bilgi[0]["mail"];
        $kullanici_girisbilgi=$db->listele("giris","*","kul_id=? AND durum=?",array($id,1));

    }
    else
    {
        ?>
        <script>

            window.location.href=<?php echo $_SERVER["REQUEST_URI"];?>
        </script>
    <?php
    }
    }
    else
    {
    ?>
        <script>

            window.location.href=<?php echo $_SERVER["REQUEST_URI"];?>
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Kullanıcı İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Kullanıcı Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <?php
                            if(isset($_POST["guncelle"])){
                                $birim=$_POST["birim"];
                                $isim=guvenlik($_POST["isim"]);
                                $soyisim=guvenlik($_POST["soyisim"]);
                                $mail=guvenlik($_POST["mail"]);

                                if(empty($birim) || empty($isim) || empty($soyisim) || empty($mail))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
                                }
                                else
                                {
                                        $kullanici_kontrol=$db->listele("giris","*","mail=? AND durum=? AND id<>?",array($mail,1,$_POST["kul_giris_id"]));
                                        if(count($kullanici_kontrol)>0)
                                        {
                                            sweet_mesaj("UYARI","warning","Kullanıcı kayıtlıdır","");
                                        }
                                        else
                                        {
                                            $kayit_id=deg_bilgi_getir($db);
                                            $snc=$db->guncelle("kullanici","isim=?,soyisim=?,mail=?,birim=?,deg_id=?,rol=?",array($isim,$soyisim,$mail,$birim,$kayit_id,$_POST["rol"],$id),"id=?");
                                            if($snc)
                                            {
                                                $snc2=$db->guncelle("giris","mail=?,deg_bilgi=?",array($mail,$kayit_id,$id),"kul_id=?");
                                                sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kullanıcı bilgileri güncellendi.","kullanici.php");
                                            }
                                        }

                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <input type="hidden" name="kul_giris_id" value="<?php echo $kullanici_girisbilgi[0]["id"];?>">
                                <div class="form-group">
                                    <label>Birim</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
                                        <?php
                                        $anagrup_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($anagrup_kontrol)>0)
                                        {
                                            foreach($anagrup_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$birim_eski)
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["adi"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>İsim</label>
                                    <input type="text" id="isim" name="isim" class="form-control" value="<?php echo $isim_eski;?>">
                                </div>
                                <div class="form-group">
                                    <label>Soyisim</label>
                                    <input type="text" id="soyisim" name="soyisim" class="form-control" value="<?php echo $soyisim_eski;?>">
                                </div>
                                <div class="form-group">
                                    <label>Mail Adresi</label>
                                    <input type="text" id="mail" name="mail" class="form-control" value="<?php echo $mail_eski;?>">
                                </div>
                                <div class="form-group">
                                    <label>Kullanıcı Rolü</label>
                                    <select class="form-control select2" style="width: 100%;" name="rol" id="rol">
                                        <?php
                                        $roller_kontrol = $db->listele("roller", "*", "durum=? AND id>?", array(1,1));
                                        if(count($roller_kontrol)>0)
                                        {
                                            foreach($roller_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$kullanici_bilgi[0]["rol"])
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["rol"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <button type="submit" id="guncelle" name="guncelle" class=" btn btn-primary btn-block">GÜNCELLE</button>
                                </div>

                            </form>
                        </div>

                    </div>

                </section>


            </div>

        </div>
    <?php
    break;
    case 'kullanici_sil':

    if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
    {
    $id=base64_decode($_GET["id"]);
    if(isset($_POST["kullanici_sil"]))
    {
        $kullanici_id=$_POST["kullanici_id"];
        $db->guncelle("kullanici","durum=?",array(0,$kullanici_id),"id=?");
        $db->guncelle("giris","durum=?",array(0,$kullanici_id),"kul_id=?");

        success_alert("Başarılı bir şekilde silindi");
        sweet_mesaj("BAŞARILI",'success',"Silme işlemi Başarıyla yapıldı",$_SERVER['PHP_SELF']);
    }

    ?>
        <form action="<?php echo $_SERVER['REQUEST_URI'];?>" method="post">
            <input type="hidden" name="kullanici_id" value="<?php echo $id;?>">
            <div class="form-group">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> UYARI!</h4>
                    <p>Kullanıcıyı Silmek İstiyor musunuz?</p>
                    <div style="margin:20px;">
                        <input type="submit" id="kullanici_sil" class=" btn btn-secondary" name="kullanici_sil" value="SİL" style="color:black;">
                        <button type="button" id="kullanici_silme" class=" btn btn-primary" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'">SİLME</button>
                    </div>

                </div>
            </div>
        </form>
    <?php
    }
    break;
    case 'sifre_guncelle':
    if(isset($_GET["id"]))
    {
    $id=coz($_GET["id"]);

    }
    else
    {
    ?>
        <script>

            window.location.href=<?php echo $_SERVER["REQUEST_URI"];?>
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Kullanıcı Şifre Güncelleme İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Kullanıcı Şifre Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <?php
                            if(isset($_POST["sifreguncelle"])){
                                $sifre=guvenlik($_POST["sifre"]);
                               $sifre_kntrol= sifrekontrol($sifre);
                               if($sifre_kntrol)
                                   {
                                       if(empty($sifre))
                                       {
                                           sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
                                       }
                                       else
                                       {

                                           $kayit_id=deg_bilgi_getir($db);
                                           $snc2=$db->guncelle("giris","pass=?,deg_bilgi=?",array(md5($sifre),$kayit_id,$_POST["kul_id"]),"kul_id=?");
   sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kullanıcı şifre bilgisi güncellendi.","kullanici.php");



                                       }
                                   }
                               else
                                   {
                                       sweet_mesaj("UYARI","warning","Şifreniz şifre oluşturma kurallarına uymamaktadır.","");
                                   }



                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <input type="hidden" name="kul_id" value="<?php echo $id;?>">
                                <div class="form-group">
                                    <label>Şifre</label>
                                    <input type="text" id="sifre" name="sifre" class="form-control">
                                </div>


                                <div class="form-group">
                                    <button type="submit" id="sifreguncelle" name="sifreguncelle" class=" btn btn-primary btn-block">GÜNCELLE</button>
                                </div>

                            </form>
                        </div>

                    </div>

                </section>


            </div>

        </div>
    <?php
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
                        Kullanıcı İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Kullanıcı Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <div class="alert alert-warning">
                            <h3>Desteklenen Karakterler</h3>
                            <p> A B C D E F G H I J K L M N O P Q R S T U V W X Y Z</p>
                            <p> a b c d e f g h i j k l m n o p q r s t u v w x y z</p>
                            <p> 0 1 2 3 4 5 6 7 8 9</p>
                            <p> . , ; # - _ @</p>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["ekle"])){
                                $birim=$_POST["birim"];
                                $isim=guvenlik($_POST["isim"]);
                                $soyisim=guvenlik($_POST["soyisim"]);
                                $mail=guvenlik($_POST["mail"]);
                                $sifre=guvenlik($_POST["sifre"]);
                                $rol=$_POST["rol"];
         if(empty($birim) || empty($isim) || empty($soyisim) || empty($mail) || empty($sifre) || empty($rol))
         {
             sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
         }
         else
         {
             $sifre_snc=sifre_kontrol($sifre);
             if($sifre_snc==1)
             {
                $kullanici_kontrol=$db->listele("giris","*","mail=? AND durum=?",array($mail,1));
                if(count($kullanici_kontrol)>0)
                {
                    sweet_mesaj("UYARI","warning","Kullanıcı kayıtlıdır","");
                }
                else
                {
                    $kayit_id=kayit_bilgi_getir($db);
                    $snc=$db->ekle("kullanici","isim,soyisim,mail,birim,rol,durum,kayit_id","?,?,?,?,?,?,?",array($isim,$soyisim,$mail,$birim,$rol,1,kayit_bilgi_getir($db)));
                   if($snc)
                   {
                       $kayit_edilen_kullanici=$db->listele("kullanici","*","mail=? AND durum=? AND isim=? AND soyisim=? AND birim=?",array($mail,1,$isim,$soyisim,$birim));

                       $snc2=$db->ekle("giris","mail,pass,kul_id,durum,kayit_bilgi","?,?,?,?,?",array($mail,md5($sifre),$kayit_edilen_kullanici[0]["id"],1,$kayit_id));
                       sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kayıt edildi.","kullanici.php");
                   }
                }
             }
             else
             {
                 sweet_mesaj("UYARI","warning","Şifreniz Şifre Oluşturma kurallarına uymamaktadır","");
             }
         }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>Birim</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
                                        <?php
                                        $anagrup_kontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($anagrup_kontrol)>0)
                                        {
                                            foreach($anagrup_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.$d["adi"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>İsim</label>
                                    <input type="text" id="isim" name="isim" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Soyisim</label>
                                    <input type="text" id="soyisim" name="soyisim" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Mail Adresi</label>
                                    <input type="text" id="mail" name="mail" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Şifre</label>
                                    <input type="password" id="sifre" name="sifre" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Kullanıcı Rolü</label>
                                    <select class="form-control select2" style="width: 100%;" name="rol" id="rol">
                                        <?php
                                        $roller_kontrol = $db->listele("roller", "*", "durum=?", array(1));
                                        if(count($roller_kontrol)>0)
                                        {
                                            foreach($roller_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.$d["rol"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <button type="submit" id="ekle" name="ekle" class=" btn btn-primary btn-block">Kaydet</button>
                                </div>

                            </form>

                            <table class="table table-bordered table-striped datatables" id="tabel1">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>İsim</th>
                                    <th>Soyisim</th>
                                    <th>Birim</th>
                                    <th>E-posta Adresi</th>
                                    <th>Güncelle</th>
                                    <th>Şifre Güncelle</th>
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
                url:"fetch_data.php?islem=kullanici",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'isim'},
                    {data:'soyisim'},
                    {data:'birim'},
                    {data:'mail'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="kullanici.php?islem=kullanici_guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:5
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="kullanici.php?islem=sifre_guncelle&id=${idd}" class="btn btn-success btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:6
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="kullanici.php?islem=kullanici_sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:7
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
<script>
    $(document).ready(function(){

        $("#ana_grup").change(function(){

            $.ajax({
                url:"ajaxislemler.php?islem=grupgetir",
                data:"ana_grup_id="+$("#ana_grup").val(),
                method:"POST",
                success:function(e)
                {
                    $("#grup").html(e);
                }

            })

        });

        $(".grupsil").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model").modal();
            $(".grupsilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=anagrup",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#groupsil_model").modal('hide');
                        $("#grupsonuc_model #ss").html("<p>"+e+"<p>");
                        $("#grupsonuc_model").modal();
                        $(".kapat").click(function(){

                            var path = window.location.pathname.split('/');
                            var uzunluk=path.length;
                            var adres="";
                            adres=path[(uzunluk-1)];
                            window.location.href=adres;
                        })

                    }

                })
            });
            $(".grupsilhayir").click(function(){
                $("#groupsil_model").modal('hide');
            });
        });

        $(".grupsil2").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model2").modal();
            $(".grupsilevet2").click(function(){
                $.ajax({
                    url:"sil.php?islem=altgrup",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#groupsil_model2").modal('hide');
                        $("#grupsonuc_model2 #ss").html("<p>"+e+"<p>");
                        $("#grupsonuc_model2").modal();
                        $(".kapat").click(function(){

                            var path = window.location.pathname.split('/');
                            var uzunluk=path.length;
                            var adres="";
                            adres=path[(uzunluk-1)];
                            window.location.href=adres;
                        })

                    }

                })
            });
            $(".grupsilhayir2").click(function(){
                $("#groupsil_model2").modal('hide');
            });
        });


    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>