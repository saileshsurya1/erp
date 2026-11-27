<?php 
  require_once('../../../auth.php'); 
  require_once('../../../config.php'); 
  //require_once('function.php');
  require_once('../../../workflownotif.php'); //- notification
  include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
  require_once('../../../new_header.php'); //- header
?>
<title>View Requisition EPC Details: Suryam Group</title>
 <?php
  $prsnid = $_SESSION['ERP_SESS_ID'];
  $sessionid = $_SESSION['ERP_SESS_ID'];
 ?>
 <?php 
  $id=$_GET['id'];
  $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,y.id as pid,z.`spname`,b.`sub_bms`,b.`alias_name`, c.`fullname`,a.`approve`,a.`current_stage` FROM `prj_requisition` x , `prj_project` y, `prj_subproject` z, `prj_sub_bms` b, `mstr_emp` c,`prj_req_approval` a WHERE x.id = $id AND x.sp_id = z.id AND x.sub_work = b.id AND x.req_person = c.id AND x.status='1' AND x.`unique_id` = a.`unique_id` ");
  $fetch = mysqli_fetch_object($sql_fetch);
  if($fetch->req_type=='Additional')$req_types = "style='background-color:#ff6f005e;'";
  else if($fetch->req_type=='Manually' )$req_types = "style='background-color:#FAFAD2;'";
  else $req_types = '';
  
  //- requsiton type
  $req_type = $fetch->req_type;
  if($req_type == 'Additional')$req_type_view = "<b style='color:red;'>Additional</b>";
  else if($req_type == 'Manually')$req_type_view ="<b style='color:red;'>Loose</b>";
  else $req_type_view =$req_type;

  $unq = $fetch->unique_id; //- unique id

  $reqno = $fetch->reqno;
  $req_date = date('d-m-Y',strtotime($fetch->req_date));
  $sub_prjnm = $fetch->spname;
  
  $alias_nm = (($fetch->alias_name!='') ? '('.$fetch->alias_name.')' : '');
  $sub_bms = $fetch->sub_bms.$alias_nm;
  $billing_address = $fetch->billing_address;
  $shipping_address = $fetch->shipping_address;
  $contact_prsn = $fetch->fullname;
  $contact_no = $fetch->req_phone;
  $contact_addrs = $fetch->req_address;
  $project_type = $fetch->project_type;
  $placed_by = $fetch->placed_by; 
  $approve = $fetch->approve;
  $stage_no =$fetch->current_stage;
  //$project_id = $fetch->pid; 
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
  <div id="page-wrapper" <?php echo $req_types?>>
    <div class="row">
      <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h5 class="alert-success p-3">EPC REQUISITION DETAILS</h5>
        <div class="list_icon text-right mb-2">
          <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
       </div>
      </div> -->
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h5 class="alert-success p-3 text-center"><b>EPC REQUISITION DETAILS</b>
          <span class="pull-right list_icon">
            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-2x fa-duotone fa-square-left"></i></a>
          </span>
            
        </h5>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend><h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5></legend>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">              
          <div class="form-group">
            <label for="pono">Req No: </label>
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
            <label for="pname">Project: </label>
            <?php echo $prj_nm;?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="spname">Sub Project: </label>
            <?php echo $sub_prjnm; ?>
          </div>
        </div>            
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">              
          <div class="form-group">
          <label for="bm_type">BMS Type: </label>
          <?php echo $req_type_view; ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">              
          <div class="form-group">
          <label for="sub_work">Sub Work / Billing Milestone: </label>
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
            <label for="billing">Billing Address: </label>
            <?php 
            $bil_adrs = "SELECT z.`sname` FROM `prj_requisition` x, `pur_address` y, `prj_state` z WHERE x.`unique_id` = '$unq' AND x.`billing_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1' ";
            $bil_adrs1 = mysqli_query($con,$bil_adrs); 
            $ftch_bil_adrs = mysqli_fetch_object($bil_adrs1);
            echo $ftch_bil_adrs->sname;
            ?>
          </div>
        </div>           
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="billing">Billing Details: </label>
            <?php echo $billing_address; ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="shipping">Shipping Adress: </label>
            <?php 
            $sip_adr = "SELECT z.`sname` FROM `prj_requisition` x, `pur_address` y, `prj_state` z WHERE x.`unique_id` = '$unq' AND x.`shipping_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1'  ";
            $sip_adr1 = mysqli_query($con,$sip_adr); 
            $ftch_sip_adr = mysqli_fetch_object($sip_adr1);
            echo $ftch_sip_adr->sname;
            ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="shipping">Shipping Details: </label>
            <?php echo $shipping_address; ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="contact_prsn">Contact Person: </label>
            <?php echo $contact_prsn; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="contact_no">Contact No: </label>
            <?php echo $contact_no; ?>
          </div>
        </div>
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
              <th>Total BOM Qty</th>
              <th>Total Req Qty</th>
              <th>Total Pend Qty</th>
            </tr>
          </thead>
          <?php   
          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*,z.sub_bms,b.fullname, c.material_name as mname,SUM(y.final_qty) as fnl, SUM(y.total_amnt) as tlamt, SUM(y.total_gst) as tlgst, SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.id= $id AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1' GROUP BY(mname)");
          $i = 1;
          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { 
            ?>
            <tbody>
              <tr id="show_sitelist<?php echo $i; ?>">
                <td><?php echo $i; ?></td>
                <td><?php echo $fetchm->mname; ?></td>
                <td><?php echo $fetchm->uom; ?></td>
                <td><?php echo $fetchm->specs; ?></td>
                <td><?php echo $fetchm->fnl." ".$fetchm->uom; ?></td>
                <td><?php echo $fetchm->unit_price; ?></td>
                <td><?php echo $fetchm->tlamt; ?></td>
                <td><?php echo $fetchm->gst. " %"; ?></td>
                <td><?php echo $fetchm->tlgst; ?></td>
                <td id="vlu"><?php echo $fetchm->tlvlu;?></td>
                <td><?php echo $fetchm->total_bom_qty; ?></td>
                <td><?php echo $fetchm->total_req_qty; ?></td>
                <td><?php echo $fetchm->total_pend_qty; ?></td>
              </tr>
              <tr id="showsitedetail<?php echo $i; ?>">
                <td colspan="13">
                  <table class="table table-bordered table-hover">
                    <thead >
                      <tr class="bg-info">
                        <th>Block Name</th>
                        <th>GP Name</th>
                        <th>Village Name</th>
                        <th>Habitat Name</th>
                        <th>Qty</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      //$i=1;
                      $sql_habit=mysqli_query($con,"SELECT DISTINCT y.*, x.`project_name`, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename`,SUM(rx.req_qty) as matqty FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c,prj_requisition_habitat_qty rx WHERE x.`id` = '$fetchm->project_name' AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' AND  rx.`habitatname`=y.`habitatname` and rx.`unique_id`='$fetchm->unique_id' GROUP BY y.`habitatname`  ");
                      while($ftch1 = mysqli_fetch_object($sql_habit)){
                        ?>
                        <tr>
                          <td><?php echo $ftch1->blockname; ?></td>
                          <td><?php echo $ftch1->gpname; ?></td>
                          <td><?php echo $ftch1->villagename; ?></td>
                          <td><?php echo $ftch1->habitatname; ?></td>
                          <td><?php echo $ftch1->matqty;?></td>
                        </tr>
                        <?php 
                      } ?>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
            <script>
              // This Script is Dynamic Hide/Show for "Message Box" Table.
              $(document).ready(function(){
                $("#showsitedetail<?php echo $i; ?>").hide();
                $("#show_sitelist<?php echo $i; ?>").click(function(){
                  $("#showsitedetail<?php echo $i; ?>").toggle();
                });
              });
            </script>
            <?php
            $i++; 
          } 
          ?>
          <tr>
            <td><b>Total</b></td>
            <td colspan="8"></td>
            <td><b>
              <?php
                $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c WHERE x.id= $id AND x.unique_id = y.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1'");
                $fct = mysqli_fetch_object($sql_fetchm);
                echo round($fct->tlvlu, 2);
              ?>
              </b>
            </td>
            <td colspan="3"></td>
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
    $menulink_url = "project/panel/Requisition/epc_reqlist_aproval.php";
    $menuid = getMenuById($con,$menulink_url);// provide menu id 
    //echo $project_id;
    $approver =  checkbutton($con, $menuid, $stage_no, $approve, $project_id, $fetch->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);

    $approvers_array = explode(",", $approver);
    //print_r($approvers_array);
    $cntapprvrs = count($approvers_array);
    //if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
    if ($approve != '4' && in_array($sessionid, $approvers_array)) {
      ?>
      <!----approval start---->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                <div class="nav nav-pills">
                  <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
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
                      <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('approval_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>','<?php echo $unq ;?>')">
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
                      <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-danger mr-2 mt-4" onclick="actionbtn_forReject('reject_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>','<?php echo $unq ;?>')">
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
                      <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-warning mr-2 mt-4" onclick="actionbtn_forHold('hold_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>','<?php echo $unq ;?>')">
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
      if ($approve == '4' && $approve != '6' && in_array($sessionid, $approvers_array)){
        ?>
        <!----approval start---->
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
              <div class="panel-heading clearfix p-1 bg-dark">
                <div class="pull-left">
                  <div class="nav nav-pills">
                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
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
                        <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('approval_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>','<?php echo $unq ;?>')">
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
                        <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-danger mr-2 mt-4" onclick="actionbtn_forReject('reject_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $approve;?>','<?php echo $menuid;?>','<?php echo $placed_by ;?>','<?php echo $unq ;?>')">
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
    <?php 
    if($project_type=='EPC'){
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
                    //$resultapp = mysqli_query($con,"SELECT * from prj_req_aprrove where prjm_id='$id' AND stats_cols_cnls_all='0' ");
                    $resultapp = mysqli_query($con,"SELECT * from `prj_req_aprrove` WHERE  prjm_id='$id' ORDER BY id DESC");
                    $a=0;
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
  </div>
  <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
  //-- APPROVE  
  function actionbtn_function(action,main_id,stage_no,apvl_status,menuid,creator,unique_id ){
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menuid+','+creator);
    if(action =='approval_btn'){
      var apvl_msg = $("#apvl_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var sub_prjnm = '<?php echo $sub_prjnm;?>';
      var project_id = '<?php echo $project_id;?>';
      if(apvl_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#apvl_msg').css("border","1px solid #ec1313");
        $('#apvl_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'requisition_ajax/requisiton_epc_approvalajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,apvl_status:apvl_status,menuid:menuid,creator:creator,unique_id:unique_id,apvl_msg:apvl_msg,prj_nm:prj_nm,sub_prjnm:sub_prjnm,project_id:project_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if (responese == 1) {
              swal({
                title: 'Requisition Details!',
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
                    echo 'window.location.href="epc_reqlist_aproval.php";';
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
  function actionbtn_forReject(action,main_id,stage_no,apvl_status,menuid,creator,unique_id ){
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menuid+','+creator);
    if(action =='reject_btn'){
      var cancel_msg = $("#cancel_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var sub_prjnm = '<?php echo $sub_prjnm;?>';
      var project_id = '<?php echo $project_id;?>';
      if(cancel_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#cancel_msg').css("border","1px solid #ec1313");
        $('#cancel_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'requisition_ajax/requisiton_epc_approvalajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,apvl_status:apvl_status,menuid:menuid,creator:creator,unique_id:unique_id,cancel_msg:cancel_msg,prj_nm:prj_nm,sub_prjnm:sub_prjnm,project_id:project_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if(responese==1){
              swal({
                title: 'Requisition Details!',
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
                    echo 'window.location.href="epc_reqlist_aproval.php";';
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
  function actionbtn_forHold(action,main_id,stage_no,apvl_status,menuid,creator,unique_id ){
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menuid+','+creator);
    if(action =='hold_btn'){
      var hold_msg = $("#hold_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var sub_prjnm = '<?php echo $sub_prjnm;?>';
      var project_id = '<?php echo $project_id;?>';
      if(hold_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#hold_msg').css("border","1px solid #ec1313");
        $('#hold_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'requisition_ajax/requisiton_epc_approvalajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,apvl_status:apvl_status,menuid:menuid,creator:creator,unique_id:unique_id,hold_msg:hold_msg,prj_nm:prj_nm,sub_prjnm:sub_prjnm,project_id:project_id },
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
                    echo 'window.location.href="epc_reqlist_aproval.php";';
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
