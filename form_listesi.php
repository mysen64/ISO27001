<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Form Listesi

        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Form Listesi</li>
        </ol>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Form Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>

                        <th>Form Başlığı</th>
                        <th>Form İndir</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $prosedur_dokuman_bilgi=$db->listele("form","*","durum=?",array(1));

                    if(count($prosedur_dokuman_bilgi)>0)
                    {
                        foreach($prosedur_dokuman_bilgi as $st)
                        {


                            $baslik_bilgi_dizi=$db->listele("form_basliklari","*","id=?",array($st["baslik_id"]));


                            echo '<tr>';


                            echo '<td>'.$baslik_bilgi_dizi[0]["baslik"].'</td>';
                            echo '<td><a href="'.$st["dokuman_adresi"].'">İndir</a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Form Başlığı</th>
                        <th>Form İndir</th>
                    </tr>
                    </tfoot>
                </table>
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



