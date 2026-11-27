<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Tender Module <Tender JV Client>
# Page Name: jvagremnent_close.php <self page name>
# About Page: This Page For To See Closed Tender Details.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-08-18 <page creation date>

# Linked Page(s): vw_jvselection.php <pages name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>JV Closed Selection</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
      

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
    <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../css/startmin.css" rel="stylesheet">
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
    
    

<script>
$(document).ready(function() {
   
   
   $('#jvcl_table').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
    </head>
 <body>
 
 
         <div id="wrapper">

          <!-- Navigation -->
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
          <?php require_once('../header.php'); // include Header Portion ?>
                 
          <?php require_once('../menu.php'); // include Menu Portion ?>
              
          </nav>
    
        <div id="page-wrapper">

                <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">JV Closed Tender</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">
        
                   <span>
                   <!--   <button onClick='javascript:location.href="jvagrment_ongoing.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Ongoing</button> -->

                       <button onClick='javascript:location.href="jvagrement.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Ongoing</button>

                      <button onClick='javascript:location.href="jvagremnent_close.php"' class="btn btn-default btn-md" style="font-weight: bold;">Closed</button>

                       <button onClick='javascript:location.href="jvagrement.php"' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;">Back</button>

                     
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">

                                <div class="table-responsive">

                                <table class="table table-striped" id='jvcl_table' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#e0dbdb;"> 

                                            <th>#</th>

                                            <th>Tender Name</th>

                                            <th>Type</th> 

                                            <th>Segment</th>

                                            <th>Online Last Date</th>

                                            <th>Offline Last Date</th> 

                                            <th>Operation</th>
                        
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     
    $cdate=date('Y-m-d');
    

      $result = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `status`='1' AND `final_approval`='1' ORDER BY `id` DESC"); 

    $i=1;
    $j=1;
    while($fetch=mysqli_fetch_object($result))
    {
            
            $checjkcl= $fetch->tndrsubmode; 

             $qust=$fetch->qfyst;

           if($checjkcl=='Online' && $qust=='Qualified with JV'){
            
             $result1 = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE '$cdate' > DATE(`onsubdt`) AND `tndrsubmode`='Online' AND `status`='1' AND `id`= '$fetch->id' ORDER BY `id` DESC");
          
           }
           elseif($checjkcl=='Offline' && $qust=='Qualified with JV'){
            
            $result1 = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE '$cdate' > DATE(`offsubdt`) AND `tndrsubmode`='Offline' AND `status`='1' AND `id`= '$fetch->id' ORDER BY `id` DESC");
            
           } 
           elseif ($checjkcl=='Online & Offline' && $qust=='Qualified with JV') {

             $result1 = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE '$cdate' > DATE(`onsubdt`) AND '$cdate' > DATE(`offsubdt`) AND `status`='1' AND `tndrsubmode`='Online & Offline' AND `id`= '$fetch->id' ORDER BY `id` DESC");
           } 
           elseif ($checjkcl == 'Online & Offline (TD Fee & EMD)'){

            $result1 = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE '$cdate' > DATE(`onsubdt`) AND '$cdate' > DATE(`offsubdt`) AND `status`='1' AND `tndrsubmode`='Online & Offline (TD Fee & EMD)' AND `id`= '$fetch->id' ORDER BY `id` DESC");
           }
           else{

           }         
                     
                 
           while ($ftch = mysqli_fetch_object($result1)) {     
    ?>                 

                                        <tr style="background-color:#f5f0f4;"> 
                                         
                                          <td><?php echo $j; ?></td>   

                                          <td><?php echo $fetch->tndrname; ?></td>

                                          <td><?php echo $fetch->prjtyp; ?></td>

                                          <td><?php echo $fetch->segment; ?></td>

                                          <td><?php echo $fetch->onsubdt; ?></td>

                                          <td><?php echo $fetch->offsubdt;?></td> 

                                          <td><a href="vw_jvselection.php?srch_id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>  

                                        </tr> 




<?php $j++; } ?>
                                     
<?php  $i++;} ?>
                                </tbody> 
                                <!--End Of tbody -->

                                </table>
                                  <!-- / End Of Table-->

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
    
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
 </body>      
  </html>
      
        