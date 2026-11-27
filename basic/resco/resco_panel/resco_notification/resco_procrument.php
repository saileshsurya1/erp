<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
  <?php
  if(isset($_POST['unitsbmt'])) // Add query
  {
    $qu = mysqli_query($con,"SELECT id FROM resco_pr_req ORDER BY id DESC LIMIT 1");
    // echo "SELECT id FROM resco_pr_req ORDER BY id DESC LIMIT 1";
    $fetch_ser = mysqli_fetch_object($qu);
    //echo $fetch_ser->id;
    if($fetch_ser->id != '')
    {
      $ser_id = $fetch_ser->id + 1;
    }else{
      $ser_id = 1;
    }
    $string = "RESCOPR00";
    $rescopr_no = $string . $ser_id;
    // echo $auto_ser;
    $org = mysqli_real_escape_string($con, $_POST['organisation']);
    $project_id =mysqli_real_escape_string($con, $_POST['project']);
    $subprj_id =mysqli_real_escape_string($con, $_POST['sub_project']);
    $message = mysqli_real_escape_string($con, $_POST['msg']);
    $shipping = mysqli_real_escape_string($con,$_POST['shp_loc']);
    $contact_person = mysqli_real_escape_string($con, $_POST['con_person']);
    $office_no = mysqli_real_escape_string($con,$_POST['office_no']);
    $contact_no = mysqli_real_escape_string($con,$_POST['co_per']);
    $placed_by = $_SESSION['ERP_SESS_ID'];
    $present_date = date('Y-m-d');
    $unique_id = date("Ymdhis"); 
    //$sql=  "INSERT INTO resco_pr_req (`unique_id`,`org`, `project_id`, `subprj_id`, `rescopr_no`,`placed_by`, `message`, `shipping`,`contact_person`,`office_no`,`contact_no`,`status`,`present_date`,`approval`) VALUES ('$unique','$org','$project', '$sub_project','$auto_ser','$updated_by', '$message', '$shipping_location', '$contact_person', '$office_no','$mobile','1','$created_on','0')";
    //$sql2 = mysqli_query($con, $sql);
    $insrt_dtls = mysqli_query($con, "INSERT INTO `resco_pr_req`(`unique_id`, `org`, `project_id`, `subprj_id`, `rescopr_no`, `placed_by`, `message`, `shipping`, `contact_person`, `office_no`, `contact_no`, `status`, `present_date`) VALUES ('$unique_id', '$org', '$project_id', '$subprj_id', '$rescopr_no', '$placed_by', '$message', '$shipping', '$contact_person', '$office_no', '$contact_no', '1', '$present_date')");
    $last_insert = mysqli_insert_id($con);
    //$sql3 = mysqli_query($con,"INSERT INTO resco_approval_accept (`rel_id`,`status`, `approve_dt`) VALUES ('$last_insert','0','$created_on')");
    if($insrt_dtls){
      $total = count($_POST['mat_name']);
      for($i=0; $i < $total; $i++){
        $material = $_POST['mat_name'][$i];
        $description = mysqli_real_escape_string($con, $_POST['itemdesc'][$i]);
        $uom =  $_POST['uom'][$i];
        $hsn =  $_POST['hsn'][$i];
        $qty =  mysqli_real_escape_string($con,$_POST['qty'][$i]);
        //if($material !='' && $description!='' && $qty!=''){
          $insrt_mterialdtls = mysqli_query($con, "INSERT INTO `resco_pr_req_details`(`unique_id`, `rel_id`, `material`, `description`, `uom`, `hsn`, `qty`, `insert_date`) VALUES ('$unique_id', '$last_insert', '$material', '$description', '$uom', '$hsn', '$qty', '$present_date')");
        //}
      }
      
    }
    if($insrt_mterialdtls){
      $msg="Procurement request created successfully";
    }
    else{
      $msgel="Unsuccessfull in creating procurement request...retry again";
    }

    ///*************notification***************///
    $get_mat=mysqli_query($con, "SELECT * FROM prj_material WHERE `id`=$material");
    $ftch_mat=mysqli_fetch_object($get_mat);
    $material_name= $ftch_mat->material_name;

    $get_prj=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project_id);
    $ftch_prj=mysqli_fetch_object($get_prj);
    $prj_name=$ftch_prj->pname;
    
    $frstapprvl ="89";
    $status_type = "Added";
    $notmsg = "Material ". $material_name . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $prj_name;
    sendWfnotification($con,$notmsg,$last_insert,"RESCO Procurement Request",$rescopr_no,"",$frstapprvl,"resco/resco_panel/resco_pr_req.php",$placed_by);

  }
  //////////////update query/////////////////
  if(isset($_POST['unitupdate'])){
    $p_id = $_GET['p_id'];
    $unique_id = $_POST['unique_id'];
    $rescopr_no = $_POST['rescopr_no'];
    $org = mysqli_real_escape_string($con, $_POST['organisation']);
    $project_id =mysqli_real_escape_string($con, $_POST['project']);
    $subprj_id =mysqli_real_escape_string($con, $_POST['sub_project']);
    $message = mysqli_real_escape_string($con, $_POST['msg']);
    $shipping = mysqli_real_escape_string($con,$_POST['shp_loc']);
    $contact_person = mysqli_real_escape_string($con, $_POST['con_person']);
    $office_no = mysqli_real_escape_string($con,$_POST['office_no']);
    $contact_no = mysqli_real_escape_string($con,$_POST['co_per']);
    $placed_by = $_SESSION['ERP_SESS_ID'];
    $present_date = date('Y-m-d');

    $updt_dtls = mysqli_query($con, "UPDATE `resco_pr_req` SET `org`='$org', `project_id`='$project_id', `subprj_id`='$subprj_id', `placed_by`='$placed_by', `message`='$message', `shipping`='$shipping', `contact_person`='$contact_person', `office_no`='$office_no', `contact_no`='$contact_no', `status`='1', `present_date`='$present_date',`approval`='0', `approved_by`='0', `rej_message`='', `update_date`='0000-00-00', `reject_by`='' WHERE `id`=".$p_id); 
    if($updt_dtls){
      $delet_qury = mysqli_query($con, "DELETE FROM `resco_pr_req_details` WHERE `unique_id`='$unique_id'");
      $total = count($_POST['mat_name']);
      for($i=0; $i < $total; $i++){
        $material = $_POST['mat_name'][$i];
        $description = mysqli_real_escape_string($con, $_POST['itemdesc'][$i]);
        $uom =  $_POST['uom'][$i];
        $hsn =  $_POST['hsn'][$i];
        $qty =  mysqli_real_escape_string($con,$_POST['qty'][$i]);
        //if($material !='' && $description!='' && $qty!=''){
          $insrt_mterialdtls = mysqli_query($con, "INSERT INTO `resco_pr_req_details`(`unique_id`, `rel_id`, `material`, `description`, `uom`, `hsn`, `qty`, `insert_date`) VALUES ('$unique_id', '$p_id', '$material', '$description', '$uom', '$hsn', '$qty', '$present_date')");
        //}
      }
    }
    if($insrt_mterialdtls){
      $msg="Procurement request updated successfully";
    }
    else{
      $msgel="Unsuccessfull in updating procurement request...retry again";
    }

    ///*************notification***************///
    $get_mat=mysqli_query($con, "SELECT * FROM prj_material WHERE `id`=$material");
    $ftch_mat=mysqli_fetch_object($get_mat);
    $material_name= $ftch_mat->material_name;

    $get_prj=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project_id);
    $ftch_prj=mysqli_fetch_object($get_prj);
    $prj_name=$ftch_prj->pname;
    
    $frstapprvl ="89";
    $last_insert = $p_id;
    $status_type = "Updated";
    $notmsg = "Material ". $material_name . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $prj_name;
    sendWfnotification($con,$notmsg,$last_insert,"RESCO Procurement Request",$rescopr_no,"",$frstapprvl,"resco/resco_panel/resco_pr_req.php",$placed_by);
  }
  ?>
  <?php
  //////////////////Retrive all data /////////////////
    if(isset($_GET['p_id']))
    {
      $id = $_GET['p_id'];
      $data = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE  id ='$id'");
      $fetch = mysqli_fetch_object($data);
    }
  ?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Procurement Form: Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Calendar -->
    <script type="text/javascript" src="../../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
    <!-- //Calendar -->
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>    
    <!-- // Used For Auto Typing Search--> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">   
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
      //load_material();
    })
    </script>
    <script>
      ////////////////get sub project name/////////////////   
      function load_subprj(){
        var project = $('#project').val();
        //var hiden_id = $('#hiden_id').val();
        //alert(project);
        if(project !=''){
          $.ajax({
            url:'resco_ajax/get_subproject.php',
            //data:{prj_id:project, hiden_id:hiden_id},
            data:{prj_id:project, de:1},
            type:'POST',
            success:function(response){
              //var sd = $.trim(response);
              $('#sub').html(response);
              
            }
          });
        }
        else{
          $('#sub_p').html('');
          $('#orderdtls').html('');
          $("#uom").val('');
          $("#hsn").val('');
          $("#itemdesc").val('');
          $("#qty").val('');
        }
      }
    </script>
    <!-- <script>  
      function load_material(){
        var project = $('#project').val();
        var sub_p = $('#sub_p').val();
        var hiden_id = $('#hiden_id').val();
        // alert(project);
        // alert(sub_p);
        if(sub_p!=''){
          $.ajax({
            url:'resco_ajax/get_subprj_acordingdtls.php',
            data:{project:project, sub_p_id:sub_p, hiden_id:hiden_id},
            type:'GET',
            success:function(response){
              $('#orderdtls').html(response);
            }
          });
        }
        else{
          $('#orderdtls').html('');
          $("#uom").val('');
          $("#hsn").val('');
          $("#itemdesc").val('');
          $("#qty").val('');
        }
      }
    </script> -->
    <script>  
      function load_material(){
        var project = $('#project').val();
        var sub_p = $('#sub_p').val();
        //var hiden_id = $('#hiden_id').val();
        // alert(project);
        // alert(sub_p);
        if(sub_p!=''){
          $.ajax({
            url:'resco_ajax/get_subprj_acordingdtls.php',
            //data:{project:project, sub_p_id:sub_p, hiden_id:hiden_id},
            data:{project:project, sub_p_id:sub_p},
            type:'GET',
            success:function(response){
              $('#orderdtls').html(response);
            }
          });
        }
        else{
          $('#orderdtls').html('');
          $("#uom").val('');
          $("#hsn").val('');
          $("#itemdesc").val('');
          $("#qty").val('');
        }
      }
    </script>
    <script>
      $(function(){
        $('#con_person').change(function(){
          var con_person_id = $(this).val();
          //alert(con_person_id);
          if(con_person_id !=''){
            $.ajax({
              url:'resco_ajax/get_contctprsonoffic_num.php',
              data: {con_person_id:con_person_id},
              type:'POST',
              success:function(resp){
                var trm = $.trim(resp);
                $('#office_no').val(trm);
              }
            });
          }else{
            $('#office_no').val('');
          }
        });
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
            <h4 class="page-header">Procurement Form</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->  
          <span style="float:right;">
            <button onClick='javascript:location.href="resco_pr_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
          </span> 
          <span>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B; text-align:center;>".$msg."</i>"; } ?>
            <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
          </span>
          <br><br>
        </div>
        <form name="form" method="post" class="forms-sample" >
          <?php if(isset($_GET['p_id'])){ ?>
            <input type="hidden" name="hiden_id" id="hiden_id" value="<?php if(isset($_GET['p_id'])){ echo $_GET['p_id'];} ?>">
            <input type="hidden" name="rescopr_no" value="<?php echo $fetch->rescopr_no; ?>">
          <?php }?>
          <div class="col-lg-12">
            <div class="col-lg-4">
              <div class="form-group">
                <?php 
                // $f = 12;
                // $frstapprvr =" ".$f.", 89";
                // echo $frstapprvr;
                ?>
                <label for="orgnisation">Organisation</label>
                <select name="organisation" id="organisation" class="form-control org">
                  <option value=''>--SELECT ORGANISATION--</option>
                  <?php
                    $getorg = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status`='1'");
                    if(mysqli_num_rows($getorg) > 0){
                      while($ftchorg_name = mysqli_fetch_object($getorg))
                      {
                        if(isset($_GET['p_id'])){
                        ?>
                        <option value="<?php echo $ftchorg_name->id ; ?>" <?php if($fetch->org == $ftchorg_name->id){ echo "selected";}?> ><?php echo $ftchorg_name->organisation; ?></option>
                        <?php
                        }
                        else{
                          echo '<option value="'. $ftchorg_name->id . '">'.$ftchorg_name->organisation.'</option>';
                        }
                        
                      }
                    }
                    else{
                      echo "<option value=''>Data Not Available</option>";
                    }
                  ?>  
                </select> 
              </div>
              <div class="col-md-12" id="errororg" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>  
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="project">Project</label>
                <select name="project" id="project" class="form-control project" onchange="load_subprj();">
                  <!-- <option value=''>--SELECT PROJECT--</option> -->
                  <?php
                    $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='RESCO'");
                    $selected = "selected";
                    if(mysqli_num_rows($getprj) > 0)
                    {
                      echo "<option value=''>--SELECT PROJECT--</option>";
                      while($ftchprj = mysqli_fetch_object($getprj))
                      {
                        if(isset($_GET['p_id'])){ ?>
                          <option value="<?php echo $ftchprj->id;?>" <?php if($fetch->project_id == $ftchprj->id) { echo $selected; }?> > <?php echo $ftchprj->pname;?></option>
                        <?php
                        }
                        else{
                          echo '<option value="'. $ftchprj->id . '">'.$ftchprj->pname.'</option>';
                        }
                      }
                    }
                  ?>
                </select> 
              </div>
              <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="prjmsg"></strong> 
              </div>
            </div>
            <div class="col-lg-3">  
              <div class="form-group" id="sub" onchange="load_material();"> 
                <label for="sub_project">Sub Project</label>
                <select name="sub_project" id="sub_p" class="form-control sub_project">
                  <?php 
                  $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$fetch->project_id' AND `status`='1'");
                  //echo "SELECT * FROM `prj_subproject` WHERE `pid` = '$fetch->project_id' AND `status`='1'"; 
                  echo "<option value=''>--Select-Sub-Project--</option>";
                  if(mysqli_num_rows($sub_project) > 0){
                    
                    while($sub_project_name = mysqli_fetch_object($sub_project))
                    {
                      if(isset($_GET['p_id'])){ 
                      ?>
                      <option value="<?php echo $sub_project_name->id; ?>" <?php if($sub_project_name->id == $fetch->subprj_id){ echo "selected";} ?> > <?php echo $sub_project_name->spname; ?></option> 
                       <?php 
                      }
                      else{
                        if($sub_project_name->pid!=0){
                          echo "<option value='".$sub_project_name->id."'>".$sub_project_name->spname."</option>";
                        }
                      }
                    }
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-12" id="errorsubp" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="subpmsg"></strong>  
              </div>
            </div>
          </div>
          <!-- tabe start here -->

          <div id="orderdtls">
            <div class="col-md-12" id="errortbl" style="display:none;" align="center">
              <strong style="color:red;font-size: 14px;" id="tblmsg"></strong>
            </div>
          </div>
            
          
          <!--//// table div close----->
          <div class="col-lg-12">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="message">Message</label>
                <textarea name="msg" id="mesg" class="form-control" rows="2" ><?php if(isset($_GET['p_id'])){ echo $fetch->message;}?></textarea>
              </div>
              <div class="col-md-12" id="errormsg" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="msgmsg"></strong>  
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="shp_loc">Shipping Location</label>
                <textarea name="shp_loc" id="shp_loc" class="form-control" rows="2" ><?php if(isset($_GET['p_id'])){ echo $fetch->shipping;}?></textarea>
              </div>
              <div class="col-md-12" id="errorshploc" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="shplocmsg"></strong>  
              </div> 
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4">
              <div class="form-group">
                <label for="con_person">Contact Person</label>
                <select name="con_person" id="con_person" class="form-control con_person" required>
                  <?php
                  if(isset($_GET['p_id']))
                  {
                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id` = '$fetch->contact_person' order by `fullname` ASC";
                    $efq=mysqli_query($con,$eq); 
                    $select = "selected";
                    while ($egq = mysqli_fetch_object($efq))
                    { 
                    echo '<option value="'. $egq->id . '" '.$select.'>' . $egq->fullname .'('.$egq->designation.')</option>';
                    }
                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                    $efq=mysqli_query($con,$eq); 

                    while ($egq = mysqli_fetch_object($efq))
                    { 
                    echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                    }
                  }else{ ?>
                    <option value=''>Type to Select Name</option>
                    <?php
                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                    $efq=mysqli_query($con,$eq); 

                    while ($egq = mysqli_fetch_object($efq))
                    { 
                    echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                    }
                  }
                  ?>
                </select>  
              </div>
              <div class="col-md-12" id="errorconpersn" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="conpersncmsg"></strong> 
              </div>
            </div>
            <div class="col-lg-4" <?php if(!isset($_GET['p_id'])){ echo "style='display:none;'";} ?> id="office_noshow">
              <div class="form-group">
                <label for="con_per">Mobile Numbers</label>
                <input type="text" name="office_no" id="office_no" class="form-control" onkeypress="return isNumber(event)" value="<?php if(isset($_GET['p_id'])){ echo $fetch->office_no;}?>" readonly>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="con_per">Alternate Mobile Numbers</label>
                <input type="text" name="co_per" id="co_per" class="form-control" onkeypress="return isNumber(event)" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->contact_no;}?>" maxlength="10">
              </div>
              <div class="col-md-12" id="erroraltno" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="altnocmsg"></strong>  
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <input type="submit" name="<?php if(isset($_GET['p_id'])){echo "unitupdate";}else{ echo "unitsbmt";} ?>" id="unitsbmt" value="<?php if(isset($_GET['p_id'])){echo "UPDATE";}else{ echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >    
          </div>
        </form>
        <p style="padding-top:20px;">&nbsp;</p>
      <!-- //Body Ends Here -->      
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
  <!-- <script>
    $('#reset').click({
      $('.form').load();
    });
  </script> -->
