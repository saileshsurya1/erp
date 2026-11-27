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
    CMC Complaints Register Report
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
                        <th>DOI</th>
                        <th>Responsible Person</th>
                        <th>Project Name</th>
                        <th>Subproject Name</th>
                        <th>State Name</th>
                        <th>District Name</th>
                        <th>Block Name</th>
                        <th>Grampampanchayat Name</th>
                        <th>Village Name</th>
                        <th>Habitat Name</th>
                        <th>Complain Details</th>
                        <th>Major Problem</th>
                        <th>Ticket Number</th>

                         <th>TAT</th>
                        <th>Status</th>
                       
                        <th>Solve Date</th>
                            </tr> 
                          </thead>
                    <tbody>
            <?php           
               
                          $whrcon="";
                         $enteredid=$_SESSION['ERP_SESS_ID'];
                          // $orgnstn = $_GET['orgnstn'];
                          $projectnm = $_GET['projectnm'];
                          $subproject = $_GET['subproject'];
                           $status = $_GET['status'];
                          $eid = $_GET['eid'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                  if(isset($_GET['projectnm']) && $_GET['projectnm']!=''){

      // if ($_GET['projectnm']) {
        $projectnm = $_GET['projectnm'];
        $whrcon .=" AND x.costcent='".$projectnm."' ";
      }
                                    if(isset($_GET['subproject']) && $_GET['subproject']!=''){

      // if ($_GET['subproject']) {
        $subproject = $_GET['subproject'];
        $whrcon .=" AND x.sub_proj='".$subproject."' ";
      }
                                    if(isset($_GET['eid']) && $_GET['eid']!=''){

      // if ($_GET['eid']) {
        $eid = $_GET['eid'];
        $whrcon .=" AND k.cmplnt_assignedto='".$eid."' ";
      }
                                    if(isset($_GET['status']) && $_GET['status']!=''){

      // if ($_GET['status']) {
        $status = $_GET['status'];
        $whrcon .=" AND x.complaint_status='".$status."' ";
      }
      if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
      // if ($_GET['date1'] && $_GET['date1']) {
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));
        $whrcon .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
      }
      if ($_GET['hiddt']) {
        $hiddt = $_GET['hiddt'];
      }else{
        $hiddt = " ";
      }  
      $enteredid=$_SESSION['ERP_SESS_ID'];
                          if($hiddt!=''){        
 $result = mysqli_query($con,"SELECT x.*,y.pname,c.spname,z.sname as status ,e.sname,f.distname,g.blockname,h.gpname,i.villagename,j.cname , k.cmplnt_assignedto FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` c ,`prj_state` e ,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` j ,`main_complaints_assigned_to` k WHERE x.`costcent`= y.`id` AND x.`sid`=e.`id` AND x.`did`=f.`id` AND x.`bid`=g.`id`  AND x.`gpid`=h.`id` AND x.`vid`=i.`id` AND x.`complaint_status`= z.`id` AND x.`cid`=j.`id` AND x.`sub_proj`=c.`id` AND x.`status`='1' AND x.ticket_number=k.ticket_number " . $whrcon . " ORDER BY x.`created_on` DESC ");
                          }
                          else{
                   
            $result = mysqli_query($con,"SELECT x.*,y.pname,c.spname,z.sname as status ,e.sname,f.distname,g.blockname,h.gpname,i.villagename,j.cname , k.cmplnt_assignedto FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` c ,`prj_state` e ,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` j ,`main_complaints_assigned_to` k WHERE x.`costcent`= y.`id` AND x.`sid`=e.`id` AND x.`did`=f.`id` AND x.`bid`=g.`id`  AND x.`gpid`=h.`id` AND x.`vid`=i.`id` AND x.`complaint_status`= z.`id` AND x.`cid`=j.`id` AND x.`sub_proj`=c.`id` AND x.`status`='1' AND x.ticket_number=k.ticket_number ORDER BY x.`created_on`");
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
                    <td><?php echo $create = date('Y-m-d', strtotime($fetch->created_on)); ?></td>

        <td>
          <?php
            $qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);

            $a = 1;
            while($fch = mysqli_fetch_object($qry)) {
              echo $a.". ".$fch->fullname."</br>";
              $a++;
            }
          ?>
        </td>
       
            <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
            <td><?php echo $fetch->sname; ?></td>
            <td><?php echo $fetch->distname; ?></td>
            <td><?php echo $fetch->blockname; ?></td>
            <td><?php echo $fetch->gpname; ?></td>
            <td><?php echo $fetch->villagename; ?></td>
            <td><?php echo $fetch->hid; ?></td>

            <td><?php echo $fetch->complaint; ?></td>
            <td><?php echo $fetch->cname; ?></td>
             <td><?php echo $fetch->ticket_number; ?></td>
            <td><?php echo "$fetch->clsdur".Days; ?></td>
            <td><?php //echo $fetch->complaint_status; 
             if ($fetch->complaint_status==1) 
                              {
                              echo  $status="<h5><span class='label label-danger'>Pending</span></h5>";
                              }
                           if ($fetch->complaint_status==5) 
                              {
                               echo  $status="<h5><span class='label label-success'>Solved</span></h5>";
                              }
                       ?></td>        

<!--             <td><span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->status; ?></span></td>
 -->                         

            <td>
                <?php
                      $fthclsdt = mysqli_query($con, "SELECT `created_on` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number' AND `complaint_status`='5' ORDER BY `created_on` DESC");
                     $getclsdt = mysqli_fetch_object($fthclsdt);
                      $count = mysqli_num_rows($fthclsdt);
                      if ($getclsdt== TRUE) {
                        echo date("Y-m-d", strtotime($getclsdt->created_on));
                      }else{
                        "";
                      }
                ?>
            </td>>
                                </tr>       

            <?php $i++; } ?>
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
$mpdf->Output("cmc_complaint_register_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>