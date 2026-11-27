<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 error_reporting(E_ERROR | E_PARSE);

 require_once("../project/panel/mpdf/mpdf.php");
 ?>
<?php

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    CMC Installation And Billing Register Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">

         <div class="table-responsive">
        <?php 
         $projectnm = $_GET['projectnm'];
        $efg=mysqli_query($con,"SELECT pname FROM prj_project WHERE id= '$projectnm'");
        $ghi= mysqli_fetch_object($efg);
        $ijk= $ghi->pname;
         $date1 = date("Y-m-d", strtotime($_GET['date1']));
         $date2 = date("Y-m-d", strtotime($_GET['date2']));
         $eid = $_GET['eid'];
         // $mno=mysqli_query($con,"SELECT * FROM mstr_emp where id='$eid'");
         // $pqr= mysqli_fetch_object($mno);
         // $stu= $pqr->fullname;
                  // $organisation2=$db->shownamefromidAlt("project","prj_project","id=$projectnm");

         //echo $projectnm;exit;
         // $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$projectnm");
         ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(isset($_GET['projectnm'])&&$_GET['date1']==""&&$_GET['date2']=="" )

         {
        echo "Displaying Data Of : ($ijk)";
         } 

        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['projectnm']=="" ) 
        {

          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['projectnm'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          echo "Displaying Data Of : ($ijk) From Date :($date1) To :($date2)";
        }

        else{
          echo "No data to show";
        }
        ?></h4>
     
         <table class="table table-striped table-bordered" id="tm_table">
                        <thead>
                            <tr> 
                         <th>SLNO</th>
                        <th>Project Name</th>
                        <th>Subproject Name</th>
                        <th>State Name</th>
                        <th>District Name</th>
                        <th>Block Name</th>
                        <th>Grampampanchayat Name</th>
                        <th>Village Name</th>
                        <th>Habitat Name</th>
                        <th>Quantity</th>
                        <th>Engineer/Executive</th>
                        <th>CMC Start Date</th>
                        <th>Date After 6 Months</th>
                        <th>CMC Period</th>
                        <th>Mode</th>
                        <th>Rate/Month</th>
                        <th>Total Billabe Periods</th>
                        <th>Rate/Period</th>
                        <th>COLL AMT</th>
                            </tr> 
                          </thead>
                    <tbody>
            <?php           
               
                          $whrcon="";
                         $enteredid=$_SESSION['ERP_SESS_ID'];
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
  if(isset($_GET['eid']) && $_GET['eid']!=''){
                          $eid = $_GET['eid'];
                         $whrcon .=" AND b.assign_person='".$eid."' ";
                         $whrcon2 .=" AND s.assign_person='".$eid."' ";

      }
   if(isset($_GET['mode']) && $_GET['mode']!=''){
                          $mode = $_GET['mode'];
                          $whrcon .=" AND a.mode='".$mode."' ";
                          $whrcon2 .=" AND x.select_main_mode='".$mode."' ";      }
      if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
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
  $result = mysqli_query($con,"SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , main_test b , main_backwash c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id`  " . $whrcon . " GROUP BY `habitatname` ORDER BY a.`id` ASC ");
 $result1 = mysqli_query($con,"SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , prj_order a , prj_order_details b ,prj_order_add c, main_test s , main_backwash t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.project_id AND b.sp_name =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id` " . $whrcon2 . " ORDER BY x.`id` ASC ");
                           }
                          else{
                   
$result = mysqli_query($con,"SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , main_test b , main_backwash c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id` GROUP BY `habitatname` ORDER BY a.`id` ASC ");
 $result1 = mysqli_query($con,"SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , prj_order a , prj_order_details b ,prj_order_add c, main_test s , main_backwash t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.project_id AND b.sp_name =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id`  ORDER BY x.`id` ASC");
    }                  
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found
        {
            $Error_message="NO RECORDS FOUND.";
        }

              $i=1;
              while($fetch=mysqli_fetch_object($result))  
              {   
              
              ?>
              <tr>
                     <td><?php echo $i; ?></td>
              <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
             <td><?php 
   $stat_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch->sid."' AND status='1'");
    $f_st_name = mysqli_fetch_object($stat_name);
    echo $f_st_name->sname;
   ?></td>
            <td><?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
   $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
    $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
         <td><?php 
   $gp_name = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."' AND status='1'");
    $f_gp_name = mysqli_fetch_object($gp_name);
    echo $f_gp_name->gpname;
   ?></td>  
   <td><?php 
   $vil_name = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."' AND status='1'");
    $f_vil_name = mysqli_fetch_object($vil_name);
    echo $f_vil_name->villagename;
   ?></td>   
            <td><?php echo $fetch->habitatname; ?></td>

            <td><?php echo $xyz = $fetch->qty; ?></td>

            <td><?php 
                $resultss = mysqli_query($con,"SELECT  x.*,y.`fullname` FROM `main_test` x,`mstr_emp` y WHERE x.`project_id` = '$fetch->project_id' AND  x.`subp_id` = '$fetch->subprj_id' AND x.`habitat` = '$fetch->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`"); 
                     $f_test_name = mysqli_fetch_object($resultss);
                     if ($f_test_name) {
                     echo "Testing: $f_test_name->fullname";
                     }else {
                      echo "";

                     }?><br>
                     <?php
        $resultss1 = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `main_backwash` x,`mstr_emp` y WHERE x.`project_id` = '$fetch->project_id' AND x.`subp_id` = '$fetch->subprj_id' AND x.`habitat` = '$fetch->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`");  
                     $f_backwash_name = mysqli_fetch_object($resultss1);
                     if ( $f_backwash_name) {
                                          echo "Backwash : $f_backwash_name->fullname";
                     }else{
                      echo " ";
                     }  
         ?></td>
             <td><?php echo $weekdate=$fetch->start_date; ?>
             </td>

            <td><?php  $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       echo $next_day; ?></td>
                   <td><?php echo "$fetch->cmc_per".Years; ?></td>

            <td><?php echo $fetch->mainmode; ?></td>        
