<?php
if(isset($_GET["islem"]))
{
    require_once 'genel.php';
    switch($_GET["islem"])
    {
        case 'grup':

            $response=array();
            $response["data"]=[];
            $sql='SELECT * FROM varlik_gruplari WHERE durum=1 ';
            $order=["id","DESC"];
            $column=$_POST["order"][0]["column"];
            $columnName=$_POST["columns"][$column]["data"];
            $columnOrder=$_POST["order"][0]["dir"];
            if(isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName!="sira")
            {
                $order["0"]=$columnName;
                $order["1"]=$columnOrder;
            }
            if(!empty($_POST["search"]["value"]))
            {
                $sql.=' AND grup_adi LIKE "%'.$_POST["search"]["value"].'%" ';
            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$_POST["start"]+1;;
                foreach ($birimler as $birim)
                {
                    if($birim["ust_grup_id"]>0)
                    {
                        $sql_ust_varlik_sorgu=$db->prepare('SELECT * FROM varlik_gruplari WHERE id=?');
                        $sql_ust_varlik_sorgu->execute(array($birim["ust_grup_id"]));
                        $sql_ust_varlik=$sql_ust_varlik_sorgu->fetch(PDO::FETCH_ASSOC);
                    }

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "grup_adi"=>$birim["grup_adi"],
                        "ust_grup_adi"=>$sql_ust_varlik["grup_adi"]
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(*) FROM varlik_gruplari WHERE durum = 1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(*) FROM varlik_gruplari WHERE durum = 1 AND grup_adi LIKE "%'.$_POST["search"]["value"].'%"';

            }
            else
            {
                $sql3 = "SELECT COUNT(*) FROM varlik_gruplari WHERE durum = 1";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;


        case 'alt_grup':

            $response=array();
            $response["data"]=[];
            $ana='SELECT  varlik_alt_gruplari.grup_no as grup_no ,varlik_alt_gruplari.kritik_derecesi as kritik_derecesi,varlik_alt_gruplari.ust_grup_id as ust_grup_id, varlik_alt_gruplari.id as id,varlik_alt_gruplari.grup_adi AS grup_adi, varlik_ana_grup.adi AS ana_grup,varlik_alt_gruplari.id FROM varlik_alt_gruplari LEFT JOIN varlik_ana_grup ON varlik_alt_gruplari.ana_grup_id=varlik_ana_grup.id WHERE  varlik_alt_gruplari.durum=1';
            $sql='SELECT  varlik_alt_gruplari.grup_no as grup_no ,varlik_alt_gruplari.kritik_derecesi as kritik_derecesi,varlik_alt_gruplari.ust_grup_id as ust_grup_id, varlik_alt_gruplari.id as id,varlik_alt_gruplari.grup_adi AS grup_adi, varlik_ana_grup.adi AS ana_grup,varlik_alt_gruplari.id FROM varlik_alt_gruplari LEFT JOIN varlik_ana_grup ON varlik_alt_gruplari.ana_grup_id=varlik_ana_grup.id WHERE  varlik_alt_gruplari.durum=1 ';
            $order=["id","DESC"];
            if(isset($_POST["order"]))
            {
                $column=$_POST["order"][0]["column"];
            $columnName=$_POST["columns"][$column]["data"];
            $columnOrder=$_POST["order"][0]["dir"];
            if(isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName!="sira")
            {
                $order["0"]=$columnName;
                $order["1"]=$columnOrder;
            }
            }
            $start=0;
            $length=10;
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];

            }

            
            
            if(!empty($_POST["search"]["value"]))
            {
             $sql.=' AND (varlik_alt_gruplari.kritik_derecesi ="'.$_POST["search"]["value"].'" OR varlik_alt_gruplari.grup_adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik_ana_grup.adi LIKE "%'.$_POST["search"]["value"].'%")';
            $ek=' AND (varlik_alt_gruplari.kritik_derecesi ="'.$_POST["search"]["value"].'" OR varlik_alt_gruplari.grup_adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik_ana_grup.adi LIKE "%'.$_POST["search"]["value"].'%")';
            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$start." , ".$length." ";

            $data_sorgu=$db->query($sql);

            $datas=$data_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                  $ust_gruplar_dizi=array();
                 $ust_grp_id=$data["ust_grup_id"];
                    $ust_gruplar_dizi[]=$ust_grp_id;
                 if($ust_grp_id!=0)
                 {
                     do{
                         $bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($ust_grp_id));
                         $ust_grp_id=$bilgi[0]["ust_grup_id"];
                         $ust_gruplar_dizi[]=$bilgi[0]["ust_grup_id"];
                     }
                     while($ust_grp_id>0);
                 }

                    $ust_gruplar_dizi=array_reverse($ust_gruplar_dizi);
                    $brlesik="";
                    if(count($ust_gruplar_dizi)>0)
                    {
                        $s=0;
                        foreach($ust_gruplar_dizi as $ugd)
                        {
                            if(!empty($ugd))
                            {
                                $bilgi_ustgrupp=$db->listele("varlik_alt_gruplari","*","id=?",array($ugd));
                                if($s==0)
                                {
                                    $brlesik=$bilgi_ustgrupp[0]["grup_adi"];
                                }
                                else
                                {
                                    $brlesik.=' / '.$bilgi_ustgrupp[0]["grup_adi"];
                                }
                                $s++;
                            }

                        }
                    }
                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$data["id"],
                        "grup_no"=>$data["grup_no"],
                        "grup_adi"=>$brlesik.'/'.$data["grup_adi"],
                        "adi"=>$data["ana_grup"],
                        "kritik_derecesi"=>$data["kritik_derecesi"]
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(varlik_alt_gruplari.id) FROM varlik_alt_gruplari LEFT JOIN varlik_ana_grup ON varlik_alt_gruplari.ana_grup_id=varlik_ana_grup.id WHERE  varlik_alt_gruplari.durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 ='SELECT COUNT(varlik_alt_gruplari.id) FROM varlik_alt_gruplari LEFT JOIN varlik_ana_grup ON varlik_alt_gruplari.ana_grup_id=varlik_ana_grup.id WHERE varlik_alt_gruplari.durum=1 AND (varlik_alt_gruplari.grup_adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik_ana_grup.adi LIKE "%'.$_POST["search"]["value"].'%")';

            }
            else
            {
                $sql3 = "SELECT COUNT(varlik_alt_gruplari.id) FROM varlik_alt_gruplari LEFT JOIN varlik_ana_grup ON varlik_alt_gruplari.ana_grup_id=varlik_ana_grup.id WHERE  varlik_alt_gruplari.durum=1";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'varlik':

            $response=array();
            $response["data"]=[];

            $sql='SELECT varlik_degeri_olcut.renk,varlik_degeri_olcut.olcut,varlik.varlik_degeri,varlik.id as id,varlik.varlik_id As varlik_id, varlik.varlik as varlik,varlik_ana_grup.adi as ana_grup_adi,varlik_ana_grup.id as ana_grup_id,varlik_alt_gruplari.grup_adi AS grup_adi,varlik_alt_gruplari.id as varlik_alt_grup_id FROM varlik 
    LEFT JOIN varlik_ana_grup ON varlik.ana_grup_id=varlik_ana_grup.id 
     LEFT JOIN varlik_degeri_olcut ON varlik.varlik_degeri=varlik_degeri_olcut.deger 
    LEFT JOIN varlik_alt_gruplari ON varlik.grup_id=varlik_alt_gruplari.id 
     WHERE varlik.durum=1 ';
            $order=["id","DESC"];
            $column=$_POST["order"][0]["column"];
            $columnName=$_POST["columns"][$column]["data"];
            $columnOrder=$_POST["order"][0]["dir"];
            if(isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName!="sira")
            {
                $order["0"]=$columnName;
                $order["1"]=$columnOrder;
            }
            if(!empty($_POST["search"]["value"]))
            {
                $sql.=' AND (varlik_degeri_olcut.olcut LIKE "%'.$_POST["search"]["value"].'%" OR varlik LIKE "%'.$_POST["search"]["value"].'%" OR varlik_ana_grup.adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik_alt_gruplari.grup_adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik.varlik_id LIKE "%'.$_POST["search"]["value"].'%")';

            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $data_sorgu=$db->query($sql);

            $datas=$data_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($datas)>0)
            {
                $say=$_POST["start"]+1;;
                foreach ($datas as $data)
                {
                    $ust_gruplar_dizi=array();
                    $ust_grp_id=$data["varlik_alt_grup_id"];
                    $ust_gruplar_dizi[]=$ust_grp_id;
                    if($ust_grp_id!=0)
                    {
                        do{
                            $bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($ust_grp_id));
                            $ust_grp_id=$bilgi[0]["ust_grup_id"];
                            $ust_gruplar_dizi[]=$bilgi[0]["ust_grup_id"];
                        }
                        while($ust_grp_id>0);
                    }

                    $ust_gruplar_dizi=array_reverse($ust_gruplar_dizi);
                    $brlesik="";
                    if(count($ust_gruplar_dizi)>0)
                    {
                        $s=0;
                        foreach($ust_gruplar_dizi as $ugd)
                        {
                            if(!empty($ugd))
                            {
                                $bilgi_ustgrupp=$db->listele("varlik_alt_gruplari","*","id=?",array($ugd));
                                if($s==0)
                                {
                                    $brlesik=$bilgi_ustgrupp[0]["grup_adi"];
                                }
                                else
                                {
                                    $brlesik.=' / '.$bilgi_ustgrupp[0]["grup_adi"];
                                }
                                $s++;
                            }

                        }
                    }
                    $varlik_degerii='<span style="background-color: '.$data["renk"].'" class="badge">'.$data["olcut"].'</span';
                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$data["id"],
                        "ana_grup_adi"=>$data["ana_grup_adi"],
                        "grup_adi"=>$brlesik,
                        "varlik"=>$data["varlik"],
                        "varlik_id"=>$data["varlik_id"],
                        "varlik_degeri"=>$varlik_degerii

                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(varlik.id)  FROM `varlik` LEFT JOIN varlik_ana_grup ON varlik.ana_grup_id=varlik_ana_grup.id LEFT JOIN varlik_alt_gruplari ON varlik.grup_id=varlik_alt_gruplari.id WHERE varlik.durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 ='SELECT COUNT(varlik.id)  FROM `varlik` LEFT JOIN varlik_ana_grup ON varlik.ana_grup_id=varlik_ana_grup.id LEFT JOIN varlik_alt_gruplari ON varlik.grup_id=varlik_alt_gruplari.id WHERE varlik.durum=1 AND (varlik LIKE "%'.$_POST["search"]["value"].'%" OR varlik_ana_grup.adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik_alt_gruplari.grup_adi LIKE "%'.$_POST["search"]["value"].'%" OR varlik.varlik_id LIKE "%'.$_POST["search"]["value"].'%")';

            }
            else
            {
                $sql3 = "SELECT COUNT(varlik.id)  FROM `varlik` LEFT JOIN varlik_ana_grup ON varlik.ana_grup_id=varlik_ana_grup.id LEFT JOIN varlik_alt_gruplari ON varlik.grup_id=varlik_alt_gruplari.id WHERE varlik.durum=1 ";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'kullanici':

            $response=array();
            $response["data"]=[];

            $sql='SELECT kullanici.id as id,kullanici.isim as isim,kullanici.soyisim as soyisim,birim.adi as birim,kullanici.mail as mail FROM kullanici LEFT JOIN birim ON kullanici.birim=birim.id WHERE kullanici.durum=1 ';
            $order=["id","DESC"];
            $column=$_POST["order"][0]["column"];
            $columnName=$_POST["columns"][$column]["data"];
            $columnOrder=$_POST["order"][0]["dir"];
            if(isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName!="sira")
            {
                $order["0"]=$columnName;
                $order["1"]=$columnOrder;
            }
            if(!empty($_POST["search"]["value"]))
            {
                $sql.=' AND (kullanici.isim LIKE "%'.$_POST["search"]["value"].'%" OR kullanici.soyisim LIKE "%'.$_POST["search"]["value"].'%" OR birim.adi LIKE "%'.$_POST["search"]["value"].'%" OR kullanici.mail LIKE "%'.$_POST["search"]["value"].'%")';

            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $data_sorgu=$db->query($sql);

            $datas=$data_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($datas)>0)
            {
                $say=$_POST["start"]+1;;
                foreach ($datas as $data)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$data["id"],
                        "isim"=>$data["isim"],
                        "soyisim"=>$data["soyisim"],
                        "birim"=>$data["birim"],
                        "mail"=>$data["mail"]

                    );
                    $say++;

                }
            }
            $sql2 = 'SELECT COUNT(kullanici.id) FROM kullanici LEFT JOIN birim ON kullanici.birim=birim.id WHERE kullanici.durum=1 ';
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 ='SELECT COUNT(kullanici.id) FROM kullanici LEFT JOIN birim ON kullanici.birim=birim.id WHERE kullanici.durum=1 AND (kullanici.isim LIKE "%'.$_POST["search"]["value"].'%" OR kullanici.soyisim LIKE "%'.$_POST["search"]["value"].'%" OR birim.adi LIKE "%'.$_POST["search"]["value"].'%" OR kullanici.mail LIKE "%'.$_POST["search"]["value"].'%")';

            }
            else
            {
                $sql3 = 'SELECT COUNT(kullanici.id) FROM kullanici LEFT JOIN birim ON kullanici.birim=birim.id WHERE kullanici.durum=1 ';
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'rol':

            $response=array();
            $response["data"]=[];

            $sql='SELECT * FROM roller WHERE roller.durum=1 AND id>1';
            $order=["id","DESC"];
            $column=$_POST["order"][0]["column"];
            $columnName=$_POST["columns"][$column]["data"];
            $columnOrder=$_POST["order"][0]["dir"];
            if(isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName!="sira")
            {
                $order["0"]=$columnName;
                $order["1"]=$columnOrder;
            }
            if(!empty($_POST["search"]["value"]))
            {
                $sql.=' AND (roller.isim LIKE "%'.$_POST["search"]["value"].'%" ) ';

            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $data_sorgu=$db->query($sql);

            $datas=$data_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($datas)>0)
            {
                $say=$_POST["start"]+1;;
                foreach ($datas as $data)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$data["id"],
                        "rol"=>$data["rol"]

                    );
                    $say++;

                }
            }
            $sql2 = 'SELECT COUNT(roller.id) FROM roller WHERE durum=1 ';
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 ='SELECT COUNT(roller.id) FROM roller WHERE durum=1 AND (roller.isim LIKE "%'.$_POST["search"]["value"].'%") ';

            }
            else
            {
                $sql3 = 'SELECT COUNT(roller.id) FROM roller WHERE durum=1  ';
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'tedbir_ana_baslik':

            $response=array();
            $response["data"]=[];
            $sql='SELECT * FROM tedbir_ana_baslik WHERE durum=1 ';
            $order=["id","DESC"];
            $column=$_POST["order"][0]["column"];
            $columnName=$_POST["columns"][$column]["data"];
            $columnOrder=$_POST["order"][0]["dir"];
            if(isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName!="sira")
            {
                $order["0"]=$columnName;
                $order["1"]=$columnOrder;
            }
            if(!empty($_POST["search"]["value"]))
            {
                $sql.=' AND (baslik_no LIKE "%'.$_POST["search"]["value"].'%" OR baslik_adi LIKE "%'.$_POST["search"]["value"].'%")';
            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$_POST["start"]+1;;
                foreach ($birimler as $birim)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "baslik_no"=>$birim["baslik_no"],
                        "baslik_adi"=>$birim["baslik_adi"]
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(*) FROM tedbir_ana_baslik WHERE durum = 1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(*) FROM tedbir_ana_baslik WHERE durum = 1 AND ( baslik_no LIKE "%'.$_POST["search"]["value"].'%" OR baslik_adi LIKE "%'.$_POST["search"]["value"].'%")';

            }
            else
            {
                $sql3 = "SELECT COUNT(*) FROM tedbir_ana_baslik WHERE durum = 1";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'tedbir_alt_baslik':

    $response = array();
    $response["data"] = [];
    $sql = 'SELECT tedbir_baslik.id as id,tedbir_baslik.kritik_derecesi as kritik_derecesi,tedbir_baslik.baslik_no as baslik_no, tedbir_baslik.baslik as baslik,tedbir_ana_baslik.baslik_no AS anabaslik_no,tedbir_ana_baslik.baslik_adi AS anabaslik FROM tedbir_baslik INNER JOIN tedbir_ana_baslik ON  tedbir_baslik.ana_baslik_id=tedbir_ana_baslik.id WHERE tedbir_baslik.durum=1 ';
    $order = ["id", "DESC"];
    $column = $_POST["order"][0]["column"];
    $columnName = $_POST["columns"][$column]["data"];
    $columnOrder = $_POST["order"][0]["dir"];
    if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
    $order["0"] = $columnName;
    $order["1"] = $columnOrder;
    }
    if (!empty($_POST["search"]["value"])) {
    $sql .= ' AND (tedbir_baslik.baslik_no LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_baslik.baslik LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_ana_baslik.baslik_adi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_baslik.kritik_derecesi LIKE "%' . $_POST["search"]["value"] . '%" )';
    }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$_POST["start"]+1;
                foreach ($birimler as $birim)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "baslik"=>$birim["baslik"],
                        "baslik_no"=>$birim["baslik_no"],
                        "baslik_adi"=>$birim["anabaslik"],
                        "anabaslik_no"=>$birim["anabaslik_no"],
                        "kritik_derecesi"=>$birim["kritik_derecesi"],
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(tedbir_baslik.id) FROM tedbir_baslik INNER JOIN tedbir_ana_baslik ON  tedbir_baslik.ana_baslik_id=tedbir_ana_baslik.id WHERE tedbir_baslik.durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(tedbir_baslik.id) FROM tedbir_baslik INNER JOIN tedbir_ana_baslik ON  tedbir_baslik.ana_baslik_id=tedbir_ana_baslik.id WHERE tedbir_baslik.durum=1 AND (tedbir_baslik.baslik_no LIKE "%'.$_POST["search"]["value"].'%" OR tedbir_baslik.baslik LIKE "%'.$_POST["search"]["value"].'%" OR tedbir_ana_baslik.baslik_adi LIKE "%'.$_POST["search"]["value"].'%" OR tedbir_baslik.kritik_derecesi LIKE "%'.$_POST["search"]["value"].'%") ';

            }
            else
            {
                $sql3 = "SELECT COUNT(tedbir_baslik.id) FROM tedbir_baslik INNER JOIN tedbir_ana_baslik ON  tedbir_baslik.ana_baslik_id=tedbir_ana_baslik.id WHERE tedbir_baslik.durum=1 ";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'tedbir':
            $response = array();
            $response["data"] = [];
            $sql = 'SELECT tedbirler.id as id,tedbirler.tedbir_no as tedbir_no,tedbirler.tedbir_adi as tedbir_adi, tedbirler.tedbir_aciklama as tedbir_aciklama,tedbirler.tedbir_seviyesi as tedbir_seviyesi ,tedbir_baslik.baslik AS baslik,tedbir_baslik.baslik_no AS baslik_no FROM tedbirler INNER JOIN tedbir_baslik ON  tedbirler.tedbir_baslik_id=tedbir_baslik.id WHERE tedbirler.durum=1 ';
            $order = ["id", "DESC"];
            $column = $_POST["order"][0]["column"];
            $columnName = $_POST["columns"][$column]["data"];
            $columnOrder = $_POST["order"][0]["dir"];
            if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                $order["0"] = $columnName;
                $order["1"] = $columnOrder;
            }
            if (!empty($_POST["search"]["value"])) {
                    $sql .= ' AND (tedbirler.tedbir_no LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_adi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_aciklama LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_seviyesi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_baslik.baslik LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_baslik.baslik_no LIKE "%' . $_POST["search"]["value"] . '%")';
            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$_POST["start"]+1;
                foreach ($birimler as $birim)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "tedbir_no"=>$birim["tedbir_no"],
                        "tedbir_adi"=>$birim["tedbir_adi"],
                        "tedbir_aciklama"=>$birim["tedbir_aciklama"],
                        "tedbir_seviyesi"=>$birim["tedbir_seviyesi"],
                        "baslik"=>$birim["baslik"],
                        "baslik_no"=>$birim["baslik_no"]
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(tedbirler.id) FROM tedbirler INNER JOIN tedbir_baslik ON  tedbirler.tedbir_baslik_id=tedbir_baslik.id WHERE tedbirler.durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(tedbirler.id) FROM tedbirler INNER JOIN tedbir_baslik ON  tedbirler.tedbir_baslik_id=tedbir_baslik.id WHERE tedbirler.durum=1 AND (tedbirler.tedbir_no LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_adi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_aciklama LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_seviyesi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_baslik.baslik LIKE "%' . $_POST["search"]["value"] . '%" OR tedbir_baslik.baslik_no LIKE "%' . $_POST["search"]["value"] . '%") ';

            }
            else
            {
                $sql3 = "SELECT COUNT(tedbirler.id) FROM tedbirler INNER JOIN tedbir_baslik ON  tedbirler.tedbir_baslik_id=tedbir_baslik.id WHERE tedbirler.durum=1 ";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'denetim_soru':
            $response = array();
            $response["data"] = [];
            $sql = 'SELECT denetim_soru.id as id,denetim_soru.soru as soru,denetim_soru.denetim_yontem_onerileri as denetim_yontem_onerileri, tedbirler.tedbir_no AS tedbir_no,tedbirler.tedbir_adi AS tedbir_adi FROM denetim_soru INNER JOIN tedbirler ON  denetim_soru.tedbir_no=tedbirler.id WHERE denetim_soru.durum=1 ';
            $order = ["id", "DESC"];
            $column = $_POST["order"][0]["column"];
            $columnName = $_POST["columns"][$column]["data"];
            $columnOrder = $_POST["order"][0]["dir"];
            if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                $order["0"] = $columnName;
                $order["1"] = $columnOrder;
            }
            if (!empty($_POST["search"]["value"])) {
                $sql .= ' AND (denetim_soru.soru LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_adi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_no LIKE "%' . $_POST["search"]["value"] . '%" )';
            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$_POST["start"]+1;
                foreach ($birimler as $birim)
                {

                    $denetim_yontem_onerileri_dizi=explode("+",$birim["denetim_yontem_onerileri"]);
                    $birlesik_denetim_yontemi="";
                    foreach($denetim_yontem_onerileri_dizi as $key=>$yontem_onerisi)
                    {
                        $denetim_yontemleri_bilgi=$db->listele("denetim_yontemleri","*","id=?",array($yontem_onerisi));
                        if($key==0)
                        {
                            $birlesik_denetim_yontemi=$denetim_yontemleri_bilgi[0]["yontem_kisaltma"].' '.$denetim_yontemleri_bilgi[0]["yontem"];
                        }
                        else
                        {
                            $birlesik_denetim_yontemi.=" , ".$denetim_yontemleri_bilgi[0]["yontem_kisaltma"].' '.$denetim_yontemleri_bilgi[0]["yontem"];
                        }

                    }
                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "soru"=>$birim["soru"],
                        "tedbir_no"=>$birim["tedbir_no"],
                        "tedbir_adi"=>$birim["tedbir_adi"],
                        "denetim_yontemi"=>$birlesik_denetim_yontemi
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(denetim_soru.id) FROM denetim_soru INNER JOIN tedbirler ON  denetim_soru.tedbir_no=tedbirler.id WHERE denetim_soru.durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(denetim_soru.id) FROM denetim_soru INNER JOIN tedbirler ON  denetim_soru.tedbir_no=tedbirler.id WHERE denetim_soru.durum=1   AND (denetim_soru.soru LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_adi LIKE "%' . $_POST["search"]["value"] . '%" OR tedbirler.tedbir_no LIKE "%' . $_POST["search"]["value"] . '%" ) ';

            }
            else
            {
                $sql3 = "SELECT COUNT(denetim_soru.id) FROM denetim_soru INNER JOIN tedbirler ON  denetim_soru.tedbir_no=tedbirler.id WHERE denetim_soru.durum=1 ";
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'denetci':
            $response = array();
            $response["data"] = [];
            $sql = 'SELECT * FROM denetci_bilgi WHERE durum=1 ';
            $order = ["id", "DESC"];
            $column = $_POST["order"][0]["column"];
            $columnName = $_POST["columns"][$column]["data"];
            $columnOrder = $_POST["order"][0]["dir"];
            if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                $order["0"] = $columnName;
                $order["1"] = $columnOrder;
            }
            if (!empty($_POST["search"]["value"])) {
                $sql .= ' AND (isim LIKE "%' . $_POST["search"]["value"] . '%" OR soyisim LIKE "%' . $_POST["search"]["value"] . '%" OR mail LIKE "%' . $_POST["search"]["value"] . '%" )';
            }

            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$_POST["start"]." , ".$_POST["length"]." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$_POST["start"]+1;
                foreach ($birimler as $birim)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "isim"=>$birim["isim"],
                        "soyisim"=>$birim["soyisim"],
                        "mail"=>$birim["mail"]
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(id) FROM denetci_bilgi WHERE durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(id)  FROM denetci_bilgi WHERE durum=1 AND (isim LIKE "%' . $_POST["search"]["value"] . '%" OR soyisim LIKE "%' . $_POST["search"]["value"] . '%" OR mail LIKE "%' . $_POST["search"]["value"] . '%" ) ';

            }
            else
            {
                $sql3 =   $sql2;
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'denetim':
            $response = array();
            $response["data"] = [];
            $sql = 'SELECT * FROM denetim WHERE durum=1 ';
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
            }

            if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                $order["0"] = $columnName;
                $order["1"] = $columnOrder;
            }
            if (!empty($_POST["search"]["value"])) {
                $sql .= ' AND (kurum_adi LIKE "%' . $_POST["search"]["value"] . '%" OR denetleyen_turu LIKE "%' . $_POST["search"]["value"] . '%" OR denetleyen LIKE "%' . $_POST["search"]["value"] . '%" )';
            }
            $start=0;
            $length=10;
