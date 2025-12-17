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
    case 'goruntule':
        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Programı Görüntüle
                    </h3>

                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Programı Görüntüleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            $id=base64_decode($_GET["id"]);
                            $denetim_programi_hedef_bilgileri=$db->listele("denetim_programi_hedef","*","durum=?",array(1));

                            ?>
                            <table class="table table-bordered">
                                <?php
                                if(count($denetim_programi_hedef_bilgileri)>0)
                                {

                                    foreach($denetim_programi_hedef_bilgileri as $kyy=>$hedef_bilgi)
                                    {

                                        $denetim_programi_bilgileri=$db->listele("denetim_programi","*","denetim_id=? AND durum=? AND hedef_id=?",array($id,1,$hedef_bilgi["id"]));
                                        if(count($denetim_programi_bilgileri)>0)
                                        {

                                            $s=0;
                                            echo '<tr><td colspan="5"><h4 style="font-weight: bold;">HEDEF'.($kyy+1).': '.$hedef_bilgi["hedef"].'</h4></td></tr>';
                                            if($s==0)
                                            {
                                                echo '<tr style="background: #f5f5f5">
                      <th>Denetlenecek Süreç</th><th>Denetçi(ler) / Uzman(lar)</th><th>Bilgi Alınacak Birim / Personel</th><th>Hazırlanması Gereken Bilgi,
                                                                Belge, Doküman</th><th>Öngörülen Denetim Zamanı</th></tr>';
                                            }
                                            foreach($denetim_programi_bilgileri as $dpb)
                                            {
                                                $denetim_programi_hedef_surec_bilgileri=$db->listele("denetim_programi_hedef_surec","*"," id=? AND hedef_id=? AND durum=?",array($dpb["surec_id"],$dpb["hedef_id"],1));
                                                $denetciler_id_dizi=explode("+",$dpb["denetci_id"]);
                                                $denetciler_metin="";
                                                foreach($denetciler_id_dizi as $key=>$denetci_id)
                                                {
                                                    $denetci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($denetci_id));
                                                    if($key==0)
                                                    {
                                                        $denetciler_metin=$denetci_bilgi[0]["isim"]." ".$denetci_bilgi[0]["soyisim"]." ( ".$denetci_bilgi[0]["mail"]." )";
                                                    }
                                                    else
                                                    {
                                                        $denetciler_metin.= "<br>".$denetci_bilgi[0]["isim"]." ".$denetci_bilgi[0]["soyisim"]." ( ".$denetci_bilgi[0]["mail"]." )";
                                                    }
                                                }
                                                echo '<tr>';
                                                echo '<td>'.$denetim_programi_hedef_surec_bilgileri[0]["surec"].'</td>';
                                                echo '<td>'.$denetciler_metin.'</td>';
                                                echo '<td>'.$dpb["bilgi_alinacak_personel"].'</td>';
                                                echo '<td>'.$dpb["hazirlanmasi_gereken_belge"].'</td>';
                                                echo '<td>'.$dpb["denetim_zamani"].'</td>';
                                                echo '</tr>';
                                            }

                                        }
                                    }
                                }
                                ?>

                            </table>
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
                        Denetim Programı Oluşturma
                    </h3>

                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Programı Oluşturma Alanı</li>
                    </ol>
                </section>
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
                                    <th>Rapor Görüntüle</th>
                                    <th>Rapor İndir</th>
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
                url: "fetch_data.php?islem=denetim",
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
                            var html =  ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=goruntule&id=${idd}" class="btn btn-danger btn-sm"> Görüntüle</a>`;;

                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;

                            return html;
                        }, targets: 4
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });
    function getir(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=denetim_programi_indir',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }





</script>