<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php'); //-  for header
?>
    <title>LC Discounting Details View: Suryam Group</title>
<?php
    $id = $_GET['id'];
    
    $menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];

    /************fetch all data**********/
    $query = mysqli_query($con,"SELECT
        x.*,y.lcnum AS lc_number,p.pname,sp.spname,o.organisation,z.account_no,
        z.fin_bankacc_id,a.bank_nbfc_id,a.fin_inst_type,
        CASE
            WHEN x.purpose = 'supplier' THEN s.supplier_name
            WHEN x.purpose = 'vendor' THEN v.vendor_name
            ELSE ''
        END AS party_name,
        m.fullname

    FROM fin_lc_discunt x

    INNER JOIN fin_lce y
        ON x.lc_no_id = y.id

    LEFT JOIN fin_lcr Lcr
        ON x.lcreqID = Lcr.id

    LEFT JOIN prj_organisation o
        ON x.org_id = o.id

    LEFT JOIN prj_project p
        ON x.prj_id = p.id

    LEFT JOIN prj_subproject sp
        ON x.subprj_id = sp.id

    LEFT JOIN lclimitentry_type z
        ON (y.issuebank = z.fin_lclimit_id
        AND y.limits_type = z.limits)

    LEFT JOIN fin_loan_sanction a
        ON z.sanc_id_name = a.sanc_id

    LEFT JOIN prj_supplier s
        ON x.suplr_id = s.id
        AND x.purpose = 'supplier'

    LEFT JOIN prj_vendor v
        ON x.suplr_id = v.id
        AND x.purpose = 'vendor'

    LEFT JOIN mstr_emp m
        ON x.created_by = m.id

    WHERE x.status = '1' AND x.id ='$id'");
    
    $fetchp = $query->fetch_object();
    $main_id = $fetchp->id;
    $lcd_uniqueId = $fetchp->lcd_uniqueId;
    // organization
    $org_nm = $fetchp->organisation;
    $prj_nm = $fetchp->pname;
    $subprj_nm = $fetchp->spname; //-subproject name
    $prj_id = $fetchp->prj_id;
    $purpose = $fetchp->purpose;
    //- suplire name 
    $supplier_name = $fetchp->party_name;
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

?>  
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="alert-success p-3 text-center"><b>LC Discounting Details</b>
                        <span class="pull-right list_icon">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-2x fa-duotone fa-square-left"></i></a>
                            
                        </span>
                    </h5>
                </div>     
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(1);" target="_blank"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                </div>
                            </div>
                            <h5 class="fw-bolder border-bottom" style="color: #5bc0de; font-weight: bolder;">Information:</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">LC Number:</label>
                                    <?php echo $lc_number; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">LC Date:</label>
                                    <?php echo $lc_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">LC Amount:</label>
                                    <?php echo $lc_amnt; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Organisation:</label>
                                    <?php echo $org_nm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Project Name:</label>
                                    <?php echo $prj_nm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Sub Project Name:</label>
                                    <?php echo $subprj_nm; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Purpose:</label>
                                    <?php echo $purpose;?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Party Name:</label>
                                    <?php echo $supplier_name;?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Discount from Bank:</label>
                                    <?php echo $bank_nm; ?>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">BOE Number:</label>
                                    <?php echo $boe_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">BOE Date:</label>
                                    <?php echo $boe_dt; ?>
                                </div>

                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Request By:</label>
                                    <?php echo $createdbyFulnm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Request Date:</label>
                                    <?php echo $created_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">LC Discounting No.:</label>
                                    <?php echo $lcd_uniqueId; ?>
                                </div>

                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend><h5><b style="color: #5bc0de;">Invoice Details:</b></h5></legend>
                        <div class="col-lg-12">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice No</th>
                                        <th>Invoice Date</th>
                                        <th>Invoice Amount</th>
                                        <th>Invoice Inprocess Amount</th>
                                        <th>Invoice paid Amount</th>
                                        <th>Invoice Balance Amount</th>
                                        <th>Total PO Balance Amount</th>
                                        <th>Requested Amount</th>
                                        <th>PO Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $invSql = mysqli_query($con,"SELECT 
                                        inv.invoice_number,
                                        inv.invcdt,
                                        inv.invcamnt,
                                        inv.inprocess_amnt,
                                        inv.paid_amnt,
                                        inv.blnc_amnt,
                                        SUM(inv.reqamnt) AS req_total,
                                        inv.total_po_balance_invoice,
                                        lc.totl_amt_discunt,lc.total_po_balance
                                    FROM fin_lc_discunt_invcdtls AS inv
                                    INNER JOIN fin_lc_discunt AS lc
                                        ON lc.id = inv.lc_discunt_id
                                    WHERE inv.lc_discunt_id = '$id'");
                                    $total_discount = 0;
                                    $total_po_balance = 0;
                                    
                                
                                    while($inv = mysqli_fetch_assoc($invSql)){
                                        if ($total_discount == 0 && isset($inv['totl_amt_discunt'])) {
                                            $total_discount = (float)$inv['totl_amt_discunt'];
                                        
                                        }
                                        $total_po_balance = (float)$inv['total_po_balance'];
                                    ?>
                                    
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $inv['invoice_number'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($inv['invcdt'])) ?></td>
                                        <td class="text-right"><?= number_format($inv['invcamnt'],2) ?></td>
                                        <td class="text-right"><?= number_format($inv['inprocess_amnt'],2) ?></td>
                                        <td class="text-right"><?= number_format($inv['paid_amnt'],2) ?></td>
                                        <td class="text-right"><?= number_format($inv['blnc_amnt'],2) ?></td>
                                        <td class="text-right text-success"><?= number_format($inv['total_po_balance_invoice'],2) ?></td>                                   
                                        <td class="text-right text-success"><?= number_format($inv['req_total'],2) ?></td>                           
                                        <td class="text-center">
                                            <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#poModal<?= md5($inv['invoice_number']) ?>">
                                                View PO / JO
                                            </button>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                               
                                <!-- Total Rows -->
                                <tfoot>
                                    <!-- Total PO Balance Amount -->
                                    <tr style="background-color: #f5f5f5; font-weight: bold;">
                                        <td colspan="7" class="text-right" style="color: #5bc0de;">
                                            Total PO Balance Amount:
                                        </td>
                                        <td class="text-right" style="color: #d9534f;">
                                            <?= number_format($total_po_balance, 2) ?>
                                            <br>
                                            <span style="color: #d9534f;">
                                                (<?= AmountInWords(round($total_po_balance)) ?> Only)
                                            </span>
                                        </td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <!-- Total Amount to be Discount -->
                                    <tr style="background-color: #f5f5f5; font-weight: bold;">
                                        <td colspan="8" class="text-right" style="color: #5bc0de;">
                                            Total Amount to be Discount:
                                        </td>
                                        <td class="text-right" style="color: #d9534f;">
                                            <?= number_format($total_discount, 2) ?>
                                            <br>
                                            <span style="color: #d9534f;">
                                                (<?= AmountInWords(round($total_discount)) ?> Only)
                                            </span>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </fieldset>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend><h5><b style="color: #5bc0de;">Attachment Details:</b></h5></legend>
                        <div class="col-lg-12">
                            <table class="table table-striped">
                                <thead> 
                                    <tr class="bg-dark"> 
                                        <th width="10%">Slno</th>
                                        <th width="45%">Type</th>
                                        <th width="45%">Attachment</th>
                                    </tr> 
                                </thead>
                                <tbody>
                                    <?php
                                    $sqlAltch  = mysqli_query($con,"SELECT x.`type_mst`,x.`atach_img`, y.mstr_type_name FROM `fin_lc_discunt_attach` x LEFT JOIN `master_type_dtls` y ON x.type_mst=y.id WHERE x.`lc_discunt_id` = '$id'");
                                    $j=1;
                                    while ($ftch_atch  = $sqlAltch ->fetch_object()){ 
                                        ?>
                                        <tr>
                                            <td><?php echo $j; ?></td>
                                            <td><?php echo $ftch_atch->mstr_type_name;?></td>
                                            <td>
                                                <div>
                                                    <a href="uploads/mstr_typAtch/<?php echo $ftch_atch->atach_img; ?>" download>
                                                        <img src="uploads/mstr_typAtch/<?php echo $ftch_atch->atach_img; ?>" alt="Attached Image" width="50" height="50">
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                        $j++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                         
                    </fieldset>
                </div>
            </div>
            <?php
            mysqli_data_seek($invSql, 0);
            while($inv = mysqli_fetch_assoc($invSql)){
            $modalId = md5($inv['invoice_number']);
            ?>
            
            <div class="modal fade" id="poModal<?= $modalId ?>" tabindex="-1">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
            
                  <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        PO / Jo Details – Invoice <?= $inv['invoice_number'] ?>
                    </h5>
                    <button class="close" data-dismiss="modal">&times;</button>
                  </div>
            
                  <div class="modal-body">
            
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>PO / Jo No</th>
                                <th class="text-right">PO / Jo Amount</th>
                                <th class="text-right">LC Amount</th>
                                <th class="text-right">In Process</th>
                                <th class="text-right">Paid</th>
                                <th class="text-right">Balance</th>
                                <th class="text-right">Currency</th>
                                <th class="text-right">Rate</th>
                                <th class="text-right">Requested</th>
                            </tr>
                        </thead>
                        <tbody>
            
            <?php
            $poSql = mysqli_query($con,"SELECT *
                FROM fin_lc_discunt_invcdtls
                WHERE lc_discunt_id='$id'
                  AND invoice_number='".mysqli_real_escape_string($con,$inv['invoice_number'])."'
            ");
            
            while($po = mysqli_fetch_assoc($poSql)){
            ?>
            
            <tr>
                <td><?= $po['po_num'] ?></td>
                <td class="text-right"><?= number_format($po['po_amnt'],2) ?></td>
                <td class="text-right"><?= number_format($po['Lc_amnt'],2) ?></td>
                <td class="text-right"><?= number_format($po['po_inprc_amnt'],2) ?></td>
                <td class="text-right"><?= number_format($po['po_paid_amnt'],2) ?></td>
                <td class="text-right"><?= number_format($po['po_blnc_amnt'],2) ?></td>
                <td class="text-center"><?= htmlspecialchars($po['currency'] ?? '-') ?></td>
                <td class="text-right"><?= number_format((float)($po['rate'] ?? 0), 4) ?></td>
                <td class="text-right text-success">
                    <?= number_format($po['reqamnt'],2) ?>
                </td>
            </tr>
            
            <?php } ?>
            
                        </tbody>
                    </table>
            
                  </div>
            
                </div>
              </div>
            </div>
            
            <?php } ?>

            <!--action history start--->
            <?php 
            $resultapp = mysqli_query($con,"SELECT x.*,m.`fullname` FROM `fin_lc_discunt_history` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.id WHERE x.lc_discunt_id ='$id' ORDER BY id DESC");
            if($resultapp->num_rows > 0){
                ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" style="max-height:230px">
                                    <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr class="bg-success" id="disp1">
                                                <th style="width: 73px;">Sl.NO</th>
                                                <th>Status</th>
                                                <th>Action By</th>
                                                <th>IP Address</th>
                                                <th>Date Time</th>
                                                <th>Message</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $a=0;
                                            while($ftchappv = $resultapp->fetch_object()){
                                                $a++;
                                                $emp_name =  $ftchappv->fullname;
                                                $stats = $ftchappv->status;
                                                $remark = $ftchappv->remark;
                                                $ip_address = $ftchappv->ip_address;
                                                $message_all = $ftchappv->msg;
                                                
                                                $remark_stat = $remark;
                                                
                                                ?>
                                                <tr>
                                                    <td><?php echo $a; ?></td>
                                                    <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                    <td><?php echo $emp_name;?></td>
                                                    <td><?php echo $ip_address;?></td>
                                                    <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_dt)); ?></td>
                                                    <td><?php echo $message_all;?></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
            <!--action history end --->
        </section>     
    </div>
    <!-- /#page-wrapper -->
    <script>
        function get_excelpdf(option){
            //alert(option);
            var id= "<?php echo $id;?>";
            if(option ==1){
                var ordrRecipt_view = 'ordrRecipt_view';
                window.location.replace("view_lc_discount_excel.php?action=" + ordrRecipt_view + "&id=" + id );
            } 
            if(option ==2){
                var ordrRecipt_view = 'ordrRecipt_view';
                window.location.replace("view_lc_discount_pdf.php?action=" + ordrRecipt_view + "&id=" + id );
            } 
        }
    </script>
    <?php require_once('../../../new_footer.php'); ?>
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
    ?>
     
    