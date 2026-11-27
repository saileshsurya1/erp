<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 


    //======================================================================================
    # Module Name: Finance Module
    # Page Name  : view_cheque_BookEntry.php
    # About Page : This page is used for Cheque Book Entry Details.
    # Creation By: Puja Verma
    # Creation Date: 27-05-2025
    # Modification By: puja Verma
    # Modification Date: 
    # Linked Page(s): view_cheque_BookEntry_pdf.php,view_cheque_BookEntry_excel.php
    # Database Tables: chq_bkentry, chq_bkentry_history, fin_bankname, mstr_emp, prj_organisation, fin_bank etc
    //======================================================================================

?>
    <title> View Cheque Book Entry Details : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqBookEntry/cheq_bkentry_apvr_list.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
   
    $id           = $_GET['id'];
    
    //------------Retrive all data------------
    $query = mysqli_query($con, "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgNm, b.accnum FROM `chq_bkentry` x
        LEFT JOIN `fin_bankname` a ON x.`banknm`=a.`id`
        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
        LEFT JOIN prj_organisation o ON x.`orgs`=o.`id`
        LEFT JOIN `fin_bank` b ON x.`bankacno`=b.`id` WHERE x.`status`='1' AND x.id= '$id' " );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $orgId         = $fetch->orgId;
    $orgNm         = $fetch->orgNm;
    $bankname      = $fetch->bankname;
    $accNum        = $fetch->accnum;
    $chqbk_no      = $fetch->chkbk_no;
    $totl_chqNo    = $fetch->no_of_leaf;
    $fst_chqkno    = $fetch->fst_chqkno;
    $lst_chkbkno   = $fetch->lst_chkbkno;
    $issudt        = ($fetch->issudt !='') ? date('d-m-Y',strtotime($fetch->issudt)) :'';
    
    $created_on    = ($fetch->created_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
    $createdbyNm   = $fetch->createdbyNm;
    $createdby     = $fetch->createdby;
    $apvl_status   = $fetch->apvl_status;
    $stage_no      = $fetch->stage_no;
    
    $prj_id        = '';
    $subprj_id     = '';
    $reqamount     = '';
    $deptid        = getdeptid($con, $createdby); //- department id 

    //- status with
    $main_id_name      = "id";
    $histrytable       = "chq_bkentry_history"; //- history table 
    $history_fornid    = "chq_bkentry_id";
    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
    $histry_act_status = 'approval_status'; //= history table where aproval_status status store
    $histry_remrk      = "remarks"; //history table 
    $stageColumnHistory= "history_stage_no"; //- history table stage no

    $group_id_nm     = "group_id";  //- history table column name

    $where       = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
    $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);
    
?>

    <style>
        /* Highlight the input fields that have errors */
        .error {
            border: 2px solid red;
        }

        /* Style the error message */
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">View Cheque Book Entry Details  
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4> 
                </div>
            </div> 
            <div class="row">   
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="panel-body p-2">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(1)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" title="" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                            <h5 class="fw-bolder border-bottom" style="color:rgb(185, 14, 98);">Basic:</h5>
                        </div>
                        
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Organization : </label>
                                    <?php echo $orgNm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Bank Name :</label>
                                    <?php echo $bankname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Bank A/C Number : </label>
                                    <?php echo $accNum; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Book Number :</label>
                                    <?php echo $chqbk_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Date Of Issue :</label>
                                    <?php echo $issudt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Number Of Leafs : </label>
                                    <?php echo $totl_chqNo; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>1st Cheque Number :</label>
                                    <?php echo $fst_chqkno;?>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Last Cheque Number :</label>
                                    <?php echo $lst_chkbkno; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Raise By :</label>
                                    <?php echo $createdbyNm;?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Raise Date : </label>
                                    <?php echo $created_on; ?>
                                </div>
                            </div>
                        </div>
                        <!---- Cheque Book Number Start------->
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-3 col-0">
                            </div>
                            <div class="col-lg-6 col-0">
                                <div class="table-responsive" style="max-height:500px">
                                    <table class="table table-striped table-bordered" style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="text-center">Sl.No</th>
                                                <th class="text-center">Cheque Number</th>
                                                <th class="text-center">Cheque Status</th>
                                                <!--<th class="text-center">Status</th>-->
                                            </tr>
                                        </thead>
                                        <?php 
                                        $i=0;                    
                                        $getchqno = mysqli_query($con,"SELECT * FROM `chq_bkno_list` WHERE `chqbkenty_id`='$id'");
                                        while ($ftchqno = mysqli_fetch_object($getchqno)){
                                            $i++;
                                            ?>
                                            <tr>
                                                <td><?php echo $i;?></td>
                                                <td><?php echo $ftchqno->no_ofchq; ?></td>
                                                <td>
                                                    <?php 
                                                    if($ftchqno->status=='0'){ echo "<span style='color:#bf7705'>Pending</span>"; }
                                                    if($ftchqno->status=='1'){ echo "<span style='color:green'>Available</span>"; }
                                                    if($ftchqno->status=='4'){ echo "<span style='color:blue'>Used</span>"; }
                                                    if($ftchqno->status=='2'){ echo "<span style='color:red'>Rejected from Reject Cheque</span>"; } 
                                                    if($ftchqno->status=='5'){ echo "<span style='color:orange'>Cheque Reject Pending from Reject Cheque Book</span>"; } 
                                                    if($ftchqno->status=='6'){ echo "<span style='color:red'>Rejected from Cheque Book Entry </span>"; }
                                                    ?>
                                                </td>
                                                <!--<td> </td>-->
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-3 col-0">
                            </div>
                        </div>
                        <!---- Cheque Book Number End------->
                        <!-------- Approval Section start ---------->
                        <?php
                        
                        $approver_dtls = checkbutton($con, $menuid, $stage_no, $apvl_status, $prj_id, $subprj_id, $deptid, $reqamount, $histrytable, $history_fornid, $id, $histry_apvlid, $histry_act_status, $createdby, $stageColumnHistory,$orgId, $group_id_nm, $group_id);

                        $approver = explode(",", $approver_dtls);
                        //print_r($approver);
                        $cntapprvrs = count($approver);
                        if (isset($apvl_status) && $apvl_status == 1) {
                            $appr_code = "post";
                        } else {
                            $appr_code = "during";
                        }
                        /*if ($approvestatus == 1) {
                            $appr_code = "post";
                        }else{
                            $appr_code = "during";
                        }*/

                        $approver_query = mysqli_query($con,"SELECT `aprvr_id` FROM `chq_bkentry_history` WHERE  chq_bkentry_id = '$id' AND approval_status = '4' ORDER BY `updated_on` DESC LIMIT 1");
                        $cheqEnty_approver = mysqli_fetch_object($approver_query);
                        $approved_by = $cheqEnty_approver ? $cheqEnty_approver->aprvr_id : 0;
                        
                        $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

                        $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                            <div class="panel panel-default">
                                <?php if (in_array($sessionid, $approver) && ($apvl_status == 0 || $apvl_status == 2 || $apvl_status == 4 )) { ?>
                                <div class="panel-heading clearfix p-1 bg-dark">
                                    <div class="pull-left">

                                        <div class="nav nav-pills">
                                            <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                                if( $apvl_status != 4 && $fetch['name']!="Release"){
                                                    
                                            ?>

                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php }else if($fetch['name']=="Release" && $apvl_status == 4 && $approved_by == $sessionid){ ?>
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
                                                    //if($fetch['name'] != "Release"){
                                                    if(isset($fetch1['name']) && $fetch1['name'] != "Release"){
                                                    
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
                                                        <input type="hidden" name="request_amount" value="<?= $reqamount; ?>"
                                                            id="request_amount">
                                                        <input type="hidden" name="aprvl_status" value="<?= $apvl_status; ?>"
                                                            id="aprvl_status">
                                                        <input type="hidden" name="created_id" value="<?= $createdby; ?>"
                                                            id="created_id">
                                                        <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="orgId" value="<?= $orgId; ?>"
                                                            id="orgId">
                                                        <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">

                                                        <?php //while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                                //$button_active = $fetch_button[name];
                                                            //} 
                                                            $button_active = '';
                                                            if ($tab_query && mysqli_num_rows($tab_query) > 0) {
                                                                $fetch_button = mysqli_fetch_array($tab_query);
                                                                $button_active = $fetch_button['name'];
                                                            } 
                                                        ?>
                                                        <input type="hidden" name="dynamic_button"
                                                            value="<?= $button_active; ?>" id="dynamic_button">
                                                        <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                            id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                            class="btn mr-2 mt-4"
                                                            onclick="tab_submit('<?php echo $fetch1['name']; ?>')" style="background-color: <?php echo $fetch1['color']; ?>;color:white">Submit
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
                        <!------------------- Approval Section end ----------->
                        <!---- Approval Trail Start------->
                        <?php
                        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_bkentry_history x LEFT JOIN mstr_emp y ON y.`id`= x.`aprvr_id` WHERE x.`chq_bkentry_id`='$id' ORDER BY x.id DESC");
                        if($resultapp->num_rows == 0){
                            ?>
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
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Created Date</th>
                                                        <th>Message</th>
                                                        <th>IP Address</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    if($fetch->aprovl_by!=''){
                                                        $result = mysqli_query($con,"SELECT `fullname` FROM  mstr_emp WHERE `id`='$fetch->aprovl_by' ");
                                                        $ftch_d = mysqli_fetch_object($result);
                                                        $action_by = $ftch_d->fullname;
                                                    
                                                    
                                                        if ($apvl_status == '1') {
                                                            $status     = "Approved";
                                                            $color      = "green";
                                                            $messageall = $fetch->apvl_reson;
                                                        }elseif ($apvl_status == '6') { 
                                                            $status     = "Reject";
                                                            $color      = "red";
                                                            $messageall = $fetch->apvl_reson;
                                                        } else {
                                                            $status     = "";
                                                            $color      = "black";
                                                            $messageall = '';
                                                        }
                                                        $updated_on = ($fetch->creat_date !='0000-00-00') ? date('d-m-Y',strtotime($fetch->creat_date)) :'';
                                                        ?>
                                                        <tr> 
                                                            <td><?php echo '1'; ?></td>
                                                            <td style="color:<?= $color ?>"><b><i><?php echo $status; ?></i></b></td>
                                                            <td><?php echo $action_by;?></td>
                                                            <td><?php echo $updated_on; ?></td>
                                                            <td><?php echo $messageall; ?></td>
                                                            <td><?php echo 'Not Available'; ?></td>
                                                        </tr>
                                                        <?php
                                                    }else{
                                                        echo '<tr><td colspan="6" style="color:red;"><center>Record Not Found</center></td></tr>';
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }else{
                            ?>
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
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Created Date</th>
                                                        <th>Message</th>
                                                        <th>IP Address</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $i = 1; 
                                                    while ($row = mysqli_fetch_object($resultapp)) {
                                                        $stats        = $row->approval_status;
                                                        $remarks      = $row->remarks;
                                                        $message_all  = $row->msg;
                                                        $updated_on   = ($row->updated_on != '') ? date('d-m-Y H:i:s', strtotime($row->updated_on)) : '';
                                                        $remark_stat = $remarks;
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $remark_stat;?></td>
                                                            <td><?php echo $row->fullname;?></td>
                                                            <td><?php echo $updated_on; ?></td>
                                                            <td><?php echo $message_all; ?></td>
                                                            <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                        </tr>
                                                        <?php
                                                        $i++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        } 
                        ?>
                        <!-----Approval Trail End--------->
                    </div>
                    <!-- /.panel -->
                </div>
                <!--// Body Ends Here -->
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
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
                url: "cheq_bkentry_Approval_ajax.php",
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
                            title: 'Cheque Book Entry ' + tab_name,
                            text: 'Successfully ' + tab_name + '!',
                            type: 'success',
                            confirmButtonColor: '#31b0d5'
                        }, function() {
                            //window.history.back();
                            <?php
                            if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                                echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                            } else {
                                echo 'window.location.href="cheq_bkentry_apvr_list.php";';
                            }
                            ?>
                        });
                    }else{
                        setTimeout(function() {
                            swal({
                                icon: "error",
                                title: "Oops...",
                                text: "Something went wrong in " + tab_name + " Process ",
                            }, function() {
                                location.reload(); // this is your location reload.
                            });
                        }, 1000);

                    }
                }
            });


        }
    </script>
    <script>
        function get_excelpdf(option){
            //alert(option);
            var id= "<?php echo $id;?>";
            if(option ==1){
                var viewAll = 'viewAll';
                window.location.replace("view_cheque_BookEntry_pdf.php?action=" + viewAll + "&id=" + id );
            }if(option ==2){
                var viewAll = 'viewAll';
                window.location.replace("view_cheque_BookEntry_excel.php?action=" + viewAll + "&id=" + id );
            }  
        }
    </script>
   
    
