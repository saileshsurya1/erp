<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
    
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">LC Discounting Approval List</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if($action == "Lc_Discunt_dtlsajx"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];
            
        $wherecon = "";
        $wherecon1 = "";

        $menuid = $_REQUEST['menuid'];
        $lcD_No = $_REQUEST['lcD_No'];
        $org_id = $_REQUEST['org_id'];
        $prj_id = $_REQUEST['p_id'];
        //$subprj_id = $_REQUEST['sub_id'];
        $boe_no = $_REQUEST['boe_no'];
        $lc_no_id = $_REQUEST['lc_no_id'];
        $lc_amnt_disc = $_REQUEST['lc_amnt_disc'];
        $creator_id = $_REQUEST['creator_id'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = $_REQUEST['searchall'];
        $tab_listdata =  $_REQUEST['tab_listdata'];
        
        //-lc discounting No 
        if ($lcD_No != ""){
            $wherecon .= "AND x.id='$lcD_No' ";
        }
        //-orgnization 
        if ($org_id != ""){
            $wherecon .= "AND x.org_id='$org_id' ";
        }
        //-project
        if ($prj_id != ""){
            $wherecon .= "AND x.prj_id='$prj_id' ";
        }
        //-boe no. 
        if ($boe_no != ""){
            $wherecon .= "AND x.boe_no='$boe_no' ";
        }
        //-LC No.
        if ($lc_no_id != ""){
            $wherecon .= "AND x.lc_no_id='$lc_no_id' ";
        }
        //-LC Amount and Discount amount
        if ($lc_amnt_disc != ""){
            $wherecon .= "AND ((x.lc_amnt LIKE '%$lc_amnt_disc%') OR (x.totl_amt_discunt LIKE '%$lc_amnt_disc%')) ";
        }
        //-created by 
        if ($creator_id != ""){
            $wherecon .= "AND x.created_by='$creator_id' ";
        }
        //-client name
        if ($c_id == "" || $c_id == "null") {
            $wherecon .= "";
        } else {
            $wherecon .= "AND f.id='$c_id' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.aproval_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.aproval_status='".$sts."'";
            }
              
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ((date(x.`lc_dt`) BETWEEN '".$fdt."' AND '".$tdt."') OR (date(x.`created_dt`) BETWEEN '".$fdt."' AND '".$tdt."'))";   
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
                    $wherecon .= " AND (date(x.lc_dt) = '" . $searchall1 . "' OR date(x.created_dt) = '" . $searchall1 . "')";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                // Filter other fields (pname, id, ptype, organisation) if not a date
                $wherecon .= " AND (p.pname LIKE '%$searchall%' OR 
                o.organisation LIKE '%$searchall%' OR  
                x.boe_no LIKE '%$searchall%' OR 
                y.lcnum LIKE '%$searchall%' OR 
                x.totl_amt_discunt LIKE '%$searchall%' OR 
                x.lc_amnt LIKE '%$searchall%' OR 
                m.fullname LIKE '%$searchall%' OR 
                x.lcd_uniqueId LIKE '%$searchall%')";
            }
        }

        if($tab_listdata == "recheck_tab"){
      
            $wherecon1 .=" AND x.`aproval_status`='3' AND x.`approved_by`='$sessionid' ";
      
        }else if($tab_listdata =="hold_tab"){
      
            $wherecon1 .=" AND x.`aproval_status`='4' AND x.`approved_by`='$sessionid'";
      
        }else{
            $wherecon1 .=" AND x.`aproval_status` IN ('0','2') ";
            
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
                                <th class="text-center">SL.NO</th>
                                <th class="text-center">LC Discounting No</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Project</th>
                                <th class="text-center">Sub Project</th>
                                <th class="text-center">BOE NO.</th>
                                <th class="text-center">BOE DT.</th>
                                <th class="text-center">LC No.</th>
                                <th class="text-center">LC Amount</th>
                                <th class="text-center">Discount amount</th>
                                <th class="text-center">Created By </th>
                                <th class="text-center">Created Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Pending with</th> 
                                <th class="text-center">Stage Remark</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                            $test = "SELECT x.*,y.lcnum AS lc_number,p.pname,o.`organisation`, z.`account_no`, z.`fin_bankacc_id`, a.`bank_nbfc_id`,a.`fin_inst_type`, b.`supplier_name`,m.fullname FROM `fin_lc_discunt` x
                                INNER JOIN `fin_lce` y ON x.`lc_no_id`=y.`id`
                                LEFT JOIN `fin_lcr` Lcr ON x.`lcreqID`=Lcr.`id`
                                LEFT JOIN `prj_organisation` o ON x.`org_id`=o.`id`
                                LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id`
                                LEFT JOIN `lclimitentry_type` z ON (y.`issuebank`=z.`fin_lclimit_id` AND y.`limits_type`=z.`limits`)
                                LEFT JOIN `fin_loan_sanction` a ON z.`sanc_id_name`= a.`sanc_id`
                                LEFT JOIN `prj_supplier` b ON x.`suplr_id`=b.`id`
                                LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id`
                                WHERE x.`status`='1' $wherecon1 $wherecon ORDER BY x.`id` DESC";

                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows ($result);
                            if($total_data> 0){
                                while ($fetchp = mysqli_fetch_object($result)) {
                                    $main_id      = $fetchp->id;
                                    $lcd_uniqueId = $fetchp->lcd_uniqueId;
                                    
                                    // organization
                                    $org_id      = $fetchp->org_id;
                                    $org_nm      = $fetchp->organisation;
                                    $prj_nm      = $fetchp->pname;
                                    //$subprj_nm = $fetchp->sname; //-subproject name
                                    $prj_id      = $fetchp->prj_id;
                                    $subprj_id   = $fetchp->subprj_id;
                                    //- suplire name 
                                    $supplier_name = $fetchp->supplier_name;
                                    $boe_no = $fetchp->boe_no;
                                    $boe_dt = date('d-m-Y',strtotime($fetchp->boe_dt));
                                    $lc_dt = date('d-m-Y',strtotime($fetchp->lc_dt));
                                    $lc_number = $fetchp->lc_number;
                                    $lc_amnt = $fetchp->lc_amnt;
                                    $totl_amt_discunt = $fetchp->totl_amt_discunt;
                                    $created_by = $fetchp->created_by;
                                    $createdbyFulnm = $fetchp->fullname;
                                    $created_dt = date('d-m-Y H:i:s A', strtotime($fetchp->created_dt));
                                    $aproval_status = $fetchp->aproval_status;
                                    $stage_no = $fetchp->stage_no;
                                    //- bank name 
                                    if($fetchp->fin_inst_type=='NBFC/Others'){
                                        $nbfcqr = mysqli_query($con, "SELECT nbfcname FROM `fin_nbfc` WHERE `id`=".$fetchp->bank_nbfc_id." AND `status`='1'");
                                        $gtnbfc = mysqli_fetch_object($nbfcqr);
                                        $bank_nm= $gtnbfc->nbfcname;
                    
                                    }
                                    if($fetchp->fin_inst_type=='Bank'){
                                        $bnknameqry=mysqli_query($con,"SELECT bankname FROM `fin_bankname` WHERE `id`=".$fetchp->bank_nbfc_id);
                                        $getbnkname = mysqli_fetch_object($bnknameqry);
                                        $bank_nm= $getbnkname->bankname;
                    
                                    }
                                    //--invoice details
                                    $invoice_number = $fetchp->invoice_number;
                                    $invcamnt       = $fetchp->invcamnt;
                                    $invcdt         = ($fetchp->invcdt!='0000-00-00') ? date('d-m-Y',strtotime($fetchp->invcdt)) : 'Not Available';
                                    
                                    //- status with
                                    $main_id_name      = "id";
                                    $histrytable       = "fin_lc_discunt_history"; //- history table 
                                    $history_fornid    = "lc_discunt_id";
                                    $histry_apvlid     = "approve_by"; //= history table approval by id
                                    $histry_act_status = 'status'; //= history table where approval status store
                                    $histry_remrk      = "remark"; //history table 
                                    $stagenocol        = "apvl_stage"; //- history table stage no
                            
                                    $deptid = getdeptid($con, $created_by);
                                    if ($aproval_status == '0' || $aproval_status == '2') {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $aproval_status,$prj_id,$subprj_id, $deptid,$totl_amt_discunt,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$org_id); 
                                       
                                    } else {
                                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $aproval_status, $histry_apvlid);
                                        
                                    }
                                   
                                    if($aproval_status == '0'){
                                        $stat = 'Request Raised';
                                    }else{
                                        $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                    }
                                    //--Approval Remark
                                    $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $totl_amt_discunt);
                
                                    //- parallel 
                                    $approver = checkbutton($con, $menuid,$stage_no,$aproval_status,$prj_id,$subprj_id,$deptid,$totl_amt_discunt,$histrytable,$history_fornid,$main_id,$histry_apvlid,$histry_act_status,$created_by,$stagenocol,$org_id);
                                    $approvers_array = explode(",", $approver);
                                    //print_r($approvers_array);
                                    $cntapprvrs = count($approvers_array);

                                    if($tab_listdata =="recheck_tab" || $tab_listdata =="hold_tab"){
                                        $all_data_arr[] = array(
                                            "lcd_uniqueId" => $lcd_uniqueId,
                                            "org_name" => $org_nm,
                                            "prj_name" => $prj_nm,
                                            "boe_number" => $boe_no,
                                            "boe_date" => $boe_dt,
                                            "lc_num" => $lc_number,
                                            "lc_amount" => $lc_amnt,
                                            "totl_amt_discunt1" => $totl_amt_discunt,
                                            "createdbyFulname" => $createdbyFulnm,
                                            "created_date" => $created_dt,
                                            "status_all" => $stat,
                                            "data_all" => $data,
                                            "parallel_stageremark" => $parallel_stageremark,
                                        );
                                        $i++;
                                    }else{
                                        if (in_array($sessionid, $approvers_array)) {
                                            $all_data_arr[] = array(
                                                "lcd_uniqueId" => $lcd_uniqueId,
                                                "org_name" => $org_nm,
                                                "prj_name" => $prj_nm,
                                                "boe_number" => $boe_no,
                                                "boe_date" => $boe_dt,
                                                "lc_num" => $lc_number,
                                                "lc_amount" => $lc_amnt,
                                                "totl_amt_discunt1" => $totl_amt_discunt,
                                                "createdbyFulname" => $createdbyFulnm,
                                                "created_date" => $created_dt,
                                                "status_all" => $stat,
                                                "data_all" => $data,
                                                "parallel_stageremark" => $parallel_stageremark,
                                            );
                                            $i++;
                                        }
                                    }
                                }
                            }
                            $sl = 0;
                            if($total_data > 0){
                                foreach ($all_data_arr as $key => $value) {
                                    $sl++; 
                                    echo '
                                    <tr>
                                        <td>'.$sl.'</td>
                                        <td>'.$value['lcd_uniqueId'].'</td>
                                        <td>'.$value['org_name'].'</td>
                                        <td>'.$value['prj_name'].'</td>
                                        <td></td>
                                        <td>'.$value['boe_number'].'</td>
                                        <td>'.$value['boe_date'].'</td>
                                        <td>'.$value['lc_num'].'</td>
                                        <td>'.$value['lc_amount'].'</td>
                                        <td>'.$value['totl_amt_discunt1'].'</td>
                                        <td>'.$value['createdbyFulname'].'</td>
                                        <td>'.$value['created_date'].'</td>
                                        <td>'.$value['status_all'].'</td>
                                        <td>'.$value['data_all'].'</td>
                                        <td>'.$value['parallel_stageremark'].'</td>
                                    </tr>';
                                    
                                }
                                if($sl==0){
                                    echo '<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
                                }
                            }else{
                                echo '<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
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

        //$mpdf->Output('LC_Discunt.pdf', 'I');
        $mpdf->Output('LC_Discunt_Approval.pdf', 'D');
    }
?>
