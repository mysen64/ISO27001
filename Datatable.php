<?php
require_once 'Database.php';
abstract class Datatable extends Database
{
private $db_table_name='';
private $headers=array();
private $activepage;
private $showdata;
private $orderdatas=array();
private $searchdatas;
private $basesql='';
private $searchtype_and_or='';
private $linkpage='';
private $search_headers=array();
private $order_headers=array();
private $first_datas=array();
    /**
     * @param string $db_table_name
     * @param array $headers
     * @param $activepage
     * @param $showdata
     * @param array $orderdatas
     * @param array $searchdatas
     */
    public function __construct(array $first_datas,string $db_table_name, array $headers, $activepage, $showdata, array $orderdatas, $searchdatas,$searchtype_and_or,$basesql,$linkpage,$search_headers,$order_headers)
    {
        $dsn = "mysql:dbname=ticaret_bgys_ddo;host=localhost";
        $username = "bgys_dbuser";
        $passwd = "Guk69^w8";
        $options = null;
        parent::__construct($dsn, $username, $passwd, $options);
        $this->basesql=$basesql;
        $this->db_table_name = $db_table_name;
        $this->headers = $headers;
        $this->activepage = $activepage;
        $this->showdata = $showdata;
        $this->orderdatas = $orderdatas;
        $this->searchdatas = $searchdatas;
        $this-> setSearchtypeAndOr( $searchtype_and_or);
        $this->linkpage=$linkpage;
        $this->search_headers=$search_headers;
        $this->order_headers=$order_headers;
        $this->first_datas=$first_datas;

    }

    public function db_object()
    {
        return $this->db;
    }

    abstract public function datas();
    public function limit()
    {
        return ($this->getActivepage()-1)*$this->getShowdata();
    }
    public function searchsql()
    {
        $sql_search='';
        if(is_array($this->getSearchDatas()) && count($this->getSearchDatas())>0 )
        {
            $sira=0;
            foreach($this->getSearchDatas() as $key=>$data)
            {
                if(!empty($data))
                {
                    $headers=$this->getSearchHeaders();
                    if($this->getSearchtypeAndOr()=='OR')
                    {
                        if($sira==0)
                        {
                            $sql_search=' AND ('.$headers[$key].' LIKE ?';
                        }
                        else
                        {
                            $sql_search.=' OR '.$headers[$key].' LIKE ? ';
                        }
                    }
                    else
                    {
                        if($sira==0)
                        {
                            $sql_search=' AND ('.$headers[$key].' = ?';
                        }
                        else
                        {
                            $sql_search.=' AND '.$headers[$key].' = ? ';
                        }
                    }

                    $sira++;
                }


            }
            if($sql_search!='')
            {
                $sql_search.=' ) ';
            }

        }

        return $sql_search;
    }
    public function searchsql_data()
    {
        $sql_search_data=array();
        if(count($this->first_datas)>0)
        {
            foreach($this->first_datas as $d)
            {
                $sql_search_data[]=$d;
            }
        }


        if(is_array($this->getSearchDatas()) && count($this->getSearchDatas())>0)
        {
            foreach($this->getSearchDatas() as $data)
            {

                if(!empty($data))
                {
                    if($this->getSearchtypeAndOr()=='OR')
                    {
                        $sql_search_data[]='%'.$data.'%';
                    }
                    else
                    {
                        $sql_search_data[]=$data;
                    }
                }


            }
        }

        return $sql_search_data;
    }
    public function total_data()
    {
        $sql=$this->getBasesql();
        $sql_search=$this->searchsql();
        $sqlsorgu=$sql.' '.$sql_search;

        $sorgu=$this->prepare($sqlsorgu);
        $sorgu->execute($this->searchsql_data());
        $datas= $sorgu->fetchAll(PDO::FETCH_ASSOC);

        if(count($datas)>0)
        {
            return count($datas);
        }
        return 0;
    }
    public function number_page()
    {
        if(is_numeric($this->getShowdata()))
        {
            return ceil(($this->total_data()/$this->getShowdata()));
        }
        return 0;

    }