if(isset($_POST["start"]))
{
    $start=$_POST["start"];
}
            if(isset($_POST["length"]))
            {
                $length=$_POST["length"];
            }
            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$start." , ".$length." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$start+1;
                foreach ($birimler as $birim)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "kurum_adi"=>$birim["kurum_adi"],
                        "denetleyen_turu"=>$birim["denetleyen_turu"],
                        "denetleyen"=>$birim["denetleyen"],
                        "denetim_tarihi"=>tarih_cevir($birim["denetim_tarihi"])
                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(id) FROM denetim WHERE durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(id)  FROM denetim WHERE durum=1 AND (kurum_adi LIKE "%' . $_POST["search"]["value"] . '%" OR denetleyen_turu LIKE "%' . $_POST["search"]["value"] . '%" OR denetleyen LIKE "%' . $_POST["search"]["value"] . '%" ) ';

            }
            else
            {
                $sql3 =   $sql2;
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
 case 'denetim_raporu':
            $response = array();
            $response["data"] = [];
            $sql = 'SELECT denetim_programi.id,
       denetim_programi.bilgi_alinacak_personel,
       denetim_programi.hazirlanmasi_gereken_belge,
       denetim_programi.denetim_zamani,
       denetim_programi_hedef.hedef,
       denetim_programi_hedef_surec.surec,
       denetim.kurum_adi,
       denetim.denetleyen_turu,
       denetim.denetleyen,
       denetim.denetim_tarihi,
       denetci_bilgi.isim as denetci_isim,
       denetci_bilgi.soyisim as denetci_soyisim 
FROM `denetim_programi`
LEFT JOIN denetim ON denetim.id=denetim_programi.denetim_id
LEFT JOIN denetci_bilgi ON denetci_bilgi.id=denetim_programi.denetci_id
LEFT JOIN denetim_programi_hedef ON denetim_programi_hedef.id=denetim_programi.hedef_id
LEFT JOIN denetim_programi_hedef_surec ON denetim_programi_hedef_surec.id=denetim_programi.surec_id
WHERE denetim_programi.durum=1 ';
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
            }

            if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                $order["0"] = $columnName;
                $order["1"] = $columnOrder;
            }
            if (!empty($_POST["search"]["value"])) {
                $sql .= ' AND (denetim.kurum_adi LIKE "%' . $_POST["search"]["value"] . '%" OR denetim.denetleyen LIKE "%' . $_POST["search"]["value"] . '%" OR denetci_bilgi.isim LIKE "%' . $_POST["search"]["value"] . '%" OR denetci_bilgi.soyisim LIKE "%'.$_POST["search"]["value"].'%" OR denetim_programi_hedef.hedef LIKE "%'.$_POST["search"]["value"].'%")';
            }
            $start=0;
            $length=10;
            if(isset($_POST["start"]))
            {
                $start=$_POST["start"];
            }
            if(isset($_POST["length"]))
            {
                $length=$_POST["length"];
            }
            $sql.=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            $sql.=" LIMIT ".$start." , ".$length." ";

            $birimler_sorgu=$db->query($sql);

            $birimler=$birimler_sorgu->fetchAll(PDO::FETCH_ASSOC);

            if(count($birimler)>0)
            {
                $say=$start+1;
                foreach ($birimler as $birim)
                {

                    $response["data"][]=array(
                        "sira"=>$say,
                        "id"=>$birim["id"],
                        "bilgi_alinacak_personel"=>$birim["bilgi_alinacak_personel"],
                        "hazirlanmasi_gereken_belge"=>$birim["hazirlanmasi_gereken_belge"],
                        "denetim_zamani"=>$birim["denetim_zamani"],
                        "hedef"=>$birim["hedef"],
                        "surec"=>$birim["surec"],
                        "kurum_adi"=>$birim["kurum_adi"],
                        "denetleyen_turu"=>$birim["denetleyen_turu"],
                        "denetleyen"=>$birim["denetleyen"],
                        "denetim_tarihi"=>$birim["denetim_tarihi"],
                        "denetci_isim"=>$birim["denetci_isim"],
                        "denetci_soyisim"=>$birim["denetci_soyisim"],

                    );
                    $say++;

                }
            }
            $sql2 = "SELECT COUNT(denetim_programi.id) FROM `denetim_programi`
