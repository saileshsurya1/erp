<?php
  $filename = "other_deduction.csv";
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
 ?>
 <?php
 if ($_GET['type']){
    $tabId = $_GET["type"];
    $page = $_GET["page"];
    if($page == 'od_raise'){
        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "Year", "Month", "Organisation", "Location", "No of Employee", "Amount", "Created By", "Created On", "Status", "Stage");

        fputcsv($file, $lineData);

        $sessionid = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$tabId' AND x.raise_prsn='$sessionid' AND x.raise_prsn=z.id GROUP BY x.uniqueid");
        $total_amount = '';
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $stage_no=$fetch->approval_stage;
            $stat = $fetch->approval_status;
            $created_by = $fetch->raise_prsn;
            $url = "hr/deduction_new/mng_deduction_statement.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $table = "hr_deduction_history";
            $fieldname = "dedctn_id";
            $refid = trim($fetch->uniqueid);
            $refcolmn = "approval_status";
            $getfield = "stage_remark";
            $deptid = getdeptid($con, $created_by);
            $creator_name = $fetch->fullname;

            //for status...
            if ($stat == '0') {
                $status = 'Raised';
            } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            }

            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
                $url = 'hr/deduction_new/mng_deduction_statement.php';
                $menuid = getMenuById($con,$url);
                $dept_id = getdeptid($con,$created_by);
                $project_id = $subproj_id = $request_amount = '';
                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,'');
            }else {
                $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
            }
            //for data fetching...

            $date1 = $fetch->month;
            $year = date('Y', strtotime($date1));

            $date2 = $fetch->month;
            $month = date('F', strtotime($date2));

            $organisation = $fetch->organisation;
            $lname = $fetch->lname;
            $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
            $chkempnoors = mysqli_fetch_object($chkempno);

            $no_of_emp = $chkempnoors->empno;

            $created_on = date('d-m-Y g:i A', strtotime($fetch->ddctn_date));

            if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
              $amount = $chkempnoors->sumverifiedamount;
            } else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
              $amount = $chkempnoors->sumamount;
            } else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
              $amount = $chkempnoors->sumamount;
            } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
              $amount = $chkempnoors->sumverifiedamount;
            } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
              $amount = $chkempnoors->sumamount;
            } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
              $amount = $chkempnoors->sumappramount;
            } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
              $amount = $chkempnoors->sumrchkamount;
            } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
              $amount = '0';
            } else {
              $amount = $chkempnoors->sumamount;
            }
            $total_amount += $amount;
            $lineData = array($slno, $year, $month, $organisation, $lname, $no_of_emp, $amount, $creator_name, $created_on, $status, $data);
            fputcsv($file, $lineData);
            $i++;
        }
            $lineData2 = array('', '', '', '', '', '', 'Total Amount :- '.$total_amount,'' , '', '','' );
            fputcsv($file, $lineData2);
    }

    if($page == 'od_all'){
        $file = fopen($filename, "w");
        $lineData = array("Sl No.", "Year", "Month", "Organisation", "Location", "No of Employee", "Amount", "Created By", "Created On", "Status", "Stage");

        fputcsv($file, $lineData);

        $sessionid = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$tabId' AND x.raise_prsn=z.id GROUP BY x.uniqueid");
        $total_amount = '';
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $stage_no=$fetch->approval_stage;
            $stat = $fetch->approval_status;
            $created_by = $fetch->raise_prsn;
            $url = "hr/deduction_new/mng_deduction_statement.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $table = "hr_deduction_history";
            $fieldname = "dedctn_id";
            $refid = trim($fetch->uniqueid);
            $refcolmn = "approval_status";
            $getfield = "stage_remark";
            $deptid = getdeptid($con, $created_by);
            $creator_name = $fetch->fullname;

            //for status...
            if ($stat == '0') {
                $status = 'Raised';
            } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            }

            $project_id=$subproj_id=$request_amount='';
            if(($stat == '0') || ($stat == '2')){
                $url = 'hr/deduction_new/mng_deduction_statement.php';
                $menuid = getMenuById($con,$url);
                $dept_id = getdeptid($con,$created_by);
                $project_id = $subproj_id = $request_amount = '';
                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,'');
            }else {
                $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
            }
            //for data fetching...

            $date1 = $fetch->month;
            $year = date('Y', strtotime($date1));

            $date2 = $fetch->month;
            $month = date('F', strtotime($date2));

            $organisation = $fetch->organisation;
            $lname = $fetch->lname;
            $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
            $chkempnoors = mysqli_fetch_object($chkempno);

            $no_of_emp = $chkempnoors->empno;

            $created_on = date('d-m-Y g:i A', strtotime($fetch->ddctn_date));

            if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
              $amount = $chkempnoors->sumverifiedamount;
            } else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
              $amount = $chkempnoors->sumamount;
            } else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
              $amount = $chkempnoors->sumamount;
            } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
              $amount = $chkempnoors->sumverifiedamount;
            } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
              $amount = $chkempnoors->sumamount;
            } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
              $amount = $chkempnoors->sumappramount;
            } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
              $amount = $chkempnoors->sumrchkamount;
            } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
              $amount = '0';
            } else {
              $amount = $chkempnoors->sumamount;
            }
                    $total_amount += $amount;

            $lineData = array($slno, $year, $month, $organisation, $lname, $no_of_emp, $amount, $creator_name, $created_on, $status, $data);
            fputcsv($file, $lineData);
            $i++;

        }
        $lineData2 = array('', '', '', '', '', '', 'Total Amount :- '.$total_amount,'' , '', '','' );
            fputcsv($file, $lineData2);
    }

    if($page == 'od_aprval'){

        if($_GET['exctabid'] == 'pending_tab'){

            $file = fopen($filename,"w");
            $lineData = array("Sl No.", "Year", "Month", "Organisation", "Location", "No of Employee", "Amount", "Created By", "Created On", "Status", "Stage");

            fputcsv($file,$lineData);
            $result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$tabId' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid");
            $i=1;
            $total_amount = '';
            while ($fetch = mysqli_fetch_object($result))
            {
                $stage_no=$fetch->approval_stage;
                $stat = $fetch->approval_status;
                $created_by = $fetch->raise_prsn;
                $url = "hr/deduction_new/mng_deduction_statement.php";
                $menuid = getMenuById($con, $url);
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $table = "hr_deduction_history";
                $fieldname = "dedctn_id";
                $refid = trim($fetch->uniqueid);
                $refcolmn = "approval_status";
                $getfield = "stage_remark";
                $deptid = getdeptid($con, $created_by);
                $creator_name = $fetch->fullname;
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;

                $appr_arr=explode(",",$employeeid);
                if(in_array($sessionid,$appr_arr))
                {
                    $slno = $i;
                    //for status...
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }

                    $project_id=$subproj_id=$request_amount='';
                    if(($stat == '0') || ($stat == '2')){
                        $url = 'hr/deduction_new/mng_deduction_statement.php';
                        $menuid = getMenuById($con,$url);
                        $dept_id = getdeptid($con,$created_by);
                        $project_id = $subproj_id = $request_amount = '';
                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,'');
                    }else {
                        $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                    }
                    //for data fetching...

                    $date1 = $fetch->month;
                    $year = date('Y', strtotime($date1));

                    $date2 = $fetch->month;
                    $month = date('F', strtotime($date2));

                    $organisation = $fetch->organisation;
                    $lname = $fetch->lname;
                    $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                    $chkempnoors = mysqli_fetch_object($chkempno);

                    $no_of_emp = $chkempnoors->empno;

                    $created_on = date('d-m-Y g:i A', strtotime($fetch->ddctn_date));

                    if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
                      $amount = $chkempnoors->sumverifiedamount;
                    } else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
                      $amount = $chkempnoors->sumamount;
                    } else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
                      $amount = $chkempnoors->sumamount;
                    } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                      $amount = $chkempnoors->sumverifiedamount;
                    } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
                      $amount = $chkempnoors->sumamount;
                    } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                      $amount = $chkempnoors->sumappramount;
                    } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
                      $amount = $chkempnoors->sumrchkamount;
                    } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
                      $amount = '0';
                    } else {
                      $amount = $chkempnoors->sumamount;
                    }
                    $total_amount += $amount;
                    $lineData = array($slno, $year, $month, $organisation, $lname, $no_of_emp, $amount, $creator_name, $created_on, $status, $data);
                    fputcsv($file, $lineData);
                    $i++;
                }
            }
                    $lineData2 = array('', '', '', '', '', '', 'Total Amount :- '.$total_amount,'' , '', '','' );
                    fputcsv($file, $lineData2);
        } else if($_GET['exctabid'] == 'Recheck'){

            $file = fopen($filename, "w");
            $lineData = array("Sl No.", "Year", "Month", "Organisation", "Location", "No of Employee", "Amount", "Created By", "Created On", "Status", "Stage");
            fputcsv($file, $lineData);

            $sessionid = $_SESSION['ERP_SESS_ID'];
            $result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn, k.lname,l.organisation,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_location k, prj_organisation l, mstr_emp z WHERE x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$tabId' AND x.approval_status='3' AND x.status <> '0' AND x.raise_prsn='$sessionid' AND x.raise_prsn=z.id GROUP BY x.uniqueid");
            $total_amount = '';
            $i=1;
            while ($fetch = mysqli_fetch_object($result))
            {
                $slno = $i;
                $stat = $fetch->approval_status;
                $table = "hr_deduction_history";
                $fieldname = "dedctn_id";
                $refid = trim($fetch->uniqueid);
                $refcolmn = "approval_status";
                $getfield = "stage_remark";

                //for status...
                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }

                $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                //for data fetching...

                $date1 = $fetch->month;
                $year = date('Y', strtotime($date1));

                $date2 = $fetch->month;
                $month = date('F', strtotime($date2));

                $organisation = $fetch->organisation;
                $lname = $fetch->lname;
                $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                $chkempnoors = mysqli_fetch_object($chkempno);

                $no_of_emp = $chkempnoors->empno;

                $created_on = date('d-m-Y g:i A', strtotime($fetch->ddctn_date));
                $creator_name = $fetch->fullname;

                if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
                  $amount = $chkempnoors->sumverifiedamount;
                } else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
                  $amount = $chkempnoors->sumamount;
                } else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
                  $amount = $chkempnoors->sumamount;
                } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                  $amount = $chkempnoors->sumverifiedamount;
                } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
                  $amount = $chkempnoors->sumamount;
                } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                  $amount = $chkempnoors->sumappramount;
                } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
                  $amount = $chkempnoors->sumrchkamount;
                } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
                  $amount = '0';
                } else {
                  $amount = $chkempnoors->sumamount;
                }
                $total_amount += $chkempnoors->sumrchkamount;
                $lineData = array($slno, $year, $month, $organisation, $lname, $no_of_emp, $amount, $creator_name, $created_on, $status, $data);
                fputcsv($file, $lineData);
                $i++;
            }
            $lineData2 = array('', '', '', '', '', '', 'Total Amount :- '.$total_amount,'' , '', '','' );
            fputcsv($file, $lineData2);

        } else if($_GET['exctabid'] == 'Hold'){

            $file = fopen($filename, "w");
            $lineData = array("Sl No.", "Year", "Month", "Organisation", "Location", "No of Employee", "Amount", "Created By", "Created On", "Status", "Stage");

            fputcsv($file, $lineData);

            $sessionid = $_SESSION['ERP_SESS_ID'];
            $result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.approve_by='$sessionid' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$tabId' AND x.raise_prsn=z.id GROUP BY x.uniqueid");
            $total_amount = '';
            $i=1;
            while ($fetch = mysqli_fetch_object($result))
            {
                $slno = $i;
                $stat = $fetch->approval_status;
                $table = "hr_deduction_history";
                $fieldname = "dedctn_id";
                $refid = trim($fetch->uniqueid);
                $refcolmn = "approval_status";
                $getfield = "stage_remark";

                //for status...
                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }

                $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                //for data fetching...

                $date1 = $fetch->month;
                $year = date('Y', strtotime($date1));

                $date2 = $fetch->month;
                $month = date('F', strtotime($date2));

                $organisation = $fetch->organisation;
                $lname = $fetch->lname;
                $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                $chkempnoors = mysqli_fetch_object($chkempno);

                $no_of_emp = $chkempnoors->empno;

                $created_on = date('d-m-Y g:i A', strtotime($fetch->ddctn_date));
                $creator_name = $fetch->fullname;

                if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
                  $amount = $chkempnoors->sumverifiedamount;
                } else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
                  $amount = $chkempnoors->sumamount;
                } else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
                  $amount = $chkempnoors->sumamount;
                } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                  $amount = $chkempnoors->sumverifiedamount;
                } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
                  $amount = $chkempnoors->sumamount;
                } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                  $amount = $chkempnoors->sumappramount;
                } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
                  $amount = $chkempnoors->sumrchkamount;
                } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
                  $amount = '0';
                } else {
                  $amount = $chkempnoors->sumamount;
                }
                $total_amount += $chkempnoors->sumamount;
                $lineData = array($slno, $year, $month, $organisation, $lname, $no_of_emp, $amount, $creator_name, $created_on, $status, $data);
                fputcsv($file, $lineData);
                $i++;

            }
            $lineData2 = array('', '', '', '', '', '', 'Total Amount :- '.$total_amount,'' , '', '','' );
            fputcsv($file, $lineData2);
        }
    }


 fclose($file);
 readfile($filename);
 // deleting file
 unlink($filename);
exit();
}
?>
