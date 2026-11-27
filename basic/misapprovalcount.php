<?php 
if (session_id() == ""){
    session_start();
}?>
<?php require_once('config.php'); 

$empId = $_SESSION['ERP_SESS_ID'];

//Count Pending Observation
$sqlPendObserbRes = "SELECT 
    msupld.*, 
    a.fullname AS actualUploader, 
    b.fullname AS assignedUploader, 
    mml.mis_title, 
    hd.dept_name, 
    msl.mis_id, 
    msrl.schdule_id, 
    muol.observ_id AS doneObserv
FROM mis_uploded_laravel AS msupld
JOIN mis_schedule_laravel AS msl 
    ON msupld.schedule_id = msl.id
JOIN mis_schedule_role_laravel AS msrl 
    ON msrl.schdule_id = msl.id 
    AND msrl.user = '$empId'
JOIN mstr_emp AS a 
    ON msupld.uploader = a.id
JOIN mstr_emp AS b 
    ON msl.uploader = b.id
JOIN mis_master_laravel AS mml 
    ON msl.mis_id = mml.id
JOIN hr_department AS hd 
    ON mml.dept = hd.id
LEFT JOIN mis_upld_observation_laravel AS muol 
    ON muol.upld_id = msupld.id 
    AND muol.created_by = '$empId'
";
$result = mysqli_query($con, $sqlPendObserbRes);

$flagg = 0;
      



  while($row = mysqli_fetch_assoc($result)) {
    if($row['doneObserv'] == ''){
      $flagg++;
    }
}

$countPendingObser = $flagg;



//Count Pending Reply
$sqlPendingReply = "SELECT 
    muol.*, 
    mml.mis_title, 
    msl.sch_interval, 
    msupld.file, 
    hd.dept_name, 
    a.fullname AS observer,
    b.fullname AS a_uploader, 
    c.fullname AS o_uploader, 
    msupld.schedule_date, 
    msupld.created_at AS upldDate
FROM mis_upld_observation_laravel AS muol
JOIN mis_master_laravel AS mml 
    ON muol.mis_id = mml.id
JOIN mis_schedule_laravel AS msl 
    ON muol.mis_sch_id = msl.id
JOIN mis_uploded_laravel AS msupld 
    ON msupld.id = muol.upld_id
JOIN hr_department AS hd 
    ON hd.id = mml.dept
JOIN mstr_emp AS a 
    ON a.id = muol.created_by
JOIN mstr_emp AS b 
    ON b.id = msupld.uploader
JOIN mstr_emp AS c 
    ON c.id = msl.uploader
WHERE muol.reply_req = 1
  AND muol.resp_person = '$empId'
  AND muol.pend_stat = 0
";
$result = mysqli_query($con, $sqlPendingReply);

$flagg = 0;
      

  while($row = mysqli_fetch_assoc($result)) {
    
      $flagg++;
}

$countPendingReply = $flagg;




//Count Pending Reply Confirmation
$sqlPendingReplyCnf = "SELECT 
    muol.*, 
    mml.mis_title, 
    msl.sch_interval, 
    msupld.file, 
    hd.dept_name, 
    a.fullname AS observer,
    b.fullname AS a_uploader, 
    c.fullname AS o_uploader, 
    msupld.schedule_date, 
    msupld.created_at AS upldDate,
    moml.title
FROM mis_upld_observation_laravel AS muol
LEFT JOIN (
    SELECT morl1.*
    FROM mis_observation_reply_laravel AS morl1
    WHERE morl1.id = (
        SELECT MAX(morl2.id)
        FROM mis_observation_reply_laravel AS morl2
        WHERE morl2.observ_id = morl1.observ_id
    )
) AS morl
    ON morl.observ_id = muol.id
JOIN mis_master_laravel AS mml 
    ON muol.mis_id = mml.id
JOIN mis_schedule_laravel AS msl 
    ON muol.mis_sch_id = msl.id
JOIN mis_uploded_laravel AS msupld 
    ON msupld.id = muol.upld_id
JOIN hr_department AS hd 
    ON hd.id = mml.dept
JOIN mstr_emp AS a 
    ON a.id = muol.created_by
JOIN mstr_emp AS b 
    ON b.id = msupld.uploader
JOIN mstr_emp AS c 
    ON c.id = msl.uploader