    public function ordersql()
    {
        $sql_order='';
        if(count($this->getOrderDatas())>0 && is_array($this->getOrderDatas()))
        {
               $order_headers=$this->getOrderHeaders();
               $order_datas=$this->getOrderDatas();
            if(isset($order_headers[$order_datas['col']]))
            {
                $sql_order=' ORDER BY '.$order_headers[$order_datas['col']]. ' '.$order_datas['data'].' ';
            }
            else
            {
                $sql_order=' ORDER BY '.$this->getDbTableName().' .id DESC ';
            }

        }
        else
        {
            $sql_order=' ORDER BY '.$this->getDbTableName().' .id DESC ';
        }
        return $sql_order;
    }
    public function limitsql()
    {
        $sql_limit=' LIMIT 0,20';
        if(is_numeric($this->limit()) && is_numeric($this->getShowdata()))
        {
            $sql_limit=' LIMIT '.$this->limit().','.$this->getShowdata();
        }
        return $sql_limit;
    }



    public function before_activepage($beforeafternumber)
    {
        if($this->getActivepage()==1)
        {
            return null;
        }
        else
        {
            $html='';
            $fark=$this->getActivepage()-$beforeafternumber;
            if($fark<=0)
            {
                $start=1;
                $end=$this->getActivepage();
            }
            else
            {
                $start=$fark;
                $end=$this->getActivepage();
            }
            for($i=$start;$i<$end;$i++)
            {
                $html.=$this->html_pagination_li($this->createlink().'&activepage='.$i,$i);
            }

            return $html;
        }

    }

    public function after_activepage($beforeafternumber)
    {
        if($this->getActivepage()==$this->number_page())
        {
            return null;
        }
        else
        {
            $html='';
            $arttirilmis=$this->getActivepage()+$beforeafternumber;
            if($arttirilmis<=$this->number_page())
            {
                $start=($this->getActivepage()+1);
                $end=$arttirilmis;
            }
            else
            {
                $start=($this->getActivepage()+1);
                $end=$this->number_page();
            }

            for($i=$start;$i<=$end;$i++)
            {
                $html.=$this->html_pagination_li($this->createlink().'&activepage='.$i,$i);
            }

            return $html;
        }
    }

    public function self_activepage()
    {
        return $this->html_pagination_li($this->createlink().'&activepage='.$this->getActivepage(),$this->getActivepage(),'active');
    }

    public function first_li()
    {
        if($this->getActivepage()!=1)
        {
            $limit=(1-1)*$this->getShowdata();
            return $this->html_pagination_li($this->createlink().'&activepage=1','İlk','');
        }
        else
        {
            return null;
        }

    }
    public function last_li()
    {
        if($this->number_page()!=$this->getActivepage())
        {
            return $this->html_pagination_li($this->createlink().'&activepage='.$this->number_page(),'Son','');
        }
        else
        {
            return null;
        }

    }

