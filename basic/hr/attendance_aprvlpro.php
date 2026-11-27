
<?php
require_once "../auth.php";
require_once "../config.php";
$page_id = $_GET["pg_id"];
$btn_id = $_GET["btn_id"];
$adate = $_GET["date"];
$type2 = $_GET["type"];
$row_id = $_GET["row_id"]; //master table id...
$dept = $_GET["dept"];
$emp_id = $_SESSION["ERP_SESS_ID"];
date_default_timezone_set("Asia/Kolkata");
$ctime = date("Y-m-d H:i:s");

$chkdtls = mysqli_query(
    $con,
    "SELECT x.*, y.reporting_person FROM `hr_attendance_mstr` x, `hr_employee_service_register` y WHERE x.`srvc_reg_id`=y.id AND x.`mstr_emp_id`='$row_id' AND x.`pdate`='$adate'"
);
$chkdtlsrs = mysqli_fetch_object($chkdtls);
if ($type2 == "in") {
    
    //Repoting authority updation.........
    if ($chkdtlsrs->in_app_status == "0") {
        //echo 'hkl';
        if ($btn_id == "app") {
            

            $name = $_GET["name"];
            $array1 = explode(",", $name);
            $exact_time = $array1[0];
            $message = $array1[1];
            //echo $message;
            //This section is used for update approval data with edited manual in time......
            $superadmin = ["42"];
            if (in_array($chkdtlsrs->reporting_person, $superadmin)) {
                if ($exact_time != "") {
                    $ointime = $exact_time;
                    //Late Come calculation...
                    //Fetching office out time if present in db.
                    $ftchmintm = mysqli_query(
                        $con,
                        "SELECT y.`in_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                    );
                    $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                    $ofcintime = date(
                        "H:i:s",
                        strtotime($ftchmintmrs->in_time)
                    );

                    if ($ointime > $ofcintime) {
                        $ointime1 = new DateTime($ofcintime);
                        $manual_in1 = new DateTime($ointime);
                        $differencelate = $ointime1->diff($manual_in1);
                        $lateby = $differencelate->format("%H:%I:%S");
                    } else {
                        $lateby = "00:00:00";
                    }

                    $updeptappin = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `p_in_time`='00:00:00', `m_in_time`='$exact_time', `in_status`='2',`in_app_status`='3', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime',`dept_appr_msgin`='$message',`hr_appr_by_in`='$emp_id', `hr_appr_time_in`='$ctime', `hr_appr_msgin`='$message', `latecome`='$lateby'  WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );

                    $inserthis = mysqli_query(
                        $con,
                        "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','3','2','$message','$emp_id','$ctime','1')"
                    );
                } else {
                    //This section is used for update approval data only......
                    //echo '8';

                    $ointime = $chkdtlsrs->m_in_time;
                    //Late Come calculation...
                    //Fetching office out time if present in db.
                    $ftchmintm = mysqli_query(
                        $con,
                        "SELECT y.`in_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                    );
                    $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                    $ofcintime = date(
                        "H:i:s",
                        strtotime($ftchmintmrs->in_time)
                    );

                    if ($ointime > $ofcintime) {
                        $ointime1 = new DateTime($ofcintime);
                        $manual_in1 = new DateTime($ointime);
                        $differencelate = $ointime1->diff($manual_in1);
                        $lateby = $differencelate->format("%H:%I:%S");
                    } else {
                        $lateby = "00:00:00";
                    }
                    $updeptappin = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `p_in_time`='00:00:00',`in_status`='2',`in_app_status`='3', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime',`dept_appr_msgin`='$message',`hr_appr_by_in`='$emp_id', `hr_appr_time_in`='$ctime', `hr_appr_msgin`='$message', `latecome`='$lateby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );

                    $inserthis = mysqli_query(
                        $con,
                        "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','3','2','$message','$emp_id','$ctime','1')"
                    );
                }

                //Updating OUT data if present in bio table.............

                //Fetch updated in time for the day....
                $ftchupdtintm = mysqli_query(
                    $con,
                    "SELECT `m_in_time` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$row_id' AND `pdate`='$adate'"
                );
                $ftchupdtintmrs = mysqli_fetch_object($ftchupdtintm);
                if ($updeptappin) {
                    //Fetching office out time if present in db.
                    $ftchmintm = mysqli_query(
                        $con,
                        "SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                    );
                    // echo "SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$indate' AND y.`office`='$ftchattdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1";
                    $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                    //----------------------------------------fetching office od out time from od master.
                    $ftchodout = mysqli_query(
                        $conn,
                        "SELECT `out_time` FROM `hr_od` WHERE `office`='$chkdtlsrs->loc_id' AND `dated`='$adate' ORDER BY `dated` DESC LIMIT 1"
                    );
                    $ftchodoutrw = mysqli_fetch_object($ftchodout);
                    $ftchodoutrs = mysqli_fetch_object($ftchodout);
                    // echo "SELECT `out_time` FROM `hr_od` WHERE `office`='$ftchattdtlsrs->loc_id' AND `dated`='$indate' ORDER BY `dated` DESC LIMIT 1";

                    $mintime = $ftchupdtintmrs->m_in_time;

                    if ($ftchodoutrw > 0) {
                        $ooutm = $ftchodoutrs->out_time;
                    } else {
                        $ooutm = $ftchmintmrs->out_time;
                    }
                    $ooutmfrmt = date("H:i:s", strtotime($ooutm));

                    //Getting out time from bio table if present.
                    $getouttime = mysqli_query(
                        $con,
                        "SELECT DISTINCT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE userid='$row_id' AND DATE(attend_time)='$adate' AND TIME(attend_time) = (SELECT MAX(TIME(attend_time)) AS outtime FROM hr_attend_bio WHERE userid='$row_id' AND DATE(attend_time)='$adate') AND TIME(attend_time) > '$mintime'"
                    );
                    //echo "SELECT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE TIME(attend_time)>'$ftchmintmrs->m_in_time' AND userid='$mstr_emp_id6' AND DATE(attend_time)='$indate6'";
                    //echo "SELECT DISTINCT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE userid='$mstr_emp_id' AND DATE(attend_time)='$indate' AND TIME(attend_time) = (SELECT MAX(TIME(attend_time)) AS outtime FROM hr_attend_bio WHERE userid='$mstr_emp_id' AND DATE(attend_time)='$indate') AND TIME(attend_time) > '$indate'";

                    $getouttimerw = mysqli_num_rows($getouttime);
                    $getouttimers = mysqli_fetch_object($getouttime);
                    //If out time present update in attendance master....
                    if ($getouttimerw > 0) {
                        $outm = $getouttimers->ottime;
                        // if the employee IN time is greater than office IN time then only lateby time will be countable.
                        if ($outm < $ooutmfrmt) {
                            $oouttime = new DateTime($ooutmfrmt);
                            $manual_out2 = new DateTime($outm);
                            $difference2 = $manual_out2->diff($oouttime);
                            $earlyby = $difference2->format("%H:%I:%S");
                        } else {
                            $earlyby = "00:00:00";
                        }

                        //Work duration for the day.
                        $outtmr = new DateTime($outm);
                        $intmr = new DateTime($mintime);
                        $duration = $intmr->diff($outtmr);
                        $durationr =
                            $duration->format("%h") .
                            " Hrs " .
                            $duration->format("%i") .
                            " Min";

                        $upout = "UPDATE `hr_attendance_mstr` SET `p_out_time`='$outm',`out_status`='1',`out_app_status`='1', `earlyleave`='$earlyby', `duration`='$durationr' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'";
                        $con->query($upout);
                        // echo mysqli_error($con);
                        //echo $upout;
                    }
                }

                //Updating OUT data if present in bio table ends here.............
                //Updating OUTSTATION data if currently opened......................
                if ($updeptappin) {
                    //echo '9';
                    $intimendt = [$adate, $ftchupdtintmrs->m_in_time];
                    $intimenddt = implode(" ", $intimendt);
                    $chkod = mysqli_query(
                        $con,
                        "SELECT MAX(id) AS id,`hr_outstation_duty`.* FROM `hr_outstation_duty` WHERE `p_name`='$row_id' AND `intime`<'$intimenddt' AND `outtime`='0000-00-00 00:00:00' AND `od_status`='Approved'"
                    );
                    $chkodrw = mysqli_num_rows($chkod);
                    $chkodrs = mysqli_fetch_object($chkod);
                    if ($chkodrw > 0) {
                        //echo '7';
                        //Calculate od duration.....
                        $outtmr = new DateTime($intimenddt);
                        $intmr = new DateTime($chkodrs->intime);
                        $duration = $intmr->diff($outtmr);
                        $durationr =
                            $duration->format("%h") .
                            " Hrs " .
                            $duration->format("%i") .
                            " Min";
                        //Fetching office out time if present in db or manual in time.
                        $ftchmintm = mysqli_query(
                            $con,
                            "SELECT y.`out_time` FROM `hr_timing` y WHERE AND y.`dated` < '$indate6' AND y.`office`='$slctinapprs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                        );
                        //echo mysqli_error($con);
                        $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                        //----------------------------------------fetching office od out time from od master.
                        $ftchodout = mysqli_query(
                            $conn,
                            "SELECT `out_time` FROM `hr_od` WHERE `office`='$slctinapprs->loc_id' AND `dated`='$indate6' ORDER BY `dated` DESC LIMIT 1"
                        );
                        $ftchodoutrw = mysqli_fetch_object($ftchodout);
                        $ftchodoutrs = mysqli_fetch_object($ftchodout);

                        if ($ftchodoutrw > 0) {
                            $ooutm = $ftchodoutrs->out_time;
                        } else {
                            $ooutm = $ftchmintmrs->out_time;
                        }
                        $ooutmfrmt = date("H:i:s", strtotime($ooutm));
                        //Checking before or after office time....
                        if (
                            $ftchupdtintmrs->m_in_time == $ooutmfrmt ||
                            $ftchupdtintmrs->m_in_time > $ooutmfrmt
                        ) {
                            $ofc_outtime = "After";
                        } else {
                            $ofc_outtime = "Before";
                        }

                        //echo "UPDATE `hr_oustation_duty` SET `outtime`='$intimenddt' AND `ofc_outtime`='$ofc_outtime' AND `duration`='$durationr' AND `outtime_status`='Approved' WHERE `id`='$chkodrs->id'";
                        //Updating od out time......
                        $updtodout = mysqli_query(
                            $con,
                            "UPDATE `hr_outstation_duty` SET `outtime`='$intimenddt',`ofc_outtime`='$ofc_outtime',`duration`='$durationr',`outtime_status`='Approved' WHERE `id`='$chkodrs->id'"
                        );
                        //echo mysqli_error($con);
                    }
                }
                //Updating OUTSTATION data if currently opened ends......................
            } else {
                if ($exact_time != "") {
                    $ointime = $exact_time;
                    //Late Come calculation...
                    //Fetching office out time if present in db.
                    $ftchmintm = mysqli_query(
                        $con,
                        "SELECT y.`in_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                    );
                    $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                    $ofcintime = date(
                        "H:i:s",
                        strtotime($ftchmintmrs->in_time)
                    );

                    if ($ointime > $ofcintime) {
                        $ointime1 = new DateTime($ofcintime);
                        $manual_in1 = new DateTime($ointime);
                        $differencelate = $ointime1->diff($manual_in1);
                        $lateby = $differencelate->format("%H:%I:%S");
                    } else {
                        $lateby = "00:00:00";
                    }
                    $updeptappin = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `m_in_time`='$exact_time', `in_app_status`='2', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime',`dept_appr_msgin`='$message', `latecome`='$lateby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );

                    $inserthis = mysqli_query(
                        $con,
                        "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','2','1','$message','$emp_id','$ctime','1')"
                    );
                } else {
                    //This section is used for update approval data only......
                    //echo '8';
                    $ointime = $chkdtlsrs->m_in_time;
                    //Late Come calculation...
                    //Fetching office out time if present in db.
                    $ftchmintm = mysqli_query(
                        $con,
                        "SELECT y.`in_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                    );
                    $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                    $ofcintime = date(
                        "H:i:s",
                        strtotime($ftchmintmrs->in_time)
                    );

                    if ($ointime > $ofcintime) {
                        $ointime1 = new DateTime($ofcintime);
                        $manual_in1 = new DateTime($ointime);
                        $differencelate = $ointime1->diff($manual_in1);
                        $lateby = $differencelate->format("%H:%I:%S");
                    } else {
                        $lateby = "00:00:00";
                    }
                    $updeptappin = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `in_app_status`='2', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime',`dept_appr_msgin`='$message', `latecome`='$lateby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );

                    $inserthis = mysqli_query(
                        $con,
                        "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','2','1','$message','$emp_id','$ctime','1')"
                    );
                }
            }
        } elseif ($btn_id == "can") {
            $superadmin = ["42"];
            $deptcanmsg = $_GET["msg"];

            if (
                $chkdtlsrs->reporting_person == $superadmin &&
                $chkdtlsrs->in_status == "3"
            ) {
                $updeptcanin = mysqli_query(
                    $con,
                    "UPDATE `hr_attendance_mstr` SET `in_status`='1',`in_app_status`='1', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime', `dept_appr_msgin`='$deptcanmsg',`hr_appr_by_in`='$emp_id', `hr_appr_time_in`='$ctime', `hr_appr_msgin`='$deptcanmsg' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'"
                );

                $inserthis = mysqli_query(
                    $con,
                    "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','5','1','$deptcanmsg','$emp_id','$ctime','1')"
                );
                //echo mysqli_error($con);
            } elseif (
                $chkdtlsrs->reporting_person == $superadmin &&
                $chkdtlsrs->in_status == "2"
            ) {
                $updeptcanin = mysqli_query(
                    $con,
                    "UPDATE `hr_attendance_mstr` SET `in_app_status`='5', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime', `dept_appr_msgin`='$deptcanmsg',`hr_appr_by_in`='$emp_id', `hr_appr_time_in`='$ctime', `hr_appr_msgin`='$deptcanmsg' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'"
                );

                $inserthis = mysqli_query(
                    $con,
                    "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','5','1','$deptcanmsg','$emp_id','$ctime','1')"
                );
                //echo mysqli_error($con);
            } elseif (
                $chkdtlsrs->reporting_person != $superadmin &&
                $chkdtlsrs->in_status == "3"
            ) {
                $updeptcanin = mysqli_query(
                    $con,
                    "UPDATE `hr_attendance_mstr` SET `in_status`='1',`in_app_status`='1', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime', `dept_appr_msgin`='$deptcanmsg' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'"
                );

                $inserthis = mysqli_query(
                    $con,
                    "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','4','1','$deptcanmsg','$emp_id','$ctime','1')"
                );
                //echo mysqli_error($con);
            } elseif (
                $chkdtlsrs->reporting_person != $superadmin &&
                $chkdtlsrs->in_status == "2"
            ) {
                $updeptcanin = mysqli_query(
                    $con,
                    "UPDATE `hr_attendance_mstr` SET `in_app_status`='4', `dept_appr_by_in`='$emp_id', `dept_appr_time_in`='$ctime', `dept_appr_msgin`='$deptcanmsg' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'"
                );

                $inserthis = mysqli_query(
                    $con,
                    "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','4','1','$deptcanmsg','$emp_id','$ctime','1')"
                );
                //echo mysqli_error($con);
            }
        }
    } elseif ($chkdtlsrs->in_app_status == "2") {
        if ($btn_id == "app") {
            $name = $_GET["name"];
            $array1 = explode(",", $name);
            $exact_time = $array1[0];
            $messageinhr = $array1[1];
            $ointime = $chkdtlsrs->m_in_time;
            //Late Come calculation......................
            //Fetching office out time if present in db.
            $ftchmintm = mysqli_query(
                $con,
                "SELECT y.`in_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
            );
            $ftchmintmrs = mysqli_fetch_object($ftchmintm);
            $ofcintime = date("H:i:s", strtotime($ftchmintmrs->in_time));

            if ($ointime > $ofcintime) {
                $ointime1 = new DateTime($ofcintime);
                $manual_in1 = new DateTime($ointime);
                $differencelate = $ointime1->diff($manual_in1);
                $lateby = $differencelate->format("%H:%I:%S");
            } else {
                $lateby = "00:00:00";
            }

            //Late Come calculation ends......................
            $uphrappin = mysqli_query(
                $con,
                "UPDATE `hr_attendance_mstr` SET `p_in_time`='00:00:00',`in_app_status`='3', `hr_appr_by_in`='$emp_id', `hr_appr_time_in`='$ctime', `hr_appr_msgin`='$messageinhr', `latecome`='$lateby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
            );

            $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','3','2','$messageinhr','$emp_id','$ctime','1')"
            );

            //Updating OUT data if present in bio table.............

            //Fetch updated in time for the day....
            $ftchupdtintm = mysqli_query(
                $con,
                "SELECT `m_in_time` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$row_id' AND `pdate`='$adate'"
            );
            $ftchupdtintmrs = mysqli_fetch_object($ftchupdtintm);

            //Fetching office out time if present in db.
            $ftchmintm = mysqli_query(
                $con,
                "SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
            );
            // echo "SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$indate' AND y.`office`='$ftchattdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1";
            $ftchmintmrs = mysqli_fetch_object($ftchmintm);
            //----------------------------------------fetching office od out time from od master.
            $ftchodout = mysqli_query(
                $conn,
                "SELECT `out_time` FROM `hr_od` WHERE `office`='$chkdtlsrs->loc_id' AND `dated`='$adate' ORDER BY `dated` DESC LIMIT 1"
            );
            $ftchodoutrw = mysqli_fetch_object($ftchodout);
            $ftchodoutrs = mysqli_fetch_object($ftchodout);
            // echo "SELECT `out_time` FROM `hr_od` WHERE `office`='$ftchattdtlsrs->loc_id' AND `dated`='$indate' ORDER BY `dated` DESC LIMIT 1";

            $mintime = $ftchupdtintmrs->m_in_time;

            if ($ftchodoutrw > 0) {
                $ooutm = $ftchodoutrs->out_time;
            } else {
                $ooutm = $ftchmintmrs->out_time;
            }
            $ooutmfrmt = date("H:i:s", strtotime($ooutm));

            //Getting out time from bio table if present.
            $getouttime = mysqli_query(
                $con,
                "SELECT DISTINCT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE userid='$row_id' AND DATE(attend_time)='$adate' AND TIME(attend_time) = (SELECT MAX(TIME(attend_time)) AS outtime FROM hr_attend_bio WHERE userid='$row_id' AND DATE(attend_time)='$adate') AND TIME(attend_time) > '$mintime'"
            );
            //echo "SELECT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE TIME(attend_time)>'$ftchmintmrs->m_in_time' AND userid='$mstr_emp_id6' AND DATE(attend_time)='$indate6'";
            //echo "SELECT DISTINCT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE userid='$mstr_emp_id' AND DATE(attend_time)='$indate' AND TIME(attend_time) = (SELECT MAX(TIME(attend_time)) AS outtime FROM hr_attend_bio WHERE userid='$mstr_emp_id' AND DATE(attend_time)='$indate') AND TIME(attend_time) > '$indate'";

            $getouttimerw = mysqli_num_rows($getouttime);
            $getouttimers = mysqli_fetch_object($getouttime);
            //If out time present update in attendance master....
            if ($getouttimerw > 0) {
                $outm = $getouttimers->ottime;
                // if the employee IN time is greater than office IN time then only lateby time will be countable.
                if ($outm < $ooutmfrmt) {
                    $oouttime = new DateTime($ooutmfrmt);
                    $manual_out2 = new DateTime($outm);
                    $difference2 = $manual_out2->diff($oouttime);
                    $earlyby = $difference2->format("%H:%I:%S");
                } else {
                    $earlyby = "00:00:00";
                }
                //echo $earlyby;

                //Work duration for the day.
                $outtmr = new DateTime($outm);
                $intmr = new DateTime($mintime);
                $duration = $intmr->diff($outtmr);
                $durationr =
                    $duration->format("%h") .
                    " Hrs " .
                    $duration->format("%i") .
                    " Min";

                //echo $durationr;

                $upout = "UPDATE `hr_attendance_mstr` SET `p_out_time`='$outm',`out_status`='1',`out_app_status`='1', `earlyleave`='$earlyby', `duration`='$durationr' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'";
                $con->query($upout);

                //echo $upout;
            }

            //Updating OUT data if present in bio table ends here.............
            //Updating OUTSTATION data if currently opened......................

            //echo '9';
            $intimendt = [$adate, $ftchupdtintmrs->m_in_time];
            $intimenddt = implode(" ", $intimendt);
            $chkod = mysqli_query(
                $con,
                "SELECT MAX(id) AS id,`hr_outstation_duty`.* FROM `hr_outstation_duty` WHERE `p_name`='$row_id' AND `intime`<'$intimenddt' AND `outtime`='0000-00-00 00:00:00' AND `od_status`='Approved'"
            );
            $chkodrw = mysqli_num_rows($chkod);
            $chkodrs = mysqli_fetch_object($chkod);
            if ($chkodrw > 0) {
                //echo '7';
                //Calculate od duration.....
                $outtmr = new DateTime($intimenddt);
                $intmr = new DateTime($chkodrs->intime);
                $duration = $intmr->diff($outtmr);
                $durationr =
                    $duration->format("%h") .
                    " Hrs " .
                    $duration->format("%i") .
                    " Min";
                //Fetching office out time if present in db or manual in time.
                $ftchmintm = mysqli_query(
                    $con,
                    "SELECT y.`out_time` FROM `hr_timing` y WHERE AND y.`dated` < '$indate6' AND y.`office`='$slctinapprs->loc_id' ORDER BY y.dated DESC LIMIT 1"
                );
                //echo mysqli_error($con);
                $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                //----------------------------------------fetching office od out time from od master.
                $ftchodout = mysqli_query(
                    $conn,
                    "SELECT `out_time` FROM `hr_od` WHERE `office`='$slctinapprs->loc_id' AND `dated`='$indate6' ORDER BY `dated` DESC LIMIT 1"
                );
                $ftchodoutrw = mysqli_fetch_object($ftchodout);
                $ftchodoutrs = mysqli_fetch_object($ftchodout);

                if ($ftchodoutrw > 0) {
                    $ooutm = $ftchodoutrs->out_time;
                } else {
                    $ooutm = $ftchmintmrs->out_time;
                }
                $ooutmfrmt = date("H:i:s", strtotime($ooutm));
                //Checking before or after office time....
                if (
                    $ftchupdtintmrs->m_in_time == $ooutmfrmt ||
                    $ftchupdtintmrs->m_in_time > $ooutmfrmt
                ) {
                    $ofc_outtime = "After";
                } else {
                    $ofc_outtime = "Before";
                }

                //echo "UPDATE `hr_oustation_duty` SET `outtime`='$intimenddt' AND `ofc_outtime`='$ofc_outtime' AND `duration`='$durationr' AND `outtime_status`='Approved' WHERE `id`='$chkodrs->id'";
                //Updating od out time......
                $updtodout = mysqli_query(
                    $con,
                    "UPDATE `hr_outstation_duty` SET `outtime`='$intimenddt',`ofc_outtime`='$ofc_outtime',`duration`='$durationr',`outtime_status`='Approved' WHERE `id`='$chkodrs->id'"
                );
                //echo mysqli_error($con);
            }

            //Updating OUTSTATION data if currently opened ends......................
        } 
        elseif ($btn_id == "can") {
            $messageouthr = $_GET["msg"];
            $uphrcanin = mysqli_query(
                $con,
                "UPDATE `hr_attendance_mstr` SET `in_app_status`='5', `hr_appr_by_in`='$emp_id', `hr_appr_time_in`='$ctime', `hr_appr_msgin` = '$messageouthr' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
            );
            
            $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','in','5','2','$messageouthr','$emp_id','$ctime','1')"
            );

        }
    }
} elseif ($type2 == "out") {
    if ($chkdtlsrs->out_app_status == "0") {
        if ($btn_id == "app") {
            $name2 = $_GET["name"];
            $array2 = explode(",", $name2);
            $exact_time2 = $array2[0];

            $message2 = $array2[1];
            //echo $message;

            $timearray = [$adate, $exact_time2];
            $exact_out_time = implode(" ", $timearray);

            //Getting office out time.......
            $fetchoouttm = mysqli_query(
                $con,
                "SELECT y.`out_time` FROM `hr_timing` y WHERE AND y.`dated` < '$adate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1"
            );
            $fetchoouttmrs = mysqli_fetch_object($fetchoouttm);
            //Getting office out time from od master...

            $ftchodoutm = mysqli_query(
                $conn,
                "SELECT `out_time` FROM `hr_od` WHERE `office`='$chkdtlsrs->loc_id' AND `dated`='$adate' ORDER BY `dated` DESC LIMIT 1"
            );
            $ftchodoutrw = mysqli_num_rows($ftchodoutm);
            $ftchodoutrs = mysqli_fetch_object($ftchodoutm);

            //Getting in time...
            if ($chkdtlsrs->p_in_time != "00:00:00") {
                $intm = $chkdtlsrs->p_in_time;
            } elseif ($chkdtlsrs->m_in_time != "00:00:00") {
                $intm = $chkdtlsrs->m_in_time;
            }

            //Getting office out time.....
            if ($ftchodoutrw > 0) {
                $oouttm = date("H:i:s", strtotime($ftchodoutrs->out_time));
            } else {
                $oouttm = date("H:i:s", strtotime($fetchoouttmrs->out_time));
            }

            $ofcout = date("H:i:s", strtotime($oouttm));
            //Getting out time.........
            if ($exact_time2 != "") {
                $outtm = date("H:i:s", strtotime($exact_out_time));
            } else {
                $outtm = date("H:i:s", strtotime($chkdtlsrs->m_out_time));
            }

            if ($outtm < $ofcout) {
                $ofouttime = new DateTime($ofcout);
                $manual_outa = new DateTime($outtm);
                $differencea = $manual_outa->diff($ofouttime);
                $earlyby = $differencea->format("%H:%I:%S");
            } else {
                $earlyby = "00:00:00";
            }
            $outtm;
            $intm;
            //Work duration for the day.
            $outtmdr = new DateTime($outtm);
            $intmdr = new DateTime($intm);
            $durationa = $intmdr->diff($outtmdr);
            $durationdr =
                $durationa->format("%h") .
                " Hrs " .
                $durationa->format("%i") .
                " Min";

            $superadmin = ["42"];
            if ($chkdtlsrs->reporting_person == $superadmin) {
                //Updating final approval details with edited time.........
                if ($exact_time2 != "") {
                    $updeptappout = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `m_out_time`='$exact_out_time', `out_app_status`='3', `dept_appr_by_out`='$emp_id', `dept_appr_time_out`='$ctime', `dept_appr_msgout`='$message2',, `hr_appr_by_out`='$emp_id', `hr_appr_time_out`='$ctime', `hr_appr_msgout`='$message2',`duration`='$durationdr',`earlyleave`='$earlyby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );
                    
                    $inserthis = mysqli_query(
                  $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','3','2','$message2','$emp_id','$ctime','1')"
            );
                    
                }
                //Updating final approval details......
                else {
                    $updeptappout = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `out_app_status`='3', `dept_appr_by_out`='$emp_id', `dept_appr_time_out`='$ctime', `dept_appr_msgout`='$message2', `hr_appr_by_out`='$emp_id', `hr_appr_time_out`='$ctime', `hr_appr_msgout`='$message2',`duration`='$durationdr',`earlyleave`='$earlyby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );
                    
                    $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','3','2','$message2','$emp_id','$ctime','1')"
            );
                }
            } else {
                //Updating departmental approval details with edited time.........
                if ($exact_time2 != "") {
                    $updeptappout = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `m_out_time`='$exact_out_time', `out_app_status`='2', `dept_appr_by_out`='$emp_id', `dept_appr_time_out`='$ctime', `dept_appr_msgout`='$message2',`duration`='$durationdr',`earlyleave`='$earlyby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );
                    
                    $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','2','1','$message2','$emp_id','$ctime','1')"
            );
                }
                //Updating departmental approval details......
                else {
                    $updeptappout = mysqli_query(
                        $con,
                        "UPDATE `hr_attendance_mstr` SET `out_app_status`='2', `dept_appr_by_out`='$emp_id', `dept_appr_time_out`='$ctime', `dept_appr_msgout`='$message2',`duration`='$durationdr',`earlyleave`='$earlyby' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                    );
                    
                    $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','2','1','$message2','$emp_id','$ctime','1')"
            );
                }
            }
        } 
        elseif ($btn_id == "can") {
            $superadmin = ["42"];
            if ($chkdtlsrs->reporting_person == $superadmin) {
                $deptcanmsg = $_GET["msg"];
                $updeptcanout = mysqli_query(
                    $con,
                    "UPDATE `hr_attendance_mstr` SET `out_app_status`='5', `dept_appr_by_out`='$emp_id', `dept_appr_time_out`='$ctime', `dept_appr_msgout`='$deptcanmsg', `hr_appr_by_out`='$emp_id', `hr_appr_time_out`='$ctime', `hr_appr_msgin`='$deptcanmsg' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                );
                
                $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','5','2','$deptcanmsg','$emp_id','$ctime','1')"
            );
            } 
            else {
                $deptcanmsg = $_GET["msg"];
                $updeptcanout = mysqli_query(
                    $con,
                    "UPDATE `hr_attendance_mstr` SET `out_app_status`='4', `dept_appr_by_out`='$emp_id', `dept_appr_time_out`='$ctime', `dept_appr_msgout`='$deptcanmsg' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
                );
                
                $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','4','1','$deptcanmsg','$emp_id','$ctime','1')"
            );
                
            }
        }
    } 
    elseif ($chkdtlsrs->out_app_status == "2") {
        $message6 = $_GET["msg"];

        if ($btn_id == "app") {
            $uphrappout = mysqli_query(
                $con,
                "UPDATE `hr_attendance_mstr` SET `out_app_status`='3', `hr_appr_by_out`='$emp_id', `hr_appr_time_out`='$ctime', `hr_appr_msgout`='$message6' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate' "
            );
            $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','3','2','$message6','$emp_id','$ctime','1')"
            );
        } 
        elseif ($btn_id == "can") {
            $message6 = $_GET["msg"];
            $uphrcanout = mysqli_query(
                $con,
                "UPDATE `hr_attendance_mstr` SET `out_app_status`='5', `hr_appr_by_out`='$emp_id', `hr_appr_time_out`='$ctime', `hr_appr_msgout`='$message6' WHERE `mstr_emp_id`= '$row_id' AND pdate ='$adate'"
            );
            $inserthis = mysqli_query(
                $con,
                "INSERT INTO `hr_att_aprvl_history`(mstr_id,pdate,typ,aprvl_status,aprvl_stage,remark,created_by,created_on,status) VALUES('$row_id','$adate','out','4','1','$message6','$emp_id','$ctime','1')"
            );
        }
    }
}

