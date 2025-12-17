<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper" >

    <header class="main-header"  >
        <!-- Logo -->
        <a href="ddo/index.php" class="logo" style="background-color: white;height: 100px;">
            <?php
            $isletme_bilgi=$db->listele("isletme_bilgi","*","durum=?",array(1));
            ?>
            <span class="logo-mini" style="color:#2e3594;"><img src="<?php echo $baslik;?>dist/img/firma_logo/logo4.png" width="40px" height="50px"></span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg"><img src="<?php echo $baslik;?>dist/img/firma_logo/<?php echo $isletme_bilgi[0]["isletme_logo"];?>" width="200" height="75"></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" style="background-color: #ED1C24;" >
            <!-- Sidebar toggle button-->
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                <span class="sr-only">T</span>
            </a>

            <div class="navbar-custom-menu"  >
                <ul class="nav navbar-nav" >
                    <!-- Messages: style can be found in dropdown.less-->

                    <!-- Notifications: style can be found in dropdown.less -->

                    <!-- Tasks: style can be found in dropdown.less -->

                    <!-- User Account: style can be found in dropdown.less -->
                    <li class="dropdown user user-menu" >
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" id="userbtn">
                            <img src="<?php echo $baslik;?>dist/img/admin.png" class="user-image" alt="User Image" >
                            <?php
                            $giris_bilgi_dizi=$db->listele("giris","*","id=?",array( $_SESSION["kullanici_bilgi"]["user_id"]));
                            $kullanici_bilgi_dizi=$db->listele("kullanici","*","id=?",array($giris_bilgi_dizi[0]["kul_id"]));

                            echo $kullanici_bilgi_dizi[0]["isim"]." ".$kullanici_bilgi_dizi[0]["soyisim"];

                            ?>
                            <span class="hidden-xs"></span>
                        </a>
                        <ul class="dropdown-menu" >
                            <!-- User image -->
                            <li class="user-header" style="background-color: white;">
                                <img src="<?php echo $baslik;?>dist/img/admin.png" class="img-circle" alt="User Image">

                                <p style="color:black;">
                                    <?php echo $kullanici_bilgi_dizi[0]["isim"]." ".$kullanici_bilgi_dizi[0]["soyisim"];?>

                                </p>
                            </li>
                            <!-- Menu Body -->

                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="#" class="btn btn-default btn-flat">Profil</a>
                                </div>
                                <div class="pull-right">
                                    <a href="cikis.php" class="btn btn-default btn-flat">Çıkış</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <!-- Control Sidebar Toggle Button -->
                    <li>

                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar" style="padding-top:100px;" >
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
            <!-- Sidebar user panel -->
            <div class="user-panel" style="background-color: #ED1C24">
                <div class="pull-left image">
                    <img src="<?php echo $baslik;?>dist/img/admin.png" class="img-circle" alt="User Image">
                </div>
                <div class="pull-left info">
                    <p><?php echo $kullanici_bilgi_dizi[0]["isim"]." ".$kullanici_bilgi_dizi[0]["soyisim"];?></p>
                    <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                </div>
            </div>
            <!-- search form -->

            <!-- /.search form -->
            <!-- sidebar menu: : style can be found in sidebar.less -->
            <ul class="sidebar-menu" data-widget="tree" >
                <li class="header" style="color:white;font-size:12px;font-weight: bold;">ANA SAYFA</li>
                <li class="active">
                    <a href="index.php">
                        <i class="fa fa-dashboard"></i> <span>Bildirimler</span>
                        <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                    </a>
                <li >
                    <a href="../index.php">
                      <span style="color:white;background-color: #3968B1 !important;padding:5px;border:1px solid white">BGYS MODÜLÜ</span>

                    </a>

                </li>

                <?php
                $rol_bilgi=$db->listele("roller","*","id=? AND durum=?",array($_SESSION["kullanici_bilgi"]["rol"],1));

                if(count($rol_bilgi)>0)
                {

                    if($rol_bilgi[0]["menu"]!="F")
                    {
                        $menuler=explode("+",$rol_bilgi[0]["menu_ddo"]);
                        $menu_kategorileri=$db->listele("menu_kategori","*","durum=? AND id>?",array(1,1));
                        if(count($menu_kategorileri)>0)
                        {
                            foreach($menu_kategorileri as $mk)
                            {
                                $menu_open_class='';
                                $style_display_block='';
                                if(isset($aktif_menu_bilgi['menu_kat_id']))
                                {
                                    if($mk["id"]==$aktif_menu_bilgi['menu_kat_id'])
                                    {
                                        $menu_open_class='menu-open';
                                        $style_display_block='style="display: block"';
                                    }
                                }
                                $sira=1;
                                $menuler_hepsi=$db->listele("menu_liste","*","durum=? AND menu_kat_id=?",array(1,$mk["id"]));
                                if(count($menuler_hepsi)>0)
                                {
                                    foreach($menuler_hepsi as $mh)
                                    {
                                        if(in_array($mh["id"],$menuler))
                                        {
                                            if($sira==1)
                                            {
                                                echo '<li class="treeview '.$menu_open_class.'">
                    <a href="#">
                        <i class="fa fa-user"></i> <span>'.$mk["kategori"].'</span>
                        <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                    </a>
                    <ul class="treeview-menu" '.$style_display_block.'>';
                                               $sira++;
                                            }
                                            $aktif='';
                                            if(isset($aktif_menu_bilgi['menu_id']))
                                            {
                                                if($mh["id"]==$aktif_menu_bilgi['menu_id'])
                                                {
                                                    $aktif='class="active"';
                                                }
                                            }
                                            echo '  <li '.$aktif.'><a href="'.$mh["menu_link"].'"><i class="fa fa-circle-o"></i> '.$mh["menu_adi"].'</a></li>';
                                        }
                                    }
                                    if($sira>1)
                                    {
                                        echo ' </ul></li>';
                                    }
                                }
                            }
                        }

                    }
                    else
                    {
                $menu_kategorileri=$db->listele("menu_kategori","*","yazilim_turu=? AND durum=?",array(1,1));
                if(count($menu_kategorileri)>0)
                {
                    foreach($menu_kategorileri as $mk)
                    {

                        $menu_open_class='';
                        $style_display_block='';
                        if(isset($aktif_menu_bilgi['menu_kat_id']))
                        {
                            if($mk["id"]==$aktif_menu_bilgi['menu_kat_id'])
                            {
                                $menu_open_class='menu-open';
                                $style_display_block='style="display: block"';
                            }
                        }
                        $menuler_hepsi=$db->listele("menu_liste","*","durum=? AND menu_kat_id=?",array(1,$mk["id"]));
                        if(count($menuler_hepsi)>0)
                        {
                            echo '<li class="treeview '.$menu_open_class.'">
                    <a href="#">
                        <i class="fa fa-user"></i> <span>'.$mk["kategori"].'</span>
                        <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                    </a>
                    <ul class="treeview-menu" '.$style_display_block.'>';
                        }
                            foreach($menuler_hepsi as $mh)
                            {
                                $aktif='';
                                if(isset($aktif_menu_bilgi['menu_id']))
                                {
                                    if($mh["id"]==$aktif_menu_bilgi['menu_id'])
                                    {
                                        $aktif='class="active"';
                                    }
                                }

                                    echo '  <li '.$aktif.'><a href="'.$mh["menu_link"].'"><i class="fa fa-circle-o"></i> '.$mh["menu_adi"].'</a></li>';

                            }

                                echo ' </ul></li>';

                        }
                    }
                }
                }
                ?>




            </ul>
        </section>
        <!-- /.sidebar -->
    </aside>
