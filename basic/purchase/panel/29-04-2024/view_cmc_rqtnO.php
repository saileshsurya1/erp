<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$id = $_GET['id'];
$qry = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname`,b.`organisation`,(select a.`fullname` from `mstr_emp` a WHERE a.`id` = x.`contact_person`) as `c_prsn` FROM `main_pr_req` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`prj_organisation` b WHERE x.`placed_by`=a.`id` AND x.`org`=b.`id` AND x.`project_id`=y.`id` AND x.`subprj_id`=z.`id` AND x.`id`=".$id);

$fetch = mysqli_fetch_object($qry);

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Requisition Details: Suryam Group</title>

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
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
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
                        <h5 class="page-header" style="color: brown;">CMC Requisition Details :</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
      
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    
 <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    </span>   
        <fieldset>
 
             <div class="col-lg-12"> 
                                 <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Organisation : </label>
                                      <?php echo $fetch->organisation; ?>
                                  </div>
                                </div> 
                                                <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Project : </label>
                                      <?php echo $fetch->pname; ?>
                                  </div>
                                </div> 

             </div>
                          <div class="col-lg-12"> 
                                 <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Sub Project : </label>
                                      <?php echo $fetch->spname; ?>
                                  </div>
                                </div> 
                                                <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Req No. : </label>
                                      <?php echo $fetch->cmcpr_no; ?>
                                  </div>
                                </div> 

             </div>  
                                       <div class="col-lg-12"> 
                                 <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Placed By : </label>
                                      <?php echo $fetch->fullname; ?>
                                  </div>
                                </div> 
                                                <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Req Date : </label>
                                      <?php echo $fetch->present_date; ?>
                                  </div>
                                </div> 

             </div> 
                                                    <div class="col-lg-12"> 
                                 <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Shipping Address : </label>
                                      <?php echo $fetch->shipping; ?>
                                  </div>
                                </div> 
             
             </div>   
                                                                 <div class="col-lg-12"> 
                                 <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Contact Person : </label>
                                      <?php echo $fetch->c_prsn; ?>
                                  </div>
                                </div> 
                                                                 <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="warranty">Contact No. : </label>
                                      <?php echo $fetch->contact_no; ?>
                                  </div>
                                </div> 
             
             </div>   
                             
        </fieldset>

                <fieldset>
                    <legend><h5><b>Material Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Material Name</th>
                          <th>UOM</th>           
                          <th>HSN</th>                       
                          <th>Description</th>                       
                          <th>Qty</th>
                          
                        </tr>
                      </thead>


                            
                            <tbody>

                              <?php
$mtqry = mysqli_query($con, "SELECT x.*, y.`material_name` FROM `main_pr_req_detail` x,`prj_material` y WHERE x.`material`=y.`id` AND x.`unique_id`=".$fetch->unique_id);

$i=1;
while($mtrl_ft = mysqli_fetch_object($mtqry)){
                               ?>
                              <tr>
                               <td><?php echo $i; ?></td>
                               <td><?php echo $mtrl_ft->material_name; ?></td>
                               <td><?php echo $mtrl_ft->uom; ?></td>
                               <td><?php echo $mtrl_ft->hsn; ?></td>
                               <td><?php echo $mtrl_ft->description; ?></td>
                               <td><?php echo $mtrl_ft->qty; ?></td>
       
                              </tr>
                              <?php $i++; } ?>
                            </tbody>



                  
                    
                    </table>



        </fieldset>

              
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