LEFT JOIN denetim ON denetim.id=denetim_programi.denetim_id
LEFT JOIN denetci_bilgi ON denetci_bilgi.id=denetim_programi.denetci_id
LEFT JOIN denetim_programi_hedef ON denetim_programi_hedef.id=denetim_programi.hedef_id
LEFT JOIN denetim_programi_hedef_surec ON denetim_programi_hedef_surec.id=denetim_programi.surec_id
WHERE denetim_programi.durum=1 ";
            $res = $db->query($sql2);
            $count = $res->fetchColumn();
            if(!empty($_POST["search"]["value"]))
            {
                $sql3 = 'SELECT COUNT(denetim_programi.id)  FROM `denetim_programi`
LEFT JOIN denetim ON denetim.id=denetim_programi.denetim_id
LEFT JOIN denetci_bilgi ON denetci_bilgi.id=denetim_programi.denetci_id
LEFT JOIN denetim_programi_hedef ON denetim_programi_hedef.id=denetim_programi.hedef_id
LEFT JOIN denetim_programi_hedef_surec ON denetim_programi_hedef_surec.id=denetim_programi.surec_id
WHERE denetim_programi.durum=1 AND (denetim.kurum_adi LIKE "%' . $_POST["search"]["value"] . '%" OR denetim.denetleyen LIKE "%' . $_POST["search"]["value"] . '%" OR denetci_bilgi.isim LIKE "%' . $_POST["search"]["value"] . '%" OR denetci_bilgi.soyisim LIKE "%'.$_POST["search"]["value"].'%" OR denetim_programi_hedef.hedef LIKE "%'.$_POST["search"]["value"].'%")';

            }
            else
            {
                $sql3 =   $sql2;
            }
            $res3 = $db->query($sql3);
            $count2 = $res3->fetchColumn();

            $response["recordsTotal"]=$count;
            $response["recordsFiltered"]=$count2;
            echo json_encode($response);
            break;
        case 'denetim_denetci':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";


            $alanlar=array("denetim_gorevlendirilme_turu.adi","denetim_rolu.rol","denetim.kurum_adi","denetci_bilgi.isim AS isim",
                "denetci_bilgi.soyisim AS soyisim","denetci_bilgi.mail","denetim_denetci.uzmanlik_alani");
            $alan_basliklari=array("görevlendirilme_turu","rol","kurum_adi","denetim_tarihi","isim","soyisim","mail","uzmanlik_alani");
            $sql='SELECT denetim_denetci.uzmanlik_alani AS uzmanlik_alani,denetim_denetci.id AS id,denetim_gorevlendirilme_turu.adi AS görevlendirilme_turu,denetim_rolu.rol AS rol,denetim.kurum_adi AS kurum_adi,denetim.denetim_tarihi AS denetim_tarihi,denetci_bilgi.isim AS isim,denetci_bilgi.soyisim AS soyisim, denetci_bilgi.mail AS mail FROM `denetim_denetci` LEFT JOIN  denetim ON denetim_denetci.denetim_id=denetim.id LEFT JOIN denetci_bilgi ON denetim_denetci.denetci_id=denetci_bilgi.id LEFT JOIN denetim_rolu ON denetim_denetci.denetim_rolu=denetim_rolu.id  LEFT JOIN denetim_gorevlendirilme_turu ON denetim_denetci.gorevlendirme_turu=denetim_gorevlendirilme_turu.id WHERE denetim_denetci.durum=1 ';
            $sql1='SELECT COUNT(denetim_denetci.id) FROM `denetim_denetci` LEFT JOIN  denetim ON denetim_denetci.denetim_id=denetim.id LEFT JOIN denetci_bilgi ON denetim_denetci.denetci_id=denetci_bilgi.id LEFT JOIN denetim_rolu ON denetim_denetci.denetim_rolu=denetim_rolu.id  LEFT JOIN denetim_gorevlendirilme_turu ON denetim_denetci.gorevlendirme_turu=denetim_gorevlendirilme_turu.id WHERE denetim_denetci.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];
                    foreach($alan_basliklari as $baslik)
                    {
                        if($baslik=="denetim_tarihi")
                        {
                            $dizii[$baslik]=tarih_cevir($data[$baslik]);
                        }
                        else
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }


                    }
                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);


            break;
        case 'denetim_varlik':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";


            $alanlar=array("denetim_varlik.varlik_sayisi","denetim.kurum_adi","denetim.denetim_tarihi","varlik_ana_grup.adi","varlik_alt_gruplari.grup_adi","varlik_alt_gruplari.kritik_derecesi");
            $alan_basliklari=array("toplam_varlik_sayisi","kurum_adi","denetim_tarihi","ana_grup_adi","grup_adi","kritik_derecesi");
            $sql='SELECT denetim_varlik.id AS id,denetim_varlik.varlik_sayisi AS toplam_varlik_sayisi, denetim.kurum_adi AS kurum_adi,denetim.denetim_tarihi AS denetim_tarihi, varlik_ana_grup.adi AS ana_grup_adi ,varlik_alt_gruplari.grup_adi AS grup_adi ,varlik_alt_gruplari.kritik_derecesi AS kritik_derecesi FROM denetim_varlik 
