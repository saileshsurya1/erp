<?php 
require_once "../../auth.php";
require_once "../../config.php";
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../new_header.php";
// Assuming $con is the database connection
$report_id = $_SESSION['ERP_SESS_ID'];
$menulink_url = 'project/panel/work_update/wp_approver_list.php';
 $menuid = getMenuById($con,$menulink_url);// provide menu id
$new_id = isset($_GET['id']) ? $_GET['id'] : 0;
$unique_id = isset($_GET['unique_id']) ? $_GET['unique_id'] : '';
$new_val = isset($_GET['value']) ? $_GET['value'] : '';
if ($new_val == 'yes' && $new_id) {
    $history = "-1";
    if (isset($_POST['dailysbmt'])) { 
        $remarks = isset($_POST['remarks']) ? mysqli_real_escape_string($con, $_POST['remarks']) : '';
        $dpr_value = $new_val;
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $remark = 'Updated and Request Raised';

        // Update main table
        $queryd = "UPDATE `prj_dpr_work` 
                   SET `report_submit_by`='$report_id', 
                       `approve`='0', 
                       `status`='1', 
                       `apprv_stage`='0', 
                       `approved_by`='0', 
                       `remarks`='$remark' 
                   WHERE id='$new_id'";
        $sqld = mysqli_query($con, $queryd);

        if ($sqld) {
            $sub = count($_POST['project_name']);
            for ($j = 0; $j < $sub; $j++) {
                // Fetch and sanitize input values
                $project_name = mysqli_real_escape_string($con, $_POST['project_name'][$j]);
                $sp_id = mysqli_real_escape_string($con, $_POST['sub_project'][$j]);
                $did = mysqli_real_escape_string($con, $_POST['did'][$j]);
                $bid = mysqli_real_escape_string($con, $_POST['bid'][$j]);
                $gid = mysqli_real_escape_string($con, $_POST['gid'][$j]);
                $vid = mysqli_real_escape_string($con, $_POST['vid'][$j]);
                $habitat = mysqli_real_escape_string($con, $_POST['habitat'][$j]);
                $total_unit = mysqli_real_escape_string($con, $_POST['total_unit'][$j]);
                $wrkng_unit = mysqli_real_escape_string($con, $_POST['wrkng_unit'][$j]);
                $sub_work = mysqli_real_escape_string($con, $_POST['sub_work'][$j]);
                $vendor_name = mysqli_real_escape_string($con, $_POST['vendor_name'][$j]);
                $jo_no = mysqli_real_escape_string($con, $_POST['jo_no'][$j]);
                $no_of_labour = mysqli_real_escape_string($con, $_POST['no_of_labour'][$j]);
                $work_value = mysqli_real_escape_string($con, $_POST['work_value'][$j]);
                $work_percent = mysqli_real_escape_string($con, $_POST['work_percent'][$j]);
                $habi_work_percent = mysqli_real_escape_string($con, $_POST['totalwork_percent'][$j]);
                $activity = mysqli_real_escape_string($con, $_POST['activity'][$j]);
                $work_remark = mysqli_real_escape_string($con, $_POST['work_remark'][$j]);

                // Handle completed activity
                if ($activity == 'Completed') {
                    $cmpl_dt = date('Y-m-d H:i:s');
                    $cmplt_unit = $wrkng_unit;
                } else {
                    $cmpl_dt = '';
                    $cmplt_unit = '0';
                }

                // Update subwork table
                $inssub = "UPDATE `prj_dpr_subwork` 
                           SET `project_name`='$project_name', 
                               `sub_prj_id`='$sp_id', 
                               `did`='$did', 
                               `bid`='$bid', 
                               `gid`='$gid', 
                               `vid`='$vid', 
                               `habitat`='$habitat', 
                               `total_unit`='$total_unit', 
                               `cmplt_unit`='$cmplt_unit', 
                               `wrkng_unit`='$wrkng_unit', 
                               `sub_work`='$sub_work', 
                               `vendor_name`='$vendor_name', 
                               `jo_no`='$jo_no', 
                               `no_of_labour`='$no_of_labour', 
                               `work_value`='$work_value', 
                               `work_percent`='$work_percent', 
                               `habi_work_percent`='$habi_work_percent', 
                               `activity`='$activity', 
                               `cmpl_dt`='$cmpl_dt', 
                               `work_remark`='$work_remark' 
                           WHERE `dprwrk_id`='$new_id'";
                mysqli_query($con, $inssub);

                // Update approval table
                $ordmsg_sql = "UPDATE `prj_dpr_aprrove` 
                               SET status='98' 
                               WHERE dpr_id='$new_id' AND (status = 2 OR status = 99)";
                mysqli_query($con, $ordmsg_sql);

                // Insert new approval entry
                $squeryl = "INSERT INTO `prj_dpr_aprrove` 
                            (`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`,`remark`, `apvl_stage`, `dpr_id`, `hold_days`, `hold_end_date`, `ip_address`) 
                            VALUES ('$unique_id', 'Request Updated', '$report_id', '$created_on','0', 'Updated', '0', '$new_id', '', '', '$ip_address')";
                mysqli_query($con, $squeryl);
            }
        }

        if ($inssub) {
            $getprj = mysqli_query($con, "SELECT pname FROM prj_project WHERE id=$project_name");
            $proj_nmss = mysqli_fetch_object($getprj);
            $proj_nm = $proj_nmss->pname;

            $getprjss = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id=$sp_id");
            $sub_proj_nmss = mysqli_fetch_object($getprjss);
            $sub_proj_nm = $sub_proj_nmss->spname;
             $sql_fetch = mysqli_query($con,"SELECT prj_dpr_work.approve,prj_dpr_work.apprv_stage,prj_dpr_work.report_submit_by,prj_project.pname,prj_subproject.spname,prj_dpr_subwork.habitat,prj_dpr_subwork.project_name,prj_dpr_subwork.sub_prj_id,prj_dpr_subwork.work_value FROM `prj_dpr_work`  INNER JOIN prj_dpr_subwork ON prj_dpr_work.unique_id=prj_dpr_subwork.unique_id AND prj_dpr_work.`id`= prj_dpr_subwork.dprwrk_id INNER JOIN prj_project ON prj_dpr_subwork.project_name=prj_project.id INNER JOIN prj_subproject ON prj_dpr_subwork.`project_name`=prj_subproject.id WHERE prj_dpr_work.`id` = '$new_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve;
            $stage_no1 = $fetch->apprv_stage;
            $project_nm = $fetch->project_name;
            $subproject_nm = $fetch->sub_prj_id;
            $value=$fetch->work_value;
            $approve_datess = date('d-m-Y');
            //- employee name
            $empName = getEmpByName($con,$fetch->report_submit_by); 
            $get_tbl="prj_dpr_aprrove";
            $frngky="dpr_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";
            $deptid = getdeptid($con, $report_id);
            $notificationmsg = "New Work update for Project: " . $proj_nm . " and sub project: " . $sub_proj_nm . " Habitat:" . $habitat . " and created on date:" . $approve_datess . " Work update by:" . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for approval from your Side";
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$project_nm,$subproject_nm, $deptid,$value,$report_id,$get_tbl,$frngky,$lastdpr_id,$frntbl_sts, $frntbl_stg,$frntbl_app);
            $approver_ids = explode(',', $employeeid);
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "Work Update", "", $menulink_url, "", $notificationmsg, $approver_id, $report_id, $created_on);
            }

            $msg = "Work Update Updated Successfully."; 
            $_SESSION['msg'] = $msg;
            $history = "-2";
        } else {
            $existmsg = "Work Update Not Updated."; 
            $_SESSION['existmsg'] = $existmsg;
        }

        echo "<script>";
        echo "document.location='work_update/wp_user_list.php'";
        echo "</script>";
    }
}
?>

        <script>

            $(document).ready(function() {

              $("#did").change(function() { 

                var dist_id = $("#did").val();

                var prj_id = $("#project_name").val();

                var sub_project = $("#sub_project").val();

                

                if(dist_id != "") {

                    $.ajax({

                        url:"get_dpr_loctn.php", 

                        data:{d_id:dist_id,pj_id:prj_id,sp_id:sub_project},

                        type:'POST',

                        success:function(response) {

                            var resp = $.trim(response);

                            $("#bid").html(resp);

                        }

                    });

                } else {

                  $("#bid").html("<p>NO RECORDS FOUND</p>");

                }

              });



              $("#bid").change(function() { 

                var blk_id = $("#bid").val();

                var prj_id = $("#project_name").val();

                var sub_project = $("#sub_project").val();

                

                if(blk_id != "") {

                    $.ajax({

                        url:"get_dpr_loctn.php", 

                        data:{b_id:blk_id,pj_id:prj_id,sp_id:sub_project},

                        type:'POST',

                        success:function(response) {

                            var resp = $.trim(response);

                            $("#gid").html(resp);

                        }

                    });

                } else {

                  $("#gid").html("<p>NO RECORDS FOUND</p>");

                }

              });



              $("#gid").change(function() { 

                var gp_id = $("#gid").val();

                var prj_id = $("#project_name").val();

                var sub_project = $("#sub_project").val();

                

                if(gp_id != "") {

                    $.ajax({

                        url:"get_dpr_loctn.php", 

                        data:{g_id:gp_id,pj_id:prj_id,sp_id:sub_project},

                        type:'POST',

                        success:function(response) {

                            var resp = $.trim(response);

                            $("#vid").html(resp);

                        }

                    });

                } else {

                  $("#vid").html("<p>NO RECORDS FOUND</p>");

                }

              });



              $("#vid").change(function() { 

                var vl_id = $("#vid").val();

                var prj_id = $("#project_name").val();

                var sub_project = $("#sub_project").val();

                

                if(vl_id != "") {

                    $.ajax({

                        url:"get_dpr_loctn.php", 

                        data:{v_id:vl_id,pj_id:prj_id,sp_id:sub_project},

                        type:'POST',

                        success:function(response) {

                            var resp = $.trim(response);

                            $("#habitat").html(resp);

                        }

                    });

                } else {

                  $("#habitat").html("<p>NO RECORDS FOUND</p>");

                }

              });

            });

        </script>


