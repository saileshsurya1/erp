<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

            
<?php 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $empId = array('43'); //sangram
  $empId1 = array('584'); //prabodh
  $i=1;
  if(in_array($session_id, $empId))
  {
    $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
     
  }

  if(in_array($session_id, $empId1))
  {
    $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
  }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
  		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo work_cap_pending($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">

              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr> 
                        <th>Sl. No.</th>
                        <th>Organisation</th>
                        <th>Loan Type</th>
                        <th>Inst Type</th>
                        <th>Inst Name</th>
                        <th>Sanction ID</th>
                        <th>Loan AC No.</th>
                        <th>Loan Sub Type</th>
                        <th>Sanctioned Amt.</th>
                        <th>Utilized Limit</th>
                        <th>Rate of Int</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th>Status Details</th>
                        <th>Details</th>
                      </tr> 
                    </thead>
                    <tbody>
                      <?php
                      while($fetch=mysqli_fetch_object($result))
                      {
                
                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td>
                          <?php
                            $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                            $fthorg = mysqli_fetch_object($getorg);
                            echo $fthorg->organisation;
                          ?>
                        </td>
                        <td><?php echo $fetch->loantype; ?></td>
                        <td><?php echo $fetch->intitnfrom_typ; ?></td>
                        <td><?php echo $fetch->bnkname;?></td>
                        <td>
                          <?php
                            $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$fetch->sanctnid'");
                            $ftch_sanc = mysqli_fetch_object($getsanc); 
                              echo $ftch_sanc->sanc_id;  
                           ?>
                        </td>
                        <td><?php echo $fetch->bnkaccno; ?></td>
                        <td><?php echo $fetch->loansub_typ; ?></td>
                        <td><?php echo $fetch->lmt_amt; ?></td>
                        <td>
                          <?php 
                            //echo $fetch->lmt_amt; 
                            // Calculating utilized amount
                            $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "'");
                            $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                            $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                            if ($get_bank_id->num_rows > 0) {
                                $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* FROM `fin_payment_entry` AS P_Entry LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id` LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                                $curr_amt = 0;
                                $open_bal = $ftch_bank_id->accamount;

                                while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                                    if ($res_running_bal->transac_type == "Credit") {
                                        $curr_amt = $open_bal + $res_running_bal->transac_amt;
                                        $open_bal = $curr_amt;
                                    } else {
                                        $curr_amt = $open_bal - $res_running_bal->transac_amt;
                                        $open_bal = $curr_amt;
                                    }
                                }

                                $utilized_limit = number_format(abs($curr_amt), 2);
                            }
                             echo $utilized_limit; 
                          ?>
                        </td>
                        <td><?php echo $fetch->rtofintrst; ?></td>
                        <td>
                          <?php
                            $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                            $ftch_crtby = mysqli_fetch_object($getcretby);
                            echo $ftch_crtby->fullname;
                          ?>
                        </td>
                        <td>
                          <?php if($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0)
                        {
                          echo "<b style=color:#FF8C00;> Waiting For Approval </b>";
                        } 
                        elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) 
                        {
                          echo "<b style=color:#DAA520;> First Stage(Approve)</b>";
                        }
                        elseif($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0)
                        {
                        echo "<b style=color:#2D7A68;>First Stage(Recheck)</b>";
                        }
                        elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0)
                        {
                          echo "<b style=color:red;>First Stage(Cancel)</b>";
                        }
                        elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) 
                        {
                          echo "<b style=color:blue;>Live</b>";
                        }
                        elseif($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2)
                        {
                          echo "<b style=color:#2D7A68;> Second Stage(Recheck)</b>";
                        }
                        elseif($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3)
                        {
                          echo "<b style=color:red;> Second Stage(Cancel)</b>";
                        }
                        ?>
                        </td>
                        <td>
                          <?php if($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0)
                            {
                              echo "<b style=color:#FF8C00;> Pending With Samarendra Sangram Singh </b>";
                            } 
                            elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) 
                            {
                              echo "<b style=color:#DAA520;> Pending With Prabodha Kumar Dash </b>";
                            }
                            elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) 
                            {
                              echo "<b style=color:blue;>Approved By Prabodha Kumar Dash</b>";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                          $today_date= date("Y-m-d");
                          $do_disable = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='".$ftch_sanc->sanc_id."' ORDER BY id DESC LIMIT 1");
                          $ftch_disable = mysqli_fetch_object($do_disable);
                          if ( ($ftch_disable->do_exp < $today_date) || ($ftch_disable->firstg_apv=='0') || ($ftch_disable->scndstg_apv=='0') ) 
                          {
                            // $disable_ev="text-decoration: none;pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                            $disable_ev="";
                          }
                          else
                          {
                            $disable_ev="";
                          }
                          ?>
                          <a href="../finance/view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" class="btn btn-primary" style="text-decoration:none;<?php echo $disable_ev;?>" >View</a>
                        </td>
                      </tr>
                      <?php $i++; } ?>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>
          </div>
        </div>
        <!-- uy -->
				<!-- /.table-responsive -->
      </div>
			<!-- panel body ends-->
    </div>
  </div>
</div>
<!-- /row ends here -->