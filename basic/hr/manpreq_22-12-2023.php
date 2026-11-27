<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php include('../approvalmatrixfunction.php'); ?>

<?php

$history = "-1";

if (isset($_POST['hrtask'])) {
  $indept_prom =  $_POST['indept_prom'];
  if ($indept_prom == "New") {
    $justi_req =  mysqli_real_escape_string($con, $_POST['justi_req']);
    $dept_id = $_POST['dept_id'];
    $repo_person_id = $_POST['repo_person_id'];
    $job_loc_id = $_POST['job_loc_id'];
    if($job_loc_id==''){
      $job_loc_id = 0;
    }
    $created_on = date('Y-m-d H:i:s');
    $job_title  =  mysqli_real_escape_string($con, $_POST['job_title']);
    $high_qual = mysqli_real_escape_string($con, $_POST['high_qual']);
    $experience =  mysqli_real_escape_string($con, $_POST['experience']);
    $expertise = mysqli_real_escape_string($con, $_POST['expertise']);
    $exp_ctc = mysqli_real_escape_string($con , $_POST['exp_ctc']);
    $no_of_pos = mysqli_real_escape_string($con , $_POST['no_of_pos']);
    $hier_level = mysqli_real_escape_string($con , $_POST['hier_level']);
    $comment = mysqli_real_escape_string($con , $_POST['comment']);
    $unique_id = rand(10000, 99999);
    $req_meb_id = $_SESSION['ERP_SESS_ID'];
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $apprv_status = '0';
    $job_des_status = '';
    $last_id_qry = mysqli_query($con, "SELECT `jrno` FROM `hr_manpower_requisition` order by `id` DESC limit 1;");
    $count = mysqli_num_rows($last_id_qry);
    if ($count >= 1) {
      $get_last_id = mysqli_fetch_object($last_id_qry);
      $req_auto_id = $get_last_id->jrno + 1;
    } else {
      $req_auto_id = 1;
    }
    $query = "INSERT INTO hr_manpower_requisition (jrno, req_meb_id, justi_req, location, indept_prom , dept_id, repo_person_id ,job_loc_id , created_on , job_title , expected_ctc ,  high_qual , experience , hier_level , no_of_pos , expertise , unique_id, apprv_status, status, is_job_des_added , aprove_stage) VALUES ('$req_auto_id', '$req_meb_id', '$justi_req', '$location', '$indept_prom', '$dept_id', '$repo_person_id', '$job_loc_id', '$created_on', '$job_title', '$exp_ctc', '$high_qual','$experience','$hier_level' ,'$no_of_pos' , '$expertise' , '$unique_id', '$apprv_status', '1', '$job_des_status','0' )";
    // echo $query;
    // exit();
  } else {
    $justi_req =  mysqli_real_escape_string($con, $_POST['justi_req']);
    $dept_id = $_POST['dept_db_ent'];
    $repo_person_id = $_POST['repo_person_id'];
    $location_rpt_prsn = $_POST['job_location_db_ent'];
    $who_promotion = $_POST['who_promotion'];
    $created_on = date('Y-m-d H:i:s');
    $job_title  =  mysqli_real_escape_string($con, $_POST['job_title']);
    $high_qual = mysqli_real_escape_string($con, $_POST['high_qual']);
    $experience =  mysqli_real_escape_string($con, $_POST['experience']);
    $expertise = mysqli_real_escape_string($con, $_POST['expertise']);
    $exp_ctc = mysqli_real_escape_string($con , $_POST['exp_ctc']);
    $no_of_pos = mysqli_real_escape_string($con , $_POST['no_of_pos']);
    $hier_level = mysqli_real_escape_string($con , $_POST['hier_level']);
    $comment = mysqli_real_escape_string($con , $_POST['comment']);
    $unique_id = rand(10000, 99999);
    $req_meb_id = $_SESSION['ERP_SESS_ID'];
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $apprv_status = '0';

    $job_des_status = '';
    $last_id_qry = mysqli_query($con, "SELECT `jrno` FROM `hr_manpower_requisition` order by `id` DESC limit 1;");

    $count = mysqli_num_rows($last_id_qry);

    if ($count >= 1) {

      $get_last_id = mysqli_fetch_object($last_id_qry);

      $req_auto_id = $get_last_id->jrno + 1;
    } else {

      $req_auto_id = 1;
    }

    $query = "INSERT INTO hr_manpower_requisition (jrno, req_meb_id, justi_req, location, indept_prom , who_promotion, dept_id, repo_person_id, job_loc_id, created_on , job_title , expected_ctc , high_qual , experience , hier_level , no_of_pos , expertise , unique_id, apprv_status, status, is_job_des_added , aprove_stage) VALUES ('$req_auto_id', '$req_meb_id', '$justi_req', '$location', '$indept_prom' , '$who_promotion', '$dept_id','$repo_person_id' ,'$location_rpt_prsn', '$created_on' , '$job_title' ,'$exp_ctc' ,'$high_qual' , '$experience' , '$hier_level' , '$no_of_pos' , '$expertise', '$unique_id', '$apprv_status', '1', '$job_des_status' , '0')";
  }

  $sql = mysqli_query($con, $query);
  $last_ins_id = mysqli_insert_id($con);

  if ($sql) {
    $skill = $_POST['skill_name'];
    $goal = $_POST['goal_name'];
    $role = $_POST['role_name'];

    $msg = mysqli_query($con, "INSERT INTO `hr_manpowerreq_message` (`manpwr_id`, `unique_id`, `approval_status`, `stage`,`massages`,`created_on`,`message_by`,`status`) VALUES ('$last_ins_id', '$unique_id','0','0', '$comment', '$created_on','$req_meb_id', '1')");
    $mnpwr_msg = mysqli_query($con, $msg);

    for ($i = 0; $i < count($skill); $i++) {

      $s_name = mysqli_real_escape_string($con, $_POST['skill_name'][$i]);

      $inss = "INSERT INTO hr_manpower_skill (skill_name , unique_id , status) VALUES('$s_name','$unique_id' , '1')";
      $q = mysqli_query($con, $inss);
    }

    for ($i = 0; $i < count($goal); $i++) {

      $t_name = mysqli_real_escape_string($con, $_POST['goal_name'][$i]);

      $ins = "INSERT INTO hr_manpower_goal (goal_name , unique_id , status) VALUES('$t_name','$unique_id' , '1')";
      $z = mysqli_query($con, $ins);
    }
    for ($i = 0; $i < count($role); $i++) {

      $r_name = mysqli_real_escape_string($con, $_POST['role_name'][$i]);

      $ine = "INSERT INTO hr_manpower_role (role_name , unique_id , status) VALUES('$r_name','$unique_id' , '1')";
      $r = mysqli_query($con, $ine);
    }
  } else {
    $msg = "Failed... Kindly Try Again.";
  }
  if ($sql) {

    //include_once('telegram/tlgrm_raise_req.php'); // Telegram Notification

    echo "<script>window.location.href = 'managemanpower_approvallist_new.php'</script>";

    $msg = "Manpower Requisition Added Successfully.";
    $history = "-2";
  }
}
?>
<?php

  if (isset($_POST['uphrtask'])) {
    $id = $_GET['id'];
    $indept_prom =  $_POST['indept_prom'];
    if ($indept_prom == "New") {
      $justi_req =  mysqli_real_escape_string($con, $_POST['justi_req']);
      $dept_id = $_POST['dept_id_nw'];
      $repo_person_id = $_POST['repo_person_id'];
      $job_loc_id = $_POST['job_loc_id_nw'];
      $exp_ctc = mysqli_real_escape_string($con , $_POST['exp_ctc']);
      $no_of_pos = mysqli_real_escape_string($con , $_POST['no_of_pos']);
      $job_title  =  mysqli_real_escape_string($con, $_POST['job_title']);
      $pay_grade =  mysqli_real_escape_string($con, $_POST['pay_grade']);
      $high_qual = mysqli_real_escape_string($con, $_POST['high_qual']);
      $experience =  mysqli_real_escape_string($con, $_POST['experience']);
      $expertise = mysqli_real_escape_string($con, $_POST['expertise']);
      $hier_level = mysqli_real_escape_string($con , $_POST['hier_level']);
      $location = mysqli_real_escape_string($con, $_POST['location']);
      $check = mysqli_query($con, "SELECT * FROM hr_manpower_requisition WHERE status='1' AND id=" . $id);

      $check_ftch = mysqli_fetch_object($check);

      $data_check = $check_ftch->apprv_status;

      if ($data_check == '3') {

        $upsql = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `justi_req`='$justi_req',`location`='$location',`dept_id`='$dept_id',`repo_person_id`='$repo_person_id',`job_loc_id`='$job_loc_id',`job_title`='$job_title',`expected_ctc`='$exp_ctc',`high_qual`='$high_qual',`experience`='$experience',`hier_level`='$hier_level',`no_of_pos`='$no_of_pos',`expertise`='$expertise',`apprv_status`='0',`aprove_stage`='0' WHERE id=" . $id);
        echo "<script>window.location.href = 'managemanpower_approvallist_new.php'</script>";
      } else {
        $upsql = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `justi_req`='$justi_req',`location`='$location',`dept_id`='$dept_id',`repo_person_id`='$repo_person_id',`job_loc_id`='$job_loc_id',`job_title`='$job_title',`expected_ctc`='$exp_ctc',`high_qual`='$high_qual',`experience`='$experience',`hier_level`='$hier_level',`no_of_pos`='$no_of_pos',`expertise`='$expertise' WHERE id=" . $id);
        echo "<script>window.location.href = 'managemanpower_approvallist_new.php'</script>";
      }
    } else {
      $justi_req =  mysqli_real_escape_string($con, $_POST['justi_req']);
      $who_promotion_nw = $_POST['who_promotion_nw'];
      $dept_id_updt = $_POST['dept_db_ent_nw'];
      $rpt_prsn = $_POST['repo_person_id'];
      $job_loc_id = $_POST['job_location_db_ent_nw'];
      $job_title  =  mysqli_real_escape_string($con, $_POST['job_title']);
      $pay_grade =  mysqli_real_escape_string($con, $_POST['pay_grade']);
      $exp_ctc = mysqli_real_escape_string($con , $_POST['exp_ctc']);
      $no_of_pos = mysqli_real_escape_string($con , $_POST['no_of_pos']);
      $high_qual = mysqli_real_escape_string($con, $_POST['high_qual']);
      $experience =  mysqli_real_escape_string($con, $_POST['experience']);
      $expertise = mysqli_real_escape_string($con, $_POST['expertise']);
      $hier_level = mysqli_real_escape_string($con, $_POST['hier_level']);
      $location = mysqli_real_escape_string($con, $_POST['location']);

      $upsql = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `justi_req`='$justi_req',`location`='$location',`who_promotion`='$who_promotion_nw',`dept_id`='$dept_id_updt', `repo_person_id`='$rpt_prsn' ,`job_loc_id`='$job_loc_id', `job_title`='$job_title',`expected_ctc`='$exp_ctc',`high_qual`='$high_qual',`hier_level`='$hier_level',`no_of_pos`='$no_of_pos',`experience`='$experience',`expertise`='$expertise',`hier_level`='$hier_level' WHERE id=" . $id);
    }
    if ($upsql) {
      // First Flush Table ` Then Insert.
      $delete_qry = mysqli_query($con, "DELETE from `hr_manpower_skill` where `unique_id`='$_POST[unique_id]'");
      $delete_qry1 = mysqli_query($con, "DELETE from `hr_manpower_goal` where `unique_id`='$_POST[unique_id]'");
      $delete_qry2 = mysqli_query($con, "DELETE from `hr_manpower_role` where `unique_id`='$_POST[unique_id]'");
      $num_results = count($_POST['skill_name']);
      for ($i = 0; $i < $num_results; $i++) {
        $unique_id = $_POST['unique_id'];
        $skill = mysqli_real_escape_string($con, $_POST['skill_name'][$i]);

        $insQry = mysqli_query($con, "INSERT INTO `hr_manpower_skill` (`skill_name`, `unique_id`, `status`) VALUES ('$skill','$unique_id', '1')");
      }

      $num_results1 = count($_POST['goal_name']);
      for ($i = 0; $i < $num_results1; $i++) {
        $unique_id = $_POST['unique_id'];
        $goal = mysqli_real_escape_string($con, $_POST['goal_name'][$i]);

        $insQry1 = mysqli_query($con, "INSERT INTO `hr_manpower_goal` (`goal_name`, `unique_id`, `status`) VALUES ('$goal','$unique_id', '1')");
      }

      $num_results2 = count($_POST['role_name']);
      for ($i = 0; $i < $num_results2; $i++) {
        $unique_id = $_POST['unique_id'];
        $role = mysqli_real_escape_string($con, $_POST['role_name'][$i]);

        $insQry2 = mysqli_query($con, "INSERT INTO `hr_manpower_role` (`role_name`, `unique_id`, `status`) VALUES ('$role','$unique_id', '1')");
      }
    }

    if ($upsql) {
      $msg = "Requisition Details Updated Successfully.";
      $history = "-2";
    }
  }
  ?>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
  $id = $_GET['id'];
  $fetch = mysqli_query($con, "SELECT *   FROM `hr_manpower_requisition`   WHERE id='$id'  AND status='1' ");
  $row = mysqli_fetch_array($fetch);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?php if (isset($_GET['id'])) {
            echo "Update Details :";
          } else {
            echo "Manpower Requisition :";
          } ?> : Suryam Group</title>

  <!-- Bootstrap Core CSS -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">

  <!-- MetisMenu CSS -->
  <link href="../css/metisMenu.min.css" rel="stylesheet">

  <!-- Timeline CSS -->
  <link href="../css/timeline.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="../css/startmin.css" rel="stylesheet">

  <!-- Morris Charts CSS -->
  <link href="../css/morris.css" rel="stylesheet">

  <!-- Custom Fonts -->
  <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
  <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
  <!-- jQuery -->
  <script src="../js/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../js/bootstrap.min.js"></script>

  <link rel="shortcut icon" href="../images/favicon.png" />

  <!-- Calendar -->
  <script type="text/javascript" src="calendar/datepicker.js"></script>
  <link rel="stylesheet" type="text/css" href="calendar/datepicker.css" />
  <!-- //Calendar -->

  <!--Clock-->
  <script src="../js/clock.js" type="text/javascript"></script>
  <!--//Clock-->
  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <script type="text/javascript">
    $(document).ready(function() {
      var max_fields = 5; //For Skill Field
      var wrapper = $(".input_fields_wrap");
      var add_button = $(".add_field_button");

      var x = 1;
      $(add_button).click(function(e) {
        e.preventDefault();
        if (x < max_fields) {
          x++;

          $(wrapper).append('<div id="append" class="col-lg-12"><div><div class="col-lg-10"><div class="form-group"><input type="text" name="skill_name[]" id="skill_name" value=""class="form-control" required=""autocomplete="off" placeholder="Skill"></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>');

        }
      });

      $(wrapper).on("click", ".remove_field", function(e) {
        e.preventDefault();
        $(this).parent('#append').remove();
        x--;
      })
    });
  </script>
  <script type="text/javascript">
    $(document).ready(function() {
      var max = 5; //Goal position Field
      var wrap = $(".input_fields_wrapo");
      var add = $(".add1_field_button");

      var x = 1;
      $(add).click(function(e) {
        e.preventDefault();
        if (x < max) {
          x++;

          $(wrap).append('<div id="appendone" class="col-lg-12"><div><div class="col-lg-10"><div class="form-group"><input type="text" name="goal_name[]" id="goal_name"value=""class="form-control" required=""autocomplete="off" placeholder="Goal"></div></div></div><button class="btn btn-danger btn-xs remove1_field" style="margin-top:3px;">X</button></div>'); //add input box

        }
      });

      $(wrap).on("click", ".remove1_field", function(e) { //user click on remove text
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

          $(wrapp).append('<div id="appendtwo" class="col-lg-12"><div><div class="col-lg-10"><div class="form-group"><input type="text" name="role_name[]" id="role_name"value=""class="form-control" required=""autocomplete="off" placeholder="Role"></div></div></div><button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button></div>');

        }
      });

      $(wrapp).on("click", ".remove2_field", function(e) {
        e.preventDefault();
        $(this).parent('#appendtwo').remove();
        x--;
      })
    });
  </script>

  <script>
    $(document).ready(function() {
      $("#who_promotion").change(function() {
        var employee = $(this).val();

        if (employee != "") {
          $.ajax({
            url: "check_manp.php",
            data: {
              employee_id: employee
            },
            type: 'POST',
            success: function(response) {
              var resp = $.trim(response);
              var str = resp;
              var empinfo = str.split("*");

              document.getElementById("department").value = empinfo[0];
              document.getElementById("repo_person").value = empinfo[1];
              document.getElementById("job_loc").value = empinfo[2];
              document.getElementById("dept_db_ent").value = empinfo[3];
              document.getElementById("rpt_prsn_db_ent").value = empinfo[4];
              document.getElementById("job_location_db_ent").value = empinfo[5]; // alert(str);
            }
          });
        }

      });
    });
  </script>
  <script>
    <?php if (isset($_GET['id'])) { // Binding for edit 
    ?>
      $(document).ready(function() {
        var employee = $("#who_promotion_nw").val();

        if (employee != "") {
          $.ajax({
            url: "check_manp.php",
            data: {
              emp_id: employee
            },
            type: 'POST',
            success: function(response) {
              var resp = $.trim(response);
              var str = resp;
              var empinfo = str.split("*");

              document.getElementById("department_nw").value = empinfo[0];
              document.getElementById("repo_person_nw").value = empinfo[1];
              document.getElementById("job_loc_nw").value = empinfo[2];
              document.getElementById("dept_db_ent_nw").value = empinfo[3];
              document.getElementById("rpt_prsn_db_ent_nw").value = empinfo[4];
              document.getElementById("job_location_db_ent_nw").value = empinfo[5];

              // alert(str);
            }
          });
        }
      });
    <?php } ?>
  </script>
  <script>
    $(document).ready(function() {
      $("#who_promotion_nw").change(function() {
        var employee = $(this).val();
        if (employee != "") {
          $.ajax({
            url: "check_manp.php",
            data: {
              emp_id: employee
            },
            type: 'POST',
            success: function(response) {
              var resp = $.trim(response);
              var str = resp;
              var empinfo = str.split("*");

              document.getElementById("department_nw").value = empinfo[0];
              document.getElementById("repo_person_nw").value = empinfo[1];
              document.getElementById("job_loc_nw").value = empinfo[2];
              document.getElementById("dept_db_ent_nw").value = empinfo[3];
              document.getElementById("rpt_prsn_db_ent_nw").value = empinfo[4];
              document.getElementById("job_location_db_ent_nw").value = empinfo[5]; // alert(str);
            }
          });
        }
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      $("#indept_prom").change(function() {
        if ($(this).val() == "Promotion") {
          $("#promte").show();

          $("#dept_ys").show();

          $("#rept_ys").show();

          $("#loc_ys").show();

          $("#dept_no").hide();

          $("#rept_no").hide();

          $("#loc_no").hide();
        } else if ($(this).val() == "") {
          $("#promte").hide();

          $("#dept_ys").hide();

          $("#rept_ys").hide();

          $("#loc_ys").hide();

          $("#dept_no").hide();

          $("#rept_no").hide();

          $("#loc_no").hide();
        } else if ($(this).val() == "New") {
          $("#dept_no").show();

          $("#rept_no").show();

          $("#loc_no").show();

          $("#promte").hide();

          $("#dept_ys").hide();

          $("#rept_ys").hide();

          $("#loc_ys").hide();

        }

      });
    });
  </script>
  <script>
    // Form Validation
    $(document).ready(function() {
        $("#exp_ctc").keyup(function() {
            var $this = $(this);
            $this.val($this.val().replace(/[^\d.]/g, '')); 
        });
        
      $("#hrtask").click(function() {

        var justi_req = $("#justi_req").val();
        var indept_prom = $("#indept_prom").val();
        // var who_promotion = $("#who_promotion").val();
        var job_title = $("#job_title").val();
        var pay_grade = $("#pay_grade").val();
        var high_qual = $("#high_qual").val();
        var experience = $("#experience").val();
        var skill_name = $("#skill_name").val();
        var goal_name = $("#goal_name").val();
        var expertise = $("#expertise").val();
        var hier_level = $("#hier_level").val();
        var role_name = $("#role_name").val();
        var location = $("#location").val();
        var no_of_position = $("#no_of_position").val();
        var exp_ctc = $("#exp_ctc").val();
        var comment = $("#comment").val();
        if ($.trim(justi_req) == '') {
          $('#justi_req').css("border", "2px solid #ec1313");
          alert("Enter Justification for the Requirement");
          $('#justi_req').focus();
          return false;
        }else if ($.trim(comment) == '') {
          $('#justi_req,#indept_prom,#who_promotion').css("border", "1px solid #D3D3D3");

          $('#comment').css("border", "2px solid #ec1313");
          alert("Enter comment for the Requirement");
          $('#comment').focus();
          return false;
        }else if (job_title == '') {
          $('#justi_req,#comment,#indept_prom,#who_promotion').css("border", "1px solid #D3D3D3");

          $('#job_title').css("border", "2px solid #ec1313");
          alert("Enter Job Titles");
          $('#job_title').focus();
          return false;
        } else if (pay_grade == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title').css("border", "1px solid #D3D3D3");

          $('#pay_grade').css("border", "2px solid #ec1313");
          alert("Enter Pay Grade");
          $('#pay_grade').focus();
          return false;
        } else if (high_qual == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade').css("border", "1px solid #D3D3D3");

          $('#high_qual').css("border", "2px solid #ec1313");
          alert("Enter Highest Qualification");
          $('#high_qual').focus();
          return false;
        } else if (experience == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual').css("border", "1px solid #D3D3D3");

          $('#experience').css("border", "2px solid #ec1313");
          alert("Enter Experience");
          $('#experience').focus();
          return false;
        } else if (skill_name == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience').css("border", "1px solid #D3D3D3");

          $('#skill_name').css("border", "2px solid #ec1313");
          alert("Enter Skills");
          $('#skill_name').focus();
          return false;
        } else if (hier_level == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name').css("border", "1px solid #D3D3D3");

          $('#hier_level').css("border", "2px solid #ec1313");
          alert("Enter Hierarchy Level");
          $('#hier_level').focus();
          return false;
        } else if (expertise == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name,#hier_level').css("border", "1px solid #D3D3D3");

          $('#expertise').css("border", "2px solid #ec1313");
          alert("Enter Area Of Expertise");
          $('#expertise').focus();
          return false;
        } else if (goal_name == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name,#hier_level,#expertise').css("border", "1px solid #D3D3D3");

          $('#goal_name').css("border", "2px solid #ec1313");
          alert("Enter Top 3 Goals");
          $('#goal_name').focus();
          return false;
        } else if (role_name == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name,#goal_name,#expertise,#hier_level').css("border", "1px solid #D3D3D3");

          $('#role_name').css("border", "2px solid #ec1313");
          alert("Enter Roles");
          $('#role_name').focus();
          return false;
        } else if (location == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name,#goal_name,#expertise,#hier_level, #role_name').css("border", "1px solid #D3D3D3");

          $('#location').css("border", "2px solid #ec1313");
          alert("Enter Location");
          $('#location').focus();
          return false;
        } else if (no_of_position == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name,#goal_name,#expertise,#hier_level, #role_name, #location').css("border", "1px solid #D3D3D3");

          $('#no_of_position').css("border", "2px solid #ec1313");
          alert("Enter Numer of Position");
          $('#no_of_position').focus();
          return false;
        }else if (exp_ctc == '') {
          $('#justi_req,#indept_prom,#who_promotion,#job_title,#pay_grade,#high_qual,#experience,#skill_name,#goal_name,#expertise,#hier_level, #role_name, #location, #no_of_position').css("border", "1px solid #D3D3D3");

          $('#exp_ctc').css("border", "2px solid #ec1313");
          alert("Enter Expected CTC");
          $('#exp_ctc').focus();
          return false;
        }else {
          return true;
        }
      });
    });
  </script>
</head>

<body>
  <div id="wrapper">

    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

      <?php require_once('../header.php'); // include Header Portion 
      ?>

      <?php require_once('../menu.php'); // include Menu Portion 
      ?>

    </nav>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">Manpower Requisition Form</h4>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="managemanpower_approvallist_new.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                <?php if (isset($msg)) {
                                  echo "<i style=color:#33D15B;>" . $msg . "</i>";
                                } ?>
                                <form name="form" method="post" class="form-row">
                                  <fieldset>
                                    <?php 
                                      $session_id = $_SESSION['ERP_SESS_ID'];
                                      $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                                      $url = 'hr/managemanpower_approvallist_new.php';
                                      $menuid = getMenuById($con,$url); 
                                      $repo_id = getapprover($con,$menuid,'0','0',$project_id='',$subproj_id='',$dept_id,$request_amount='',$session_id);
                                    ?>
                                    <input type="hidden" name="repo_person_id" value="<?= $repo_id ?>">
                                    <div class="col-lg-12">
                                      <div class="form-group">
                                        <label for="justi_req">Justification for the Requirement</label>
                                        <textarea name="justi_req" id="justi_req" class="form-control" rows="3" autocomplete="off"><?php if (isset($_GET['id'])) { echo $row['justi_req'];} ?> </textarea>
                                      </div>

                                    </div>

                                    <div class="col-lg-6">

                                      <input type="hidden" name="indept_prom" id="indept_prom" value="<?php if (isset($_GET['id'])) { echo $row['indept_prom']; } else { echo 'New'; } ?>">

                                      <!-- <div class="form-group"> 
                                                                <label for="indept_prom">Interdepartmental promotion possible or not?</label>
                                                                <select name="indept_prom" id="indept_prom" class="form-control">
                                                                   <?php if (isset($_GET['id'])) {
                                                                      echo '<option value="' . $row['indept_prom'] . '">' . $row['indept_prom'] . '</option> ';
                                                                    } ?>
                                                                   <?php if (!isset($_GET['id'])) { ?>
                                                                   <option value="">--Select--</option>
                                                                   
                                                                    <option value="New">No</option>
                                                                  <?php } ?>
                                                                </select> 
                                                        </div>
                                            </div> -->
                                    </div>

                                      <div class="col-lg-6">
                                        <div class="col-lg-6">

                                          &nbsp;

                                        </div>

                                      </div>
                                      <div class="col-lg-12">
                                        <div class="col-lg-6" id="promte" style="display: none;">
                                          <div class="form-group">
                                            <label for="who_promotion">Who Can Be Promote?</label>
                                            <select name="who_promotion" id="who_promotion" class="form-control">
                                              <option value="">--Select--</option>
                                              <?php
                                              $query = "SELECT * FROM mstr_emp WHERE status='1'";
                                              $resw = mysqli_query($con, $query);
                                              while ($resul = mysqli_fetch_object($resw)) {
                                                echo '<option value="' . $resul->id . '">' . $resul->fullname . '</option> ';
                                              }
                                              ?>
                                            </select>
                                          </div>
                                        </div>
                                        <?php if (isset($_GET['id'])) {
                                          $prom = $row['indept_prom'];
                                          // echo $prom;

                                          if ($prom != "New") { ?>

                                            <div class="col-lg-6">
                                              <div class="form-group">
                                                <label for="who_promotion_nw">Who Can Be Promote?</label>
                                                <select name="who_promotion_nw" id="who_promotion_nw" class="form-control">
                                                  <?php
                                                  $query1 = "SELECT * FROM mstr_emp WHERE status='1'  AND id=" . $row['who_promotion'];
                                                  $resw1 = mysqli_query($con, $query1);
                                                  while ($resul1 = mysqli_fetch_object($resw1)) {
                                                    echo '<option value="' . $row['who_promotion'] . '">' . $resul1->fullname . '</option> ';
                                                  }
                                                  ?>
                                                  <option value="">--Select--</option>
                                                  <?php
                                                  $query = "SELECT * FROM mstr_emp WHERE status='1'";
                                                  $resw = mysqli_query($con, $query);
                                                  while ($resul = mysqli_fetch_object($resw)) {
                                                    echo '<option value="' . $resul->id . '">' . $resul->fullname . '</option> ';
                                                  }
                                                  ?>
                                                </select>
                                              </div>
                                            </div>

                                        <?php }
                                        } ?>

                                        <div class="col-lg-6" id="dept_ys" style="display: none;">
                                          <div class="form-group"> <!-- binding -->
                                            <label for="department">Department</label>
                                            <input type="text" name="department" id="department" value="" class="form-control" readonly="" autocomplete="off">
                                            <input type="hidden" name="dept_db_ent" id="dept_db_ent" value="" class="form-control" readonly="" autocomplete="off">
                                            <input type="hidden" name="rpt_prsn_db_ent" id="rpt_prsn_db_ent" value="" class="form-control" readonly="" autocomplete="off">

                                            <input type="hidden" name="job_location_db_ent" id="job_location_db_ent" value="" class="form-control" readonly="" autocomplete="off">
                                          </div>
                                        </div>

                                        <?php if (isset($_GET['id'])) {
                                          $prom = $row['indept_prom'];
                                          // echo $prom;

                                          if ($prom != "New") { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group">
                                                <label for="department_nw">Department</label>
                                                <input type="text" name="department_nw" id="department_nw" value="" class="form-control" readonly="" autocomplete="off">
                                              </div>
                                            </div> 
                                            <?php } else { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group">
                                                <label for="dept_id_nw">Department</label>

                                                <select name="dept_id_nw" id="dept_id_nw" class="form-control">
                                                  <?php

                                                    $query11 = "SELECT * FROM hr_department WHERE status='1'  AND id=" . $row['dept_id'];
                                                    $resw11 = mysqli_query($con, $query11);
                                                    while ($resul11 = mysqli_fetch_object($resw11)) {
                                                      echo '<option value="' . $row['dept_id'] . '">' . $resul11->dept_name . '</option> ';
                                                    }                          ?>

                                                  <option value="">--Select--</option>
                                                  <?php
                                                    $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'");
                                                    while ($dept_ftch = mysqli_fetch_object($dept_qry)) {
                                                      echo '<option value="' . $dept_ftch->id . '">' . $dept_ftch->dept_name . '</option> ';
                                                    }
                                                  ?>
                                                </select>
                                              </div>

                                            </div>

                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group">
                                                <label for="location">Location</label>
                                                <select name="location" id="location" class="form-control">
                                                  <?php

                                                    $query11 = "SELECT * FROM hr_location WHERE status='1'  AND id=" . $row['location'];
                                                    $resw11 = mysqli_query($con, $query11);
                                                    while ($resul11 = mysqli_fetch_object($resw11)) {
                                                      echo '<option value="' . $row['location'] . '">' . $resul11->lname . '</option> ';
                                                    }                          ?>

                                                  <option value="">--Select--</option>
                                                  <?php
                                                    $lctn_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE status='1'");
                                                        while ($lctn_ftch = mysqli_fetch_object($lctn_qry)) {
                                                          echo '<option value="' . $lctn_ftch->id . '">' . $lctn_ftch->lname . '</option> ';
                                                    }
                                                  ?>
                                                    </select>
                                              </div>
                                            </div>
                                        <?php }} if (!isset($_GET['id'])) { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"> 

                                                <div class="form-group">
                                                  <label for="dept_id">Department</label>

                                                  <select name="dept_id" id="dept_id" class="form-control">

                                                    <option value="">--Select--</option>
                                                    <?php
                                                                                                  $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'");
                                                                                                  while ($dept_ftch = mysqli_fetch_object($dept_qry)) {
                                                                                                    echo '<option value="' . $dept_ftch->id . '">' . $dept_ftch->dept_name . '</option> ';
                                                                                                  }
                                                    ?>
                                                  </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group">
                                                <label for="location">Location</label>
                                                <select name="location" id="location" class="form-control">
                                                      <option value="">--Select Location--</option>
                                                      <?php
                                                        $lctn_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE status='1'");
                                                        while ($lctn_ftch = mysqli_fetch_object($lctn_qry)) {
                                                          echo '<option value="' . $lctn_ftch->id . '">' . $lctn_ftch->lname . '</option> ';
                                                        }
                                                      ?>
                                                    </select>
                                              </div>
                                            </div>
                                        <?php } ?>

                                          
                                          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                              <label for="job_title">Job Title</label>
                                              <input type="text" name="job_title" id="job_title" value="<?php if (isset($_GET['id'])) {
                                                                                                          echo $row['job_title'];
                                                                                                        } ?>" class="form-control" placeholder="Job Title" autocomplete="off">
                                            </div>
                                          </div>
                                      </div>

                                    <div class="col-lg-12">

                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                            <label for="high_qual">Highest Qualification</label>
                                            <input type="high_qual" name="high_qual" id="high_qual" value="<?php if (isset($_GET['id'])) {
                                                                                                              echo $row['high_qual'];
                                                                                                            } ?>" class="form-control" placeholder="Highest Qualification" autocomplete="off">
                                          </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                            <label for="experience">Experience (In Months)</label>
                                            <input type="experience" name="experience" id="experience" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo $row['experience'];
                                                                                                              } ?>" class="form-control" placeholder="Experience" autocomplete="off">
                                          </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                            <label for="expertise">Expertise</label>
                                            <input type="text" name="expertise" id="expertise" value="<?php if (isset($_GET['id'])) {
                                                                                                        echo $row['expertise'];
                                                                                                      } ?>" class="form-control" placeholder="Expertise" autocomplete="off">
                                          </div>
                                        </div>
                                    </div>

                                    <!-- new form data -->
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                            <label for="no_of_position">No. of Position</label>
                                              <input type="number" name="no_of_pos" id="no_of_position" min="1" value="<?php if (isset($_GET['id'])) {echo $row['no_of_pos'];} ?>" class="form-control" placeholder="No. of position for the post" autocomplete="off">
                                          </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                              <label for="exp_ctc">Expected CTC</label>
                                              <input type="text" name="exp_ctc" id="exp_ctc" value="<?php if (isset($_GET['id'])) {echo $row['expected_ctc'];} ?>" class="form-control" placeholder="Expected CTC for the post" autocomplete="off"> 
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                            <label for="hier_level">Hierarchy Level</label>
                                              <input type="text" name="hier_level" id="hier_level" value="<?php if (isset($_GET['id'])) {echo $row['hier_level'];} ?>" class="form-control" placeholder="Hierarchy Level" autocomplete="off">
                                          </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                      <div class="form-group">
                                        <label for="comment">Comments :</label>
                                        <?php
                                          $cmnt_qry = mysqli_query($con, "SELECT * FROM hr_manpowerreq_message WHERE manpwr_id='$id' AND approval_status='0' AND stage='0'");
                                          $cmnt_ftch = mysqli_fetch_object($cmnt_qry);
                                        ?>
                                        <textarea name="comment" id="comment" class="form-control" autocomplete="off"><?php if (isset($_GET['id'])) { echo $cmnt_ftch->massages;} ?> </textarea>
                                      </div>
                                    </div>
                                    <!-- new form data -->


                                                                    <div class="col-lg-12"> 
                                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="input_fields_wrap">

                                                          <div class="form-group">
                                                            <label for="skill_name">Skills</label>
                                                            <button class="btn btn-primary btn-xs add_field_button float-right">+</button>

                                                            <?php if (!isset($_GET['id'])) { ?>
                                                              <input type="text" name="skill_name[]" id="skill_name" class="form-control" autocomplete="off" placeholder="Skill">
                                                            <?php } ?>
                                                          </div>
                                                          <div class="form-group">
                                                          </div>

                                                            <?php
                                                            if (isset($_GET['id'])) {
                                                              $ftcqry = mysqli_query($con, "SELECT x.*,y.* FROM hr_manpower_skill x, hr_manpower_requisition y WHERE y.id=$id AND y.unique_id = x.unique_id");
                                                              $k = 1;
                                                              while ($req = mysqli_fetch_assoc($ftcqry)) {   ?>

                                                            <div id="append" class="col-lg-12">
                                                              <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $row['unique_id'] ?>">
                                                                    <div class="col-lg-10">
                                                                      <div class="form-group">
                                                                        <input type="text" name="skill_name[]" id="skill_name" value="<?php echo $req['skill_name']; ?>" class="form-control" autocomplete="off" placeholder="Skill">
                                                                      </div>
                                                                    </div>
                                                              <?php if ($k > 1) { ?>
                                                                <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                                                              <?php } ?>
                                                            </div> 
                                                            <?php $k++;
                                                              }
                                                            } ?>
                                                        </div>

                                                    </div>
                                                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                  <div class="input_fields_wrapo">

                                                    <div class="form-group">
                                                      <label for="goal_name">Top 3 Goals For The Position</label>
                                                      <button class="btn btn-primary btn-xs add1_field_button float-right">+</button>

                                                      <?php if (!isset($_GET['id'])) { ?>

                                                        <input type="text" name="goal_name[]" id="goal_name" value="" class="form-control" autocomplete="off" placeholder="Goal">

                                                      <?php } ?>
                                                    </div>
                                                    <div class="form-group">
                                                    </div>

                                                  <?php
                                                    if (isset($_GET['id'])) {
                                                      $b = mysqli_query($con, "SELECT x.*,y.* FROM hr_manpower_goal x, hr_manpower_requisition y WHERE y.id=$id AND y.unique_id = x.unique_id");
                                                      $j = 1;
                                                      while ($rel = mysqli_fetch_assoc($b)) { ?>
                                                  <div id="appendone" class="col-lg-12">
                                                            <div class="col-lg-10">
                                                              <div class="form-group">
                                                                <input type="text" name="goal_name[]" id="goal_name" value="<?php echo $rel['goal_name']; ?>" class="form-control" autocomplete="off" placeholder="Goal">
                                                              </div>
                                                            </div>


                                                    <?php if ($j > 1) { ?>
                                                      <button class="btn btn-danger btn-xs remove1_field" style="margin-top:3px;">X</button>

                                                    <?php } ?>
                                                  </div>

                                                  <?php $j++;
                                                            }
                                                          } ?>
                                                </div>
                                                  </div>


                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                <div class="input_fields_wrap3">
                                                    <div class="form-group">
                                                        <label for="role_name">Role</label>
                                                        <button class="btn btn-primary btn-xs add2_field_button float-right">+</button>

                                                        <?php if (!isset($_GET['id'])) { ?>

                                                          <input type="text" name="role_name[]" id="role_name" value="" class="form-control" placeholder="Role" autocomplete="off">

                                                        <?php } ?>

                                                    </div>
                                                       <div class="form-group">
                                                      </div>
                                                      <?php
                                                      if (isset($_GET['id'])) {
                                                        $c = mysqli_query($con, "SELECT x.*,y.* FROM hr_manpower_role x, hr_manpower_requisition y WHERE y.id=$id  AND y.unique_id = x.unique_id ");
                                                        $l = 1;
                                                        while ($rem = mysqli_fetch_assoc($c)) { ?>

                                                        <div id="appendtwo" class="col-lg-12">
                                                                <div class="col-lg-10">
                                                                  <div class="form-group">
                                                                    <input type="text" name="role_name[]" id="role_name" value="<?php echo $rem['role_name']; ?>" class="form-control" placeholder="Role" autocomplete="off">
                                                                  </div>
                                                                </div>                                                        
                                                            <?php if ($l > 1) { ?>
                                                              <button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button>
                                                            <?php } ?>
                                                        </div>
                                                      <?php $l++; }} ?>

                                                </div>
                                            </div> 
                                        </div> 
                                   </fieldset>

                                    <div class="col-lg-12">
                                      <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "uphrtask";
                                                                  } else {
                                                                    echo "hrtask";
                                                                  } ?>" id="hrtask" value="<?php if (isset($_GET['id'])) {
                                                                                              echo  "UPDATE";
                                                                                            } else {
                                                                                              echo "ADD";
                                                                                            } ?>" class="btn btn-success mr-2" style="float:right;">
                                    </div>

                                </form>


                                </div>  
                         </div>
                    </div>
                </div>
            </div>
            </section>
    </div>
                        <p style="padding-top:20px;">&nbsp;</p>
                        </div> <!-- /.row -->

                        </div><!-- /#page-wrapper -->
<?php require_once('../footer.php'); ?>
</div><!-- /#wrapper -->

<!-- Metis Menu Plugin JavaScript -->
<script src="../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>
</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: manpreq.php
            # About Page: .
        
            # Creation By: Smita Mishra
            # Creation Date:

            # Modification By: Subhankar Tripathy
            # Modification Date: 
            # Linked Page(s): 
            # Database Tables: hr_manpower_requisition,hr_department,hr_manpower_goal,hr_manpower_skill,hr_manpower_role
          
        -->