<?php

    $report_id = $_SESSION['ERP_SESS_ID'];
    $sel = "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_manpower` a WHERE z.`company_supervisor`= $report_id AND a.`prj_id` = x.`id` AND a.`unique_id` = z.`unique_id` AND x.`project_name` = y.`id` ";
    $res = mysqli_query($con,$sel);      
?>
<?php 

    $new_val = $_GET['value'];

    if($new_val == 'yes'){ ?>



 <script>

    // Form Validation

    $(document).ready(function(){

        

    $("#dailysbmt").click(function(){

        

    var project_name = $("#project_name").val();

    var sub_project = $("#sub_project").val();

    var did = $("#did").val();

    var bid = $("#bid").val();

    var gid = $("#gid").val();

    var vid = $("#vid").val();

    var habitat = $("#habitat").val();

    //var site_name = $("#site_name").val();

    //var site_pic = $("#site_pic").val();

    var sub_work = $("#sub_work").val();

    var vendor_name = $("#vendor_name").val();

    //var work_value = $("#work_value").val();

    var work_percent = $("#work_percent").val();

    //var activity = $("#activity").val();

    var issues = $("#issues").val();

    var site_issue = $("#site_issue").val();

    var remarks = $("#remarks").val();
    if( project_name ==''){

    $('#project_name').css("border","2px solid #ec1313");

    alert("Select Cost Center");

    $('#project_name').focus();

    return false;

    }

    else if( sub_project ==''){

    $('#project_name').css("border","1px solid #D3D3D3");

    $('#sub_project').css("border","2px solid #ec1313");

    alert("Select Sub Project");

    $('#sub_project').focus();

    return false;

    }

    else if( did ==''){

    $('#project_name,#sub_project').css("border","1px solid #D3D3D3");



    $('#did').css("border","2px solid #ec1313");

    alert("Select District");

    $('#did').focus();

    return false;

    }

    else if( bid ==''){

    $('#project_name,#sub_project,#did').css("border","1px solid #D3D3D3");



    $('#bid').css("border","2px solid #ec1313");

    alert("Select Block");

    $('#bid').focus();

    return false;

    }

    else if( gid ==''){

    $('#project_name,#sub_project,#did,#bid').css("border","1px solid #D3D3D3");



    $('#gid').css("border","2px solid #ec1313");

    alert("Select Grampanchayat");

    $('#gid').focus();

    return false;

    }

    else if( vid ==''){

    $('#project_name,#sub_project,#did,#bid,#gid').css("border","1px solid #D3D3D3");



    $('#vid').css("border","2px solid #ec1313");

    alert("Select Village");

    $('#vid').focus();

    return false;

    }

    else if( habitat ==''){

    $('#project_name,#sub_project,#did,#bid,#gid,#vid').css("border","1px solid #D3D3D3");



    $('#habitat').css("border","2px solid #ec1313");

    alert("Select Habitat");

    $('#habitat').focus();

    return false;

    }

    else if( sub_work ==''){

    $('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat').css("border","1px solid #D3D3D3");



    $('#sub_work').css("border","2px solid #ec1313");

    alert("Select Sub Work");

    $('#sub_work').focus();

    return false;

    }

    else if( vendor_name ==''){

    $('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work').css("border","1px solid #D3D3D3");



    $('#vendor_name').css("border","2px solid #ec1313");

    alert("Select Vendor");

    $('#vendor_name').focus();

    return false;

    }

    else if( work_percent ==''){

    $('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");



    $('#work_percent').css("border","2px solid #ec1313");

    alert("Enter Work Percent");

    $('#work_percent').focus();

    return false;

    }

    else if( remarks ==''){

    $('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_percent,#issues,#site_issue').css("border","1px solid #D3D3D3");



    $('#remarks').css("border","2px solid #ec1313");

    alert("Enter Remarks");

    $('#remarks').focus();

    return false;

    }

    else {

        return true;

    }



    });

    });



</script>



<script type="text/javascript">

    $(document).ready(function(){

        $("#dailysbmt").click(function(){

            //alert("HELLO");

            //$("#wrkng_unit").keyup(function(){

            var wrk = parseInt($("#wrkng_unit").val());

            var cmp = parseInt($("#lft_unit").val());



            if(wrk > cmp){

                alert("Working unit should not be greater than no of unit left");

                $("#wrkng_unit").focus();

                return false;

            }else{

                return true;

            }

        });

    });

</script>



<?php } ?>

<script>

    $(document).ready(function() {

      $("#sub_project").change(function() { 

        var sup_id = '<?php echo $report_id; ?>'

        //alert(sup_id);

        var prj_id = $("#project_name").val();

        var sub_project = $("#sub_project").val();

        

        if(prj_id != "") {

          $.ajax({

            url:"get_dpr_district.php",

            data:{p_id:prj_id, sid:sup_id, sp_id:sub_project},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#did").html(resp);

            }

          });

        }



        if(prj_id != "") {

          $.ajax({

            url:"get_dpr_subwork.php",

            data:{p_id:prj_id, sid:sup_id, sp_id:sub_project},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#sub_work").html(resp);

            }

          });

        }

      });

    });

