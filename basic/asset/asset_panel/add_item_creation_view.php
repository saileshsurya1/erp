<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../new_header.php' ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'asset/asset_panel/asset_listing.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`=".$id );
$fetch = mysqli_fetch_object($sql);
$status = $fetch->status;
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Item Creation View
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
           </div>
           <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Item Type:</label>
                             <?php echo $fetch->consumable; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Item Name:</label>
                              <?php echo $fetch->name; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">UOM:</label>
                             <?php echo $fetch->UOM; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">HSN Code:</label>
                             <?php echo $fetch->hsn; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Under Sub Type:</label>
                           <?php  
                           $sub=$fetch->sub_type;
                           $empdetailsm = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE id='$sub'");
                             $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->subtypenm;
                           ?>                   
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Description:</label>
                        <?php echo $fetch->description ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >User Type:</label>
                            <?php echo $fetch->asset_type ; ?>
                           </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="message" >Message:</label>
                            <?php echo $fetch->reason ; ?>
                           </div>
                        </div>
                        <?php
                         if (isset($_GET['id'])) {
                           if ($fetch->asset_type == 'Admin') {
                         ?>
                         <!-- <div id="load_code"> -->
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="asetcode">Asset Code</label>
                            <?php 
                                echo "$fetch->asset_code";
                            ?>
                        </div>
                    </div>
                <?php
                  } } else {
                  ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="show_cde">
                  <div class="form-group">
                    <label for="asetcode">Asset Code</label>
                    <?php 
                      if (isset($_GET['id'])) {
                        echo $fetch->asset_code;
                      }
                    ?>
                  </div>
                </div>
                <?php } ?>
                  
                <?php
                  $asset_code_list = array();
                  $asset_code = mysqli_query($con, "SELECT `asset_code` FROM `aset_item_creation` WHERE `status` = '1' AND `asset_type` = 'Admin'");
                  if (mysqli_num_rows($asset_code) > 0) {
                    while ($fetch_code = mysqli_fetch_object($asset_code)) {
                      $asset_code_list[] = $fetch_code->asset_code;
                    }
                  }
                  if (isset($_GET['id'])) {
                    $got_id = $_GET['id'];
                    $fetch_id = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`");
                  
                    if (mysqli_num_rows($fetch_id) > 0) {
                    ?>
                    <div class="col-lg-10" style="border-style: double; padding: 5px;">
                      <div class="form-row">
                        <div class="col col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="category">Category:</label>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="subcategory">Sub-Category</label>
                            </div>
                      </div>
                    </div>
                    <?php
                      $d = 100;
                      $count_total = mysqli_num_rows($fetch_id);
                      while ($fetch_category = mysqli_fetch_object($fetch_id)) {
                      ?>
                      <div class="col-lg-12 col-md-12">
                        <div class="col-lg-3 col-md-3 col-sm-6 p-0">
                          <?php echo $fetch_category->category; ?>
                          <input type="hidden" name="hidden_category[]" id="hidden_category[]" class="form-control" value="<?php echo $fetch_category->id; ?>">
                      ` </div>
                        <?php
                          if ($fetch_category->sub_category != '') {
                            $sub_cat_name = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' AND `category` = '$fetch_category->category'");
                            $c = 1;
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 p-0">
                          <?php 
                            while ($subcat = mysqli_fetch_object($sub_cat_name)) {
                            echo $subcat->sub_category; 
                          ?>
                          <input type="hidden" class="form-control" name="hidden_subcategory<?php echo $d; ?>[]" id="hidden_subcategory" value="<?php echo $subcat->id; ?>"><br>
                          <?php
                            $c++;
                          }
                          ?>
                        </div>
                        <?php } else { ?>
                        <div class="col-lg-4" id="showsubcategory<?php echo $d; ?>">
                          <input type="text" class="form-control" name="subcategory<?php echo $d; ?>[]" id="subcategory" placeholder="Enter subcatergory name">
                        </div>
                        <?php
                        }
                        $d++;
                        ?>
                      </div>
                      <?php 
                      }
                      ?>
                      </div>
                    <div id="categorycon" class="categorycon"></div>
                    <?php
                    } 
                  } 
                  ?>
           
       <!-----------------Collapsible Panel: ------------->
                    
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Approver Action Message:</h5>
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
                                                      <th>Action By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                      <th>IP Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_dtls WHERE aset_id = '$id' ORDER BY id DESC;");
                                                    
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->app_status == 0){ echo " Raiser";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php

                                                             // $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                             // $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                             // echo $empdtlsm->fullname;

                                                            $empdtlsm = getemployeedetails($con,$fatch->approved_by);
                                                            echo $empdtlsm;

                                                          ?>   
                                                      </td>
                                                      <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
                                                         </td>
                                                      <td><?php echo $fatch->message;?></td>
                                                      <td><?php echo $fatch->ip_addrs;?></td>
                                                   </tr>
                                                   <?php $i++; } ?>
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
<!--------------------------------------- /Collapsible Panel: ------------------------------->
              </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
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