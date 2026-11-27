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
    Lc Due Report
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
                        <tr>  
                                    <th>SL.NO.</th>
                                    <th>Organisation</th>
                                    <th>Loan Type</th>
                                    <th>Invoice Number</th>
                                    <th>Due Date</th>
                                    <th>Invoice Date</th>
                                    <th>Amount</th>
                                    <th>Supplier</th>
                                    <th>Lc Number</th>
                                    <th>Credit Days</th>
                                    <th>Status</th>
                       </tr> 
                    </thead>
                    <tbody>
            <?php           
                $enteredid=$_SESSION['ERP_SESS_ID'];
                //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
                $srch_org_id = $_GET['srch_org_id'];
                $date1 = $_GET['date1'];
                $date2 = $_GET['date2'];
                $type = $_REQUEST['type'];
                $todaydate = date("Y-m-d");
                $prsntdate=$todaydate;

                if($type == "#tab-primary-1" ){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                            FROM fin_lcasgn_dtls A 
                            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                            LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                            LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                            WHERE A.paid_status='0' AND org.id=".$srch_org_id." AND DATE(invcdt) BETWEEN '$date1' AND '$date2' AND A.rcrdstatus IN ('0')
                            ORDER BY A.id DESC");
        
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                          
                        $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                            FROM fin_lcasgn_dtls A
                            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                            LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                            LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                            WHERE A.paid_status='0' AND org.id=".$srch_org_id." AND A.rcrdstatus IN ('0')
                            ORDER BY A.id DESC");
      
                      }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                        $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                            FROM fin_lcasgn_dtls A
                            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                            LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                            LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                            WHERE A.paid_status='0' AND DATE(invcdt) BETWEEN '$date1' AND '$date2' AND A.rcrdstatus IN ('0')
                            ORDER BY A.id DESC");
                      }
                      else{
                        $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                            FROM fin_lcasgn_dtls A
                            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                            LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                            LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                            WHERE A.paid_status='0' AND A.rcrdstatus IN ('0')
                            ORDER BY A.id DESC");
  
                      }

                $total_results = mysqli_num_rows($live_result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $i=1;
              while($fetch=mysqli_fetch_object($live_result))  
              {   
                $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch->PO_uniq_id."' order by `id` desc");
                $data_invc_no=mysqli_fetch_object($invc_no);
              ?>
              <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->organisation; ?></td>
                    <td><?php echo $fetch->limits_type; ?></td>
                    <td><?php  echo $data_invc_no->inv_no; ?></td>
                    <td>
                    <?php  
                        $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetch->cday.' days'));
                        echo $duedte; 
                    ?>
                    </td>
                    <td><?php  $invcdt=$data_invc_no->invc_dte; echo date('d-m-Y', strtotime($invcdt)); ?></td>
                    <td>
                    <?php  echo $fetch->invcamnt; ?>
                    </td>

                    <td><?php  echo $fetch->supplier_name; ?></td>
                    <td><?php echo $fetch->lcnum; ?></td>
                    <td><?php echo $fetch->cday; ?></td>
                    <td>
                    <?php
                    if($fetch->rcrdstatus=='0')
                    {
                        if($duedte > $prsntdate)
                        {
                        echo "<span style=color:red><b>OVERDUE</b></span>";
                        }
                        else
                        {
                        echo "<span style=color:blue><b>LIVE</b></span>";
                        }
                    }
                    else
                    {
                        if($fetch->rcrdstatus=='1'){
                        echo "<span style='color:green;'>Complete</span>";
                        }else{
                        echo "<span style='color:red;'>CANCELLED</span>";
                        }
                    } 
                    ?>
                    </td>
                    </tr>         

            <?php $i++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                }

                }

                if($type == "#tab-primary-99" ){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                FROM fin_lcasgn_dtls A
                                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                WHERE A.paid_status='1' OR A.rcrdstatus='2'
                                AND org.id=".$srch_org_id." AND DATE(invcdt) BETWEEN '$date1' AND '$date2'
                                ORDER BY A.id DESC");
        
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                FROM fin_lcasgn_dtls A
                                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                WHERE A.paid_status='1' AND org.id=".$srch_org_id." OR A.rcrdstatus='2'
                                ORDER BY A.id DESC");
      
                      }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                       
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                        FROM fin_lcasgn_dtls A
                        LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                        LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                        LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                        LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                        LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                        WHERE A.paid_status='1' OR A.rcrdstatus='2'
                        AND DATE(invcdt) BETWEEN '$date1' AND '$date2'
                        ORDER BY A.id DESC");
                      
                      }
                      else{
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                FROM fin_lcasgn_dtls A
                                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                WHERE A.paid_status='1' OR A.rcrdstatus='2'
                                ORDER BY A.id DESC");
                        
                      }

                   $total_results = mysqli_num_rows($close_result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $i=1;
              while($fetch=mysqli_fetch_object($close_result))  
              {   
                $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch->PO_uniq_id."' order by `id` desc");
                $data_invc_no=mysqli_fetch_object($invc_no);
              ?>
              <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->organisation; ?></td>
                    <td><?php echo $fetch->limits_type; ?></td>
                    <td>
                       <?php 
                       echo $data_invc_no->inv_no; 
                       ?>
                    </td>
                    <td>
                    <?php  
                        $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetch->cday.' days'));
                        echo $duedte; 
                    ?>
                    </td>
                    <td><?php  $invcdt=$data_invc_no->invc_dte; echo date('d-m-Y', strtotime($invcdt)); ?></td>
                    <td>
                    <?php  echo $fetch->invcamnt; ?>
                    </td>

                    <td><?php  echo $fetch->supplier_name; ?></td>
                    <td><?php echo $fetch->lcnum; ?></td>
                    <td><?php echo $fetch->cday; ?></td>
                    <td>
                    <?php
                    if($fetch->rcrdstatus=='0')
                    {
                        if($duedte > $prsntdate)
                        {
                        echo "<span style=color:red><b>OVERDUE</b></span>";
                        }
                        else
                        {
                        echo "<span style=color:blue><b>LIVE</b></span>";
                        }
                    }
                    else
                    {
                        if($fetch->rcrdstatus=='1'){
                        echo "<span style='color:green;'>Complete</span>";
                        }else{
                        echo "<span style='color:red;'>CANCELLED</span>";
                        }
                    } 
                    ?>
                    </td>
                    </tr>      

            <?php $i++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                }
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
$mpdf->Output("loan_sanction_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>