<td><?php echo $fetch->unit_value; ?></td>                     
<td><?php 
 if($fetch->mainmode == 'Monthly')
                    {
                    $val = ($fetch->cmc_per*12);
                    echo $val;
                    }
      if($fetch->mainmode == 'Quarterly' )
                             {
                             $val = ($fetch->cmc_per*4);
                             echo $val;
                           }
                           if($fetch->mainmode == 'Half Yearly')
                             {
                             $val = ($fetch->cmc_per*6);
                             echo $val;
                           }if($fetch->mainmode == 'Yearly')
                             {
                             $val = ($fetch->cmc_per*1);
                             echo $val;
                           }
                             ?></td>
                         <td><?php 
 if($fetch->mainmode == 'Monthly')
                    {
                    $val1 = ($fetch->unit_value*1);
                    echo $val1;
                    }

      if($fetch->mainmode == 'Quarterly' )
                             {
                             $val1 = ($fetch->unit_value*3);
                             echo $val1;
                           }
                           if($fetch->mainmode == 'Half Yearly')
                             {
                             $val1 = ($fetch->unit_value*6);
                             echo $val1;
                           }
                           if($fetch->mainmode == 'Yearly')
                             {
                             $val1 = ($fetch->unit_value*12);
                             echo $val1;
                           }

                         ?></td>  
  <td><?php 
  if ($fetch->unit_value) {
  echo $abc= $xyz* $val *$val1;
  }
                     ?></td>
                                </tr>       

            <?php $i++; } ?>
            <?php   