</script>



<script>

    $(document).ready(function() {

        $("#habitat").change(function() { 

            var sup_id = '<?php echo $report_id; ?>'

            //alert(sup_id);

            var prj_id = $("#project_name").val();

            var sub_project = $("#sub_project").val();

            var hab = $("#habitat").val();

            var vlg_id = $("#vid").val();

            var sub_work = $("#sub_work").val();



            if(prj_id != "") {

              $.ajax({

                url:"get_dpr_vendor.php",

                data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work},

                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $("#vendor_name").html(resp);

                }

              });

            }

        });

        $(document).ready(function () {
            function setInputsReadOnly(readOnly) {
        $("#work_percent, #totalwork_percent, #work_value, #work_remark,#wrkng_unit,#activity").prop("readonly", readOnly);
    }

    // Check if sub-work is already selected on page load
    var subWorkSelected = $("#sub_work").val() !== "";
    setInputsReadOnly(subWorkSelected);
//alert(subWorkSelected);
    // Event listener for sub-work dropdown change
    $("#sub_work").change(function() {
        // Remove read-only attribute when sub-work selection changes
        setInputsReadOnly(false);
          $("#work_percent, #totalwork_percent, #work_value, #test_vlu, #work_remark,#wrkng_unit").val('');
    });
    $("#sub_work").change(function () {
        $("#jo_no").empty().append('<option value="">Select Job Order</option>');
        var prj_id = $("#project_name").val();
        var sub_project = $("#sub_project").val();
        var hab = $("#habitat").val();
        var vlg_id = $("#vid").val();
        var sub_work = $("#sub_work").val();

        if (sub_work !== "") {
            $.ajax({
                url: "get_dpr_vendor.php",
                type: "POST",
                data: {
                    p_id: prj_id,
                    sid: sub_project,
                    hab_nm: hab,
                    vlg: vlg_id,
                    sub_work: sub_work,
                },
                success: function (response) {
                    var resp = $.trim(response);
                    $("#vendor_name").html(resp);
                    $("#vendor_name").prop("disabled", false); // Enable vendor dropdown
                     var options = `
                            <option value="">Select</option>
                            <option value="Completed">Completed</option>
                        `;
                        $("#activity").html(options);
                },
                error: function () {
                    $("#vendor_name").html("<option value=''>Error loading vendors</option>");
                    $("#vendor_name").prop("disabled", true); // Disable vendor dropdown on error
                },
            });
        } else {
            $("#vendor_name").html("<option value=''>Select Vendor</option>");
            $("#vendor_name").prop("disabled", true); // Disable vendor dropdown
        }
    });
});


        $("#vendor_name").change(function() { 

            var sup_id = '<?php echo $report_id; ?>'

            //alert(sup_id);

            var prj_id = $("#project_name").val();

            var sub_project = $("#sub_project").val();

            var hab = $("#habitat").val();

            var vlg_id = $("#vid").val();

            var sub_work = $("#sub_work").val();

            var vendor_id = $("#vendor_name").val();



            if(prj_id != "") {

              $.ajax({

                url:"get_dpr_vendor_jo.php",

                data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work,vendor_id:vendor_id},

                type:'POST',

                success: function (response) {
                    var resp = $.trim(response);
                    $("#jo_no").html(resp);
                    $("#jo_no").prop("disabled", false); // Enable "Job Order" dropdown
                },
                error: function () {
                    $("#jo_no").html("<option value=''>Error loading job orders</option>");
                    $("#jo_no").prop("disabled", true); // Make "Job Order" readonly on error
                },

              });

            } else {
            $("#jo_no").html("<option value=''>Select Job Order No</option>");
            $("#jo_no").prop("disabled", true); // Make "Job Order" readonly if sub-work is empty
        }

        });

    });

