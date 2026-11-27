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
    All Payment Data Report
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
        	$rfor = $_GET['rfor'];
            $rby = $_GET['rby'];
            $date1 = date("Y-m-d", strtotime($_GET['date1']));
            $date2 = date("Y-m-d", strtotime($_GET['date2']));
            $result9 = mysqli_query($con,"SELECT mstr_emp.fullname,exp_payment_request.req_for  FROM `exp_payment_request`
              LEFT JOIN  mstr_emp ON exp_payment_request.req_for = mstr_emp.id
              WHERE exp_payment_request.status='1' AND exp_payment_request.req_for=$rfor ORDER BY exp_payment_request.id desc");
            $fetch9=mysqli_fetch_object($result9);
            //echo"<pre>"; print_r($fetch9); exit;
            $sqlqwerty = mysqli_query($con,"SELECT mstr_emp.fullname,exp_payment_request.req_by  FROM `exp_payment_request`
              LEFT JOIN  mstr_emp ON exp_payment_request.req_by = mstr_emp.id
              WHERE exp_payment_request.status='1' AND exp_payment_request.req_by=$rby ORDER BY exp_payment_request.id desc");
            $fetchqwerty=mysqli_fetch_object($sqlqwerty);

        ?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['rfor'])&&$_GET['rfor']!= "" &&isset($_GET['rby'])&&$_GET['rby']!= ""&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){
        echo "Displaying Data Of Request By: ($fetchqwerty->fullname) Request For : ($fetch9->fullname)  From Date :($date1) To :($date2)";
        }
        else if(isset($_GET['rby'])&&$_GET['rby']!= ""&&isset($_GET['rfor'])&&$_GET['rfor']!= "" ){
            echo "Displaying Data Request BY : ($fetchqwerty->fullname) Request For : ($fetch9->fullname)";	
        }
        else if(isset($_GET['rfor'])&&$_GET['rfor']!= "" && $_GET['date1']== ""&& $_GET['date2']== ""){
        echo "Displaying Data Request For : ($fetch9->fullname)";
        }
        else if(isset($_GET['rby'])&&$_GET['rby']!= ""&& $_GET['date1']== ""&& $_GET['date2']== ""){
            echo "Displaying Data Request BY : ($fetchqwerty->fullname)";
        }
        else if(isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= ""&&$_GET['rfor']== ""&&$_GET['rby']== ""){
            echo "Displaying From Date : ($date1) To Date : ($date2) ";	
        } 
        else if(isset($_GET['rfor'])&&$_GET['rfor']!= "" &&$_GET['rby']== ""&&isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= "" ){
            echo "Displaying From Date : ($date1) To Date : ($date2) Request For : ($fetch9->fullname)";
        }
        else if(isset($_GET['rby'])&&$_GET['rby']!= ""&&$_GET['rfor']== ""&&isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= "" ){
            echo "Displaying From Date : ($date1) To Date : ($date2) Request BY : ($fetchqwerty->fullname))";
        }
        else{
            echo "No data to show";
        }
        ?></h4>
         <table class="table table-striped table-bordered" id="tm_table">
		 		   <thead>
                        <tr> 
                            <th>Sl. No.</th>
                            <th>Request No.</th>
                            <th>Request By</th>
                            <th>Request for</th>
                            <th>Request Date</th>
                            <th>Total Amount</th>
                            <th>Purpose</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                        </tr>
                  </thead>

                  <tbody>
                        <?php            
                        $enteredid=$_SESSION['ERP_SESS_ID'];
                        $rfor = $_GET['rfor'];
                        $rby = $_GET['rby'];
                        $date1 = date("Y-m-d", strtotime($_GET['date1']));
                        $date2 = date("Y-m-d", strtotime($_GET['date2']));
                        $srch_org_id = $_GET['srch_org_id'];
                        $dept_id = $_GET['dept_id'];
                        $prj_id = $_GET['prj_id'];
                        $sub_id = $_GET['sub_id'];
                        $status = $_GET['status'];
                        //echo $sup_id;exit;
                        $date1 = date("Y-m-d", strtotime($_GET['date1']));
                        $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                        $edt = date('Y-m-d');
                        $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));
    
    
                        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                            //echo "hii";exit;
                            $date1=$_GET['date1'];
                            $date2=$_GET['date2'];
                            $dtstmt="AND DATE(x.req_time) BETWEEN '$date1' AND '$date2'";
                        }else $dtstmt="AND 1=1";
    
                        if(isset($_GET['rfor']) && $_GET['rfor']!=''){
                        $rfor = $_GET['rfor'];
                            $requestfor="AND x.req_for=".$rfor."";
                        }else $requestfor="AND 1=1";
                        
                        if(isset($_GET['rby']) && $_GET['rby']!=''){
                            $rby = $_GET['rby'];
                            $requestby="AND x.req_by=".$rby."";
                        }else $requestby="AND 1=1";
                        

                            $result = mysqli_query($con,"SELECT x.id,x.req_by,x.req_by_emp_code,x.req_no,x.req_time,x.req_for_emp_code,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.dr_cr_balnc,x.credit_limit ,x.purpose,x.sub_project_id,x.bill_milestone,x.is_approve_show,x.total_amount,x.created_on,x.amt_range_id,x.nxt_aprvl_stage,   a.fullname,    b.pname from exp_payment_request x, mstr_emp a,prj_project b where x.req_for=a.id AND x.project_id=b.id   AND x.status='1'  $dtstmt $requestfor $requestby  order by x.id desc");
                        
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
                        <td><?php echo $st; ?></td>
                        <td><?php echo $fetch->req_no; ?></td>
                        <?php
                            $requestno=$fetch->req_no;
                            $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x ,`exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
                            $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                            ?>
                        <td><?php  echo $fetchqwerty->fullname; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <!-- <td><?php // if($fetch->req_for_emp_code==0){ echo "NA";}else{ echo $fetch->req_for_emp_code;} ?></td>  -->
                        <td><?php echo $fetch->requestdate; ?></td>
                        <td><?php echo $fetch->total_amount; ?></td>
                        <td><?php echo $fetch->purpose; ?></td>
                        <!-- <td><?php echo $fetch->d_rcr_balnc; ?></td> -->
                        <td><?php if ($fetch->is_approve_show == 1) { echo "<span style='color: #0f6d69;'>Request Raised</span>"; } if ($fetch->is_approve_show == 2) { echo "<span style='color: #305837bf;'>Awaiting Approval</span>"; }if ($fetch->is_approve_show == 3) { echo "<span style='color: #10e034f7;'>Approved</span>"; }if ($fetch->is_approve_show == 4) { echo "<span style='color: #9da706;'>Hold</span>"; }if ($fetch->is_approve_show == 5) { echo "<span style='color: #af750b;'>Object</span>"; }if ($fetch->is_approve_show == 6) { echo "<span style='color: #ff0000f7;'>Reject</span>"; } ?>
                        </td>
                        <td>
                            <?php
                                $expenditure = mysqli_query($con,"SELECT x.*,y.fullname FROM exp_pyrq_aprvl_rcrd x,mstr_emp y WHERE exp_pyrq_id='$fetch->id'  and x.aprvr_id=y.id ORDER BY x.id DESC LIMIT 1");
                                $apprvrcd=mysqli_fetch_object($expenditure);
                                if ($fetch->is_approve_show == 1 || $fetch->is_approve_show == 2) {
                                $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(x.fullname) AS frstemp ,y.* from mstr_emp x ,exp_pyrq_payaprv_emp y where x.id IN(y.pyrq_empnm) AND pyrq_amtid='$fetch->amt_range_id' AND pyrq_stage='$fetch->nxt_aprvl_stage'");
                                $apprvdata=mysqli_fetch_object($apprvchk);
                                echo "<span style='color: #0f6d69;'>Pending With ".$apprvdata->frstemp."</span>";

                                }if($fetch->is_approve_show == 3){
                                echo "<span style='color: #0f6d69;'>Approved by ".$apprvrcd->fullname."</span>";
                                }if($fetch->is_approve_show == 4){
                                echo "<span style='color: #0f6d69;'>Hold by ".$apprvrcd->fullname."</span>";
                                }if($fetch->is_approve_show == 5){  
                                echo "<span style='color: #0f6d69;'>Object by ".$apprvrcd->fullname."</span>";
                                }if($fetch->is_approve_show == 6){
                                echo "<span style='color: #0f6d69;'>Reject by ".$apprvrcd->fullname."</span>";
                                }
                            ?>
                        </td>
                        </tr>
                        <?php 
                        $st++;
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
$mpdf->Output("All_Payment_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>