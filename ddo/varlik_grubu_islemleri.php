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
    case '1':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);
        $ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($id));
    if(count($ana_grup_bilgi)>0)
    {
        $anagrup_adi=$ana_grup_bilgi[0]["adi"];
        $baslik_no=$ana_grup_bilgi[0]["baslik_no"];
    }
    else
    {
        ?>
        <script>

            window.location.href=adresdondur();
        </script>
    <?php
    }
    }
    else
    {
    ?>
        <script>

            window.location.href=adres;
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Ana Grubu Ekle
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Varlık Ana Grubu Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Varlık Grubu Ana Başlığı No</label>
                                    <input type="text" name="baslik_no" class="form-control" placeholder="" value="<?php echo $baslik_no;?>">
                                </div>
                                <div class="form-group">
                                    <label>Grup Adı</label>
                                    <input type="text" name="ana_grup" class="form-control" placeholder="" value="<?php echo $anagrup_adi;?>">
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="ana_grup_guncelle" class=" btn btn-primary" name="anagrup_guncelle" value="Güncelle">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["anagrup_guncelle"]))
                            {
                                if(empty($_POST["ana_grup"]) || empty($_POST["baslik_no"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $ana_grup=guvenlik($_POST["ana_grup"]);
                                    $baslik_no=guvenlik($_POST["baslik_no"]);
                                    $deg_id=deg_bilgi_getir($db);

                                    $ana_grup_kontrol=$db->listele("varlik_ana_grup","*","(adi=? OR baslik_no=?) AND id<>?",array($ana_grup,$baslik_no,$id));
                                    if(count($ana_grup_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("varlik_ana_grup","adi=?,deg_bilgi=?,baslik_no=?",array($ana_grup,$deg_id,$baslik_no,$id),"id=?");
                                        if($sonuc)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt güncellendi");
                                        }
                                        else
                                        {
                                            red_alert("Güncelleme işlemi başarısız");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Varlık Ana Grubu eklidir");
                                    }


                                }
                                ?>
                                <script>
                                    var path = window.location.pathname.split('/');
                                    var uzunluk=path.length;
                                    var adres="";
                                    adres=path[(uzunluk-1)];
                                    setTimeout(function(){ window.location.href=adres }, 2000);
                                </script>
                                <?php
                            }
                            ?>

                        </div>

                    </div>

                </section>


            </div>

        </div>
    <?php
    break;
    case '2':
    if(isset($_GET["id"]))
    {
    $vid=coz($_GET["id"]);
    $varlik_grup_bilgi=$db->listele("varlik_grubu","*","id=?",array($vid));
    if(count($varlik_grup_bilgi)>0)
    {
        $ana_grup_id=$varlik_grup_bilgi[0]["ana_grup_id"];
        $grup_no=$varlik_grup_bilgi[0]["grup_no"];
        $grupadi=$varlik_grup_bilgi[0]["adi"];



    }
    else
    {
    ?>
        <script>
            window.location.href=yeni_adres(window.location.pathname);
        </script>
    <?php
    }
    }
    else
    {
    ?>
        <script>
            window.location.href=yeni_adres(window.location.pathname);
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Grubu Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Grubu Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">

                                    <select class="form-control select2" style="width: 100%;" name="ana_grupp" id="ana_grupp">
                                        <?php
                                        $anagrup_kontrol = $db->listele("varlik_ana_grup", "*", "durum=?", array(1));
                                        if(count($anagrup_kontrol)>0)
                                        {
                                            foreach($anagrup_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$ana_grup_id)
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
                                    <label>Varlık Grubu No</label>
                                    <input type="text" name="grup_no" class="form-control" placeholder="" value="<?php echo $grup_no;?>">
                                </div>
                                <div class="form-group">
                                    <label>Varlık Sayısı</label>
                                    <input type="number" name="varlik_sayi" class="form-control" min="0" placeholder="" value="<?php echo $varlik_sayisi;?>">
                                </div>
                                <div class="form-group">
                                    <label>Varlık Grubu Adı</label>
                                    <input type="text" name="grup_adi" class="form-control" placeholder="" value="<?php echo $grupadi;?>">
                                </div>
                                <div class="form-group">
                                    <label>Kritiklik Derecesi</label>
                                    <select class="form-control select2" style="width: 100%;" name="kritik_derece" id="kritik_derece">
                                        <?php
                                        $kritik_degerler=array("1","2","3");
                                        foreach($kritik_degerler as $kd)
                                        {
                                            $ek="";
                                            if($kd==$kritik_derecesi)
                                            {
                                                $ek="selected";
                                            }
                                            echo '<option value="'.$kd.'" '.$ek.'>'.$kd.'</option>';
                                        }
                                        ?>

                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Kapsamında mı?
                                        Evet – E
                                        Hayır – H
                                    </label>
                                    <?php
                                    if($denetim_durumu=="1")
                                    {
                                        ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="denetim" id="denetim_evet" value="1" checked>
                                            <label class="form-check-label" for="denetim_evet">
                                                Evet
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="denetim" id="denetim_hayir" value="2">
                                            <label class="form-check-label" for="denetim_hayir">
                                                Hayır
                                            </label>
                                        </div>
                                        <?php
                                    }
                                    else if($denetim_durumu=="0")
                                    {
                                        ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="denetim" id="denetim_evet" value="1" >
                                            <label class="form-check-label" for="denetim_evet">
                                                Evet
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="denetim" id="denetim_hayir" value="2" checked>
                                            <label class="form-check-label" for="denetim_hayir">
                                                Hayır
                                            </label>
                                        </div>
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="denetim" id="denetim_evet" value="1" >
                                            <label class="form-check-label" for="denetim_evet">
                                                Evet
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="denetim" id="denetim_hayir" value="0">
                                            <label class="form-check-label" for="denetim_hayir">
                                                Hayır
                                            </label>
                                        </div>
                                        <?php
                                    }
                                    ?>

                                </div>
                                <div class="form-group">
                                    <button type="submit" id="varlik_grup_guncelle" name="grup_guncelle" class=" btn btn-primary">Güncelle</button>
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["grup_guncelle"]))
                            {
                                if(empty($_POST["grup_no"]) || empty($_POST["grup_adi"]) || empty($_POST["ana_grupp"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $grup_no=guvenlik($_POST["grup_no"]);
                                    $grup_adi=guvenlik($_POST["grup_adi"]);
                                    $deg_id2=deg_bilgi_getir($db);

                                    $grup_kontrol3=$db->listele("varlik_grubu","*","grup_no=? AND id<>?",array($grup_no,$vid));
                                    if(count($grup_kontrol3)==0)
                                    {
                                        $sonuc=$db->guncelle("varlik_grubu","grup_no=?,adi=?,ana_grup_id=?,deg_bilgi=?",array($grup_no,$grup_adi,$_POST["ana_grupp"],$deg_id2,$vid),"id=?");
                                        if($sonuc)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt güncellendi");
                                        }
                                        else
                                        {
                                            red_alert("Güncelleme işlemi başarısız");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Grup No  kayıtlıdır");
                                    }



                                }
                                ?>
                                <script>
                                    var path = window.location.pathname.split('/');
                                    var uzunluk=path.length;
                                    var adres="";
                                    adres=path[(uzunluk-1)];
                                    setTimeout(function(){ window.location.href=adres }, 2000);
                                </script>
                                <?php
                            }
                            ?>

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
                        Varlık Grubu Ekle
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Varlık Grubu Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['PHP_SELF'];?>" method="post">
                                <div class="form-group">
                                    <label>Üst varlık Grubu</label>
                                    <select class="select2 form-control" name="ust_grup">
                                        <?php
                                        echo '<option value="0">Üst Varlık Grubu Yok</option>';
                                       $datas= $db->kategori_getir("durum=?",array(1));
                                       if(count($datas)>0)
                                        {
                                            foreach($datas as $data)
                                            {
                                                echo '<option value="'.$data["id"].'">'.$data["grup_adi"].'</option>';
                                            }
                                        }
                                        ?>



                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Grup Adı</label>
                                    <input type="text" name="grup_adi" class="form-control" placeholder="">
                                </div>

                                <div class="form-group">
                                    <input type="submit" class=" btn btn-primary" name="kaydet" value="Kaydet">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["kaydet"]))
                            {
                                if(empty($_POST["grup_adi"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    if($_POST["ust_grup"]==0)
                                    {
                                         $seviye=1;
                                    }
                                    else
                                    {
                                        $ust_grup_kontrol=$db->kategori_getir("id=?",array($_POST["ust_grup"]));
                                        $seviye=$ust_grup_kontrol[0]["grup_seviyesi"]+1;
                                    }

                                    $ust_grup_id=guvenlik($_POST["ust_grup"]);
                                    $grup_adi=guvenlik($_POST["grup_adi"]);
                                    $kayit_id=kayit_bilgi_getir($db);

                                    $kat_kontrol=$db->kategori_getir("grup_adi=? AND ust_grup_id=?",array($grup_adi,$ust_grup_id));
                                    if(count($kat_kontrol)==0)
                                    {
                                        $sonuc=$db->ekle("varlik_gruplari","grup_adi,ust_grup_id,grup_seviyesi,durum,kayit_id","?,?,?,?,?",array($grup_adi,$ust_grup_id,$seviye,1,$kayit_id));
                                        if($sonuc)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt gerçekleşti");
                                        }
                                        else
                                        {
                                            red_alert("Ekleme işlemi başarısız");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Grup eklidir");
                                    }


                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables" id="tabel1">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Grup Adı</th>
                                    <th>Üst Grup Adı</th>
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

<div class="modal fade" id="groupsil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Ana Grubu Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left grupsilhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary grupsilevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="grupsonuc_model">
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

<div class="modal fade" id="groupsil_model2">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Varlık Grubunu Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left grupsilhayir2" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary grupsilevet2">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="grupsonuc_model2">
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
    $(document).ready(function(){

        $('.datatables').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=grup",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'grup_adi'},
                    {data:'ust_grup_adi'}
                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:3
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="" class="btn btn-primary btn-sm"> Sil</a>`;

                            return html;
                        },targets:4
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]






        } );


        $("#ana_grupp").change(function (){
            $.ajax({
                url:"ajaxislemler.php?islem=varlikgrupgetir",
                data:"id="+ $("#ana_grupp").val(),
                method:"POST",
                success:function(e)
                {
                    $("#varlik_grup").html(e);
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