</script>


<script>

    $(document).ready(function() {

        $("#habitat").change(function() { 

            var sup_id = '<?php echo $report_id; ?>'

            //alert(sup_id);

            var prj_id = $("#project_name").val();

            var sub_project = $("#sub_project").val();

            var hab = $("#habitat").val();

            // var vlg_id = $("#vid").val();



            if(prj_id != "") {

              $.ajax({

                url:"get_dpr_unit.php",

                data:{p_id:prj_id, sid:sub_project, hab_nm:hab},

                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  //$("#total_unit").val(resp);

                  var str = resp;

                  var unit_id = str.split("*");



                  $("#total_unit").val(unit_id[0]);

                  $("#curnt_unit").val(unit_id[1]);

                }

              });

            }

        });

    });

</script>



<script>
    $(document).ready(function(){
        $("#wrkng_unit").keyup(function(){
            var wrk = parseFloat($("#wrkng_unit").val());
            var cmp = parseFloat($("#lft_unit").val());
            var unit_prcnt = $("#unit_prcnt").val();
            var ttl = $("#test_vlu").val();
            var ttl_wrk_unt = $("#ttl_wrk_unt").val();
            var shw_pctn = $("#shw_pctn").val();
            if(wrk > cmp){
                $("#wrkng_unit").val('');
                 $("#work_percent").val('');
                  $("#work_value").val('');
                  $("#work_percent1").val('');
                  wrk='';
                alert("Working unit should not be greater than no of unit left");
            }
           if(wrk != "") {
              $.ajax({
                url:"get_ttl_prcnt.php",
                data:{wrk_unt:wrk, untp:unit_prcnt, ttl_vlu:ttl, ttlw:ttl_wrk_unt, shwp:shw_pctn,cmp:cmp},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  var str = resp;
                  var unit_id = str.split("*");
                  $("#work_percent").val(unit_id[0]);
                  $("#work_value").val(unit_id[1]);
                  $("#work_percent1").val(unit_id[2]);
            var workp = (unit_id[0]);
            var shw = $("#shw_pctsn").val();
            var totshw = 100-(shw);
                if(workp !="")
                  {
                    if(shw !="")
                    {
                    var toalpercs = totshw*(workp/100).toFixed(2);
                    $("#totalwork_percent").val(toalpercs);
                    }
                  }
                }
              });
            }
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#work_percent").blur(function(){
            var prcnt = parseFloat($(this).val());
            var ttl_prcnt = parseFloat($("#ttl_prcnt").val());

            var ttl_wrk_unt = $("#wrkng_unit").val();

            var asgnd_unit = $("#asgnd_unit").val();
            var wp = parseFloat($("#work_percent1").val());
            if(prcnt < wp){

                alert("Work Percent should not be less than "+wp+'%');

                $("#work_percent").val(wp);

            }



            if((prcnt == 100) && (ttl_wrk_unt != asgnd_unit)){

                $("#wrkng_unit").val('');

                 $("#work_percent").val('');

                  $("#work_value").val('');

                  $("#work_percent1").val('');

                alert("For 100% of work assigned qty should be match with given working unit.");

            }



            var smprcnt = prcnt+ttl_prcnt;



            if(smprcnt > 100){

                $("#wrkng_unit").val('');

                 $("#work_percent").val('');

                  $("#work_value").val('');

                  $("#work_percent1").val('');

                alert("Percent of work should not be greater than 100%");

            }



            if(smprcnt==100 && (ttl_wrk_unt != asgnd_unit))

            {

                $("#wrkng_unit").val('');

                 $("#work_percent").val('');

                  $("#work_value").val('');

                  $("#work_percent1").val('');

                alert("For 100%  work complete  No of unit left must be same with working unit.");

            }

        });

    });

