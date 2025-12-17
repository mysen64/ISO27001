<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Hedefler
            <small>Hedef Listesi</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="kullanici_hedef_listesi.php.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Hedef Listesi</li>
        </ol>
    </section>


    <?php

    ?>
    <!-- Main content -->

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Hedef Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table id="hedef_tablo" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>Hedef No</th>
                        <th>Amaç</th>
                        <th>BGYS Hedefi</th>
                        <th>Değerlendirme Sorumlusu</th>
                        <th>Değerlendirme Periyodu</th>
                        <th>Aksiyon</th>
                        <th>Kaynak</th>
                        <th>Sorumlu</th>
                        <th>Hedef Tarihi</th>
                        <th>Değerlendirme Tarihi</th>
                        <th>Ölçüm periyodu</th>
                        <th>Başarı Hedefi</th>
                        <th>Gerçekleşen Hedef Değerlendirme Tarihi</th>
                        <th>Ölçüm Sonucu</th>
                        <th>Değerlendirme Sonucu</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <!-- /.content -->
</div>

<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script type="text/javascript">

    $(function() {

        $('#kaynak').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
        $('#sonuc').monthpicker();

    });
    $('#hedef_tablo').DataTable({
        language: {
            url: 'json/turkish.json'
        },
        "processing": true,
        "serverSide": true,
        "searching": true,
        "ajax": {
            url: "fetch_data.php?islem=hedefler",
            type: "POST"

        },
        "columns":
            [
                {data: 'sira'},
                {data: 'iliskili_amac'},
                {data: 'hedef_tanimi'},
                {data: 'degerlendirme_sorumlusu'},
                {data: 'degerlendirme_periyodu'},
                {data: 'aksiyon'},
                {data: 'kaynak'},
                {data: 'sorumlu'},
                {data: 'hedef_tarihi'},
                {data: 'degerlendirme_tarihi'},
                {data: 'olcum_periyodu'},
                {data: 'basari_hedefi'},
                {data: 'gerceklesme_tarihi'},
                {data: 'olcum_sonucu'},
                {data: 'degerlendirme_sonucu'}

            ],
        "dom": 'Blfrtip',
        "buttons": [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]


    });
</script>