    public function html_pagination($beforeafternumber)
    {
        $html='<nav aria-label="Page navigation example"><ul class="pagination">';
        $html.= $this->first_li();
        $html.= $this->before_activepage($beforeafternumber);
        $html.= $this->self_activepage();
        $html.= $this->after_activepage($beforeafternumber);
        $html.= $this->last_li();
        $html.='</ul></nav>';
        return $html;
    }
         public function add_search_link()
        {
            $queries= $_SERVER["QUERY_STRING"];
            $response='';
            if(is_array($this->getSearchdatas()) && count($this->getSearchdatas())>0)
            {
                $sira=0;
                foreach ($this->getSearchdatas() as $key=>$data)
                {
                    if(empty($queries))
                    {
                        if($sira==0)
                        {
                            $response=$key.'='.$data;
                        }
                        else
                        {
                            $response.='&'.$key.'='.$data;
                        }
                    }
                    else
                    {
                        $response.='&'.$key.'='.$data;
                    }

                    $sira++;

                }
            }
            return $response;
        }
    public function html_tablo($beforeafternumber)
    {

        $datas_table=$this->datas();
        if(count($datas_table)>0)
        {
            $html='<table class="table table-striped table-bordered" style="font-size: 12px;">';
            if(count($this->getHeaders())>0 && count($datas_table)>0)
            {
                $html.='<tr>';
                $search=$this->add_search_link();
                foreach($this->getHeaders() as $key=>$baslik)
                {
                    if(array_key_exists($key,$this->getOrderHeaders()))
                    {
                        $orderdatas=$this->getOrderdatas();
                        $aktif_asc='';
                        $aktif_desc='';
                        if(empty($_SERVER["QUERY_STRING"]))
                        {
                            if($search!='')
                            {
                                $downlink=$this->getLinkpage().'?showdata='.$this->getShowdata().'&col='.$key.'&data=ASC&activepage='.$this->getActivepage().'&'.$this->add_search_link();
                                $uplink=$this->getLinkpage().'?showdata='.$this->getShowdata().'&col='.$key.'&data=DESC&activepage='.$this->getActivepage().'&'.$this->add_search_link();
                            }
                            else
                            {
                                $downlink=$this->getLinkpage().'?showdata='.$this->getShowdata().'&col='.$key.'&data=ASC&activepage='.$this->getActivepage();
                                $uplink=$this->getLinkpage().'?showdata='.$this->getShowdata().'&col='.$key.'&data=DESC&activepage='.$this->getActivepage();
                            }
                        }
                        else
                        {
                            if($search!='')
                            {
                                $downlink=$this->getLinkpage().'&showdata='.$this->getShowdata().'&col='.$key.'&data=ASC&activepage='.$this->getActivepage().'&'.$this->add_search_link();
                                $uplink=$this->getLinkpage().'&showdata='.$this->getShowdata().'&col='.$key.'&data=DESC&activepage='.$this->getActivepage().'&'.$this->add_search_link();
                            }
                            else
                            {
                                $downlink=$this->getLinkpage().'&showdata='.$this->getShowdata().'&col='.$key.'&data=ASC&activepage='.$this->getActivepage();
                                $uplink=$this->getLinkpage().'&showdata='.$this->getShowdata().'&col='.$key.'&data=DESC&activepage='.$this->getActivepage();
                            }
                        }


                        if($orderdatas['col']==$key)
                        {
                            if($orderdatas['data']=='ASC')
                            {
                                $aktif_asc='text-danger';
                            }
                            else if($orderdatas['data']=='DESC')
                            {
                                $aktif_desc='text-danger';
                            }
                        }
                        $html.='<th><a href="'.$downlink.'"><i style="font-size:24px" class="fa fa-arrow-up '.$aktif_asc.'"></i></a> '.$baslik.' <a href="'.$uplink.'"> <i style="font-size:24px" class="fa fa-arrow-down '.$aktif_desc.'"></i></a></th>';
                    }
                    else
                    {
                        $html.='<th>'.$baslik.'</th>';
                    }

                }

                $html.='</tr>';
                $sira=$this->limit();
                foreach($datas_table as $key=>$datas)
                {
                    $html.='<tr>';
                    $html.='<td>'.++$sira.'</td>';
                    foreach($datas as $data)
                    {
                        $html.='<td>'.$data.'</td>';
                    }
                    $html.='</tr>';
                }
            }
            $html.='</table>';
            $html.=$this->html_pagination($beforeafternumber);
        }
        else
        {
            if($this->getActivepage()>1)
            {
                $a_page=($this->getActivepage()-1);
                $query=$_GET;
                $query['activepage']=$a_page;
                $url=$_SERVER['PHP_SELF']. '?' .  http_build_query($query);
                $html='<a href="'.$url.'">Önceki Sayfaya Git</a>';
            }
            else
            {
                $html='<div class="alert alert-secondary">Gösterilecek Veri Bulunamadı</div>';
            }


        }

        return $html;
    }


