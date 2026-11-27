<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>RESCO Procurement : Suryam Group</title>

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
         <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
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
        stateSave: true,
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
                        <h4 class="page-header">RESCO Procurement Details</h4>
                         
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
    
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading" style="height: 40px;">
                                
                                    
                                        <span>
                             
                                  <a href="view_req.php" class="btn btn-info btn-xs" >EPC</a>  
                            <a href="mng_cmc_rqstn.php" class="btn btn-info btn-xs">CMC</a>
                            <a href="resco_pr_req.php" class="btn btn-default btn-md active">RESCO CMC</a>
                                     </span>
                                   
                            </div> 
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Req Date</th>
                                                <th>RESCO Pr No.</th>
                                                <th>Project</th>
                                                <th>Sub Project</th>
                                                <th>Placed By</th>
                                                <th>Status</th>
                                                <th>ST Date</th>
                                                <th>STBY</th>
                                                <th>Operation</th>
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              $emplyID = array("1", "2", "215","216","219","174","68","202","16","18","74","230 ","330","52","82","331","425","278"); // Setting Up the user id's who gonna access this.
                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                        {       
                        $result = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE `status` = '1'"); 
                        }
                        else 
                        {
                        $result = mysqli_query($con, "SELECT * FROM `resco_pr_req` WHERE `placed_by`=".$_SESSION['ERP_SESS_ID']." "); 
                        }
                    
                // $result = mysqli_query($con,"SELECT * FROM `main_pr_req`"); 


                // $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_material_add x,prj_material y WHERE x.project_id ='$p_id' AND x.subproject_id = '$s_id' AND x.material = y.id");
                 
                 $i=1; 
  
    if(mysqli_num_rows($result) > 0)  
    {
     
    while($fetch=mysqli_fetch_object($result))
        {
?>
                               
                    <tr>  
                     <td><?php echo $i;?></td> 
                     
                      <td><?php echo $fetch->present_date;?></td> 
                       <td><?php echo $fetch->rescopr_no;?></td> 
                         
                         <td><?php 
                         $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->project_id'");
                         $fetch_prj = mysqli_fetch_object($project);
                         echo $fetch_prj->pname;?></td> 
                         <td>
                           <?php
                           $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprj_id'");
                           $fetch_subprj = mysqli_fetch_object($sub_project);
                           echo $fetch_subprj->spname;
                           ?>
                         </td>
                         <td>
                           <?php
                           $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->placed_by'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                           ?>
                         </td>
                      <td><?php if($fetch->approval == '0')
                      {
                        echo "<i style=color:#FF8C00;>Waiting For 1st stage Approval</i> ";
                      }
                      else if($fetch->approval == '1')
                      {
                        echo "<i style=color:#DAA520;>Waiting For 2nd stage Approval</i>";
                      }
                      else if($fetch->approval == '2')
                      {
                        echo "<i style=color:#008000;><b>Approved</b></i>";
                      }
                       else if($fetch->approval == '3')
                      {
                        echo "<i style=color:#FF6347;>Rejected</i>";
                      }
                       
                      ?></td> 
                     

                      <td><?php if( $fetch->update_date != '0000-00-00'){echo $fetch->update_date;}?></td>
                      <td>
                        <?php
                         if($fetch->approval == '1')
                        {
                         $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approved_by'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                       }
                        else if($fetch->approval == '2')
                        {
                          $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approved_by'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                       }
                        
                        else if($fetch->approval == '3')
                        {
                         $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->reject_by'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                       }
                           ?>
                      </td>
                      <td><a href="pr_detaileddata.php?p_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>

                      </td>
                         
                    </tr>
<?php $i++; }
}
?>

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
