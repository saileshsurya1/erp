<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View_Cheque_Request".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $id           = $_GET['id'];
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid    = $_SESSION['ERP_SESS_ID']; //-- session id

    $query = mysqli_query($con,"SELECT x.*, x.organisation AS orgId, CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`, m.`fullname` AS `createdNam`, CASE WHEN x.organisation IS NULL OR x.organisation = 0 THEN 'NA'  ELSE o.organisation END AS `organisation`, h.`dept_name` FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation=o.id  
            LEFT JOIN `hr_department` h ON x.dprtmnt=h.id 
            WHERE x.`status` = '1' AND x.`id`='$id' ");
    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
    $chquniqnm     = $fetch->chquniqnm;
    $orgId         = $fetch->orgId; //-orgnisation id
    $organisation  = $fetch->organisation; //-organisation name
    $propstyp      = $fetch->propstyp; 
    $prpsnm        = $fetch->prpsnm;
    $party_name    = $fetch->party_name;
    $noofchq       = $fetch->noofchq;
    $description   = $fetch->descrip;
    $dept_name     = $fetch->dept_name;
    $atach_img     = $fetch->atach_img;
    //--cheque type
    $chqtyp        = $fetch->chqtyp;
    if($chqtyp =='1'){
        $chqtypDetail = 'Security Deposit';
    }else if($chqtyp =='2'){
        $chqtypDetail = 'Current Cheque';
    }else if($chqtyp =='3'){
        $chqtypDetail = 'PDC Cheque';
    }else{
        $chqtypDetail = $chqtyp;
    }
    $amount        = $fetch->amount;
    $createdNam    = $fetch->createdNam;
    $crdt          = $fetch->created_on;
    $created_on    = ($crdt !='') ? date('d-m-Y h:i:s A',strtotime($crdt)) :'';
    $created_by    = $fetch->created_by;
    $aprvl_status  = $fetch->aprvl_status;
    $stage_no      = $fetchp->stage_no;
    $deptid        = getdeptid($con, $created_by); //- dipartment id

    if($propstyp=='1') {
        $purpose =  "SUPPLY";
    }else{
        if($prpsnm==0) {
            $purpose = "OTHERS(SPECIFY DETAILS)";
        }else if($prpsnm==2){  
            $purpose = "Insurance";
        }else if($prpsnm==3){  
            $purpose = "Finance";                       
        }else if($prpsnm==4){  
            $purpose = "New account Opening";                       
        }else if($prpsnm==5){  
            $purpose = "For Unsecured Loan";                     
        }else if($prpsnm==6){  
            $purpose = "DD";                       
        }else if($prpsnm==7){  
            $purpose = "FD";                       
        }else if($prpsnm==8){  
            $purpose = "Vendor";                       
        }else if($prpsnm==9){  
            $purpose = "Transporter";                       
        }else if($prpsnm==10){ 
            $purpose = "Employee";                      
        }
    }
    
    //--project and sub project not comes to supply 
    if($prpsnm!=1){ 
        if($fetch->prjct!='' && $fetch->prjct!=0){
            $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
            $prjdetl=mysqli_fetch_object($prjnm);
            $prj_D = $prjdetl->pname;
        }else{
            $prj_D = '<span style="color:red">NA</span>';
        }
        if($fetch->subprjct!='' && $fetch->subprjct!=0){
            $sprjnm=mysqli_query($con,"SELECT `spname` FROM prj_subproject WHERE id='$fetch->subprjct'");
            $sprjdetl=mysqli_fetch_object($sprjnm);
            $sprj_D = $sprjdetl->spname;
        }else{
            $sprj_D = '<span style="color:red">NA</span>';
        }
    }
    
?>
    <h2><b><center>Cheque Request Details</center></b></h2></td>
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
            
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Date </span>: <?php echo $entrydate; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Reference Number</span>: <?php echo $chquniqnm; ?></td>
            <td colspan="4" class="bordn"><span style=" font-weight: 600;">Entered By : </span><?php echo $createdNam; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Purpose</span> : <?php echo $purpose; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Other Purpose </span>: <?php if($propstyp!='1'){ echo $fetch->prpsother;} ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Party</span>: <?php echo $party_name; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Organisation</span>: <?php echo organisation; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Amount </span>: <b><?php echo $amount; ?></b><b style="color:red;">(<?php echo AmountInWords($amount);?> Only)</b></td>
            <td colspan="4"><span style=" font-weight: 600;">Number of Cheques</span>: <?php echo $noofchq; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Type</span>: <?php echo $chqtypDetail; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Department</span>: <?php echo $dept_name; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Description</span>: <?php echo $description; ?></td>
        </tr>
        <?php
        if($prpsnm!=1){
            ?>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Project </span>: <?php echo $prj_D; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Sub Project</span>: <?php echo $sprj_D; ?></td>
                <td colspan="4"></td>
            </tr>
            <?php
        }
        ?>
        <tr>
            <td colspan="4"><span style="font-weight: 600;">Attachment</span>:</td>
            <td colspan="4">
                <?php if (!empty($atach_img)): ?>
                    <a href="<?php echo htmlspecialchars(SITE_URL . '/basic/finance/cheque_Processing/mng_chqRequest/cheque_requst_attachmt/' . $atach_img); ?>" 
                    target="_blank">
                        <?php echo htmlspecialchars(basename($atach_img)); ?>
                    </a>
                <?php else: ?>
                    <span style="color: red;">No attachment available</span>
                <?php endif; ?>
            </td>
            <td colspan="4"></td>
        </tr>
        <?php 
        if($fetch->prpsnm==1){
            ?>
            <tr>
                <td colspan="12">
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12">Project And Po Deatils</th></tr>
                            <tr class="bg-dark">
                                <th>Sl.NO</th>
                                <th colspan="2">Project</th>
                                <th>Sub Project</th>
                                <th>PO Number</th>
                                <!--<th colspan="2">Amount</th>-->
                                <th colspan="2">Total PO Amount</th>
                                <th colspan="2">Request Cheque Amount</th>
                                <th colspan="2">Remaining Cheque Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php                     
                            $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$id' and x.`project`=y.`id` ");
                            $cnt=mysqli_num_rows($sqlquery);
                            if($cnt>0){
                                $i= 1;
                                $t= 0;
                                while($data=mysqli_fetch_object($sqlquery)){ 
                                    $t++;
                                    $projectId = $data->project;
                                    $subprjId = $data->subprjId;
                                    $ponumber = $data->pono;
                                    if($data->subprjId !=''){
                                        $getspj = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `status`='1' AND `id`='".$subprjId."'");
                                        $ftch_sp=mysqli_fetch_object($getspj);
                                        $subproject_nm = $ftch_sp->spname;
                                    }else{
                                        $subproject_nm = '';
                                    }
                                    $query  = mysqli_query($con, "SELECT id  FROM `prj_po_order` WHERE `status`='1' AND `po_no`='".$ponumber."'");
                                    $data2  =mysqli_fetch_object($query);
                                    $poid   = $data2->id;
                                    
                                    $poData = getPOAmountDetails($con, $ponumber, $projectId, $subprjId, $orgId, $fetch->prtynm); 
                                    $totl_chqe_amnt = floatval($poData['totl_chqe_amnt']);
                                    $totl_used_amt = floatval($poData['totl_used_amt']);
                                    $remain_amnt = $totl_chqe_amnt - $totl_used_amt;
                                    ?>
                                    <tr>
                                        <td><?php echo $i;?></td>
                                        <td><?php echo $data->pname; ?></td>
                                        <td><?php echo $subproject_nm; ?></td>
                                        <td><?php echo $data->pono; ?></td>
                                        <!--<td colspan="2">
                                            <b><?php  //echo $data->totl_po_amnt; ?></b>
                                            <p style="color:red;">(<?php //echo AmountInWords($data->totl_po_amnt);?> Only)</p>
                                        </td>-->
                                        <td colspan="2"><b><?php echo number_format($totl_chqe_amnt, 2, '.', ''); ?></b> <p style="color:red;">(<?php echo AmountInWords($totl_chqe_amnt); ?> Only)</p></td>
                                        <td colspan="2"><b><?php echo number_format($totl_used_amt, 2, '.', ''); ?></b> <p style="color:red;">(<?php echo AmountInWords($totl_used_amt); ?> Only)</p></td>
                                        <td colspan="2"><b><?php echo number_format($remain_amnt, 2, '.', ''); ?></b> <p style="color:red;">(<?php echo AmountInWords($remain_amnt); ?> Only)</p></td>
                                    </tr>
                                    <?php
                                    $i++;
                                }
                            }else{ 
                                echo '<tr><td colspan="12" style="color: red;"><center>No Record Found for Other Charge</center></td></tr>';
                            } 
                            ?>
                            
                        </tbody>
                    </table>
                </td>
            </tr>
            <?php
        }
        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_rqentry_aprvl x,mstr_emp y WHERE x.`chq_rqentry_id`='$id' AND y.`id`=x.`aprvr_id` ORDER BY x.id DESC");
        if($resultapp->num_rows > 0){
            ?>
            <tr>
                <td colspan="12">
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12">Approval Taril</th></tr>
                            <tr class="bg-dark">
                                <th colspan="2">Sl.NO</th>
                                <th colspan="2">Status</th>
                                <th colspan="2">Action By</th>
                                <th colspan="2">Date and Time</th>
                                <th colspan="2">Message</th>
                                <th colspan="2">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $stats        = $row->aprvr_stg;
                                $remarks      = $row->remarks;
                                $message_all  = $row->msg;
                                if($remarks !=''){
                                    $remark_stat = "<b>".$remarks."</b>";
                                }else{
                                    if($stats == '0'){
                                        $remark_stat = "<b style='color:orange;'>Raised</b>";
                                    }
                                    if($stats == '2'){
                                        $remark_stat = "<b style='color:#337ab7;'>Approved</b>";
                                    }
                                    if($stats == '3'){
                                        $remark_stat = "<b style='color:green;'>Released</b>";
                                    }
                                    if($stats == '1'){
                                        $remark_stat = "<b style='color:#31b0d5;'>Passed</b>";
                                    }
                                    if($stats == '6'){
                                        $remark_stat = "<b style='color:red;'>Rejected</b>";
                                    }
                                    if($stats == '7'){
                                        $remark_stat = "<b style='color:magenta;'>Recheck</b>";
                                    }
                                    
                                }
                                ?>
                                <tr>
                                    <td colspan="2"><?php echo $i; ?></td>
                                    <td colspan="2"><?php echo $remark_stat; ?></td>
                                    <td colspan="2"><?php echo $row->fullname; ?></td>
                                    <td colspan="2"><?php echo date('d-m-Y h:i:s A', strtotime($row->updated_on)); ?></td>
                                    <td colspan="2"><?php echo $message_all; ?> </td>
                                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                </tr>
                                <?php
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
        
     <?php
    ///=========convert no. to words==========///

    function AmountInWords($amount){

        $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;

        // Check if there is any number after decimal

        $amt_hundred = null;

        $count_length = strlen($num);

        $x = 0;

        $string = array();

        $change_words = array(0 => '', 1 => 'One', 2 => 'Two',

         3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',

         7 => 'Seven', 8 => 'Eight', 9 => 'Nine',

         10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',

         13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',

         16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',

         19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',

         40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',

         70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');

        $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

        while( $x < $count_length ) 

        {

            $get_divider = ($x == 2) ? 10 : 100;

            $amount = floor($num % $get_divider);

            $num = floor($num / $get_divider);

            $x += $get_divider == 10 ? 1 : 2;

            if ($amount) 

            {

              $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;

              $amt_hundred = ($counter == 1 && $string[0]) ? '  ' : null;

              $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 

               '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 

               '.$here_digits[$counter].$add_plural.' '.$amt_hundred;

            }

            else $string[] = null;

        }

        $implode_to_Rupees = implode('', array_reverse($string));

        $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 

           " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';

        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;

    }
    ///=======convert no. to words=========///
    
    function getPOAmountDetails($con, $poNum, $prjId, $subprjId, $orgId, $party_nm) {
        $po_details = mysqli_query($con,"SELECT prj_pord.id,prj_pord.po_no,prj_pord.unique_id, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id 
            WHERE prj_pord.po_no='$poNum' ");
        
        
        if($po_details->num_rows > 0){
            $pr_ftch= mysqli_fetch_object($po_details);
            
            $po_no_unqId_actual = $pr_ftch->unique_id;

            $chque_amnt = $pr_ftch->chque_amnt;
            $chque_amnt1 = number_format((float)$chque_amnt, 2, '.', '');
        }
        //- get used ammount of chequest request
        //- old
        //$get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='1' AND x.`prtynm`='$party_nm' AND y.project='$prj_id' AND y.subprjId='$subprjId' AND y.prj_po_order_pounid='$po_unique_id' $whercon");
        //- new
        $get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='1' AND x.`prtynm`='$party_nm' AND y.project='$prjId' AND y.subprjId='$subprjId' AND y.pono='$poNum' ");

        if($get_chq_usdamt->num_rows > 0){
            $ftch_chq_usdamt = $get_chq_usdamt->fetch_object();
            if($ftch_chq_usdamt->allamount !='')$used_amnt = $ftch_chq_usdamt->allamount;
            else $used_amnt = '0'; 
        }else{
           $used_amnt = '0'; 
        }
    
        return [
            'totl_chqe_amnt' => $chque_amnt1,
            'totl_used_amt' => $used_amnt
        ];
    }
    ?>
    


             