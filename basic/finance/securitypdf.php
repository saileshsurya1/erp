<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: pdfdownload.php
# About Page: This page is used for PDF download for Finance Security Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Gyatri Gochhayat
# Modification Date: 2021-12-17
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================

error_reporting(0);
require_once('html2pdf/html2pdf.class.php');
//require_once 'PHPMailer-master/class.phpmailer.php';
require_once('../auth.php');
require_once('../config.php');
include "securityFunctions.php";
$db = new Dbfunctions($con);

if(isset($_POST['action']) && $_POST['action']=="fddetails"){   
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $custqry=$db->getRecordsfromDatabase("*","fin_fd_useddetail","`organisation` = $orgns","id ASC","");
    $credcnt=$custqry->num_rows;
    if($credcnt>0){
        $sl=0;
        $msgg='';
        $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:10px;font-size:6px;}
                    .alright{text-align: right;}
                    .clsize{width: 10px;word-wrap: break-word;text-align:center;}
                    .clsizee{width: 6px;word-wrap: break-word;text-align:center;}
                    .rpimg{padding-top:4px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='background-color:#EFEFEF;width: 900px;'>
                    <thead>
                        <tr><td colspan='16' align='center'><strong>Fixed Deposit Report</strong></td></tr>
                        <tr>
                            <td colspan='8' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='8' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th class='clsizee'>SL.</th>
                            <th class='clsize'>Purpose</th>
                            <th class='clsizee'>In Shape Of</th>
                             <th class='clsize'>Security Number</th>
                            <th class='clsize'>Security Amount</th>
                            <th class='clsizee'>Department</th>
                            <th class='clsizee'>State</th>
                            <th class='clsizee'>Bank Name</th>
                            <th class='clsizee'>Prepare Date</th>
                            <th class='clsizee'>Expire Date</th>
                            <th class='clsizee'>Expire Claim Date</th>
                            <th class='clsizee'>Cancelled Date</th>
                            <th class='clsizee'>Remarks</th>
                            <th class='clsizee'>Amendment</th>
                            <th class='clsizee'>Amendment Date</th>
                            <th class='clsizee'>Returned Amount</th>
                            <th class='clsizee'>Returned Credit Dt</th>
                            
                        </tr>
                    </thead>
                    <tbody>";
                        while($fetch = mysqli_fetch_object($custqry)){
                            $department = 'Not Available';
                            $state = 'Not Available';
                            $amount = $fetch->fd_amt;
                            $fdamount = '';
                            $bankname = $fetch->fd_banknm;
                            $preparedate = $fetch->fd_date;
                            $expirydate = $fetch->fdexpr_date;
                            $securitynum = $fetch->fd_no;
                            $getfddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetch->fd_id'");
                            $getfddtl = mysqli_fetch_object($getfddetails);
                            $fdname = $getfddtl->fd_no;
                            $dept = $fetch->department;
                            $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dept'");
                            $getnmdprts = mysqli_fetch_object($getdpr);
                            $department=$getnmdprts->department; 
                            $state = $fetch->state;
                            $getstate = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$state'");
                            $getstatedtl = mysqli_fetch_object($getstate);
                            $statename = $getstatedtl->sname;
                            $sl++;
                            $msgg.="
                        <tr class='rpimg'>
                            <td class='clsizee'>$sl</td>
                            <td class='clsizee'>$fetch->secrettype</td>
                            <td class='clsizee'>$fdname</td>
                            <td class='clsizee'>$fetch->security_no</td>
                            <td class='clsizee'>$fetch->security_amount</td>
                            <td class='clsizee'>$department</td>
                            <td class='clsizee'>$statename</td>
                            <td class='clsizee'>$bankname</td>
                             <td class='clsizee'>$preparedate</td>
                            <td class='clsizee'>$expirydate</td> 
                            <td class='clsize'>$securitynum</td>
                            <td class='clsize'>$amount</td>
                            <td class='clsize'>$fdamount</td>
                            <td class='clsizee'>$preparedate</td>
                            <td class='clsizee'>$expirydate</td>                              
                            <td class='clsizee'>Bank Name</td>
                            <td class='clsizee'>Bank Name</td>
                        </tr>";
                        } $msgg.="
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="FD_Details".time();        
    }
}else if(isset($_POST['action']) && $_POST['action']=="bgdetails"){
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $custqry=$db->getRecordsfromDatabase("*","fin_bg_useddetail","`organisation` = $orgns","id ASC","");
    $credcnt=$custqry->num_rows;
    if($credcnt>0){
        $sl=0;
        $msgg='';
        $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:10px;font-size:6px;}
                    .alright{text-align: right;}
                    .clsize{width: 10px;word-wrap: break-word;text-align:center;}
                    .clsizee{width: 6px;word-wrap: break-word;text-align:center;}
                    .rpimg{padding-top:4px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='background-color:#EFEFEF;width: 900px;'>
                    <thead>
                        <tr><td colspan='16' align='center'><strong>Fixed Deposit Report</strong></td></tr>
                        <tr>
                            <td colspan='8' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='8' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th class='clsizee'>SL.</th>
                            <th class='clsizee'>Department</th>
                            <th class='clsizee'>State</th>
                            <th class='clsizee'>In Shape Of</th>
                            <th class='clsize'>Security Number</th>
                            <th class='clsize'>Security Amount</th>
                            <th class='clsize'>FD NO.Against BG</th>
                            <th class='clsizee'>Bank Name</th>
                            <th class='clsizee'>Prepare Date</th>
                            <th class='clsizee'>Expire Date</th>
                            <th class='clsizee'>Expire Claim Date</th>
                            <th class='clsizee'>Cancelled Date</th>
                            <th class='clsizee'>Remarks</th>
                            <th class='clsizee'>Amendment Date</th>
                            <th class='clsizee'>Returned Amount</th>
                            <th class='clsizee'>Returned Credit Dt</th>
                            
                        </tr>
                    </thead>
                    <tbody>";
                        while($fetch = mysqli_fetch_object($custqry)){
                            $department = $fetch->dept_bg;
                            $state=$fetch->state_bg;       
                            $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$state'");
                            $fetchst = mysqli_fetch_object($sqry);
                            $state = $fetchst->sname;
                            $amount = $fetch->bg_amnt;
                            $fdamount = '';
                            $bankname = $fetch->bg_bnknm;
                            $preparedate = $fetch->bgpreprd_dt;
                            $expirydate = $fetch->bgexpr_dt;
                            $securitynum = $fetch->bgdoc_no;
                            $sl++;
                            $msgg.="
                        <tr class='rpimg'>
                            <td class='clsizee'>$sl</td>
                            <td class='clsizee'>$department</td>
                            <td class='clsizee'>$state</td>
                            <td class='clsizee'>BG</td>
                            <td class='clsize'>$securitynum</td>
                            <td class='clsize'>$amount</td>
                            <td class='clsize'>$fdamount</td>
                            <td class='clsizee'>$bankname</td>
                            <td class='clsizee'>$preparedate</td>
                            <td class='clsizee'>$expirydate</td> 
                            <td class='clsizee'>Bank Name</td>
                            <td class='clsizee'>Bank Name</td>
                            <td class='clsizee'>Bank Name</td>                             
                            <td class='clsizee'>Bank Name</td>
                            <td class='clsizee'>Bank Name</td>
                            <td class='clsizee'>Bank Name</td>
                        </tr>";
                        } $msgg.="
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="BG_Details".time();        
    }
}else if(isset($_POST['action']) && $_POST['action']=="dddetails"){
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d",strtotime($todate));
    $orgnname = $db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $custqry=$db->getRecordsfromDatabase("*","fin_dd_useddetail","`organisation` = $orgns","id ASC","");
    $credcnt=$custqry->num_rows;
    echo  $credcnt;exit;
}

//echo $msgg;exit();

if(isset($msgg) && isset($pdfname)){
    try{
        
        //$html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 10, 0, 0));
        $html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
        $html2pdf->setDefaultFont("dejavuserif");
        $html2pdf->setTestTdInOnePage(false);
        $html2pdf->pdf->SetDisplayMode('real','continuous');
        //$html2pdf->pdf->SetDisplayMode('fullpage');
        $html2pdf->writeHTML($msgg);
        $pdffilename = "$pdfname.pdf";
        ob_end_clean();
        //$pdffilepath="./".$pdffilename;
        //$html2pdf->Output($pdffilepath,'F');//Save in Local Server
        $html2pdf->Output($pdffilename,'D');//Download Without Saving.

    }catch(HTML2PDF_exception $e){ echo $e; exit; }
}
            
?>

