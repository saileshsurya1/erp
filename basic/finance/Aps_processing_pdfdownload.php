<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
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
    Aps Processing Report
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
         $srch_org_id = $_GET['srch_org_id'];
         $date1 = date("Y-m-d", strtotime($_GET['date1']));
         $date2 = date("Y-m-d", strtotime($_GET['date2']));
         //echo $srch_org_id;exit;
         $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
         ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(isset($_GET['srch_org_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {echo "Displaying Data Of : ($organisation2)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
        {
          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['srch_org_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          echo "Displaying Data Of : ($organisation2) From Date :($date1) To :($date2)";
        }else{
          echo "No data to show";
        }
        ?></h4>
     
         <table class="table table-striped table-bordered" id="tm_table">
                        <thead>
                        <tr style="background-color:#e0dbdb;">
                            <th>#</th>
                            <th>APS NO.</th>
                            <th>Organisation</th>
                            <th>Tender No</th>
                            <th>State</th>
                            <th>Dept</th>
                            <th>Amount</th>
                            <th>R. Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                            $today = date("Y-m-d");
                            $srch_org_id = $_GET['srch_org_id'];
                            //echo $sup_id;exit;
                            $date1 = date("Y-m-d", strtotime($_GET['date1']));
                            $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                            $edt = date('Y-m-d');
                            $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                $date1=$_GET['date1'];
                                $date2=$_GET['date2'];
                                $dtstmt="AND DATE(fin_apsdtls.return_dt) BETWEEN '$date1' AND '$date2'";
                                }
                                else{
                                    $date1=$bf1year;
                                    $date2=$edt;	
                                    $dtstmt="AND 1=1";
        
                                }
        
                            if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                                $srch_org_id=$_GET['srch_org_id'];
                                $orgstmt=" fin_apsdtls.orgnstion=".$srch_org_id."";
                            }else $orgstmt=" 1=1";
                            ?>
                            <?php
                                $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE $orgstmt $dtstmt ORDER BY `id` DESC"); 
                                $i=1;
                                while($fetch=mysqli_fetch_object($result))
                                {?>
                            <tr>  
                                <td><?php echo $i; ?></td>
                                <td><?php echo "aps".$fetch->id; ?></td>
                                <td><?php 
                                $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                    $ftporg= mysqli_fetch_object($orgp);
                                
                                echo $ftporg->organisation; 
                                    ?></td>
                                <td><?php 
                                $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                    $fted= mysqli_fetch_object($tend);
                                echo $fted->tndrnum; 
                                    ?></td>
                                    <td><?php 
                                $bds=$fetch->state_aps;
                                
                                $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                
                                $fetchst = mysqli_fetch_object($sqry);
                                
                                echo $fetchst->sname;
                                
                                    ?></td>
                                <td>
                                    <?php  
                                    $deptid = $fetch->dept_aps;
                                    $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                    $fetchst = mysqli_fetch_object($sqry);
                                    echo $fetchst->department; 
                                    ?>
                                </td>
                                <td><?php echo $fetch->aps_amnt; ?></td>
                                <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                <td>
                                <?php 
                                    if($fetch->status == 0){
                                        echo "Waiting For Approval";
                                    }elseif ($fetch->status == 1) {
                                        echo "First Stage (Approve)";
                                    }elseif ($fetch->status == 2) {
                                        echo "Approved";
                                    }elseif ($fetch->status == 3) {
                                        echo "Used";
                                    }elseif ($fetch->status == 4) {
                                        echo "Return";
                                    }elseif ($fetch->status == 5) {
                                        echo "Encashed";
                                    }elseif ($fetch->status == 6) {
                                        echo "First Stage(Cancel)";
                                    }elseif ($fetch->status == 7) {
                                        echo "Second Stage(Cancel)";
                                    }elseif ($fetch->status == 8) {
                                        echo "First Stage (Recheck)";
                                    }elseif($fetch->status == 9){
                                        echo "Second Stage(Recheck)";
                                    }elseif($fetch->status == 10){
                                        echo "Cancelled After Approval";
                                    }
                                ?>
                                </td>
                            </tr>                                     
                            <?php  $i++;} ?>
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
$mpdf->Output("Aps_Processing_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>