<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    require_once '../../new_header.php' ;
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    $sessionid=$_SESSION['ERP_SESS_ID'];
    $id=$_GET['id'];            
    $query = mysqli_query($con,"SELECT * FROM `exp_suplr_bill_entry` WHERE id='".$id."'");
    $fetch = mysqli_fetch_object($query); 
?> 

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="m-1 text-center">Bill Entry Details :</h4>
                
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="list_icon text-right mt-1">
                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a> 
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Bill Entry Basic Info:-</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Invoice Number: </label>
                            <?php echo $fetch->invc_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>organisation </label>
                            <?php     
                                $sqlqwerty=mysqli_query($con,"select organisation from `prj_organisation` where id='$fetch->orgid'");
                                    $cntorg=mysqli_num_rows($sqlqwerty);
                                    if($cntorg>0){
                                    $fetchorg=mysqli_fetch_object($sqlqwerty);
                                    $org=$fetchorg->organisation;
                                    }else{
                                    $org="NA";
                                    } ?>
                                <?php  echo $org; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Company</label>
                            <?php    
                            $sqlprojnm=mysqli_query($con,"select companynm,id from `fin_local_supplier` where id='$fetch->suplr_comp_nm' and status='1'");
                            $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                            echo $fetchprojnm->companynm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Reference No. :</label>
                            <?php echo $fetch->refno; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>State : </label>
                            <?php     
                            $sqlqwerty=mysqli_query($con,"select sname from `prj_state` where id='$fetch->stateid'");
                            
                                $cntstate=mysqli_num_rows($sqlqwerty);
                                if($cntstate>0){
                                $fetchstate=mysqli_fetch_object($sqlqwerty);
                                $state=$fetchstate->sname;
                                }else{
                                $state="NA";
                                } ?>
                            <?php  echo $state;
                            ?>   
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Name:</label>
                            <?php echo $fetch->suplr_cnct_nm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Invoice Type: </label>
                            <?php echo $fetch->invc_typ; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>GSTIN :</label>
                            <?php echo $fetch->gstin; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier GST No :</label>
                            <?php echo $fetch->sulpr_gstno; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Invoice Date :  :</label>
                            <?php echo $fetch->suplr_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Email ID: :</label>
                            <?php echo $fetch->sulpr_mail; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Invoice Amount :</label>
                            <?php echo $fetch->total_amount; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created on:</label>
                            <?php echo $fetch->created_on; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created By : </label>
                            <?php     
                            $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->created_by'");
                            $fetchqwerty=mysqli_fetch_object($sqlqwerty);    ?>
                            <?php echo "$fetchqwerty->fullname"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Contact No : </label>
                            <?php if($fetch->suplr_cnct_no!=0)
                            {
                                echo $fetch->suplr_cnct_no;
                            }else{
                                echo "NA";
                            } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created By : </label>
                            <?php     
                            $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->created_by'");
                            $fetchqwerty=mysqli_fetch_object($sqlqwerty);    ?>
                            <?php echo "$fetchqwerty->fullname"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Address : </label>
                            <?php echo $fetch->suplr_add; ?>
                        </div>
                    </div>                   

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group" id="imgDiv">
                            <label for="Product">PDF Attachment: </label><br>
                            <?php                               
                                $pdfFilename = $fetch->doc_path;
                                $pdfPath = $pdfFilename;
                                if (file_exists($pdfPath)) {
                                    $pdfFilename = basename($pdfPath); // Extract the 
                                    echo '<a href="' . trim($pdfPath) . '">' . $pdfFilename . '</a>';
                                } else {
                                    echo 'PDF not found';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12">
                <legend>
                <h5 class="px-2"><b>Expense Info:-</b></h5>
                </legend>
                <div class="table-responsive">
                    <table class="table table-bordered" style="font-size: 11px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
                        <tr class="active">
                            <th width="15%">Entity</th>
                            <th width="5%">HSN/SAC</th>
                            <th width="4%" style="text-align: right;">QTY</th>
                            <th width="6%" style="text-align: right;">Rate</th>
                            <th width="3%">UOM</th>
                            <th width="7%" style="text-align: right;">Amount</th>
                            <th width="3%" style="text-align: right;">IGST</th>
                            <th width="5%" style="text-align: right;">IGST Amnt</th>
                            <th width="3%" style="text-align: right;">CGST</th>
                            <th width="5%" style="text-align: right;">CGST Amnt</th>
                            <th width="3%" style="text-align: right;">SGST</th>
                            <th width="5%" style="text-align: right;">SGST Amnt</th>
                            <!-- <th width="5%">Total GST Amount</th> -->
                            <th width="7%" style="text-align: right;">Final Amnt</th>
                            <th width="5%">Project</th>
                            <th width="5%">Sub Project</th>
                            <th width="5%">BMS</th>
                        </tr>
                        <?php
                        $jrnlid=$fetch->id;                      
                        $sqlquery=mysqli_query($con,"SELECT * from exp_splrbill_amount_dtl WHERE splrbllentryid='$id'");
                        while($data=mysqli_fetch_object($sqlquery)){ ?>
                            <tr>
                                <td><?php 
                                    $entityqry=mysqli_query($con,"select * from prj_material where id='$data->entity'");
                                    $entitydt=mysqli_fetch_object($entityqry);
                                    echo ucwords(strtolower($entitydt->material_name)); ?>
                                </td>
                                <td><?php  echo $data->hsn;   ?></td>
                                <td align="right"> <?php  echo $data->qty;  ?></td>
                                <td align="right">&#x20B9;<?php  echo $data->rate;  ?></td>
                                <td><?php 
                                if($data->uom!=0){
                                $entityqry=mysqli_query($con,"select uom from prj_material where id='$data->uom'");
                                $entitydt=mysqli_fetch_object($entityqry);
                                echo $entitydt->uom;
                                }else{
                                echo "NA";
                                } ?></td>
                                <td align="right">&#x20B9;<?php   echo $data->amount;   ?></td>
                                <td align="right"><?php   echo $data->igstprcnt."%";   ?></td>
                                <td align="right">&#x20B9;<?php echo $data->igstamnt; ?></td>
                                <!-- new -->
                                <td align="right"> <?php   echo $data->cgstprcnt."%";   ?></td>
                                <td align="right">&#x20B9;<?php echo $data->cgstamnt; ?></td>
                                <!-- new -->
                                <td align="right"> <?php   echo $data->sgstprcnt."%";   ?></td>
                                <td align="right">&#x20B9;<?php echo $data->sgstamnt; ?></td>
                                <!-- new -->
                                <!-- <td>&#x20B9;<?php   //echo $data->ttlgstamnt;   ?></td> -->
                                <!-- new -->
                                <td align="right">&#x20B9;<?php   echo $data->finalamnt;   ?></td>
                                <td>
                                    <?php if($data->prj!=0){
                                    $sqlprojnm=mysqli_query($con,"SELECT pname,id FROM `prj_project` WHERE id='$data->prj' AND status='1'");
                                    $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                    echo $fetchprojnm->pname; 
                                    }else{
                                    echo "NA";
                                    } ?>                  
                                </td>
                                <td>
                                    <?php
                                    if($data->prj_sub!=0){
                                    $sqlprojnm=mysqli_query($con,"select spname,id from `prj_subproject` where id='$data->prj_sub'");
                                    $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                    echo $fetchprojnm->spname;
                                    }else{
                                    echo "NA";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if($data->bms!=0){
                                    $sqlprojnm=mysqli_query($con,"select sub_bms,id from `prj_sub_bms` where id='$data->bms'");
                                    $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                    echo $fetchprojnm->sub_bms;
                                    }else{
                                    echo "NA";
                                    }?>
                                </td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <th colspan="2" style="text-align:right;"> <?php echo "Total" ?></th>
                            <th style="text-align:right;"><?php echo (int)$fetch->ttl_qty; ?></th>
                            <td colspan="9">&nbsp;</td>
                            <th style="text-align:right;">&#x20B9;<?php echo $fetch->total_amount; ?></th>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                    </table>
                </div>
            </div>
            <?php
                $menuurl = 'expense/panel/billlist.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid);
                $suplrdocs = mysqli_query($con,"SELECT `stage_no`,`status`,`created_by` FROM exp_suplr_bill_entry WHERE  id = '$id' ");
                $suplrdocsdata = mysqli_fetch_object($suplrdocs);
                $stage_no =  $suplrdocsdata->stage_no;
                $created_by = $fetch->created_by;
                $apval_status = $suplrdocsdata->status; 
                $gettable = 'exp_suplr_bill_entry_history_table';
                $colfield1 = 'parent_id';
                $colfield2 = 'created_by';
                $colfield3 = 'approve_status'; 
                $project_id='';
                $subproj_id='';
                $request_amount='';
                $refdata1 = $fetch->id;
                $dept_id = getdeptid($con,$created_by);
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status, $project_id,$subproj_id,$dept_id,$request_amount,$gettable = '',$colfield1 = '',$refdata1 = '',$colfield2 = '',$colfield3 = '',$created_by);
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) {?>
                                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                    <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                    <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                    <?php }else if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php }?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php if ($apval_status != 4) {?>
                                    <!-- Approve -->
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="approve_Submit" id="approve_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Approve End -->
                                    <!-- Recheck -->
                                    <div class="tab-pane fade" id="recheck-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRecheckForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="recheck_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Recheck End -->
                                    <!-- Hold -->
                                    <div class="tab-pane fade" id="hold-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitHoldForm">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label for="hold_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Hold End -->
                                <?php } else if ($apval_status == 4 ) { ?>
                                    <!-- Release Tab -->
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Release Tab End -->
                                <?php } ?>
                                <div class="tab-pane fade" id="reject-pills">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <button type="button" name="reject_Submit" id="reject_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button> 
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php
           
                $statehistry = mysqli_query($con, "SELECT * FROM `exp_suplr_bill_entry_history_table` WHERE `parent_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($statehistry) > 0){
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approval Trail:</h5>
                    </div>
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr class="bg-success">
                                                            <th class="text-center" style="width: 73px;">Sl.NO</th>
                                                            <th class="text-center">Stage Remark</th>
                                                            <th class="text-center">Approval Action By</th>
                                                            <th class="text-center">Created_At</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">IP Address</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $i = 1;
                                                            while ($row = mysqli_fetch_object($statehistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark; ?></td>
                                                                <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php echo $row->created_at; ?></td>
                                                                <td class="text-center"><?php echo $row->message; ?></td>
                                                                <td class="text-center"><?php echo $row->ip_address; ?></td>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php');?>

<script> 
    $(document).ready(function(){
        $('#approve_Submit').on('click', function(event){
            var msg = $('#approve_rf').val();
            var aprform = $('#submitApproverForm');
            if (msg == '') {
                $('#approve_rf').css("border", "2px solid #ec1313");
                $('#approve_rf').focus();
                $('#approve_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {                    
                    if (data == 1) {
                        swal({
                            title: 'Bill Entry Approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }if (data == 2) {
                        swal({
                            title: 'Error Message',
                            text: 'Please try Again !',
                            type: 'error',
                            confirmButtonColor: 'red'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#reject_Submit').on('click', function(event){
            var msg = $('#cancel_rf').val();
            var rejform = $('#submitRejectForm');

            if (msg == '') {
                $('#cancel_rf').css("border", "2px solid #ec1313");
                $('#cancel_rf').focus();
                $('#cancel_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: rejform.serialize() + "&action=reject",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Bill Rejected',
                            text: 'Successfully Rejected !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#recheck_Submit').on('click', function(event){
            var msg = $('#recheck_rf').val();
            var recfrom =$('#submitRecheckForm');

            if(msg == ''){
                $('#recheck_rf').css("border", "2px solid #ec1313");
                $('#recheck_rf').focus();
                $('#recheck_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: recfrom.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Bill Recheck',
                            text: 'Successfully Rechecked!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#hold_Submit').on('click', function(event){
            var msg = $('#hold_rf').val();
            var holform = $('#submitHoldForm');
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
            if(msg == ''){
                $('#hold_rf').css("border", "2px solid #ec1313");
                $('#hold_rf').focus();
                $('#hold_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: holform.serialize() + "&action=hold",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Bill Entry Hold',
                            text: 'Successfully Hold!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#release_Submit,.release_Submit').on('click', function(event){
            var msg = $('#release_rf').val();
            var relform = $('#submitReleaseForm');

            if(msg == ''){
                $('#release_rf').css("border", "2px solid #ec1313");
                $('#release_rf').focus();
                $('#release_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: relform.serialize() + "&action=release",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Bill entry Release',
                            text: 'Successfully Release!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('textarea').on('input', function() {
            $(this).css("border", "");
            $(this).next('.error-message').hide();
        });
        
        $('#hold_days').on('input', function() {
            $(this).css("border", "");
            $('#hold_days_error').hide();
        });

    });

    
         $(document).ready(function(){
            ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function (result) {
            console.log(result);
            },
            onRotate: function (result) {
            console.log(result);
            },
        });
   
 });

</script>