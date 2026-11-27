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
    All Expense Approval Report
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

        <?php   $efor = $_GET['efor'];
				$eby = $_GET['eby'];
				//echo $eby;exit;
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));
				$result9 = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.employee_name  FROM `exp_journal_entry`
                  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                  WHERE exp_journal_entry.employee_name='$efor' ORDER BY exp_journal_entry.id desc");
				$fetch9=mysqli_fetch_object($result9);
				//echo"<pre>"; print_r($fetch9); exit;
				$sqlqwerty = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$eby'");
				$fetchqwerty=mysqli_fetch_object($sqlqwerty);
				//echo"<pre>"; print_r($fetchqwerty); exit;

        ?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['eby'])&&isset($_GET['efor'])&&isset($_GET['date1'])&&isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!="")
         {
            echo "Displaying Data Of  Expense For : ($fetch9->fullname) Created By: ($fetchqwerty->fullname)  From Date :($date1) To :($date2)";
         }
         else if(isset($_GET['eby'])&&$_GET['date1']==""&&$_GET['date2']==""&&$_GET['efor']=="")
         {
            echo "Displaying Data Created By : ($fetchqwerty->fullname)";
         } 
		 else if(isset($_GET['efor'])&&$_GET['date1']==""&&$_GET['date2']==""&&$_GET['eby']=="" ) 
		 {
            echo "Displaying Data Expense For : ($fetch9->fullname)";
         } 
        else if(isset($_GET['eby'])&&isset($_GET['efor'])&&$_GET['date1']==""&&$_GET['date2']=="" ) 
		{echo "Displaying Data  Expense For : ($fetch9->fullname) Created By : ($fetchqwerty->fullname)";} 

        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['efor']==""&&$_GET['eby']=="") 
        {
          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else{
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
							
							</tr>
				   </thead>

				  <tbody>
<?php            
                $enteredid=$_SESSION['ERP_SESS_ID'];
                $adtn='';
                $commempid = array("287","548","385");   // Commercial Dept Approval IDs   
                $commhdid = array("72");       // Commercial Dept Approval IDs
                $finempid = array("541","528");   // Financial Dept Approval IDs
                $finhdid = array("18");    // Financial Dept Approval IDs

				$efor = $_GET['efor'];
				//echo $efor;
				$eby = $_GET['eby'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));

                if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                $adtn=" OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                }
                else if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
                $adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND  y.`comm_emp_status`='1' AND y.`comm_hd_status`='0')";
                }
                else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                $adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND   y.`comm_emp_status`='1' AND y.`comm_hd_status`='1' AND   y.`fin_emp_status`='0' )";
                }   
                else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                $adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND   y.`comm_emp_status`='1' AND y.`comm_hd_status`='1' AND   y.`fin_emp_status`='1' AND y.`fin_hd_status`='0')";
                }
				
            if(isset($_GET['efor'])&&$_GET['efor']!= "" &&isset($_GET['eby'])&&$_GET['eby']!= ""&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){
            $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") AND x.`employee_name`=$efor AND x.`entered_by`=$eby AND DATE (x.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY x.id desc");
                        }
            else if(isset($_GET['efor'])&&$_GET['efor']!= "" && isset($_GET['eby'])&&$_GET['eby']!= ""){
                $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") AND x.`employee_name`=$efor AND x.`entered_by`=$eby ORDER BY x.id desc");
                }
                        else if(isset($_GET['efor'])&&$_GET['efor']!= ""){
                $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND x.`employee_name`=$efor ORDER BY x.id desc");
                            }
                
                        else if(isset($_GET['eby'])&&$_GET['eby']!= ""){
                $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND x.`entered_by`=$eby ORDER BY x.id desc");
                            }
                else if($_GET['efor']=="" &&$_GET['eby']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                    $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND DATE (x.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY x.id desc");
                    } 
                else{
                $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") ORDER BY x.id desc");
                
                    }
				//echo"<pre>"; print_r($result); exit;
                //  while($row = mysqli_fetch_array($result))
                // {
                //    print_r($row);exit;
                // } 

                $total_results = mysqli_num_rows($result); 
                $st=1;
                while($fetch=mysqli_fetch_object($result))  
                { ?>
                <tr>
                <td><?php  echo $st; ?></td>                                
                <?php           
                //$empname=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
				$empname=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                $fetchempname=mysqli_fetch_object($empname);  ?>
                <td><?php echo $fetch->ref_no; ?></td>
                <td><?php $dt = $fetch->dt; echo $dt; ?></td>
                <td><?php echo $fetch->shtno; ?></td>
                <?php 
                $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                if(mysqli_num_rows($qry) > 0){
                $prj_co = $res->fullname;
                }else{
                $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                $prj_co = $res->emp_name;
                }
                ?>
                <td><?php echo $prj_co; ?></td>
                <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                <td>
                <?php    
                if($fetch->apprvl_stg=='1')
				{ echo "<span style='color: red'>Pending Project Coordinator</span>"; }
                else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
				echo "<span style='color: red'>Pending Department Head</span>";	
                }
				else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
				echo "<span style='color: red'>Pending Commercial Employee</span>";	
                }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
				echo "<span style='color: red'>Pending Commercial Head</span>";
                }else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
				echo "<span style='color: red'>Pending Financial Employee</span>";
                }else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
				echo "<span style='color: red'>Pending Financial Head</span>";	
                }else if($fetch->finl_aprvl=='1'){
				echo "<span style='color: green'>Approved</span>";	
                } ?>
                </td>
                <td><?php  echo  $fetchempname->fullname;  ?></td>                                                
                <td><?php $crtd=$fetch->created_on; echo date('Y-m-d',strtotime($crtd)); ?></td>
               
                </tr> 
                <?php $st++; 
                }
                // Error Message For Record Not Found.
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
$mpdf->Output("All_Expense_Approval_report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>