<?php 
  require_once('../../../auth.php');
  require_once('../../../config.php'); 
  //require_once('function.php');
  require_once('../../../workflownotif.php'); //- notification
  include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
  require_once('../../../new_header.php');

  $prsnid = $_SESSION['ERP_SESS_ID'];

?>
<?php
  $id=$_GET['id'];
  $unq = $_GET['uni_id'];
  //$sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,b.`sub_bms`, c.`fullname` FROM `prj_requisition` x , `prj_project` y, `prj_subproject` z, `prj_sub_bms` b, `mstr_emp` c WHERE x.id = $id AND x.sp_id = z.id AND x.sub_work = b.id AND x.req_person = c.id AND x.status='1' ");
  $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,y.id as pid,z.`spname`,b.`sub_bms`, c.`fullname`,a.`approve`,a.`current_stage` FROM `prj_requisition` x , `prj_project` y, `prj_subproject` z, `prj_sub_bms` b, `mstr_emp` c,`prj_req_approval` a WHERE x.id = $id AND x.sp_id = z.id AND x.sub_work = b.id AND x.req_person = c.id AND x.status='1' AND x.`unique_id` = a.`unique_id` ");
  $fetch = mysqli_fetch_object($sql_fetch);
  $reqno = $fetch->reqno;
  $req_date = date('d-m-Y',strtotime($fetch->req_date));
  $sub_prjnm = $fetch->spname;
  $sub_bms = $fetch->sub_bms;
  $billing_dtls = $fetch->billing_address;
  $shipping_dtls = $fetch->shipping_address;
  $contact_prsn = $fetch->fullname;
  $contact_no = $fetch->req_phone;
  $contact_addrs = $fetch->req_address;
  $project_type = $fetch->project_type;
  $placed_by = $fetch->placed_by; 
  $approve = $fetch->approve;
  $stage_no =$fetch->current_stage;
   
  //-orgnisation name 
  $orgqr = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE `id`='$fetch->org_id' and `status`='1' ");
  $ftchorg = mysqli_fetch_object($orgqr);
  $orgnation_nm = $ftchorg->organisation;
  //- project name
  if($project_type == 'EPC'){
    $prj = mysqli_query($con,"SELECT y.id, y.pname FROM prj_order x, prj_project y WHERE x.id = '$fetch->project_name' AND x.`project_name` = y.id ");
    $ftpr = mysqli_fetch_object($prj);
    $prj_nm = $ftpr->pname;
    $project_id = $ftpr->id;
    
  }else{
    $prj = mysqli_query($con,"SELECT id, pname FROM prj_project WHERE id = '$fetch->project_name' ");
    $ftpr = mysqli_fetch_object($prj);
    $prj_nm = $ftpr->pname;
    $project_id = $ftpr->id;
  }
