<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
    $get_emp_loaction        = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='".$_SESSION['ERP_SESS_ID']."' UNION (SELECT x.id as empID, x.emp_name as name,x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id ='".$_SESSION['ERP_SESS_ID']."')");
    $res_get_emp_location    = mysqli_fetch_object($get_emp_loaction);

    $get_locationwise_ofcintime     = mysqli_query($con,"SELECT in_time,out_time FROM hr_timing WHERE office = '".$res_get_emp_location->location_id."' order by id desc limit 1");
    $res_locationwise_ofcintime     = mysqli_fetch_object($get_locationwise_ofcintime);
    $res_intime                     = $res_locationwise_ofcintime->in_time;
    $res_outtime                    = $res_locationwise_ofcintime->out_time;
    
    $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
    $chkattmnthrw = mysqli_num_rows($chkattmnth);
    $chkattmnthrs = mysqli_fetch_object($chkattmnth);
    if($chkattmnthrw > 0) {
      $attendance_process_date =  $chkattmnthrs->dater;
      $attendanceProcessDate = date('Y-m',strtotime($attendance_process_date));
    } else {
       echo '';
    }

if (isset($_POST['outduty'])) {

    $p_name             = $_POST['p_name'];
    $location_name      = $_POST['location_name'];
    $department         = $_POST['dept_name'];
    $dept_head          = $_POST['dept_head'];
    $od_type            = $_POST['od_type'];
    $whr_to_visit       = mysqli_real_escape_string($con, $_POST['whr_to_visit']); 
    $work_detail        = mysqli_real_escape_string($con, $_POST['work_detail']);
    $instructed_by      = mysqli_real_escape_string($con, $_POST['instructed_by']);

    if($od_type == 'Onduty') {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeondutyval']));
    } else if($od_type == 'Offduty') {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeoffdutyval']));
    } else if($od_type == 'Outstation Duty') {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
    } else {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
    }
    
    $getmonthyr = date("Y-m", strtotime($intime));
    $appliedDate = date('Y-m', strtotime(date($getmonthyr)." -1 month"));
    
    
    $time = date("h:i A", strtotime($intime));
    $outstationIntime = date("Y-m-d", strtotime($intime));

    if($p_name) {
        $query_pname = mysqli_query($con, "SELECT count(p_name) as pName FROM hr_outstation_duty WHERE p_name = '$p_name'");
        $res_pname = mysqli_fetch_object($query_pname);
        if($res_pname->pName > 0) {
            $query = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' ORDER BY id DESC LIMIT 1");
            $res = mysqli_fetch_object($query);
        }
    }
    

    $ofctime = date('H:i:s',strtotime($res_outtime));
    if($res_get_emp_location->location_id == 0 || $res_get_emp_location->location_id == "") {
        $ofcIntime = '';
    } else {
        $ofcIntime = ($time > $ofctime) ? "After" : "Before"; 
    }
    
    $dateintime = date('Y-m-d', strtotime($intime));
    if(isset($_POST['estout'])) {
        $estout = date("Y-m-d H:i:s", strtotime($_POST['estout']));
    } else {
        $estout = '0000-00-00 00:00:00';
    }

    $outtime            = '';
    $ofc_outtime        = '';
    $duration           = '';
    $authority_to_meet  = mysqli_real_escape_string($con, $_POST['auth_person']);
    $addnl_cl           = 'Pending';
    $od_status          = 'Pending';
    $od_apprv_date      = '';
    $created_on         = date('Y-m-d H:i:s');
    $unique_id          = date("Ymdhis");
    $emp_srvc_reg_id    = $_POST['empsrvc_reg_id'];
    $ofc_intime         = $_POST['ofc_batym'];

    //Checking wheather od already applied or not........

    if($od_type == 'Onduty') {
        $chkfrod            = mysqli_query($con, "SELECT count(*) as num FROM hr_outstation_duty WHERE p_name='$p_name' AND intime = '$intime' AND od_status <> 'Rejected'");
    } elseif($od_type == 'Offduty') {
        $chkfrod            = mysqli_query($con, "SELECT count(*) as num FROM hr_outstation_duty WHERE p_name='$p_name' AND DATE(intime) = '$outstationIntime' AND od_status <> 'Rejected' ");
    } elseif($od_type == 'Outstation Duty') {
        $chkfrod            = mysqli_query($con, "SELECT count(*) as num FROM hr_outstation_duty WHERE p_name='$p_name' AND DATE(intime) = '$outstationIntime' AND od_status <> 'Rejected' ");
    }

    $chkfrodrs          = mysqli_fetch_object($chkfrod);
    if ($attendanceProcessDate < $appliedDate ) {
        if($chkfrodrs->num == '0') {
            if($od_type == 'Onduty') {
                if(($res->od_status == 'Pending' && $res->outtime_status == 'Pending') || ($res->od_status == 'Approved' && $res->outtime_status == 'Approved') || ($res->od_status == 'Approved' && $res->outtime_status == 'Pending') || ($res->od_status == 'Pending' && $res->outtime_status == '')) {
                    $query = "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofcIntime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','','','$estout')";
                } else if($res->od_status == 'Approved' && $res->outtime_status == '') {
                    $msg = 'Kindly apply the OD outtime';
                } else {
                    $query = "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofcIntime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','','','$estout')";
                }
            } else {
                $query = "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofcIntime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','','','$estout')";
            }
            $sql = mysqli_query($con, $query);
               
            if($sql) {
                echo "<script>window.location.href = 'mngoutstation.php';</script>";
            } else {
                echo $msg;
                //echo "<script>window.location.href = 'mngoutstation.php';</script>";
            }
        } else {
            $msg = 'OD already exist in this date';
        }
    } else {
        $msg = 'Your date is not eligible for OD';
    }
}

