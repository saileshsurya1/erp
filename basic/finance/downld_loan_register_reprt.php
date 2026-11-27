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
    Term Loan Register Data Report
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
         //echo $srch_org_id;exit;
         $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
         ?>
         <h4>
         <?php
        if(isset($_GET['srch_org_id'])&&$_GET['srch_org_id']!=""){
         echo "Displaying Data Organization : ($organisation2)";
        }
        ?>
         </h4>
     
         <table class="table table-striped table-bordered" id="tm_table">
                    <thead>
                        <tr class="bg-info">
                                        <th class="text-center">Sl No</th>
                                        <th class="text-center">Reff No</th>
                                        <th class="text-center">Loan Type</th>
                                        <th class="text-center">Institution Type</th>
                                        <th class="text-center">Institution Name</th>
                                        <th class="text-center">Loan Acc No</th>
                                        <th class="text-center">Sanction Date</th>
                                        <th class="text-center">Loan Amount</th>
                                        <th class="text-center">Interest Rate(%)</th>
                                        <th class="text-center">No. of EMI</th>
                                        <th class="text-center">EMI Amount</th>
                                        <th class="text-center">No. of EMI PAID</th>
                                        <th class="text-center">Principal Outstanding</th>
                                        <th class="text-center">Created By</th>
                                        <th class="text-center">Loan Status</th>
                                        <th class="text-center">Coming Due</th>
                        </tr>
                    </thead>

                    <tbody>
            <?php           
                $enteredid=$_SESSION['ERP_SESS_ID'];
                //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
                $srch_org_id = $_GET['srch_org_id'];
                //echo $srch_org_id;exit;
              if(isset($_GET['srch_org_id'])&&$_GET['srch_org_id']!=""){
                //echo "hii";exit;
                $qry = "SELECT flm.*, fled.* FROM fin_loan_master flm, fin_loan_emi_details fled 
                  WHERE
                  flm.reffno=fled.flmreffno AND
                  flm.approvalstatus='2' AND
                  flm.status='1' AND
                  fled.status='1' AND
                  flm.orgid='$srch_org_id'
                  ORDER BY flm.id DESC";
                $result = mysqli_query($con, $qry); 
                }

              $total_results = mysqli_num_rows($result);
              //echo $total_results;exit;
            
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $st=1;
              while($fetchdata=mysqli_fetch_object($result))  
              { 
                $getqryout = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$fetchdata->reffno' AND paid_status='1' ORDER BY id DESC LIMIT 1");
                $total_results = mysqli_num_rows($getqryout);
                $rowout = mysqli_fetch_object($getqryout);
                $sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$fetchdata->reffno'";
                $fetchemidetails = mysqli_query($con, $sql1);

                while($arrEMIDatas = mysqli_fetch_object($fetchemidetails)){
                    $tenure = $arrEMIDatas->tenure;
                    $emitype = $arrEMIDatas->emi_type;
                    $totemi = $arrEMIDatas->noofemi;
                    $intrstrate = $arrEMIDatas->intrst_rate;

                    $emiamount = $arrEMIDatas->emi_amount;
                    $totalinterest = $arrEMIDatas->total_interest;
                    $emiaccntno = $arrEMIDatas->emi_pay_accnt;
                    $emipaybank = $objLoan->getEMIPayBankName($emiaccntno);
                    $emipaymode = $arrEMIDatas->emi_paymode;
                    $emistartdate = $arrEMIDatas->emi_startdate;
                    $emienddate = $arrEMIDatas->emi_enddate;
                }
                $emimonth = explode("-", $emistartdate);
                $fixedDateEveryMonth = $emimonth[2];
                $start = new DateTime(date('Y-m-') . $fixedDateEveryMonth);
                
                $outstanding = $latestoutstanding = "";
                $rowColatData = array();
                for($i=1; $i<=$totemi; $i++)
                {
                    if($i==1){
                        $LoanDate = $emistartdate;
                        }
                        if($i!=1){
                            if($emitype=='monthly'){
                                $LoanDate = date('Y-m-d', strtotime( '+1 month', strtotime($LoanDate) ));
                            }
                            if($emitype=='quaterly'){
                                $LoanDate = date('Y-m-d', strtotime( '+3 month', strtotime($LoanDate) ));
                            }
                        }
                        $rowColatData[] = $LoanDate;
                    $LoanDate;
                        }
                        
                        if ($total_results==0) {
                        $curdt = "1";
                        $duedt= $rowColatData[0];
                    }else{
                    $curdt = $rowout->emi_dt;
                    } 
                    $key = array_search($duedt, $rowColatData);
                $curdt = $returnValue = $rowColatData[$key + 1];
        ?>
              <tr> 
                <td><?php  echo $st; ?></td>                                
                <td> <?php echo $fetchdata->reffno; ?> </td>
                <td> <?php echo $fetchdata->loan_type; ?> </td>
                <td> <?php echo $fetchdata->inst_type; ?> </td>
                <td> 
                    <?php 
                    $insttype = $fetchdata->inst_type;
                    if($insttype=='NBFC'){
                        $instName = $objLoan->getNBFCName($fetchdata->nbfcname);
                        echo $instName->nbfcname;
                    }
                    if($insttype=='BANK'){
                        $instName = $objLoan->getBankName($fetchdata->bankname);
                        echo $instName->bankname;
                    }?>
                </td>
                <td> <?php echo $fetchdata->loan_accntno; ?> </td>
                <td> <?php echo $fetchdata->sancdate; ?> </td>
                <td> <?php echo $fetchdata->loanamnt; ?> </td>
                <td> <?php echo $fetchdata->intrst_rate; ?> </td>
                <td> <?php echo $fetchdata->noofemi; ?> </td>
                <td> <?php echo $fetchdata->emi_amount; ?> </td>
                
                <td> 
                    <?php 
                    $getsum = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='fetchdata->reffno' AND paid_status='1'");
                    $total_results = mysqli_num_rows($getsum);
                    echo $total_results;
                    ?>
                </td>
                <td>
                <?php if ($total_results==0) { echo $fetchdata->loanamnt; }else{ echo $rowout->emi_outstanding; } ?> </td>

                <td> 
                    <?php 
                    $createdBy = $objLoan->fetchEmpNameById($fetchdata->userid);
                    echo $createdBy->fullname;
                    ?>
                </td>

                <td class="text-success"> <?php echo "LIVE"; ?> </td>
                <td> <span class="badge"><?php echo $curdt; ?></span> </td>

            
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
$mpdf->Output("Term_Loan_Register_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>