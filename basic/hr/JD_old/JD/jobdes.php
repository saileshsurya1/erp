<?php 
    require_once "../../auth.php"; 
    require_once '../../new_header.php';
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>

<!-- old jd use -->

<!-- old jd end -->
<!-- new add -->
<?php if (isset($_POST["upjbdssbmt"]))
{
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $user_id = $_SESSION['ERP_SESS_ID'];

    $comp_prfl = mysqli_real_escape_string($con, $_POST["comp_prfl"]);

    $job_title = mysqli_real_escape_string($con, $_POST["job_title"]);

    $salary = mysqli_real_escape_string($con, $_POST["salary"]);

    $experience = mysqli_real_escape_string($con, $_POST["experience"]);

    $qualification = mysqli_real_escape_string($con, $_POST["qualification"]);

    $rept_per = $_POST["rept_per"];

    $department = $_POST["department"];

    $mnpwr_jrno = $_POST["mnpwr_jrno"];

    $shift_time = mysqli_real_escape_string($con, $_POST["shift_time"]);

    $hier_lev = mysqli_real_escape_string($con, $_POST["hier_lev"]);

    $job_loc = $_POST["job_loc"];

    $industry = mysqli_real_escape_string($con, $_POST["industry"]);

    $expertise = mysqli_real_escape_string($con, $_POST["expertise"]);

    $travl_reqmt = mysqli_real_escape_string($con, $_POST["travl_reqmt"]);

    $train_period = mysqli_real_escape_string($con, $_POST["train_period"]);

    $onsite_duty = mysqli_real_escape_string($con, $_POST["onsite_duty"]);

    $relocation = $_POST["relocation"];

    $pref_compn = mysqli_real_escape_string($con, $_POST["pref_compn"]);

    $jdmsg = $_POST["msg"];

    //$role_respo = mysqli_real_escape_string($con , $_POST['role_name']);
    $last_id_qry = mysqli_query($con, "SELECT `jdno` FROM `hr_job_description` order by `id` DESC limit 1;");
    $count = mysqli_num_rows($last_id_qry);
    if ($count >= 1)
    {
        $get_last_id = mysqli_fetch_object($last_id_qry);
        $req_auto_id = $get_last_id->jdno + 1;
    }
    else
    { 
        $req_auto_id = 1;
    }

    $created_on = date("Y-m-d H:i:s");
    $unique_id = rand(10000, 99999);

    if (isset($_GET["id"]))
    {
        $job_des_id = $_GET["id"];
    }
    $up_manp_data = mysqli_query($con, "UPDATE hr_manpower_requisition SET `is_job_des_added`='Pending' WHERE `id`='$job_des_id'");
    
    $query = "INSERT INTO hr_job_description (jdno, jrno, mnpwr_req_id, comp_prfl , job_title , salary , experience , qualification , rept_per ,department , shift_time , hier_lev , job_loc , industry, expertise, travl_reqmt ,train_period, onsite_duty ,relocation , pref_compn , created_on , unique_id, status, status_for_approve, stage_approve, created_by, approve_by) VALUES ('$req_auto_id' , '$mnpwr_jrno' , '$job_des_id' , '$comp_prfl' , '$job_title' , '$salary' , '$experience' , '$qualification' , '$rept_per' , '$department' , '$shift_time' , '$hier_lev' , '$job_loc' , '$industry' , '$expertise' , '$travl_reqmt' , '$train_period' , '$onsite_duty' , '$relocation' , '$pref_compn' ,  '$created_on' , '$unique_id' , '1','0','0','$user_id','0')";
    $sql = mysqli_query($con, $query);
    $last_ins_id = mysqli_insert_id($con);
    if ($sql)
    {
        // $upsql = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `is_job_des_added`='Completed' WHERE id=".$job_des_id);
        $go_name = $_POST["goal_name"];
        $role_name = $_POST["role_name"];
        $sk_name = $_POST["skill_name"];

        for ($i = 0;$i < count($go_name);$i++)
        {
            $g_name = mysqli_real_escape_string($con, $_POST["goal_name"][$i]);
            $inss = "INSERT INTO hr_job_goal (goal_name , unique_id , status) VALUES('$g_name','$unique_id' , '1')";
            $q = mysqli_query($con, $inss);
        }

        for ($i = 0;$i < count($sk_name);$i++)
        {
            $s_name = mysqli_real_escape_string($con, $_POST["skill_name"][$i]);
            $ins = "INSERT INTO hr_job_skill (skill_name , unique_id , status) VALUES('$s_name','$unique_id' , '1')";
            $r = mysqli_query($con, $ins);
        }

        for ($i = 0;$i < count($role_name);$i++)
        {
            $r_name = mysqli_real_escape_string($con, $_POST["role_name"][$i]);
            $ine = "INSERT INTO hr_job_role (role_name , unique_id , status) VALUES('$r_name','$unique_id' , '1')";
            $r = mysqli_query($con, $ine);
        }

        $jd_hstry_data = mysqli_query($con, "INSERT INTO hr_jd_action_msg (jd_id, message, message_by, created_on , stage,approval_status, status,stage_remark,`ip_address`) VALUES ('$unique_id' , '$jdmsg' , '$user_id' , '$created_on' , '0','0','1','Raised',$ip_address)");
        if($jd_hstry_data){

           $created_on = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'hr/JD/manage_jd.php';
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `id` FROM `hr_job_description` WHERE `id` = '$last_ins_id'"));
            $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$apprvrqry->created_by);
            $notificationmsg = "New Job Description is Created  by :  " . $created_by . " and pending for Approval in your side. "; 
            //notification msg
            saveNotice($con, $last_ins_id,"Job Description", '', "hr/JD/manage_jd.php", '', $notificationmsg, $reciever, $sessionid, $created_on);
            echo "<script>window.location.href = 'manage_jd.php'</script>";

        }
            

    }
    else
    {
        $msg = "Failed... Kindly Try Again.";
    }

} ?>