if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {
?>
          
 <tr>
        <td><?php echo $i; ?></td>

            <td><?php echo $fetch_back->pname; ?></td>
            <td><?php echo $fetch_back->spname; ?></td>
            <td><?php 
   $stat_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch_back->sid."' AND status='1'");
    $f_st_name = mysqli_fetch_object($stat_name);
    echo $f_st_name->sname;
   ?></td>
            <td><?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch_back->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
   $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch_back->bid."' AND status='1'");
    $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
         <td><?php 
   $gp_name = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch_back->gid."' AND status='1'");
    $f_gp_name = mysqli_fetch_object($gp_name);
    echo $f_gp_name->gpname;
   ?></td>  
   <td><?php 
   $vil_name = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch_back->vid."' AND status='1'");
    $f_vil_name = mysqli_fetch_object($vil_name);
    echo $f_vil_name->villagename;
   ?></td>   
            <td><?php echo $fetch_back->habitatname; ?></td>

            <td><?php echo $fgh = $fetch_back->qty; ?></td>

            <td><?php 
            $resultss = mysqli_query($con,"SELECT  x.*,y.`fullname` FROM `main_test` x,`mstr_emp` y WHERE x.`project_id` = '$fetch_back->project_id' AND  x.`subp_id` = '$fetch_back->subprj_id' AND x.`habitat` = '$fetch_back->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`"); 
                     $f_test_name = mysqli_fetch_object($resultss);
                    if ($f_test_name) {
                    echo "Testing: $f_test_name->fullname";   
                                      }
                                      else {
                                        echo "";
                                      } 

                   ?><br>
                     <?php
        $resultss1 = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `main_backwash` x,`mstr_emp` y WHERE x.`project_id` = '$fetch_back->project_id' AND x.`subp_id` = '$fetch_back->subprj_id' AND x.`habitat` = '$fetch_back->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`");  
                     $f_backwash_name = mysqli_fetch_object($resultss1);
                                         if( $f_backwash_name) {
                                          echo "Backwash : $f_backwash_name->fullname";
                                        }else {
                                          echo "";
                                        }
         ?></td>
             <td><?php //echo $weekdate=$fetch->start_date; ?>
               <?php echo $weekdate=$fetch_back->received_date; ?>

             </td>

            <td><?php  $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       echo $next_day; ?></td>
                   <td><?php //echo "$fetch->cmc_per".Years; ?>
                     <?php echo "$fetch_back->main_time".Years; ?>
                   </td>

            <td><?php //echo $fetch->mainmode; 
            echo $fetch_back->select_main_mode; ?></td>        
<td><?php //echo $fetch->unit_value; 

 echo $fetch_back->main_vlu;  ?></td>                     
<td><?php 
 if ($fetch_back->select_main_mode == 'Monthly') {
                      $val12 = ($fetch_back->main_time*12);
                    echo $val12;
                    }
  if ($fetch_back->select_main_mode == 'Quarterly') {
                      $val12 = ($fetch_back->main_time*4);
                    echo $val12;
                    }  
   if ($fetch_back->select_main_mode == 'Half Yearly') {
                      $val12 = ($fetch_back->main_time*6);
                    echo $val12;
                    }  
   if ($fetch_back->select_main_mode == 'Yearly') {
                      $val12 = ($fetch_back->main_time*1);
                    echo $val12;
                    }  
                         ?></td>
                         <td><?php 
 if($fetch_back->select_main_mode == 'Monthly')
                    {
                    $val13 = ($fetch_back->main_vlu*1);
                    echo $val13;
                    }
  if($fetch_back->select_main_mode == 'Quarterly')
                    {
                    $val13 = ($fetch_back->main_vlu*3);
                    echo $val13;
                    }  
  if($fetch_back->select_main_mode == 'Half Yearly')
                    {
                    $val13 = ($fetch_back->main_vlu*6);
                    echo $val13;
                    }  
  if($fetch_back->select_main_mode == 'Yearly')
                    {
                    $val13 = ($fetch_back->main_vlu*12);
                    echo $val13;
                    }    
                         ?></td>  
  <td><?php 
  if ($fetch_back->main_vlu) {
    echo $abc= $fgh* $val12 *$val13;
  }             
                         ?></td>
    </tr>
             
           <?php 

           $i++; }
}
// Error Message For Record Not Found.
  // if(isset($Error_message))
  //   {
  // echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
  //   }
?>
                </tbody>
        </table>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);

//save the file put which location you need folder/filname
$mpdf->Output("cmc_billing_register_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>