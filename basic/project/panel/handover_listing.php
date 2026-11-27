<?php require_once('../../auth.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title> CMC Handover : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    


<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
           <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
          
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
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
                  url:"cmclistingsub.php",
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
<?php
if(isset($_GET['prj_id']))
{
  ?>

<script type="text/javascript">
  $(document).ready(function(){
   
      var project_m = $("#project").val();
    
      var subproject = $("#sub_project").val();
      
      // console.log(project);
      if(project_m != '')
      {
         $.ajax({
                  url:"handover_cmc.php",
                  data:{s_d:project_m,p_id:subproject},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                  $("#handover_listing").html(sd);
                 
     
       }
                });
      }
     
   

  });
</script>
<?php

}
?>
 
<!-- <script type="text/javascript">
  $(document).ready(function(){
      var project_m = $("#project").val();
      var subproject = $("#sub_project").val();
      
      // console.log(project);
      if(project_m != '')
      {
         $.ajax({
                  url:"handover_cmc.php",
                  data:{s_d:project_m,p_id:subproject},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                  $("#material").html(sd);
                 
     
       }
                });
      
       }
  }); 
</script> -->
<script>
$(document).ready(function(){
  $('#gp').tooltip();
  $('#unit').tooltip();
  $('#cu').tooltip();
  $('#ap').tooltip();
  $('#rp').tooltip();  
  $('#tr_start').tooltip();
  $('#tr_comp').tooltip();  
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
                        <h4 class="page-header">CMC Handover</h4>
                        
                </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                 
                    <!-- <div class="col-lg-12"> -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="cmc_handover.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE</button>
                                </span>
                                    
                              
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                 <div class="col-lg-12">
                                    <!--  <form name="form" method="post" class="forms-sample" enctype='multipart/form-data' > -->
                                       <?php  
                                        if(isset($_GET['prj_id']) && isset($_GET['sub_id']))
                                        {
                                          ?>
                         <div class="col-lg-3">  
                                <div class="form-group"> 
                                        <label for="project">Project</label>
                                        <select name="project" id="project" class="form-control">
                                       <?php
                                          $id = $_GET['prj_id'];
                                          $sub_id = $_GET['sub_id'];
                                           $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND id = '$id'";
                                            $efq=mysqli_query($con,$eq); 
                                           $select='selected';
                                           $egq = mysqli_fetch_object($efq);
                                            echo '<option value="'. $egq->id . '"'.$select.'>'.$egq->pname.'</option>';
                                            ?>
                                             <?php
                                            
                                              $project_list  = "SELECT * FROM `prj_project` WHERE `status`='1'";
                                              $listing_list=mysqli_query($con,$project_list); 

                                              while ($fetch_list = mysqli_fetch_object($listing_list))
                                                  {
                                                    $select='';
                                                  if($fetch_list->id==$fetch_list->sub_type){
                                                    $select='selected';
                                                  } 
                                                echo '<option value="'. $fetch_list->id . '"'.$select.'>'.$fetch_list->pname.'</option>';
                                                  }
                                            ?>
                                        </select> 
                                </div>
                                 <script type="text/javascript">
                      $(document).ready(function () {
                          $('#project,#sub_p').selectize({
                              sortField: 'text'
                          });
                      });
                    </script>
                                
                    </div>
                    <?php
                                        }
                                        else{

                                          ?>

                                <div class="col-lg-3">  
                                <div class="form-group"> 
                                        <label for="project">Project</label>
                                        <select name="project" id="project" class="form-control">
                                            <option>--Select Project Name--</option>
                                            <?php
                                            
                                              $eq = "SELECT * FROM `prj_project` WHERE `status`='1'";
                                              $efq=mysqli_query($con,$eq); 

                                              while ($egq = mysqli_fetch_object($efq))
                                                  {
                                                    $select='';
                                                  if($egq->id==$ftch_dtl->sub_type){
                                                    $select='selected';
                                                  } 
                                                echo '<option value="'. $egq->id . '"'.$select.'>'.$egq->pname.'</option>';
                                                  }
                                            ?>
                                        </select> 
                                </div>
                                 <script type="text/javascript">
                      $(document).ready(function () {
                          $('#project,#sub_p').selectize({
                              sortField: 'text'
                          });
                      });
                    </script>
                    </div>
                  
<?php
                          }
                      ?>
                        <?php  
                                        if(isset($_GET['prj_id']) && isset($_GET['sub_id']))
                                        {
                                          ?>
                                            <div class="col-lg-3">  
                                <div class="form-group" id="sub"> 
                                        <label for="sub_project">Sub Project</label>
                                        <select name="sub_project" id="sub_project" class="form-control" >
                                          <?php
                                          $id = $_GET['prj_id'];
                                          $sub_id = $_GET['sub_id'];
                                         $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$id'AND status='1'");
                                           $sub_project_name = mysqli_fetch_object($sub_project);
                                           $select='selected';
                                          
                                            echo '<option value="'. $sub_project_name->id . '"'.$select.'>'.$sub_project_name->spname.'</option>';
                                         ?>
                                      </select>
                                    </div>
                                  </div>
                                  <?php
                                        }else{


                                        ?>
                        <div class="col-lg-3">  
                                <div class="form-group" id="sub"> 
                                        <label for="sub_project">Sub Project</label>
                                        <select name="sub_project" id="sub_p" class="form-control">
                                            
                                         <option>--Select-Sub-Project--</option>   
                                        </select> 
                                       <!--  <script type="text/javascript">
                            $(document).ready(function () {
                                $('#serch1').selectize({
                                    sortField: 'text'
                                });
                            });
                          </script> -->
                                        
                          </div>

                    </div>
                    <?php
                  }
                    ?>
                               
                        
                       
                         
                             
                                <!-- /.table-responsive -->
                            </div>
                            <div class="col-lg-12">
                             <div id="handover_listing"></div>
                           </div>
<!--                         </form>
 -->                            <!-- /.panel-body -->
                       
                       
                      </div>
                  <!--    </div> -->
                        <!-- /.panel -->
                    </div>                          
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
</html>
