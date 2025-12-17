<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12">
            <section class="content-header">
                <h3>
                    Varlık İşlemleri
                </h3>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                    <li class="active"> Varlık Ekleme Alanı</li>
                </ol>
            </section>
            <section class="content">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <?php
                        $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                        $s=0;
                        do{
                            $dosya_ismi=uniqid().'.txt';
                            $dosya_kontrol_dizi=glob("oranlar/".$dosya_ismi);
                            if($dosya_kontrol_dizi==0)
                            {
                                $s=1;
                            }
                        }
                        while($s=0);
                        touch("oranlar/".$dosya_ismi);
                        ?>
                        <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="dosya_okuma_ismi" id="dosya_okuma_ismi" value="oranlar/<?php echo $dosya_ismi;?>">
                            <div class="form-group">
                                <label>Dosya Seçiniz</label>
                                <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                            </div>
                            <div class="form-group">
                                <button  type="submit" id="varlik_ekle2" name="varlik_ekle" class=" btn btn-primary btn-block">Yükle</button>
                            </div>
                            <div id="loading" style="align: center">

                            </div>
                            <div id="err"></div>
                            <div id="durum"></div>
                        </form>
                        <?php
                        if(isset($_POST["varlik_ekle"]))
                        {
                            if(isset($_FILES['excel_dosya']['name']))
                            {
                                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                                $izin_verilen_boyut=4*1024*1024;
                                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                                {
                                    echo "Boyutu Büyük";
                                }
                                else
                                {
                                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                                    {
                                        $s=0;
                                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                                        do{
                                            $dosya_adi=uniqid().'.'.$uzanti;
                                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                                            if(count($dosya_isimleri)==0)
                                            {
                                                $s1=1;
                                            }
                                        }
                                        while($s=0);
                                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                                        {


                                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                                $sheets = $xlsx->sheetNames();
                                                $dim = $xlsx->dimension(0);
                                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                                $num_rows = $dim[1];//satırlar
                                                $datas = $xlsx->rows(0);


                                                $dosya = fopen($_POST["dosya_okuma_ismi"],'a');
                                                $sonuc = fwrite($dosya, 'Varlık Grupları Oluşturuluyor + ');
                                                fclose($dosya);
                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Oluşturuluyor",5,1));
                                                sleep(2);
                                                $ana_sira=0;
                                                for($i=2;$i<$num_rows;$i++)
                                                {
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array(guvenlik($datas[$i][3]),1));
                                                    if(count($varlik_ana_grup_kontrol)==0)
                                                    {
                                                        $sorgu1=$db->prepare("SELECT * FROM varlik_ana_grup WHERE durum=? ORDER BY baslik_no DESC");
                                                        $sorgu1->execute(array(1));
                                                        $varlik_ana_grup_baslik_no=$sorgu1->fetchall(PDO::FETCH_ASSOC);
                                                        if(count($varlik_ana_grup_baslik_no)>0)
                                                        {
                                                            $en_buyuk=0;
                                                            foreach($varlik_ana_grup_baslik_no as $bno)
                                                            {
                                                                $baslik_no_dizi=explode(".",$bno["baslik_no"]);
                                                                if($en_buyuk<$baslik_no_dizi[1])
                                                                {
                                                                    $en_buyuk=$baslik_no_dizi[1];
                                                                }

                                                            }
                                                            $yeni_baslik_no="3.".($en_buyuk+1);

                                                        }
                                                        else
                                                        {
                                                            $yeni_baslik_no="3.1";
                                                        }
                                                        $db->ekle("varlik_ana_grup","adi,baslik_no,durum","?,?,?",array(guvenlik($datas[$i][3]),$yeni_baslik_no,1));
                                                    }

                                                }
                                                for($i=2;$i<$num_rows;$i++)
                                                {
                                                    $ana_grup_adi=guvenlik($datas[$i][3]);
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($ana_grup_adi,1));
                                                    $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];
                                                    $baslik_no=$varlik_ana_grup_kontrol[0]["baslik_no"];
                                                    $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array(guvenlik($datas[$i][4]),1,$ana_grup_id,0));
                                                    if(count($varlik_alt_gruplari_kontrol)==0)
                                                    {
                                                        $sorgu3=$db->prepare("SELECT * FROM varlik_alt_gruplari WHERE durum=? AND ana_grup_id=? AND ust_grup_id=? ORDER BY grup_sira_no DESC");
                                                        $sorgu3->execute(array(1,$ana_grup_id,0));
                                                        $varlik_alt_gruplari_grup_no=$sorgu3->fetch(PDO::FETCH_ASSOC);
                                                        if(isset($varlik_alt_gruplari_grup_no["grup_sira_no"]))
                                                        {
                                                            $sira_no=($varlik_alt_gruplari_grup_no["grup_sira_no"]+1);
                                                            $grup_no=$baslik_no.".".$sira_no;
                                                        }
                                                        else
                                                        {
                                                            $sira_no=1;
                                                            $grup_no=$baslik_no.".".$sira_no;
                                                        }


                                                        $grup_adi=guvenlik($datas[$i][4]);
                                                        $db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,grup_sira_no,durum,grup_no","?,?,?,?,?,?",array($grup_adi,0,$ana_grup_id,$sira_no,1,$grup_no));

                                                    }

                                                }
                                                for($i=2;$i<$num_rows;$i++)
                                                {
                                                    $ana_grup_adi=guvenlik($datas[$i][3]);
                                                    $ustgrup_adi=guvenlik($datas[$i][4]);
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($ana_grup_adi,1));
                                                    $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];
                                                    $baslik_no=$varlik_ana_grup_kontrol[0]["baslik_no"];

                                                    $varlik_ust_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array($ustgrup_adi,1,$ana_grup_id,0));
                                                    $ust_grup_id=$varlik_ust_grup_kontrol[0]["id"];
                                                    $ust_grup_no=$varlik_ust_grup_kontrol[0]["grup_no"];

                                                    $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array(guvenlik($datas[$i][5]),1,$ana_grup_id,$ust_grup_id));
                                                    if(count($varlik_alt_gruplari_kontrol)==0)
                                                    {
                                                        $sorgu3=$db->prepare("SELECT * FROM varlik_alt_gruplari WHERE durum=? AND ana_grup_id=? AND ust_grup_id=? ORDER BY grup_sira_no DESC");
                                                        $sorgu3->execute(array(1,$ana_grup_id,$ust_grup_id));
                                                        $varlik_alt_gruplari_grup_no=$sorgu3->fetch(PDO::FETCH_ASSOC);
                                                        if(isset($varlik_alt_gruplari_grup_no["grup_sira_no"]))
                                                        {
                                                            $sira_no=($varlik_alt_gruplari_grup_no["grup_sira_no"]+1);
                                                            $grup_no=$ust_grup_no.".".$sira_no;
                                                        }
                                                        else
                                                        {
                                                            $sira_no=1;
                                                            $grup_no=$ust_grup_no.".".$sira_no;
                                                        }


                                                        $grup_adi=guvenlik($datas[$i][5]);
                                                        $db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,grup_sira_no,durum,grup_no","?,?,?,?,?,?",array($grup_adi,$ust_grup_id,$ana_grup_id,$sira_no,1,$grup_no));

                                                    }

                                                }
                                                for($i=2;$i<$num_rows;$i++)
                                                {
                                                    $ana_grup_adi=guvenlik($datas[$i][3]);
                                                    $enustgrup_adi=guvenlik($datas[$i][4]);
                                                    $ustgrup_adi=guvenlik($datas[$i][5]);

                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($ana_grup_adi,1));
                                                    $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];
                                                    $baslik_no=$varlik_ana_grup_kontrol[0]["baslik_no"];

                                                    $varlik_enust_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array($enustgrup_adi,1,$ana_grup_id,0));
                                                    $enust_grup_id=$varlik_enust_grup_kontrol[0]["id"];
                                                    $enust_grup_no=$varlik_enust_grup_kontrol[0]["grup_no"];

                                                    $varlik_ust_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array($ustgrup_adi,1,$ana_grup_id,$enust_grup_id));
                                                    $ust_grup_id=$varlik_ust_grup_kontrol[0]["id"];
                                                    $ust_grup_no=$varlik_ust_grup_kontrol[0]["grup_no"];

                                                    $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array(guvenlik($datas[$i][6]),1,$ana_grup_id,$ust_grup_id));
                                                    if(count($varlik_alt_gruplari_kontrol)==0)
                                                    {
                                                        $sorgu3=$db->prepare("SELECT * FROM varlik_alt_gruplari WHERE durum=? AND ana_grup_id=? AND ust_grup_id=? ORDER BY grup_sira_no DESC");
                                                        $sorgu3->execute(array(1,$ana_grup_id,$ust_grup_id));
                                                        $varlik_alt_gruplari_grup_no=$sorgu3->fetch(PDO::FETCH_ASSOC);
                                                        if(isset($varlik_alt_gruplari_grup_no["grup_sira_no"]))
                                                        {
                                                            $sira_no=($varlik_alt_gruplari_grup_no["grup_sira_no"]+1);
                                                            $grup_no=$ust_grup_no.".".$sira_no;
                                                        }
                                                        else
                                                        {
                                                            $sira_no=1;
                                                            $grup_no=$ust_grup_no.".".$sira_no;
                                                        }


                                                        $grup_adi=guvenlik($datas[$i][6]);
                                                        $db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,grup_sira_no,durum,grup_no","?,?,?,?,?,?",array($grup_adi,$ust_grup_id,$ana_grup_id,$sira_no,1,$grup_no));

                                                    }

                                                }
                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Oluşturuldu",45,1));
                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlıklar Oluşturuluyor",45,1));
                                                sleep(2);
                                                $kayit_id=kayit_bilgi_getir($db);
                                                for($i=2;$i<$num_rows;$i++)
                                                {
                                                    $varlik_adi=guvenlik($datas[$i][1]);
                                                    $varlik_id=guvenlik($datas[$i][2]);

                                                    $ana_grup_adi=guvenlik($datas[$i][3]);
                                                    $enustgrup_adi=guvenlik($datas[$i][4]);
                                                    $ustgrup_adi=guvenlik($datas[$i][5]);
                                                    $grup_adi=guvenlik($datas[$i][6]);

                                                    $varlik_lokasyon=guvenlik($datas[$i][7]);
                                                    $varlik_aciklama=guvenlik($datas[$i][8]);
                                                    $varlik_gizlilik=guvenlik($datas[$i][9]);
                                                    $varlik_butunluk=guvenlik($datas[$i][10]);
                                                    $varlik_erisilebilirlik=guvenlik($datas[$i][11]);
                                                    $varlik_degeri=guvenlik($datas[$i][12]);
                                                    $varlik_kritiklikderecesi=guvenlik($datas[$i][13]);
                                                    $varlik_miktar=guvenlik($datas[$i][14]);
                                                    $varlik_sahibi=guvenlik($datas[$i][15]);

                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($ana_grup_adi,1));
                                                    $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];


                                                    $varlik_enust_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array($enustgrup_adi,1,$ana_grup_id,0));
                                                    $enust_grup_id=$varlik_enust_grup_kontrol[0]["id"];


                                                    $varlik_ust_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array($ustgrup_adi,1,$ana_grup_id,$enust_grup_id));
                                                    $ust_grup_id=$varlik_ust_grup_kontrol[0]["id"];

                                                    $varlik_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=? AND ana_grup_id=? AND ust_grup_id=?",array($grup_adi,1,$ana_grup_id,$ust_grup_id));
                                                    $grup_id=$varlik_grup_kontrol[0]["id"];


                                                    $varlik_kontrol=$db->listele("varlik","*","varlik_id=? AND durum=?",array($varlik_id,1));
                                                    if(count($varlik_kontrol)==0)
                                                    {
                                                        $db->ekle("varlik","ana_grup_id,grup_id,varlik_id,varlik,lokasyon,aciklama,gizlilik,butunluk,erisilebilirlik,varlik_degeri,kritiklik_derecesi,miktar,varlik_sahibi,kayit_bilgi,durum","?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                                                            array($ana_grup_id,$grup_id,$varlik_id,$varlik_adi,$varlik_lokasyon,$varlik_aciklama,$varlik_gizlilik,$varlik_butunluk,$varlik_erisilebilirlik,$varlik_degeri,$varlik_kritiklikderecesi,$varlik_miktar,$varlik_sahibi,$kayit_id,1));

                                                    }

                                                }
                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlıklar Oluşturuldu",99,1));
                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                                echo "1";
                                            }

                                            unlink('excel_dosya/'.$dosya_adi);

                                        }

                                    }
                                    else
                                    {
                                        echo "Uygun Değil";
                                    }
                                }



                            }
                        }
                        ?>
                        <table class="table table-bordered datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Ana Grup Adı</th>
                                <th>Grup Adı</th>
                                <th>Varlık ID</th>
                                <th>Varlık</th>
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




    <!-- /.content -->
