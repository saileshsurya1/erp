<?php 
  require_once('../../../auth.php');
  require_once('../../../config.php'); 
  require_once('function.php');
  require_once('../../../new_header.php');
?>
<?php
  $id=$_GET['id'];
  $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,b.`sub_bms`, c.`fullname` FROM `prj_requisition` x , `prj_project` y, `prj_subproject` z, `prj_sub_bms` b, `mstr_emp` c WHERE x.id = $id AND x.sp_id = z.id AND x.sub_work = b.id AND x.req_person = c.id AND x.status='1' ");
  $fetch = mysqli_fetch_object($sql_fetch);
  $reqno = $fetch->reqno;
  $req_date = date('d-m-Y', strtotime($fetch->req_date));
  $project_type = $fetch->project_type;
  $sub_prjnm = $fetch->spname;
  $sub_bms = $fetch->sub_bms;
  $billing_address = $fetch->billing_address;
  $shipping_address = $fetch->shipping_address;
  $contact_prsn = $fetch->fullname;
  $contact_no = $fetch->req_phone;
  $contact_addrs = $fetch->req_address;
  //- project name 
  if($project_type == 'EPC'){
    $prj = mysqli_query($con,"SELECT y.pname FROM prj_order x, prj_project y WHERE x.id = '$fetch->project_name' AND x.`project_name` = y.id ");
    $ftpr = $prj->fetch_object();
    $prj_nm = $ftpr->pname; 
  }else{
    $prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id = '$fetch->project_name' ");
    $ftpr = mysqli_fetch_object($prj);
    $prj_nm = $ftpr->pname; 

  }



                                        
?>  
  <title>Requisition Details: Suryam Group</title>
  <style>
    #disp th{
      text-align: center;
    }
  </style>
  <div id="page-wrapper">
    <section class="top-sec" id="pageContent">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h5 class="alert-success p-3">REQUISITION DETAILS</h5>
          <div class="list_icon text-right mb-2">
            <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
         </div>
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
              <label for="billing_address">Billing Address: </label>
              <?php echo $billing_address; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="shipping_address">Shipping Adress: </label>
              <?php echo $shipping_address; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="contact_addrs">Contact Address: </label>
              <?php echo $contact_addrs; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Site_Name"><b>Site Name: </b></label>
              <?php 
              $site_nm = mysqli_query($con,"SELECT y.`site_name` FROM `prj_requisition` x, `prj_requisition_sites` y WHERE x.`id` = $id AND x.`unique_id` = y.`unique_id` group by y.`site_name`  ");
              $ko = 1;
              while($ftch_sitenm = mysqli_fetch_object($site_nm)){
                echo $ko.") " . $ftch_sitenm->site_name;echo "<br>";
                $ko++;
              }
              ?>
            </div>
          </div>
        </div>
      </div>
      <!--Requisition Material Details:--->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <legend><h5><b style="color: #148c98; margin-left: 20px;">Requisition Material Details:-</b></h5></legend>
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr id="disp" class="bg-info">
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
              $sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name,y.`uom` as muom, SUM(x.final_qty) as fnl, SUM(x.total_amnt) as tlamt, SUM(x.total_gst) as tlgst, SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$fetch->unique_id' AND x.`material_name` = y.`id` AND x.`status`='1' GROUP BY(x.material_name) ");
              $i = 1;
              // $fetchs = mysqli_fetch_object($sql_fetchs);
              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
                ?>
                <tbody>
                  <tr id="show_sitelist<?php echo $i; ?>">
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetchs->material_name; ?></td>
                    <td><?php echo $fetchs->muom; ?></td>
                    <td><?php echo $fetchs->specs; ?></td>
                    <td><?php echo $fetchs->fnl ." " .$fetchs->uom; ?></td>
                    <td><?php echo $fetchs->unit_price; ?></td>
                    <td><?php echo $fetchs->tlamt; ?></td>
                    <td><?php echo $fetchs->gst." %"; ?></td>
                    <td><?php echo round($fetchs->tlgst, 2); ?></td>
                    <td><?php echo $fetchs->tlvlu; ?></td>
                    <td><?php echo $fetchs->total_bom_qty; ?></td>
                    <td><?php echo $fetchs->total_req_qty; ?></td>
                    <td><?php echo $fetchs->total_pend_qty; ?></td>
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
                          $sql_habit=mysqli_query($con,"SELECT DISTINCT y.*, x.`project_name`, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename`,SUM(rx.req_qty) as matqty FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c,prj_requisition_habitat_qty rx WHERE x.`id` = '$fetch->project_name' AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' AND  rx.`habitatname`=y.`habitatname` and rx.`unique_id`='$fetchs->unique_id' GROUP BY y.`habitatname`  ");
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
                          } 
                          ?>
                        </tbody>
                      </table>
                    </td>
                  </tr>
                </tbody>
                <script>
                  // This Script is Dynamic Hide/Show for "Message Box" Table.
                  $(document).ready(function(){
                    $("#showsitedetail<?php echo $i; ?>").hide();
                    /*$("#show_sitelist<?php echo $i; ?>").click(function(){
                      $("#showsitedetail<?php echo $i; ?>").toggle();
                    });*/
                  });
                </script>
                <?php
                $i++; 
              } 
              ?>
              <tr>
                <td><b>TOTAL</b></td>
                <td colspan="8"></td>
                <td><b>
                  <?php
                  $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$fetch->unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");
                  $tftch = mysqli_fetch_object($sql_fetchs);
                  echo round($tftch->tlvlu, 2);
                 ?></b>
                </td>
                <td colspan="3"></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
      <!--Requisition Material Details end--->
      <!--action history start--->
      <?php 
      //if($project_type=='EPC'){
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
                        <th>Message</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $resultapp = mysqli_query($con,"SELECT * from prj_req_aprrove where prjm_id='$id' ORDER BY id DESC");
                      $a=0;
                      if($resultapp->num_rows > 0){
                        while($ftchappv = mysqli_fetch_object($resultapp)){
                          $a++;
                          if($ftchappv->status==0){
                            $status_details = $ftchappv->dtlmsg;
                          }else{
                            $status_details = $ftchappv->approve_status;
                          } 
                          ?>
                          <tr>
                            <td><?php echo $a; ?></td>
                            <td><b><i><?php echo $status_details; ?></i></b></td>
                            <td><?php echo getEmpName($con,$ftchappv->approve_by);?></td>
                            <td><?php echo date('d-m-Y h:i:sa', strtotime($ftchappv->approve_date)); ?></td>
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
                          if($ftchappv1->approve == '2')$apvl_his_staus = "<b style='color:orange;'>Reject</b>";
                          ?>
                          <tr>
                            <td><?php echo $a;?></td>
                            <td><?php echo $apvl_his_staus;?></td>
                            <td><?php echo $ftchappv1->fullname;?></td>
                            <td><?php echo $ftchappv1->approval_date;?></td>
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
        <?php
      //}
      ?>
      <!--action history end --->
    </section>
  </div>
  <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>