JOIN mis_observation_master_laravel AS moml 
    ON moml.id = muol.observ_id
WHERE muol.reply_req = 1
  AND muol.created_by = '$empId'
  AND muol.pend_stat = 1
  AND morl.pend_stat = 0;
";
$result = mysqli_query($con, $sqlPendingReplyCnf);

$flagg = 0;
      

  while($row = mysqli_fetch_assoc($result)) {
    
      $flagg++;
}

$countPendingReplyCnf = $flagg;






//Count My MIS
$sqlMyMIS = "SELECT 
    ms.*, 
    a.fullname AS uploader,
    b.fullname AS creator,
    mml.mis_title,
    mml.format,
    mul.id AS UploadId,
    mul.file,
    mul.schedule_id,
    mul.created_at AS UploadDate
FROM mis_schedule_laravel AS ms
JOIN mstr_emp AS a 
    ON ms.uploader = a.id
JOIN mis_master_laravel AS mml 
    ON ms.mis_id = mml.id
JOIN mstr_emp AS b 
    ON mml.created_by = b.id
LEFT JOIN (
    SELECT mul1.id, mul1.file, mul1.schedule_id, mul1.created_at
    FROM mis_uploded_laravel AS mul1
    WHERE mul1.id = (
        SELECT MAX(mul2.id)
        FROM mis_uploded_laravel AS mul2
        WHERE mul2.schedule_id = mul1.schedule_id
    )
) AS mul
    ON mul.schedule_id = ms.id
WHERE ms.status = 1
  AND ms.uploader = '$empId'
ORDER BY ms.created_at DESC
";
$result = mysqli_query($con, $sqlMyMIS);

 $today = $over = 0;
      

  while($row = mysqli_fetch_assoc($result)) {
      
      if ($row['UploadDate'] == '') {
          $ldate = $row['start_date'];
        } else {
          $ldate = $row['UploadDate'];
        }
        $nxtDate = date('d-m-Y', strtotime('+'.$row['sch_interval'].' day', strtotime($ldate)));
        $date1 = date_create(date('d-m-Y'));
        $date2 = date_create($nxtDate);
        $diff = date_diff($date1, $date2);
        $diffVal = $diff->format("%r%a");
        if($diffVal == 0){
          $today = $today+1;
        }
        if($diffVal <= 0){
          $over = $over+1;
        }
    

}

$countMyMIS = $over;






//Count Master Data

// MIS Master records
$sqlMISMaster = "SELECT 
    mml.*, 
    hr.dept_name, 
    b.fullname, 
    masl.stage_title, 
    mmul.approval_stage AS UPDStage, 
    masl2.stage_title AS updStage, 
    mmhl.actionBy, 
    c.fullname AS actionByName
FROM mis_master_laravel AS mml
LEFT JOIN hr_department AS hr ON mml.dept = hr.id
LEFT JOIN mstr_emp AS b ON mml.created_by = b.id
LEFT JOIN mis_appr_stage_laravel AS masl ON mml.approval_stage = masl.id
LEFT JOIN mis_master_upd_laravel AS mmul ON mmul.mis_id = mml.id AND mmul.status = 0
LEFT JOIN (
    SELECT mmhl1.*
    FROM mis_master_hist_laravel AS mmhl1
    WHERE mmhl1.id = (
        SELECT MAX(mmhl2.id)
        FROM mis_master_hist_laravel AS mmhl2
        WHERE mmhl2.mis_master_id = mmhl1.mis_master_id
    )
) AS mmhl ON mmhl.mis_master_id = mml.id
LEFT JOIN mstr_emp AS c ON mmhl.actionBy = c.id
LEFT JOIN mis_appr_stage_laravel AS masl2 ON mmul.approval_stage = masl2.id
WHERE mml.status = 0
  OR mml.update_stat = 1
  OR (mml.status = 3 AND mmhl.actionBy = '$empId')
ORDER BY mml.created_at DESC";
$result1 = mysqli_query($con, $sqlMISMaster);

// Approvers for "mis-master"
$sqlMISMasterAppr = "SELECT 
    mis_appr_laravel.*, 
    a.fullname AS Approver
FROM mis_appr_laravel
JOIN mis_appr_stage_laravel 
    ON mis_appr_laravel.stage_id = mis_appr_stage_laravel.id