LEFT JOIN varlik_ana_grup ON denetim_varlik.ana_grup_id=varlik_ana_grup.id 
LEFT JOIN varlik_alt_gruplari ON denetim_varlik.grup_id=varlik_alt_gruplari.id 
LEFT JOIN denetim ON denetim_varlik.denetim_id=denetim.id 
WHERE denetim_varlik.durum=1 ';
            $sql1='SELECT COUNT(denetim_varlik.id) FROM denetim_varlik 
LEFT JOIN varlik_ana_grup ON denetim_varlik.ana_grup_id=varlik_ana_grup.id 
LEFT JOIN varlik_alt_gruplari ON denetim_varlik.grup_id=varlik_alt_gruplari.id 
LEFT JOIN denetim ON denetim_varlik.denetim_id=denetim.id 
WHERE denetim_varlik.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {


                        if($key==0)
                        {
                            $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                        }
                        else
                        {
                            $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                        }


                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }

            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];
                    foreach($alan_basliklari as $baslik)
                    {
                        if($baslik=="denetim_tarihi")
                        {
                            $dizii[$baslik]=tarih_cevir($data[$baslik]);
                        }
                        else
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }


                    }
                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);


            break;
        case 'denetim_programi_hedef_surec':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";


            $alanlar=array("denetim_programi_hedef_surec.surec","denetim_programi_hedef.hedef");
            $alan_basliklari=array("surec","hedef");
            $sql='SELECT denetim_programi_hedef_surec.id AS id,denetim_programi_hedef_surec.surec AS surec, denetim_programi_hedef.hedef as hedef FROM denetim_programi_hedef_surec LEFT JOIN  denetim_programi_hedef ON denetim_programi_hedef_surec.hedef_id=denetim_programi_hedef.id  WHERE denetim_programi_hedef_surec.durum=1 ';
            $sql1='SELECT COUNT(denetim_programi_hedef_surec.id) FROM denetim_programi_hedef_surec LEFT JOIN  denetim_programi_hedef ON denetim_programi_hedef_surec.hedef_id=denetim_programi_hedef.id  WHERE denetim_programi_hedef_surec.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];
                    foreach($alan_basliklari as $baslik)
                    {
                            $dizii[$baslik]=$data[$baslik];
                    }
                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);


            break;
        case 'varlik_tedbir_iliskisi':

                $response = array();
                $response["data"] = [];
                $order = ["id", "DESC"];
                if(isset($_POST["order"]))
                {
                    $column = $_POST["order"][0]["column"];
                    $columnName = $_POST["columns"][$column]["data"];
                    $columnOrder = $_POST["order"][0]["dir"];
                    if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                        $order["0"] = $columnName;
                        $order["1"] = $columnOrder;
                    }
                }
                $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
                if(isset($_POST["start"]) && isset($_POST["length"]))
                {
                    $start=$_POST["start"];
                    $length=$_POST["length"];
                }
                else
                {
                    $start=0;
                    $length=10;
                }
                $limit=" LIMIT ".$start." , ".$length." ";
                $alanlar=array("varlik_ana_grup.adi","tedbir_ana_baslik.baslik_adi");
                $alan_basliklari=array("varlik","tedbir");
                $sql='SELECT varlik_tedbir_iliskisi.id AS id,varlik_ana_grup.adi AS varlik, tedbir_ana_baslik.baslik_adi AS tedbir FROM varlik_tedbir_iliskisi LEFT JOIN  varlik_ana_grup ON varlik_tedbir_iliskisi.varlik_id=varlik_ana_grup.id  LEFT JOIN  tedbir_ana_baslik ON varlik_tedbir_iliskisi.tedbir_id=tedbir_ana_baslik.id WHERE varlik_tedbir_iliskisi.durum=1 ';
                $sql1='SELECT COUNT(varlik_tedbir_iliskisi.id) FROM varlik_tedbir_iliskisi LEFT JOIN  varlik_ana_grup ON varlik_tedbir_iliskisi.varlik_id=varlik_ana_grup.id  LEFT JOIN  tedbir_ana_baslik ON varlik_tedbir_iliskisi.tedbir_id=tedbir_ana_baslik.id WHERE varlik_tedbir_iliskisi.durum=1';
                $search="";
                if(!empty($_POST["search"]["value"]))
                {
                    $search=' ( ';
                    foreach($alanlar as $key=>$alan)
                    {
                        if($key==0)
                        {
                            $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                        }
                        else
                        {
                            $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                        }
                    }
                    $search.=' )';
                }
                if(!empty($search))
                {
                    $sql_son=$sql.' AND '.$search;
                    $sql_son2=$sql1.' AND '.$search;
                }
                else
                {
                    $sql_son=$sql;
                    $sql_son2=$sql1;

                }
                $sorgu_sql=$sql_son.''.$order.''.$limit;
                $sorgu=$db->query($sorgu_sql);

                $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


                $res = $db->query($sql1);
                $tum_alanlar_sayisi = $res->fetchColumn();

                $res2 = $db->query($sql_son2);
                $gosterilen_alanlar_sayisi = $res2->fetchColumn();

                if(count($datas)>0)
                {
                    $say=$start+1;
                    foreach ($datas as $data)
                    {
                        $dizii=[];
                        $dizii["sira"]=$say;
                        $dizii["id"]=$data["id"];
                        foreach($alan_basliklari as $baslik)
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }
                        $response["data"][]=$dizii;

                        $say++;

                    }
                }

                $response["recordsTotal"]=$tum_alanlar_sayisi;
                $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
                echo json_encode($response);




            break;
        case 'varlik_grubu_tedbirler':

            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi");
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql='SELECT denetim.id AS id,denetim.kurum_adi AS kurum_adi,denetim.denetim_tarihi AS denetim_tarihi  FROM denetim WHERE durum=1 AND id IN(SELECT denetim_id FROM varlik_grubu_tedbir WHERE durum=1 GROUP BY denetim_id) ';
            $sql1='SELECT COUNT(denetim.id) FROM denetim WHERE durum=1 AND id IN(SELECT denetim_id FROM varlik_grubu_tedbir WHERE durum=1 GROUP BY denetim_id) ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];
                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }
                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);




            break;
        case 'denetim_cevaplar':


            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi");
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql='SELECT denetim.id AS id,denetim.kurum_adi AS kurum_adi,denetim.denetim_tarihi AS denetim_tarihi  FROM denetim WHERE durum=1 AND id IN(SELECT denetim_id FROM denetim_cevap WHERE durum=1 GROUP BY denetim_id) ';
            $sql1='SELECT COUNT(denetim.id) FROM denetim WHERE durum=1 AND id IN(SELECT denetim_id FROM denetim_cevap WHERE durum=1 GROUP BY denetim_id) ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];
                    $bitme_orani=0;
                    $denetim_varlik_gruplari=$db->listele("denetim_varlik","grup_id","denetim_id=? GROUP BY grup_id ",array($data["id"]));
                    $olmayan_gruplar=array();
                    if(count($denetim_varlik_gruplari)>0)
                    {
                        foreach($denetim_varlik_gruplari as $dvg)
                        {
                            $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($data["id"],$dvg["grup_id"],1));
                            if(count($varlik_grubu_tedbir_kontrol)==0)
                            {
                                $olmayan_gruplar[]=$dvg["grup_id"];
                            }
                        }
                    }
                    if(count($olmayan_gruplar)==0)
                    {
                        $toplam_soru_sayisi=0;
                        $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND durum=?",array($data["id"],1));
                        if(count($varlik_grubu_tedbir_kontrol)>0)
                        {

                            foreach ($varlik_grubu_tedbir_kontrol as $vgtk)
                            {
                                $denetim_soru=$db->listele("denetim_soru","*","tedbir_no=? AND durum=?",array($vgtk["tedbir_id"],1));
                                $toplam_soru_sayisi+=count($denetim_soru);
                            }
                        }
                        $denetim_cevap=$db->listele("denetim_cevap","*","denetim_id=? AND durum=?",array($data["id"],1));
                        $bitme_orani= count($denetim_cevap)/$toplam_soru_sayisi*100;
                    }
                    else
                    {
                        $bitme_orani= 0;
                    }
                    $dizii["bitme_orani"]=intval($bitme_orani);
                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);




            break;
        case 'calisma_formu':


            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("calisma_formu.referans_calisma_formlari","denetci_bilgi.isim","denetci_bilgi.soyisim","gozdengeciren.isim","gozdengeciren.soyisim","calisma_formu.form_no","calisma_formu.orneklem_secimi_hakkinda_bilgi","calisma_formu.kanitlar","calisma_formu.degerlendirmeler");
            $alan_basliklari=array("referans_calisma_formlari","denetci_ismi","gozdengeciren_ismi","form_no","olusturma_tarihi","gozden_gecirme_tarihi","baslangic_tarihi","bitis_tarihi","orneklem_secimi_hakkinda_bilgi","kanitlar","degerlendirmeler");
            $sql='SELECT calisma_formu.referans_calisma_formlari ,calisma_formu.id AS id, CONCAT(denetci_bilgi.isim," ",denetci_bilgi.soyisim) AS denetci_ismi,CONCAT(gozdengeciren.isim," " ,gozdengeciren.soyisim) AS gozdengeciren_ismi,calisma_formu.form_no AS form_no,calisma_formu.olusturma_tarihi AS olusturma_tarihi,calisma_formu.gozden_gecirme_tarihi AS gozden_gecirme_tarihi,calisma_formu.baslangic_tarihi AS baslangic_tarihi,calisma_formu.bitis_tarihi AS bitis_tarihi,calisma_formu.orneklem_secimi_hakkinda_bilgi,calisma_formu.kanitlar AS kanitlar,calisma_formu.degerlendirmeler FROM calisma_formu 
