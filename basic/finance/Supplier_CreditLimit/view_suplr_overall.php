<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
    require_once('../../new_header.php'); //-  for header
?>
    <title>View Supplier Overall Credit Limit : Suryam Group</title>
<?php
    $id = $_GET['id'];
    
    $menulink_url = 'finance/Supplier_CreditLimit/suplr_overall_apvrlist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];

    /************fetch all data**********/
    $query = mysqli_query($con,"SELECT x.`id`,x.`unique_id`,x.`suplr_id`,x.`fromdt`,x.`todt_Expdt`,x.`suplr_amount`, x.`created_on`,x.`created_by`,x.`approve_status`,x.`stage_no`, x.`mymessage`,s.`supplier_name`,m.`fullname` AS created_byName FROM `prj_credit_lmt_suplr` x  
        LEFT JOIN `prj_supplier` s ON x.`suplr_id` = s.`id`
        LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id 
        WHERE x.`status`='1' AND x.`credit_type`='Overalllimt' AND x.id ='$id'");
    $fetchp = $query->fetch_object();
    $main_id = $fetchp->id;
    $unique_id = $fetchp->unique_id;
    $supplier_name = $fetchp->supplier_name;
    $fromdt = ($fetchp->fromdt!='') ? date('d-m-Y', strtotime($fetchp->fromdt)) : '';
    $todt_Expdt = ($fetchp->todt_Expdt!='') ? date('d-m-Y', strtotime($fetchp->todt_Expdt)) : '';
    $suplr_amount = $fetchp->suplr_amount;
    $mymessage = $fetchp->mymessage;
    $created_byName = $fetchp->created_byName;
    $created_by = $fetchp->created_by;
    $approve_status = $fetchp->approve_status;
    $stage_no = $fetchp->stage_no;
    
    $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
    $deptid = getdeptid($con, $created_by);
 
?>  
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">Supplier Overall Credit Limit Details
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4> 
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend style="color: #5bc0de; "><h5><b></b></h5></legend>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Supplier Name:</label>
                                    <?php echo $supplier_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">From Date:</label>
                                    <?php echo $fromdt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">To Date (Expiry Date):</label>
                                    <?php echo $todt_Expdt; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Amount:</label>
                                    <?php echo $suplr_amount; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Created Date:</label>
                                    <?php echo $created_on;?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Created By:</label>
                                    <?php echo $created_byName;?>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial">Message:</label>
                                    <?php echo $mymessage;?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>

            <!--action history start--->
            <?php 
            $resultapp = mysqli_query($con,"SELECT x.*,m.`fullname` FROM `prj_credit_lmt_suplr_approve` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`prjm_id` ='$id' ORDER BY `id` DESC");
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
                                                    //status ==0 Raised,status ==2 Approved,status ==3 Recheck,status ==1 Passed,status ==4 Rejected
                                                    if($ftchappv->status == '0'){
                                                        $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                    }
                                                    if($ftchappv->status == '2'){
                                                        $remark_stat = "<b style='color:green;'>Approve</b>";
                                                    }
                                                    if($ftchappv->status == '3'){
                                                        $remark_stat = "<b style='color:red;'>Recheck</b>";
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
<?php require_once('../../new_footer.php'); ?>
     
    