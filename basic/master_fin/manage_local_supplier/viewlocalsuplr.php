<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<?php include('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
$sessionid=$_SESSION['ERP_SESS_ID'];
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row" >
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1">Local Supplier Details</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                    <a href="mng_local_supplier_view_pdf.php" class="btn btn-social-icon mb-1" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadPDF(<?php echo $id ?>)" title="Download PDF"  target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                </div>
            </div>
        </div>
        <?php 
            $id=$_GET['id'];
            $query = mysqli_query($con,"select * from `fin_local_supplier` where id='$id'");
            $fetch = mysqli_fetch_object($query); 
        ?>
        <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <?php if (isset($_GET['onclick']) && $_GET['onclick'] === 'convertHTMLtoPDF') { ?>
              <h5>Local Supplier Details PDF</h5>
            <?php } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic Info:-</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Primary Contact : </label>
                            <?php if($fetch->prmcontnm!=''){  $prmcontnm=$fetch->prmcontnm; }else{  $prmcontnm="NA"; } echo $prmcontnm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Company Name : </label>
                            <?php echo $fetch->companynm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Email :</label>
                            <?php if($fetch->cusmail!=''){ $cusmail=$fetch->cusmail; }else{ $cusmail="NA"; } echo "$cusmail"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Designation :  </label>
                            <?php if($fetch->dsgntn!=''){ $dsgntn=$fetch->dsgntn; }else{ $dsgntn="NA"; } echo "$dsgntn"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Department : </label>
                            <?php if($fetch->dprtmnt!=''){ $dprtmnt=$fetch->dprtmnt; }else{ $dprtmnt="NA"; } echo $dprtmnt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label> Website : </label>
                            <?php if($fetch->website!=''){ $website=$fetch->website; }else{ $website="NA"; } echo $website; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Supplier Phone : </label><br>
                            <?php 
                            if($fetch->workph!=''){ $workph=$fetch->workph; }else{ $workph="NA"; }
                            if($fetch->mobileno!=''){ $mobileno=$fetch->mobileno; }else{ $mobileno="NA"; }
                            ?>
                            <?php echo "Work Phone : $workph "; ?><br>
                            <?php echo "Mobile Number : $mobileno "; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Other Details:-</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>GST Treatment : </label>
                            <?php if($fetch->gsttreat!=''){ $gsttreat=$fetch->gsttreat; }else{ $gsttreat="NA"; } echo $gsttreat; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Place Of Supply : </label> 
                            <?php
                            if($fetch->supplyplace!=''){
                                $querysnm = mysqli_query($con,"select sname from `prj_state` where id=$fetch->supplyplace");
                                
                                $dcnt=mysqli_num_rows($querysnm);

                                if($dcnt>0){
                                $prstate = mysqli_fetch_object($querysnm);
                                $sname=$prstate->sname;
                                }else{ $sname="NA"; }
                            }else{ $sname="NA"; }                            
                            echo $sname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Tax Preference :</label>                       
                            <?php if($fetch->taxprefer!=''){ $taxprefer=$fetch->taxprefer; }else{ $taxprefer="NA"; } echo $taxprefer; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Exemption Reason :</label>
                            <?php if($fetch->exmrsn!=''){ echo $fetch->exmrsn; }else{ echo "NA"; } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                        <label>GSTIN Attachment : </label>
                            <?php if($fetch->gstin_attach!=''){ ?>
                                <a href="downldfiles.php?download_file=<?php echo $fetch->gstin_attach; ?>"><?php  echo $fetch->gstin_attach; ?></a>
                            <?php }else{ echo "NA"; } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label> PAN : </label>
                            <?php if($fetch->pan!=''){ $pan=$fetch->pan; }else{ $pan="NA"; } echo $pan; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label> PAN Attach : </label>
                            <?php if($fetch->pan_attach!=''){  ?>
                            <a href="downldfiles.php?download_file=<?php echo $fetch->pan_attach; ?>"><?php echo $fetch->pan_attach;?></a>
                            <?php }else{ echo "NA"; } ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">ADDRESS:-</h5>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <h5 class="fw-bolder border-bottom" style="color: #148c98;">BILLING ADDRESS :-</h5>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Attention: </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $bilattn; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Country : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->bilcntry!=''){  $bilcntry=$fetch->bilcntry; }else{ $bilcntry="NA"; } echo $bilcntry; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Address :</label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->biladd!=''){ $biladd=$fetch->biladd; }else{ $biladd="NA"; } echo "$biladd"; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>City :</label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->bilcity!=''){ $bilcity=$fetch->bilcity; }else{ $bilcity="NA"; } echo $bilcity; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>State:  </label>
                        </div>
                        <div class="col-lg-6">
                            <?php
                            if($fetch->bilstate!=0){
                                $querybilst = mysqli_query($con,"SELECT sname FROM `prj_state` WHERE id=$fetch->bilstate");
                                $dcnt=mysqli_num_rows($querybilst);
                                $prstate = mysqli_fetch_object($querybilst);
                                $sname=$prstate->sname;
                            }else{ $sname="NA"; }
                            echo $sname; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Zip Code : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->bilzip!=''){ $bilzip=$fetch->bilzip; }else{ $bilzip="NA"; } echo $fetch->bilzip; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label> Phone : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->bilphone!=''){ $bilphone=$fetch->bilphone; }else{ $bilphone="NA"; } echo $bilphone; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label> Fax : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->bilfax!=''){ $bilfax=$fetch->bilfax; }else{ $bilfax="NA"; } echo $bilfax; ?>
                        </div>
                    </div>
                </div>
                <div  class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <h5 class="fw-bolder border-bottom" style="color: #148c98;">SHIPPING ADDRESS :-</h5>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Attention: </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->shpattn!=''){ $shpattn=$fetch->shpattn; }else{ $shpattn="NA"; } echo $shpattn;  ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Country: </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->shpcntry!=''){ $shpcntry=$fetch->shpcntry; }else{ $shpcntry="NA";  }; echo $shpcntry; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Address: </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->shpadd!=''){ $shpadd=$fetch->shpadd; }else{ $shpadd="NA"; }; echo $shpadd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>City :</label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->shpcity!=''){ $shpcity=$fetch->shpcity; }else{ $shpcity="NA"; };  echo $shpcity; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>State:  </label>
                        </div>
                        <div class="col-lg-6">
                            <?php 
                            if($fetch->shpstate!=0){
                                $queryshpst = mysqli_query($con,"SELECT sname FROM `prj_state` WHERE id=$fetch->shpstate");
                                $dcnt=mysqli_num_rows($queryshpst);
                                $prstate = mysqli_fetch_object($queryshpst);
                                $sname=$prstate->sname;
                            }else{ $sname="NA"; }
                            echo $sname; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Zip Code : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->shpzip!=''){ $shpzip=$fetch->shpzip; }else{ $shpzip="NA"; }; echo $shpzip; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label> Phone : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php if($fetch->shpphone){ $shpphone=$fetch->shpphone; }else{ $shpphone="NA"; }; echo "$shpphone"; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <label> Fax : </label>
                        </div>
                        <div class="col-lg-6">
                            <?php  if($fetch->shpfax!=''){ $shpfax=$fetch->shpfax; }else{ $shpfax="NA"; } echo $shpfax; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Other Documents:-</h5>
                <table class="table table-bordered">
                    <tr>
                        <td align="center"><b>Document</b></td>
                        <td align="center"><b>Document Attachments</b></td>
                    </tr>
                    <?php
                    $suplr_id=$fetch->id;
                    $suplrdocs = mysqli_query($con,"select x.* from fin_local_supplier_otherdocs x ,fin_local_supplier y where x.suplr_id=y.id and x.suplr_id='$suplr_id' ORDER BY x.id ");
                    $cntsuplrdocs=mysqli_num_rows($suplrdocs);
                    if($cntsuplrdocs>0){
                        while($suplrdocsdata = mysqli_fetch_object($suplrdocs)) {  ?>
                        <tr>                        
                            <td> <?php echo $suplrdocsdata->document_name; ?></td>
                            <td>
                            <?php if($suplrdocsdata->doc_attach!=''){ ?> <a href="downldfiles.php?download_file=<?php echo $suplrdocsdata->doc_attach; ?>"><?php  echo $suplrdocsdata->doc_attach; ?></a>
                            <?php }else{ echo "NA"; } ?>
                            </td>
                        </tr>
                        <?php } 
                    }else{ ?>
                        <tr><td colspan="2" align="center"><b>No Records Found.</b></td></tr>
                    <?php } ?>
                </table>
            </div>
            <?php
                $menuurl = 'master_fin/manage_local_supplier/mnglclsuplr.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid);  
                $suplrdocs = mysqli_query($con,"SELECT `stage_no`,`isapprove`,`created_by` FROM fin_local_supplier WHERE  id = '$id' ");
                $suplrdocsdata = mysqli_fetch_object($suplrdocs);
                $stage_no =  $suplrdocsdata->stage_no;
                $created_by = $fetch->created_by;
                $apval_status = $suplrdocsdata->isapprove;
                $gettable = 'fin_local_supplier_history_details';
                $colfield1 = 'supplier_id';
                $colfield2 = 'created_by';
                $colfield3 = 'status'; 
                $project = '';
                $subproject = '';
                $request_amount = '';
                $maintableid = $fetch->id;
                $dept_id = getdeptid($con,$created_by);
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,"","",$dept_id,"","","","","","",$created_by);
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
                                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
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
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                            <div class="row">
                                                <div  class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="approve_Submit" id="approve_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="tab-pane fade" id="recheck-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRecheckForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="recheck_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>                                                           
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                <?php } else if ($apval_status == 4 ) { ?>
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                <?php } ?>
                                <div class="tab-pane fade" id="reject-pills">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="supplier_id" id="supplier_id">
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
                $supplierhistry = mysqli_query($con, "SELECT * FROM `fin_local_supplier_history_details` WHERE `supplier_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($supplierhistry) > 0) {
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approval Trail:</h5>
                    </div> 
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
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Message</th>
                                                        <th>Approval Action By</th>
                                                        <th>Created_At</th>
                                                        <th>Message</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $i = 1; 
                                                            while ($row = mysqli_fetch_object($supplierhistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $i; ?></td>
                                                                    <td><?php echo $row->remark; ?></td>
                                                                    <td><?php echo $row->message; ?></td>
                                                                    <td><?php echo $employee->fullname; ?></td>
                                                                    <td><?php echo $row->created_at; ?></td>
                                                                    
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
            <?php } ?>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>

<script type="text/javascript"> </script>
<script src="../../js/metisMenu.min.js"></script>
<script src="../../js/startmin.js"></script>

<script>
    function downloadPDF(id) 
    {
        var url = 'mng_local_supplier_view_pdf.php?id=' + id;
        window.open(url, '_blank');
    }
</script>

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
                            title: 'Supplier Approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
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
                            title: 'Supplier Rejected',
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
                            title: 'Supplier Recheck',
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
                            title: 'Supplier Hold',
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
                            title: 'Supplier Release',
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
</script>