</script>



<script>

    $(document).ready(function(){

        $(".content1").show();

        $("#activity").change(function(){

            var actvt = $(this).val();



            if(actvt == 'Completed'){

                $('#wrkng_unit').attr('required',true);

                $(".content1").show();

            }else{

                $('#wrkng_unit').attr('required',false);

                $(".content1").hide();

                $("#wrkng_unit").val('');

                 $("#work_percent").val('');

                  $("#work_value").val('');

                  $("#work_percent1").val('');
            }
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#jo_no").change(function(){
            var spj = $("#sub_project").val();
            var prjid = $("#project_name").val();
            var sub_work = $("#sub_work").val();
            var habitat = $("#habitat").val();
            var vendor_name = $("#vendor_name").val();
            var did = $("#did").val();
            var bid = $("#bid").val();
            var gid = $("#gid").val();
            var vid = $("#vid").val();
            var jo_no = $(this).val();
            if(jo_no != "") {
              $.ajax({
                url:"get_ttl_prcnt.php",
                data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  var str = resp;
                  var unit_id = str.split("*");
                  $("#ttl_prcnt").val(unit_id[0]);

                  $("#shw_pct").text(unit_id[1]);

                  $("#shw_pctn").val(unit_id[2]);

                  $("#shw_vlu").text(unit_id[3]);

                  $("#ttl_wrk_unt").val(unit_id[4]);
                }
              });
            }
        });
        $("#jo_no").change(function(){
            var spj = $("#sub_project").val();
            var prjid = $("#project_name").val();
            var sub_work = $("#sub_work").val();
            var habitat = $("#habitat").val();
            var vendor_name = $("#vendor_name").val();
            var did = $("#did").val();
            var bid = $("#bid").val();
            var gid = $("#gid").val();
            var vid = $("#vid").val();
            var jo_no = $(this).val();
            if(jo_no != "") {
              $.ajax({
                url:"get_worktotal.php",
                data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  if(resp != "")
                  {
                    $("#worktotal").show();

                    $("#shw_pcts").text(resp);

                    $("#shw_pctsn").val(resp);



                  }else{

                    $("#worktotal").hide();

                    $("#shw_pcts").text('');

                    $("#shw_pctsn").val('');

                  }
                }
              });
               $.ajax({
                url:"joborder_worktotal.php",
                data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
                type:'POST',
                success:function(response) {
                  var respd = $.trim(response);
                  if(respd != "")
                  {
                    $("#shw_pcts").text(respd);    
                  }
                }
              });
               $.ajax({
                url:"joborder_workupdate_chk.php",
                data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
                type:'POST',
                success:function(response) {
                  var respd = $.trim(response);              
                  if(respd != "")
                  {
                    $("#shw_err").html(respd);  
                    $("#dailysbmt").prop('disabled',true);
                  }
                  else{
                    $("#shw_err").html('');     
                    $("#dailysbmt").prop('disabled',false);
                  }                
                }
              });
            }
        });
    });

</script>





<script>

    $(document).ready(function() {

        $("#jo_no").change(function() { 
            var jo_no = $(this).val();

            var sub_work = $("#sub_work").val();

            var habitat = $("#habitat").val();

            var vendor_name = $("#vendor_name").val();

            var z = 1;



            if(jo_no != "") {

              $.ajax({

                url:"get_show_percent.php",

                data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:z,jo_no:jo_no},

                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $("#show_percent").html(resp);

                }

              });

            }

        });

    });

</script>
<script>

    $(document).ready(function() {
        $("#jo_no").change(function() { 

            var sub_work = $("#sub_work").val();

            var habitat = $("#habitat").val();

            var vendor_name = $("#vendor_name").val();

            var project_name = $("#project_name").val();

            var sub_project = $("#sub_project").val();

            var jo_no = $("#jo_no").val();

            var z = 1;
            if(jo_no != "") {
              $.ajax({
                url:"get_asgn_qty.php",
                data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:z, p_nm:project_name, sp_nm:sub_project,jo_no:jo_no},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  var str = resp;
                  var unit_id = str.split("*");
                  $("#asgnd_unit").val(unit_id[0]);

                  $("#lft_unit").val(unit_id[1]);

                  $("#unit_prcnt").val(unit_id[2]);

                }
              });
            }
            else{
                $("#asgnd_unit").val('');
                  $("#lft_unit").val('');
                  $("#unit_prcnt").val('');
            }
        });
    });
</script>
<script>

    $(document).ready(function() {

      $("#project_name").change(function() { 

        var p_id = $(this).val();

        var rept = <?=$report_id;?>

        if(p_id != "") {

          $.ajax({

            url:"getsp.php",

            data:{prid:p_id,resp:rept},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#sub_project").html(resp);

            }

          });

        } else {

          $("#sub_project").html("<option value=''>------- Select --------</option>");

        }

      });

    });