JOIN mstr_emp AS a 
    ON mis_appr_laravel.person_id = a.id
WHERE mis_appr_stage_laravel.stage_module = 'mis-master'
ORDER BY mis_appr_stage_laravel.stage_position ASC";
$result2 = mysqli_query($con, $sqlMISMasterAppr);


$stageToApprovers = [];
while ($approver = mysqli_fetch_assoc($result2)) {
    $stageId = $approver['stage_id'];
    $stageToApprovers[$stageId][] = $approver['person_id'];
}


$count = 0;
while ($dataList = mysqli_fetch_assoc($result1)) {
    $stageId = $dataList['approval_stage'];
    $status  = $dataList['status'];
    $update_stat = $dataList['update_stat'];

    if (isset($stageToApprovers[$stageId]) && in_array($empId, $stageToApprovers[$stageId])) {
        if ($status == 0 || $update_stat == 1 || $status == 3) {
            $count++;
        }
    }
}

$CountMISMaster = $count;




// MIS Schedule records
$sqlMISMaster = "SELECT 
    msl.*, 
    mml.mis_title, 
    a.fullname, 
    ab.fullname AS uploaderName, 
    masl.stage_title, 
    msul.approval_stage AS UPDStage, 
    masl2.stage_title AS updStage, 
    b.fullname AS actionByName
FROM mis_schedule_laravel AS msl
JOIN mis_master_laravel AS mml 
    ON msl.mis_id = mml.id
JOIN mstr_emp AS a 
    ON msl.created_by = a.id
JOIN mstr_emp AS ab 
    ON msl.uploader = ab.id
JOIN mis_appr_stage_laravel AS masl 
    ON msl.approval_stage = masl.id
LEFT JOIN mis_schedule_upd_laravel AS msul 
    ON msul.schedule_id = msl.id AND msul.status = 0
LEFT JOIN mis_appr_stage_laravel AS masl2 
    ON msul.approval_stage = masl2.id
LEFT JOIN (
    SELECT mshl1.*
    FROM mis_schedule_hist_laravel AS mshl1
    WHERE mshl1.id = (
        SELECT MAX(mshl2.id)
        FROM mis_schedule_hist_laravel AS mshl2
        WHERE mshl2.mis_schedule_id = mshl1.mis_schedule_id
    )
) AS mshl 
    ON mshl.mis_schedule_id = msl.id
JOIN mstr_emp AS b 
    ON mshl.actionBy = b.id
WHERE msl.status = 0
  OR msl.update_stat = 1
  OR (msl.status = 3 AND mshl.actionBy = '$empId')
ORDER BY msl.created_at DESC";
$result1 = mysqli_query($con, $sqlMISMaster);

// Approvers for "schefule-mis"
$sqlMISMasterAppr = "SELECT 
    mis_appr_laravel.*, 
    a.fullname AS Approver
FROM mis_appr_laravel
JOIN mis_appr_stage_laravel 
    ON mis_appr_laravel.stage_id = mis_appr_stage_laravel.id
JOIN mstr_emp AS a 
    ON mis_appr_laravel.person_id = a.id
WHERE mis_appr_stage_laravel.stage_module = 'schedule-mis'
ORDER BY mis_appr_stage_laravel.stage_position ASC";
$result2 = mysqli_query($con, $sqlMISMasterAppr);


$stageToApprovers = [];
while ($approver = mysqli_fetch_assoc($result2)) {
    $stageId = $approver['stage_id'];
    $stageToApprovers[$stageId][] = $approver['person_id'];
}


$count = 0;
while ($dataList = mysqli_fetch_assoc($result1)) {
    $stageId = $dataList['approval_stage'];
    $status  = $dataList['status'];
    $update_stat = $dataList['update_stat'];

    if (isset($stageToApprovers[$stageId]) && in_array($empId, $stageToApprovers[$stageId])) {
        if ($status == 0 || $update_stat == 1 || $status == 3) {
            $count++;
        }
    }
}

$CountMISSchedule = $count;



$totalMISCount = $countPendingObser + $countPendingReply + $countPendingReplyCnf + $countMyMIS + $CountMISMaster + $CountMISSchedule;

//echo '<span style="color: #FFF;">'.$total.'</span>';?>