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
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                 
                    <!-- <div class="col-lg-12"> -->
                        <div class="panel panel-default">
                           <div class="row">
                    
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                      <div class="col-lg-4 col-md-0 col-sm-0 col-xs-0"></div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center"> CMC HANDOVER REQUEST</h5>
                            <marquee><p class="mb-0 text-danger"> CMC HANDOVER REQUEST</p></marquee>
                        </div>
                        <br>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                               <a href="handover_listing.php"><i class="fa-duotone fa-square-left fa-2xl" style="font-weight: bold; float: right;"></i></a>
                            </div>
                        </div>
                     </div>
                   </div>
               </div>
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
                                        <label for="project">PROJECT:</label>
                                       <?php
                                          $id = $_GET['prj_id'];
                                          $sub_id = $_GET['sub_id'];
                                           $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND id = '$id'";
                                            $efq=mysqli_query($con,$eq); 
                                           $egq = mysqli_fetch_object($efq);
                                            echo $egq->pname;
                                                  }
                                            ?>
                                      </div>
                                
                    </div>
                  
                        <?php  
                                        if(isset($_GET['prj_id']) && isset($_GET['sub_id']))
                                        {
                                          ?>
                                            <div class="col-lg-3">  
                                <div class="form-group" id="sub"> 
                                        <label for="sub_project">SUBPROJECT:</label>
                                    
                                          <?php
                                          $id = $_GET['prj_id'];
                                          $sub_id = $_GET['sub_id'];
                                            $sub_project1 = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$id' AND `id` = '$sub_id' AND status='1'");
                                            $sub_project_name1=mysqli_fetch_object($sub_project1);
                                            echo $sub_project_name1->spname;
                                         ?>
                                    </div>
                                  </div>
                                  <?php
                                        }
                    ?>
                               
                        
                       
                         
                             
                                <!-- /.table-responsive -->
                            </div>
             <?php
if(isset($_GET['prj_id'])) // Delete query
{
  $id = $_GET['prj_id'];
 $sub_id = $_GET['sub_id'];


 
?>
 <script>
  $(document).ready(function() {
    $('#list_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
</script>



   
<table class="table table-striped" id="list_table">
    <thead> 
         <tr> 
                <th>Slno</th>
                <th> Distict</th>
                <th>Block</th>
                <th id="gp" data-toggle="tooltip" title="Gram Panchayat">GP</th>
                <th>Habitat</th>
               <?php
         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND status='1'");
    //echo "SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND status='1'";
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            $total_handover =  $fetch_handover->sum_accept;
            $total_review = $fetch_handover->sum_review;
         }
         ?>
                
                <th id="unit" data-toggle="tooltip" title="Total Unit">Unit</th> 
                <th id="cu" data-toggle="tooltip" title=" Work Completed">WC</th>
                <th>Raise Unit</th>
                <th>Handover<span class="badge"><?php echo $total_handover ;?></span></th>
                <th>Review<span class="badge"><?php echo $total_review ;?></span></th>
                <th id="ap" data-toggle="tooltip" title="Accept to Pending">Acpt Pending</th>
                <th id="rp" data-toggle="tooltip" title="Pending To Raise">Pending Raise</th>
                <th id="tr_start" data-toggle="tooltip" title="Trial Run Start Time">Tr St</th>
                <th id="tr_comp" data-toggle="tooltip" title="Trial Run comp Time">Tr Comp</th>
                <th>Status</th>
                <th>Operation</th>
                </tr> 
    </thead>
     <tbody>
            <?php
               $result = mysqli_query($con,"SELECT x.*,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$id' AND y.sub_project = '$sub_id' GROUP BY x.habitat ORDER BY x.id ASC "); 
                   $i = 1;
                     while($fetch = mysqli_fetch_object($result))
                    {
             ?>
      <tr>
         <td><?php echo $i;?></td>
          <td><?php 
           $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->dist."'AND status='1'");
            $f_dist_name = mysqli_fetch_object($dist_name);
            echo $f_dist_name->distname;
            ?></td>
            <td><?php 
          $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->block."'AND status='1'");
          $f_block_name = mysqli_fetch_object($block_name);
            echo $f_block_name->blockname;
           ?></td>
           <td> 
            <?php
          $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gp."'AND status='1'");
          $f_gp_name = mysqli_fetch_object($gname);
          echo $f_gp_name->gpname;
          ?>
          </td>
          <td><?php echo $fetch->habitat;?></td>
          <td><?php echo $total_unit = $fetch->unit_no;?></td>
          <td><?php echo $fetch->complet_unit;?></td>
          <td>
        <?php 
         $comp = mysqli_query($con, "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '$fetch->habitat' AND p_id= '$fetch->p_id' AND status='1'");
            //echo "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '".$fetch->habitat."'";
         $total_comp = mysqli_fetch_object($comp);
         echo $raise_unit = $total_comp->raise_unit;
         ?>
        </td>
        <td>
        <?php
         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$fetch->habitat'AND status='1'");
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            echo $handovered = $fetch_handover->sum_accept;
         }
         ?>
        </td>
        <td>
          <?php
         $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$fetch->habitat'AND status='1'");
         if(mysqli_num_rows($review)>0)
         {
            $fetch_review = mysqli_fetch_object($review);
            echo $review =$fetch_review->sum_review;
         }
         else{
          $review = "0";
         }
         ?>
        </td>
        <td>
            <?php
                echo $acpt_pending = $raise_unit-($handovered+$review);
            ?>
        </td>
        <td> 
         <?php
            echo $pending_raise = $total_unit - $handovered - $acpt_pending;
         ?>
        </td>
    <!-- <td>
     
         ?>
    </td> -->

  
    <td>
      <?php
      if($fetch->tr_st != '')
      {
        echo $fetch->tr_st;
      }
      ?>
    </td>
    <td>
      <?php
      if($fetch->tr_comp != '')
      {
        echo $fetch->tr_comp;
      }
      ?>
    </td>
    <td>
      <?php
       if($fetch_handover->sum_accept == $total_comp->raise_unit)
      {
        echo "Approved";
      }
      else {
        echo "Pending";
      }
      ?>
    </td>
    <td><a href="handover_view.php?p_id=<?php echo $id; ?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $fetch->habitat;?> " style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
</tr>
                      
                     <?php
                  
                $i++;
             }
         
        ?>
        
     </tbody>
  </table>
                  
        
  <?php
}
?> 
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
