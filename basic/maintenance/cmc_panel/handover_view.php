<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['p_id']))
{
   $id = $_GET['p_id'];
 $sub_id = $_GET['sub_id'];
 $habitat = $_GET['habitat'];
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Handover : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
       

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
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
  <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
           <link href="../../css/startmin.css" rel="stylesheet">
        <!-- // -->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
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
                        <h4 class="page-header">Handover View</h4>
                         <span><button onClick='javascript:location.href="handover_listing.php?prj_id=<?php echo $_GET['p_id'];?>&sub_id=<?php echo $_GET['sub_id'];?>" ' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button>
                </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                     <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                                     <th>SlNo</th>
										            <th>Date</th>
                                <?php
                                $raise = mysqli_query($con,"SELECT sum(raise_unit) as sum_raise FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$id' AND y.sub_project = '$sub_id' AND x.habitat = '$habitat' ORDER BY x.id");
                                if(mysqli_num_rows($raise)>0)
                                {
                                  $fetch_raise = mysqli_fetch_object($raise);
                                  $total_raise = $fetch_raise->sum_raise;
                                }
         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND status='1'");
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            $total_handover =  $fetch_handover->sum_accept;
            $total_review = $fetch_handover->sum_review;
            $total_pending = $total_raise-($total_handover + $total_review);
         }
         ?>
										            <th>Raised<span class="badge"><?php echo $total_raise;?></span></th>
										            <th>Accept<span class="badge"><?php echo $total_handover;?></span></th>
										            <th>Review<span class="badge"><?php echo $total_review;?></span></th>
										            <th>Pending<span class="badge"><?php echo $total_pending;?></span></th>
										            <th>Attachment</th>
                                        </thead> 
                                        <tbody>


<?php

   
        $result = mysqli_query($con,"SELECT x.*,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$id' AND y.sub_project = '$sub_id' AND x.habitat = '$habitat' AND x.status='1' ORDER BY x.id "); 
                    // }
       
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                            <tr>  
                                                <td><?php echo $i;?></td>
<td><?php echo $fetch->date ;?></td>
<td><?php echo $fetch->raise_unit ;
     $raise = $fetch->raise_unit;?></td>
<td><?php
         $hand_over = mysqli_query($con,"SELECT sum(accept)as accept FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$habitat' AND `unique_id` = '$fetch->unique_id'AND status='1'" );
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            echo $fetch_handover->accept;
            $accept = $fetch_handover->accept;
         }
         else{
            
             echo $accept = 0;
         }
         ?></td><td><?php 
          $review = mysqli_query($con,"SELECT sum(review)as review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$habitat' AND `unique_id` = '$fetch->unique_id'AND status='1'" );
         if(mysqli_num_rows($review)>0)
         {
            $fetch_review = mysqli_fetch_object($review);
            echo $review = $fetch_review->review;
            // $accept = $fetch_handover->accept;
         }
         else{
         
             echo $review = 0;
         }

         ?></td>
<td><?php  echo $raise-($accept + $review);?></td>
<td><?php $file_array = $fetch->comp_cert;
    $array = explode(",",$file_array);
// print_r ($array);

 ?>
    <ul> 
    <?php
    foreach ($array as &$value)
    {
    ?>
    <li><a href="att_doc/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
        <?php
    }
    ?>
    </ul> 
</td>
                                            </tr>   
<?php $i++; } ?>

                                        </tbody>
                                    </table>
       
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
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
<?php
}
?>
