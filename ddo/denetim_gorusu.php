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

    $denetci_bilgii=$db->listele("denetim_gorusu","*","id=?",array(intval($id)));

    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Görüşü Silme
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetci_sil"]))
                            {
                                $kayit_id=deg_bilgi_getir($db);
                                $denetci_id=guvenlik($_POST["denetci_id"]);

                                $sonuc222=$db->guncelle("denetim_gorusu","durum=?,deg_bilgi=?",array(0,$kayit_id,$denetci_id),"id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Görüş başarılı bir şekilde silindi",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="denetci_id" class="form-control" value="<?php echo $denetci_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo 'Denetim Görüşünü silmek istiyor musunuz?';?>
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="denetci_sil" name="denetci_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="denetci_silme" name="tedbir_silme" class=" btn btn-succes">SİLME</button>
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
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>İsim-Soyisim</th>
                                <th>E-Posta Adresi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                            </thead>


                        </table>
                    </div>
                </div>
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
                       Denetim Görüşü
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
<div class="row">
    <div class="col-md-2"> <form id="gorus_kaydet" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
            <div class="form-group">
                <label>Denetim Seçiniz</label>
                <select name="denetim" id="denetim" class="form-control select2">
                    <?php
                    $denetimler=$db->listele("denetim","*","durum=?",array(1));
                    if(count($denetimler)>0)
                    {
                        echo '<option value="0">Seçiniz</option>';
                        foreach ($denetimler as $dentim)
                        {


                            echo '<option value="'.$dentim["id"].'">'.$dentim["kurum_adi"].' - '.$dentim["denetim_tarihi"].'</option>';


                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <input type="submit" id="sec" class=" btn btn-primary" name="sec" value="Seçiniz">
            </div>
        </form></div>
    <div class="col-md-10">
        <?php
        if(isset($_POST["sec"]))
        {

            $denetim_bilgi=$db->listele("denetim","*","id=?",array($_POST["denetim"]));
            $kurum=$denetim_bilgi[0]["kurum_adi"];
            $metin='<p>'.$kurum.' Bakanlığına / Kurumuna / Anonim Şirketine /&hellip;&hellip;. :</p>

<p>6 Temmuz 2019 tarihinde yayımlanarak y&uuml;r&uuml;rl&uuml;ğe giren Bilgi ve İletişim G&uuml;venliği Tedbirleri konulu Cumhurbaşkanlığı Genelgesi uyarınca yayımlanan Bilgi ve İletişim G&uuml;venliği Rehberi&rsquo;nin &hellip; /&hellip; s&uuml;r&uuml;m&uuml;ne y&ouml;nelik uyum denetimlerini ger&ccedil;ekleştirmek &uuml;zere &hellip;&hellip; sayılı ve &hellip;&hellip; tarihli resmi yazı ile g&ouml;revlendirilmiş bulunuyoruz.</p>

<p>'.$kurum.' Bakanlık / Kurum / Anonim Şirketi / &hellip;&hellip;...&hellip;. Y&ouml;netimi, Bilgi ve İletişim G&uuml;venliği Rehberi&rsquo;nde yer verilen usul ve esaslar &ccedil;er&ccedil;evesindeki uygulama s&uuml;recini ve varlık gruplarına uygulanması gereken tedbirleri yerine getirmekle sorumludur.</p>

<p>Bilgi ve İletişim G&uuml;venliği Rehberi uyum denetimini ger&ccedil;ekleştiren denetim ekibi olarak sorumluluğumuz, ger&ccedil;ekleştirdiğimiz denetim &ccedil;alışmalarına istinaden Rehber uygulama s&uuml;recinin ve varlık gruplarına uygulanan tedbirlerin etkinliğine y&ouml;nelik g&ouml;r&uuml;ş bildirmektir.</p>

<p>Denetim &ccedil;alışmaları, Bilgi ve İletişim G&uuml;venliği Denetim Rehberi&rsquo;nde yer alan usul ve esaslara uygun olarak planlanmış, Bilgi ve İletişim G&uuml;venliği Rehberi uygulama s&uuml;recinin ve varlık gruplarına uygulanması gereken tedbirlerin etkinliğini &ouml;l&ccedil;meye makul g&uuml;vence sağlayacak şekilde y&uuml;r&uuml;t&uuml;lm&uuml;şt&uuml;r. Denetim &ccedil;alışmaları ('.$kurum.' / Bakanlığının / Kurumunun / Anonim Şirketinin /&hellip;) sunduğu bilgi, belge, yazılı ve s&ouml;zl&uuml; beyanlar &ccedil;er&ccedil;evesinde Bilgi ve İletişim G&uuml;venliği Denetim Rehberi&rsquo;nde yer alan denetim y&ouml;ntemleri ve ihtiya&ccedil; duyduğumuz &ouml;l&ccedil;&uuml;de benzeri diğer denetim tekniklerinin uygulanmasını i&ccedil;ermektedir.</p>

<p>Yapılan denetimde, tedbirlerin yerine getirilmesi amacıyla uygulanan kontrollerin doğasında bulunan kısıtlar nedeniyle eksikliklerin tespit edilememe riski bulunmaktadır. Bunlarla birlikte, ('.$kurum.' / Bakanlığının / Kurumunun / Anonim Şirketinin /&hellip;&hellip;..) bilgi sistemleri yapısının veya mevcut şartların değişmesi durumunda bulguların ve bulgularla ilişkili risklerin değişikliğe uğrama olasılığı vardır.</p>

<p>Ger&ccedil;ekleştirilen denetim &ccedil;alışmaları sonucunda topladığımız kanıtlar ve elde ettiğimiz bulgular neticesinde:</p>

<p>Bilgi ve İletişim G&uuml;venliği Rehberi uygulama s&uuml;recinde:</p>

<ol>
	<li>Kurum varlık gruplarının, Rehberde yer alan varlık grubu ana başlıkları ile uyumlu olacak şekilde tanımlanma durumu &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Kurum bilgi varlıklarının mutlaka bir varlık grubu altında tanımlanma durumu &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Varlık grupları tanımlama &ccedil;alışmalarının varsa bilgi g&uuml;venliği y&ouml;netim sistemi kapsamında oluşturulan varlık envanteri ile ilişkilendirilme durumu &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Varlık grupları kritiklik derecelerinin Rehbere uygun olarak belirlenme durumu &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Varlık gruplarının kritiklik derecesine uygun tedbirlerin belirlenmesi &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Uygulama ve teknoloji alanına y&ouml;nelik tedbirler ve sıkılaştırma tedbirlerinin varlık grubu ile uygun bir şekilde eşleştirilmesi &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Her bir varlık grubu i&ccedil;in mevcut durum ve boşluk analizi &ccedil;alışmalarının yapılması &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Telafi edici kontrollerin dok&uuml;mante edilmesi &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
	<li>Rehber uygulama yol haritasının oluşturulma durumu &ldquo;kısmen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;tamamen ger&ccedil;ekleştirilmiştir&rdquo;, &ldquo;hi&ccedil; ger&ccedil;ekleştirilmemiştir.&rdquo;</li>
</ol>

<p>Denetim kapsamındaki varlık gruplarına Bilgi ve İletişim G&uuml;venliği Rehberi&rsquo;nde yer alan tedbirlerden uygulanması gerekenlerin etkinlik durumu aşağıdaki tabloda yer almaktadır.</p>';

            $denetim_ana_grup=$db->listele("tedbir_etkinlik_durumu","ana_grup_id","denetim_id=? AND durum=? GROUP BY ana_grup_id",array($_POST["denetim"],1));
            if(count($denetim_ana_grup)>0)
            {
                $metin.= '<table class="table table-bordered">';
                $metin.= '<tr>';
                $metin.= '<td>Varlık Grubu Ana Başlığı No</td>';
                $metin.= '<td rowspan="2">Varlık Grubu No </td>';
                $metin.= '<td rowspan="2">Uygulanması Gereken Toplam Tedbir Sayısı </td>';
                $metin.= '<td colspan="3">Tedbirlerin Etkinlik Durumu</td>';
                $metin.= '</tr>';
                $metin.= '<tr>';
                $metin.= '<td>(3.1., 3.2., 3.3., 3.4., 3.5., 3.6.)</td>';
                $metin.= '<td>Etkin Olan Tedbir Sayısı</td>';
                $metin.= '<td>Etkin Olmayan Tedbir Sayısı</td>';
                $metin.= '<td>Kısmen Etkin Tedbir Sayısı</td>';
                $metin.= '</tr>';
                foreach($denetim_ana_grup as $dag)
                {
                    $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($dag["ana_grup_id"]));
                    $varlik_gruplar=$db->listele("tedbir_etkinlik_durumu","varlik_grup_id","denetim_id=? AND durum=? AND ana_grup_id=? GROUP BY varlik_grup_id",array($_POST["denetim"],1,$dag["ana_grup_id"]));

                    if(count($varlik_gruplar)>0)
                    {

                        foreach($varlik_gruplar as $vg)
                        {
                            $varlik_alt_grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($vg["varlik_grup_id"]));

                            $tedbirler=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=? AND ana_grup_id=? AND varlik_grup_id=?",array($_POST["denetim"],1,$dag["ana_grup_id"],$vg["varlik_grup_id"]));
                            $toplam=count($tedbirler);

                            $tedbirler_etkin=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=? AND ana_grup_id=? AND varlik_grup_id=? AND tedbirin_etkinlik_durumu=?",array($_POST["denetim"],1,$dag["ana_grup_id"],$vg["varlik_grup_id"],"Etkin"));
                            $etkin_toplam=count($tedbirler_etkin);

                            $tedbirler_kısmen_etkin=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=? AND ana_grup_id=? AND  varlik_grup_id=? AND tedbirin_etkinlik_durumu=?",array($_POST["denetim"],1,$dag["ana_grup_id"],$vg["varlik_grup_id"],"Kısmen Etkin"));
                            $kısmen_etkin_toplam=count($tedbirler_kısmen_etkin);

                            $tedbirler_etkin_degil=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=? AND ana_grup_id=? AND varlik_grup_id=? AND tedbirin_etkinlik_durumu=?",array($_POST["denetim"],1,$dag["ana_grup_id"],$vg["varlik_grup_id"],"Etkin Değil"));
                            $etkin_degil_toplam=count($tedbirler_etkin_degil);

                            $metin.= '<tr>';
                            $metin.= '<td>'.$varlik_ana_grup_bilgi[0]["baslik_no"].'</td>';
                            $metin.= '<td>'.$varlik_alt_grup_bilgi[0]["grup_no"].'</td>';
                            $metin.= '<td>'.$toplam.'</td>';
                            $metin.= '<td>'.$etkin_toplam.'</td>';
                            $metin.= '<td>'.$etkin_degil_toplam.'</td>';
                            $metin.= '<td>'.$kısmen_etkin_toplam.'</td>';
                            $metin.= '</tr>';


                        }
                    }



                }

                $metin.= '</table>';
                $metin.='<p>Düzenleme Yeri :</p>';
                $metin.='<p>Düzenleme Tarihi :</p>';
                $metin.='<p>Denetim Koordinatörü :</p>';
                $metin.='<p>.............................................................</p>';
                $metin.='<p>İmza:</p>';
                $denetim_denetci_bilgi=$db->listele("denetim_denetci","*","denetim_id=?",array($_POST["denetim"]));
                if(count($denetim_denetci_bilgi)>0)
                {$metin.='<p><b>Denetçiler</b></p>';
                    foreach($denetim_denetci_bilgi as $ddb)
                    {
                        $denetci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($ddb["denetci_id"]));

                        $metin.='<p>'.$denetci_bilgi[0]["isim"].' '.$denetci_bilgi[0]["soyisim"].'</p>';
                    }
                }

            }
            $denetim_gorusu=$db->listele("denetim_gorusu","*","denetim_id=? AND durum=?",array($_POST["denetim"],1));
            if(count($denetim_gorusu)>0)
            {
                $dentim_idd= $denetim_gorusu[0]["denetim_id"];
                $icerikk=html_entity_decode($denetim_gorusu[0]["icerik"]);
            }
            else
            {
                $dentim_idd= $_POST["denetim"];
                $icerikk=$metin;
            }

            ?>
            <form id="gorus_kaydet2" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                <div class="form-group">
<input type="hidden" name="denetim_id" value="<?php echo $dentim_idd;?>">
                <textarea id="editor1" name="icerik" rows="10" cols="80"><?php echo $icerikk;?></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" id="kaydet" class=" btn btn-primary" name="kaydet" value="Kaydet">
                </div>
            </form>

        <?php
        }
        ?>

    </div>
</div>

                            <?php
                            if(isset($_POST["kaydet"]))
                            {
                                $icerik=htmlentities($_POST["icerik"]);
                                $denetim_id=$_POST["denetim_id"];
                                $kontrol=$db->listele("denetim_gorusu","*","denetim_id=? AND durum=?",array($denetim_id,1));

                                if(count($kontrol)==0)
                                {
                                    $db->ekle("denetim_gorusu","denetim_id,durum,kayit_bilgi,icerik","?,?,?,?",array($denetim_id,1,kayit_bilgi_getir($db),$icerik));
                                }
                                else
                                {
                                    $db->guncelle("denetim_gorusu","deg_bilgi=?,icerik=?",array(deg_bilgi_getir($db),$icerik,$kontrol[0]["id"]),"id=?");
                                }
                                sweet_mesaj("Başarılı","success","Başarıyla Denetim Görüşü oluşturuldu",htmlspecialchars($_SERVER["PHP_SELF"]));
                            }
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
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Denetim Tarihi</th>
                                <th>Denetlenen Kurumu</th>
                                <th>İndir</th>
                                <th>Sil</th>
                            </tr>
                            </thead>


                        </table>
                    </div>
                </div>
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
                <p>Denetim Sorusunu Silmek İstiyor musunuz?</p>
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

<div class="modal fade" id="exce_tedbir">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Tedbir Yükleme</h4>
            </div>
            <div class="modal-body">
                <form id="excel_form"  enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Excel Dosyası Seçiniz</label>
                        <input type="file" name="excel_dosya" class="form-control" placeholder="">
                    </div>
                    <div class="form-group">
                        <button type="submit" id="excel_ekle_btn" name="excel_ekle_btn" class=" btn btn-primary">Gönder</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="result">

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
    $(document).ready(function() {
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=denetim_gorusu",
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
                            var html =` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir5(${row.id});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;

                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 4
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });


        $('.tarih').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            language: 'tr'
        });
    });
    function getir5(dta)
    {
        alert(dta);
        $.ajax({
            url:'ajaxislemler.php?islem=denetim_gorus_raporu',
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