<!-- new add end -->

<?php //fetch query
if (isset($_GET["id"]))
{
    $id = $_GET["id"];
    $fetchqry = mysqli_query($con, "SELECT x.lname,y.* ,z.fullname ,w.dept_name FROM `hr_job_description` y, `hr_location` x, mstr_emp z, hr_department w WHERE y.id=$id AND y.job_loc = x.id AND y.department=w.id AND y.rept_per = z.id AND y.status='1' ");
    $result = mysqli_fetch_assoc($fetchqry);
    // echo '<pre>';print_r($result);
} ?>


        <title>Job Description Form : Suryam Group</title>

        

        <!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- // Used For Auto Typing Search-->


        <script>
            $(document).ready(function() {

                $("#jbdssbmt").click(function() {
                    
                    var comp_prfl = $("#comp_prfl").val();
                    
                    var job_title = $("#job_title").val();

                    var salary = $("#salary").val();

                    var experience = $("#experience").val();

                    var qualification = $("#qualification").val();

                    var rept_per = $("#rept_per").val();

                    var department = $("#department").val();

                    var shift_time = $("#shift_time").val();

                    var hier_lev = $("#hier_lev").val();

                    var job_loc = $("#job_loc").val();

                    var industry = $("#industry").val();

                    var goal_name = $("#goal_name").val();

                    var expertise = $("#expertise").val();

                    var skill_name = $("#skill_name").val();

                    var travl_reqmt = $("#travl_reqmt").val();

                    var train_period = $("#train_period").val();

                    var onsite_duty = $("#onsite_duty").val();

                    var relocation = $("#relocation").val();

                    var pref_compn = $("#pref_compn").val();

                    var role_respo = $("#role_name").val();

                    var msg = $(".jd_msg").val();

                    var no = /^[0-9]+\.?[0-9]*$/;

                    if (comp_prfl == '') {

                        $('#comp_prfl').css("border", "2px solid #ec1313");

                        alert("Enter Company Profile");

                        $('#comp_prfl').focus();

                        return false;

                    }

                    if (job_title == '') {

                        $('#comp_prfl').css("border", "1px solid #D3D3D3");

                        $('#job_title').css("border", "2px solid #ec1313");

                        alert("Enter Job Title");

                        $('#job_title').focus();

                        return false;

                    }

                    if (salary == '') {

                        $('#comp_prfl,#job_title').css("border", "1px solid #D3D3D3");

                        $('#salary').css("border", "2px solid #ec1313");

                        alert("Enter Salary Amount");

                        $('#salary').focus();

                        return false;

                    }

                    if (!salary.match(no)) {

                        $('#comp_prfl,#job_title').css("border", "1px solid #D3D3D3");

                        $('#salary').css("border", "2px solid #ec1313");

                        alert("Enter Salary Amount In Numbers");

                        $('#salary').focus();

                        return false;

                    }

                    if (experience == '') {

                        $('#comp_prfl,#job_title,#salary').css("border", "1px solid #D3D3D3");

                        $('#experience').css("border", "2px solid #ec1313");

                        alert("Enter Experience");

                        $('#experience').focus();

                        return false;

                    }

                    if (qualification == '') {

                        $('#comp_prfl,#job_title,#salary,#experience').css("border", "1px solid #D3D3D3");

                        $('#qualification').css("border", "2px solid #ec1313");

                        alert("Enter Qualification");

                        $('#qualification').focus();

                        return false;

                    }

                    if (rept_per == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification').css("border",
                            "1px solid #D3D3D3");

                        $('#rept_per').css("border", "2px solid #ec1313");

                        alert("Select Reporting Person");

                        $('#rept_per').focus();

                        return false;

                    }

                    if (department == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per').css("border",
                            "1px solid #D3D3D3");

                        $('#department').css("border", "2px solid #ec1313");

                        alert("Select Department");

                        $('#department').focus();

                        return false;

                    }

                    if (shift_time == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department').css(
                            "border", "1px solid #D3D3D3");

                        $('#shift_time').css("border", "2px solid #ec1313");

                        alert("Enter Shift Timing");

                        $('#shift_time').focus();

                        return false;

                    }

                    if (hier_lev == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time')
                            .css("border", "1px solid #D3D3D3");

                        $('#hier_lev').css("border", "2px solid #ec1313");

                        alert("Enter Hierarchy Level");

                        $('#hier_lev').focus();

                        return false;

                    }

                    if (job_loc == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev')
                            .css("border", "1px solid #D3D3D3");

                        $('#job_loc').css("border", "2px solid #ec1313");

                        alert("Select Job Location");

                        $('#job_loc').focus();

                        return false;

                    }

                    if (industry == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc')
                            .css("border", "1px solid #D3D3D3");

                        $('#industry').css("border", "2px solid #ec1313");

                        alert("Enter Industry");

                        $('#industry').focus();

                        return false;

                    }

                    if (goal_name == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry')
                            .css("border", "1px solid #D3D3D3");

                        $('#goal_name').css("border", "2px solid #ec1313");

                        alert("Enter Goals");

                        $('#goal_name').focus();

                        return false;

                    }

                    if (expertise == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name')
                            .css("border", "1px solid #D3D3D3");

                        $('#expertise').css("border", "2px solid #ec1313");

                        alert("Enter Expertise");

                        $('#expertise').focus();

                        return false;

                    }

                    if (skill_name == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise')
                            .css("border", "1px solid #D3D3D3");

                        $('#skill_name').css("border", "2px solid #ec1313");

                        alert("Enter Skills");

                        $('#skill_name').focus();

                        return false;

                    }

                    if (travl_reqmt == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name')
                            .css("border", "1px solid #D3D3D3");

                        $('#travl_reqmt').css("border", "2px solid #ec1313");

                        alert("Enter Travel Requirement");

                        $('#travl_reqmt').focus();

                        return false;

                    }

                    if (train_period == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name,#travl_reqmt')
                            .css("border", "1px solid #D3D3D3");

                        $('#train_period').css("border", "2px solid #ec1313");

                        alert("Enter Training Period");

                        $('#train_period').focus();

                        return false;

                    }

                    if (onsite_duty == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name,#travl_reqmt,#train_period')
                            .css("border", "1px solid #D3D3D3");

                        $('#onsite_duty').css("border", "2px solid #ec1313");

                        alert("Enter Onsite Duty");

                        $('#onsite_duty').focus();

                        return false;

                    }

                    if (relocation == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name,#travl_reqmt,#train_period,#onsite_duty')
                            .css("border", "1px solid #D3D3D3");

                        $('#relocation').css("border", "2px solid #ec1313");

                        alert("Select Relocation");

                        $('#relocation').focus();

                        return false;

                    }

                    if (pref_compn == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name,#travl_reqmt,#train_period,#onsite_duty,#relocation')
                            .css("border", "1px solid #D3D3D3");

                        $('#pref_compn').css("border", "2px solid #ec1313");

                        alert("Enter Prefered Sector/Companies");

                        $('#pref_compn').focus();

                        return false;

                    }

                    if (role_respo == '') {

                        $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name,#travl_reqmt,#train_period,#onsite_duty,#relocation,#pref_compn')
                            .css("border", "1px solid #D3D3D3");

                        $('#role_respo').css("border", "2px solid #ec1313");

                        alert("Enter Roles & Responsibilities");

                        $('#role_respo').focus();

                        return false;

                    } 
                    if (msg == '') {
                        
                    $('#comp_prfl,#job_title,#salary,#experience,#qualification,#rept_per,#department,#shift_time,#hier_lev,#job_loc,#industry,#goal_name,#expertise,#skill_name,#travl_reqmt,#train_period,#onsite_duty,#relocation,#pref_compn,#role_name').css("border","1px solid #D3D3D3");

                    $('.jd_msg').css("border","2px solid #ec1313");

                    alert("Please drop any message...");

                    $('.jd_msg').focus();

                    return false;

                    } else {

                        return true;

                    }

                })

            })
        </script>

        <script type="text/javascript">
            $(document).ready(function() {

                var max = 5; //Goal position Field

                var wrap = $(".input_fields_wrap");

                var add = $(".add_field_button");



                var x = 1;

                $(add).click(function(e) {

                    e.preventDefault();

                    if (x < max) {

                        x++;



                        $(wrap).append(
                            '<div id="append" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group">&nbsp;</div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="goal_name[]" id="goal_name" value="" class="form-control" autocomplete="off" placeholder="Goal"></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'
                        ); //add input box



                    }

                });



                $(wrap).on("click", ".remove_field", function(e) { //user click on remove text

                    e.preventDefault();

                    $(this).parent('#append').remove();
                    x--;

                })

            });
        </script>

        <script type="text/javascript">
            $(document).ready(function() {

                var max = 5; //Goal position Field

                var wrapper = $(".input_fields_wrapone");

                var addone = $(".addone_field_button");

                var x = 1;

                $(addone).click(function(e) {

                    e.preventDefault();

                    if (x < max) {

                        x++;

                        $(wrapper).append(
                            '<div id="appendone" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group">&nbsp;</div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="skill_name[]" id="skill_name"value=""class="form-control" autocomplete="off" placeholder="Skill"></div></div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'
                        ); //add input box

                    }

                });

                $(wrapper).on("click", ".removeone_field", function(e) { //user click on remove text

                    e.preventDefault();

                    $(this).parent('#appendone').remove();
                    x--;

                })

            });
        </script>

        <script type="text/javascript">
            $(document).ready(function() {

                var maxx = 5; //For Roles Field

                var wrapp = $(".input_fields_wrap3");

                var add1 = $(".add2_field_button");



                var x = 1;

                $(add1).click(function(e) {

                    e.preventDefault();

                    if (x < maxx) {

                        x++;



                        $(wrapp).append(
                            '<div id="appendtwo" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group">&nbsp;</div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="role_name[]" id="role_name"value=""class="form-control" required=""autocomplete="off" placeholder="Role"></div></div></div><button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button></div></div>'
                        );



                    }

                });



                $(wrapp).on("click", ".remove2_field", function(e) {

                    e.preventDefault();

                    $(this).parent('#appendtwo').remove();
                    x--;

                })

            });
        </script>

        <script type="text/javascript">
            $(document).ready(function() {
                $('#jd_select').selectize({
                    sortField: 'text'
                });
            });
        </script>

        <script type="text/javascript">
            function Select_jd() {
                var rept_per = document.getElementById("JD_types").value;
                if (rept_per == 'old') {
                    document.getElementById("jd_type").style.display = 'block';
                    document.getElementById("new_jd").style.display = 'none';
                } else if (rept_per == 'new') {
                    document.getElementById("jd_type").style.display = 'none';
                    document.getElementById("new_jd").style.display = 'block';
                } else {
                    document.getElementById("jd_type").style.display = 'none';
                    document.getElementById("new_jd").style.display = 'none';
                }

            }
        </script>

        <script>
            function old_jd() {
                document.getElementById("main_sc").style.display = 'none';
                document.getElementById("reload").style.display = 'block';
                var jd_id = $('#jd_select').val();
                var manp_id = $('#manp_id').val();
                $.ajax({

                    url: "jobdes_ajax.php",

                    data: {
                        jd_id: jd_id,
                        manp_id: manp_id
                    },

                    type: 'GET',

                    success: function(response) {
                        // return false;
                        var resp = $.trim(response);
                        $("#old_jd").html(resp);

                    }

                });

            }
        </script>


        <input type="hidden" id="manp_id" class="form-control" value="<?php echo $_GET["id"]; ?>">

        

            <div id="page-wrapper">
                <section class="top-sec">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h4 class="alert-success p-3 fw-bolder text-center">
                            JOB DESCRIPTION FORM
                            <span class="float-right list_icon mt-1">
                                <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                            </span>
                            </h4>
                        </div>
                    </div>
                    <?php if (isset($_GET["id"])) { ?>

                        <div class="col-lg-12">

                            <div class="col-lg-6">
                                <button id="reload" style="display: none;" onClick='javascript:location.href="jobdes.php?id=<?php echo $_GET["id"]; ?>"' class="btn btn-info btn-xs">Refresh</button>
                                <div class="form-group" id="main_sc">

                                    <label for="rept_per">Select JD Type</label>

                                    <select name="JD_type" id="JD_types" class="form-control" onchange="Select_jd()">

                                        <option value="">--Select--</option>
                                        <option value="new">New</option>
                                        <option value="old">Already Existed</option>

                                    </select>

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="form-group" id="jd_type" style="display: none;">

                                    <label for="rept_per">Select JD No</label>

                                    <select name="jd_select" id="jd_select" class="form-control" onchange="old_jd();">

                                        <option value="">--Select--</option>

                                        <?php ($sq = mysqli_query($con, "SELECT x.* FROM hr_job_description x,hr_manpower_requisition y WHERE x.status ='1' AND y.is_job_des_added  = 'Completed' AND x.mnpwr_req_id = y.id")) or die(mysqli_error($con));

                                            while ($co = mysqli_fetch_object($sq)){

                                            $jd_uniqid = $co->unique_id;
                                            $id = $co->id;
                                            $job_title = $co->job_title;
                                        ?>
                                        <option value="<?php echo $id; ?>"><?php echo $jd; ?> <b>(<?php echo $job_title; ?>)</b>
                                        </option>
                                        <?php } ?>

                                    </select>

                                </div>

                            </div>
                        </div>
                        <!-- old jd start -->
                        <div id="old_jd"></div>
                        <!-- old jd end  -->
                        <!-- new start -->
                        <div id="new_jd" style="display: none;">

                            <?php 
                                if (isset($_GET["id"])) {
                                    $idm = $_GET["id"];

                                    $qry = mysqli_query($con, "SELECT x.*, y. fullname, z. dept_name, l.lname FROM  `hr_manpower_requisition` x, `mstr_emp` y, `hr_department` z, `hr_location` l  WHERE x.`repo_person_id` = y.`id` AND x.`job_loc_id` = l.id AND x.dept_id = z.`id` AND x.`id` = " . $idm);
                                    $ftchsql = mysqli_fetch_assoc($qry);} 
                            ?>

                                <div class="row">

                                    <form name="form" method="post" class="forms-sample">

                                        <legend>
                                            <h5><b>Basic Data:</b></h5>
                                        </legend>

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="comp_prfl">Company Profile</label>

                                                    <textarea name="comp_prfl" id="comp_prfl" class="form-control" rows="3" autocomplete="off"><?php if (isset($_GET["id"])) { echo $result["comp_prfl"]; } ?></textarea>

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="job_title">Job Title</label>

                                                    <input type="text" name="job_title" id="job_title" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["job_title"]; } else { echo $ftchsql["job_title"]; } ?>" placeholder="Job Title" autocomplete="off">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="salary">Salary</label>

                                                    <input type="text" name="salary" id="salary" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["salary"]; } else { echo $ftchsql["pay_grade"]; } ?>" placeholder="Salary" autocomplete="off">

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="experience">Experience</label>

                                                    <input type="text" name="experience" id="experience" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["experience"]; } else { echo $ftchsql["experience"]; } ?>" placeholder="Experience" autocomplete="off">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="qualification">Qualification</label>

                                                    <input type="text" name="qualification" id="qualification" class="form-control"
                                                        value="<?php if (isset($_GET["id"])) { echo $result["qualification"]; } else { echo $ftchsql["high_qual"]; } ?>" placeholder="Qualification" autocomplete="off">

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="rept_per">Reporting To</label>

                                                    <select name="rept_per" id="rept_per" class="form-control select2">

                                                        <?php 
                                                            if (isset($_GET["id"])) { echo '<option value="' . $result["rept_per"] . '">' . $result["fullname"] . "</option>"; }
                                                            else { echo '<option value="' . $ftchsql["repo_person_id"] . '">' . $ftchsql["fullname"] . "</option>"; } 
                                                        ?>

                                                        <option value="">--Select--</option>

                                                        <?php
                                                            $q = "SELECT * FROM mstr_emp WHERE status='1'";

                                                            $res = mysqli_query($con, $q);

                                                            while ($resu = mysqli_fetch_object($res))
                                                            {
                                                                echo '<option value="' . $resu->id . '">' . $resu->fullname . "</option> ";
                                                            }
                                                        ?>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="department">Department</label>

                                                    <select name="department" id="department" class="form-control">

                                                        <?php 
                                                            if (isset($_GET["id"])) {
                                                                echo '<option value="' . $result["department"] . '">' . $result["dept_name"] . "</option>";
                                                            }
                                                            else
                                                            {
                                                                echo '<option value="' . $ftchsql["dept_id"] . '">' . $ftchsql["dept_name"] . "</option>";
                                                            } 
                                                        ?>

                                                        <option value="">--Select--</option>

                                                        <?php
                                                            $q = "SELECT * FROM hr_department WHERE status='1' ";

                                                            $res = mysqli_query($con, $q);

                                                            while ($resu = mysqli_fetch_object($res))
                                                            {
                                                                echo '<option value="' . $resu->id . '">' . $resu->dept_name . "</option> ";
                                                            }
                                                        ?>

                                                    </select>

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="shift_time">Shift Timing</label>

                                                    <input type="text" name="shift_time" id="shift_time" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["shift_time"]; } ?>" placeholder="Shift Timing" autocomplete="off">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="hier_lev">Hierarchy Level</label>

                                                    <input type="text" name="hier_lev" id="hier_lev" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["hier_lev"]; } else { echo $ftchsql["hier_level"]; } ?>" placeholder="Hierarchy Level" autocomplete="off">

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="job_loc">Job Location</label>

                                                    <select name="job_loc" id="job_loc" class="form-control">

                                                        <?php 
                                                            if (isset($_GET["id"])) { echo '<option value="' . $result["job_loc"] . '">' . $result["lname"] . "</option>"; }
                                                            else { echo '<option value="' . $ftchsql["job_loc_id"] . '">' . $ftchsql["lname"] . "</option>"; } 
                                                        ?>

                                                        <option value="">--Select--</option>

                                                        <?php
                                                            $q = "SELECT * FROM hr_location WHERE status='1' ";

                                                            $res = mysqli_query($con, $q);

                                                            while ($resu = mysqli_fetch_object($res))
                                                            {
                                                                echo '<option value="' . $resu->id . '">' . $resu->lname . "</option> ";
                                                            }
                                                        ?>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="input_fields_wrap">

                                            <div class="col-lg-12">

                                                <div class="col-lg-6">

                                                    <div class="form-group">

                                                        <label for="industry">Industry</label>

                                                        <input type="text" name="industry" id="industry" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["industry"]; } ?>" placeholder="Industry" autocomplete="off">

                                                    </div>

                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">

                                                        <label for="goal_name">Top 3 Goals For The Position</label>

                                                        <?php if (!isset($_GET["id"])) { ?>

                                                        <input type="text" name="goal_name[]" id="goal_name" value="" class="form-control" autocomplete="off" placeholder="Goal">

                                                        <?php } ?>

                                                    </div>

                                                </div>

                                                <div class="col-lg-2">

                                                    <div class="form-group">

                                                        <button class="btn btn-primary btn-xs add_field_button">+</button>

                                                    </div>

                                                </div>

                                            </div>

                                            <?php 
                                                if (isset($_GET["id"])) {
                                                $ftqry = mysqli_query($con, "SELECT x.unique_id, y.* FROM hr_job_description x, hr_job_goal y WHERE x.manpwr_req_id=$id AND x.unique_id=y.unique_id");

                                                $k = 1;

                                                while ($resu = mysqli_fetch_assoc($ftqry)) { 
                                            ?>
                                                <div id="append" class="col-lg-12">

                                                    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result["unique_id"]; ?>">

                                                    <div class="col-lg-6"> <div class="form-group"> &nbsp; </div> </div>

                                                    <div class="col-lg-4">

                                                        <div class="form-group">

                                                            <input type="text" name="goal_name[]" id="goal_name" class="form-control" value="<?php echo $resu["goal_name"]; ?>" autocomplete="off" placeholder="Goal">

                                                        </div>

                                                    </div>

                                                    <?php if ($k > 1) { ?><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button><?php } ?>

                                                </div>

                                            <?php 
                                                $k++; } } else {
                                                $ftqry = mysqli_query($con, "SELECT x.*, y.goal_name FROM hr_manpower_requisition x , hr_manpower_goal y WHERE x.unique_id = y.unique_id AND x.manpwr_req_id=" . $id);

                                                $n = 1;

                                                while ($res1 = mysqli_fetch_assoc($ftqry)) { 
                                            ?>

                                            <div id="append" class="col-lg-12">

                                                <div class="col-lg-6">

                                                    <div class="form-group">&nbsp; </div>

                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">

                                                        <input type="text" name="goal_name[]" id="goal_name" class="form-control" value="<?php echo $res1["goal_name"]; ?>" autocomplete="off" placeholder="Goal">

                                                    </div>

                                                </div>

                                                <?php if ($n > 1) { ?>

                                                <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>

                                                <?php } ?>

                                            </div>

                                            <?php $n++; } } ?>

                                        </div>

                                        <div class="input_fields_wrapone">

                                            <div class="col-lg-12">

                                                <div class="col-lg-6">

                                                    <div class="form-group">

                                                        <label for="expertise">Expertise</label>

                                                        <input type="text" name="expertise" id="expertise" value="<?php if (isset($_GET["id"])) { echo $result["expertise"]; } else { echo $ftchsql["expertise"]; } ?>" class="form-control" placeholder="Expertise" autocomplete="off">

                                                    </div>

                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">

                                                        <label for="skill_name">Skills</label>

                                                        <?php if (!isset($_GET["id"])) { ?>

                                                        <input type="text" name="skill_name[]" id="skill_name" class="form-control" autocomplete="off" placeholder="Skill">

                                                        <?php } ?>

                                                    </div>

                                                </div>

                                                <div class="col-lg-2">

                                                    <div class="form-group">

                                                        <button class="btn btn-primary btn-xs addone_field_button">+</button>

                                                    </div>

                                                </div>

                                            </div>

                                            <?php 
                                                if (isset($_GET["id"])) {
                                                $qryy = mysqli_query($con, "SELECT x.unique_id,y.* FROM hr_job_description x , hr_job_skill y WHERE x.manpwr_req_id=$id AND x.unique_id = y.unique_id");

                                                $l = 1;

                                                while ($resuu = mysqli_fetch_assoc($qryy)){ 
                                            ?>
                                            <div id="appendone" class="col-lg-12">

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">
                                                        <input type="text" name="skill_name[]" id="skill_name" class="form-control" value="<?php echo $resuu["skill_name"]; ?>" autocomplete="off"
                                                            placeholder="Skill">
                                                    </div>

                                                </div>

                                                <?php if ($l > 1) { ?> <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button> <?php } ?>
                                            </div>

                                            <?php 
                                                $l++; } } else {
                                                $qryyy = mysqli_query($con, "SELECT x.*, y.skill_name FROM hr_manpower_requisition x , hr_manpower_skill y WHERE x.unique_id = y.unique_id AND x.manpwr_req_id=" . $id);

                                                $m = 1;

                                                while ($res = mysqli_fetch_assoc($qryyy)) { 
                                            ?>
                                            <div id="appendone" class="col-lg-12">

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">
                                                        <input type="text" name="skill_name[]" id="skill_name" class="form-control" value="<?php echo $res["skill_name"]; ?>" autocomplete="off"
                                                            placeholder="Skill">

                                                    </div>

                                                </div>

                                                <?php if ($m > 1) { ?>

                                                <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button>

                                                <?php } ?>
                                            </div>

                                            <?php $m++; } } ?>

                                        </div>

                                        <?php
                                            if (isset($_GET["id"])) { $job_des_id = $_GET["id"]; }
                                            $qry = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition` WHERE `id` ='$job_des_id'");
                                            $ftch_gry = mysqli_fetch_object($qry);
                                        ?>

                                        <input type="hidden" name="mnpwr_jrno" value="<?php echo $ftch_gry->jrno; ?>">

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="travl_reqmt">Travel Requirement</label>

                                                    <input type="text" name="travl_reqmt" id="travl_reqmt" value="<?php if (isset($_GET["id"])) { echo $result["travl_reqmt"]; } ?>" class="form-control" placeholder="Travel Requirement" autocomplete="off">

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="train_period">Training Period</label>

                                                    <input type="text" name="train_period" id="train_period" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["train_period"]; } ?>" placeholder="Training Period" autocomplete="off">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="onsite_duty">Onsite Duty</label>

                                                    <input type="text" name="onsite_duty" id="onsite_duty" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["onsite_duty"]; } ?>" placeholder="Onsite Duty" autocomplete="off">

                                                </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="form-group">

                                                    <label for="relocation">Relocation</label>

                                                    <select name="relocation" id="relocation" class="form-control">

                                                        <?php 
                                                            if (isset($_GET["id"])) {
                                                                echo '<option value="' . $result["relocation"] . '">' . $result["relocation"] . "</option>";
                                                            } 
                                                        ?>

                                                        <option value="">--Select--</option>

                                                        <option value="Yes">Yes</option>

                                                        <option value="No">No</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="input_fields_wrap3">
                                            <div class="col-lg-12">

                                                <div class="col-lg-6">

                                                    <div class="form-group">

                                                        <label for="pref_compn">Prefered Sector/Companies</label>

                                                        <input type="text" name="pref_compn" id="pref_compn" class="form-control" value="<?php if (isset($_GET["id"])) { echo $result["pref_compn"]; } ?>" placeholder="Prefered Sector/Companies" autocomplete="off">

                                                    </div>

                                                </div>
                                                <div class="col-lg-4">

                                                    <div class="form-group">

                                                        <label for="role_name">Roles & Responsibilities</label>

                                                        <?php if (!isset($_GET["id"])) { ?>
                                                            <input type="text" name="role_name[]" id="role_name" value="" class="form-control" placeholder="Role" autocomplete="off">
                                                        <?php } ?>

                                                    </div>

                                                </div>

                                                <div class="col-lg-2">

                                                    <div class="form-group"> <button class="btn btn-primary btn-xs add2_field_button">+</button> </div>

                                                </div>
                                            </div>

                                            <?php if (isset($_GET["id"])) {
                                                $c = mysqli_query($con, "SELECT x.unique_id,y.* FROM hr_job_description x , hr_job_role y WHERE x.id=$id AND x.unique_id = y.unique_id ");

                                                $l = 1;

                                                while ($rem = mysqli_fetch_assoc($c)){ 
                                            ?>

                                            <div id="appendtwo" class="col-lg-12">

                                                <div class="col-lg-6">

                                                    <div class="form-group"> &nbsp;</div>

                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">

                                                        <input type="text" name="role_name[]" id="role_name" value="<?php echo $rem["role_name"]; ?>" class="form-control" placeholder="Role" autocomplete="off">
                                                    </div>

                                                </div>

                                                <?php if ($l > 1){ ?>

                                                <button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button>

                                                <?php } ?>

                                            </div>

                                            <?php 
                                                $l++; } }
                                                else
                                                {
                                                    $qryyyy = mysqli_query($con, "SELECT x.*, y.role_name FROM hr_manpower_requisition x , hr_manpower_role y WHERE x.unique_id = y.unique_id AND x.manpwr_req_id=" . $id);

                                                    $t = 1;

                                                    while ($res2 = mysqli_fetch_assoc($qryyyy)) { 
                                            ?>
                                            <div id="appendtwo" class="col-lg-12">

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">

                                                    <div class="form-group">
                                                        <input type="text" name="role_name[]" id="role_name" class="form-control" value="<?php echo $res2["role_name"]; ?>" autocomplete="off" placeholder="Role">

                                                    </div>

                                                </div>

                                                <?php if ($t > 1) { ?><button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button><?php } ?>
                                            </div>

                                            <?php $t++; } } ?>

                                        </div>

                                        <div class="col-lg-12">
                                            <div class="col-lg-11">
                                                <div class="form-group">
                                                    <label for="msg">Your Message</label>

                                                    <textarea class="form-control jd_msg" name="msg" id="msg" rows="2" placeholder="Drop your message here..."></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <input type="submit" name="<?php if (isset($_GET["id"])) { echo "upjbdssbmt"; } else { echo "jbdssbmt"; } ?>" id="jbdssbmt" value="<?php if (isset($_GET["id"])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="margin-top: 40px;">
                                            </div>
                                        </div>

                                    </form>

                                </div>
                            
                            <!-- new end -->

                            <p style="padding-top:20px;">&nbsp;</p>

                        </div>
                    <?php } ?>
                </section>
            </div>
            <!--page wrapper-->

            <?php require_once "../../new_footer.php"; ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: jobdes.php
            # About Page: .
        
            # Creation By: Smita Mishra
            # Creation Date:

            # Modification By: Subhankar Tripathy
            # Modification Date: 15/11/22

            # Modification By: Satyasworup Adhikari
            # Modification Date: 27/02/24
            # Linked Page(s): mngjob.php,mngmpwr_approve.php
            # Database Tables: hr_manpower_requisition,hr_job_description
          
        -->