    public function createlink()
    {
        $order_datas=$this->getOrderdatas();
        if(empty($_SERVER["QUERY_STRING"]))
        {
            $link=$this->getLinkpage().'?showdata='.$this->getShowdata().'&col='.$order_datas['col'].'&data='.$order_datas['data'];
        }
        else
        {
            $link=$this->getLinkpage().'&showdata='.$this->getShowdata().'&col='.$order_datas['col'].'&data='.$order_datas['data'];
        }

        if(is_array($this->getSearchDatas()) && count($this->getSearchDatas())>0)
        {
            foreach($this->getSearchDatas() as $key=>$data)
            {

                    $link.='&'.$key.'='.$data;
            }

        }

        return $link;
    }

    public function html_pagination_li($href,$text,$active='')
    {
        return '<li class="page-item '.$active.'"><a class="page-link" href="'.$href.'">'.$text.'</a></li>';
    }

    /**
     * @return string
     */
    public function getLinkpage(): string
    {
        return $this->linkpage;
    }

    /**
     * @param string $linkpage
     */
    public function setLinkpage(string $linkpage)
    {
        $this->linkpage = $linkpage;
    }

    /**
     * @return string
     */
    public function getSearchtypeAndOr(): string
    {
        return $this->searchtype_and_or;
    }

    /**
     * @param string $searchtype_and_or
     */
    public function setSearchtypeAndOr(string $searchtype_and_or)
    {
        $searchtype=array('OR','AND');
        if(in_array($searchtype_and_or,$searchtype))
        {
            $this->searchtype_and_or=$searchtype_and_or;
        }
        else
        {
            $this->searchtype_and_or='OR';
        }

    }

    /**
     * @return string
     */
    public function getBasesql(): string
    {
        return $this->basesql;
    }

    /**
     * @param string $basesql
     */
    public function setBasesql(string $basesql)
    {
        $this->basesql = $basesql;
    }



    /**
     * @return string
     */
    public function getDbTableName(): string
    {
        return $this->db_table_name;
    }

    /**
     * @param string $db_table_name
     */
    public function setDbTableName(string $db_table_name)
    {
        $this->_table_name = $db_table_name;
    }

    /**
     * @return array
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * @param array $headers
     */
    public function setHeaders(array $headers)
    {
        $this->headers = $headers;
    }

    /**
     * @return mixed
     */
    public function getActivepage()
    {
        return $this->activepage;
    }

    /**
     * @param mixed $activepage
     */
    public function setActivepage($activepage)
    {
        $this->activepage = $activepage;
    }

    /**
     * @return mixed
     */
    public function getShowdata()
    {
        return $this->showdata;
    }

    /**
     * @param mixed $showdata
     */
    public function setShowdata($showdata)
    {
        $this->showdata = $showdata;
    }

    /**
     * @return array
     */
    public function getOrderdatas(): array
    {
        return $this->orderdatas;
    }

    /**
     * @param array $orderdatas
     */
    public function setOrderdatas(array $orderdatas)
    {
        $this->orderdatas = $orderdatas;
    }

    /**
     * @return array
     */
    public function getSearchdatas()
    {
        return $this->searchdatas;
    }

    /**
     * @param array $searchdatas
     */
    public function setSearchdatas($searchdatas)
    {
        if(is_array($searchdatas) && count($searchdatas)>0)
        {
            $this->searchdatas = $searchdatas;
        }
        else
        {
            $this->searchdatas = 0;
        }

    }

    /**
     * @return array
     */
    public function getSearchHeaders(): array
    {
        return $this->search_headers;
    }

    /**
     * @param array $search_headers
     */
    public function setSearchHeaders(array $search_headers)
    {
        $this->search_headers = $search_headers;
    }

    /**
     * @return array
     */
    public function getOrderHeaders(): array
    {
        return $this->order_headers;
    }

    /**
     * @param array $order_headers
     */
    public function setOrderHeaders(array $order_headers)
    {
        $this->order_headers = $order_headers;
    }



}