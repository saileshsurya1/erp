<?php
  require_once('../../auth.php'); 
  require_once('../../config.php');
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
//$referrer=basename($_SERVER['HTTP_REFERER']);

if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];

  $session_id  = $_SESSION['ERP_SESS_ID'];
  $fst_admin_apvl = array("615","89"); //89=ajeet kumar singh, 615=jogasish sir
  $scnd_admin_apvl = array("489"); //489=deepika biwal
  $apvl_stg_scnd = "489";
  $apvl_stg_fst = "615,89"; //89=ajeet kumar singh, 615=jogasish sir


  $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id); //get project
  $ftch_prj=mysqli_fetch_object($get_prj);
  $prj_name=$ftch_prj->pname;

  $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'"); // subprojct
  $subprj_name = mysqli_fetch_object($sub_prj_name);
  $sub_name = $subprj_name->spname;

  if(isset($_POST['unitsbmt'])) // Add query
  {    # code...

    $remark = $_POST['remark'];
    $total = count($_POST['remark']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $present_date = date('Y-m-d H:i:s');
    for($i = 0; $i < $total; $i++) { 
      $j = $i+1;
      $unique = date("Ymdhis").$i;
      $remark =  mysqli_real_escape_string($con,$_POST['remark'][$i]);
      $component = mysqli_real_escape_string($con,$_POST['component'][$i]);

      if($component != "" && $remark != "")
      {
      $data_insert=mysqli_query($con,"INSERT INTO `resco_add_components`(`project_id`,`subproject_id`,`unique`,`components`,`remark`,`created_by`,`status`,`created_on`) VALUES ('$p_id','$sub_id','$unique','$component','$remark','$created_by','1','$present_date')");

      }
    }
    $get_last_id = mysqli_insert_id($con);

    if($data_insert ){
      $msg="Resco Check List Add Is Successfully";

      //*************notification Add time************//
      $apprv_id = $apvl_stg_fst;  
      $status_type = "Added";
      $created_id = $_SESSION['ERP_SESS_ID'];
      $last_id = $get_last_id ;
      $page_url = "resco/resco_panel/add_component.php?p_id=$p_id&sub_id=$sub_id";
      $notmsg = "New Check List Of " . $prj_name . " " .$sub_name. " " .$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con,$notmsg,$last_id,"Check List Details","" ,"",$apprv_id,$page_url,$created_id);
    }
    else{
      $msgel="Unsuccessfull in handover...retry again";
    }
  }
  ?>
   <?php
  /*************Approval 1st and 2nd stage start*************/
  if(isset($_POST['fstapvl_btn']))
  {
    //$referrer=base64_decode($_POST['referrer']);
    $reson_apvl_msg = $_POST['reson_apvl_msg'];
    $hidapvl_id = $_POST['hidapvl_id'];
    $created_on = date('Y-m-d ');
    
    $get_compdtl = mysqli_query($con, "SELECT * FROM `resco_add_components` WHERE `id`='".$_POST['hidapvl_id']."' AND `status`='1' ");
    $ftch_comp = mysqli_fetch_object($get_compdtl); //get  components details
    
    $apvl_stg = '';
    if(in_array($session_id, $fst_admin_apvl)){
      $apvl_stg = '1';
      $apprv_id =  "$ftch_comp->created_by,$apvl_stg_scnd";

      $notmsg = " Check List Name- " . $ftch_comp->components . " Of " . $prj_name . " And " .$sub_name. " is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
    }
    if(in_array($session_id, $scnd_admin_apvl)){
      $apvl_stg = '2';
      $apprv_id =  $ftch_comp->created_by;

      $notmsg = " Check List Name- " . $ftch_comp->components . " Of " . $prj_name . " And " .$sub_name. " is 2nd Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
    }

    // approval query
    $update = mysqli_query($con, "UPDATE resco_add_components SET apval_status = '$apvl_stg', aproval_by = '$session_id' WHERE `id`='$hidapvl_id' AND status='1'");

    $insert = mysqli_query($con, "INSERT INTO resco_add_componentsapvl (`compnt_id`, `status`, `approve_by`, `msg`, `approve_dt`) VALUES ('$hidapvl_id', '$apvl_stg', '$session_id', '$reson_apvl_msg', '$created_on')");
    
    
    $msg="Check List Details Approve successfully";
    
    ///*********1st and 2nd stage Notification Approval start***********//
    $last_id = $hidapvl_id;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $page_url = "resco/resco_panel/add_component.php?p_id=$p_id&sub_id=$sub_id";
    sendWfnotification($con,$notmsg,$last_id,"Check List Details","","",$apprv_id,$page_url,$created_id);
    if(isset($_GET['types'])){
      echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    }
    else{
      ?>
      <script>
        alert("Congratulations ! Approved Successfully","success");
        window.location.replace("add_component.php?p_id=<?=$p_id?>&sub_id=<?=$sub_id?>");
      </script>
      <?php
    }
  }  
  /*************Approval 1st and 2nd stage end*************/

  /*************Reject 1st and 2nd stage start*************/
  if(isset($_POST['fstcncl_btn']))
  {
    //$referrer=base64_decode($_POST['referrer']);
    $reson_cncl_mag = $_POST['reson_cncl_mag'];
    $hidcncl_id = $_POST['hidcncl_id'];
    $created_on = date('Y-m-d ');
    
    $get_compdtl = mysqli_query($con, "SELECT * FROM `resco_add_components` WHERE `id`='".$_POST['hidcncl_id']."' AND `status`='1' ");
    $ftch_comp = mysqli_fetch_object($get_compdtl); //get  components details

    $cncl_stg = '';
    if(in_array($session_id, $fst_admin_apvl)){
      $cncl_stg = '3';
      $notmsg = " Check List Name- " . $ftch_comp->components . " Of " . $prj_name . " And " .$sub_name. " is 1st Stage Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'];
    }
    if(in_array($session_id, $scnd_admin_apvl)){
      $cncl_stg = '4';
      $notmsg = " Check List Name- " . $ftch_comp->components . " Of " . $prj_name . " And " .$sub_name. " is 2nd Stage Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'];
    }

    // approval query
    $update = mysqli_query($con, "UPDATE resco_add_components SET apval_status = '$cncl_stg', aproval_by = '$session_id' WHERE `id`='$hidcncl_id' AND status='1'");

    $insert = mysqli_query($con, "INSERT INTO resco_add_componentsapvl (`compnt_id`, `status`, `approve_by`, `msg`, `approve_dt`) VALUES ('$hidcncl_id', '$cncl_stg', '$session_id', '$reson_cncl_mag', '$created_on')");
    
    
    $msg="Check List Details Rejected successfully";
    
    ///*********1st and 2nd stage Notification Approval start***********//
    $apprv_id =  $ftch_comp->created_by;
    $last_id = $hidcncl_id;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $page_url = "resco/resco_panel/add_component.php?p_id=$p_id&sub_id=$sub_id";
    sendWfnotification($con,$notmsg,$last_id,"Check List Details","","",$apprv_id,$page_url,$created_id);
    if(isset($_GET['types'])){
      echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    }
    else{
      ?>
      <script>
        alert("Congratulations ! Rejected Successfully","success");
        window.location.replace("add_component.php?p_id=<?=$p_id?>&sub_id=<?=$sub_id?>");
      </script>
      <?php
    }
    
  }  
  /*************Reject 1st and 2nd stage end*************/
  ?>



