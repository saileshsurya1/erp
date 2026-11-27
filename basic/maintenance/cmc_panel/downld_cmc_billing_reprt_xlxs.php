<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<?php
$filename="cmc_billing_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
      
        $whrcon="";
        $whrcon2="";
                          // $orgnstn = $_GET['orgnstn'];
                          $projectnm = $_GET['projectnm'];
                          $subproject = $_GET['subproject'];
                          $mode = $_GET['mode'];
                          $eid = $_GET['eid'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
    if(isset($_GET['projectnm']) && $_GET['projectnm']!='')
      {
                            $projectnm = $_GET['projectnm'];
                            $whrcon .=" AND x.project_id='".$projectnm."' ";
                            $whrcon2 .=" AND x.project_id='".$projectnm."' ";

      }
   if(isset($_GET['subproject']) && $_GET['subproject']!='')
   {
                          $subproject = $_GET['subproject'];
                          $whrcon .=" AND x.subprj_id ='".$subproject."'";
                          $whrcon2 .=" AND x.subprj_id ='".$subproject."'";      
   }
   if(isset($_GET['eid']) && $_GET['eid']!='')
      {
                          $eid = $_GET['eid'];
                          $whrcon .=" AND b.assign_person='".$eid."'  ";
                            // $whrcon .=" OR c.assign_person='".$eid."' ";
                          $whrcon2 .=" AND s.assign_person='".$eid."' ";
                            // $whrcon2 .=" AND t.assign_person='".$eid."' ";
      }
   if(isset($_GET['mode']) && $_GET['mode']!='')
                             {
                          $mode = $_GET['mode'];
                          $whrcon .=" AND a.mode='".$mode."' ";
                          $whrcon2 .=" AND x.select_main_mode='".$mode."' ";   
                             }
      if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!='')
      {
      // if ($_GET['date1'] && $_GET['date1']) {
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));
                           $whrcon .="  AND DATE(x.`start_date`)  BETWEEN '$date1' AND '$date2' ";
                           $whrcon2 .="  AND  DATE(a.`received_date`) BETWEEN '$date1' AND '$date2' ";
      }
      if ($_GET['hiddt']) {
        $hiddt = $_GET['hiddt'];
      }else{
        $hiddt = " ";
      }  
      $enteredid=$_SESSION['ERP_SESS_ID'];

      if($hiddt!=''){
        // echo " SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , `main_test` b , `main_backwash` c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id`  " . $whrcon . " GROUP BY x.`habitatname` ORDER BY a.`id` ASC ";
        // echo " SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , `prj_order` a , `prj_order_details` b ,`prj_order_add` c, `main_test` s , `main_backwash` t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.`unique_id` = b.`unique_id` AND a.`unique_id` = c.`unique_id` AND a.`project_name` = x.`project_id` AND b.`sp_name` =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id` " . $whrcon2 . " GROUP BY c.`habitatname` ORDER BY x.`id` ASC";exit;
 $result = mysqli_query($con,"SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , `main_test` b , `main_backwash` c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id`  " . $whrcon . " GROUP BY x.`habitatname` ORDER BY a.`id` ASC ");
 $result1 = mysqli_query($con,"SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , `prj_order` a , `prj_order_details` b ,`prj_order_add` c, `main_test` s , `main_backwash` t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.`unique_id` = b.`unique_id` AND a.`unique_id` = c.`unique_id` AND a.`project_name` = x.`project_id` AND b.`sp_name` =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id` " . $whrcon2 . " GROUP BY c.`habitatname` ORDER BY x.`id` ASC ");
      }
      else{
  $result = mysqli_query($con,"SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , main_test b , main_backwash c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id` GROUP BY `habitatname` ORDER BY a.`id` ASC ");
 $result1 = mysqli_query($con,"SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , prj_order a , prj_order_details b ,prj_order_add c, main_test s , main_backwash t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.project_id AND b.sp_name =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id`  ORDER BY x.`id` ASC");
      }
    $lineData = array("SLNO","Project","Subproject ","State ","District","Block","Grampampanchayat","Village","Habitat","Quantity","Executive Name","CMC Start Date","Date After 6 Months","CMC Period","Mode" ,"Rate/Month","Total Billabe Periods","Rate/Period","COLL AMT");


