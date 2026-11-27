<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");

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
    Journal Expense Data Report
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
        <?php $eid = $_GET['eid'];
              $date1 = date("Y-m-d", strtotime($_GET['date1']));
              $date2 = date("Y-m-d", strtotime($_GET['date2']));
              $result9 = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                  WHERE exp_journal_entry.status='1' AND exp_journal_entry.employee_name=$eid ORDER BY exp_journal_entry.id desc");
              $res9 = mysqli_fetch_object($result9);

        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(isset($_GET['eid'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {echo "Displaying Data Of : ($res9->fullname)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['eid']=="" ) 
        {
          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['eid'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          echo "Displaying Data Of : ($res9->fullname) From Date :($date1) To :($date2)";
        }else{
          echo "No data to show";
        }
        ?></h4>
         <table class="table table-striped table-bordered" id="tm_table">
                    <thead>
                        <tr>  
                            <th>Slno</th>
                            <th>Ref No.</th>
                            <th>Expense date</th>
                            <th>Expense Sheet Number</th>
                            <th>Expense For</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Created By</th> 
                            <th>Created On</th>
                            <!-- <th>Operations</th> -->
                       </tr> 
                    </thead>

                    <tbody>
            <?php           
                $enteredid=$_SESSION['ERP_SESS_ID'];
                //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
                $eid = $_GET['eid'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));
              if(isset($_GET['eid'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['eid']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                  $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
              LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
              WHERE exp_journal_entry.status='1'  AND exp_journal_entry.employee_name=".$eid." AND DATE(exp_journal_entry.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY exp_journal_entry.id desc");
                }
                else if(isset($_GET['eid']) && $_GET['eid']!= "" ) 
                {  
              $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
              LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
              WHERE exp_journal_entry.status='1' AND exp_journal_entry.employee_name=".$eid."  ORDER BY exp_journal_entry.id desc");}
                else if($_GET['eid']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                  $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
              LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
              WHERE exp_journal_entry.status='1' AND DATE(exp_journal_entry.`dt`) BETWEEN '$date1' AND '$date2'  ORDER BY exp_journal_entry.id desc");
                }
              else{
              $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                  WHERE exp_journal_entry.status='1' ORDER BY exp_journal_entry.id desc");
                }
                // $result10 = mysqli_query($con,"SELECT *  FROM `exp_journal_entry`");
                //   $row = mysqli_fetch_array($result);
                //   foreach ($row as $item) {
                //     echo $item;exit;
                //     }
                // while($row = mysqli_fetch_array($result))
                // {
                //    print_r($row);exit;
                // } 
              $total_results = mysqli_num_rows($result);
            
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $st=1;
              while($fetch=mysqli_fetch_object($result))  
              { ?>
              <tr> 
              <td><?php  echo $st; ?></td>                                
              <?php           
              $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
              $fetchempname=mysqli_fetch_object($empname);  ?>
              <td><?php echo $fetch->ref_no; ?></td>
              <td><?php $dt = $fetch->dt; echo $dt; ?></td>
              <td><?php echo $fetch->shtno; ?></td>
             <?php
             $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                        $res = mysqli_fetch_object($qry);
                        if(mysqli_num_rows($qry) > 0){
                          //$prj_co = "mstr_emp";  
                          $prj_co = $res->fullname;
                        }else{
                          $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                          $res = mysqli_fetch_object($qry);
                          $prj_co = $res->emp_name;
                        }
               //$prj_co=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->employee_name'  and status='1'");
              //$fetchprj_co=mysqli_fetch_object($prj_co);
              //$prj_co=$fetchprj_co->fullname; 
              ?>
              <td><?php echo $prj_co; ?></td>
               <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>

              <td>
              <?php           
              if($fetch->apprvl_stg=='1'){
                  echo '<span style="color:red"><b>Pending</b>(Project Coordinator)</span>'; 
               }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
                  echo '<span style="color:red"><b>Pending</b>(Department Head)';
               }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
                  echo '<span style="color:red"><b>Pending</b>(Commercial Employee)</span>';
               }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
                  echo '<span style="color:red"><b>Pending</b>(Commercial Head)<span>';
               }else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
                  echo '<span style="color:red"><b>Pending</b>(Financial Employee)<span>';
               }else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
                  echo '<span style="color:red"><b>Pending</b>(Financial Head)';
               }else if($fetch->finl_aprvl=='1'){
                  echo '<span style="color:green"><b>Approved</b></span>';
               } ?>
              </td>
              <td><?php  echo  $fetchempname->fullname;  ?></td>                                                
              <td><?php $crtd=$fetch->created_on; echo date('Y-m-d',strtotime($crtd)); ?></td>

              <!-- <th><a href="viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
              </th> -->
            </tr>          

            <?php $st++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                }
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
$mpdf->Output("journal_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>