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
                        <h4 class="page-header">Per Route Retailer-Distributer List </h4>
                   
                    </div>
                </div>
               
                <div class="row">
                <!-- Body Starts Here -->    
                 <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                
                

                 
                 <span style="float:right"><button onClick='javascript:location.href="view_retailer_distributer.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To Ret/Dis List</button></span>
            
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">

                    <?php
                       $id=$_GET['id']; 
                    ?>
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 


                                        <th>Sl.No.</th>
                                        <th>Location Names <br><?php echo "[ Route No - ".$id." ] "; ?></th>

                       <?php 

                           $query1 = mysqli_query($con,"SELECT x.*, y.sname as `statename` FROM rtl_route x, prj_state y where x.state=y.id and x.status='1'and x.id=".$id);
                           $fetch=mysqli_fetch_object($query1)
                         ?>
                                        <th>No Of Retailers <br>[ Total Retailers - 
                                          <?php

                                               $one= mysqli_query($con,"SELECT  count(*) as `Retailers` from rtl_add_retailer WHERE `firm_type`='Retailer' AND `route`=".$fetch->unique_id);

                                                  $fetchone = mysqli_fetch_object($one); 

                                                        echo $fetchone->Retailers;        
                                            ?> ]
                                         </th>


                       <?php 

                           $query2 = mysqli_query($con,"SELECT x.*, y.sname as `statename` FROM rtl_route x, prj_state y where x.state=y.id and x.status='1'and x.id=".$id);
                           $fetch=mysqli_fetch_object($query2)
                         ?>
                                        <th>No Of Distributers <br>[ Total Distributers - 
                                          <?php

                                               $two= mysqli_query($con,"SELECT  count(*) as `Distributers` from rtl_add_retailer WHERE `firm_type`='Distributer' AND `route`=".$fetch->unique_id);

                                                  $fetchtwo = mysqli_fetch_object($two); 

                                                        echo $fetchtwo->Distributers;        
                                            ?> ]
                                         </th>


                        <?php
                              $query = mysqli_query($con,"SELECT distance  from rtl_route where status='1' and id=".$id); 
                              $fetch1=mysqli_fetch_object($query)
                              ?>
                                        <th>Distance <br><?php echo " [ Total Distance - ".$fetch1->distance." ] ";?></th>
                                        <th>Operation</th>
                                               

                                                

                                            </tr> 

                                        </thead> 
                                          <tbody>
             <?php
                  //$view1= mysqli_query($con,"SELECT x.*, count(*) as `Retailers` , y.location,y.id as `y_id`, y.distance from rtl_add_retailer x, rtl_route y WHERE x.firm_type='Retailer' and x.route= y.unique_id GROUP By x.route ");                  
                

               

                              $view = mysqli_query($con,"SELECT x.id as `xid`, y.loc as `loc`, y.dis,y.id as `yid` FROM rtl_route x, rtl_mid_loc y where x.unique_id=y.unique_id and x.status='1' and x.id=".$id);         
                        $i=1;

                    while($fetch=mysqli_fetch_object($view))

                        {
                                        ?>
                                        <tr>
    
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch->loc;?></td>

                                                    <td><?php

       $view1= mysqli_query($con,"SELECT  count(*) as `Retailers` from rtl_add_retailer WHERE `firm_type`='Retailer' AND `location` =".$fetch->yid);
                                                     $fetch1=mysqli_fetch_object($view1);
                                                     echo $fetch1->Retailers;



                                                        ?></td>
                                                    <td><?php

       $view1= mysqli_query($con,"SELECT  count(*) as `Distributers` from rtl_add_retailer WHERE `firm_type`='Distributer' AND `location` =".$fetch->yid);
                                                     $fetch1=mysqli_fetch_object($view1);
                                                     echo $fetch1->Distributers;



                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->dis;?></td>
                                                     <td><a href="view_retailer_firm.php?id=<?php echo $fetch->yid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View Retailers</b></a>

                                                      <a href="view_distributer_firm.php?id=<?php echo $fetch->yid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View Distributers</b></a>
                                                   
                                                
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

