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
        $kullanici_bilgi=$db->listele("roller","*","id=?",array($id));
    if(count($kullanici_bilgi)>0)
    {
        $isim_eski=$kullanici_bilgi[0]["rol"];
        $menuler_eski=$kullanici_bilgi[0]["menu"];
        $menu_dizi_eski=explode("+",$menuler_eski);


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
                        Rol İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Rol Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <?php
                            if(isset($_POST["guncelle"])){

                                $rol=guvenlik($_POST["rol"]);
                                $menuler=$_POST["menuler"];

                                if(empty($rol) || empty($menuler))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
                                }
                                else
                                {

                                    $rol_kontrol=$db->listele("roller","*","rol=? AND durum=? AND id<>?",array($rol,1,$id));
                                    if(count($rol_kontrol)>0)
                                    {
                                        sweet_mesaj("UYARI","warning","Rol kayıtlıdır","");
                                    }
                                    else
                                    {
                                        $menu_string_birlesik="";
                                        foreach($menuler as $keys=>$menu)
                                        {
                                            if($keys==0)
                                            {
                                                $menu_string_birlesik= $menu;
                                            }
                                            else
                                            {
                                                $menu_string_birlesik.="+".$menu;
                                            }

                                        }

                                        $snc=$db->guncelle("roller","rol=?,menu=?,deg_bilgi=?",array($rol,$menu_string_birlesik,1,$id),"id=?");
                                        if($snc)
                                        {
                                            sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kayıt güncellendi.","roller.php");
                                        }
                                    }

                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">


                                <div class="form-group">
                                    <label>Rol İsmi</label>
                                    <input type="text" id="rol" name="rol" class="form-control" placeholder="" value="<?php echo $isim_eski;?>">
                                </div>
                                <div class="form-group">
                                    <label>Menüler</label>

                                    <select class="form-control select2" style="width: 100%;" name="menuler[]" id="menuler" multiple="multiple">
                                        <?php
                                        $menu_kontrol = $db->listele("menu_liste", "*", "durum=? AND menu_kat_id>?", array(1,1));
                                        if(count($menu_kontrol)>0)
                                        {
                                            foreach($menu_kontrol as $d)
                                            {
                                                $ek="";
                                                if(in_array($d["id"],$menu_dizi_eski))
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["menu_adi"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <button type="submit" id="ekle" name="guncelle" class=" btn btn-primary btn-block">Güncelle</button>
                                </div>

                            </form>

                        </div>

                    </div>

                </section>


            </div>

        </div>
    <?php
    break;
    case 'sil':

    if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
    {
    $id=base64_decode($_GET["id"]);
    if($id>1)
        {
    if(isset($_POST["kullanici_sil"]))
    {
        $kullanici_id=$_POST["kullanici_id"];
        $db->guncelle("roller","durum=?",array(0,$kullanici_id),"id=?");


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
                    <p>Rolü Silmek İstiyor musunuz?</p>
                    <div style="margin:20px;">
                        <input type="submit" id="kullanici_sil" class=" btn btn-secondary" name="kullanici_sil" value="SİL" style="color:black;">
                        <button type="button" id="kullanici_silme" class=" btn btn-primary" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'">SİLME</button>
                    </div>

                </div>
            </div>
        </form>
        <?php
        }
    else
        {
            sweet_mesaj("UYARI",'warning',"Admin rolü Silinemez",$_SERVER['PHP_SELF']);
        }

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
                        Rol İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Rol Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["ekle"])){

                                $rol=guvenlik($_POST["rol"]);
                                $menuler=$_POST["menuler"];

                                if(empty($rol) || empty($menuler))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
                                }
                                else
                                {

                                        $rol_kontrol=$db->listele("roller","*","rol=? AND durum=?",array($rol,1));
                                        if(count($rol_kontrol)>0)
                                        {
                                            sweet_mesaj("UYARI","warning","Rol kayıtlıdır","");
                                        }
                                        else
                                        {
                                            $menu_string_birlesik="";
                                            foreach($menuler as $keys=>$menu)
                                            {
                                                if($keys==0)
                                                {
                                                    $menu_string_birlesik= $menu;
                                                }
                                                else
                                                {
                                                    $menu_string_birlesik.="+".$menu;
                                                }

                                            }

                                            $snc=$db->ekle("roller","rol,menu,durum,kayit_bilgi","?,?,?,?",array($rol,$menu_string_birlesik,1,1));
                                            if($snc)
                                            {
                                                sweet_mesaj("BAŞARILI","success","Başarılı bir şekilde kayıt edildi.","roller.php");
                                            }
                                        }

                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">


                                <div class="form-group">
                                    <label>Rol İsmi</label>
                                    <input type="text" id="rol" name="rol" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Menüler</label>

                                    <select class="form-control select2" style="width: 100%;" name="menuler[]" id="menuler" multiple="multiple">
                                        <?php
                                        $menu_kontrol = $db->listele("menu_liste", "*", "durum=? AND menu_kat_id>?", array(1,1));
                                        if(count($menu_kontrol)>0)
                                        {
                                            foreach($menu_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.$d["menu_adi"].'</option>';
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
                                    <th>Rol Adı</th>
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
                url:"fetch_data.php?islem=rol",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'rol'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="roller.php?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:2
                    },

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="roller.php?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:3
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]






        } );

    });



</script>
