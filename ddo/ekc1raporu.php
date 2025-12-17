<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
        <div class="row">

            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Grupları Anket İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Grupları Anket İşlemleri</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                        <div class="form-group">
                                            <label>Anket Seçiniz:</label>
                                            <select name="anket" id="anket" class="form-control select2">
                                                <?php
                                                $anket_liste=$db->listele("anket","*","durum=?",array(1));
                                                if(count($anket_liste)>0)
                                                {

                                                    foreach ($anket_liste as $ankt_blg)
                                                    {
                                                        echo '<option value="'.$ankt_blg["id"].'">'.tarih_cevir($ankt_blg["anket_tarihi"]).' '.$ankt_blg["anket_adi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="Seçiniz">
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-12">
                                    <?php
                                    if(isset($_POST["sec"]))
                                    {
                                        if(isset($_POST["anket"]))
                                        {
                                      ?>
                                                <input type="hidden" value="<?php echo $_POST["anket"];?>" id="anket_id" name="anket_id">
                                            <div class="box">
                                                <div class="box-body">

                                                    <table class="table table-bordered table-striped datatables">
                                                        <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Varlık Grubu</th>
                                                            <th>İndir</th>

                                                        </tr>
                                                        </thead>


                                                    </table>
                                                </div>
                                            </div>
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
                                                            url: "fetch_data.php?islem=anket_ekc1&anket_id="+$("#anket_id").val(),
                                                            type: "POST"

                                                        },
                                                        "columns":
                                                            [
                                                                {data: 'sira'},
                                                                {data: 'grup_adi'},

                                                            ],
                                                        "columnDefs":
                                                            [

                                                                {
                                                                    render: function (data, type, row) {
                                                                        var grup_id = row.id;
                                                                        var anket_id = row.anket;
                                                                        var html = ` <button onclick='ekc1getir("${grup_id}","${anket_id}")' v-grup="${grup_id}" v-anket="${anket_id}" class="btn btn-warning btn-sm"> İndir</button>`;
                                                                        return html;
                                                                    }, targets: 2
                                                                }


                                                            ],
                                                        "dom": 'Blfrtip',
                                                        "buttons": [
                                                            'copy', 'csv', 'excel', 'pdf', 'print'
                                                        ]


                                                    });

                                                });

                                            </script>
                                    <?php

                                        }
                                        else
                                        {
                                            echo '<div class="alert alert-warning">Anket ve Varlık Grubu Seçiniz</div>';
                                        }

                                    }
                                    ?>

                                </div>
                            </div>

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
    function ekc1getir(grupid,anketid)
    {
        $.ajax({
            url: "ajaxislemler.php?islem=ek-c1&anket="+anketid+"&varlik_grubu="+grupid,
            type: "POST",
            success: function(data)
            {
                    Swal.fire({
                        title: 'EK C1 Raporu İndiriniz',
                        html: '<a style="font-size: 16px;" href="'+data+'" target="_blank">Ek-C1 Raporu İndir</h4>',
                        icon: 'success',
                        customClass: 'swal-wide',
                        confirmButtonText: 'TAMAM',
                    }).then((result) => {

                        if (result.isConfirmed) {
                            window.location.href='ekc1raporu.php';
                        } else if (result.isDenied) {
                            Swal.fire('Changes are not saved', '', 'info')
                        }



                    });

            }

        });

    }
</script>
