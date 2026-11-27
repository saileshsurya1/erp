<?php
  $filename = "all_call_tracking_list.csv";
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    if(isset($_GET['action'])){
        $action = $_GET['action'];
    }
    if(isset($_GET['main_query'])){
        $main_query = $_GET['main_query'];
    }
    $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
    $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
    $srcname = isset($_GET['srcname']) ? $_GET['srcname'] : '';
    $jobtitle = isset($_GET['jobtitle']) ? $_GET['jobtitle'] : '';
    $searchexperience = isset($_GET['searchexperience']) ? $_GET['searchexperience'] : '';
    $srclocation = isset($_GET['srclocation']) ? $_GET['srclocation'] : '';
    $srcemail = isset($_GET['srcemail']) ? $_GET['srcemail'] : '';
    $srcjdno = isset($_GET['srcjdno']) ? $_GET['srcjdno'] : '';
    $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

      $created_on = date('Y-m-d');
    if($action == 'all_track_list'){

        $file = fopen($filename, "w");

        $lineData = array("Sl No","jd no", "Job Title", "Candidate Name", "Type", "Contact", "Email", "Experience", "Location", "CTC", "Remarks", "Requirement Source", "created Date", "created By", "Followup Status");

        fputcsv($file, $lineData);

        if(isset($_GET['query'])){
            $query = $_GET['query'];

            if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
            } else if ($newfrmDate !== 'null') {
                $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
            } else if ($newtoDate !== 'null') {
                $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
            }

            if ($srcname != '') {
                $query .= " AND `name` LIKE '%$srcname%'";
            }
            if ($jobtitle != '') {
                $query .= " AND y.`job_title` LIKE '%$jobtitle%'";
            }
            if ($searchexperience != '') {
                $query .= " AND x.`experience` LIKE '%$searchexperience%'";
            }
            if ($srclocation != '') {
                $query .= " AND `location` = '$srclocation'";
            }
            if ($srcemail != '') {
                $query .= " AND `email` LIKE '%$srcemail%'";
            }
            if ($srcjdno != '') {
                $query .= " AND `jd_no` LIKE '%$srcjdno%'";
            }
            if ($search_input_all != '') {
                $query .= " AND (`name` LIKE '%" . $search_input_all . "%' OR y.`job_title` LIKE '%" . $search_input_all . "%' OR x.`experience` LIKE '%" . $search_input_all . "%' OR `email` LIKE '%" . $search_input_all . "%' OR `jd_no` LIKE '%" . $search_input_all . "%' OR x.`contact` LIKE '%" . $search_input_all . "%' OR `location` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
            }
            $sortby = " ORDER BY x.created_on DESC ";
            $query .= $sortby;
            $result = mysqli_query($con,$query);
        } else {
            $result = mysqli_query($con, "SELECT x.* FROM `hr_call_tracking` x INNER JOIN `hr_job_description` y ON x.jd_no = y.jdno WHERE x.`inserted_by`= '" .$_SESSION['ERP_SESS_ID']. "' AND y.`status_for_approve` != '6' ORDER BY x.created_on DESC");
        }

        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $jd_no = $fetch->jd_no;
            $job_title = $fetch->job_title;
            $name = $fetch->name;
            $qry = mysqli_query($con, "SELECT email, contact FROM hr_call_tracking WHERE contact = '" . $fetch->contact . "' AND email = '" . $fetch->email . "'");
            if (mysqli_num_rows($qry) > 1) {
                $cand_type = 'Exist';
            } else {
                $cand_type = 'New';
            }
            $contact = $fetch->contact;
            $email = $fetch->email;
            $experience = $fetch->experience;
            $ctc = $fetch->ctc;
            $remarks = $fetch->remarks;
            $created_on = date('d-m-Y g:i A', strtotime($fetch->created_on));

            $lctn_qry = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch->location);
            if(mysqli_num_rows($lctn_qry) > 0){
                $lctn_ftch = mysqli_fetch_object($lctn_qry);
                $lctn_name = $lctn_ftch->lname;
            } else {
                $lctn_name = $fetch->location;
            }

            $mstr_type_data =mysqli_query ($con , "SELECT `mstr_type_value` FROM `master_type_dtls` WHERE `id`='".$fetch->mstr_type_dtl_id."'");
            $res_mstr_data = mysqli_fetch_object($mstr_type_data);
            $mstr_data = $res_mstr_data->mstr_type_value;

            $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->inserted_by'");
            $ftchnmres = mysqli_fetch_object($ftchnmqry);
            $emp_name = $ftchnmres->fullname;
            $sts_qry = mysqli_query($con, "SELECT `followup_status` FROM `hr_call_tracking_followup` WHERE `follow_up_id` = '$fetch->id' ORDER BY id DESC LIMIT 1");
            if(mysqli_num_rows($sts_qry) > 0){
                $sts_ftch = mysqli_fetch_object($sts_qry);
                $followup_status = $sts_ftch->followup_status;
            } else {
                $followup_status = '';
            }
            $lineData = array($slno, $jd_no, $job_title, $name, $cand_type, $contact, $email, $experience, $lctn_name, $ctc, $remarks, $mstr_data, $created_on, $emp_name, $followup_status);
            fputcsv($file, $lineData);


            $i++;
        }
    }
    if($action == 'call_track_followup_list'){
        $file = fopen($filename, "w");

        $lineData = array("Sl No","jd no", "Job Title", "Candidate Name", "Type", "Contact", "Email", "Experience", "Location", "CTC", "Remarks", "Requirement Source", "created Date", "created By", "Followup Status");

        fputcsv($file, $lineData);

        if(isset($_GET['query']) && !isset($_GET['main_query'])){

            $query = $_GET['query'];

            if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                $query .= " AND z.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
            } else if ($newfrmDate !== 'null') {
                $query .= " AND z.`created_on` LIKE '%$newfrmDate%'";
            } else if ($newtoDate !== 'null') {
                $query .= " AND z.`created_on` LIKE '%$newtoDate%'";
            }

            if ($srcname != '') {
                $query .= " AND z.`name` LIKE '%$srcname%'";
            }
            if ($jobtitle != '') {
                $query .= " AND z.`job_title` LIKE '%$jobtitle%'";
            }
            if ($searchexperience != '') {
                $query .= " AND z.`experience` LIKE '%$searchexperience%'";
            }
            if ($srclocation != '') {
                $query .= " AND z.`location` = '$srclocation'";
            }
            if ($srcemail != '') {
                $query .= " AND z.`email` LIKE '%$srcemail%'";
            }
            if ($srcjdno != '') {
                $query .= " AND z.`jd_no` LIKE '%$srcjdno%'";
            }
            if ($search_input_all != '') {
                $query .= " AND (`name` LIKE '%" . $search_input_all . "%' OR y.`job_title` LIKE '%" . $search_input_all . "%' OR z.`experience` LIKE '%" . $search_input_all . "%' OR `email` LIKE '%" . $search_input_all . "%' OR `jd_no` LIKE '%" . $search_input_all . "%' OR z.`contact` LIKE '%" . $search_input_all . "%' OR `location` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(z.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR m.`fullname` LIKE '%" . $search_input_all . "%')";
            }
            $grp_by = " GROUP BY z.`id`";
            $query .= $grp_by;
            $sortby = " ORDER BY z.created_on DESC ";
            $query .= $sortby;
            $result = mysqli_query($con,$query);
        } else {
            $grp_by = " GROUP BY z.`id`";
            $query .= $grp_by;
            $sortby = " ORDER BY z.created_on DESC ";
            $result = mysqli_query($con, $main_query);
        }

        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $jd_no = $fetch->jd_no;
            $job_title = $fetch->job_title;
            $name = $fetch->name;
            $qry = mysqli_query($con, "SELECT email, contact FROM hr_call_tracking WHERE contact = '" . $fetch->contact . "' AND email = '" . $fetch->email . "'");
            if (mysqli_num_rows($qry) > 1) {
                $cand_type = 'Exist';
            } else {
                $cand_type = 'New';
            }
            $contact = $fetch->contact;
            $email = $fetch->email;
            $experience = $fetch->experience;
            $ctc = $fetch->ctc;
            $remarks = $fetch->remarks;
            $created_on = date('d-m-Y g:i A', strtotime($fetch->created_on));

            $lctn_qry = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch->location);
            if(mysqli_num_rows($lctn_qry) > 0){
                $lctn_ftch = mysqli_fetch_object($lctn_qry);
                $lctn_name = $lctn_ftch->lname;
            } else {
                $lctn_name = $fetch->location;
            }

            $mstr_type_data =mysqli_query ($con , "SELECT `mstr_type_value` FROM `master_type_dtls` WHERE `id`='".$fetch->mstr_type_dtl_id."'");
            $res_mstr_data = mysqli_fetch_object($mstr_type_data);
            $mstr_data = $res_mstr_data->mstr_type_value;

            $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->inserted_by'");
            $ftchnmres = mysqli_fetch_object($ftchnmqry);
            $emp_name = $ftchnmres->fullname;
            $sts_qry = mysqli_query($con, "SELECT `followup_status` FROM `hr_call_tracking_followup` WHERE `follow_up_id` = '$fetch->id' ORDER BY id DESC LIMIT 1");
            if(mysqli_num_rows($sts_qry) > 0){
                $sts_ftch = mysqli_fetch_object($sts_qry);
                $followup_status = $sts_ftch->followup_status;
            } else {
                $followup_status = '';
            }
            $lineData = array($slno, $jd_no, $job_title, $name, $cand_type, $contact, $email, $experience, $lctn_name, $ctc, $remarks, $mstr_data, $created_on, $emp_name, $followup_status);
            fputcsv($file, $lineData);
            $i++;
        }
    }

fclose($file);
readfile($filename);

// Deleting file after download
unlink($filename);
exit();

?>