fputcsv($file,$lineData);
 
  $z=1;    
  if(mysqli_num_rows($result) > 0)  
    {
   
  while($fetch=mysqli_fetch_object($result))
  { ?>
        <?php $a= $fetch->pname; ?>
            <?php $b= $fetch->spname; ?>
            <?php 
   $stat_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch->sid."' AND status='1'");
    $f_st_name = mysqli_fetch_object($stat_name);
    $c= $f_st_name->sname;
   ?>
            <?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    $d= $f_dist_name->distname;
   ?>
   <?php 
   $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
    $f_block_name = mysqli_fetch_object($block_name);
    $e= $f_block_name->blockname;
   ?>
         <?php 
   $gp_name = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."' AND status='1'");
    $f_gp_name = mysqli_fetch_object($gp_name);
    $f= $f_gp_name->gpname;
   ?>  
   <?php 
   $vil_name = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."' AND status='1'");
    $f_vil_name = mysqli_fetch_object($vil_name);
    $g= $f_vil_name->villagename;
   ?>   
            <?php $h= $fetch->habitatname; ?>

            <?php $xyz= $fetch->qty; ?>

            <?php 
               $resultss = mysqli_query($con,"SELECT  x.*,y.`fullname` FROM `main_test` x,`mstr_emp` y WHERE x.`project_id` = '$fetch->project_id' AND  x.`subp_id` = '$fetch->subprj_id' AND x.`habitat` = '$fetch->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`"); 
                     $f_test_name = mysqli_fetch_object($resultss);
                    if ($f_test_name) {
                    $p=$f_test_name->fullname;   
                                      }
                                      else {
                                        $p= "";
                                      } 

                   ?>
                     <?php
        $resultss1 = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `main_backwash` x,`mstr_emp` y WHERE x.`project_id` = '$fetch->project_id' AND x.`subp_id` = '$fetch->subprj_id' AND x.`habitat` = '$fetch->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`");  
                     $f_backwash_name = mysqli_fetch_object($resultss1);
                                         if( $f_backwash_name) {
                                           $q=$f_backwash_name->fullname;
                                        }else {
                                           $q= "";
                                        }  
         ?>
             <?php $j= $weekdate=$fetch->start_date; ?>
             

            <?php  $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       $i= $next_day; ?>
                   <?php $k= "$fetch->cmc_per".Years; ?>

            <?php $l= $fetch->mainmode; ?>        
<?php $m= $fetch->unit_value; ?>                     
<?php 
 if($fetch->mainmode == 'Monthly')
                    {
                    $val = ($fetch->cmc_per*12);
                    $n= $val;
                    }
      if($fetch->mainmode == 'Quarterly' )
                             {
                             $val = ($fetch->cmc_per*4);
                             $n= $val;
                           }
                           if($fetch->mainmode == 'Half Yearly')
                             {
                             $val = ($fetch->cmc_per*6);
                             $n= $val;
                           }if($fetch->mainmode == 'Yearly')
                             {
                             $val = ($fetch->cmc_per*1);
                             $n= $val;
                           }
                             ?>
                         <?php 
 if($fetch->mainmode == 'Monthly')
                    {
                    $val1 = ($fetch->unit_value*1);
                    $o= $val1;
                    }

      if($fetch->mainmode == 'Quarterly' )
                             {
                             $val1 = ($fetch->unit_value*3);
                             $o= $val1;
                           }
                           if($fetch->mainmode == 'Half Yearly')
                             {
                             $val1 = ($fetch->unit_value*6);
                             $o= $val1;
                           }
                           if($fetch->mainmode == 'Yearly')
                             {
                             $val1 = ($fetch->unit_value*12);
                             $o= $val1;
                           }

                         ?>  
  <?php 
  if ($fetch->unit_value) {
   $abc= $xyz* $val *$val1;
  }

  @$lineData = array($z,$a,$b,$c,$d,$e,$f,$g,$h,$xyz,"$p $q",$j,$i,$k,$l,$m,$n,$o,$abc);
    // @$projectnm =$fetch->pname;         
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
$efg=mysqli_query($con,"SELECT pname FROM prj_project WHERE id= '$projectnm'");
        $ghi= mysqli_fetch_object($efg);
        $ijk= $ghi->pname;
  $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
  fputcsv($file,$lineData);
  $z++; 
      }
    }
  //  while($fetch_back=mysqli_fetch_object($result1))
  // { 
    ?>
    <?php 
