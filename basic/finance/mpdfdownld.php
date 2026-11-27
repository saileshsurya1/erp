<?php
//print_r($_POST);exit();
//======================================================================================
# Module Name: Finance Module
# Page Name: mpdfdownld.php
# About Page: This page is used for PDF Download for EPF/ESI Finance Report.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2022-12-15
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-12-15
# Linked Page(s): finreport.php, util4, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

//print_r($_POST);exit();

error_reporting(0);

require_once('html2pdf/html2pdf.class.php');
//require_once 'PHPMailer-master/class.phpmailer.php';
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

if(isset($_POST['action'])){
    include_once("../project/panel/mpdf/mpdf.php");
    if($_POST['action']=="dlepfpayable"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="epf_pbl_".time().".pdf";

        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c',    // mode - default ''
             '',    // format - A4, for example, default ''
             0,     // font size - default 0
             'Arial',    // default font family
             5,    // margin_left
             5,    // margin right
             5,    // margin top
             5,    // margin bottom
             5,     // margin header
             5,     // margin footer
             'P');  // L - landscape, P - portrait             
             // Define the Header/Footer before writing anything so they appear on the first page
            // Set a simple Footer including the page number
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {
                  border-collapse: collapse;
                  font-size: 12px;
                }
                table, td, th {
                  border: 1px solid lightgrey;
                }
                table>tbody>tr>td{
                    padding-top: 15px !important;padding-bottom: 15px !important;
                }
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>EPF Payable Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <!-- <th style="text-align:center;padding:8px 0px 8px 0px;" width="4%">S/N</th>
                                    <th width="32%">State</th>
                                    <th width="32%">GST No.</th>
                                    <th style="text-align: right;" width="32%">Balance</th> -->

                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";
                                        $temparry['created_on']=$created_on;
                                        //=========tot_emp_epf=============

                                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['type']=1;
                                            $temparry['particulars']="Employee EPF @ ".$epf_rate."%";

                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
                                            $gstcnt=$gstres->num_rows;
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];
                                                $epf_actual=$basic*$epf_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }

                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
                                        //=========tot_emp_epf=============
                                        //=========tot_empr_epf=============
                                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYER EPF' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['created_on']=$created_on;
                                            $temparry['type']=2;
                                            $temparry['particulars']="Employer EPF @ ".$epf_rate."%";
                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];

                                                $epf_actual=$basic*$epf_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }
                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                        //=========tot_empr_epf=============
                                        //=========tot_empr_eps=============
                                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYER EPS' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['created_on']=$created_on;
                                            $temparry['type']=3;
                                            $temparry['particulars']="Employer EPS @ ".$epf_rate."%";

                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];

                                                $epf_actual=$basic*$epf_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }
                                            
                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                        //=========tot_empr_eps=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            if($slno==0)$in_created_on=$created_on;
                                            //$unique_id=$epfrec['unique_id'];
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$particulars?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                            <?php
                                        }
                                    }

                                    if(count($epfpay_array)>0){
                                        $epfsalres=$db->getRecordsfromDatabase("a.id, a.pmt_no, b.othrhd, b.paid_othr_amt, a.sec_apprv_date AS createddate, a.bankacc_id, d.bnkname","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_bank d ON a.bankacc_id=d.id","a.pay_approval_stat='2' AND a.trnscto='Others' AND b.othrhd IN(21) AND a.sec_apprv_date>'$in_created_on'","","");
                                        while($epfsalrec=$epfsalres->fetch_assoc()){
                                            $pmt_no=$epfsalrec['pmt_no'];
                                            $othrhd=$epfsalrec['othrhd'];
                                            $createddate=$epfsalrec['createddate'];
                                            $bnkname=$epfsalrec['bnkname'];
                                            $paid_othr_amt=$epfsalrec['paid_othr_amt'];
                                            //$ref="EPF Payable";
                                            //else if($othrhd==19)$ref="Employer EPF @ 3.67%";
                                            //else if($othrhd==18)$ref="Employer EPS @ 8.33%";
                                            $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$paid_othr_amt; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($createddate))?></td>
                                                <td><?=$pmt_no?></td>
                                                <td><?=$bnkname?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$paid_othr_amt?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
    }
    else if($_POST['action']=="dlempepf"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="emp_epf_".time().".pdf";

        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>Employee EPF Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";

                                        $temparry['created_on']=$created_on;
                                        //=========tot_emp_epf=============

                                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['type']=1;
                                            $temparry['particulars']="Employee EPF @ ".$epf_rate."%";

                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
                                            $gstcnt=$gstres->num_rows;
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];
                                                $epf_actual=$basic*$epf_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }

                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
                                        //=========tot_emp_epf=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            $createdMonth=date("M",strtotime($created_on));
                                            //$unique_id=$epfrec['unique_id'];
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$createdMonth?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                            <?php $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td>EPF Payable</td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
    }
    else if($_POST['action']=="dlemprepf"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="empr_epf_".time().".pdf";

        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>Employer EPF Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";
                                        $temparry['created_on']=$created_on;
                                        //=========tot_empr_epf=============
                                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYER EPF' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['created_on']=$created_on;
                                            $temparry['type']=2;
                                            $temparry['particulars']="Employer EPF @ ".$epf_rate."%";
                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];

                                                $epf_actual=$basic*$epf_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }
                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                        //=========tot_empr_epf=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            $createdMonth=date("M",strtotime($created_on));
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$createdMonth?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                            <?php $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td>EPF Payable</td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
    }
    else if($_POST['action']=="dlempreps"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="emp_eps_fr_".time().".pdf";
        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>Employer EPS Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";
                                        $temparry['created_on']=$created_on;
                                        //=========tot_empr_eps=============
                                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYER EPS' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['created_on']=$created_on;
                                            $temparry['type']=3;
                                            $temparry['particulars']="Employer EPS @ ".$epf_rate."%";

                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];

                                                $epf_actual=$basic*$epf_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }
                                            
                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                        //=========tot_empr_eps=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            $createdMonth=date("M",strtotime($created_on));
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$createdMonth?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                            <?php $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td>EPF Payable</td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
        //$pdfname="gst_invlist".time();
    }
    else if($_POST['action']=="dlesipble"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="esi_pbl_".time().".pdf";
        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>ESI Payable Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";
                                        $temparry['created_on']=$created_on;
                                        //=========tot_esi_emp=============

                                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['type']=1;
                                            $temparry['particulars']="Employee ESI @ ".$esi_rate."%";

                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
                                            $gstcnt=$gstres->num_rows;
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];
                                                $epf_actual=$gross*$esi_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }

                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
                                        //=========tot_esi_emp=============
                                        //=========tot_esi_empr=============
                                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYER' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['created_on']=$created_on;
                                            $temparry['type']=2;
                                            $temparry['particulars']="Employer ESI @ ".$esi_rate."%";
                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];

                                                $epf_actual=$gross*$esi_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }
                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                        //=========tot_esi_empr=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            //$unique_id=$epfrec['unique_id'];
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEsiDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$particulars?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                    if(count($epfpay_array)>0){
                                        $epfsalres=$db->getRecordsfromDatabase("a.id, a.pmt_no, b.othrhd, b.paid_othr_amt, a.sec_apprv_date AS createddate, a.bankacc_id, d.bnkname","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_bank d ON a.bankacc_id=d.id","a.pay_approval_stat='2' AND a.trnscto='Others' AND b.othrhd IN(26) AND a.sec_apprv_date>'$in_created_on'","","");
                                        while($epfsalrec=$epfsalres->fetch_assoc()){
                                            $pmt_no=$epfsalrec['pmt_no'];
                                            $othrhd=$epfsalrec['othrhd'];
                                            $createddate=$epfsalrec['createddate'];
                                            $bnkname=$epfsalrec['bnkname'];
                                            $paid_othr_amt=$epfsalrec['paid_othr_amt'];
                                            // if($othrhd==23)$ref="Employee ESI @ 0.75%";
                                            // else if($othrhd==22)$ref="Employer ESI @ 3.25%";
                                            $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$paid_othr_amt; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($createddate))?></td>
                                                <td><?=$pmt_no?></td>
                                                <td><?=$bnkname?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$paid_othr_amt?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
        //$pdfname="gst_invlist".time();
    }
    else if($_POST['action']=="dlempesi"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="emp_esi_".time().".pdf";
        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>Employee ESI Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";
                                        $temparry['created_on']=$created_on;
                                        //=========tot_esi_emp=============

                                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['type']=1;
                                            $temparry['particulars']="Employee ESI @ ".$esi_rate."%";

                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
                                            $gstcnt=$gstres->num_rows;
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];
                                                $epf_actual=$gross*$esi_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }

                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
                                        //=========tot_esi_emp=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            $createdMonth=date("M",strtotime($created_on));
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEsiDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$createdMonth?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                            <?php $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td>ESI Payable</td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
        //$pdfname="gst_invlist".time();
    }
    else if($_POST['action']=="dlempresi"){
        $from_date=$_POST['fdts'];
        $to_date=$_POST['tdts'];
        $filename="empr_esi_".time().".pdf";
        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <td colspan="7" style="padding:8px 0px 8px 0px;">
                                        <strong>Employer ESI Finance Report</strong>
                                    </td>
                                </tr>
                                <tr style="background-color: #f7f5f5;">
                                    <th>S/N</th>
                                    <th>Date</th>
                                    <th>Ref. No.</th>
                                    <th>Particulars</th>
                                    <th class="alright">Dr.</th>
                                    <th class="alright">Cr.</th>
                                    <th class="alright">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
                                $salprocescnt=$uniqueidres->num_rows;
                                $epfpay_array=array();
                                if($salprocescnt>0){
                                    while($salpcsdtl=$uniqueidres->fetch_assoc()){
                                        $hamd_req_id=$salpcsdtl['hamd_req_id'];
                                        $fyear=$salpcsdtl['fyear'];
                                        $fmonth=$salpcsdtl['fmonth'];
                                        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                                        $created_on="$fyear-$fmonth-$tot_days";
                                        $temparry['created_on']=$created_on;
                                        //=========tot_esi_empr=============
                                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYER' AND status='1' ORDER BY id DESC LIMIT 1");
                                            $tot_emp_epf=0;
                                            $temparry['created_on']=$created_on;
                                            $temparry['type']=2;
                                            $temparry['particulars']="Employer ESI @ ".$esi_rate."%";
                                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
                                            while($gstdtl=$gstres->fetch_assoc()){
                                                $working_days=$gstdtl['working_days'];
                                                $basic=$gstdtl['basic'];
                                                $total_ctc=$gstdtl['total_ctc'];
                                                $gross=$gstdtl['gross'];

                                                $epf_actual=$gross*$esi_rate/100;
                                                $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                $tot_emp_epf+=$epf_payable;
                                            }
                                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
                                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
                                            $epfpay_array[$hamd_req_id][]=$temparry;
                                            unset($temparry);
                                            $gstres->data_seek(0);
                                        //=========tot_esi_empr=============
                                    }

                                    $slno=0;
                                    //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                                    $epf_payable_bal=0;
                                    foreach($epfpay_array as $unique_id => $epfval){
                                        foreach($epfval as $epfrec){
                                            $type=$epfrec['type'];
                                            $created_on=$epfrec['created_on'];
                                            $createdMonth=date("M",strtotime($created_on));
                                            $particulars=$epfrec['particulars'];
                                            $tot_emp_epf=$epfrec['tot_emp_epf'];
                                            $epf_payable_bal+=$tot_emp_epf;
                                            $slno++;
                                            ?>
                                            <tr onclick="showEsiDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td><?=$createdMonth?></td>
                                                <td></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                            <?php $slno++;
                                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
                                                <td><?=$unique_id?></td>
                                                <td>ESI Payable</td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$tot_emp_epf?></td>
                                                <td align="right"></td>
                                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?=$epf_payable_bal?></td>
                                            </tr>
                                        <?php }
                                    }
                                }else{ ?>
                                    <tr>
                                        <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
        //$pdfname="gst_invlist".time();
    }
    else if($_POST['action']=="epfldrdtl"){
        $filename="epf_lgr_dtl_".time().".pdf";
        $type=$_POST['type'];
        $unique_id=$_POST['unique_id'];
        $fyear=$db->shownamefromidAlt("fyear","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
        $fmonth=$db->shownamefromidAlt("fmonth","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);

        if($type==1){
            $segment="EPF EMPLOYEE";
            $epfhead="Employee EPF";
        }else if($type==2){
            $segment="EPF EMPLOYER EPF";
            $epfhead="Employer EPF";
        }else if($type==3){
            $segment="EPF EMPLOYER EPS";
            $epfhead="Employer EPS";
            //$title="Employer EPS Details";
        }
        $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
        //$gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND b.gross>0 AND a.unique_id='$unique_id' AND a.status='1'","","");

        $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","a.unique_id='$unique_id' AND a.status='1'","a.emp_name","");
        $gstcnt=$gstres->num_rows;
        //=========total epf=============
            $tot_basic=0;
            $tot_basic_payable=0;
            $tot_epf_payable=0;
            while($gstdtl=$gstres->fetch_assoc()){
                //$unique_id=$gstdtl['unique_id'];
                $created_on=$gstdtl['created_on'];
                $working_days=$gstdtl['working_days'];
                $basic=$gstdtl['basic'];
                $total_ctc=$gstdtl['total_ctc'];
                $gross=$gstdtl['gross'];

                $epf_actual=$basic*$epf_rate/100;
                $epf_payable=($epf_actual/$tot_days)*$working_days;
                $tot_basic+=$basic;
                $tot_basic_payable+=($basic/$tot_days)*$working_days;
                $tot_epf_payable+=$epf_payable;
            }
            $tot_basic=number_format((float)$tot_basic, 2, '.', '');
            $tot_basic_payable=number_format((float)$tot_basic_payable, 2, '.', '');
            $tot_epf_payable=number_format((float)$tot_epf_payable, 2, '.', '');
        //=========total epf=============
        $gstres->data_seek(0);

        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                
                                <tr class="success">
                                   <th>S/N</th>
                                   <th width="30%">Name of the Employee</th>
                                   <th>Present Days</th>
                                   <th style="text-align: right;" width="20%">Basic</th>
                                   <th style="text-align: right;" width="20%">Basic Pay</th>
                                   <th style="text-align: right;"><?=$epfhead?> @ <?=$epf_rate?>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($gstcnt>0){
                                    $slno=0;
                                    while($gstrec=$gstres->fetch_assoc()){
                                        $emp_name=$gstrec['emp_name'];
                                        $working_days=$gstrec['working_days'];
                                        $basic=$gstrec['basic'];
                                        $basic_payable=($basic/$tot_days)*$working_days;
                                        $epf_actual=$basic*$epf_rate/100;
                                        $epf_payable=($epf_actual/$tot_days)*$working_days;
                                        $basic=number_format((float)$basic, 2, '.', '');
                                        $basic_payable=number_format((float)$basic_payable, 2, '.', '');
                                        $epf_payable=number_format((float)$epf_payable, 2, '.', '');
                                        $slno++;
                                            ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=$emp_name?></td>
                                                <td><?=$working_days?></td>
                                                <td align="right"><?=$basic?></td>
                                                <td align="right"><?=$basic_payable?></td>
                                                <td align="right"><?=$epf_payable?></td>
                                            </tr>
                                    <?php }
                                    ?>
                                    <tr class="warning">
                                        <td colspan="3" align="right"><strong>Total</strong></td>
                                        <td align="right"><strong><?=$tot_basic?></strong></td>
                                        <td align="right"><strong><?=$tot_basic_payable?></strong></td>
                                        <td align="right"><strong><?=$tot_epf_payable?></strong></td>
                                    </tr>
                                    <?php
                                }else{ ?>
                                    <tr>
                                        <td colspan="6"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
    }
    else if($_POST['action']=="esildrdtl"){
        //print_r($_POST);exit();
        $filename="esi_lgr_dtl_".time().".pdf";
        $type=$_POST['type'];
        $unique_id=$_POST['unique_id'];
        $fyear=$db->shownamefromidAlt("fyear","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
        $fmonth=$db->shownamefromidAlt("fmonth","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
        $tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);

        if($type==1){
            $segment="ESI EMPLOYEE";
            $esihead="Employee ESI";
        }
        else if($type==2){
            $segment="ESI EMPLOYER";
            $esihead="Employer ESI";
        }
        $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
        $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND b.gross>0 AND a.unique_id='$unique_id' AND a.status='1'","a.emp_name","");
        $gstcnt=$gstres->num_rows;
        //=========total esi=============
            $tot_gross=0;
            $tot_gross_payable=0;
            $tot_esi_payable=0;
            while($gstdtl=$gstres->fetch_assoc()){
                $unique_id=$gstdtl['unique_id'];
                $created_on=$gstdtl['created_on'];
                $working_days=$gstdtl['working_days'];
                //$basic=$gstdtl['basic'];
                $total_ctc=$gstdtl['total_ctc'];
                $gross=$gstdtl['gross'];

                $esi_actual=$gross*$esi_rate/100;
                $esi_payable=($esi_actual/$tot_days)*$working_days;
                $tot_gross+=$gross;
                $tot_gross_payable+=($gross/$tot_days)*$working_days;
                $tot_esi_payable+=$esi_payable;
            }
            $tot_gross=number_format((float)$tot_gross, 2, '.', '');
            $tot_gross_payable=number_format((float)$tot_gross_payable, 2, '.', '');
            $tot_esi_payable=number_format((float)$tot_esi_payable, 2, '.', '');
        //=========total esi=============
        $gstres->data_seek(0);

        //===========mpdf start=================
            $mpdf = $mpdf = new mPDF('c','',0,'Arial',5,5,5,5,5,5,'P');
            $mpdf->setFooter('{PAGENO}');             
            ob_start();
            ?>
            <style type="text/css">
                table {border-collapse: collapse;font-size: 12px;}
                table, td, th {border: 1px solid lightgrey;}
                table>tbody>tr>td{padding-top: 15px !important;padding-bottom: 15px !important;}
                .alright{text-align: right;}
            </style>
            <div id="page_print">
                <div id="print_header"></div>
                <div id="print_body">
                    <div class="full_page">
                        <table width="100%">
                            <thead>
                                <tr class="success">
                                   <th>S/N</th>
                                   <th width="30%">Name of the Employee</th>
                                   <th>Present Days</th>
                                   <th style="text-align: right;" width="20%">Gross</th>
                                   <th style="text-align: right;" width="20%">Gross Pay</th>
                                   <th style="text-align: right;"><?=$esihead?> @ <?=$esi_rate?>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($gstcnt>0){
                                    $slno=0;
                                    while($gstrec=$gstres->fetch_assoc()){
                                        $emp_name=$gstrec['emp_name'];
                                        $working_days=$gstrec['working_days'];
                                        $gross=$gstrec['gross'];
                                        $gross_payable=($gross/$tot_days)*$working_days;
                                        $esi_actual=$gross*$esi_rate/100;
                                        $esi_payable=($esi_actual/$tot_days)*$working_days;
                                        $gross=number_format((float)$gross, 2, '.', '');
                                        $gross_payable=number_format((float)$gross_payable, 2, '.', '');
                                        $esi_payable=number_format((float)$esi_payable, 2, '.', '');
                                        $slno++;
                                            ?>
                                            <tr>
                                                <td><?=$slno?></td>
                                                <td><?=$emp_name?></td>
                                                <td><?=$working_days?></td>
                                                <td align="right"><?=$gross?></td>
                                                <td align="right"><?=$gross_payable?></td>
                                                <td align="right"><?=$esi_payable?></td>
                                            </tr>
                                    <?php } ?>
                                    <tr class="warning">
                                        <td colspan="3" align="right"><strong>Total</strong></td>
                                        <td align="right"><strong><?=$tot_gross?></strong></td>
                                        <td align="right"><strong><?=$tot_gross_payable?></strong></td>
                                        <td align="right"><strong><?=$tot_esi_payable?></strong></td>
                                    </tr>
                                <?php }else{ ?>
                                    <tr>
                                        <td colspan="6"><strong style="color:red;">! No Record Found !</strong></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
    }

    //======mpdf==========
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);    
    $mpdf->Output($filename,'D');// D is for download, I is for browser output, F is for local save, S is to return as string. 
    exit();
    //======mpdf==========

}
?>