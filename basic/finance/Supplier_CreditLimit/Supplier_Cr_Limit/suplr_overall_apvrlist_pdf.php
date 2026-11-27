<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
    
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="10" align="center">Supplier Overall Credit Limit List Details</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if($action == "usr_list_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $wherecon = "";
        $wherecon1 = ""; 

        $menuid = $_REQUEST['menuid'];
        $supplier_id = $_REQUEST['supplier_id'];
        $suplr_amnt = $_REQUEST['suplr_amnt'];
        $created_id = $_REQUEST['created_id'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        if ($supplier_id != ""){
            $wherecon .= "AND x.suplr_id='$supplier_id' ";
        }
        //-amount 
        if ($suplr_amnt != ""){
            $wherecon .= "AND x.suplr_amount='$suplr_amnt' ";
        }
        //-created by 
        if ($created_id != ""){
            $wherecon .= "AND x.created_by='$created_id' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.approve_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.approve_status='".$sts."'";
            }
              
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ((x.`fromdt` BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`todt_Expdt` BETWEEN '".$fdt."' AND '".$tdt."' ) OR (date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."' ) )";  
        }
        //- for all search
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    // Successfully parsed the date
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND (( x.fromdt = '" . $searchall1 . "' ) OR (x.todt_Expdt = '" . $searchall1 . "') OR (date(x.created_on) = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                // Filter other fields (pname, id, ptype, organisation) if not a date
                $wherecon .= " AND (s.supplier_name LIKE '%$searchall%' OR 
                m.fullname LIKE '%$searchall%' OR 
                x.suplr_amount LIKE '%$searchall%')";
            }
        }

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if($tab_listdata == "recheck_tab"){
      
            $wherecon1 .=" AND x.`approve_status` ='3' AND x.`approved_by`='$sessionid' ";
      
        }else if($tab_listdata =="hold_tab"){
      
            $wherecon1 .=" AND x.`approve_status` ='4' AND x.`approved_by`='$sessionid' ";
      
        }else{
            $wherecon1 .=" AND  x.`approve_status` IN ('0','2')";
            
        }


        /*$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
        $mpdf->SetHTMLHeader('
            <div style="text-align: center; font-weight: 600;">
                <h2 colspan="7" align="center">MANAGE ORDER RECEIPT PDF</h2>
            </div>');
        $mpdf->setFooter('{PAGENO}');

        ob_start();*/
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl.no</th>
                                <th class="text-center">Supplier Name</th>
                                <th class="text-center">From Date</th>
                                <th class="text-center">To Date (Expiry Date)</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Created By</th>
                                <th class="text-center">Created Date</th>
                                <th class="text-center">status</th>
                                <th class="text-center">status with</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                            $test = "SELECT x.`id`,x.`unique_id`,x.`suplr_id`,x.`fromdt`,x.`todt_Expdt`,x.`suplr_amount`, x.`created_on`,x.`created_by`,x.`approve_status`,x.`stage_no`,x.`mymessage`,s.`supplier_name`,m.`fullname` AS created_byName FROM `prj_credit_lmt_suplr` x  
                                LEFT JOIN `prj_supplier` s ON x.`suplr_id` = s.`id`
                                LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id 
                                WHERE x.`status`='1' AND x.`credit_type`='Overalllimt' $wherecon $wherecon1 ORDER BY x.`id` DESC";

                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows($result);
                            if($total_data > 0){
                                while ($fetchp = mysqli_fetch_object($result)) {
                                    $main_id = $fetchp->id;
                                    $unique_id = $fetchp->unique_id;
                                    $supplier_name = $fetchp->supplier_name;
                                    $fromdt = ($fetchp->fromdt!='') ? date('d-m-Y', strtotime($fetchp->fromdt)) : '';
                                    $todt_Expdt = ($fetchp->todt_Expdt!='') ? date('d-m-Y', strtotime($fetchp->todt_Expdt)) : '';
                                    $suplr_amount = $fetchp->suplr_amount;
                                    $created_byName = $fetchp->created_byName;
                                    $created_by = $fetchp->created_by;
                                    $approve_status = $fetchp->approve_status;
                                    $stage_no = $fetchp->stage_no;
                                    $mymessage = $fetchp->mymessage;
                                    
                                    $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                                    $deptid = getdeptid($con, $created_by);

                                    //- status with
                                    $histrytable = "prj_credit_lmt_suplr_approve"; //- history table 
                                    $history_fornid = "prjm_id";
                                    //$maintbl_id = $main_id; // - main table id
                                    $histry_apvlid = "approve_by"; //= history table approval by id
                                    $histry_act_status = 'status'; //= history table where approval status store
                                    $histry_remrk = "remark"; //history table 
                                    $stagenocol = "apvl_stage"; //- history table stage no
                            
                                    
                                    if ($approve_status == '0' || $approve_status == '2') {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $main_id, '', $deptid, '', $created_by);
                                    } else {
                                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid);
                                    }
                                   
                                    if($approve_status == '0'){
                                        $stat = 'Request Raised';
                                    }else{
                                        $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                    }
                                    //--get pending--
                                    $project_id ='';
                                    $subprj_id ='';
                                    $approver = checkbutton($con, $menuid, $stage_no, $approve_status, $project_id, $subprj_id, $deptid, "", $histrytable='', $history_fornid='', $main_id='',$histry_apvlid='', $histry_act_status='', $created_by='');
                                    $approvers_array = explode(",", $approver);
                                    //print_r($approvers_array);
                                    $cntapprvrs = count($approvers_array);

                                    if($tab_listdata =="recheck_tab" || $tab_listdata =="hold_tab"){
                                        ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $supplier_name;?></td>
                                            <td><?php echo $fromdt;?></td>
                                            <td><?php echo $todt_Expdt;?></td>
                                            <td><?php echo $suplr_amount;?></td>
                                            <td><?php echo $mymessage;?></td>
                                            <td><?php echo $created_byName;?></td>
                                            <td><?php echo $created_on;?></td>
                                            <td><?php echo $stat;?></td>
                                            <td><?php echo $data;?></td>
                                        </tr>
                                        <?php
                                        $i++;
                                    }else{
                                        if (in_array($sessionid, $approvers_array)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i;?></td>
                                                <td><?php echo $supplier_name;?></td>
                                                <td><?php echo $fromdt;?></td>
                                                <td><?php echo $todt_Expdt;?></td>
                                                <td><?php echo $suplr_amount;?></td>
                                                <td><?php echo $mymessage;?></td>
                                                <td><?php echo $created_byName;?></td>
                                                <td><?php echo $created_on;?></td>
                                                <td><?php echo $stat;?></td>
                                                <td><?php echo $data;?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                        }
                                    }
                                }
                            }else{
                                echo '<tr><td colspan="10"><center>No Record Found</center></td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php
        $content = ob_get_contents();
        ob_end_clean();
        $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .table td, .table th {
                font-size: 11px;
            }
            .bordn {
                border-bottom: none;
            }
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);

        $mpdf->Output('SupplierCreditLimit'.date(dmYHis).'.pdf', 'D');
    }
?>