</div>

<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>

    $(document).ready(function(){
        $("#durum").html("");
        $("#err").html("");
        $("#loading").html("");

        $("#excel_form2").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            var sss=setInterval(function() { $("#durum").load('oran_oku.php');},3000);
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=excel_kontrol",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {
                    $("#excel_form")[0].reset();
                    if(data.trim()==1)
                    {
                        $.ajax({
                            url: "ajaxislemler.php?islem=excel_varlik",
                            type: "POST",
                            data:  datform,
                            contentType: false,
                            cache: false,
                            processData:false,

                            success: function(data)
                            {
                                $("#excel_form")[0].reset();
                                $("#loading").html("<div class='alert alert-success'>Başarıyla varlıklar yüklendi</div>");



                            }
                        });
                    }
                    else
                    {
                        $("#loading").html("");
                        $("#durum").html("");
                        var data_dizi=data.split("+");
                        $("#err").html('');
                        for(i=0;i<data_dizi.length;i++)
                        {
                            $("#err").append('<p style="font-size: 12px;font-weight: bold;">'+data_dizi[i]+'</p>');

                        }

                    }


                },
                error: function(e)
                {
                    $("#err").html(e).fadeIn();
                }
            });
        }));
        $('.datatables').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=varlik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'ana_grup_adi'},
                    {data:'grup_adi'},
                    {data:'varlik_id'},
                    {data:'varlik'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:5
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:6
                    },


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