</html>
    <script type="text/javascript">
      function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
      }
    </script>

    <script>
      $(document).ready(function(){

        $("#unitsbmt").click(function(){
          var org = $("#organisation").val();
          var project = $("#project").val();
          var sub_project = $("#sub_p").val();
          //var mat_name = $("#mat_name").val();
          var msg = $("#mesg").val();
          var shp_loc = $("#shp_loc").val();
          var contact_person = $("#con_person").val();
          var con_per = $("#co_per").val();
          var ismat_nameempty = 0;
          var isitemdescempty = 0;
          var isqtyempty = 0;
          if( org ==''){
            $("#orgmsg").html("! Please Select The Organisation");
            $("#errororg").show().delay(6000).fadeOut();
            $('#organisation').css("border","2px solid red");
            //alert("Select Organisation");
            $('#organisation').focus();
            return false;
          }
          if( project ==''){
            $('#organisation').css("border","1px solid #D3D3D3");
            $("#prjmsg").html("! Please Select The Project");
            $("#errorprj").show().delay(6000).fadeOut();
            $('#project').css("border","2px solid #ec1313");
            $('#project').focus();
            return false;
          }
          if( sub_project ==''){
            $('#organisation,#project').css("border","1px solid #D3D3D3");
            $("#subpmsg").html("! Please Select The Sub Project");
            $("#errorsubp").show().delay(6000).fadeOut();
            $('#sub_p').css("border","2px solid #ec1313");
            $('#sub_p').focus();
            return false;
          }
          // if( mat_name ==''){
          //   $('#organisation,#project,#sub_p').css("border","1px solid #D3D3D3");
          //   $("#tblmsg").html("! Please Select The Materials");
          //   $("#errortbl").show().delay(6000).fadeOut();
          //   $('#mat_name1').css("border","2px solid #ec1313");
          //   //alert("! Please Select The Materials");
          //   $('#mat_name1').focus();
          //   return false;
          // }
          
          ///////////////////append field validation/////////////////////// mat_name itemdesc  uom  hsn qty
            $(".material").each(function (item) {
            //$(".mat_name").each(function (item) {  
            var itemdesc=$(this).parent().parent().find('.itemdesc').val();
            var qty=$(this).parent().parent().find('.qty').val();
            var mat_name=$(this).parent().parent().find('.mat_name').val();
            //var mat_name = $(this).val();
            //alert(mat_name);
            if(sub_project!='' && mat_name==''){
              $("#tblmsg").html("! Please Select The Materials");
              $("#errortbl").show().delay(6000).fadeOut();
              // $('#prjnm').focus();
              $(this).parent().parent().find('.mat_name').focus();
              ismat_nameempty=Number(ismat_nameempty+1);
              return false;
            }
            else if(sub_project!='' && itemdesc==''){
              $("#tblmsg").html("! Please Provide The Description");
              $("#errortbl").show().delay(6000).fadeOut();
              $(this).parent().parent().find('.itemdesc').focus();
              isitemdescempty=Number(isitemdescempty+1);
              return false;
            }
            else if(sub_project!='' && qty==''){
              $("#tblmsg").html("! Please Provide The QTY");
              $("#errortbl").show().delay(6000).fadeOut();
              // $('#totl_po_amnt').focus();
              $(this).parent().parent().find('.qty').focus();
              isqtyempty=Number(isqtyempty+1);
              return false;
            }
            
          });
          if(ismat_nameempty>0 || isitemdescempty>0 || isqtyempty>0){
                return false;
          }
          /////////////////////////////////////////
          if( msg ==''){
            $('#organisation,#project,#sub_p').css("border","1px solid #D3D3D3");
            $("#msgmsg").html("! Please Provide The Message");
            $("#errormsg").show().delay(6000).fadeOut();
            $('#msg').css("border","2px solid #ec1313");
            //alert("Provide Message.");
            $('#msg').focus();
            return false;
          }
          if(shp_loc ==''){
            $('#organisation,#project,#sub_p,#msg').css("border","1px solid #D3D3D3");
            $("#shplocmsg").html("! Please Provide The Shipping Location");
            $("#errorshploc").show().delay(6000).fadeOut();
            $('#shp_loc').css("border","2px solid #ec1313");
            $('#shp_loc').focus();
            return false;
          }
          if(contact_person == ''){
            $('#organisation,#project,#sub_p,#msg,#shp_loc').css("border","1px solid #D3D3D3");
            $("#conpersncmsg").html("! Please Provide The Name Of Contact Person");
            $("#errorconpersn").show().delay(6000).fadeOut();
            $('#con_person').css("border","2px solid #ec1313");
            $('#con_person').focus();
            return false;
          }
          if(con_per ==''){
            $('#organisation,#project,#sub_p,#msg,#shp_loc,#con_person').css("border","1px solid #D3D3D3");
            $("#altnocmsg").html("! Please Provide The Name Of Contact Person");
            $("#erroraltno").show().delay(6000).fadeOut();
            $('#co_per').css("border","2px solid #ec1313");
            //alert("Please Provide Alternate Mobile Numbers");
            $('#co_per').focus();
            return false;
          }
          if(con_per.length!=10){
            $('#organisation,#project,#sub_p,#msg,#shp_loc,#con_person').css("border","1px solid #D3D3D3");
            $("#altnocmsg").html("! Please Provide Correct Alternate Mobile Numbers");
            $("#erroraltno").show().delay(6000).fadeOut();
            $('#co_per').css("border","2px solid #ec1313");
            //alert("Please Provide Correct Alternate Mobile Numbers");
            $('#co_per').focus();
            return false;
          }
          else{
            return true;
          }
        });
      });
    </script>
    <!-- <script type="text/javascript">
      $(document).ready(function(){
        $("#reset").on("click", function () {
          window.location.href = "aset_pr_form.php";
        });
      }); 
    </script> -->
    <script>
      $(function () {
        $("#con_person").change(function () {
          if ($(this).val() !== "") {
              $("#office_noshow").show();
          } else {
              $("#office_noshow").hide();
          }
        });
      });
    </script>
    <script>
      $(function() {    
        $("#organisation").chosen();
        $("#project").chosen();
        $("#con_person").chosen();
        $("#sub_p").chosen();
        // $("#mat_name").chosen();
      });
    </script>
    <?php 
    //**********edit part of append************//
    if(isset($_GET['p_id'])){ ?>

    <script type="text/javascript">
    $(document).ready(function () {
        loadmypage();
      });
    function loadmypage()
    {
      var project = $('#project').val();
      var sub_p = $('#sub_p').val();
      var hiden_id = $('#hiden_id').val();
        if(project!='' && sub_p!='' && hiden_id!=''){
         $('#orderdtls').load('resco_ajax/get_subprj_acordingdtls.php?project='+project+'&sub_pedit='+sub_p+'&hiden_id='+hiden_id).fadeIn('fast');
        }else{
         $('#orderdtls').load('resco_ajax/get_subprj_acordingdtls.php?project='+project+'&sub_p='+sub_p).fadeOut('fast');
        }
    }
    </script>
    <?php } ?>
    <!-- <script>
      // Form Validation
      ///////////////////////////////////////////////////////////////
      $(document).ready(function()
      { 
        $("#unitsbmt").click(function()
        {
          var wrapper = $(".tot_fields_wrap"); //Fields wrapper
          var q = wrapper.length;
          //alert(q);
          var myarray = [];
          for(var i=0; i<q; i++)
          {
            var k =i+1;
             alert(k);
            var a = $('.mat_name' +k).val();
            //var a = $('#mat_name option:selected' +k).val();
            //alert(a);
            var test = a;
            myarray[i] = test;
            //alert(myarray[i]);
          }
          for (i = 0; i < q; i++) {
            var k =i+1;
            var flag = false;
            for (j = 0; j < q; j++) {
              var x =j+1;
              if (i == j || myarray[i] == "" || myarray[j] == "")
              continue;
              if (myarray[i] == myarray[j]) {
                flag = true;
                $(".mat_name"+k).css("border","2px solid #ebd834");
                alert("Duplicate Record Entry");
                return true;
               // return false;
              } 
              if (flag == false)
              $(".mat_name"+k).css("border","");
            }
          }
        });
      });
      //////////////////////////////////////////////////////////////
    </script> -->
   <!-- <script>
    count4 = 1;
    function appendCertification(){
        var certification = $('#certification').val(); 
        var skillSector = $('#skillSector').val();
        var issueDate = $('#issueDate').val();
        var expirDdate = $('#expiryDate').val();

        if(cerfication == "" || skillSector == "" || issueDate == "" || expiryDate == "") {
             alert("please fill minimum 1 row");
             return false;
         }
         for (var i = 0, row; row = document.getElementById("#certificationTable").rows[i]; i++) {
            var fields = new Array();
            for (var j = 0, col; col = row.cells[j]; j++) {
                fields[j] = col.innerHTML;
            }
            if(certification == fields[0] && skillSector == fields[1] && issuedate == fields[2] && expireddate == fields[3]) {
                alert("Duplicate row");
                return false;
                }
         }
        var field = "<tr><td>"+certification+"</td><td>"+skillSector+"</td><td>"+issueDate+"</td><td>"+expiryDate+"</td><input type='hidden' name='certificationVal[]' value='"+certification+"'><input type='hidden' name='sectorSkillVal[]' value='"+sectorSkill+"'><input type='hidden' name='issueDateVal[]' value='"+issueDate+"'><input type='hidden' name='expiryDateVal[]' value='"+expiryDate+"'></tr>";
        $("#certificationTable tbody").append(field);
        count++;
    };

    function clearform(){
        $("#certificationTable tbody").html("");
    };
  </script>
 -->


