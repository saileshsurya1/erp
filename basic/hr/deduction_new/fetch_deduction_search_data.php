<?php require_once('../../auth.php'); include('../../approvalmatrixfunction.php'); ?>

<?php
// for mng_deduction_statement.php page

	// all tab filter code start
		
		// for active tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getFltrList') {
	    	$table_id = $_POST['table_id'];
	    	$org_id = $_POST['org_id'];
	    	$year = $_POST['year'];
	    	$month = $_POST['month'];
	    	$loc_id = $_POST['loc_id'];
	    	$emp_no = $_POST['emp_no'];
	    	$amount = $_POST['amount'];

	        $condition = '';
	        if($org_id){
		       $condition .=" AND x.`org_id`='$org_id' ";
		    }if($loc_id){
		       $condition .=" AND x.`loc_id`='$loc_id' ";
		    }if($year){
		       $condition .=" AND LEFT(month, 4) ='$year' ";
		    }if($month){
		       $condition .=" AND RIGHT(month, 2) ='$month' ";
		    }
		    echo "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.id,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$table_id' GROUP By x.uniqueid ORDER BY x.id DESC";
	        $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.id,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$table_id' GROUP By x.uniqueid ORDER BY x.id DESC");

	        $total_results = mysqli_num_rows($all_result);
		  if ($total_results == '0') 
		  {
		    echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
		  }

		  $i = 1;

		  while ($fetch = mysqli_fetch_object($all_result)) {
		  	// echo '<pre>';print_r($fetch);exit;
		  ?>

		    <tr>

		      <td><?php echo $i; ?></td>

		      <td><?php $date1 = $fetch->month;
		          $year = date('Y', strtotime($date1));
		          echo $year; ?></td>
		      <td> <?php $date2 = $fetch->month;
		            $month = date('F', strtotime($date2));
		            echo $month; ?></td>

		      <td><?php echo $fetch->organisation;  ?></td>

		      <td><?php echo $fetch->lname;  ?> </td>

		      <td><?php
		          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
		          $chkempnoors = mysqli_fetch_object($chkempno);
		          echo $chkempnoors->empno;  ?>
		      </td>
		      <td><?php 
		          if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
		            echo $chkempnoors->sumverifiedamount;
		          }
		          else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
		            echo $chkempnoors->sumamount;
		          }else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
		            echo $chkempnoors->sumamount;
		          } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
		            echo $chkempnoors->sumverifiedamount;
		          } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
		            echo $chkempnoors->sumamount;
		          }else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
		            echo $chkempnoors->sumappramount;
		          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
		            echo $chkempnoors->sumrchkamount;
		          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
		            echo '0';
		          }else {
		            echo $chkempnoors->sumamount;
		          } ?>
		      </td>
		      <td>
		        <?php
		            $stage_no=$fetch->approval_stage;
		            $stat = $fetch->approval_status;
		            $created_by = $fetch->raise_prsn;
		            $project_id=$subproj_id=$request_amount='';
		            if(($stat == '0') || ($stat == '2')){
		                $url = 'hr/deduction_new/mng_deduction_statement.php';
		                $menuid = getMenuById($con,$url);
		                $dept_id = getdeptid($con,$created_by);
		                $project_id = $subproj_id = $request_amount = '';
		                $data = "Pending for Approval";
		                // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,'');
		            }else {
		               $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
		            }
		            echo $data;
		        ?>
		      </td>
		      <td>
		        <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $table_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
		        </a>
		        <?php if ($fetch->approval_status == '0' && $fetch->raise_prsn==$_SESSION['ERP_SESS_ID']) { ?>
		          <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/actionpg_monthly_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $table_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Update</b>
		          </a>
		        <?php } ?>
		      </td>
		    </tr>
		  <?php $i++; } 
	    }
     	
	    // for inactive tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getFltrInactiveList') {
	    	$table_id = $_POST['table_id'];
	    	$inactive_org_id = $_POST['inactive_org_id'];
	    	$inactive_year = $_POST['inactive_year'];
	    	$inactive_month = $_POST['inactive_month'];
	    	$inactive_loc_id = $_POST['inactive_loc_id'];
	    	$inactive_emp_no = $_POST['inactive_emp_no'];
	    	$inactive_amount = $_POST['inactive_amount'];

	    	// $data = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.id,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$table_id' GROUP By x.uniqueid ORDER BY x.id DESC");
	        $condition = '';
	        if($inactive_org_id){
		       $condition .=" AND x.`org_id`='$inactive_org_id' ";
		    }if($inactive_loc_id){
		       $condition .=" AND x.`loc_id`='$inactive_loc_id' ";
		    }if($inactive_year){
		       $condition .=" AND LEFT(month, 4)='$inactive_year' ";
		    }if($inactive_month){
		       $condition .=" AND RIGHT(month, 2)='$inactive_month' ";
		    }
	        $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.id,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$table_id' GROUP By x.uniqueid ORDER BY x.id DESC");

	        $total_results = mysqli_num_rows($all_result);
		  if ($total_results == '0') 
		  {
		    echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
		  }

		  $i = 1;

		  while ($fetch = mysqli_fetch_object($all_result)) {
		  	// echo '<pre>';print_r($fetch);exit;
		  	// $month = fetch->month;	
		  ?>

		    <tr>

		      <td><?php echo $i; ?></td>

		      <td><?php $date1 = $fetch->month;
		          $year = date('Y', strtotime($date1));
		          echo $year; ?></td>
		      <td> <?php $date2 = $fetch->month;
		            $month = date('F', strtotime($date2));
		            echo $month; ?></td>

		      <td><?php echo $fetch->organisation;  ?></td>

		      <td><?php echo $fetch->lname;  ?> </td>

		      <td><?php
		          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
		          $chkempnoors = mysqli_fetch_object($chkempno);
		          echo $chkempnoors->empno;  ?>
		      </td>
		      <td><?php 
		          if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
		            echo $chkempnoors->sumverifiedamount;
		          }
		          else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
		            echo $chkempnoors->sumamount;
		          }else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
		            echo $chkempnoors->sumamount;
		          } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
		            echo $chkempnoors->sumverifiedamount;
		          } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
		            echo $chkempnoors->sumamount;
		          }else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
		            echo $chkempnoors->sumappramount;
		          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
		            echo $chkempnoors->sumrchkamount;
		          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
		            echo '0';
		          }else {
		            echo $chkempnoors->sumamount;
		          } ?>
		      </td>
		      <td>
		        <?php
		            $stage_no=$fetch->approval_stage;
		            $stat = $fetch->approval_status;
		            $created_by = $fetch->raise_prsn;
		            $project_id=$subproj_id=$request_amount='';
		            if(($stat == '0') || ($stat == '2')){
		                $url = 'hr/deduction_new/mng_deduction_statement.php';
		                $menuid = getMenuById($con,$url);
		                $dept_id = getdeptid($con,$created_by);
		                $project_id = $subproj_id = $request_amount = '';
		                $data = "Pending for Approval";
		                // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,'');
		            }else {
		               $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
		            }
		            echo $data;
		        ?>
		      </td>
		    </tr>
		  <?php $i++; } 
	    }

    // all tab filter code end  


    // approve tab filter code start

	    // for active tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getApprFltrList') {
	    	$appr_table_id = $_POST['appr_table_id'];
	    	$appr_org_id = $_POST['appr_org_id'];
	    	$appr_year = $_POST['appr_year'];
	    	$appr_month = $_POST['appr_month'];
	    	$appr_loc_id = $_POST['appr_loc_id'];
	    	$appr_emp_no = $_POST['appr_emp_no'];
	    	$appr_amount = $_POST['appr_amount'];
	        $condition = '';
	        if($appr_org_id){
		       $condition .=" AND x.`org_id`='$appr_org_id' ";
		    }if($appr_loc_id){
		       $condition .=" AND x.`loc_id`='$appr_loc_id' ";
		    }if($appr_year){
		       $condition .=" AND LEFT(month, 4)='$appr_year' ";
		    }if($appr_month){
		       $condition .=" AND RIGHT(month, 2)='$appr_month' ";
		    }
	        $SESSID =  $_SESSION['ERP_SESS_ID'];
	        $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='1' AND x.raise_prsn='$SESSID' AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$appr_table_id' GROUP By x.uniqueid");
		      $total_results = mysqli_num_rows($all_result);
		      if ($total_results == 0) 
		      {
		       	echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
		      }

		      $i = 1;

		      while ($fetch = mysqli_fetch_object($all_result)) {
		      ?>

	        <tr>

	          <td><?php echo $i; ?></td>

	          <td><?php $date1 = $fetch->month;
	              $year = date('Y', strtotime($date1));
	              echo $year; ?></td>
	          <td> <?php $date2 = $fetch->month;
	                $month = date('F', strtotime($date2));
	                echo $month; ?></td>

	          <td><?php echo $fetch->organisation;  ?></td>

	          <td><?php echo $fetch->lname;  ?> </td>

	          <td><?php
	              $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
	              $chkempnoors = mysqli_fetch_object($chkempno);
	              echo $chkempnoors->empno;  ?>
	          </td>
	          <td><?php 
	              if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
	                echo $chkempnoors->sumverifiedamount;
	              }else {
	                echo $chkempnoors->sumamount;
	              } ?>
	          </td>
	          <td>
	            <?php 
	              $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $fetch->approval_status,'approve_by');
	              echo $data;
	            ?>
	          </td>
	          <td>
	            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $appr_table_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
	            </a>
	          </td>
	        </tr>
	      <?php $i++; }
	    }

	    // for inactive tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getApprInactiveFltrList') {
	    	$inactv_appr_table_id = $_POST['inactv_appr_table_id'];
	    	$inactive_appr_org_id = $_POST['inactive_appr_org_id'];
	    	$inactive_appr_year = $_POST['inactive_appr_year'];
	    	$inactive_appr_month = $_POST['inactive_appr_month'];
	    	$inactive_appr_loc_id = $_POST['inactive_appr_loc_id'];
	    	$inactive_appr_emp_no = $_POST['inactive_appr_emp_no'];
	    	$inactive_appr_amount = $_POST['inactive_appr_amount'];
	        $inactive_condition = '';
	        if($inactive_appr_org_id){
		       $condition .=" AND x.`org_id`='$inactive_appr_org_id' ";
		    }if($inactive_appr_loc_id){
		       $condition .=" AND x.`loc_id`='$inactive_appr_loc_id' ";
		    }if($inactive_appr_year){
		       $condition .=" AND LEFT(month, 4)='$inactive_appr_year' ";
		    }if($inactive_appr_month){
		       $condition .=" AND RIGHT(month, 2)='$inactive_appr_month' ";
		    }
	        $SESSID =  $_SESSION['ERP_SESS_ID'];
	        $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='1' AND x.raise_prsn='$SESSID' AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$inactv_appr_table_id' GROUP By x.uniqueid");
		      $total_results = mysqli_num_rows($all_result);
		      if ($total_results == 0) 
		      {
		       	echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
		      }

		      $i = 1;

		      while ($fetch = mysqli_fetch_object($all_result)) {
		      ?>

	        <tr>

	          <td><?php echo $i; ?></td>

	          <td><?php $date1 = $fetch->month;
	              $year = date('Y', strtotime($date1));
	              echo $year; ?></td>
	          <td> <?php $date2 = $fetch->month;
	                $month = date('F', strtotime($date2));
	                echo $month; ?></td>

	          <td><?php echo $fetch->organisation;  ?></td>

	          <td><?php echo $fetch->lname;  ?> </td>

	          <td><?php
	              $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
	              $chkempnoors = mysqli_fetch_object($chkempno);
	              echo $chkempnoors->empno;  ?>
	          </td>
	          <td><?php 
	              if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
	                echo $chkempnoors->sumverifiedamount;
	              }else {
	                echo $chkempnoors->sumamount;
	              } ?>
	          </td>
	          <td>
	            <?php 
	              $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $fetch->approval_status,'approve_by');
	              echo $data;
	            ?>
	          </td>
	        </tr>
	      <?php $i++; }
	    }

    // approve tab filter code end 

    // reject tab filter code start

	    // for active tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getRejFltrList') {
	    	$rej_table_id = $_POST['rej_table_id'];
	    	$rej_org_id = $_POST['rej_org_id'];
	    	$rej_year = $_POST['rej_year'];
	    	$rej_month = $_POST['rej_month'];
	    	$rej_loc_id = $_POST['rej_loc_id'];
	    	$rej_emp_no = $_POST['rej_emp_no'];
	    	$rej_amount = $_POST['rej_amount'];
	        $condition = '';
	        if($rej_org_id){
		       $condition .=" AND x.`org_id`='$rej_org_id' ";
		    }if($rej_loc_id){
		       $condition .=" AND x.`loc_id`='$rej_loc_id' ";
		    }if($rej_year){
		       $condition .=" AND LEFT(month, 4)='$rej_year' ";
		    }if($rej_month){
		       $condition .=" AND RIGHT(month, 2)='$rej_month' ";
		    }

	        $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='6' AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$rej_table_id' GROUP By x.uniqueid");

	          $total_results = mysqli_num_rows($all_result);

		      if ($total_results == 0) 
		      {
		        echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
		      }

		      $i = 1;

		      while ($fetch = mysqli_fetch_object($all_result)) {
		      ?>

		        <tr>

		          <td><?php echo $i; ?></td>

		          <td><?php $date1 = $fetch->month;
		              $year = date('Y', strtotime($date1));
		              echo $year; ?></td>
		          <td> <?php $date2 = $fetch->month;
		                $month = date('F', strtotime($date2));
		                echo $month; ?></td>

		          <td><?php echo $fetch->organisation;  ?></td>

		          <td><?php echo $fetch->lname;  ?> </td>

		          <td><?php
		              $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
		              $chkempnoors = mysqli_fetch_object($chkempno);
		              echo $chkempnoors->empno;  ?>
		          </td>
		          <td><?php 
		              if ($fetch->approval_status == '6' && $chkempnoors->sumverifiedamount != '0.00') {
		                echo $chkempnoors->sumverifiedamount;
		              } else {
		                echo $chkempnoors->sumamount;
		              } ?>
		          </td>
		          <td>
		            <?php
		                $stage_no=$fetch->approval_stage;
		                $stat = $fetch->approval_status;
		                $created_by = $fetch->raise_prsn;
		                $project_id='';
		                $subproj_id='';
		                $request_amount='';
		                if(($stat == '0') || ($stat == '2')){
		                    $url = 'hr/deduction_new/mng_deduction_statement.php';
		                    $menuid = getMenuById($con,$url);// provide menu id
		                    $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
		                    $data = "Pending for approval";

		                    // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$_SESSION['ERP_SESS_ID']);
		                }else {
		                   $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
		                }
		                echo $data;
		            ?>
		          </td>
		          <td>
		            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $rej_table_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
		            </a>
		          </td>
		        </tr>
		      <?php $i++; }
	    }

	    // for inactive tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getRejInactiveFltrList') {
	    	$inactv_rej_table_id = $_POST['inactv_rej_table_id'];
	    	$inactive_rej_org_id = $_POST['inactive_rej_org_id'];
	    	$inactive_rej_year = $_POST['inactive_rej_year'];
	    	$inactive_rej_month = $_POST['inactive_rej_month'];
	    	$inactive_rej_loc_id = $_POST['inactive_rej_loc_id'];
	    	$inactive_rej_emp_no = $_POST['inactive_rej_emp_no'];
	    	$inactive_rej_amount = $_POST['inactive_rej_amount'];
	        $condition = '';
	        if($inactive_rej_org_id){
		       $condition .=" AND x.`org_id`='$inactive_rej_org_id' ";
		    }if($inactive_rej_loc_id){
		       $condition .=" AND x.`loc_id`='$inactive_rej_loc_id' ";
		    }if($inactive_rej_year){
		       $condition .=" AND LEFT(month, 4)='$inactive_rej_year' ";
		    }if($inactive_rej_month){
		       $condition .=" AND RIGHT(month, 2)='$inactive_rej_month' ";
		    }

	        $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='6' AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$inactv_rej_table_id' GROUP By x.uniqueid");

	          $total_results = mysqli_num_rows($all_result);

		      if ($total_results == 0) 
		      {
		        echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
		      }

		      $i = 1;

		      while ($fetch = mysqli_fetch_object($all_result)) {
		      ?>

		        <tr>

		          <td><?php echo $i; ?></td>

		          <td><?php $date1 = $fetch->month;
		              $year = date('Y', strtotime($date1));
		              echo $year; ?></td>
		          <td> <?php $date2 = $fetch->month;
		                $month = date('F', strtotime($date2));
		                echo $month; ?></td>

		          <td><?php echo $fetch->organisation;  ?></td>

		          <td><?php echo $fetch->lname;  ?> </td>

		          <td><?php
		              $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
		              $chkempnoors = mysqli_fetch_object($chkempno);
		              echo $chkempnoors->empno;  ?>
		          </td>
		          <td><?php 
		              if ($fetch->approval_status == '6' && $chkempnoors->sumverifiedamount != '0.00') {
		                echo $chkempnoors->sumverifiedamount;
		              } else {
		                echo $chkempnoors->sumamount;
		              } ?>
		          </td>
		          <td>
		            <?php
		                $stage_no=$fetch->approval_stage;
		                $stat = $fetch->approval_status;
		                $created_by = $fetch->raise_prsn;
		                $project_id='';
		                $subproj_id='';
		                $request_amount='';
		                if(($stat == '0') || ($stat == '2')){
		                    $url = 'hr/deduction_new/mng_deduction_statement.php';
		                    $menuid = getMenuById($con,$url);// provide menu id
		                    $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
		                    $data = "Pending for approval";

		                    // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$_SESSION['ERP_SESS_ID']);
		                }else {
		                   $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
		                }
		                echo $data;
		            ?>
		          </td>
		        </tr>
		      <?php $i++; }
	    }

    // reject tab filter code end   



