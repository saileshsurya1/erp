<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approve_status
    require_once('../../../new_header.php'); //-  for header
?>
    <title>Project Valuation View : Suryam Group</title>
<?php
    $id = $_GET['id'];
    
    $menulink_url = 'project/panel/manage_prjValuation/prj_valuation_apvrList.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];

    /************fetch all data**********/
    $query = mysqli_query($con,"SELECT x.*, CASE WHEN x.created_by <> '' THEN m.fullname ELSE '' END AS created_byName, p.`pname`,s.`spname` FROM `prj_valuation` x 
            LEFT JOIN `prj_project` p ON x.`project_id` = p.`id` 
            LEFT JOIN `prj_subproject` s ON x.`subprj_id` = s.`id`
            LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id 
            WHERE x.`status`='1' AND x.id ='$id'");
    $fetchp = $query->fetch_object();
    $main_id = $fetchp->id;
    $unique_id = $fetchp->unique_id;
    $prj_id = $fetchp->project_id;
    $subprj_id = $fetchp->subprj_id;
    $prj_nm = $fetchp->pname;
    $subprj_nm = $fetchp->spname;
    //-project value
    $project_value = $fetchp->project_value;
    //--unit cost
    $unit_cost = (isset($fetchp->unit_cost) && $fetchp->unit_cost!='') ? "<b>Rs. " .number_format($fetchp->unit_cost,2) : '' ;

    $created_by = $fetchp->created_by;
    $created_byName = $fetchp->created_byName;
    $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
    $approve_status = $fetchp->approve_status;
    $stage_no = $fetchp->apprv_stage;
    $comments = $fetchp->comments;  //- comment message
    $deptid = getdeptid($con, $created_by); //- dipartment id

    //--load date and closing ordering date
    $getres = mysqli_query($con,"SELECT x.id as ss, x.loa_date,x.close_date,x.loa_file FROM `prj_order` x 
        INNER JOIN `prj_order_details` y ON x.unique_id=y.unique_id WHERE x.project_name='".$prj_id."' and y.sp_name='".$subprj_id."' "); 
    $ftch_res = mysqli_fetch_object($getres); 
    $loa_date = date("d-m-Y", strtotime( $ftch_res->loa_date));
    $close_date = date("d-m-Y", strtotime( $ftch_res->close_date));
    $loa_file = $ftch_res->loa_file;
    $ss = $ftch_res->ss;
?>  
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">Project Valuation Details
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4> 
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend style="color: #5bc0de; "><h5><b>Valuation Details:</b></h5></legend>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Project Value:</label>
                                    <?php echo $project_value; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Unit Cost:</label>
                                    <?php echo $unit_cost; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">LOA Date:</label>
                                    <?php echo $loa_date;?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Order Closing Date:</label>
                                    <?php echo $close_date;?>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <?php
                            if($comments!=''){
                                ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="serial">Comments:</label>
                                        <?php echo $comments; ?>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">LOA/ WO Upload:</label>
                                    <a href="../orderReceipt/uploads/loa_wo_doc/<?php echo $loa_file; ?>" target="_blank" download><?php echo $loa_file; ?></a>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <!-- <legend><h5><b style="color: #5bc0de;">:</b></h5></legend> -->
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover" style="margin-top: 15px;">
                                <tr>
                                    <td><b>DB Cost</b></td>
                                    <td></td>
                                    <td><b>Value :</b> <?php if(isset($fetchp->db_vlu)){ echo "Rs. ". $fetchp->db_vlu; } ?></td>
                                    <td></td>
                                </tr>

                                <tr>
                                    <td><b>Maintenance Cost</b></td>
                                    <td><b><?php if(isset($fetchp->maintenance)){ echo $fetchp->maintenance; } ?></b></td>
                                    <td ><b>Value :</b> <?php if(isset($fetchp->main_value)){ echo "Rs. ". $fetchp->main_value; } ?></td>
                                    <td><b>Bill Name:</b><?php if(isset($fetchp->main_bill_name)){ echo $fetchp->main_bill_name; } ?></td>
                                </tr>

                                <tr>
                                    <td><b>Trial Run Cost</b></td>
                                    <td><b><?php if(isset($fetchp->trial_cost)){ echo $fetchp->trial_cost; } ?></b></td>
                                    <td><b>Value :</b> <?php if(isset($fetchp->trial_run_value)){ echo "Rs. ". $fetchp->trial_run_value; } ?></td>
                                    <td><b>Bill Name:</b><?php if(isset($fetchp->trial_bill_name)){ echo $fetchp->trial_bill_name; } ?></td>
                                </tr>

                                <tr>
                                    <td><b>Supply Cost</b></td>
                                    <td><b><?php if(isset($fetchp->supply)){ echo $fetchp->supply; } ?></b></td>
                                    <td><b>Value :</b> <?php if(isset($fetchp->supply_vlu)){ echo "Rs. ". $fetchp->supply_vlu; } ?></td>
                                    <td><b>Bill Name:</b><?php if(isset($fetchp->supl_bill_name)){ echo $fetchp->supl_bill_name; } ?></td>
                                </tr>

                                <tr>
                                    <td><b>Commissioning Cost</b></td>
                                    <td><b><?php if(isset($fetchp->comm_cost)){ echo $fetchp->comm_cost; } ?></b></td>
                                    <td><b>Value :</b> <?php if(isset($fetchp->comission_vlu)){ echo "Rs. ". $fetchp->comission_vlu; } ?></td>
                                    <td><b>Bill Name:</b><?php if(isset($fetchp->cmsn_bill_name)){ echo $fetchp->cmsn_bill_name; } ?></td>
                                </tr>

                            </table>

                            <table class="table table-bordered table-hover" style="margin-top: 15px;">
                                <tr>
                                    <td><b>Maintenance</b></td>
                                    <td><b>Value :</b> <?php if(isset($fetchp->main_vlu)){ echo "Rs. ". $fetchp->main_vlu; } ?></td>

                                    <td><b>GST :</b> <?php if(isset($fetchp->main_gst)){ echo $fetchp->main_gst." %"; } ?></td>

                                    <td><b>Basic Value :</b> <?php if(isset($fetchp->main_basic)){ echo "Rs. ". $fetchp->main_basic; } ?></td>

                                    <td><b>GST Value :</b> <?php if(isset($fetchp->main_gst_val)){ echo "Rs. ". $fetchp->main_gst_val; } ?></td>

                                    <td><b>Period :</b> <?php if(isset($fetchp->main_time)){ echo $fetchp->main_time." Yrs"; } ?></td>

                                    <td><b></b> <?php if(isset($fetchp->select_main)){ echo $fetchp->select_main; } ?></td>

                                    <td><b>Mode :</b> <?php if(isset($fetchp->select_main_mode)){ echo $fetchp->select_main_mode; } ?></td>
                                </tr>

                                <tr>
                                    <td><b>Trial Run Cost</b></td>
                                    <td><b>Value :</b> <?php if(isset($fetchp->trial_vlu)){ echo "Rs. ". $fetchp->trial_vlu; } ?></td>
                                    <td><b>GST :</b> <?php if(isset($fetchp->trial_gst)){ echo $fetchp->trial_gst." %"; } ?></td>
                                    <td><b>Basic Value :</b> <?php if(isset($fetchp->trial_basic)){ echo "Rs. ". $fetchp->trial_basic; } ?></td>
                                    <td colspan="4"><b>GST Value :</b> <?php if(isset($fetchp->trial_gst_val)){ echo "Rs. ". $fetchp->trial_gst_val; } ?></td>
                                </tr>
                            </table>
                        </div>
                        
                    </fieldset>
                </div>
            </div>
            <!---BMS Supply start---->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend><h5><b style="color: #5bc0de;">BMS Supply:</b></h5></legend> 
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sl. No</th>
                                        <th>Billing Milestone</th>
                                        <th>Desc</th>
                                        <th>Supply Cost</th>
                                        <th>GST%</th>
                                        <th>Basic Value</th>
                                        <th>GST Value</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                    //-- old query  
                                    /*$sql_fetchs = mysqli_query($con,"SELECT z.*, a.`bms_supply`,a.`bms_supply_alias`,a.`id` as suppid FROM `prj_valuation` x, `prj_bms_valuation` y , `prj_bms_supply_valuation` z , `prj_bms_supply_mstr` a WHERE x.`id` = $id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_supply_id` = a.`id` AND x.`status`='1' AND y.unique_id='$unique_id' ");*/
                                    //- new query
                                    $sql_fetchs = mysqli_query($con,"SELECT x.*,a.`bms_supply`,a.`bms_supply_alias`,a.`id` as suppid FROM `prj_bms_supply_valuation` x
                                        INNER JOIN `prj_bms_valuation` y ON x.`unique_id` = y.`unique_id`
                                        INNER JOIN `prj_valuation` z ON (z.`project_id` = y.`project_id` AND z.`subprj_id` = y.`subprj_id`)
                                        INNER JOIN `prj_bms_supply_mstr` a ON x.`bms_supply_id` = a.`id` 
                                        WHERE z.`status`='1' AND z.`id`='$id' AND y.unique_id='$unique_id'");
                                    $i = 1;
                                    if($sql_fetchs->num_rows > 0){
                                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php if(isset($fetchs->bms_supply)){ echo $fetchs->bms_supply; } ?></td>
                                                <td><?php if(isset($fetchs->bms_supply_alias)){ echo $fetchs->bms_supply_alias; } ?></td>
                                                <td><?php if(isset($fetchs->supply_vlu)){ echo "Rs. ".$fetchs->supply_vlu; } ?></td>
                                                <td><?php if(isset($fetchs->supply_gst)){ echo $fetchs->supply_gst." %"; } ?></td>
                                                <td><?php if(isset($fetchs->supply_basic)){ echo "Rs. ".$fetchs->supply_basic; } ?></td>
                                                <td><?php if(isset($fetchs->supply_gst_val)){ echo "Rs. ".$fetchs->supply_gst_val; } ?></td>
                                                <td>
                                                   <button class="btn btn-primary"  type="button" data-toggle="collapse" data-target="#<?= $fetchs->bms_supply ?>">View Billing details</button>
                                               </td>
                                            </tr>
                                            <tr id="<?= $fetchs->bms_supply ?>" class="collapse">
                                                <td colspan="8">
                                                    <?php 
                                                    $bmsid = $fetchs->suppid;
                                                    $bms_billing = mysqli_query($con,"SELECT billing_nam,billing_per,rate FROM prj_bms_billing WHERE bmsid='".$bmsid."' AND type=2 ");
                                                    ?>
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <th>Sub billing name</th>
                                                            <th>Billing Percentage</th>
                                                            <th>Rate</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                                            while ($fetch_bill = mysqli_fetch_object($bms_billing)){ 
                                                                ?>
                                                                <tr>
                                                                    <td><?= $fetch_bill->billing_nam ?></td>
                                                                    <td><?= $fetch_bill->billing_per ?></td>
                                                                    <td><?= $fetch_bill->rate ?></td>
                                                                </tr>
                                                                <?php 
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <?php
                                            $i++; 
                                        } 
                                    }
                                    else{
                                        echo '<tr><td colspan="8" style="color:red;"><center>No Record </center></td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </fieldset>
                </div>
            </div>
            <!---BMS Supply end---->
            <!---BMS Work start---->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend><h5><b style="color: #5bc0de;">BMS Work:</b></h5></legend> 
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sl. No</th>
                                        <th>Billing Milestone</th>
                                        <th>Desc</th>
                                        <th>Commissioning Cost</th>
                                        <th>GST%</th>
                                        <th>Basic Value</th>
                                        <th>GST Value</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $get_bms = mysqli_query($con,"SELECT z.*, a.`bms_work`,a.`bms_work_alias`,a.`id` as workid FROM `prj_valuation` x, `prj_bms_valuation` y , `prj_bms_work_valuation` z , `prj_bms_work_mstr` a WHERE x.`id` = $id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_work_id` = a.`id` AND x.`status`='1' AND y.unique_id='$unique_id' ");
                                    $i = 1;
                                    if($get_bms->num_rows > 0){
                                        while ($fetchs = $get_bms->fetch_object()) { 
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php if(isset($fetchs->bms_work)){ echo $fetchs->bms_work;} ?></td>
                                                <td><?php if(isset($fetchs->bms_work_alias)){ echo $fetchs->bms_work_alias;} ?></td>
                                                <td><?php if(isset($fetchs->work_vlu)){ echo "Rs. ".$fetchs->work_vlu;} ?></td>
                                                <td><?php if(isset($fetchs->comission_gst)){ echo $fetchs->comission_gst." %"; }?></td>
                                                <td><?php if(isset($fetchs->comission_basic)){ echo "Rs. ".$fetchs->comission_basic; }?></td>
                                                <td><?php if(isset($fetchs->comission_gst_val)){ echo "Rs. ".$fetchs->comission_gst_val; }?></td>
                                                <td>
                                                    <button class="btn btn-primary"  type="button" data-toggle="collapse" data-target="#<?= $fetchs->bms_work ?>">View Billing Name</button>
                                                </td>
                                            </tr>
                                            <tr id="<?= $fetchs->bms_work ?>" class="collapse">
                                                <td colspan="8">
                                                    <?php 
                                                    $bmwid = $fetchs->workid;
                                                    $bmw_billing = mysqli_query($con,"SELECT * FROM prj_bms_billing WHERE bmsid='".$bmwid."' AND type=1");
                                                    ?>
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <th>Sub billing name</th>
                                                            <th>Billing Percentage</th>
                                                            <th>Rate</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                                            while ($fetchw_bill = mysqli_fetch_object($bmw_billing)) { 
                                                                ?>
                                                                <tr>
                                                                    <td><?= $fetchw_bill->billing_nam ?></td>
                                                                    <td><?= $fetchw_bill->billing_per ?></td>
                                                                    <td><?= $fetchw_bill->rate ?></td>
                                                                </tr>
                                                                <?php 
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <?php
                                            $i++; 
                                        }
                                    }else{
                                        echo '<tr><td colspan="8" style="color:red;"><center>No Record </center></td></tr>';
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </fieldset>
                </div>
            </div>
            <!---BMS Work end---->
            <!-- Approval Section start  -->
            <?php
            //- status with
            $histrytable = "prj_valuation_aprrove"; //- history table 
            $history_fornid = "prjm_id";
            $maintbl_id = $_GET['id']; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            
            $request_amount ='';
            //$approver_dtls = checkbutton($con, $menuid,$stage_no,$approve_status,$prj_id,$subprj_id,$deptid,$request_amount,$histrytable='',$history_fornid='',$maintbl_id='',$histry_apvlid='',$histry_act_status='',$created_by='');
            $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable='', $history_fornid='', $maintbl_id, $histry_apvlid='', $histry_act_status='', $created_by);

            $approver = explode(",", $approver_dtls);
            //print_r($approver);
            $cntapprvrs = count($approver);
            if ($approve_status == 1) {
                $appr_code = "post";
            }else{
                $appr_code = "during";
            }

            $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

            $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
            ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4 )) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php  
                                        while ($fetch = mysqli_fetch_array($qry)) { 
                                            if( $approve_status != 4 && $fetch['name']!="Release"){
                                                
                                                ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                                <?php }else if($fetch['name']=="Release" && $approve_status == 4){ ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                                <?php
                                            }
                                        }
                                        ?>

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
                                                    } 
                                                    ?>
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
                                                        <input type="hidden" value="<?php echo $_GET['id'];?>" name="main_id"
                                                            id="main_id">
                                                        <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                            id="menuid">
                                                        <input type="hidden" name="apval_status" value="<?= $approve_status; ?>"
                                                            id="apval_status">
                                                        <input type="hidden" name="creator" value="<?= $created_by; ?>"
                                                            id="creator">
                                                        <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="prj_nm" value="<?= $prj_nm; ?>" id="prj_nm">
                                                        <input type="hidden" name="subprj_nm" value="<?= $subprj_nm; ?>" id="subprj_nm">
                                                        <input type="hidden" name="project_id" value="<?= $prj_id; ?>" id="project_id">
                                                        <input type="hidden" name="subprj_id" value="<?= $subprj_id; ?>" id="subprj_id">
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

                                        <?php 
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php 
                        } 
                        ?>
                    </div>
                </div>
            </div>
            <!-- Approval Section end  -->

            <!--action history start--->
            <?php 
            $resultapp = mysqli_query($con,"SELECT x.*,m.`fullname` FROM `prj_valuation_aprrove` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`prjm_id` ='".$_GET['id']."' ORDER BY `id` DESC");
            if($resultapp->num_rows > 0){
                ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body scrollable-msg">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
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
                                                $message_all = $ftchappv->dtlmsg;
                                                if($remark !=''){
                                                    $remark_stat = $remark;
                                                }else{
                                                    //0- Raised , 2- Approved , 3- Recheck, 1 - Passed, 4-Rejected
                                                    if($ftchappv->status == '0'){
                                                        $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                    }
                                                    if($ftchappv->status == '2'){
                                                        $remark_stat = "<b style='color:green;'>Approved</b>";
                                                    }
                                                    if($ftchappv->status == '3'){
                                                        $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                    }
                                                    if($ftchappv->status == '1'){
                                                        $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                    }
                                                    if($ftchappv->status == '4'){
                                                        $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                    }
                                                    
                                                }
                                                ?>
                                                <tr>
                                                    <td><?php echo $a; ?></td>
                                                    <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                    <td><?php echo $emp_name;?></td>
                                                    <td><?php echo $ip_address;?></td>
                                                    <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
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
                url: "prj_valuation_Aproval_ajax.php",
                data: rejform.serialize() +
                    "&action=" + tab_name,
                type: 'POST',
                beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                    );
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Project Valuation ' + tab_name,
                            text: 'Successfully ' + tab_name + '!',
                            type: 'success',
                            confirmButtonColor: '#5bc0de'
                        }, function() {
                            //window.history.back();
                            <?php
                            if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                                echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                            } else {
                                echo 'window.location.href="prj_valuation_apvrList.php";';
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
    <?php require_once('../../../new_footer.php'); ?>
     
    