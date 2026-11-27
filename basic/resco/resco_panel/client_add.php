<?php
  require_once('../../auth.php');
  require_once('../../config.php');

  include_once('../../workflownotif.php');  // Workflow Notification 
  include('../../approvalmatrixfunction.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: client_add.php <self page name>
# About Page: This page is used for add clients.
        
# Creation By: puja verma 
# Creation Date:  22-3-23

# Modification By: 
# Modification Date:

# Linked Page(s): 
# Database Table: resco_add_client.sql

-->
<?php 
  $menuid =  $_REQUEST['menu_id']; ///menu id

  
  //echo $employeeid = getfirstapprover($con,$menuid); exit();

  if(isset($_POST['clintsbmt']))  /// add query
  {
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $client_id = mysqli_real_escape_string($con, $_POST['client_id']);

    date_default_timezone_set('Asia/Kolkata'); 
    $creation_on = date("Y-m-d H:i:s"); // time in India

    $created_by=$_SESSION['ERP_SESS_ID'];

    $insrt = mysqli_query($con,"INSERT INTO `resco_add_client`(`prj_id`, `subprj_id`, `client_id`, `created_by`, `creation_on`,`currentapprovalstage`) VALUES ('$prj_id', '$subprj_id', '$client_id', '$created_by', '$creation_on','0')");
    $last_insrt_id = mysqli_insert_id($con);

    if( $insrt )
    {
      $msg="Client Details Added Is Successfully";

      ///*******notification add*********///
      $get_clint = mysqli_query($con,"SELECT companynm FROM `fin_customers` where `id`='".$client_id."' "); ///client  name
      $ftch_clintnm = mysqli_fetch_object($get_clint);
      $clint_nm = $ftch_clintnm->companynm;

      $get_prj =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$prj_id); // prroject name
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;

      $get_sub_prj = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id` = '".$subprj_id."' "); //sub project name
      $ftch_sub_prj=mysqli_fetch_object($get_sub_prj);
      $sub_prjnm=$ftch_sub_prj->spname;
      

      $employeeid = getfirstapprover($con,$menuid);
      $status_type = "Added";
      $last_id = $last_insrt_id;
      $page_url = "resco/resco_panel/clientlist.php";
      $notmsg = "Client Name". $clint_nm . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name. " AND Sub Project " .$sub_prjnm;
      sendWfnotification($con,$notmsg,$last_id,"Client Details",'','',$employeeid,$page_url,$created_by);
      /*notification */

      /*$apprv_id ="615";
      $status_type = "Added";
      $last_id = $last_vndr_req_id;
      $page_url = "resco/resco_panel/clientlist.php";
      $notmsg = "Client Name". $clint_nm . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name. " AND Sub Project " .$sub_prjnm;
      sendWfnotification($con,$notmsg,$last_id,"Client Details","","",$apprv_id,$page_url,$created_by);*/
      
     ?>
     <?php
    }
    else {
      $msgel="Unsuccessfull in Client Details Adding...Retry Again";
    }
    
  }

  if(isset($_POST['clintupdate']))  /// update query
  {
    $id = $_GET['id'];
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $client_id = mysqli_real_escape_string($con, $_POST['client_id']);

    date_default_timezone_set('Asia/Kolkata'); 
    $creation_on = date("Y-m-d H:i:s"); // time in India

    $created_by=$_SESSION['ERP_SESS_ID'];

    //menu details
    $get_menudtls = mysqli_query($con,"SELECT * FROM module_approval_matrix  WHERE menu_id ='".$menuid."' "); 
    $ftch_menudtls = mysqli_fetch_object($get_menudtls);
    $parentmatrixid = $ftch_menudtls->id;
    
    ////approval total stages
    $get_totlstg = mysqli_query($con,"SELECT * FROM module_approval_matrix_details  WHERE parent_id ='$parentmatrixid'");
    $totalapprovalstage = mysqli_num_rows($get_totlstg);

    $update = mysqli_query($con, "UPDATE `resco_add_client` SET `prj_id`='$prj_id', `subprj_id`='$subprj_id', `client_id`='$client_id', `created_by`='$created_by', `creation_on`='$creation_on', `status`='1', `apval_status`='0', `aproval_by`='0',`currentapprovalstage`='0' WHERE `id`='$id' ");
    //$last_id = mysqli_insert_id($con);

    if( $update )
    {
      $msg="Client Details Updated Is Successfully";

      ///*******notification update*********///
      $get_clint = mysqli_query($con,"SELECT companynm FROM `fin_customers` where `id`='".$client_id."' "); ///client  name
      $ftch_clintnm = mysqli_fetch_object($get_clint);
      $clint_nm = $ftch_clintnm->companynm;

      $get_prj =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$prj_id); // prroject name
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;

      $get_sub_prj = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id` = '".$subprj_id."' "); //sub project name
      $ftch_sub_prj=mysqli_fetch_object($get_sub_prj);
      $sub_prjnm=$ftch_sub_prj->spname;
      
      $employeeid = getfirstapprover($con,$menuid);
      $status_type = "Updated";
      $last_id = $id;
      $page_url = "resco/resco_panel/clientlist.php";
      $notmsg = "Client Name". $clint_nm . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name. " AND Sub Project " .$sub_prjnm;
      sendWfnotification($con,$notmsg,$last_id,"Client Details",'','',$employeeid,$page_url,$created_by);

      /*$apprv_id ="615";
      $status_type = "Updated";
      $last_id = $id;
      $page_url = "resco/resco_panel/clientlist.php";
      $notmsg = "Client Name". $clint_nm . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name. " AND Sub Project " .$sub_prjnm;
      sendWfnotification($con,$notmsg,$last_id,"Client Details","","",$apprv_id,$page_url,$created_by);*/
      
     ?>
     <?php
    }
    else {
      $msgel="Unsuccessfull in Client Details Updating...Retry Again";
    }
    
  }
  ?>
  <?php
  if(isset($_GET['id'])) /// retrive data 
  {
    $id = $_GET['id'];
    $get_data = mysqli_query($con,"SELECT * FROM resco_add_client WHERE `id` = '$id'");
    $fetch = mysqli_fetch_object($get_data);
  }
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     
      <title><?php if(isset($_GET['id'])){ echo "Update Client" ; }else { echo "Add Client"; } ?> : Suryam Group</title>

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
      <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/> 
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">    -->
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"> 
      <!-- // Used For Auto Typing Search-->    
  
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
      <script type="text/javascript">
        $(document).ready(function () {
          $('#c_date').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
          });
        });
      </script>
      <script>
        ////////////////get sub project name/////////////////   
        function load_subprj(){
          var prj_id = $('#prj_id').val();
          // var taken = "<?php// if(isset($msg)) { echo $msg;} ?>";
          // alert(taken);
          if(prj_id !=''){
            $.ajax({
              url:'resco_ajax/clients_ajax/get_subproject.php',
              data:{prj_id:prj_id},
              type:'POST',
              success:function(response){
                var sd = $.trim(response);
                $('#subprj_id').html(sd);
                
              }
            });
          }
          else{
            $('#subprj_id').html(' ');
          }
        }
        // ////////////////get cliets details/////////////////   
        // function load_clintdtls(){
        //   var prj_id = $('#prj_id').val();
        //   // var taken = "<?php// if(isset($msg)) { echo $msg;} ?>";
        //   // alert(taken);
        //   if(prj_id !=''){
        //     $.ajax({
        //       url:'resco_ajax/clients_ajax/get_subproject.php',
        //       data:{prj_id:prj_id},
        //       type:'POST',
        //       success:function(response){
        //         var sd = $.trim(response);
        //         $('#subprj_id').html(sd);
                
        //       }
        //     });
        //   }
        //   else{
        //     $('#subprj_id').html(' ');
        //   }
        // }
      </script>

      <script>
        $(function() {
          $('#prj_id,#subprj_id,#client_id').select2({
            sortField: 'text'
          });
        });
      </script>
      <script>
        $("form").on("submit", function (e) {
            e.preventDefault();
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
              <h4 class="page-header" style="font-weight: bolder; color: #752c2c; text-align: center;">
                <?php if(isset($_GET['id'])){ echo "Update Client" ; }else { echo "Add Client"; } ?>
              </h4>
              <span>
                <button onClick='javascript:location.href="clientlist.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
              <?php 
              if(isset($msg)) { 
                echo "<b style=color:#33D15B;>".$msg."</b>";
              } ?>
              <?php if(isset($msgel)) { echo "<b style=color:#D71313;>".$msgel."</b>"; } ?>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <form name="form" method="post" class="forms-sample" enctype='multipart/form-data' >
              <fieldset>
                <legend><h5><b style="color: #752c2c;">Details: </b></h5>
                  <span style="font-size: 11px; font-weight: bolder; color: #b33c3c;">** Kindly don't refresh the page while entering Client Details.</span>
                </legend>
                <div class="col-lg-12">
                  <div class="col-lg-4">  
                    <div class="form-group"> 
                      <label for="prj_id">Project</label>
                      <select name="prj_id" id="prj_id" class="form-control state" onchange="load_subprj();">
                        <?php
                        $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='RESCO'");
                        $selected = "selected";
                        if(mysqli_num_rows($getprj) > 0)
                        {
                          echo "<option value=''>--SELECT PROJECT--</option>";
                          while($ftchprj = mysqli_fetch_object($getprj))
                          {
                            if(isset($_GET['id'])){ ?>
                              <option value="<?php echo $ftchprj->id;?>" <?php if($ftchprj->id==$fetch->prj_id ) { echo "selected"; }?> > <?php echo $ftchprj->pname;?></option>
                            <?php
                            }
                            else{
                              echo '<option value="'. $ftchprj->id . '">'.$ftchprj->pname.'</option>';
                            }
                            
                          }
                        }
                        else{
                          echo "<option value=''>Data Not Available</option>";
                        }
                        ?>
                      </select> 
                    </div>
                    <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="prjmsg"></strong> 
                    </div>
                  </div>
                  <div class="col-lg-4">  
                    <div class="form-group" id="sub"> 
                      <label for="subprj_id">Sub Project</label>
                      <select name="subprj_id" id="subprj_id" class="form-control">  
                        <?php 
                        $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$fetch->prj_id' AND `status`='1' AND `id` NOT IN (SELECT `subprj_id` FROM `resco_add_client` WHERE `apval_status` !='6' AND `id` !='$fetch->id' ) ORDER BY spname ASC");
                        echo "<option value=''>--Select-Sub-Project--</option>";
                        if(mysqli_num_rows($sub_project) > 0){
                          
                          while($sub_project_name = mysqli_fetch_object($sub_project))
                          {
                            if(isset($_GET['id'])){ 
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
                  <div class="col-lg-4">  
                    <div class="form-group"> 
                      <label for="client_id">Client</label>
                      <select name="client_id" id="client_id" class="form-control">
                        <?php
                        $getclint = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1'");
                        $selected = "selected";
                        if(mysqli_num_rows($getclint) > 0)
                        {
                          echo "<option value=''>--SELECT CLIENT--</option>";
                          while($ftchclint = mysqli_fetch_object($getclint))
                          {
                            if(isset($_GET['id'])){ ?>
                              <option value="<?php echo $ftchclint->id;?>" <?php if($ftchclint->id==$fetch->client_id ) { echo "selected"; }?> > <?php echo $ftchclint->companynm;?></option>
                            <?php
                            }
                            else{
                              echo '<option value="'. $ftchclint->id . '">'.$ftchclint->companynm.'</option>';
                            }
                            
                          }
                        }
                        else{
                          echo "<option value=''>Data Not Available</option>";
                        }
                        ?>
                      </select> 
                    </div>
                    <div class="col-md-12" id="errorclint" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="clintmsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12" id="clint_details">
                </div>
              </fieldset>
              <div class="col-lg-12">
                <input type="submit" name="<?= isset($_GET['id']) ? "clintupdate" : "clintsbmt"; ?>"  id="clintsbmt" value="<?= isset($_GET['id']) ? "UPDATE" : "SUBMIT"; ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                <input type="button" onclick="window.location.reload();" value="RESET" class="btn btn-info" style="float: right; margin-right: 20px;">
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
    <script type="text/javascript">
      $(document).ready(function(){
        $("#clintsbmt").click(function(){
          var project = $("#prj_id").val();
          var sub_project = $("#subprj_id").val();
          var client_id = $("#client_id").val(); 

          if( project ==''){
            $("#prjmsg").html("! Please Select The Project");
            $("#errorprj").show().delay(6000).fadeOut();
            $('#prj_id').css("border","2px solid #ec1313");
            $('#prj_id').focus();
            return false;
          }
          if( sub_project ==''){
            $('#prj_id').css("border","1px solid #D3D3D3");
            $("#subpmsg").html("! Please Select The Sub Project");
            $("#errorsubp").show().delay(6000).fadeOut();
            $('#subprj_id').css("border","2px solid #ec1313");
            $('#subprj_id').focus();
            return false;
          }
          if( client_id ==''){
            $('#prj_id,#subprj_id').css("border","1px solid #D3D3D3");
            $("#clintmsg").html("! Please Select The Client");
            $("#errorclint").show().delay(6000).fadeOut();
            $('#client_id').css("border","2px solid #ec1313");
            $('#client_id').focus(); 
            return false;
          }
          
          else {
              return true;
          }
        });
      });
    </script>
  </html>
  