//////////////////////////////////////////////////////////////////

if (isset($_POST['upoutduty'])) {
    $id     = $_GET['id'];
    $otype  = $_POST['od_type'];

    if($otype == 'Outstation Duty') {
        $outtime = date("Y-m-d H:i:s", strtotime($_POST['outtimeos']));
    } else {
        $odate      = $_POST['outdate'];
        $odtime     = date('H:i:s',strtotime($_POST['outtime']));
        $outtime    = $odate.' '.$odtime; 
    }
    
     $outime = date("H:i:s", strtotime($outtime));
     $time = date('H:i:s',strtotime($res_outtime));
     if($res_get_emp_location->location_id == 0 || $res_get_emp_location->location_id == "") {
        $ofc_outtime = '';
    } else {
        $ofc_outtime = ($outime >= $time) ? "After" : "Before"; 
    }

    //$ofc_outtime    = $_POST['ofc_outtym'];
    $duration       = $_POST['duration'];
    $upqry          = "UPDATE hr_outstation_duty SET outtime='$outtime', ofc_outtime = '$ofc_outtime', duration = '$duration', outtime_status='Pending' WHERE id=".$id;
    $updatesql      = mysqli_query($con, $upqry);

    if($updatesql) {
        $msg="Out Station Duty Updated Successfully."; 
        echo '<script>window.location.href = "mngoutstation.php?msg10='.$msg.'"</script>';
        $history="-2";
    }
}

/////////////////////////////////////////////////////////////////

