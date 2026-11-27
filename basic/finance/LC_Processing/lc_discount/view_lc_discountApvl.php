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
        x.*,
        y.lcnum AS lc_number,
        p.pname,
        sp.spname,
        o.organisation,
        z.account_no,
        z.fin_bankacc_id,
        a.bank_nbfc_id,
        a.fin_inst_type,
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
    $org_id = $fetchp->org_id;
    $org_nm = $fetchp->organisation;
    $prj_nm = $fetchp->pname;
    $subprj_nm = $fetchp->spname; //-subproject name
    $prj_id      = $fetchp->prj_id;
    $subprj_id   = $fetchp->subprj_id;
    //- suplire name 
    $supplier_name = $fetchp->party_name;
    $boe_no = $fetchp->boe_no;
    $boe_dt = date('d-m-Y',strtotime($fetchp->boe_dt));
    $lc_dt = date('d-m-Y',strtotime($fetchp->lc_dt));
    $lc_number = $fetchp->lc_number;
    $lc_amnt = $fetchp->lc_amnt;
    $totl_amt_discunt = $fetchp->totl_amt_discunt;
    $created_by = $fetchp->created_by;
    $deptid = getdeptid($con, $created_by);//-department id
    $createdbyFulnm = $fetchp->fullname;
    $created_dt = date('d-m-Y H:i:s A', strtotime($fetchp->created_dt));
    $aproval_status = $fetchp->aproval_status;
    $stage_no = $fetchp->stage_no;
    $purpose = $fetchp->purpose;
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
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                       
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
                                    <?php echo $prj_nm;?>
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
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                                    <th>Requested Amount</th>
                                    <th>PO Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php
                                $i = 1;
                                $invSql = mysqli_query($con,"
                                    SELECT invoice_number, invcdt, invcamnt,inprocess_amnt,paid_amnt,blnc_amnt, SUM(reqamnt) req_total
                                    FROM fin_lc_discunt_invcdtls
                                    WHERE lc_discunt_id='$id'
                                    GROUP BY invoice_number
                                ");
                                
                                while($inv = mysqli_fetch_assoc($invSql)){
                                ?>
                                
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $inv['invoice_number'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($inv['invcdt'])) ?></td>
                                    <td class="text-right"><?= number_format($inv['invcamnt'],2) ?></td>
                                    <td class="text-right"><?= number_format($inv['inprocess_amnt'],2) ?></td>
                                    <td class="text-right"><?= number_format($inv['paid_amnt'],2) ?></td>
                                    <td class="text-right"><?= number_format($inv['blnc_amnt'],2) ?></td>
                                    
                                    <td class="text-right text-success">
                                        <?= number_format($inv['req_total'],2) ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-info btn-sm"
                                                data-toggle="modal"
                                                data-target="#poModal<?= md5($inv['invoice_number']) ?>">
                                            View PO / JO
                                        </button>
                                    </td>
                                </tr>
                                
                                <?php } ?>
                            </tbody>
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
                                <th class="text-right">Requested</th>
                            </tr>
                        </thead>
                        <tbody>
            
            <?php
            $poSql = mysqli_query($con,"
                SELECT *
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
            <!-- Approval Section start  -->
            <?php
            //- status with
            $histrytable = "fin_lc_discunt_history"; //- history table 
            $history_fornid = "lc_discunt_id";
            $histry_apvlid = "approve_by"; //= history table approval by id
            $histry_act_status = 'status'; //= history table where approval status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            
            //--for parallel

            $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
            $group_id = getDbResult($con, 'group_id', $histrytable, $where);
            
            //$approver_dtls = checkbutton($con, $menuid,$stage_no,$aproval_status,$prj_id,$subprj_id,$deptid,$totl_amt_discunt,$histrytable='',$history_fornid='',$main_id,$histry_apvlid='',$histry_act_status='',$created_by,$stagenocol,$org_id);
            
            $approver_dtls = checkbutton($con, $menuid,$stage_no,$aproval_status,$prj_id,$subprj_id,$deptid,$totl_amt_discunt,$histrytable,$history_fornid,$main_id,$histry_apvlid,$histry_act_status,$created_by,$stagenocol,$org_id, 'group_id', $group_id);
            $approver = explode(",", $approver_dtls);
            $cntapprvrs = count($approver);
            /*print_r($approver);*/
            if ($aproval_status == 1) {
                $appr_code = "post";
            }else{
                $appr_code = "during";
            }

            $approver_query = mysqli_query($con,"SELECT `approve_by` FROM `fin_lc_discunt_history` WHERE  `lc_discunt_id` = '$id' AND `status` = '4' ORDER BY `approve_dt` DESC LIMIT 1");
            $rent_approver = mysqli_fetch_object($approver_query);
            $approved_by = $rent_approver->approve_by;
            
            $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

            $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
            ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($aproval_status == 0 || $aproval_status == 2 || $aproval_status == 4 )) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">

                                <div class="nav nav-pills">
                                    <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                        if( $aproval_status != 4 && $fetch['name']!="Release"){
                                            
                                    ?>

                                    <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                        data-toggle="tab" aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php }else if($fetch['name']=="Release" && $aproval_status == 4 && $approved_by == $sessionid){ ?>
                                    <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                        data-toggle="tab" aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                }}?>

                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");
                                while ($fetch1 = mysqli_fetch_array($qry2)) { 
                                    
                                ?>

                                <div class="tab-pane fade <?php if($act_rels != '') {echo $act_rels;}else{$act_rels == '';}?>"
                                    id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold" ) { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                <div class="form-group">
                                                    <label>Hold Days</label>
                                                    <input type="number" class="form-control" name="hold_days"
                                                        id="hold_days">
                                                    <div class="error-message" id="hold_days_error"
                                                        style="color: red; display: none;">Please enter a valid number
                                                        of days.</div>
                                                </div>
                                            </div>
                                            <?php } 
                                            if($fetch['name'] != "Release"){
                                            
                                            $act_rels="";   
                                            } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control"
                                                            name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3"
                                                            style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message"
                                                            id="<?php echo $fetch1['name']; ?>_error"
                                                            style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $id;?>" name="mainId"
                                                    id="mainId">
                                                <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                    id="menuid">
                                                <input type="hidden" name="request_amount" value="<?= $totl_amt_discunt; ?>"
                                                    id="request_amount">
                                                <input type="hidden" name="aprvl_status" value="<?= $aproval_status; ?>"
                                                    id="aprvl_status">
                                                <input type="hidden" name="created_id" value="<?= $created_by; ?>"
                                                    id="created_id">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                    id="stage_no">
                                                <input type="hidden" name="prj_id" value="<?= $prj_id; ?>"
                                                    id="prj_id">
                                                <input type="hidden" name="prj_nm" value="<?= $prj_nm; ?>" id="prj_nm">
                                                <input type="hidden" name="subprj_id" value="<?= $subprj_id; ?>"
                                                    id="subprj_id">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                <input type="hidden" name="org_id" value="<?= $org_id; ?>" id="org_id">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                        $button_active = $fetch_button['name'];
                                                    } ?>
                                                <input type="hidden" name="dynamic_button"
                                                    value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <?php }
                                    ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <!-- Approval Section end -->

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
    <script>
        function tab_submit(tab_name) {
            var msg = $('#' + tab_name).val();
            var errorDiv = $('#' + tab_name + '_error');
            var rejform = $('#submit' + tab_name + 'Form');

            if (tab_name == "Hold") {
                var holdDays = $('#hold_days').val();

                if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                    0) {
                    $('#hold_days').css("border", "2px solid #ec1313");
                    $('#hold_days').focus();
                    $('#hold_days_error').text(
                        "Please enter a valid number of days.").show();
                    return false;
                }
            }

            if (msg == '') {
                $('#' + tab_name).css("border",
                    "2px solid #ec1313");
                $('#' + tab_name).focus();
                errorDiv.text("Please enter a message.").show();
                return false;
            }

            $.ajax({
                url: "lc_discunt_req_Aprroval_ajax.php",
                data: rejform.serialize() +
                    "&action=" + tab_name,
                type: 'POST',
                beforeSend: function() {
                    $('#loading').html(
                        '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                    );
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'LC Discounting Request ' + tab_name,
                            text: 'Successfully ' + tab_name + '!',
                            type: 'success',
                            confirmButtonColor: '#31b0d5'
                        }, function() {
                            //window.history.back();
                            <?php
                            if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                                echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                            } else {
                                echo 'window.location.href="lc_discunt_list_apvl.php";';
                            }
                            ?>
                        });
                    }else{
                        setTimeout(function() {
                            swal({
                                icon: "error",
                                title: "Oops...",
                                text: "Something went wrong!",
                            }, function() {
                                location.reload(); // this is your location reload.
                            });
                        }, 1000);

                    }
                }
            });


        }
    </script>
     
    