if(mysqli_num_rows($result1) > 0)  
    {
 
     while($fetch_back=mysqli_fetch_object($result1))
  { ?>
        <?php $ab= $fetch_back->pname; ?>
            <?php $bc= $fetch_back->spname; ?>
            <?php 
   $stat_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch_back->sid."' AND status='1'");
    $f_st_name = mysqli_fetch_object($stat_name);
    $cd= $f_st_name->sname;
   ?>
            <?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch_back->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    $de= $f_dist_name->distname;
   ?>
   <?php 
   $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch_back->bid."' AND status='1'");
    $f_block_name = mysqli_fetch_object($block_name);
    $ef= $f_block_name->blockname;
   ?>
         <?php 
   $gp_name = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch_back->gid."' AND status='1'");
    $f_gp_name = mysqli_fetch_object($gp_name);
    $fg= $f_gp_name->gpname;
   ?>  
   <?php 
   $vil_name = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch_back->vid."' AND status='1'");
    $f_vil_name = mysqli_fetch_object($vil_name);
    $gh= $f_vil_name->villagename;
   ?>   
            <?php $hi= $fetch_back->habitatname; ?>

            <?php $fgh= $fetch_back->qty; ?>

            <?php 
                $resultss = mysqli_query($con,"SELECT  x.*,y.`fullname` FROM `main_test` x,`mstr_emp` y WHERE x.`project_id` = '$fetch_back->project_id' AND  x.`subp_id` = '$fetch_back->subprj_id' AND x.`habitat` = '$fetch_back->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`"); 
                     $f_test_name = mysqli_fetch_object($resultss);
                    if ($f_test_name) {
                   $pq=$f_test_name->fullname;   
                                      }
                                      else {
                                         $pq= "";
                                      } 

                   ?><br>
                     <?php
        $resultss1 = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `main_backwash` x,`mstr_emp` y WHERE x.`project_id` = '$fetch_back->project_id' AND x.`subp_id` = '$fetch_back->subprj_id' AND x.`habitat` = '$fetch_back->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`");  
                     $f_backwash_name = mysqli_fetch_object($resultss1);
                                         if( $f_backwash_name) {
                                           $qr=$f_backwash_name->fullname;
                                        }else {
                                          $qr= "";
                                        }
         ?>
             <?php $jk= $weekdate=$fetch_back->received_date; ?>
             

            <?php  $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       $ij= $next_day; ?>
                   <?php $kl= "$fetch_back->main_time".Years; ?>

            <?php $lm= $fetch_back->select_main_mode; ?>        
<?php $mn= $fetch_back->main_vlu; ?>                     
<?php 
 if ($fetch_back->select_main_mode == 'Monthly') {
                      $val12 = ($fetch_back->main_time*12);
                    $no= $val12;
                    }
  if ($fetch_back->select_main_mode == 'Quarterly') {
                      $val12 = ($fetch_back->main_time*4);
                     $no=$val12;
                    }  
   if ($fetch_back->select_main_mode == 'Half Yearly') {
                      $val12 = ($fetch_back->main_time*6);
                     $no=$val12;
                    }  
   if ($fetch_back->select_main_mode == 'Yearly') {
                      $val12 = ($fetch_back->main_time*1);
                    $no= $val12;
                    }  
                         ?>
                         <?php 
 if($fetch_back->select_main_mode == 'Monthly')
                    {
                    $val13 = ($fetch_back->main_vlu*1);
                     $op=$val13;
                    }
  if($fetch_back->select_main_mode == 'Quarterly')
                    {
                    $val13 = ($fetch_back->main_vlu*3);
                      $op=$val13;
                    }  
  if($fetch_back->select_main_mode == 'Half Yearly')
                    {
                    $val13 = ($fetch_back->main_vlu*6);
                      $op=$val13;
                    }  
  if($fetch_back->select_main_mode == 'Yearly')
                    {
                    $val13 = ($fetch_back->main_vlu*12);
                     $op= $val13;
                    }    
                         ?>  
 <?php 
  if ($fetch_back->main_vlu) {
     $abcd= $fgh* $val12 *$val13;
  }             
                       

  @$lineData = array($z,$ab,$bc,$cd,$de,$ef,$fg,$gh,$hi,$fgh,"$pq $qp",$jk,$ij,$kl,$lm,$mn,$no,$op,$abcd);
   // @$projectnm =$fetch_back->pname;         
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
$efg=mysqli_query($con,"SELECT pname FROM prj_project WHERE id= '$projectnm'");
        $ghi= mysqli_fetch_object($efg);
        $ijk= $ghi->pname;
  $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
  fputcsv($file,$lineData);
  $z++; 
  }    
 }
    ?>
      
  <?php
    fclose($file);

  header("Content-Description: File Transfer");
  
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv"); 
  header("Content-Type: text/html");
  if(isset($_GET['projectnm'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$a="Displaying Data Of : ($ijk)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['eid']=="" ) 
        {
          $a= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['projectnm'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          $a= "Displaying Data Of : ($ijk) From Date :($date1) To :($date2)";
        }else{
          $a= "No data to show";
        }
  $contents = "$a \t \n";
  echo $contents;
  readfile($filename); 
  unlink($filename);
exit();
?>