$(document).ready(function () {
    $("#sub_work").change(function () {
        var sub_work = $(this).val(); // Get the selected sub-work value

        if (sub_work !== "") {
            // Show the "No of Unit Left" section if a sub-work is selected
            $("#unit_left_block").show();
        } else {
            // Hide the "No of Unit Left" section if no sub-work is selected
            $("#unit_left_block").hide();
        }
    });
});

</script>

 <div id="wrapper">
   <div id="page-wrapper">
     <section class="top-sec">
         <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 fw-bolder text-center">
                        WORKUPDATE EDIT FORM
                        <span class="float-right list_icon mt-1">
                            <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
            </div>
               <div class="row">
                
                <?php 
                    if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                ?>
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <div id="shw_err"></div>
                <?php
                    $report_id = $_SESSION['ERP_SESS_ID'];
                   $id=$_GET['id'];
      $get_val="SELECT DISTINCT 
                        x.*, x.id as main_id,
                        p.*, 
                        proj.pname, 
                        subproj.spname, 
                        m.fullname AS empflnm, 
                        vendor.vendor_name
                    FROM 
                        `prj_dpr_work` x
                    INNER JOIN 
                        `prj_dpr_subwork` p ON x.`unique_id` = p.`unique_id` AND x.id = p.dprwrk_id
                    INNER JOIN 
                        `prj_dpr_aprrove` s ON x.`unique_id` = s.`prjm_id`  AND x.`id` = s.`dpr_id`
                    INNER JOIN 
                        `prj_project` proj ON p.`project_name` = proj.`id`
                    INNER JOIN 
                        `prj_subproject` subproj ON p.`sub_prj_id` = subproj.`id`
                    INNER JOIN 
                        `prj_vendor` vendor ON p.`vendor_name` = vendor.`id`
                    LEFT JOIN 
                        `mstr_emp` m ON x.`report_submit_by` = m.`id`
                    WHERE  x.`status` = '1' AND x.id='$id'";  
                      $get_data_dtls=mysqli_query($con, $get_val);   
                      $get_all_data=mysqli_fetch_object($get_data_dtls);
                     $new = $_GET['value'];
            
                    if($new == 'yes'){

                ?>
                <div class="newAdd">

                    <div class="col-lg-12" style="border: 3px double darkgrey;padding: 15px;border-radius: 15px 30px;">
                    <div class="col-lg-12">

                        <div class="col-lg-2">

                        <div class="form-group">

                            <label for="project_name">Project</label>

                           <select name="project_name[]" id="project_name" class="form-control select2">
                               <option>Select Project</option>
                                <?php  
                                    $prjqry = mysqli_query($con, "SELECT y.* FROM `prj_dpr_work` z,`prj_dpr_subwork` x, `prj_project` y WHERE z.`id` = $id AND x.`project_name` = y.`id` AND x.unique_id=z.unique_id");
                                    $ftchprj = mysqli_fetch_object($prjqry);
                                    if ($ftchprj) {
                                        echo "<option value='" . $ftchprj->id . "' selected>" . $ftchprj->pname . "</option>";
                                    }
                                    $sel = "SELECT DISTINCT y.`pname`, y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_manpower` a WHERE z.`company_supervisor`= $report_id AND a.`prj_id` = x.`id` AND a.`unique_id` = z.`unique_id` AND x.`project_name` = y.`id` and x.`approve_status`='1'";
                                    $res = mysqli_query($con, $sel);
                                    while ($row = mysqli_fetch_array($res)) {
                                        if ($row['prid'] != $ftchprj->id) { // Exclude duplicate
                                            echo "<option value='" . $row['prid'] . "'>" . $row['pname'] . "</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>

                    </div>
                     <div class="col-lg-2">
                            <div class="form-group">
                                <label for="sub_project">Sub Project</label>
                                <select name="sub_project[]" id="sub_project" class="form-control select2">
                                    <option value="">Select Sub Project</option>
                                    <?php
                                    $subPrjQry = mysqli_query($con, "SELECT y.* FROM `prj_dpr_work` z,`prj_dpr_subwork` x, `prj_subproject` y WHERE z.`id` = $id AND x.`sub_prj_id` = y.`id` AND x.unique_id=z.unique_id");
                                    $subProject = mysqli_fetch_object($subPrjQry);
                                    if ($subProject) {
                                        echo "<option value='" . $subProject->id . "' selected>" . $subProject->spname . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                       </div>

                   <div class="col-lg-2">
                        <div class="form-group">
                            <label for="did">District Name</label>
                            <select name="did[]" id="did" class="form-control select2">
                                <option value="">Select District</option>
                                <?php                            
                                $districtQuery = mysqli_query($con, "SELECT y.* FROM `prj_dpr_work` z,`prj_dpr_subwork` x, `prj_district` y WHERE z.`id` = $id AND x.`did` = y.`id`AND x.unique_id=z.unique_id");
                                $district = mysqli_fetch_object($districtQuery);
                                if ($district) {
                                    echo "<option value='" . $district->id . "' selected>" . $district->distname . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>


                    <div class="col-lg-2">

                        <div class="form-group">

                            <label for="bid">Block Name</label>

                            <select name="bid[]" id="bid" class="form-control select2">

                                <option value="">Select Block</option>
                             <?php
                                $blocknameQuery = mysqli_query($con, "SELECT y.* FROM  `prj_dpr_work` z,`prj_dpr_subwork` x, `prj_block` y WHERE z.`id` = $id AND x.`bid` = y.`id`AND x.unique_id=z.unique_id");
                                $blockname = mysqli_fetch_object($blocknameQuery);
                                if ($blockname) {
                                    echo "<option value='" . $blockname->id . "' selected>" . $blockname->blockname . "</option>";
                                }
                                ?>
                            </select>

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group">

                            <label for="gid">Gram Panchayat</label>

                            <select name="gid[]" id="gid" class="form-control select2">

                                <option value="">Select Grampanchayat</option>
                              <?php
                                $gpnameQuery = mysqli_query($con, "SELECT y.* FROM `prj_dpr_work` z,`prj_dpr_subwork` x, `prj_gpanchayat` y WHERE z.`id` = $id AND x.`gid` = y.`id`AND x.unique_id=z.unique_id");
                                $gpname = mysqli_fetch_object($gpnameQuery);
                                if ($gpname) {
                                    echo "<option value='" . $gpname->id . "' selected>" . $gpname->gpname . "</option>";
                                }
                                ?>
                            </select>

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group">

                            <label for="vid">Village Name</label>

                            <select name="vid[]" id="vid" class="form-control select2">

                                <option value="">Select Village</option>
                        <?php
                                $villageQuery = mysqli_query($con, "SELECT y.* FROM `prj_dpr_work` z,`prj_dpr_subwork` x, `prj_village` y WHERE z.`id` = $id AND x.`vid` = y.`id`AND x.unique_id=z.unique_id");
                                $village = mysqli_fetch_object($villageQuery);
                                if ($village) {
                                    echo "<option value='" . $village->id . "' selected>" . $village->villagename . "</option>";
                                }
                                ?>
                            </select>

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group">

                            <label for="habitat">Site / Habitat Name</label>

                            <select name="habitat[]" id="habitat" class="form-control select2">

                                <option value="">Select Habitat</option>
                            <?php
                                $habitatQuery = mysqli_query($con, "SELECT x.habitat FROM `prj_dpr_work` z,`prj_dpr_subwork` x WHERE z.`id` = $id AND x.unique_id=z.unique_id ");
                                $habitat = mysqli_fetch_object($habitatQuery);
                                if ($habitat) {
                                    echo "<option value='" . $habitat->habitat . "' selected>" . $habitat->habitat . "</option>";
                                }
                                ?>
                            </select>

                        </div>

                    </div>

                   <div class="col-lg-2" id="sub_work_block">
                        <div class="form-group">
                            <label for="sub_work">Sub Work</label>
                            <select name="sub_work[]" id="sub_work" class="form-control select2">
                                <option value="">Select Sub Work</option>
                                <?php
                                $selectedSubWorkQuery = mysqli_query($con, "SELECT y.`alias_name` ,y.id FROM `prj_dpr_subwork` x INNER JOIN `prj_dpr_work` z ON x.unique_id=z.unique_id INNER JOIN prj_sub_bms y WHERE z.`id` = $id AND x.`sub_work` = y.id");
                                $selectedSubWork = mysqli_fetch_object($selectedSubWorkQuery);
                                if ($selectedSubWork) {
                                    echo "<option value='" . $selectedSubWork->id . "' selected>" . $selectedSubWork->alias_name . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2" id="vendor_name_block">
                        <div class="form-group">
                            <label for="vendor_name">Vendor Name</label>
                            <select name="vendor_name[]" id="vendor_name" class="form-control select2" disabled>
                                <option value="">Select Vendor</option>
                                <?php
                                $selectedVendorQuery = mysqli_query($con, "SELECT y.`vendor_name` ,y.id FROM `prj_dpr_subwork` x INNER JOIN `prj_dpr_work` z ON x.unique_id=z.unique_id INNER JOIN prj_vendor y WHERE z.`id` = $id AND x.`vendor_name` = y.id");
                                $selectedVendor = mysqli_fetch_object($selectedVendorQuery);
                                if ($selectedVendor) {
                                    echo "<option value='" . $selectedVendor->id . "' selected>" . $selectedVendor->vendor_name . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2" id="job_order_block">
                        <div class="form-group">
                            <label for="jo_no">Job Order No</label>
                            <select name="jo_no[]" id="jo_no" class="form-control select2" disabled>
                                <option value="">Select Job Order No</option>
                                <?php
                                $selectedJobOrderQuery = mysqli_query($con, "SELECT x.`jo_no` FROM `prj_dpr_subwork` x INNER JOIN `prj_dpr_work` z ON x.unique_id=z.unique_id WHERE z.`id` = $id");
                                $selectedJobOrder = mysqli_fetch_object($selectedJobOrderQuery);
                                if ($selectedJobOrder) {
                                    echo "<option value='" . $selectedJobOrder->jo_no . "' selected>" . $selectedJobOrder->jo_no . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>




                    <div class="col-lg-2" >

                        <div class="form-group" style="display:none;">

                            <label for="total_unit">Total Unit</label>

                            <input type="text" name="total_unit[]" id="total_unit" class="form-control" readonly>

                            <input type="hidden" name="work_percent1" id="work_percent1">

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group" id="assign" style="display:none;">

                            <label for="asgnd_unit">Assigned Unit</label>

                            <input type="text" name="asgnd_unit[]" id="asgnd_unit" class="form-control" readonly>

                            <input type="hidden" name="unit_prcnt" id="unit_prcnt" readonly class="form-control">

                        </div>

                    </div>



                   <div class="col-lg-2" id="unit_left_block" style="display: none;">
                        <div class="form-group">
                            <label for="lft_unit">No of Unit Left</label>
                            <input type="text" name="lft_unit[]" id="lft_unit" class="form-control" readonly>
                            <input type="hidden" name="ttl_prcnt" id="ttl_prcnt" class="form-control" readonly>
                            <input type="hidden" name="ttl_wrk_unt" id="ttl_wrk_unt" class="form-control" readonly>
                        </div>
                    </div>
                    <?php  
                    if (isset($_GET['id'])) {
                    ?>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="activity">Achievement</label>
                            <select name="activity[]" id="activity" class="form-control">
                                <?php  
                                if ($get_all_data->work_percent != '' && $get_all_data->wrkng_unit == '') {
                                    echo '<option value="">Select</option>';
                                    echo '<option value="Completed">Completed</option>';
                                } else {
                                    echo '<option value="Completed">Completed</option>';
                                    echo '<option value="">Select</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <?php 
                    }
                    ?>
                    <div class="col-lg-2 content1">

                        <div class="form-group">

                            <label for="wrkng_unit">Working Unit</label>

                            <input type="text" name="wrkng_unit[]" id="wrkng_unit" class="form-control wrkng" value="<?php echo $get_all_data->wrkng_unit; ?>">

                        </div>

                    </div>

        <script>

            $(document).ready(function() {

              $("#vendor_name").change(function() { 

                var sub_id = $("[id='sub_work']").val();

                var prj = $("#project_name").val();

                var spj = $("#sub_project").val();

                var vnd_id = $("#vendor_name").val();

                var habt = $("#habitat").val();



                if(sub_id != "") {

                  $.ajax({

                    url:"getmaterial.php",

                    data:{s_id:sub_id,pid:prj,sp_id:spj,vndrn:vnd_id,hab_nmd:habt},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("[id='matid']").html(resp);

                    }

                  });

                } else{

                    $("#mat_id").hide();

                }

              });

            });

        </script>

 <div class="col-lg-2">

            <div class="form-group">

                <label for="work_percent">% of Work<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pct"></span>%)</span></label>

                <input type="text" name="work_percent[]" id="work_percent" class="form-control" placeholder="Enter Percent Of Work" onkeypress="ValidateNumberOnly();" value="<?php echo $get_all_data->work_percent; ?>">

                <input type="hidden" name="shw_pctn" id="shw_pctn">

            </div>

        </div>



        <div class="col-lg-2" id="worktotal" style="display:none">

            <div class="form-group">

                <label for="work_percent">% of Worktotal<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pcts"></span>%)</label>

                <input type="text" name="totalwork_percent[]" id="totalwork_percent" class="form-control" onkeypress="ValidateNumberOnly();" readonly >

            <input type="hidden" name="shw_pctsn" id="shw_pctsn">

            </div>

        </div>

        <div class="col-lg-2">

            <div class="form-group">

                <label for="work_value">Value<span style="color: green;font-weight: bold;">(Completed = <span id="shw_vlu"></span>)</span></label>

                <input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total  Value" readonly value="<?php echo $get_all_data->work_value; ?>">

            </div>

        </div>



                    <script>

                        $(document).ready(function() {

                            $("#jo_no").change(function() { 

                                var sub_id = $("#sub_work").val();

                                var prj = $("#project_name").val();

                                var spj = $("#sub_project").val();

                                var vndr = $("#vendor_name").val();

                                var hab = $("#habitat").val();
                                 var jo_no = $(this).val();



                                if(sub_id != "") {

                                  $.ajax({

                                    url:"get_bmvlu.php",

                                    data:{s_id:sub_id,pid:prj,sp_id:spj,vndr_id:vndr,habt:hab,jono:jo_no},

                                    type:'POST',

                                    success:function(response) {

                                        



                                      var resp = $.trim(response);

                                      //alert(resp);

                                      $("#test_vlu").val(resp);

                                    }

                                  });

                                }

                            });



                            $("#work_percent").keyup(function(){

                                var prcnt = $(this).val();

                                var ttl = $("#test_vlu").val();

                                var totalwork = $("#totalwork_percent").val();



                                var new_val = ((prcnt*ttl)/100).toFixed(2);

            

                                $("#work_value").val(new_val);

                                var shw_pctsn = $("#shw_pctsn").val();

                                if(shw_pctsn!="")

                                {

                                var rem_pct = 100 -(shw_pctsn)

                                var toalperc = rem_pct*(prcnt/100).toFixed(2);



                                $("#totalwork_percent").val(toalperc);

                                }



                            });

                        });

                    </script>



                    <input type="hidden" name="test_vlu" id="test_vlu">
                        <div id="pmid">

                            

                        </div>

                    </div>

                    <div class="col-lg-12">

                        <div class="col-lg-4" style="margin-top: 20px;">

                            <div class="form-group">

                                <label for="work_remark">Remarks</label>

                                <textarea name="work_remark[]" id="work_remark" class="form-control"><?php echo $get_all_data->work_remark; ?></textarea>


                            </div>

                        </div>

                    </div>



                    <div class="fieldGroup" style="margin-top: 30px;">

                        <div class="col-lg-12" id="show_percent">

                            

                        </div>

                    </div>
                    </div><br>
                </div>
           <?php } ?>

                <div class="col-lg-12">

                   <input type="submit" name="dailysbmt" id="dailysbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">

                </div>                              
            </form>
                <p style="padding-top:20px;">&nbsp;</p>                        
                </div>
            </div>
       <?php require_once('../../new_footer.php'); ?>
       </section>
        </div>

      

        <!-- Check both the address same as billing_details -->
<script type="text/javascript">
     function ValidateNumberOnly()
    {
   if ((event.keyCode < 48 || event.keyCode > 57)) 
    {
       event.returnValue = false;
    }
    }
</script>