if(isset($_GET['id'])) {
    $id         = $_GET['id'];
    $fetchquery = mysqli_query($con, "SELECT x.*,y.fullname, l.lname, d.dept_name FROM `hr_outstation_duty` x, `mstr_emp` y, `hr_location` l, `hr_department` d Where x.`p_name`=y.`id` AND x.`location_id`=l.`id` AND x.`dept_id`= d.`id` AND x.`id`='$id'");
    $result     = mysqli_fetch_object($fetchquery);
    $indatetime = $result->intime;
    $indate     = date('Y-m-d', strtotime($indatetime));
    $intime     = date('Y-m-d', strtotime($indatetime));

    if($result) {
        $dept_hd_id         = $result->dept_head_id;
        $fetch_sub_query    = mysqli_query($con, "SELECT z.fullname FROM mstr_emp z WHERE z.id='$dept_hd_id'");
        $fetch_sub_query_res = mysqli_fetch_object($fetch_sub_query);
        $dept_hd_name       = $fetch_sub_query_res->fullname;
    }
}
?>



    
    <!----Script for history--------------->
    <script>
        if(window.history.replaceState ) {
            window.history.replaceState( null, null, window.location.href );
        }

        // $(function () {
        //     $('.date').datetimepicker({format:'hh:mm A'});
        // });
            
        $(document).keydown(function(objEvent) {
            if (objEvent.keyCode == 9) {  //tab pressed
                objEvent.preventDefault(); // stops its action
            }
        })
        $(document).ready(function() { 
            startclock ();

            $("#outduty").click(function(){
                var p_name          = $("#p_name").val();
                var location_name   = $("#location_name").val();
                var dept            = $("#dept_name").val();
                var dept_head       = $("#dept_head").val();
                var od_type         = $("#od_type").val();
                var whr_to_visit    = $("#whr_to_visit").val();
                var work_detail     = $("#work_detail").val();
                var instructed_by   = $("#instructed_by").val();

                if(od_type == 'Onduty') {
                    var intime = $("#intimeonduty").val();
                } else if(od_type == 'Offduty') {
                    var intime = $("#intimeoffduty").val();
                } else if(od_type == 'Outstation Duty') {
                    var intime = $("#intimeos").val();
                } else {
                    var intime = $("#intimeos").val();
                }
                
                var ofc_intime      = $("#ofc_intime").val();
                var outtime         = $("#outtime").val();
                var ofc_outtime     = $("#ofc_outtime").val();
                var auth_person     = $("#auth_person").val();
                var addnl_cl        = $("#addnl_cl").val();
                var odcl_type       = $(".od_type").val();
                var est_out         = $("#estout").val();


                //function to convert hours:minutes into minutes...start
                function convertH2M(timeInHour){
                    var timeParts = timeInHour.split(":");
                    return Number(timeParts[0]) * 60 + Number(timeParts[1]);
                }
                //function to convert hours:minutes into minutes...end

                var data    = intime.split(" ");
                var date2   = data[0];
                var dt      = data[1]+" "+data[2];
                var dt11    = moment(dt, ["h:mm A"]).format("HH:mm");//intime time value in number format
                var dt1     = convertH2M(dt11);

                <?php 
                    $gt_intime      = mysqli_query($con,"SELECT in_time,out_time FROM hr_timing order by id desc limit 1");
                    $ftch_intime    = mysqli_fetch_object($gt_intime);
                    $res_intime     = $ftch_intime->in_time;
                    $res_outtime    = $ftch_intime->out_time;
                ?>

                var dt22        = moment('<?php echo $res_intime;?>', ["h:mm A"]).format("HH:mm");
                var dt2         = convertH2M(dt22);
                var intime_res  = intime.slice(11, 19);

                <?php if(isset($_GET['id'])) {?>
                    var dataa   = outtime.split(" ");
                    var datee2  = dataa[0];
                    var odt     = dataa[1]+" "+dataa[2];
                    var odt11   = moment(odt, ["h:mm A"]).format("HH:mm");//intime time value in number format
                    var odt22   = moment('<?php echo $res_outtime;?>', ["h:mm A"]).format("HH:mm");
                    var odt1    = convertH2M(odt11);
                    var odt2    = convertH2M(odt22);
                <?php } ?>

                if (od_type == '') {
                    $('#od_type').css("border","1px solid #D3D3D3");
                    $('#od_type').css("border","2px solid #ec1313");
                    $('#od_type').focus();
                    return false;
                }

                if (whr_to_visit == '') {
                    $('#od_type').css("border","1px solid #D3D3D3");
                    $('#whr_to_visit').css("border","2px solid #ec1313");
                    alert("Enter Where to visit");
                    $('#whr_to_visit').focus();
                    return false;
                }

                if (work_detail == '') {
                    $('#od_type,#whr_to_visit').css("border","1px solid #D3D3D3");
                    $('#work_detail').css("border","2px solid #ec1313");
                    alert("Enter Work Details");
                    $('#work_detail').focus();
                    return false;
                }

                if (instructed_by == '') {
                    $('#location_name,#work_detail,#whr_to_visit').css("border","1px solid #D3D3D3");
                    $('#instructed_by').css("border","2px solid #ec1313");
                    alert("Enter Instructed by");
                    $('#instructed_by').focus();
                    return false;
                }

                if (odcl_type == 'Outstation Duty' && est_out == '') {
                    $('#location_name,#work_detail,#whr_to_visit').css("border","1px solid #D3D3D3");
                    $('#est_out').css("border","2px solid #ec1313");
                    alert("Enter Yout Estimated Out Time.");
                    $('#est_out').focus();
                    return false;
                }
                            
                if (odcl_type == 'Outstation Duty' && est_out == '' && intime < est_out) {
                    $('#location_name,#work_detail,#whr_to_visit').css("border","1px solid #D3D3D3");
                    $('#est_out').css("border","2px solid #ec1313");
                    alert("Estimated Out Time should be greater than in time.");
                    $('#est_out').focus();
                    return false;
                }

                if (intime == '') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by').css("border","1px solid #D3D3D3");
                    $('#intime').css("border","2px solid #ec1313");
                    alert("Enter Intime");
                    $('#intime').focus();
                    return false;
                } else if(intime_res == '12:00 AM') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by').css("border","1px solid #D3D3D3");
                    $('#intime').css("border","2px solid #ec1313");
                    alert("Choose a Valid Time");
                    $('#intime').focus();
                    return false;
                } else if(dt1 >= dt2) {
                    document.getElementById('ofc_batym').value = "After";
                } else if(dt1 < dt2) {
                    document.getElementById('ofc_batym').value = "Before";  
                }


                if (ofc_intime == '') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime').css("border","1px solid #D3D3D3");
                    $('#ofc_intime').css("border","2px solid #ec1313");
                    alert("Enter before/after office time");
                    $('#ofc_intime').focus();
                    return false;
                }

                    //validate in edit--start---
                <?php if(isset($_GET['id'])) { ?>
                var outtime_res = outtime.slice(11, 19);
                if (outtime == '') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime').css("border","1px solid #D3D3D3");
                    $('#outtime').css("border","2px solid #ec1313");
                    alert("Enter Outtime");
                    $('#outtime').focus();
                    return false;
                } else if(outtime_res == '12:00 AM') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by').css("border","1px solid #D3D3D3");
                    $('#outtime').css("border","2px solid #ec1313");
                    alert("Choose a Valid Time");
                    $('#outtime').focus();
                    return false;
                } else if(odt1 >= odt2) {
                    document.getElementById('ofc_outtym').value = 'After';  
                } else if(odt1 < odt2){  
                    document.getElementById('ofc_outtym').value = 'Before';
                }

                if (ofc_outtime == '') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime,#outtime').css("border","1px solid #D3D3D3");
                    $('#ofc_outtime').css("border","2px solid #ec1313");
                    alert("Enter before/after office outtime");
                    $('#ofc_outtime').focus();
                    return false;
                }

                <?php }?>

                if (auth_person == '') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime,#outtime,#ofc_outtime').css("border","1px solid #D3D3D3");
                    $('#auth_person').css("border","2px solid #ec1313");
                    alert("Enter the authority to meet");
                    $('#auth_person').focus();
                    return false;
                }

                <?php if(isset($_GET['id'])) {?>

                if (addnl_cl == '') {
                    $('#location_name,#work_detail,#whr_to_visit,#instructed_by,#intime,#ofc_intime,#outtime,#ofc_outtime,#auth_person').css("border","1px solid #D3D3D3");
                    $('#addnl_cl').css("border","2px solid #ec1313");
                    alert("Enter the authority to meet");
                    $('#addnl_cl').focus();
                    return false;
                }

                <?php } ?>

                else {
                    return true;
                }

            });
        });
    </script>
    <!-------------OUT TIME ----------------------------->
    <?php 
        if(isset($_GET['id'])) { 
            if($result->od_type == 'Onduty' || $result->od_type == 'Offduty') {
                $indate     = $result->intime; 
                $hours      = date('H',strtotime($indate));
                $nexthr     = $hours + 1;
                $arrayhrs   = range($nexthr,23);
    ?>

    <script>
        // $(function () {
        //     $("#dateonduty").hide();
        //     $("#dateoffduty").hide();
        //     $("#dateoutstation").show();
        //     $("#dateoutstationout").hide();
        //     var hrsm = <?php echo json_encode($arrayhrs);?>;
        //     console.log(hrsm);
            
        //     $('#datetimepicker2').datetimepicker({
        // 	    allowInputToggle: true,
        // 	    showClose: true,
        // 	    showClear: true,
        // 	    showTodayButton: true,
        // 	    format: "LT",
        // 	    //enabledHours: hrsm,
        // 	    icons: {
        // 		  time:'fa-sharp fa-solid fa-alarm-clock',
        // 		  date:'fa-duotone fa-trash-can',
        // 		  up:'fa fa-chevron-up',
        // 		  down:'fa fa-chevron-down',
        // 		  previous:'fa fa-chevron-left',
        // 		  next:'fa fa-chevron-right',
        // 		  today:'fa fa-chevron-up',
        // 		  clear:'fa fa-trash',
        // 		  close:'fa fa-close'
        // 		},
        // 	});
    
            // $('#datetimepicker2').datetimepicker({
            //     format:'LT',
            //     stepping: 5,
            //     enabledHours: hrsm
            // });
        //});
    </script>
    
    <?php } else { ?>
    <script>
        $(function () {
            $("#dateonduty").hide();
            $("#dateoffduty").hide();
            $("#dateoutstation").show();
            $("#dateoutstationout").hide();
            $('#datetimepicker3').datetimepicker({

                <?php if(isset($_GET['id'])){?>
                    
                minDate: new Date('<?php echo $result->intime; ?>'),      
                <?php }?>

                format:'YYYY-MM-DD LT',
            });

        });
    </script>
    
    <?php } } ?>

    <!----Script for sums()--------------->
    <script>
        function sumin() {
            var odtyp = document.getElementById('od_type').value;
            if(odtyp == 'Onduty') {
                var iTime = document.getElementById('intimeos').value;
            } else if(odtyp == 'Offduty') {
                var iTime = document.getElementById('intimeos').value;
            } else {
                var iTime = document.getElementById('intimeos').value;
            }

            var odates  = document.getElementById('outdateonoff').value;
            var otimes  = document.getElementById('outtimeonoff').value;
            var oTime   = odates+' '+otimes;
            let inTime  = moment(iTime, 'YYYY-MM-DD hh:mm a');
            let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');
            let duration = moment.duration(outTime.diff(inTime));
            let diff    = duration.format("M [months] d [days] h [hrs] m [min]");
            document.getElementById('duration').value = diff;
        }
    ////////////////////////////////////////////////////////////////////////
        function sum() {
            var iTime       = document.getElementById('intimeos').value;
            var oTime       = document.getElementById('outtime').value;
            let inTime      = moment(iTime, 'YYYY-MM-DD hh:mm a');
            let outTime     = moment(oTime, 'YYYY-MM-DD hh:mm a');
            let duration    = moment.duration(outTime.diff(inTime));
            let diff        = duration.format("M [months] d [days] h [hrs] m [min]");
            document.getElementById('duration').value = diff;
        }
    //////////////////////////////////////////////////////////////
        $(document).ready(function() {
            var odtyp = document.getElementById('od_type').value;  
            if(odtyp == 'Onduty') {
                var iTime = document.getElementById('intimeos').value;
            } else if(odtyp == 'Offduty') {
                var iTime = document.getElementById('intimeos').value;
            } else {
                var iTime = document.getElementById('intimeos').value;
            }

            <?php if(isset($_GET['id'])) { ?>

                var odates  = document.getElementById('outdateonoff').value;
                var otimes  = document.getElementById('outtimeonoff').value;
                var oTime   = odates+' '+otimes;
                let inTime  = moment(iTime, 'YYYY-MM-DD hh:mm a');
                let outTime = moment(oTime, 'YYYY-MM-DD hh:mm a');
                let duration = moment.duration(outTime.diff(inTime));
                let diff    = duration.format("M [months] d [days] h [hrs] m [min]");
                document.getElementById('duration').value = diff;
                
            <?php } ?>
        });
    </script>


    <?php
        $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
        $chkattmnthrw = mysqli_num_rows($chkattmnth);
        $chkattmnthrs = mysqli_fetch_object($chkattmnth);
        if($chkattmnthrw >0) {
          $ldt =  $chkattmnthrs->dater;
        } else {
           $ldt = '2020-12-31';
        }
   
        ///////////// disable taken dates ////////////////////
        $sid            = $_SESSION['ERP_SESS_ID']; 
        $ftechempdtl    = mysqli_query($con,"SELECT x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name=y.id AND x.emp_name='$sid' UNION (SELECT a.location_id FROM hr_employee_service_register a, mstr_emp b WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND b.id='$sid' )");
        $ftechempdtlrs  = mysqli_fetch_object($ftechempdtl);
        $holidays       = array();

        $sql_common     = mysqli_query($con,"SELECT y.dated,y.program FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$ftechempdtlrs->location_id' GROUP BY dated");

        if(mysqli_num_rows($sql_common) > 0 ) {
            $cmn = array();
            
            while($fetch_common = mysqli_fetch_object($sql_common)){
                $date =  $fetch_common->dated;
                array_push($holidays,$date);
            }
        }

        $sql_addtional = mysqli_query($con,"SELECT dated FROM hr_addional_holidays x,hr_holidays y WHERE y.id = x.holiday_id AND y.office='$ftechempdtlrs->location_id'  GROUP BY dated");

        if(mysqli_num_rows($sql_addtional) > 0 ){
            $ntf=1;
            $addtional = array();
            while($fetch_addtional = mysqli_fetch_object($sql_addtional)){
                $dated =  $fetch_addtional->dated;
                array_push($holidays,$dated);
            }
        }

        $maxDate = date("Y-m-d", strtotime ($ldt ."+60 days"));
        
        function dateRange($first, $last, $location, $con, $step = '+1 day', $format = 'Y-m-d' ) { 
            $dates = array();
            $holidays = array();
            $current = strtotime($first);
            $last = strtotime($last);
            while( $current <= $last ) {         
                if (date('w', $current) != 0)
                $dates[] = date($format, $current);
                $current = strtotime($step, $current);
            }
            $sql_common = mysqli_query($con,"SELECT y.dated FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$location' GROUP BY dated");
            while($fetch_common = mysqli_fetch_object($sql_common)){
                $date =  $fetch_common->dated;
                array_push($holidays,$date);
            }

            $newDate = array_values(array_diff($dates, $holidays));
            return  $newDate;
        }
        $newDates = dateRange($ldt, $maxDate, $ftechempdtlrs->location_id, $con);
       
    ?>

    


        <div id="page-wrapper">
            <section class="top-sec">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header"><?php echo (isset($_GET['id'])) ? "Update Details" : "Out Station Duty"; ?></h4>
                    <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
                </div>
            </div>
            <div class="row">
                <span style="float:right;"> <a href="mngoutstation.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a></span> 

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;font-size:20px;>".$msg."</i>"; } ?>

                <form name="form" method="post" class="forms-sample" >

                    <?php 
                    //Done by sradha...
                    if(isset($_SESSION['ERP_SESS_ID'])) {
                        $session_id     = $_SESSION['ERP_SESS_ID'];
                        $ftechempdtl    = mysqli_query($con,"SELECT x.emp_name,x.ref_id, x.id, x.location_id, x.department_id, x.dept_head,x.reporting_person, y.fullname, d.dept_name, l.lname FROM hr_employee_service_register x, mstr_emp y, hr_location l, hr_department d WHERE x.ref_id = 0 AND x.location_id=l.id AND x.department_id=d.id AND x.emp_name=y.id AND x.emp_name='$session_id' UNION (SELECT a.emp_name, a.ref_id, a.id, a.location_id, a.department_id, a.dept_head, a.reporting_person, b.fullname, e.dept_name, c.lname FROM hr_employee_service_register a, mstr_emp b, hr_location c, hr_department e WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND a.location_id=c.id AND a.department_id=e.id AND b.id='$session_id' )");
                        $ftechempdtlrw  = mysqli_num_rows($ftechempdtl);
                        $ftechempdtlrs  = mysqli_fetch_object($ftechempdtl);
                        
                        $subqry1        = mysqli_query($con, "SELECT z.fullname FROM mstr_emp z WHERE z.id='$ftechempdtlrs->reporting_person'");
                        $subres1        = mysqli_fetch_object($subqry1);
                    }
                    ?> 
                    <fieldset>
                        <legend><h5><b>Basic:</b></h5></legend>  
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="p_name">Name</label>
                                    <select name="p_name" id= "p_name" class="form-control" readonly>
                                    <?php   
                                        if(isset($_GET['id'])) { 
                                            echo '<option value="'. $result->p_name .'">'. $result->fullname .'</option> ';
                                        } if(!isset($_GET['id'])) {
                                            echo '<option value="'. $session_id .'">'. $ftechempdtlrs->fullname .'</option> ';
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="location_name">Location</label>
                                    <select name="location_name" id= "location_name" class="form-control" readonly>
                                        <?php   
                                            if(isset($_GET['id'])) {
                                                echo '<option value="'. $result->location_id .'">'. $result->lname .'</option> ';            
                                            } if(!isset($_GET['id'])) {
                                                echo '<option value="'. $ftechempdtlrs->location_id .'">'. $ftechempdtlrs->lname .'</option> ';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="dept">Department</label>
                                    <select name="dept_name" id= "dept_name" class="form-control" readonly>
                                        <?php   
                                            if(isset($_GET['id'])) {
                                                echo '<option value="'. $result->dept_id .'">'. $result->dept_name .'</option> ';
                                            } if(!isset($_GET['id'])) {
                                                echo '<option value="'. $ftechempdtlrs->department_id .'">'. $ftechempdtlrs->dept_name .'</option> ';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="dept_head">Reporting Authority</label>
                                    <select name="dept_head" id= "dept_head" class="form-control" readonly>
                                        <?php   
                                            if(isset($_GET['id'])) {
                                                echo '<option value="'. $result->dept_head_id .'">'. $fetch_sub_query_res->fullname .'</option> '; 
                                            } if(!isset($_GET['id'])) {
                                                echo '<option value="'. $ftechempdtlrs->reporting_person .'">'. $subres1->fullname .'</option> ';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
            
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <?php if(!isset($_GET['id'])) { ?>
                                        <label for="od_type">OD Type</label>
                                        <select name="od_type" id="od_type" class="form-control od_type">
                                            <option value="">--Select OD Type--</option>
                                            <option value="Onduty">Onduty</option>
                                            <option value="Offduty">Offduty</option>
                                            <option value="Outstation Duty">Outstation Duty</option>
                                        </select>
                                    <?php } 
                                            if(isset($_GET['id'])) { ?>
                                        <label for="od_type">OD Type</label>
                                        <input type="hidden" name="od_type" value="<?php echo $result->od_type;?>" />
                                        <select name="od_type" id="od_type" class="form-control" disabled>
                                            <?php echo '<option value="'. $result->od_type .'">'. $result->od_type .'</option> ';?>
                                            <option value="">--Select OD Type--</option>
                                            <option value="Onduty">Onduty</option>
                                            <option value="Offduty">Offduty</option>
                                            <option value="Outstation Duty">Outstation Duty</option>
                                        </select>
                                    <?php } ?>
                                </div>
                                <input type="hidden" name="empsrvc_reg_id" id="empsrvc_reg_id" value="<?php echo $ftechempdtlrs->id;?>">
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="whr_to_visit">Where to Visit</label>
                                    <input type="text" name="whr_to_visit" id="whr_to_visit" value="<?php if(isset($_GET['id'])){echo  $result->whr_to_visit;} ?>" class="form-control" <?php if(isset($_GET['id'])) { echo "readonly";}?> placeholder="Where to Visit" autocomplete="off"> 
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="col-lg-6">  
                                <div class="form-group">
                                    <label for="work_detail">Purpose/Work Details</label>
                                    <textarea name="work_detail" id="work_detail"  class="form-control" <?php if(isset($_GET['id'])) { echo "readonly";}?> rows="3" autocomplete="off" placeholder="Purpose/Work Details"><?php if(isset($_GET['id'])){echo  $result->work_detail;} ?></textarea>
                                </div>
                            </div> 

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="instructed_by">Instructed By</label>
                                    <input type="text" name="instructed_by" id="instructed_by" value="<?php if(isset($_GET['id'])){echo  $result->instructed_by;} ?>" class="form-control" <?php if(isset($_GET['id'])) { echo "readonly";}?> placeholder="Instructed By" autocomplete="off"> 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12" style="border: 1px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top:7px;">
                            <div class="col-lg-6" id="dateonduty">  
                                <div class="form-group"> 
                                    <label for="intime">In Time</label>
                                    <div class='input-group' id ='ondutydatepicker'>
                                        <input type="text" name="intimeondutyval" id="intimeonduty" autocomplete="off" class="form-control intimedate" value="<?php echo (isset($_GET['id'])) ? "'.$result->intime.'" : ""; ?>" class="form-control" <?php echo (isset($_GET['id'])) ? "readonly" : ""; ?> placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                    <p id="error-date" class="text-danger"></p>
                                </div>
                            </div>
                            <div class="col-lg-6" id="dateoffduty">  
                                <div class="form-group"> 
                                    <label for="intime">In Time</label>
                                    <div class='input-group' id ='offdutydatepicker'>
                                        <input type="text" name="intimeoffdutyval" id="intimeoffduty" autocomplete="off" class="form-control" value="<?php if(isset($_GET['id'])){echo  $result->intime;} ?>" class="form-control" <?php if(isset($_GET['id'])) { echo "readonly";}?> placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6" id="dateoutstation">  
                                <div class="form-group"> 
                                    <label for="intime">In Time</label>
                                    <div class='input-group' id ='osdatepicker'>
                                        <input type="text" name="intimeosval" id="intimeos" autocomplete="off" class="form-control" value="" class="form-control" placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6" id="dateoutstationout">  
                                <div class="form-group"> 
                                    <label for="intime">Estimated Out Time</label>
                                    <div class='input-group' id ='osdatepicker2'>
                                        <input type="text" name="estout" id="estout" autocomplete="off" class="form-control" value="" class="form-control" placeholder="YYYY-MM-DD HH-MM-SS" style="pointer-events: none;">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <input type ="hidden" name="ofc_batym" id="ofc_batym">
                            <?php 
                                if(isset($_GET['id'])) {
                                    if($result->od_type == 'Onduty' || $result->od_type == 'Offduty') {
                            ?>
                            
                            <div class="col-lg-6">  
                                <div class="form-group"> 
                                    <label for="intime">In Time</label>
                                    <div class='input-group'>
                                        <input type="text" class="form-control" value="<?php if(isset($_GET['id'])){echo $result->intime;} ?>" class="form-control" <?php if(isset($_GET['id'])) { echo "readonly";}?> placeholder="YYYY-MM-DD HH-MM-SS">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">  
                                <div class="form-group"> 
                                    <label for="outtime">Out Date</label>
                                    <div class='input-group date1' id=''>
                                        <input type="text" name="outdate" id="outdateonoff" autocomplete="off" value="<?php if(isset($_GET['id'])){ $odt = date('Y-m-d', strtotime($result->intime)); echo $odt;} ?>" class="form-control" placeholder="YYYY-MM-DD" readonly>
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">  
                                <div class="form-group"> 
                                    <label for="outtime">Out Time</label>
                                    <div class='input-group date1' id='datetimepicker2'>
                                        <input type="text" name="outtime" id="outtimeonoff" autocomplete="off" value="" class="form-control"  placeholder="HH-MM-SS" onblur="return sumin();" style="pointer-events: none;background:white;">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <input type ="hidden" name="ofc_outtym" id="ofc_outtym">
                            <?php } else { ?>
                            <div class="col-lg-6">  
                                <div class="form-group"> 
                                <label for="outtime">Out Time</label>
                                    <div class='input-group date1' id='datetimepicker3'>
                                        <input type="text" name="outtimeos" id="outtime" autocomplete="off" value="<?php if(isset($_GET['id'])){ $intime =  $result->intime; $dt = date('H:s:i',strtotime($intime)); echo $dt; } ?>" class="form-control" placeholder="YYYY-MM-DD HH-MM-SS" onblur="return sum();" style="pointer-events: none;">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
          
                            <input type ="hidden" name="ofc_outtym" id="ofc_outtym">
                            <?php } } ?>
                        </div>
                        <div class="col-lg-12">
                            <?php if(isset($_GET['id'])) {?>
                            <div class="col-lg-6">
                                <div class="form-group"> 
                                    <label for="duration">Duration In In time & Out time</label>
                                    <input type="text" name="duration" id="duration"  value="<?php /*if(isset($_GET['id'])){echo  $result->duration;}else{*/ echo '01 hr 0 min';//} ?>" readonly  class="form-control">
                                </div>
                            </div>
                            <?php } ?>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="auth_to_meet">Authority To Meet</label>
                                    <input type="text" name="auth_person" id="auth_person" value="<?php if(isset($_GET['id'])){echo  $result->auth_person;} ?>" class="form-control" <?php if(isset($_GET['id'])) { echo "readonly";}?> placeholder="Authority To Meet" autocomplete="off"> 
                                </div>
                            </div>
                        </div>
                    </fieldset>


                    <div class="col-lg-12">
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upoutduty"; } else { echo "outduty" ;} ?>" id="outduty" value="<?php if(isset($_GET['id'])) { echo  "UPDATE OD" ; } else { echo "ADD OD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                    </div> 
                </form>   

                <p style="padding-top:20px;">&nbsp;</p>
            </div>
           </section>
        </div>
   
     <?php require_once('../new_footer.php'); ?>
     
     <script>
        $(document).ready(function() {
            $("#dateonduty").hide();
            $("#dateoffduty").hide();
            $("#dateoutstation").hide();
            $("#dateoutstationout").hide();

            $('.od_type').on('change', function() {
                var odtype = $(".od_type").val();
            
                if(odtype == 'Onduty'){
                    $("#dateonduty").show();
                    $("#dateoffduty").hide();
                    $("#dateoutstation").hide();
                    $("#dateoutstationout").hide();     
                } else if(odtype == 'Offduty') {
                    $("#dateonduty").hide();
                    $("#dateoffduty").show();
                    $("#dateoutstation").hide();
                    $("#dateoutstationout").hide();
                } else {
                    $("#dateonduty").hide();
                    $("#dateoffduty").hide();
                    $("#dateoutstation").show();
                    $("#dateoutstationout").show();
                }
            });

            var cmhldates = <?php echo json_encode($holidays);?>;
            console.log(cmhldates);
            var wrkdates = <?php echo json_encode($newDates);?>;
            //console.log(wrkdates);
            //Date time picker for on duty OD
            $('#ondutydatepicker').datetimepicker({
        	    allowInputToggle: true,
        	    showClose: true,
        	    showClear: true,
        	    showTodayButton: true,
        	    format: "DD-MM-YYYY LT",
        	    minDate: new Date('<?php echo $ldt;?>'),
        	    maxDate: new Date('<?php echo date("Y-m-d H:i:s");?>'),
                daysOfWeekDisabled: [0],
                disabledDates: cmhldates,
        	    icons: {
        		  time:'fa-sharp fa-solid fa-alarm-clock',
        		  date:'fa-duotone fa-trash-can',
        		  up:'fa fa-chevron-up',
        		  down:'fa fa-chevron-down',
        		  previous:'fa fa-chevron-left',
        		  next:'fa fa-chevron-right',
        		  today:'fa fa-chevron-up',
        		  clear:'fa fa-trash',
        		  close:'fa fa-close'
        		},
        	}).on("dp.change", function() {
                var date    = $(".intimedate").val();
                var pname   = $("#p_name").val();
                $.ajax({
                    url:"get_oddate_duration.php",
                    data:{date:date,pname:pname},
                    type:'POST',
                    success:function(response) {
                        $('.intimedate').css("border","2px solid #ec1313");
                        $("#error-date").html(response);
                        $('.intimedate').focus();
                        return false;
                    }
                });
            });
            $("#ondutydatepicker").keydown(false);

            //Date time picker for off duty OD
            $('#offdutydatepicker').datetimepicker({
        	    allowInputToggle: true,
        	    showClose: true,
        	    showClear: true,
        	    showTodayButton: true,
        	    format: "DD-MM-YYYY LT",
        	    minDate: new Date('<?php echo $ldt;?>'),
        	    maxDate: new Date('<?php echo date("Y-m-d H:i:s");?>'),
                disabledDates: wrkdates,
        	    icons: {
        		  time:'fa-sharp fa-solid fa-alarm-clock',
        		  date:'fa-duotone fa-trash-can',
        		  up:'fa fa-chevron-up',
        		  down:'fa fa-chevron-down',
        		  previous:'fa fa-chevron-left',
        		  next:'fa fa-chevron-right',
        		  today:'fa fa-chevron-up',
        		  clear:'fa fa-trash',
        		  close:'fa fa-close'
        		},
        	});
        	$("#offdutydatepicker").keydown(false);

            //Date time picker for outstation OD
            $('#osdatepicker').datetimepicker({
        	    allowInputToggle: true,
        	    showClose: true,
        	    showClear: true,
        	    showTodayButton: true,
        	    format: "DD-MM-YYYY LT",
        	    minDate: new Date('<?php echo $ldt;?>'),
        	    icons: {
        		  time:'fa-sharp fa-solid fa-alarm-clock',
        		  date:'fa-duotone fa-trash-can',
        		  up:'fa fa-chevron-up',
        		  down:'fa fa-chevron-down',
        		  previous:'fa fa-chevron-left',
        		  next:'fa fa-chevron-right',
        		  today:'fa fa-chevron-up',
        		  clear:'fa fa-trash',
        		  close:'fa fa-close'
        		},
        	});
        	$("#osdatepicker").keydown(false);

            //Date time picker for outstation OD
            $('#osdatepicker2').datetimepicker({
        	    allowInputToggle: true,
        	    showClose: true,
        	    showClear: true,
        	    showTodayButton: true,
        	    format: "DD-MM-YYYY LT",
        	    minDate: new Date('<?php echo $ldt;?>'),
        	    icons: {
        		  time:'fa-sharp fa-solid fa-alarm-clock',
        		  date:'fa-duotone fa-trash-can',
        		  up:'fa fa-chevron-up',
        		  down:'fa fa-chevron-down',
        		  previous:'fa fa-chevron-left',
        		  next:'fa fa-chevron-right',
        		  today:'fa fa-chevron-up',
        		  clear:'fa fa-trash',
        		  close:'fa fa-close'
        		},
        	});
        	$("#osdatepicker2").keydown(false);
        	
        	$(function () {
                $("#dateonduty").hide();
                $("#dateoffduty").hide();
                $("#dateoutstation").hide();
                $("#dateoutstationout").hide();
                var hrsm = <?php echo json_encode($arrayhrs);?>;
                console.log(hrsm);
            	$('#datetimepicker2').datetimepicker({
            	    allowInputToggle: true,
            	    showClose: true,
            	    showClear: true,
            	    showTodayButton: true,
            	    format: "HH:mm:ss",
            	    enabledHours: hrsm,
            	    icons: {
            		  time:'fa-sharp fa-solid fa-alarm-clock',
            		  date:'fa-duotone fa-trash-can',
            		  up:'fa fa-chevron-up',
            		  down:'fa fa-chevron-down',
            		  previous:'fa fa-chevron-left',
            		  next:'fa fa-chevron-right',
            		  today:'fa fa-chevron-up',
            		  clear:'fa fa-trash',
            		  close:'fa fa-close'
            		},
            	});
            });
            $("#datetimepicker2").keydown(false);
        });
</script>