<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Route Details : Suryam Group</title>

        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <link href="../../css/timeline.css" rel="stylesheet">
        

        <link href="../../css/morris.css" rel="stylesheet">

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <script src="../../js/jquery.min.js"></script>

        <script src="../../js/bootstrap.min.js"></script> 

        <link rel="shortcut icon" href="images/favicon.png" />


        <script src="../../js/clock.js" type="text/javascript"></script>




<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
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
   
   
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>

<script>
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"> Retailers Per Location</h4>
                   
                    </div>
                </div>
               
                <div class="row">
                <!-- Body Starts Here -->    
                 <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                
                

                 
                 <span style="float:right"><button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;"> BACK  </button></span>
            
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                              
                <?php 
                  $id=$_GET['id'];

                  $query=mysqli_query($con,"SELECT loc, unique_id from rtl_mid_loc where id=".$id);
                  $run= mysqli_fetch_object($query);

                  $que =mysqli_query($con,"SELECT x.*, y.sname from rtl_route x, prj_state y where x.state=y.id and x.unique_id=".$run->unique_id);
                  $run2=mysqli_fetch_object($que);

                ?>
                 <h5><span style="font-weight: bold;">State : </span><span ><?php echo $run2->sname; ?></span></h5>

                <h5><span style="font-weight: bold;">Location : </span><span ><?php echo $run->loc; ?></span></h5><br>
                  <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl.No.</th>
                                                <th>Firm Name</th>
                                                <th>Contact Person</th>
                                                <th>Contact No</th>
                                                 <th>Operation</th>
                                               

                                                

                                            </tr> 

                                        </thead> 
                                          <tbody>
             <?php
                  //$view1= mysqli_query($con,"SELECT x.*, count(*) as `Retailers` , y.location,y.id as `y_id`, y.distance from rtl_add_retailer x, rtl_route y WHERE x.firm_type='Retailer' and x.route= y.unique_id GROUP By x.route ");                  
                  
                              $view = mysqli_query($con,"SELECT * from rtl_add_retailer  where firm_type='Retailer' and location=".$id);         
                        $i=1;

                    while($fetch=mysqli_fetch_object($view))

                        {
                                        ?>
                                        <tr>
    
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch->firm; ?></td>

                                                    <td><?php echo $fetch->contact_person;?></td>
                                                    <td><?php  echo $fetch->contact_no;?>
                                                    </td>
                                                  
                                                     <td><a href="view_each_retailer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View Details</b></a>

                                                
                                            </td>
                                                </tr>
         <?php $i++;    } ?>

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
}
</html>