?>
  <title>View Office Requisition Details: Suryam Group</title>
  <div id="page-wrapper">
    <section class="top-sec" id="pageContent">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h5 class="alert-success p-3 text-center"><b>OFFICE REQUISITION DETAILS</b>
            <span class="pull-right list_icon">
              <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-2x fa-duotone fa-square-left"></i></a>
            </span>
              
          </h5>
        </div>
      </div>
      <!-- /.row -->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <legend><h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5></legend>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="reqno">Req No: </label>
              <?php echo $reqno; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="req_date">Req Date: </label>
              <?php echo $req_date; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Project">Project: </label>
              <?php echo $prj_nm; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="req_date">Sub Project: </label>
              <?php echo $sub_prjnm; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="sub_bms">Sub Work: </label>
              <?php echo $sub_bms; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="spname">Organisation: </label>
              <?php echo $orgnation_nm; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="billing_address">Billing Address: </label>
              <?php 
              $bil_add = mysqli_query($con,"SELECT z.`sname`FROM `prj_requisition` x, `pur_address` y, `prj_state` z WHERE x.`unique_id` = $unq AND x.`billing_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1' ");
              $ftch_bil_add = mysqli_fetch_object($bil_add);
            
              echo $billing_address = $ftch_bil_add->sname; 
              ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="billing_address">Billing Details: </label>
              <?php echo $billing_dtls; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="shipping_address">Shipping Adress: </label>
              <?php 
              $ship_add = mysqli_query($con,"SELECT z.`sname` FROM `prj_requisition` x, `pur_address` y, `prj_state` z, mstr_emp a WHERE x.`unique_id` = $unq AND x.req_person = a.id AND x.`shipping_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1'  ");
              $ftch_ship_add = mysqli_fetch_object($ship_add);

              echo $shipping_address = $ftch_ship_add->sname; 
              ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="shipping_address">Shipping Details: </label>
              <?php echo $shipping_dtls; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="contact_prsn">Contact Person: </label>
              <?php echo $contact_prsn; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="contact_no">Contact No: </label>
              <?php echo $contact_no; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="contact_addrs">Delivery Address: </label>
              <?php echo $contact_addrs; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="contact_addrs">Place By: </label>
              <?php 
              $gtemp = mysqli_query($con,"SELECT x.placed_by,m.`fullname` FROM `prj_requisition` x 
                LEFT JOIN `mstr_emp` m ON x.placed_by=m.id WHERE x.id = $id ");
              $ftch_emp = mysqli_fetch_object($gtemp);
              echo $ftch_emp->fullname;
              ?>
            </div>
          </div>
        </div>
      </div>
      <!--Requisition Material Details:--->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <legend><h5><b style="color: #148c98; margin-left: 20px;">Requisition Material Details:-</b></h5></legend>
          <?php
          if($project_type == 'EPC'){ 
            ?>
            <h6><b>Site Name:</b> </h6><br>
            <?php
            $st = mysqli_query($con,"SELECT y.`site_name` FROM `prj_requisition` x, `prj_requisition_sites` y WHERE x.`id` = $id AND x.`unique_id` = y.`unique_id` group by y.site_name");
            $ko = 1;
            while($ftcst = mysqli_fetch_object($st)){
              echo $ko.") " . $ftcst->site_name;echo "<br>";
              $ko++;
            } 
          } 
          ?>
          <table class="table table-bordered table-hover" style="margin-top: 10px;">
            <thead>
              <tr class="bg-info">
                <th>Sl. No</th>
                <th>Material Name</th>
                <th>UOM</th>
                <th>Specs</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total Amount</th>
                <th>GST %</th>
                <th>Total GST</th>
                <th>Total Value</th>
              </tr>
            </thead>
              <?php
              $sql_fetchm = mysqli_query($con,"SELECT y.uom,y.specs,y.unit_price,y.gst,z.sub_bms,b.fullname, c.material_name as mname,SUM(y.final_qty) as fnl, SUM(y.total_amnt) as tlamt, SUM(y.total_gst) as tlgst, SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.id='$id' AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1' GROUP BY(mname)");
              $i = 1;
              $totl_qty = 0;
              $totl_unitPrice = 0;
              $totl_Amount = 0;
              $Gst = 0;
              $totl_Gst = 0;
              while ($fetchm = mysqli_fetch_object($sql_fetchm)) { 
                ?>
                <tbody>
                  <tr id="vwreq">
                    <td><?php echo $i; ?></td>
                    <td><?php  echo $fetchm->mname; ?></td>
                    <td><?php echo $fetchm->uom;?></td>
                    <td><?php echo $fetchm->specs; ?></td>
                    <td><?php echo $fetchm->fnl." ".$fetchm->uom; ?></td>
                    <td><?php echo $fetchm->unit_price;?></td>
                    <td><?php echo $fetchm->tlamt;?></td>
                    <td><?php echo $fetchm->gst. " %";?></td>
                    <td><?php echo round($fetchm->tlgst, 2);?></td>
                    <td id="vlu"><?php echo round($fetchm->tlvlu, 2);?></td>
                  </tr>
                </tbody>
                <?php
                $totl_qty += $fetchm->fnl;
                $totl_unitPrice += $fetchm->unit_price;
                $totl_Amount += $fetchm->tlamt;
                $Gst += $fetchm->gst;
                $totl_Gst += round($fetchm->tlgst, 2);
                $i++; 
              } 
            ?>
            <tr>
              <td><b>Total</b></td>
              <td colspan="3"></td>
              <td><?php echo $totl_qty;?></td>
              <td><?php echo $totl_unitPrice;?></td>
              <td><?php echo $totl_Amount;?></td>
              <td><?php echo $Gst;?></td>
              <td><?php echo $totl_Gst;?></td>
              <td><b>
                <?php
                $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c WHERE x.id='$id' AND x.unique_id = y.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1'");
                $fct = mysqli_fetch_object($sql_fetchm);
                echo round($fct->tlvlu, 2);
                ?></b>
              </td>
            </tr>
          </table>
        </div>
      </div>
      <?php
      //- status with
      $histrytable = "prj_req_aprrove";
      $history_fornid = "prjm_id";
      $maintbl_id = $id; // - main table id
      $histry_apvlid = "approve_by"; //= history table id apprval id 
      $histry_act_status = 'status'; //= history table status column name
      $histry_remrk = "approve_status"; //history table

      $deptid = getdeptid($con, $placed_by); //-department id 
      $menulink_url = "project/panel/Requisition/ofc_req_approve.php";
      $menuid = getMenuById($con,$menulink_url);// provide menu id 
      
      $approver =  checkbutton($con, $menuid, $stage_no, $approve, $project_id, $fetch->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);
      
      $approvers_array = explode(",", $approver);
      //print_r($approvers_array);
      $cntapprvrs = count($approvers_array);
      if ($approve!='6' && $approve!='4' && in_array($sessionid, $approvers_array)) {
        ?>
        <!----approval start---->
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
              <div class="panel-heading clearfix p-1 bg-dark">
                <div class="pull-left">
                  <div class="nav nav-pills">
                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                    <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                  </div>
                </div>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body p-1">
                <div class="tab-content p-0">
                  <div class="tab-pane fade active in" id="approvel-pills">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="apvl_msg">Approver Reason</label>
                          <textarea class="form-control" name="apvl_msg" id="apvl_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('approval_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>')">
                      </div>
                      
                    </div>
                  </div>
                  <div class="tab-pane fade" id="reject-pills">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="cancel_msg">Reject Reason</label>
                          <textarea class="form-control" name="cancel_msg" id="cancel_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="submit" value="Submit" id="cncl_button" name="cncl_button" class="btn btn-danger mr-2 mt-4" onclick="actionbtn_function_reject('reject_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>')">
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="hold-pills">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="hold_msg">Hold Reason</label>
                          <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-warning mr-2 mt-4" onclick="actionbtn_forHold('hold_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>')">
                      </div>
                    </div>
                  </div>
                  <strong style="color:red;" class="reqaprvlmsgmsg"></strong>
                </div>
              </div>
              <!-- /.panel-body -->
            </div>
          </div>
        </div>
        <!----approval end---->
        <?php
      }else{
        if($approve == '4' && $approve != '6' && in_array($sessionid, $approvers_array)){
          ?>
          <!----approval start---->
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="panel panel-default">
                <div class="panel-heading clearfix p-1 bg-dark">
                  <div class="pull-left">
                    <div class="nav nav-pills">
                      <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
                      <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                    </div>
                  </div>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1">
                  <div class="tab-content p-0">
                    <div class="tab-pane fade active in" id="approvel-pills">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="apvl_msg">Approver Reason</label>
                            <textarea class="form-control" name="apvl_msg" id="apvl_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('approval_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>')">
                        </div>
                        
                      </div>
                    </div>
                    <div class="tab-pane fade" id="reject-pills">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_msg">Reject Reason</label>
                            <textarea class="form-control" name="cancel_msg" id="cancel_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="submit" value="Submit" id="cncl_button" name="cncl_button" class="btn btn-danger mr-2 mt-4" onclick="actionbtn_function_reject('reject_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>')">
                        </div>
                      </div>
                    </div>
                    <strong style="color:red;" class="reqaprvlmsgmsg"></strong>
                  </div>
                </div>
                <!-- /.panel-body -->
              </div>
            </div>
          </div>
          <!----approval end---->
          <?php
        }
      }
      ?>
      <!--action history start--->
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
                    <tr class="bg-success">
                      <th style="width: 73px;">Sl.NO</th>
                      <th>Status</th>
                      <th>Action By</th>
                      <th>Date</th>
                      <th>IP Adress</th>
                      <th>Message</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $resultapp = mysqli_query($con,"SELECT * from `prj_req_aprrove` WHERE prjm_id='$id' ORDER BY id DESC");
                    $a=0;
                    if($resultapp->num_rows > 0){
                      while($ftchappv = mysqli_fetch_object($resultapp)){
                        $a++;
                        $empqr = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$ftchappv->approve_by' and `status`='1' ");
                        $ftchemp = mysqli_fetch_object($empqr);
                        $emp_name = $ftchemp->fullname;
                        //-status
                        if($ftchappv->approve_status !=''){
                          $apvl_stat = $ftchappv->approve_status;
                        }else{
                          $apvl_stat = 'Request Raised';
                        }
                        ?>
                        <tr>
                          <td><?php echo $a; ?></td>
                          <td><b><i><?php echo $apvl_stat; ?></i></b></td>
                          <td><?php echo $emp_name;?></td>
                          <td><?php echo date('d-m-Y h:i:sa', strtotime($ftchappv->approve_date)); ?></td>
                          <td><?php echo $ftchappv->ip_address;?></td>
                          <td><?php echo $ftchappv->dtlmsg;?></td>
                        </tr>
                        <?php
                      }
                    }else{
                      $resultapp1 = mysqli_query($con,"SELECT x.*,y.*,z.fullname FROM `prj_requisition` x,`prj_req_approval` y, `mstr_emp` z WHERE x.id='$id' AND x.unique_id=y.unique_id AND y.approved_by=z.id ORDER BY y.id DESC");
                      while($ftchappv1 = mysqli_fetch_object($resultapp1)){
                        $a++;
                        if($ftchappv1->approve == '0')$apvl_his_staus = "<b style='color:orange;'>Raised</b>";
                        if($ftchappv1->approve == '1')$apvl_his_staus = "<b style='color:green;'>Approved</b>";
                        if($ftchappv1->approve == '6')$apvl_his_staus = "<b style='color:red;'>Reject</b>";
                        ?>
                        <tr>
                          <td><?php echo $a;?></td>
                          <td><?php echo $apvl_his_staus;?></td>
                          <td><?php echo $ftchappv1->fullname;?></td>
                          <td><?php echo $ftchappv1->approval_date;?></td>
                          <td></td>
                          <td><?php echo $ftchappv1->reason;?></td>
                        </tr>
                        <?php
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--action history end --->
    </section>
  </div>
  <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
  //-- APPROVE  
  function actionbtn_function(action,main_id,stage_no,apvl_status,menuid,creator ){
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menuid+','+creator);
    if(action =='approval_btn'){
      var apvl_msg = $("#apvl_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var sub_prjnm = '<?php echo $sub_prjnm;?>';
      var project_id = '<?php echo $project_id;?>';
      var unique_id = '<?php echo $unq;?>';
      if(apvl_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#apvl_msg').css("border","1px solid #ec1313");
        $('#apvl_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'requisition_ajax/requisiton_office_approvalajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,apvl_status:apvl_status,menuid:menuid,creator:creator,apvl_msg:apvl_msg,prj_nm:prj_nm,sub_prjnm:sub_prjnm,project_id:project_id,unique_id:unique_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if (responese == 1) {
              swal({
                title: 'Office Requisition Details!',
                text: 'Successfully Approved !',
                type: 'success',
                confirmButtonColor: '#27934b',
                confirmButtonText: 'Ok'
              }, function() {
                //window.history.back();
                <?php
                if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                    echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                } else {
                    echo 'window.location.href="ofc_req_approve.php";';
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
        })
      }
    }
  }
  //-- Reject
  function actionbtn_function_reject(action,main_id,stage_no,apvl_status,menuid,creator ){
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menuid+','+creator);
    if(action =='reject_btn'){
      var cancel_msg = $("#cancel_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var sub_prjnm = '<?php echo $sub_prjnm;?>';
      var project_id = '<?php echo $project_id;?>';
      var unique_id = '<?php echo $unq;?>';
      if(cancel_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#cancel_msg').css("border","1px solid #ec1313");
        $('#cancel_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'requisition_ajax/requisiton_office_approvalajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,apvl_status:apvl_status,menuid:menuid,creator:creator,cancel_msg:cancel_msg,prj_nm:prj_nm,sub_prjnm:sub_prjnm,project_id:project_id,unique_id:unique_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if(responese==1){
              swal({
                title: 'Office Requisition Details!',
                text: 'Successfully Rejected !',
                type: 'success',
                confirmButtonColor: '#f12525',
                confirmButtonText: 'Ok'
              }, function() {
                //window.history.back();
                <?php
                if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                    echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                } else {
                    echo 'window.location.href="ofc_req_approve.php";';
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
        })
      }
    }
  }
  //-- Hold
  function actionbtn_forHold(action,main_id,stage_no,apvl_status,menuid,creator){
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menuid+','+creator);
    if(action =='hold_btn'){
      var hold_msg = $("#hold_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var sub_prjnm = '<?php echo $sub_prjnm;?>';
      var project_id = '<?php echo $project_id;?>';
      var unique_id = '<?php echo $unq;?>';
      if(hold_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#hold_msg').css("border","1px solid #ec1313");
        $('#hold_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'requisition_ajax/requisiton_office_approvalajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,apvl_status:apvl_status,menuid:menuid,creator:creator,hold_msg:hold_msg,prj_nm:prj_nm,sub_prjnm:sub_prjnm,project_id:project_id,unique_id:unique_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if(responese==1){
              swal({
                title: 'Requisition Details!',
                text: 'Successfully Hold !',
                type: 'success',
                confirmButtonColor: '#eea236',
                confirmButtonText: 'Ok'
              }, function() {
                //window.history.back();
                <?php
                if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                    echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                } else {
                    echo 'window.location.href="ofc_req_approve.php";';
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
        })
      }
    }
  }
</script>        