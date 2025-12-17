<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Düzeltici Önleyici Faaliyet
            <small> Düzeltici Önleyici Faaliyet  Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Düzeltici Önleyici Faaliyet  İşlemleri</li>
        </ol>
    </section>
    <section class="content">
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title">Düzeltici Önleyici Faaliyet Ekleme</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <?php
                if(!isset($_GET["id"]))
                {
                    ?>
                    <script>
                        window.location.href="duzeltici_faaliyet.php";
                    </script>
                <?php
                }
                if(isset($_POST["kaydet"]))
                {

                    if(empty($_POST["dokuman_no"]) || !isset($_FILES["logo"]["name"]) || empty($_POST["yururluk_tarihi"])  || empty($_POST["dof_id"]) || yasakli_kontrol($_FILES["logo"]["name"]))
                    {
                        warning_alert("Lütfen tüm alanları doldurunuz");
                    }
                    else
                    {
                        $dof_id=$_POST["dof_id"];
                        $kontrol_bilgi=$db->listele("onleyici_faaliyet_dokuman","*","dof_id=? AND durum=?",array($dof_id,1));
                        if(count($kontrol_bilgi)==0)
                        {

                            $izin_verilen_uzanti_dizi=array("image/png","image/gif","image/jpeg");
                            $dokuman_no = guvenlik(trim($_POST["dokuman_no"]));
                            $logo_adi=$_FILES["logo"]["name"];
                            $logo_adi_parcali=explode(".",$logo_adi);
                            $uzanti=end($logo_adi_parcali);
                            $name=date("Y-m-dH-i-s");
                            $resim_yeni_adres="form_img/".$name.".".$uzanti;
                            $resim_boyut=$_FILES["logo"]["size"];
                            $_FILES["logo"]["type"];
                            if($resim_boyut>1024*1024 || !in_array($_FILES["logo"]["type"],$izin_verilen_uzanti_dizi))
                            {
                                warning_alert("Resmin boyutu 1MB dan büyük veya Uzantı desteklenmiyor");
                            }
                            else
                            {
                                if (move_uploaded_file($_FILES['logo']['tmp_name'], $resim_yeni_adres))
                                {
                                    if(empty($_POST["revizyon_tarihi"]))
                                    {
                                        $rvzyn_tarih=null;
                                    }
                                    else
                                    {
                                        $rvzyn_tarih=date("Y-m-d", strtotime($_POST["revizyon_tarihi"]));
                                    }
                                    $trhh=date("Y-m-d H:i:s");
                                    $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
$kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
if(count($kayit_bilgi)>0)
{

    $db->ekle("onleyici_faaliyet_dokuman", "logo,dokuman_no,dof_id,yururluk_tarihi,revizyon_tarihi,revizyon_no,durum,kayit_bilgi","?,?,?,?,?,?,?,?",array($resim_yeni_adres,guvenlik($_POST["dokuman_no"]),$_POST["dof_id"],date("Y-m-d", strtotime($_POST["yururluk_tarihi"])),$rvzyn_tarih,guvenlik($_POST["revizyon_no"]),1,$kayit_bilgi[0]["id"] ));
    success_alert("Başarılı bir şekilde döküman oluşturuldu");
}
                                }
                            }
                        }
                        else
                        {
                            warning_alert("Bu faaliyetin raporu kayıtlıdır.");
                        }

                    }


                }
                ?>
                <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                    <div class="row" style="font-size: 16px;">

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Form Logo</label>
                                <input type="file" class="form-control" name="logo">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Döküman No</label>
                                <input type="text" class="form-control" name="dokuman_no">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Yürürlük Tarihi</label>
                                <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" name="yururluk_tarihi" class="form-control pull-right date-pickerr" >
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Revizyon No</label>
                                <input type="text" class="form-control" name="revizyon_no">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Revizyon Tarihi</label>
                                <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" name="revizyon_tarihi" class="form-control pull-right date-pickerr" >
                                </div>

                            </div>
                        </div>
                        <input type="hidden" value="<?php echo coz($_GET["id"]);?>" name="dof_id">
                        <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                            <input type="submit" name="kaydet" value="Kaydet" class="btn btn-primary btn-block" style="font-size: large">
                        </div>


                    </div>

                </form>


                <!-- /.row -->
            </div>
            <!-- /.box-body -->

        </div>

    </section>


    <!-- Main content -->


    <!-- /.content -->
</div>


<?php
require_once 'footer.php';
require_once 'foot.php';
?>

<script type="text/javascript">

    $(function() {

        $('#uygulamalar').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
    });

</script>