LEFT JOIN denetci_bilgi ON denetci_bilgi.id=calisma_formu.olusturan_denetci 
LEFT JOIN denetci_bilgi AS gozdengeciren ON gozdengeciren.id=calisma_formu.gozden_geciren_denetci
WHERE calisma_formu.durum=1';
            $sql1='SELECT COUNT(calisma_formu.id) FROM calisma_formu 
LEFT JOIN denetci_bilgi ON denetci_bilgi.id=calisma_formu.olusturan_denetci 
LEFT JOIN denetci_bilgi AS gozdengeciren ON gozdengeciren.id=calisma_formu.gozden_geciren_denetci
WHERE calisma_formu.durum=1 ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);




            break;
        case 'uygulama_denetim':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi");
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql='SELECT denetim.id AS id, denetim.kurum_adi,denetim.denetim_tarihi FROM denetim_uygulama_sureci
LEFT JOIN denetim ON denetim.id=denetim_uygulama_sureci.denetim_id
LEFT JOIN uygulama_sureci_sorulari ON uygulama_sureci_sorulari.id=denetim_uygulama_sureci.soru_id
 WHERE denetim_uygulama_sureci.durum=1 GROUP BY denetim_uygulama_sureci.denetim_id ';
            $sql1='SELECT COUNT(denetim.id) FROM denetim_uygulama_sureci