//Checking for the pending data...
if ($emp_id == "42") {
    $pndngquery = mysqli_query(
        $con,
        "SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) = '$emp_id' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3')))
UNION 
SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2'))");
} else {
    $pndngquery = mysqli_query(
        $con,
        "SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) = '$emp_id' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3'))) ORDER BY x.id DESC");
}
$pndngqueryrs = mysqli_fetch_object($pndngquery);
$pndngqueryrw = mysqli_num_rows($pndngquery);
if ($pndngqueryrw > 0) {

    if ($pndngqueryrs->in_app_status == "0") {
        $typ = "in";
    } elseif ($pndngqueryrs->in_app_status == "2" && $emp_id == "42") {
        $typ = "in";
    } elseif ($pndngqueryrs->out_app_status == "0") {
        $typ = "out";
    } elseif ($pndngqueryrs->out_app_status == "2" && $emp_id == "42") {
        $typ = "out";
    } else {
        $typ = "";
    }
    $tabid = "pndng";
    ?>
    <script> window.location.href = 'view_att_aprvl.php?row_id=<?php echo $pndngqueryrs->mstr_emp_id; ?>&dept=<?php echo $pndngqueryrs->dept; ?>&type=<?php echo $typ; ?>&dates=<?php echo $pndngqueryrs->pdate; ?>&tab_id=<?php echo $tabid; ?>&pg_id=<?php echo $page_id; ?>' </script>
<?php
} else {
    if ($page_id == "papp") {
        /* echo "<script>
   window.opener.location.href='../approvals/pendingapprovals.php';
   </script>";*/
        echo "<script>window.location.href = '../approvals/pendingapprovals.php';</script>";
    } else {
        /*echo "<script>
   window.opener.location.href='<?php echo SITE_URL; ?>/basic/hr/hr_attendance_aprvl.php';window.close();
  
   </script>";*/
        echo "<script>window.location.href = 'hr_attendance_aprvl.php';</script>";
    }
}

?>
