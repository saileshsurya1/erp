<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once '../../new_header.php';
?>

<div id="page-wrapper">
	 <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> Monthly Deduction Details
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
            <?php
               $month = $_GET['month'];
                $org = $_GET['org'];
                $loc = $_GET['loc'];
                $ddoc_type = $_GET['ddoc_type'];
            ?>
        </div>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="vendor_name">Name Of Organisation: </label>
                    <?php

                    $fetch_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org'");
                    $org_result=mysqli_fetch_object($fetch_org);
                    echo $org_result->organisation; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="tin_no">Location: </label>
                    <?php
                    $fetch_loc=mysqli_query($con,"SELECT lname FROM hr_location WHERE id='$loc'");
                    $loc_result=mysqli_fetch_object($fetch_loc);
                    echo $loc_result->lname; ?>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="vendor_altno">Year: </label>
                <?php $year=date('Y', strtotime($month));
                  echo $year;?>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="vendor_contact">Month: </label>
                    <?php $month1=date('F', strtotime($month));
                  echo $month1;?>
                </div>
            </div>
        </div>
        <!-- /.col-lg-12 -->
    </div>

    <!-- /.row -->
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
    <!-- Body Starts Here -->

		<div class="panel panel-default">
             <div class="table-responsive">
			<table class="table table-striped table-bordered table-hover w-100" id="viewtbl">
                <thead class="bg-dark">
					<tr>
                        <th>Sl No</th>
						<th>Employee Name</th>
						<th>Organisation</th>
						<th>Location</th>
						<th>Department</th>
						<th>Deduction Type</th>
			            <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
		    <?php
		        $month = $_GET['month'];
                $org = $_GET['org'];
                $loc = $_GET['loc'];
                $ddoc_type = $_GET['ddoc_type'];
                $emidetails = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, l.deduction_type,p.amount,p.rchk_amount,p.verified_amount,p.appr_amount,p.emp_srvc_reg_id,p.dept_id FROM `hr_monthly_deduction_test` x,`hr_location` y, `prj_organisation` z ,`hr_mstr_deductions` l,`hr_monthly_deduction_list_test` p WHERE x.loc_id = y.id AND x.org_id = z.id AND x.deduction_id = l.id AND x.uniqueid=p.uniqueid AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");
                $i=1;
                while($fetchemidetails = mysqli_fetch_object($emidetails)){
		    ?>
			<tr>
                <td><?php echo $i;?></td>
				<td><?php

                        $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetchemidetails->emp_srvc_reg_id'");
                         $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                            if($ftchnmres1->ref_id != 0){
                                   echo $ftchnmres1->emp_name;
                            } else{
                            $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                 $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                  echo $ftchnmres->fullname;
                                        }?>
                </td>
				<td><?php echo $fetchemidetails->organisation;  ?></td>
				<td><?php echo $fetchemidetails->lname;  ?></td>
                <?php $deptdetail = mysqli_fetch_object(mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id='$fetchemidetails->dept_id'"));?>
				<td><?php echo $deptdetail->dept_name;  ?></td>
				<td><?php echo $fetchemidetails->deduction_type;  ?></td>
				<td>
                    <?php
                        if($fetchemidetails->verified_amount !='0.00')
                            { echo $fetchemidetails->verified_amount; }
                        else if($fetchemidetails->rchk_amount !='0.00'){
                            echo $fetchemidetails->rchk_amount;
                        }
                        else{ echo $fetchemidetails->amount;}
                    ?>
                </td>

                </tr>

       <?php $i++;
         } ?>
                    <tr>
                        <?php
                        $emidetails = mysqli_query($con , "SELECT SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_test x,hr_monthly_deduction_list_test y WHERE x.uniqueid=y.uniqueid AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type'");
                        $ttl_amount_qry = mysqli_fetch_object($emidetails);

                        if ($ttl_amount_qry->sumverifiedamount != '0.00') {
                            $ttl_amount = $ttl_amount_qry->sumverifiedamount;
                        } elseif ($ttl_amount_qry->sumrchkamount != '0.00') {
                            $ttl_amount = $ttl_amount_qry->sumrchkamount;
                        } else {
                            $ttl_amount = $ttl_amount_qry->sumamount;
                        }
                    ?>
                       <td></td>
                       <td></td>
                       <td></td>
                       <td></td>
                       <td></td>
                       <td><b>Total Amount :- </b></td>
                       <td class="fw-bolder text-secondary"><?= $ttl_amount; ?></td>
                    </tr>
                    </tbody>


     </table>

                </div>

        </div>

	 <!-- //Body Ends Here -->
    </div><!--Table body-->

    <!-- /.row -->



    <!-- deduction trail -->
    <?php
        $month = $_GET['month'];
        $org = $_GET['org'];
        $loc = $_GET['loc'];
        $ddoc_type = $_GET['ddoc_type'];

        $unique_id1 = $ddoc_type.'-'.$month.'-'.$org.'-'.$loc;
        $unique_id = str_replace(' ', '', $unique_id1);

      $ttl = mysqli_query($con , "SELECT * FROM hr_deduction_history WHERE dedctn_id = '$unique_id' ORDER BY `id` DESC");
      if (mysqli_num_rows($ttl) > 0){
    ?>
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
                                                  $query_action = mysqli_query($con , "SELECT * FROM hr_deduction_history WHERE dedctn_id = '$unique_id' ORDER BY `id` DESC");
                                                    $i=1;
                                                    while($fatch=mysqli_fetch_object($query_action)){
                                                ?>
                                                    <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td class="text-warning2 fw-bolder">
                                                        <?php
                                                            if($fatch->stage_remark == NULL){
                                                              if($fatch->approval_status == 4){ echo "Hold";
                                                              }else if($fatch->approval_status == 0){ echo "Initial";
                                                              }else if($fatch->approval_status == 6){ echo "Reject";
                                                              }else if($fatch->approval_status == 3){ echo "Recheck Request";
                                                              }else if($fatch->approval_status == 2){echo "Approve";
                                                              }else if($fatch->approval_status == 1){echo "Final Approval";
                                                              }else { echo $fatch->massages; }
                                                           } else {
                                                              echo $fatch->stage_remark;
                                                           }
                                                        ?>
                                                    </td>
                                                    <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->raise_prsn'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                    <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                    <td><?php echo $fatch->message;?></td>
                                                    <td><?php echo $fatch->ip_address;?></td>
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
        </div>
    <?php } ?>
</div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>