// for manage_deduction.php

    // pending tab filter code start

	    // for active tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getFltrPendingList') {
	    	$table_id = $_POST['table_id'];
	    	$org_id = $_POST['org_id'];
	    	$year = $_POST['year'];
	    	$month = $_POST['month'];
	    	$loc_id = $_POST['loc_id'];
	    	$emp_no = $_POST['emp_no'];
	    	$amount = $_POST['amount'];
	        $condition = '';
	        if($org_id){
		       $condition .=" AND x.`org_id`='$org_id' ";
		    }if($loc_id){
		       $condition .=" AND x.`loc_id`='$loc_id' ";
		    }if($year){
		       $condition .=" AND LEFT(month, 4)='$year' ";
		    }if($month){
		       $condition .=" AND RIGHT(month, 2)='$month' ";
		    }
	        $all_result = mysqli_query($con, "SELECT x.*,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$table_id' GROUP BY x.uniqueid");

	            $total_results = mysqli_num_rows($all_result);

	          if ($total_results == 0) // Set For Record Not Found 
	          {
				echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
			  }

	          $i = 1;
	          while ($fetch = mysqli_fetch_object($all_result)) {
	            $url = 'hr/deduction_new/mng_deduction_statement.php';
	            $menuid = getMenuById($con,$url);
	            $stage_no=$fetch->approval_stage;
	            $stat = $fetch->approval_status;
	            $createddate = $fetch->created_on;
	            $created_by=$fetch->raise_prsn;
	            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
	            $getapproval=mysqli_fetch_object($approval_sqry);
	            $parent_id = $getapproval->id;
	            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
	            $stage_number = mysqli_num_rows($approval_sqrydtls1);
	            if($stage_number==0){
	                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
	                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
	                $dtls_emp_type = $getapproval_final->emp_type;

	            }else{
	                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
	                $getapproval_emp=mysqli_fetch_object($approval_emp);
	                $dtls_emp_type = $getapproval_emp->emp_type;

	            }
	            $dept_id=getdeptid($con,$created_by);
	            $prj_id=$subprj_id=$requestamt='';
	            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
	            $appr_arr=explode(",",$approvar);
	            $emp_id = $_SESSION['ERP_SESS_ID'];
	            if(in_array($emp_id,$appr_arr)){
	          ?>

	            <tr>

	              <td><?php echo $i; ?></td>

	              <td><?php $date1 = $fetch->month;
	                  $year = date('Y', strtotime($date1));
	                  echo $year; ?></td>
	              <td> <?php $date2 = $fetch->month;
	                    $month = date('F', strtotime($date2));
	                    echo $month; ?></td>

	              <td><?php echo $fetch->organisation;  ?></td>

	              <td><?php echo $fetch->lname;  ?> </td>

	              <td><?php
	                  $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
	                  $chkempnoors = mysqli_fetch_object($chkempno);

	                  echo $chkempnoors->empno;  ?>
	              </td>
	              <td>
	                <?php
	                  if ($fetch->approval_status == '0' ) {
	                    echo $chkempnoors->sumamount;
	                  } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount != '0.00') {
	                    echo $chkempnoors->sumverifiedamount;
	                  }else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
	                    echo $chkempnoors->sumamount;
	                  } else if ($fetch->approval_status == '2' && $chkempnoors->sumappramount != '0.00') {
	                    echo $chkempnoors->sumappramount;
	                  }  else {
	                    echo $chkempnoors->sumamount;
	                  } 
	                ?>
	              </td>
	              <td>
	                <?php
	                    $stage_no=$fetch->approval_stage;
	                    $stat = $fetch->approval_status;
	                    $created_by = $fetch->raise_prsn;
	                    $project_id = $subproj_id = $request_amount = '';
	                    if(($stat == '0') || ($stat == '2')){
	                        $url = 'hr/deduction_new/mng_deduction_statement.php';
	                        $menuid = getMenuById($con,$url);// provide menu id
	                        $dept_id = getdeptid($con,$created_by);
	                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
	                    }
	                    echo $data;
	                ?>
	              </td>
	              <td>
	                <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch->deduction_id; ?>&stage=<?php echo $stage_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
	                </a>
	              </td>
	            </tr>
	          <?php } $i++;}
	        }

	    // for inactive tab
	    if (isset($_POST['action']) && $_POST['action'] == 'getFltrInactivePendingList') {
	    	$inactive_table_id = $_POST['inactive_table_id'];
	    	$inactive_org_id = $_POST['inactive_org_id'];
	    	$inactive_year = $_POST['inactive_year'];
	    	$inactive_month = $_POST['inactive_month'];
	    	$inactive_loc_id = $_POST['inactive_loc_id'];
	    	$inactive_emp_no = $_POST['inactive_emp_no'];
	    	$inactive_amount = $_POST['inactive_amount'];
	        $condition = '';
	        if($inactive_org_id){
		       $condition .=" AND x.`org_id`='$inactive_org_id' ";
		    }if($inactive_loc_id){
		       $condition .=" AND x.`loc_id`='$inactive_loc_id' ";
		    }if($inactive_year){
		       $condition .=" AND LEFT(month, 4)='$inactive_year' ";
		    }if($inactive_month){
		       $condition .=" AND RIGHT(month, 2)='$inactive_month' ";
		    }
	        $all_result = mysqli_query($con, "SELECT x.*,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$inactive_table_id' GROUP BY x.uniqueid");

	            $total_results = mysqli_num_rows($all_result);

	          if ($total_results == 0) // Set For Record Not Found 
	          {
				echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
			  }

	          $i = 1;
	          while ($fetch = mysqli_fetch_object($all_result)) {
	            $url = 'hr/deduction_new/mng_deduction_statement.php';
	            $menuid = getMenuById($con,$url);
	            $stage_no=$fetch->approval_stage;
	            $stat = $fetch->approval_status;
	            $createddate = $fetch->created_on;
	            $created_by=$fetch->raise_prsn;
	            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
	            $getapproval=mysqli_fetch_object($approval_sqry);
	            $parent_id = $getapproval->id;
	            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
	            $stage_number = mysqli_num_rows($approval_sqrydtls1);
	            if($stage_number==0){
	                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
	                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
	                $dtls_emp_type = $getapproval_final->emp_type;

	            }else{
	                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
	                $getapproval_emp=mysqli_fetch_object($approval_emp);
	                $dtls_emp_type = $getapproval_emp->emp_type;

	            }
	            $dept_id=getdeptid($con,$created_by);
	            $prj_id=$subprj_id=$requestamt='';
	            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
	            $appr_arr=explode(",",$approvar);
	            $emp_id = $_SESSION['ERP_SESS_ID'];
	            if(in_array($emp_id,$appr_arr)){
	          ?>

	            <tr>

	              <td><?php echo $i; ?></td>

	              <td><?php $date1 = $fetch->month;
	                  $year = date('Y', strtotime($date1));
	                  echo $year; ?></td>
	              <td> <?php $date2 = $fetch->month;
	                    $month = date('F', strtotime($date2));
	                    echo $month; ?></td>

	              <td><?php echo $fetch->organisation;  ?></td>

	              <td><?php echo $fetch->lname;  ?> </td>

	              <td><?php
	                  $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
	                  $chkempnoors = mysqli_fetch_object($chkempno);

	                  echo $chkempnoors->empno;  ?>
	              </td>
	              <td>
	                <?php
	                  if ($fetch->approval_status == '0' ) {
	                    echo $chkempnoors->sumamount;
	                  } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount != '0.00') {
	                    echo $chkempnoors->sumverifiedamount;
	                  }else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
	                    echo $chkempnoors->sumamount;
	                  } else if ($fetch->approval_status == '2' && $chkempnoors->sumappramount != '0.00') {
	                    echo $chkempnoors->sumappramount;
	                  }  else {
	                    echo $chkempnoors->sumamount;
	                  } 
	                ?>
	              </td>
	              <td>
	                <?php
	                    $stage_no=$fetch->approval_stage;
	                    $stat = $fetch->approval_status;
	                    $created_by = $fetch->raise_prsn;
	                    $project_id = $subproj_id = $request_amount = '';
	                    if(($stat == '0') || ($stat == '2')){
	                        $url = 'hr/deduction_new/mng_deduction_statement.php';
	                        $menuid = getMenuById($con,$url);// provide menu id
	                        $dept_id = getdeptid($con,$created_by);
	                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
	                    }
	                    echo $data;
	                ?>
	              </td>
	            </tr>
	          <?php } $i++;}
	        }


    // pending tab filter code end

    // recheck tab filter code start

	   // for active tab
       if (isset($_POST['action']) && $_POST['action'] == 'getFltrrecheckList') {
    	$rchk_table_id = $_POST['rchk_table_id'];
    	$rchk_org_id = $_POST['rchk_org_id'];
    	$rchk_year = $_POST['rchk_year'];
    	$rchk_month = $_POST['rchk_month'];
    	$rchk_loc_id = $_POST['rchk_loc_id'];
    	$rchk_emp_no = $_POST['rchk_emp_no'];
    	$rchk_amount = $_POST['rchk_amount'];
        $condition = '';
        if($rchk_org_id){
	       $condition .=" AND x.`org_id`='$rchk_org_id' ";
	    }if($rchk_loc_id){
	       $condition .=" AND x.`loc_id`='$rchk_loc_id' ";
	    }if($rchk_year){
	       $condition .=" AND LEFT(month, 4)='$rchk_year' ";
	    }if($rchk_month){
	       $condition .=" AND RIGHT(month, 2)='$rchk_month' ";
	    }
        $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn, k.lname,l.organisation FROM hr_monthly_deduction_test x, hr_location k, prj_organisation l WHERE x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$rchk_table_id' AND x.approval_status='3' ".$condition." AND x.status <> '0' GROUP By x.uniqueid");
                                                  
         $total_results2 = mysqli_num_rows($result2);
          if ($total_results2 == 0) // Set For Record Not Found 
          {
            echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
          }
          $i = 1;
          while ($fetchpendingtab = mysqli_fetch_object($result2)) {
          ?>

            <tr>

              <td><?php echo $i; ?></td>

              <td><?php $date1 = $fetchpendingtab->month;
                  $year = date('Y', strtotime($date1));
                  echo $year; ?></td>
              <td> <?php $date2 = $fetchpendingtab->month;
                    $month = date('F', strtotime($date2));
                    echo $month; ?></td>

              <td><?php echo $fetchpendingtab->organisation;  ?></td>

              <td><?php echo $fetchpendingtab->lname;  ?> </td>

              <td><?php
                  $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchpendingtab->uniqueid'");
                  $chkempnoors1 = mysqli_fetch_object($chkempno1);
                  echo $chkempnoors1->empno;  ?> </td>
              <td><?php
                  if ($fetchpendingtab->approval_status == '3' && $chkempnoors1->sumrchkamount != '0.00') {
                    echo $chkempnoors1->sumrchkamount;
                  } ?></td>
              <td><?php echo 'Pending for recheck';?> </td>
                <td>
                  <?php if($fetchpendingtab->raise_prsn == $_SESSION['ERP_SESS_ID']){ ?>
                    <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/actionpg_monthly_deduction.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Recheck</b>
                    </a>
                  <?php } else { ?>
                    <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                    </a>
                  <?php } ?>
                </td>
            </tr> 
            <?php $i++; }
        }

       // for inactive tab
       if (isset($_POST['action']) && $_POST['action'] == 'getFltrInactiveRecheckList') {
        $inactive_rchk_table_id = $_POST['inactive_rchk_table_id'];
    	$inactive_rchk_org_id = $_POST['inactive_rchk_org_id'];
    	$inactive_rchk_year = $_POST['inactive_rchk_year'];
    	$inactive_rchk_month = $_POST['inactive_rchk_month'];
    	$inactive_rchk_loc_id = $_POST['inactive_rchk_loc_id'];
    	$inactive_rchk_emp_no = $_POST['inactive_rchk_emp_no'];
    	$inactive_rchk_amount = $_POST['inactive_rchk_amount'];
        $condition = '';
        if($inactive_rchk_org_id){
	       $condition .=" AND x.`org_id`='$inactive_rchk_org_id' ";
	    }if($inactive_rchk_loc_id){
	       $condition .=" AND x.`loc_id`='$inactive_rchk_loc_id' ";
	    }if($inactive_rchk_year){
	       $condition .=" AND LEFT(month, 4)='$inactive_rchk_year' ";
	    }if($inactive_rchk_month){
	       $condition .=" AND RIGHT(month, 2)='$inactive_rchk_month' ";
	    }
        $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn, k.lname,l.organisation FROM hr_monthly_deduction_test x, hr_location k, prj_organisation l WHERE x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$inactive_rchk_table_id' AND x.approval_status='3' ".$condition." AND x.status <> '0' GROUP By x.uniqueid");
                                                  
         $total_results2 = mysqli_num_rows($result2);
          if ($total_results2 == 0) // Set For Record Not Found 
          {
            echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
          }
          $i = 1;
          while ($fetchpendingtab = mysqli_fetch_object($result2)) {
          ?>

            <tr>

              <td><?php echo $i; ?></td>

              <td><?php $date1 = $fetchpendingtab->month;
                  $year = date('Y', strtotime($date1));
                  echo $year; ?></td>
              <td> <?php $date2 = $fetchpendingtab->month;
                    $month = date('F', strtotime($date2));
                    echo $month; ?></td>

              <td><?php echo $fetchpendingtab->organisation;  ?></td>

              <td><?php echo $fetchpendingtab->lname;  ?> </td>

              <td><?php
                  $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchpendingtab->uniqueid'");
                  $chkempnoors1 = mysqli_fetch_object($chkempno1);
                  echo $chkempnoors1->empno;  ?> </td>
              <td><?php
                  if ($fetchpendingtab->approval_status == '3' && $chkempnoors1->sumrchkamount != '0.00') {
                    echo $chkempnoors1->sumrchkamount;
                  } ?></td>
              <td><?php echo 'Pending for recheck';?> </td>
            </tr> 
            <?php $i++; }
        }

    // recheck tab filter code end

    // hold tab filter code start

        // for active tab
    	if (isset($_POST['action']) && $_POST['action'] == 'getFltrholdList') {
    	$hold_table_id = $_POST['hold_table_id'];
    	$hold_org_id = $_POST['hold_org_id'];
    	$hold_year = $_POST['hold_year'];
    	$hold_month = $_POST['hold_month'];
    	$hold_loc_id = $_POST['hold_loc_id'];
    	$hold_emp_no = $_POST['hold_emp_no'];
    	$hold_amount = $_POST['hold_amount'];
        $condition = '';
        if($hold_org_id){
	       $condition .=" AND x.`org_id`='$hold_org_id' ";
	    }if($hold_loc_id){
	       $condition .=" AND x.`loc_id`='$hold_loc_id' ";
	    }if($hold_year){
	       $condition .=" AND LEFT(month, 4)='$hold_year' ";
	    }if($hold_month){
	       $condition .=" AND RIGHT(month, 2)='$hold_month' ";
	    }
        $sessid = $_SESSION['ERP_SESS_ID'];
                                                  
        $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.approve_by='$sessid' AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$hold_table_id' GROUP BY x.uniqueid");
      
     $total_results2 = mysqli_num_rows($result2);
      if ($total_results2 == 0) // Set For Record Not Found 

      {
		echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
      }
      $i = 1;
      while ($fetchholdtab = mysqli_fetch_object($result2)) {
      ?>

        <tr>

          <td><?php echo $i; ?></td>

          <td><?php $date1 = $fetchholdtab->month;
              $year = date('Y', strtotime($date1));
              echo $year; ?></td>
          <td> <?php $date2 = $fetchholdtab->month;
                $month = date('F', strtotime($date2));
                echo $month; ?></td>

          <td><?php echo $fetchholdtab->organisation;  ?></td>

          <td><?php echo $fetchholdtab->lname;  ?> </td>

          <td><?php
              $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchholdtab->uniqueid'");
              $chkempnoors1 = mysqli_fetch_object($chkempno1);

              echo $chkempnoors1->empno;  ?> </td>
          <td><?php
              if ($fetchholdtab->approval_status == '4' && $chkempnoors1->sumverifiedamount !='0.00') {
                echo $chkempnoors1->sumverifiedamount;
              } else{
                 echo $chkempnoors1->sumamount;
              }?></td>
          <td><?php
                  $stat = $fetchholdtab->approval_status;
                  $data = 'Pending for hold';
                  echo $data;
              ?> </td>
            <td>
                <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetchholdtab->month; ?>&org=<?php echo $fetchholdtab->org_id; ?>&loc=<?php echo $fetchholdtab->loc_id; ?>&ddoc_type=<?php echo $fetchholdtab->deduction_id; ?>&stage=<?php echo $stage_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
              </a>
            </td>
        </tr>
        <?php $i++; }
        }

        // for inactive tab
    	if (isset($_POST['action']) && $_POST['action'] == 'getFltrInactiveHoldList') {
    	$inactive_hold_table_id = $_POST['inactive_hold_table_id'];
    	$inactive_hold_org_id = $_POST['inactive_hold_org_id'];
    	$inactive_hold_year = $_POST['inactive_hold_year'];
    	$inactive_hold_month = $_POST['inactive_hold_month'];
    	$inactive_hold_loc_id = $_POST['inactive_hold_loc_id'];
    	$inactive_hold_emp_no = $_POST['inactive_hold_emp_no'];
    	$inactive_hold_amount = $_POST['inactive_hold_amount'];
        $condition = '';
        if($inactive_hold_org_id){
	       $condition .=" AND x.`org_id`='$inactive_hold_org_id' ";
	    }if($inactive_hold_loc_id){
	       $condition .=" AND x.`loc_id`='$inactive_hold_loc_id' ";
	    }if($inactive_hold_year){
	       $condition .=" AND LEFT(month, 4)='$inactive_hold_year' ";
	    }if($inactive_hold_month){
	       $condition .=" AND RIGHT(month, 2)='$inactive_hold_month' ";
	    }
        $sessid = $_SESSION['ERP_SESS_ID'];
                                                  
       $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.approve_by='$sessid' AND x.loc_id=k.id AND x.org_id=l.id ".$condition." AND x.deduction_id = '$inactive_hold_table_id' GROUP BY x.uniqueid");
      
     $total_results2 = mysqli_num_rows($result2);
      if ($total_results2 == 0) // Set For Record Not Found 

      {
		echo "<tr><td colspan='9' class='text-center'>NO RECORDS FOUND.</td><tr>";
      }
      $i = 1;
      while ($fetchholdtab = mysqli_fetch_object($result2)) {
      ?>

        <tr>

          <td><?php echo $i; ?></td>

          <td><?php $date1 = $fetchholdtab->month;
              $year = date('Y', strtotime($date1));
              echo $year; ?></td>
          <td> <?php $date2 = $fetchholdtab->month;
                $month = date('F', strtotime($date2));
                echo $month; ?></td>

          <td><?php echo $fetchholdtab->organisation;  ?></td>

          <td><?php echo $fetchholdtab->lname;  ?> </td>

          <td><?php
              $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchholdtab->uniqueid'");
              $chkempnoors1 = mysqli_fetch_object($chkempno1);

              echo $chkempnoors1->empno;  ?> </td>
          <td><?php
              if ($fetchholdtab->approval_status == '4' && $chkempnoors1->sumverifiedamount !='0.00') {
                echo $chkempnoors1->sumverifiedamount;
              } else{
                 echo $chkempnoors1->sumamount;
              }?></td>
          <td><?php
                  $stat = $fetchholdtab->approval_status;
                  $data = 'Pending for hold';
                  echo $data;
              ?> </td>
        </tr>
        <?php $i++; }
        }

    // hold tab filter code end

?>

 