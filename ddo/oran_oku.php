<div id="durum2">
    <?php
    $dosya=fopen("dosya.txt","r");

    $satir_oku=fgets($dosya);

    $degerler=explode('-',$satir_oku);
    $oran=0;
    if(isset($degerler[1]))
    {
        $oran=$degerler[1];
    }

    $aciklama=$degerler[0];
    fclose($dosya);
    ?>
    <p><?php echo $aciklama;?></p>
    <div class="progress">
        <div class="progress-bar" role="progressbar" style="width: <?php echo $oran;?>%;" aria-valuenow="<?php echo $oran;?>" aria-valuemin="0" aria-valuemax="100"><?php echo $oran;?>%</div>
    </div>

</div>