<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO ADD Check List : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      
       <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>
      <script>
        $(document).ready(function(){
          //Pagination numbers
          $('#dlrtbl, #dlrtbl1').DataTable({
          "pagingType": "simple_numbers"
          });
        });
      </script>
      <script type="text/javascript">
        $(document).ready(function() 
        {
          var max_fields      = 5; //Maximum input boxes allowed
          var wrapper         = $(".input_fields_wrap"); //Fields wrapper
          var add_button      = $(".add_feild_button"); //Add button ID
          var x = 1; //initlal text box count
          $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
              x++; //text box increment
              $(wrapper).append(' <div id="append" class="row"><div class="col-lg-3"><div class="form-group"><input type="text" name="component[]" id="component'+x+'" class= "form-control component" autocomplete="off" onfocusout="checkName(this)"></div><div class="col-md-12" id="errorcmpt'+x+'" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="cmptmsg'+x+'"></strong></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="remark[]" id="remark'+x+'" class= "form-control remark" autocomplete="off" ></div></div><button class="btn btn-danger btn-xs remove_field">x</button></div>'); //add input box
            }

            $(document).ready(function(){
              var compnt_nm= false;
              $("#component"+x).keyup(function(){
                var component = $(this).val().trim();
                var prj_nmid = $('#prj_nmid').val();
                var subprj_nmid = $('#subprj_nmid').val();
                if(component != ''){
                  $.ajax({
                    url:'resco_ajax/unitrelated_ajax/getcheck_cmpont_avaibility.php',
                    type: 'post',
                    data: {component:component, prj_nmid:prj_nmid, subprj_nmid:subprj_nmid},
                    success: function(response){
                      if (response == '1' ) {
                        compnt_nm = false;
                        $("#cmptmsg"+x).html("! Sorry.. Not Available");
                        $("#errorcmpt"+x).show().delay(6000).fadeOut();
                        $("#remark"+x).prop('disabled',true);
                        $("#unitsbmt,.add_feild_button").prop('disabled',true);

                      }else if (response == '0') {
                        compnt_nm = true;
                        // $("#untmsg").html("! Available");
                        // $("#errorunt").show().delay(6000).fadeOut();
                        $("#remark"+x).prop('disabled',false);
                        $("#unitsbmt,.add_feild_button").prop('disabled',false);
                        $("#errorcmpt"+x).hide();
                      }
                    }
                  });
                }else{
                  $("#component"+x).val('');
                }
              });
            }); 
          });
         
          $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
              e.preventDefault(); 
          $(this).parent('#append').remove(); x--;
          })
        });
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../../header.php'); // include Header Portion ?>
          <?php require_once('../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Add Check List</h4>
                <span style="float:right;">
                  <?php
                  if(isset($_GET['types'])){
                    //echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
                    ?>
                    <button onClick='javascript:location.href="../../approvals/pendingapprovals.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                    <?php
                  }else{
                    ?>
                    <button onClick='javascript:location.href="deetail_listing.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                    <?php
                  }
                  ?>
                </span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="col-lg-12" style="margin-bottom: 20px;">
            <div class="col-lg-6">
              <label for="project">Project:</label> 
              <?php 
              $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
              $f_prj_name = mysqli_fetch_object($prj_name);
              echo $f_prj_name->pname;
              ?>
            </div>
            <div class="col-lg-6">
              <label for="sub_project">Sub Project:</label> 
              <?php 
                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                echo $f_subprj_name->spname;
              ?>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <input type="hidden" name="prj_nmid" id="prj_nmid" value="<?php echo $p_id; ?>">
                <input type="hidden" name="subprj_nmid" id="subprj_nmid" value="<?php echo $sub_id; ?>">
                <div class="input_fields_wrap">
                  <div class="row">
                    <div class="col-lg-3">
                      <div class="form-group"> 
                        <label for="component">Check List:</label>
                        <input type="text" name="component[]" id="component" class= "form-control component" autocomplete="off" onfocusout="checkName(this)">
                      </div>
                      <div class="col-md-12" id="errorcmpt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 14px;" id="cmptmsg"></strong>   
                      </div>
                    </div>
                    <div class="col-lg-3">
                      <div class="form-group"> 
                        <label for="remark">Key Point For Testing:</label>
                        <input type="text" name="remark[]" id="remark" class= "form-control remark" autocomplete="off" >
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <button class="btn btn-primary btn-xs add_feild_button">+</button>
                    </div>
                            
                  </div>
                </div>
                <div class="col-md-12" id="errortbl" style="display:none;" align="center">
                  <strong style="color:red;font-size: 14px;" id="tblmsg"></strong>   
                </div>    
                <div class="col-lg-12">
                  <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
                </div>
              </form>
            </div>
          </div>
          <!-- /.row -->
          <div class ="row" style="padding-top: 50px;">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <!-- <button onClick='javascript:location.href="addvalue.php"' class="btn btn-success" style="font-weight: bold;">ADD VALUE</button> -->
                </div>
                <div class="panel-body">
                  <!-- uy -->
                  <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix">
                      <div style="margin-left:20px;" id="tabs_div">
                        <ul class="nav nav-tabs" style="font-weight: bold">
                          <li class="active"><a href="#all" data-toggle="tab">
                            <?php
                              $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' ORDER BY id DESC ");
                              $total_results = mysqli_fetch_object($result); 
                            ?>
                            All (<?php echo $total_results->all_count; ?>)</a>
                          </li>

                          <li><a href="#pending" data-toggle="tab">
                            <?php
                              $peding_stg = '';
                              if (in_array($session_id, $fst_admin_apvl)) {
                                $peding_stg .= " AND `apval_status` IN ('0') ";
                              }
                              else if (in_array($session_id, $scnd_admin_apvl)) {
                                $peding_stg .= " AND `apval_status` IN ('1') ";
                              }
                              else{
                                $peding_stg .= "AND created_by='".$session_id."' AND `apval_status` IN ('0')";
                              }
                              $result = mysqli_query($con,"SELECT COUNT(id) AS peding_count FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status='1' ".$peding_stg." ORDER BY id DESC");
                              $total_results = mysqli_fetch_object($result);
                                 
                              if($peding_stg!=''){
                                $total = $total_results->peding_count;
                              }else{
                                $total = 0;
                              }
                            ?>
                            Pendings (<?php echo $total; ?>)</a>
                          </li>
                          <li><a href="#approve" data-toggle="tab">
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' AND apval_status IN ('2') ORDER BY id DESC ");
                            $total_results = mysqli_fetch_object($result);
                            $all_count = $total_results->all_count; 
                            ?>
                            Approve (<?php echo $all_count; ?>)</a>
                          </li>
                          <li><a href="#rejct" data-toggle="tab">
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(id) AS rejct_count FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' AND `apval_status` IN ('3','4') ORDER BY `id` DESC");
                            $total_results = mysqli_fetch_object($result); ?>
                            Reject (<?php echo $total_results->rejct_count; ?>)</a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <!---------Start All ----------->
                      <div class="tab-pane fade in active" id="all">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Check List</th>
                                <th>Key Point For Testing</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0; 
                              $result = mysqli_query($con,"SELECT * FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->components;?></td>
                                    <td><?php echo $fetch->remark;?></td>
                                    <td>
                                      <?php
                                      $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                      $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                      $emp_fullname = $ftch_empnm->fullname;

                                      if($fetch->apval_status == '0')
                                      {
                                        echo "<i style=color:#FF8C00;>Pending With JOGASHISH BARIK, Ajeet Kumar Singh</i> ";
                                      }
                                      if($fetch->apval_status == '1')
                                      {
                                        echo "<i style=color:#DAA520;>Pending With DEEPIKA BISWAL</i>";
                                      }
                                      if($fetch->apval_status == '2')
                                      {
                                        echo "<i style=color:#008000;><b>Approved With " . $emp_fullname . " </b></i>";
                                      }
                                      if($fetch->apval_status == '3')
                                      {
                                        echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                      }
                                      if($fetch->apval_status == '4')
                                      {
                                        echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal<?php echo $fetch->id; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal<?php echo $fetch->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #76b5a3; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_add_componentsapvl` WHERE `compnt_id`='$fetch->id' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->approve_dt; ?></td>
                                                          <td><?php echo $fetch_apvlstats->msg; ?></td>
                                                          <td>
                                                            <?php
                                                            $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->approve_by'");
                                                            $fetch_name = mysqli_fetch_object($name);
                                                            echo $fetch_name->fullname;
                                                          ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->status; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                ///**********approval status***************//
                                                $get_status = '';
                                                $apvl_status = $fetch->apval_status;
                                                if(in_array($session_id, $fst_admin_apvl)){
                                                  $get_status = 0;
                                                }
                                                if(in_array($session_id, $scnd_admin_apvl)){
                                                  $get_status = 1;
                                                }
                                                if($apvl_status == $get_status)
                                                {
                                                    ?>
                                                    <ul class="nav nav-tabs">
                                                      <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#fstapvl<?php echo $fetch->id; ?>"> Approval</a>
                                                      </li>
                                                      <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fststag_cancel<?php echo $fetch->id; ?>">Reject</a>
                                                      </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                      <div id="fstapvl<?php echo $fetch->id; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidapvl_id" value="<?php echo $fetch->id;?>">
                                                          <label for="Reason of Approval">Reason of Approval<span>*</span></label>
                                                          <textarea class="form-control" name="reson_apvl_msg" required="required"></textarea>
                                                          <input type="submit" value="Approved" name="fstapvl_btn" class="btn btn-success btn-xs"/>
                                                        </form> 
                                                      </div>
                                                      <div id="fststag_cancel<?php echo $fetch->id; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidcncl_id" value="<?php echo $fetch->id;?>">
                                                          <label for="Reason of Reject">Reason of Reject<span>*</span></label>
                                                          <textarea class="form-control" name="reson_cncl_mag" required="required"></textarea>
                                                          <input type="submit" value="Reject" name="fstcncl_btn" class="btn btn-danger btn-xs"/>
                                                        </form> 
                                                      </div>
                                                    </div>
                                                    <?php 
                                                  }
                                                  // if((in_array($session_id, $fst_admin_apvl)) || (in_array($session_id, $scnd_admin_apvl)))
                                                  // {
                                                  //   if($fetch->apval_status == '1'){
                                                  //     echo "<i style=color:#DAA520;>1st Stage Approval</i>";}
                                                  //   if($fetch->apval_status == '2'){
                                                  //     echo "<i style=color:#008000;><b>Approved</b></i>"; }
                                                  //   if($fetch->apval_status == '3'){
                                                  //     echo "<i style=color:red;>1st Stage (Reject)</i>";}
                                                  //   if($fetch->apval_status == '4') {
                                                  //     echo "<i style=color:red;>2nd Stage (Reject)</i>";}
                                                  // }
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End All----->
                      <!----Start Pending----->
                      <div class="tab-pane" id="pending">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Check List</th>
                                <th>Key Point For Testing</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0;
                              $result = mysqli_query($con,"SELECT * FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' ".$peding_stg." ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->components;?></td>
                                    <td><?php echo $fetch->remark;?></td>
                                    <td>
                                      <?php
                                      if($fetch->apval_status == '0')
                                      {
                                        echo "<i style=color:#FF8C00;>Pending With JOGASHISH BARIK, Ajeet Kumar Singh</i> ";
                                      }
                                      if($fetch->apval_status == '1')
                                      {
                                        echo "<i style=color:#DAA520;>Pending With DEEPIKA BISWAL</i>";
                                      } 
                                      ?>
                                    </td>
                                    <td>
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1<?php echo $fetch->id; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal1<?php echo $fetch->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel1"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #76b5a3; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_add_componentsapvl` WHERE `compnt_id`='$fetch->id' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->approve_dt; ?></td>
                                                          <td><?php echo $fetch_apvlstats->msg; ?></td>
                                                          <td>
                                                            <?php
                                                            $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->approve_by'");
                                                            $fetch_name = mysqli_fetch_object($name);
                                                            echo $fetch_name->fullname;
                                                          ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->status; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                ///**********approval status***************//
                                                $get_status = '';
                                                $apvl_status = $fetch->apval_status;
                                                if(in_array($session_id, $fst_admin_apvl)){
                                                  $get_status = 0;
                                                }
                                                if(in_array($session_id, $scnd_admin_apvl)){
                                                  $get_status = 1;
                                                }
                                                if($apvl_status == $get_status)
                                                {
                                                    ?>
                                                    <ul class="nav nav-tabs">
                                                      <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#fstapvl1<?php echo $fetch->id; ?>"> Approval</a>
                                                      </li>
                                                      <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fststag_cancel1<?php echo $fetch->id; ?>">Reject</a>
                                                      </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                      <div id="fstapvl1<?php echo $fetch->id; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidapvl_id" value="<?php echo $fetch->id;?>">
                                                          <label for="Reason of Approval">Reason of Approval<span>*</span></label>
                                                          <textarea class="form-control" name="reson_apvl_msg" required="required"></textarea>
                                                          <input type="submit" value="Approved" name="fstapvl_btn" class="btn btn-success btn-xs"/>
                                                        </form> 
                                                      </div>
                                                      <div id="fststag_cancel1<?php echo $fetch->id; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidcncl_id" value="<?php echo $fetch->id;?>">
                                                          <label for="Reason of Reject">Reason of Reject<span>*</span></label>
                                                          <textarea class="form-control" name="reson_cncl_mag" required="required"></textarea>
                                                          <input type="submit" value="Reject" name="fstcncl_btn" class="btn btn-danger btn-xs"/>
                                                        </form> 
                                                      </div>
                                                    </div>
                                                    <?php 
                                                  }
                                                  // if((in_array($session_id, $fst_admin_apvl)) || (in_array($session_id, $scnd_admin_apvl)))
                                                  // {
                                                  //   if($fetch->apval_status == '1'){
                                                  //     echo "<i style=color:#DAA520;>1st Stage Approval</i>";}
                                                  //   if($fetch->apval_status == '2'){
                                                  //     echo "<i style=color:#008000;><b>Approved</b></i>"; }
                                                  //   if($fetch->apval_status == '3'){
                                                  //     echo "<i style=color:red;>1st Stage (Reject)</i>";}
                                                  //   if($fetch->apval_status == '4') {
                                                  //     echo "<i style=color:red;>2nd Stage (Reject)</i>";}
                                                  // }
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Pending----->
                      <!----Start Approve----->
                      <div class="tab-pane" id="approve">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Check List</th>
                                <th>Key Point For Testing</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0; 
                              $result = mysqli_query($con,"SELECT * FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' AND apval_status IN ('2') ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->components;?></td>
                                    <td><?php echo $fetch->remark;?></td>
                                    <td>
                                      <?php
                                      $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                      $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                      $emp_fullname = $ftch_empnm->fullname;
                                      if($fetch->apval_status == '2')
                                      {
                                        echo "<i style=color:#008000;><b>Approved With " . $emp_fullname . " </b></i>";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal2<?php echo $fetch->id; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal2<?php echo $fetch->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel2"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #76b5a3; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_add_componentsapvl` WHERE `compnt_id`='$fetch->id' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->approve_dt; ?></td>
                                                          <td><?php echo $fetch_apvlstats->msg; ?></td>
                                                          <td>
                                                            <?php
                                                            $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->approve_by'");
                                                            $fetch_name = mysqli_fetch_object($name);
                                                            echo $fetch_name->fullname;
                                                          ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->status; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                ///**********approval status***************//
                                                if((in_array($session_id, $fst_admin_apvl)) || (in_array($session_id, $scnd_admin_apvl)))
                                                {
                                                  if($fetch->apval_status == '1'){
                                                    echo "<i style=color:#DAA520;>1st Stage Approval</i>";}
                                                  if($fetch->apval_status == '2'){
                                                    echo "<i style=color:#008000;><b>Approved</b></i>"; }
                                                  if($fetch->apval_status == '3'){
                                                    echo "<i style=color:red;>1st Stage (Reject)</i>";}
                                                  if($fetch->apval_status == '4') {
                                                    echo "<i style=color:red;>2nd Stage (Reject)</i>";}
                                                }
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Approve-----> 
                      <!----Start Reject----->
                      <div class="tab-pane" id="rejct">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Check List</th>
                                <th>Key Point For Testing</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0; 
                              $result = mysqli_query($con,"SELECT * FROM `resco_add_components` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND status ='1' AND apval_status IN('3','4') ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->components;?></td>
                                    <td><?php echo $fetch->remark;?></td>
                                    <td>
                                      <?php
                                      $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                      $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                      $emp_fullname = $ftch_empnm->fullname;
                                      
                                      if($fetch->apval_status == '3')
                                      {
                                        echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                      }
                                      if($fetch->apval_status == '4')
                                      {
                                        echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal3<?php echo $fetch->id; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal3<?php echo $fetch->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel3"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #76b5a3; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_add_componentsapvl` WHERE `compnt_id`='$fetch->id' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->approve_dt; ?></td>
                                                          <td><?php echo $fetch_apvlstats->msg; ?></td>
                                                          <td>
                                                            <?php
                                                            $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->approve_by'");
                                                            $fetch_name = mysqli_fetch_object($name);
                                                            echo $fetch_name->fullname;
                                                          ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->status; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                ///**********approval status***************//
                                                if((in_array($session_id, $fst_admin_apvl)) || (in_array($session_id, $scnd_admin_apvl)))
                                                {
                                                  if($fetch->apval_status == '1'){
                                                    echo "<i style=color:#DAA520;>1st Stage Approval</i>";}
                                                  if($fetch->apval_status == '2'){
                                                    echo "<i style=color:#008000;><b>Approved</b></i>"; }
                                                  if($fetch->apval_status == '3'){
                                                    echo "<i style=color:red;>1st Stage (Reject)</i>";}
                                                  if($fetch->apval_status == '4') {
                                                    echo "<i style=color:red;>2nd Stage (Reject)</i>";}
                                                }
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Reject----->                                  
                                                    
                   
                  </div>
                </div>
              </div>
              <!-- uy -->
              <!-- /.table-responsive -->
            </div>
            <!-- panel body ends-->
          </div>
          <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
    </body>
  </html>
  <script>
    // Form Validation
    $(document).ready(function(){
        
      $("#unitsbmt").click(function(){
        var iscomponentempty =0;
        var isremarkempty =0;
        $(".component").each(function (item) {
          var component = $(this).val();
          if(component==''){
            $("#tblmsg").html("! Please Provide The Component:");
            $("#errortbl").show().delay(6000).fadeOut();
            // $('#prjnm').focus();
            $(this).parent().parent().find('.component').focus();
            iscomponentempty=Number(iscomponentempty+1);
            return false;
          }
        });
        if(iscomponentempty>0){
              return false;
        }
        $(".remark").each(function (item) {  
          var remark=$(this).parent().parent().find('.remark').val();
          //var unit_bms = $(this).val();
          //alert(mat_name);
          if(remark==''){
            $("#tblmsg").html("! Please Provide The Key Point For Testing");
            $("#errortbl").show().delay(6000).fadeOut();
            $(this).parent().parent().find('.remark').focus();
            isremarkempty=Number(isremarkempty+1);
            return false;
          }
          
        });
        if(iscomponentempty>0 || isremarkempty>0){
              return false;
        }
        else {
          return true;
        }
      });
    });
  </script>
  <script>
    $(document).ready(function(){
      var compnt_nm= false;
      $("#component").keyup(function(){
        var component = $(this).val().trim();
        var prj_nmid = $('#prj_nmid').val();
        var subprj_nmid = $('#subprj_nmid').val();
        if(component != ''){
          $.ajax({
            url:'resco_ajax/unitrelated_ajax/getcheck_cmpont_avaibility.php',
            type: 'post',
            data: {component:component, prj_nmid:prj_nmid, subprj_nmid:subprj_nmid},
            success: function(response){
              if (response == '1' ) {
                compnt_nm = false;
                $("#cmptmsg").html("! Sorry.. Not Available");
                $("#errorcmpt").show().delay(6000).fadeOut();
                $("#remark,#unitsbmt,.add_feild_button").prop('disabled',true);

              }else if (response == '0') {
                compnt_nm = true;
                // $("#untmsg").html("! Available");
                // $("#errorunt").show().delay(6000).fadeOut();
                $("#remark,#unitsbmt,.add_feild_button").prop('disabled',false);
                $("#errorcmpt").hide();
              }
            }
          });
        }else{
          $("#component").val('');
        }
      });
    });
  </script>
  <script>
    function checkName(thisvalues) {
      var currentval = $('#' + thisvalues.id).val().trim();
      $('.component').each(function () {
        //console.log(this.value + ',' + this.id);
        if(currentval !='' && this.value!=''){
          if (currentval == this.value && thisvalues.id != this.id) {
            $("#tblmsg").html("! Component Name Are Same");
            $("#errortbl").show().delay(6000).fadeOut();
            alert( ''+ this.value+ ' Component Name Are Same');
            // $('.unit_bms').css({'border':'solid 1px red'});
            // $('.unit_bms').focus();
            $("#remark,#unitsbmt,.add_feild_button").prop('disabled',true);
          }
        }
        else{
          $("#remark,#unitsbmt,.add_feild_button").prop('disabled',false);
        }
      });
    }
  </script>
  <script>
    <?php
    if(isset($_REQUEST['fstapvl_btn'])){
      ?>
      $(document).ready(function(){
           swal("Congratulations !","Approved Successfully","success");
        });
      
    <?php }
    if(isset($_REQUEST['fstcncl_btn'])){
      ?>
      $(document).ready(function(){
           swal("Congratulations !","Reject Successfully","success");
        });
    <?php } ?>
  </script>
<?php
}
?>
