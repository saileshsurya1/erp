<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
    <?php
    if(isset($_POST['unitsbmt']))
    {
    $project = $_POST['project'];
    $subproject = $_POST['sub_project'];
    $client = $_POST['client'];
   $date = date('Y-m-d H:i:s');
    $empid = $_SESSION['ERP_SESS_ID'];

    $insert = mysqli_query($con,"INSERT INTO `main_client_add` (`project_id`,`subprj_id`,`client_id`,`created_on`,`create_by`) VALUES ('$project', '$subproject','$client','$date','$empid')");
        $last_id = mysqli_insert_id($con);

       if($insert){
      $msg="CMC Client Added Successfully";
           echo "<script>window.location.href = 'addclient.php?msg=$msg';</script>";

  }
  else {
       $insert="Denied CMC Client...retry again";
}
$fetch1 = mysqli_query($con,"SELECT prmcontnm FROM `fin_customers` where `id`=".$client);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->prmcontnm;
          $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$project);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;

   $frstapprvr ="544,615";
   $status_type = "Added";
   $notmsg = "Client ". $res . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $prj_name;
     sendWfnotification($con,$notmsg,$last_id,"CMC Client",$client,"",$frstapprvr,"maintenance/cmc_panel/client.php",$empid);
   }
    if(isset($_POST['unitupdate']))
    {
        $id = $_GET['id'];
    $project = $_POST['project'];
    $subproject = $_POST['sub_project'];
    $client = $_POST['client'];
    $date = date('Y-m-d H:i:s');
    $empid = $_SESSION['ERP_SESS_ID'];
    $prj_details_update = mysqli_query($con,"UPDATE `main_client_add` SET `project_id`= '$project', `subprj_id`= '$subproject',`client_id`='$client',`status`='1',`created_on`='$date', `create_by`= '$empid' WHERE `id` = '$id'");
if($prj_details_update ){
    mysqli_query($con,"UPDATE main_client_add  SET first_stage_approve='0',second_stage_approve='0' WHERE id='$id'");
      $msg="CMC Client Updated successfully";
           echo "<script>window.location.href = 'addclient.php?msg=$msg';</script>";
  }
  else {
       $msgel="Unsuccessfull in Client adding...retry again";

}                       
    }
    ?>
    <?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `main_client_add` where `id`=".$id);
        $get_res = mysqli_fetch_object($fetch);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC Client Assignment : Suryam Group</title>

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
<!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">
   $(document).ready(function(){
    $("#project").change(function(){
      var project = $("#project").val();
      if(project != '')
      {
         $.ajax({
                  url:"cmc_client_subproject.php",
                  data:{s_id:project},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                  $("#sub").html(sd);
                  
                 
      
       }

                });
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Client Details :"; } else { echo "Add Client Details :" ;} ?></h4>
                       <span><button onClick='javascript:location.href="client.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
             <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
          <div class="row">
           
           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <div class="col-lg-12">
                      <div class="col-lg-4">        

                    <div class="form-group"> 

                    <label for="project">Project:</label>
 
                <select name="project" class="form-control" id="project"  > 

                                    <option value="">--Select Project--</option>
<?php
    if(isset($_GET['id']))
                         {

                          $eq = "SELECT id,pname FROM `prj_project` WHERE `id`='$get_res->project_id' AND `ptype`='EPC' ";
                        
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->pname.'</option>';
                          }
                          $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                            $efq=mysqli_query($con,$eq); 
                          
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '">'.$egq->pname.'</option>';
                          }
                         }  
                         else{
                                            
                        $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                        $efq=mysqli_query($con,$eq); 

                        while ($egq = mysqli_fetch_object($efq))
                            {
                              $select='';
                            if($egq->id==$ftch_dtl->sub_type){
                              $select='selected';
                            } 
                          echo '<option value="'. $egq->id . '"'.$select.'>'.$egq->pname.'</option>';
                            }
                          }
                      ?>
                </select>
                      <script type="text/javascript">
  $(document).ready(function () {
      $('#project').selectize({
          sortField: 'text'
      });
  });
</script>
                            </div>

                        </div>
                           <div class="col-lg-4">  
                                <div class="form-group" id="sub"> 
                                        <label for="sub_project">Sub Project</label>
                                        <select name="sub_project" id="sub_p" class="form-control" required>
                                            
                                         <option>--Select-Sub-Project--</option> 
                                          <?php
                      if(isset($_GET['id']))
                      {
                         $eq = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$get_res->subprj_id'";
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->spname.'</option>';
                          }
                      }
                      ?>   
                                        </select> 
                          <script type="text/javascript">
                            $(document).ready(function () {
                                $('#sub_p').selectize({
                                    sortField: 'text'
                                });
                            });
                          </script>
                                        
                          </div>

                    </div> 
                    <div class="col-lg-4">  
                                <div class="form-group" id="assign"> 
                                        <label for="client">Client</label>
                                        <select name="client" id="client" class="form-control" required>
                                            
                                        <option value="">--Select Client--</option>
                                        <?php
if(isset($_GET['id']))
                         {

                          $eq = "SELECT id,prmcontnm FROM `fin_customers` where `status`='1' AND `id` = '$get_res->client_id'";
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->prmcontnm.'</option>';
                          }
                          $eq = "SELECT id,prmcontnm FROM `fin_customers` WHERE `status`='1'";
                            $efq=mysqli_query($con,$eq); 
                          
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '">'.$egq->prmcontnm.'</option>';
                          }
                         }else{
                           $eq = "SELECT id,prmcontnm FROM `fin_customers` WHERE `status`='1'";
                            $efq=mysqli_query($con,$eq); 
                          
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '">'.$egq->prmcontnm.'</option>';
                          }
                        }
                  ?>
</select> 
                                        <script type="text/javascript">
                            $(document).ready(function () {
                                $('#client').selectize({
                                    sortField: 'text'
                                });
                            });
                          </script>
                                        
                          </div>

                    </div>
                    </div>
                    <div class="col-lg-12" style="margin-top: 70px;">
        <div class="form-group">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "unitupdate"; } else { echo "unitsbmt" ;} ?>" id="unitsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float: right;">
        </div>     
    </div>  
           </form>
      </div>
    </div>
   <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
      
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
    </body>
      

        </html>

       