LEFT JOIN denetim ON denetim.id=denetim_uygulama_sureci.denetim_id
LEFT JOIN uygulama_sureci_sorulari ON uygulama_sureci_sorulari.id=denetim_uygulama_sureci.soru_id
 WHERE denetim_uygulama_sureci.durum=1 GROUP BY denetim_uygulama_sureci.denetim_id';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'personel':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("isim","soyisim","unvan","mail");
            $alan_basliklari=array("isim","soyisim","unvan","mail");
            $sql='SELECT * FROM bilgi_alinan_personel WHERE durum=1  ';
            $sql1='SELECT COUNT(*) FROM bilgi_alinan_personel WHERE durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'personel_denetim':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi","bilgi_alinan_personel.isim","bilgi_alinan_personel.soyisim","bilgi_alinan_personel.unvan");
            $alan_basliklari=array("kurum_adi","denetim_tarihi","isim","soyisim","unvan");
            $sql='SELECT denetim_personel_bilgi.id,denetim.kurum_adi,denetim.denetim_tarihi,bilgi_alinan_personel.isim,bilgi_alinan_personel.soyisim,bilgi_alinan_personel.unvan FROM denetim_personel_bilgi LEFT JOIN bilgi_alinan_personel ON bilgi_alinan_personel.id=denetim_personel_bilgi.personel_id LEFT JOIN denetim ON denetim.id=denetim_personel_bilgi.denetim_id WHERE denetim_personel_bilgi.durum=1  ';
            $sql1='SELECT COUNT(denetim_personel_bilgi.id) FROM denetim_personel_bilgi LEFT JOIN bilgi_alinan_personel ON bilgi_alinan_personel.id=denetim_personel_bilgi.personel_id LEFT JOIN denetim ON denetim.id=denetim_personel_bilgi.denetim_id WHERE denetim_personel_bilgi.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'denetim_raporlari':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi");
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql='SELECT * FROM denetim WHERE denetim.durum=1  ';
            $sql1='SELECT COUNT(*) FROM denetim WHERE denetim.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }
                    $denetim_denetci_kontrol=$db->listele("denetim_denetci","*","denetim_id=? AND durum=?",array($data["id"],1));
                    if(count($denetim_denetci_kontrol)>0)
                    {
                        $dizii["eka"]=1;
                    }
                    else
                    {
                        $dizii["eka"]=0;
                    }
                    $denetim_varlik=$db->listele("denetim_varlik","*","denetim_id=? AND durum=?",array($data["id"],1));
                    if(count($denetim_varlik)>0)
                    {
                        $dizii["ekb"]=1;
                    }
                    else
                    {
                        $dizii["ekb"]=0;
                    }
                    $denetim_programi_bilgileri=$db->listele("denetim_programi","*","denetim_id=? AND durum=?",array($data["id"],1));
                    if(count($denetim_programi_bilgileri)>0)
                    {
                        $dizii["ekc"]=1;
                    }
                    else
                    {
                        $dizii["ekc"]=0;
                    }
                    $denetim_uygulama_sureci=$db->listele("denetim_uygulama_sureci","*","denetim_id=? AND durum=?",array($data["id"],1));
                    if(count($denetim_uygulama_sureci)>0)
                    {
                        $dizii["eke"]=1;
                    }
                    else
                    {
                        $dizii["eke"]=0;
                    }

                    $tedbir_etkinlik_durumu=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=?",array($data["id"],1));
                    if(count($tedbir_etkinlik_durumu)>0)
                    {
                        $dizii["ekf"]=1;
                    }
                    else
                    {
                        $dizii["ekf"]=0;
                    }

                    $denetim_cevap_durumu=$db->listele("denetim_cevap","*","denetim_id=? AND durum=? AND bulgu<>?",array($data["id"],1,""));
                    if(count($denetim_cevap_durumu)>0)
                    {
                        $dizii["ekg"]=1;
                    }
                    else
                    {
                        $dizii["ekg"]=0;
                    }


                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'tedbir_etkinlik_durumu':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi");
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql=' SELECT * FROM denetim WHERE id IN(SELECT denetim_id  FROM tedbir_etkinlik_durumu WHERE tedbir_etkinlik_durumu.durum=1 GROUP BY denetim_id)  ';
            $sql1='SELECT COUNT(*) FROM denetim WHERE id IN(SELECT denetim_id  FROM tedbir_etkinlik_durumu WHERE tedbir_etkinlik_durumu.durum=1 GROUP BY denetim_id)';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
            case 'anket_cevap':

                $response = array();
                $response["data"] = [];
                $order = ["id", "DESC"];
                if(isset($_POST["order"]))
                {
                    $column = $_POST["order"][0]["column"];
                    $columnName = $_POST["columns"][$column]["data"];
                    $columnOrder = $_POST["order"][0]["dir"];
                    if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                        $order["0"] = $columnName;
                        $order["1"] = $columnOrder;
                    }
                }
                $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
                if(isset($_POST["start"]) && isset($_POST["length"]))
                {
                    $start=$_POST["start"];
                    $length=$_POST["length"];
                }
                else
                {
                    $start=0;
                    $length=10;
                }
                $limit=" LIMIT ".$start." , ".$length." ";
                $alanlar=array("anket_soru.soru","anket_secenek.secenek","varlik_alt_gruplari.grup_adi","anket.anket_tarihi","anket.anket_adi");
                $alan_basliklari=array("soru","cevap","grup_adi","anket_tarihi","anket_adi");
                $sql=' SELECT anket.anket_adi,anket.anket_tarihi AS anket_tarihi,anket_degerleri.id AS id, anket_soru.soru AS soru,anket_secenek.secenek AS cevap,varlik_alt_gruplari.grup_adi AS grup_adi FROM anket_degerleri 
    LEFT JOIN anket_soru ON anket_soru.id=anket_degerleri.soru_id 
    LEFT JOIN anket_secenek ON anket_secenek.id=anket_degerleri.cevap_id
    LEFT JOIN varlik_alt_gruplari ON varlik_alt_gruplari.id=anket_degerleri.varlik_grubu_id
    LEFT JOIN anket ON anket.id=anket_degerleri.anket_id
    WHERE anket_degerleri.durum=1  ';
                $sql1='SELECT COUNT(anket_degerleri.id) FROM anket_degerleri LEFT JOIN anket_soru ON anket_soru.id=anket_degerleri.soru_id 
    LEFT JOIN anket_secenek ON anket_secenek.id=anket_degerleri.cevap_id
    LEFT JOIN varlik_alt_gruplari ON varlik_alt_gruplari.id=anket_degerleri.varlik_grubu_id
    LEFT JOIN anket ON anket.id=anket_degerleri.anket_id
    WHERE anket_degerleri.durum=1 ';
                $search="";
                if(!empty($_POST["search"]["value"]))
                {
                    $search=' ( ';
                    foreach($alanlar as $key=>$alan)
                    {
    
                        if($key==0)
                        {
                            if($alan=="anket.anket_tarihi")
                            {
                                $search.=$alan.'= "'.tarih_cevir($_POST["search"]["value"]).'" ';
                            }
                            else
                            {
                                $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                            }
    
    
                        }
                        else
                        {
                            if($alan=="anket.anket_tarihi")
                            {
                                $search.=' OR '.$alan.'= "'.tarih_cevir($_POST["search"]["value"]).'" ';
                            }
                            else
                            {
                                $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                            }
    
                        }
                    }
                    $search.=' )';
                }
                if(!empty($search))
                {
                    $sql_son=$sql.' AND '.$search;
                    $sql_son2=$sql1.' AND '.$search;
                }
                else
                {
                    $sql_son=$sql;
                    $sql_son2=$sql1;
    
                }
                $sorgu_sql=$sql_son.''.$order.''.$limit;
                $sorgu=$db->query($sorgu_sql);
    
                $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
    
    
                $res = $db->query($sql1);
                $tum_alanlar_sayisi = $res->fetchColumn();
    
                $res2 = $db->query($sql_son2);
                $gosterilen_alanlar_sayisi = $res2->fetchColumn();
    
                if(count($datas)>0)
                {
                    $say=$start+1;
                    foreach ($datas as $data)
                    {
                        $dizii=[];
                        $dizii["sira"]=$say;
                        $dizii["id"]=$data["id"];
    
                        foreach($alan_basliklari as $baslik)
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }
    
                        $response["data"][]=$dizii;
    
                        $say++;
    
                    }
                }
    
                $response["recordsTotal"]=$tum_alanlar_sayisi;
                $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
                echo json_encode($response);
                break;
            case 'anket_bilgi':
                $response = array();
                $response["data"] = [];
                $order = ["id", "DESC"];
                if(isset($_POST["order"]))
                {
                    $column = $_POST["order"][0]["column"];
                    $columnName = $_POST["columns"][$column]["data"];
                    $columnOrder = $_POST["order"][0]["dir"];
                    if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                        $order["0"] = $columnName;
                        $order["1"] = $columnOrder;
                    }
                }
                $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
                if(isset($_POST["start"]) && isset($_POST["length"]))
                {
                    $start=$_POST["start"];
                    $length=$_POST["length"];
                }
                else
                {
                    $start=0;
                    $length=10;
                }
                $limit=" LIMIT ".$start." , ".$length." ";
                $alanlar=array("anket.anket_tarihi","anket.onaylayan","anket.koordinatörü","anket.anket_adi");
                $alan_basliklari=array("anket_adi","anket_tarihi","onaylayan","koordinatörü");
                $sql=' SELECT * FROM anket WHERE anket.durum>0  ';
                $sql1='SELECT COUNT(*) FROM anket WHERE anket.durum>0 ';
                $search="";
                if(!empty($_POST["search"]["value"]))
                {
                    $search=' ( ';
                    foreach($alanlar as $key=>$alan)
                    {
                        if($key==0)
                        {
                            if($_POST["search"]["value"]=="ONAY BEKLİYOR")
                            {
                                $search.=' durum=2 ';
                            }
                           else if($_POST["search"]["value"]=="ONAYLANDI")
                            {
                                $search.=' durum=1 ';
                            }
                            else
                            {
                                $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                            }
    
                        }
                        else
                        {
                            if($_POST["search"]["value"]=="ONAY BEKLİYOR")
                            {
                                $search.=' OR durum=2 ';
                            }
                            else if($_POST["search"]["value"]=="ONAYLANDI")
                            {
                                $search.=' OR durum=1 ';
                            }
                            else {
                                $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                            }
                        }
                    }
                    $search.=' )';
                }
                if(!empty($search))
                {
                    $sql_son=$sql.' AND '.$search;
                    $sql_son2=$sql1.' AND '.$search;
                }
                else
                {
                    $sql_son=$sql;
                    $sql_son2=$sql1;
    
                }
                $sorgu_sql=$sql_son.''.$order.''.$limit;
                $sorgu=$db->query($sorgu_sql);
    
                $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
    
    
                $res = $db->query($sql1);
                $tum_alanlar_sayisi = $res->fetchColumn();
    
                $res2 = $db->query($sql_son2);
                $gosterilen_alanlar_sayisi = $res2->fetchColumn();
    
                if(count($datas)>0)
                {
                    $say=$start+1;
                    foreach ($datas as $data)
                    {
                        $dizii=[];
                        $dizii["sira"]=$say;
                        $dizii["id"]=$data["id"];
                        $sorgu_deger_kontrol=$db->prepare('SELECT * FROM anket_degerleri WHERE anket_id=? AND durum=?');
                        $sorgu_deger_kontrol->execute(array($data["id"],1));
                       $sonuc_deger_kontrol= $sorgu_deger_kontrol->fetchAll(PDO::FETCH_ASSOC);
                       if(count($sonuc_deger_kontrol)>0)
                       {
                           $dizii["onayla_btn"]=1;
                       }
                       else
                       {
                           $dizii["onayla_btn"]=0;
                       }
    
                        $dizii["durum_kontrol"]=$data["durum"];
                        if($data["durum"]==1)
                        {
                            $dizii["durum"]="ONAYLANDI";
                            $dizii["onayla_btn"]=0;
                        }
                        if($data["durum"]==2)
                        {
                            if($dizii["onayla_btn"]==1)
                            {
                                $dizii["durum"]="ONAY BEKLİYOR";
                            }
                            else
                            {
                                $dizii["durum"]="ANKET VERİLERİ YÜKLENMEMİŞ ONAY YAPILAMAZ";
                            }
    
                        }
    
                        foreach($alan_basliklari as $baslik)
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }
    
                        $response["data"][]=$dizii;
    
                        $say++;
    
                    }
                }
    
                $response["recordsTotal"]=$tum_alanlar_sayisi;
                $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
                echo json_encode($response);
                break;
                case 'anket_katilimci':
                    $response = array();
                    $response["data"] = [];
                    $order = ["id", "DESC"];
                    if(isset($_POST["order"]))
                    {
                        $column = $_POST["order"][0]["column"];
                        $columnName = $_POST["columns"][$column]["data"];
                        $columnOrder = $_POST["order"][0]["dir"];
                        if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                            $order["0"] = $columnName;
                            $order["1"] = $columnOrder;
                        }
                    }
                    $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
                    if(isset($_POST["start"]) && isset($_POST["length"]))
                    {
                        $start=$_POST["start"];
                        $length=$_POST["length"];
                    }
                    else
                    {
                        $start=0;
                        $length=10;
                    }
                    $limit=" LIMIT ".$start." , ".$length." ";
                    $alanlar=array("varlik_alt_gruplari.grup_no","varlik_alt_gruplari.grup_adi","anket_bilgi.katilimci","anket_bilgi.gorev","anket_bilgi.birim","anket_bilgi.birim","anket.anket_adi");
                    $alan_basliklari=array("grup_no","grup_adi","katilimci","gorev","birim","irtibat","tarih","anket_tarihi","anket_adi");
                    $sql=' SELECT varlik_alt_gruplari.grup_no,varlik_alt_gruplari.grup_adi,anket.anket_tarihi AS anket_tarihi,anket.anket_adi,anket_bilgi.id as id,anket_bilgi.katilimci as katilimci,anket_bilgi.gorev AS gorev,anket_bilgi.birim AS birim,anket_bilgi.birim AS irtibat,anket_bilgi.tarih AS tarih FROM anket_bilgi LEFT JOIN  varlik_alt_gruplari ON varlik_alt_gruplari.id=anket_bilgi.varlik_grubu_id LEFT JOIN anket ON anket.id=anket_bilgi.anket_id WHERE anket_bilgi.durum>0  ';
                    $sql1='SELECT COUNT(*) FROM anket_bilgi LEFT JOIN  varlik_alt_gruplari ON varlik_alt_gruplari.id=anket_bilgi.varlik_grubu_id LEFT JOIN anket ON anket.id=anket_bilgi.anket_id WHERE anket_bilgi.durum>0 ';
                    $search="";
                    if(!empty($_POST["search"]["value"]))
                    {
                        $search=' ( ';
                        foreach($alanlar as $key=>$alan)
                        {
                            if($key==0)
                            {
        
                                    $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
        
                            }
                            else
                            {
                                    $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                            }
                        }
                        $search.=' )';
                    }
                    if(!empty($search))
                    {
                        $sql_son=$sql.' AND '.$search;
                        $sql_son2=$sql1.' AND '.$search;
                    }
                    else
                    {
                        $sql_son=$sql;
                        $sql_son2=$sql1;
        
                    }
                    $sorgu_sql=$sql_son.''.$order.''.$limit;
                    $sorgu=$db->query($sorgu_sql);
        
                    $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        
        
                    $res = $db->query($sql1);
                    $tum_alanlar_sayisi = $res->fetchColumn();
        
                    $res2 = $db->query($sql_son2);
                    $gosterilen_alanlar_sayisi = $res2->fetchColumn();
        
                    if(count($datas)>0)
                    {
                        $say=$start+1;
                        foreach ($datas as $data)
                        {
                            $dizii=[];
                            $dizii["sira"]=$say;
                            $dizii["id"]=$data["id"];
        
                            foreach($alan_basliklari as $baslik)
                            {
        
                                $dizii[$baslik]=$data[$baslik];
                            }
        
                            $response["data"][]=$dizii;
        
                            $say++;
        
                        }
                    }
        
                    $response["recordsTotal"]=$tum_alanlar_sayisi;
                    $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
                    echo json_encode($response);
                    break;
        case 'denetim_gorusu':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi",);
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql=' SELECT denetim.kurum_adi ,denetim.denetim_tarihi,denetim_gorusu.id AS id FROM denetim_gorusu LEFT JOIN denetim ON denetim.id=denetim_gorusu.denetim_id WHERE denetim_gorusu.durum=1  ';
            $sql1='SELECT COUNT(*) FROM denetim_gorusu LEFT JOIN denetim ON denetim.id=denetim_gorusu.denetim_id WHERE denetim_gorusu.durum=1 ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {

                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'anket_ekc1':
            if(is_numeric($_GET["anket_id"]) && isset($_GET["anket_id"]))
            {
                $anket_id=$_GET["anket_id"];
                $response = array();
                $response["data"] = [];
                $order = ["id", "DESC"];
                if(isset($_POST["order"]))
                {
                    $column = $_POST["order"][0]["column"];
                    $columnName = $_POST["columns"][$column]["data"];
                    $columnOrder = $_POST["order"][0]["dir"];
                    if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                        $order["0"] = $columnName;
                        $order["1"] = $columnOrder;
                    }
                }
                $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
                if(isset($_POST["start"]) && isset($_POST["length"]))
                {
                    $start=$_POST["start"];
                    $length=$_POST["length"];
                }
                else
                {
                    $start=0;
                    $length=10;
                }
                $limit=" LIMIT ".$start." , ".$length." ";
                $alanlar=array("varlik_alt_gruplari.grup_no","varlik_alt_gruplari.grup_adi",);
                $alan_basliklari=array("grup_no","grup_adi");
                $sql=' SELECT varlik_alt_gruplari.id,varlik_alt_gruplari.grup_no,varlik_alt_gruplari.grup_adi FROM varlik_alt_gruplari WHERE varlik_alt_gruplari.id IN(SELECT anket_degerleri.varlik_grubu_id FROM anket_degerleri 
