<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>

</style>
<div class="content-wrapper">

    <div class="row">
        <div class="col-md-12">
            <section class="content">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Form No</th>
                                <th>Oluşturan Denetçi</th>
                                <th>Oluşturma tarihi</th>
                                <th>Gözden Geçiren Denetçi</th>
                                <th>Gözden Geçirme Tarihi</th>
                                <th>Başlangıç Tarihi</th>
                                <th>Bitiş Tarihi</th>
                                <th>Örneklem Bilgisi</th>
                                <th>Kanıtlar</th>
                                <th>Değerlendirme</th>

                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <?php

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
                url: "fetch_data.php?islem=calisma_formu",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'form_no'},
                    {data: 'denetci_ismi'},
                    {data: 'olusturma_tarihi'},
                    {data: 'gozdengeciren_ismi'},
                    {data: 'gozden_gecirme_tarihi'},
                    {data: 'baslangic_tarihi'},
                    {data: 'bitis_tarihi'},
                    {data: 'orneklem_secimi_hakkinda_bilgi'},
                    {data: 'kanitlar'},
                    {data: 'degerlendirmeler'}


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });

    });




</script>
