<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
  
  require_once('../../new_header.php');
  //For get Emp name

function getEmpName($con,$empid)

{

  $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid' and `status`='1' ");

    $fthst = mysqli_fetch_object($splyqr);

  return $fthst->fullname;

}
?>
<?php
  $id=$_GET['p_id'];
  echo "SELECT y.*, b.`fullname` as placeby, c.pname, z.`spname`, o.`id` as o_id, o.`organisation`, f.`fullname`, g.`unit_name` FROM  `order_requirement_stock` y, `mstr_emp` b, `prj_project` c, `prj_subproject` z, `prj_organisation` o, `mstr_emp` f, `module_bsns_unit` g WHERE y.`Unit_Name` = c.`id` AND y.`Plant_Name`=z.`id` AND y.`Organization`=o.`id` AND y.`Approve_status` = 'APPROVE' AND y.`userID` = b.`id` AND y.`contact_psrn` = f.`id` AND y.`BU_Name` = g.`id` AND y.`id` = '$id' ";
  $sql_fetch = mysqli_query($con,"SELECT y.*, b.`fullname` as placeby, c.pname, z.`spname`, o.`id` as o_id, o.`organisation`, f.`fullname`, g.`unit_name` FROM  `order_requirement_stock` y, `mstr_emp` b, `prj_project` c, `prj_subproject` z, `prj_organisation` o, `mstr_emp` f, `module_bsns_unit` g WHERE y.`Unit_Name` = c.`id` AND y.`Plant_Name`=z.`id` AND y.`Organization`=o.`id` AND y.`Approve_status` = 'APPROVE' AND y.`userID` = b.`id` AND y.`contact_psrn` = f.`id` AND y.`BU_Name` = g.`id` AND y.`id` = '$id' ");
  $fetch = mysqli_fetch_object($sql_fetch);
  $reqno = $fetch->Stock_Order_No;
  $req_date = date('d-m-Y', strtotime($fetch->created_at));
  
  $sub_prjnm = $fetch->spname;
  $org = $fetch->organisation;
  $billing_address = $fetch->billing_details;
  $shipping_address = $fetch->shiping_details;
  $contact_prsn = $fetch->fullname;
  $contact_no = $fetch->phone;
  $contact_addrs = $fetch->delivery_address;
  //- project name 
  
    $prj_nm = $fetch->pname; 

  



                                        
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
          <h5 class="alert-success p-3 text-center">REQUISITION DETAILS
          <span class="pull-right">
            <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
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
              <label for="reqno">PR No: </label>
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
              <label for="sub_bms">Organisation: </label>
              <?php echo $org; ?>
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
              <label for="Site_Name"><b>Business Unit: </b></label>
              <?php 
              echo $fetch->unit_name;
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
                  <th>HSN</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Total Amount</th>
                  
                  <th>Total GST</th>
                  <th>Total Value</th>
                  
                </tr>
              </thead>
              <?php
              $sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name, SUM(x.Total_QTY) as fnl, SUM(x.Amount) as tlamt, SUM(x.GST_Value) as tlgst, SUM(x.Sub_Total) as tlvlu FROM `order_requirement_product_details` x, `prj_material` y, `materialmanagement_add_material` z WHERE x.`Stock_id` ='$id' AND x.`Material_Name` = z.`id` AND y.`id` = z.`Material_Name`  GROUP BY(x.Material_Name) ");
              $i = 1;
              // $fetchs = mysqli_fetch_object($sql_fetchs);
              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
                ?>
                <tbody>
                  <tr id="show_sitelist<?php echo $i; ?>">
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetchs->material_name; ?></td>
                    <td><?php echo $fetchs->UOM_Second; ?></td>
                    <td><?php echo $fetchs->HSN_Code_Second; ?></td>
                    <td><?php echo $fetchs->fnl; ?></td>
                    <td><?php echo $fetchs->Rate; ?></td>
                    <td><?php echo $fetchs->tlamt; ?></td>
                    
                    <td><?php echo round($fetchs->tlgst, 2); ?></td>
                    <td><?php echo $fetchs->tlvlu; ?></td>
                    
                  </tr>
                  
                </tbody>
                
                <?php
                $i++; 
              } 
              ?>
              <tr>
                <td><b>TOTAL</b></td>
                <td colspan="7"></td>
                <td><b>
                  <?php
                  $sql_fetchs = mysqli_query($con,"SELECT SUM(x.Sub_Total) as tlvlu FROM `order_requirement_product_details` x WHERE x.`Stock_id` ='$id' ");
                  $tftch = mysqli_fetch_object($sql_fetchs);
                  echo round($tftch->tlvlu, 2);
                 ?></b>
                </td>
                
              </tr>
            </table>
          </div>
        </div>
      </div>
      <!--Requisition Material Details end--->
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
                        <th>Role</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>IP Address</th>
                        <th>Device ID</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $resultapp = mysqli_query($con,"SELECT * from order_requirement_stock__approve where Order_Requirement_Stock_id='$id' ORDER BY id DESC");
                      $a=0;
                      if($resultapp->num_rows > 0){
                        while($ftchappv = mysqli_fetch_object($resultapp)){
                          $a++;
                          
                          ?>
                          <tr>
                            <td><?php echo $a; ?></td>
                            <td><b><i><?php echo $ftchappv->action; ?></i></b></td>
                            <td><?php echo getEmpName($con,$ftchappv->userID);?></td>
                            <td><b><i><?php echo $ftchappv->role; ?></i></b></td>
                            <td><?php echo date('d/m/Y h:i A', strtotime($ftchappv->created_at)); ?></td>
                            <td><?php echo $ftchappv->comment_text;?></td>
                            <td><?php echo $ftchappv->ip_address;?></td>
                            <td><?php echo $ftchappv->device_name;?></td>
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
<?php require_once('../../new_footer.php'); ?>