WHERE anket_degerleri.anket_id='.$_GET["anket_id"].' AND anket_degerleri.durum>0 GROUP BY anket_degerleri.varlik_grubu_id) ';
                $sql1='SELECT COUNT(varlik_alt_gruplari.id) FROM varlik_alt_gruplari WHERE varlik_alt_gruplari.id IN(SELECT anket_degerleri.varlik_grubu_id FROM anket_degerleri 
WHERE anket_degerleri.anket_id='.$_GET["anket_id"].' AND anket_degerleri.durum>0 GROUP BY anket_degerleri.varlik_grubu_id) ';
                $search="";
                if(!empty($_POST["search"]["value"]))
                {
                    $search=' ( ';
                    foreach($alanlar as $key=>$alan)
                    {
                        if($key==0)
                        {

                            $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                        }
                        else
                        {
                            $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                        }
                    }
                    $search.=' )';
                }
                if(!empty($search))
                {
                    $sql_son=$sql.' AND '.$search;
                    $sql_son2=$sql1.' AND '.$search;
                }
                else
                {
                    $sql_son=$sql;
                    $sql_son2=$sql1;

                }
                $sorgu_sql=$sql_son.''.$order.''.$limit;
                $sorgu=$db->query($sorgu_sql);

                $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


                $res = $db->query($sql1);
                $tum_alanlar_sayisi = $res->fetchColumn();

                $res2 = $db->query($sql_son2);
                $gosterilen_alanlar_sayisi = $res2->fetchColumn();

                if(count($datas)>0)
                {
                    $say=$start+1;
                    foreach ($datas as $data)
                    {
                        $dizii=[];
                        $dizii["sira"]=$say;
                        $dizii["id"]=$data["id"];
                        $dizii["anket"]=$_GET["anket_id"];

                        foreach($alan_basliklari as $baslik)
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }

                        $response["data"][]=$dizii;

                        $say++;

                    }
                }

                $response["recordsTotal"]=$tum_alanlar_sayisi;
                $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
                echo json_encode($response);
            }

            break;
            case 'varlik_grubu_tedbir_uygunluk':
                $response = array();
                $response["data"] = [];
                $order = ["id", "DESC"];
                if(isset($_POST["order"]))
                {
                    $column = $_POST["order"][0]["column"];
                    $columnName = $_POST["columns"][$column]["data"];
                    $columnOrder = $_POST["order"][0]["dir"];
                    if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                        $order["0"] = $columnName;
                        $order["1"] = $columnOrder;
                    }
                }
                $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
                if(isset($_POST["start"]) && isset($_POST["length"]))
                {
                    $start=$_POST["start"];
                    $length=$_POST["length"];
                }
                else
                {
                    $start=0;
                    $length=10;
                }
                $limit=" LIMIT ".$start." , ".$length." ";
                $alanlar=array("anket.anket_tarihi","anket.anket_adi");
                $alan_basliklari=array("anket_tarihi","anket_adi");
                $sql=' SELECT anket.anket_adi,anket.anket_tarihi, varlik_tedbir_uygulanabilirlik.anket_id AS id FROM varlik_tedbir_uygulanabilirlik LEFT JOIN anket ON anket.id=varlik_tedbir_uygulanabilirlik.anket_id WHERE varlik_tedbir_uygulanabilirlik.durum=1  AND anket.durum>0 GROUP BY varlik_tedbir_uygulanabilirlik.anket_id ';
                $sql1='SELECT COUNT(varlik_tedbir_uygulanabilirlik.anket_id) FROM varlik_tedbir_uygulanabilirlik LEFT JOIN anket ON anket.id=varlik_tedbir_uygulanabilirlik.anket_id WHERE varlik_tedbir_uygulanabilirlik.durum=1 AND anket.durum>0 GROUP BY varlik_tedbir_uygulanabilirlik.anket_id ';
                $search="";
                if(!empty($_POST["search"]["value"]))
                {
                    $search=' ( ';
                    foreach($alanlar as $key=>$alan)
                    {
                        if($key==0)
                        {
    
                            $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
    
                        }
                        else
                        {
                            $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                        }
                    }
                    $search.=' )';
                }
                if(!empty($search))
                {
                    $sql_son=$sql.' AND '.$search;
                    $sql_son2=$sql1.' AND '.$search;
                }
                else
                {
                    $sql_son=$sql;
                    $sql_son2=$sql1;
    
                }
                $sorgu_sql=$sql_son.''.$order.''.$limit;
                $sorgu=$db->query($sorgu_sql);
    
                $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
    
    
                $res = $db->query($sql1);
                $tum_alanlar_sayisi = $res->fetchColumn();
    
                $res2 = $db->query($sql_son2);
                $gosterilen_alanlar_sayisi = $res2->fetchColumn();
    
                if(count($datas)>0)
                {
                    $say=$start+1;
                    foreach ($datas as $data)
                    {
                        $dizii=[];
                        $dizii["sira"]=$say;
                        $dizii["id"]=$data["id"];
    
                        foreach($alan_basliklari as $baslik)
                        {
                            $dizii[$baslik]=$data[$baslik];
                        }
    
                        $response["data"][]=$dizii;
    
                        $say++;
    
                    }
                }
    
                $response["recordsTotal"]=$tum_alanlar_sayisi;
                $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
                echo json_encode($response);
                break;
        case 'bosluk_analizi':
            $response = array();
            $response["data"] = [];
            $order = ["grup_no", "ASC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.denetim_tarihi","varlik_alt_gruplari.grup_no","varlik_alt_gruplari.grup_adi");
            $alan_basliklari=array("denetim_tarihi","grup_no","grup_adi");
            $sql='SELECT date_format(denetim.denetim_tarihi,"%d-%m-%Y") AS denetim_tarihi,varlik_alt_gruplari.grup_no,varlik_alt_gruplari.grup_adi,varlik_grubu_tedbir.denetim_id,varlik_grubu_tedbir.grup_id FROM varlik_grubu_tedbir 
