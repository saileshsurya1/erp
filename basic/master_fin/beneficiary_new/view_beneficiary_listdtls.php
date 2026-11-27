<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
  require_once('../../new_header.php');
?>
<title>View Beneficiary Details: Suryam Group</title>
<?php
  $history="-1";
?>
<?php
  $id=$_GET['id'];
  $sessionid = $_SESSION['ERP_SESS_ID']; 
  $fst_stgapl_admin = array("43"); 
  // Financial Dept 1st state Approval IDs  //43=samarendra sangram sir 
  $scnd_stgapl_admin = array("1","42"); 
  // Financial Dept 2nd stage Approval IDs 1= KK Sir, 42=babita maam

  $query = mysqli_query($con,"SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x 
    LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id 
    LEFT JOIN `mstr_emp` z ON x.created_by=z.id 
    WHERE x.entry_stats='1' AND x.`id`='$id' ");
  $fetch = $query->fetch_object();
  $main_id = $fetch->id;
  $bnkdtls_attch = $fetch->bnkdtls_attch;
  $bhimscrnshot_attch = $fetch->bhimscrnshot_attch;
  $subtypenm = $fetch->subtypenm;
  $subtype_id = $fetch->subtype;
  $beneficiary_nmid = $fetch->beneficiary_nm;
  //== benificiary name
  $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype_id'");
  $res = mysqli_fetch_object($sql);
  $lnkwith=$res->lnkwith;
  $col_nm=$res->col_nm;
  $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
  $fthbnficiary = mysqli_fetch_object($gtbnficiary);
  $benificiary_name = $fthbnficiary->$col_nm;
  
  $account_type = $fetch->accunt_type;
  $account_no = $fetch->account_no;
  $banknm = $fetch->banknm;
  $branchnam = $fetch->branchnam;
  if($fetch->accunt_type == 'Domestic')$code = $fetch->domtic_ifsc;
  if($fetch->accunt_type == 'International')$code =$fetch->swift_code;
  if($fetch->accunt_type == 'Domestic')$code_name = "IFSC Code";
  if($fetch->accunt_type == 'International')$code_name = "SWIFT Code";

  $raised_by = $fetch->fullname;
  $created_by = $fetch->created_by;
  $apvl_status = $fetch->apvl_status;
  $reqmsg = $fetch->reqmsg;
  $status = $fetch->status;
  $primry_ac_stus = $fetch->primry_ac_stus;
  //= status with account 
  if($status=='0')$stat= "<span style='color:red'>Inactive</span>";
  if($status=='1')$stat= "<span style='color:green'>Active</span>";

  if($primry_ac_stus == '1' && $status=='1')$primry_acunt ="<b style='color:blue'> - Primary Account</b>"; 
  $status_withaccount = $stat.''.$primry_acunt;
?>

  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success p-3">View Beneficiary Details
          <span class="float-right list_icon mt-1">
          <a href="#" onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend><h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5></legend>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Bank Details: </label>
            <a data-toggle="modal" data-target="#bnkExampleModal"> <?php echo $bnkdtls_attch;?> </a>
          </div>
        </div>
        <!-- Modal start for bank -->
        <div class="modal fade" id="bnkExampleModal" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title"><b style="text-align: center;">Bank Attachment</b></h5>
              </div>
              <div class="modal-body">
                <div class="text-center imgDiv">
                  <img src="<?php echo 'images/bnkdtls_attch/'.$bnkdtls_attch; ?>" class="rounded mx-auto d-block" height="220" width="220">
                </div>
              </div>
              <div class="modal-footer">
                <a href="download_beneficry_img.php?id=<?php echo $main_id;?>&&download_fil_id=images/bnkdtls_attch/<?php echo $bnkdtls_attch;?>">
                <span class="btn btn-primary">Download</span></a>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal end-->
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Bhim Screenshot: </label>
            <a data-toggle="modal" data-target="#bhimExampleModal"> <?php echo $bhimscrnshot_attch;?> </a>
          </div>
        </div> 
        <!-- Modal start bhimscreenshot-->
        <div class="modal fade" id="bhimExampleModal" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title"><b style="text-align: center;">Bhim Screenshot Attachment</b></h5>
              </div>
              <div class="modal-body">
                <div class="text-center imgDiv">
                  <img src="<?php echo 'images/bhimscreenshot_attch/'.$bhimscrnshot_attch; ?>" class="rounded mx-auto d-block" height="220" width="220">
                </div>
              </div>
              <div class="modal-footer">
                <a href="download_beneficry_img.php?id=<?php echo $main_id;?>&&download_fil_id=images/bhimscreenshot_attch/<?php echo $bhimscrnshot_attch;?>">
                <span class="btn btn-primary">Download</span></a>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal end--> 
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>SubType: </label>
            <?php echo $subtypenm; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Beneficiary : </label>
            <?php echo $benificiary_name; ?>
          </div>
        </div>  
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Account Type: </label>
            <?php echo $account_type; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Account Number : </label>
            <?php echo $account_no; ?>
          </div>
        </div>  
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Bank Name: </label>
            <?php echo $banknm; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Branch Name : </label>
            <?php echo $branchnam; ?>
          </div>
        </div>  
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label><?php echo $code_name;?>: </label>
            <?php echo $code; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Status : </label>
            <?php echo $status_withaccount; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Raised By : </label>
            <?php echo $raised_by; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Message/Remarks : </label>
            <?php echo $reqmsg; ?>
          </div>
        </div> 
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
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
                    <th>IP Address</th>
                    <th>Message</th>
                    <th>Attachment</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from fin_beneficiary_accunt_apvl x LEFT JOIN mstr_emp y ON x.`aprvl_id`=y.`id` 
                    WHERE x.`benficary_acunt_id`='$main_id' ORDER BY x.id DESC");
                  $i = 0;
                  while ($row = $sqlquery->fetch_object()) {
                    $i++;
                    $message = $row->msg;
                    $ip_address = $row->ip_address;
                    $hisry_id = $row->id;
                    $histry_img = $row->apvl_attch;
                    if($row->created_at !='0000-00-00 00:00:00')$created_at = $row->created_at;
                    else $created_at = $row->updated_on;
                    $aprvl_by =  $row->fullname;
                   
                    if($row->act_status ==0)$remarks = 'Raised';
                    else if($row->act_status ==7)$remarks = 'Updated';
                    else{
                      if($row->remarks!='')$remarks = $row->remarks;
                      else $remarks = '';
                    }
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><b><i><?php echo $remarks; ?></i></b></td>
                      <td><?php echo $aprvl_by;?></td>
                      <td><?php echo $created_at; ?></td>
                      <td><?php echo $ip_address;?></td>
                      <td><?php echo $message; ?></td>
                      <td>
                        <?php 
                        if($histry_img!='')
                        { 
                          ?>
                          <a data-toggle="modal" data-target="#fstapvlExampleModal<?php echo $hisry_id;?>"> <?php echo $histry_img;?> </a>
                          <?php 
                        }
                        ?>
                        <!-- Modal start Approval-->
                        <div class="modal fade" id="fstapvlExampleModal<?php echo $hisry_id;?>" tabindex="-1" role="dialog">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                                <h5 class="modal-title"><b style="text-align: center;">Approval Attachment</b></h5>
                              </div>
                              <div class="modal-body">
                                <div class="text-center imgDiv">
                                  <img src="<?php echo 'images/approval_attch/'.$histry_img; ?>" class="rounded mx-auto d-block" height="220" width="220">
                                </div>
                              </div>
                              <div class="modal-footer">
                                <a href="download_beneficry_img.php?id=<?php echo $hisry_id;?>&&download_fil_id=images/approval_attch/<?php echo $histry_img;?>">
                                <span class="btn btn-primary">Download</span></a>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Modal end-->
                      </td>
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
      <!--Primary account approval  -->
    <?php                
      $sqlquery = mysqli_query($con, "SELECT x.*,y.`fullname` from beneficiary_primary_history x LEFT JOIN mstr_emp y ON x.`created_by`=y.`id` WHERE x.`bene_id`='$main_id' ORDER BY x.id DESC");
      if(mysqli_num_rows($sqlquery)>0){
    ?>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="panel panel-default">
        <div class="panel-heading bg-dark">
          <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Primary Account Setup Trail:</h5>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body scrollable-msg">
          <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
              <thead>
                <tr class="bg-success">
                  <th style="width: 73px;">Sl.NO</th>
                  <th>Setup By</th>
                  <th>Date</th>
                  <th>Remark</th>
                  <th>IP Address</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 0;
                while ($row = $sqlquery->fetch_object()) {
                  $i++;
                ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><b><?php echo $row->fullname; ?></b></td>
                    <td><?php echo date("d-m-Y H:i:s", strtotime($row->created_at)); ?></td>
                    <td><b><?php echo $row->remark; ?></b></td>
                    <td><?php echo $row->ipaddress; ?></td>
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
    <?php } ?>
    <!-- End  -->
    </div>
  </div>
  <!-- /#page-wrapper -->
  <?php require_once('../../new_footer.php'); ?>
  <script type="text/javascript">
    $(document).ready(function(){
      ezoom.onInit($('.imgDiv img'), {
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
   