LEFT JOIN denetim ON denetim.id=varlik_grubu_tedbir.denetim_id
LEFT JOIN varlik_alt_gruplari ON varlik_alt_gruplari.id=varlik_grubu_tedbir.grup_id
WHERE varlik_grubu_tedbir.id IN( SELECT varlik_grubu_mevcut_durum_analizi.varlik_grubu_tedbir_id FROM varlik_grubu_mevcut_durum_analizi WHERE varlik_grubu_mevcut_durum_analizi.durum=1)  ';
            $sql1='SELECT COUNT(*) FROM varlik_grubu_tedbir 
LEFT JOIN denetim ON denetim.id=varlik_grubu_tedbir.denetim_id
LEFT JOIN varlik_alt_gruplari ON varlik_alt_gruplari.id=varlik_grubu_tedbir.grup_id
WHERE varlik_grubu_tedbir.id IN( SELECT varlik_grubu_mevcut_durum_analizi.varlik_grubu_tedbir_id FROM varlik_grubu_mevcut_durum_analizi WHERE varlik_grubu_mevcut_durum_analizi.durum=1)  ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {

                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search.' GROUP BY  varlik_grubu_tedbir.denetim_id,varlik_grubu_tedbir.grup_id';
                $sql_son2=$sql1.' AND '.$search.' GROUP BY  varlik_grubu_tedbir.denetim_id,varlik_grubu_tedbir.grup_id';
            }
            else
            {
                $sql_son=$sql.' GROUP BY  varlik_grubu_tedbir.denetim_id,varlik_grubu_tedbir.grup_id';
                $sql_son2=$sql1.' GROUP BY  varlik_grubu_tedbir.denetim_id,varlik_grubu_tedbir.grup_id';

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);
            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql_son);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son);
            $gosterilen_alanlar = $res->fetchAll(PDO::FETCH_ASSOC);
            $gosterilen_alanlar_sayisi= count($gosterilen_alanlar);


            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["denetim_id"]=$data["denetim_id"];
                    $dizii["grup_id"]=$data["grup_id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'is_paketi':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("is_paketleri.paket_no","is_paketleri.paket_adi","is_paketleri.paket_faaliyet");
            $alan_basliklari=array("paket_no","paket_adi","paket_faaliyet");
            $sql=' SELECT is_paketleri.id,is_paketleri.paket_no,is_paketleri.paket_adi,is_paketleri.paket_faaliyet FROM is_paketleri WHERE is_paketleri.durum=1 ';
            $sql1=' SELECT COUNT(is_paketleri.id) FROM is_paketleri WHERE is_paketleri.durum=1 ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {

                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'yol_haritasi':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi","is_paketleri.paket_no","is_paketleri.paket_adi","paket_hedef.ay","paket_hedef.hedef");
            $alan_basliklari=array("kurum_adi","denetim_tarihi","paket_no","paket_adi","ay","hedef");
            $sql=' SELECT denetim.kurum_adi,denetim.denetim_tarihi,is_paketleri.paket_no,is_paketleri.paket_adi,paket_hedef.ay,paket_hedef.hedef,paket_hedef.id FROM `paket_hedef` LEFT JOIN denetim ON denetim.id=paket_hedef.denetim_id LEFT JOIN is_paketleri ON is_paketleri.id=paket_hedef.paket_id WHERE denetim_id IN( SELECT id FROM denetim WHERE denetim.durum=1) AND paket_hedef.durum=1';
            $sql1=' SELECT COUNT(paket_hedef.id) FROM `paket_hedef` LEFT JOIN denetim ON denetim.id=paket_hedef.denetim_id LEFT JOIN is_paketleri ON is_paketleri.id=paket_hedef.paket_id WHERE denetim_id IN( SELECT id FROM denetim WHERE denetim.durum=1) AND paket_hedef.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {

                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'denetim_raporlari2':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("denetim.kurum_adi","denetim.denetim_tarihi");
            $alan_basliklari=array("kurum_adi","denetim_tarihi");
            $sql='SELECT * FROM denetim WHERE denetim.durum=1  ';
            $sql1='SELECT COUNT(*) FROM denetim WHERE denetim.durum=1';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {
                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search.=' OR '.$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }


                    $paket_hedef=$db->listele("paket_hedef","*","denetim_id=? AND durum=?",array($data["id"],1));
                    if(count($paket_hedef)>0)
                    {
                        $dizii["ekc4"]=1;
                    }
                    else
                    {
                        $dizii["ekc4"]=0;
                    }
                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;
        case 'telafi_edici_kontrol':
            $response = array();
            $response["data"] = [];
            $order = ["id", "DESC"];
            if(isset($_POST["order"]))
            {
                $column = $_POST["order"][0]["column"];
                $columnName = $_POST["columns"][$column]["data"];
                $columnOrder = $_POST["order"][0]["dir"];
                if (isset($columnName) && !empty($columnName) && isset($columnOrder) && !empty($columnOrder) && $columnName != "sira") {
                    $order["0"] = $columnName;
                    $order["1"] = $columnOrder;
                }
            }
            $order=" ORDER BY ".$order["0"]." ".$order["1"]." ";
            if(isset($_POST["start"]) && isset($_POST["length"]))
            {
                $start=$_POST["start"];
                $length=$_POST["length"];
            }
            else
            {
                $start=0;
                $length=10;
            }
            $limit=" LIMIT ".$start." , ".$length." ";
            $alanlar=array("tedbirler.tedbir_no","tedbirler.tedbir_adi","telafi_edici_kontrol.tanim" ,"telafi_edici_kontrol.nitelik","telafi_edici_kontrol.tekrar_zaman_aralik","telafi_edici_kontrol.guvenlik_tedbir","telafi_edici_kontrol.riskler","telafi_edici_kontrol.gerekcesi","telafi_edici_kontrol.dogrulama_yontemi");
            $alan_basliklari=array("tanim","tedbir_no");
            $sql=' SELECT telafi_edici_kontrol.id,tedbirler.tedbir_no,tedbirler.tedbir_adi,telafi_edici_kontrol.tanim ,telafi_edici_kontrol.nitelik,telafi_edici_kontrol.tekrar_zaman_aralik,telafi_edici_kontrol.guvenlik_tedbir,telafi_edici_kontrol.riskler,telafi_edici_kontrol.gerekcesi,telafi_edici_kontrol.dogrulama_yontemi FROM `telafi_edici_kontrol` LEFT JOIN tedbirler ON tedbirler.id=telafi_edici_kontrol.tedbir_id WHERE telafi_edici_kontrol.durum=1 ';
            $sql1=' SELECT COUNT(telafi_edici_kontrol.id) FROM `telafi_edici_kontrol` LEFT JOIN tedbirler ON tedbirler.id=telafi_edici_kontrol.tedbir_id WHERE telafi_edici_kontrol.durum=1 ';
            $search="";
            if(!empty($_POST["search"]["value"]))
            {
                $search=' ( ';
                foreach($alanlar as $key=>$alan)
                {
                    if($key==0)
                    {

                        $search.=$alan.' LIKE "%'.$_POST["search"]["value"].'%" ';

                    }
                    else
                    {
                        $search .= ' OR ' . $alan . ' LIKE "%' . $_POST["search"]["value"] . '%" ';
                    }
                }
                $search.=' )';
            }
            if(!empty($search))
            {
                $sql_son=$sql.' AND '.$search;
                $sql_son2=$sql1.' AND '.$search;
            }
            else
            {
                $sql_son=$sql;
                $sql_son2=$sql1;

            }
            $sorgu_sql=$sql_son.''.$order.''.$limit;
            $sorgu=$db->query($sorgu_sql);

            $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);


            $res = $db->query($sql1);
            $tum_alanlar_sayisi = $res->fetchColumn();

            $res2 = $db->query($sql_son2);
            $gosterilen_alanlar_sayisi = $res2->fetchColumn();

            if(count($datas)>0)
            {
                $say=$start+1;
                foreach ($datas as $data)
                {
                    $dizii=[];
                    $dizii["sira"]=$say;
                    $dizii["id"]=$data["id"];

                    foreach($alan_basliklari as $baslik)
                    {
                        $dizii[$baslik]=$data[$baslik];
                    }

                    $response["data"][]=$dizii;

                    $say++;

                }
            }

            $response["recordsTotal"]=$tum_alanlar_sayisi;
            $response["recordsFiltered"]=$gosterilen_alanlar_sayisi;
            echo json_encode($response);
            break;






    }
}
?>
