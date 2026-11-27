<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $row= mysqli_query($con,"SELECT * FROM `pur_supplier` where `id`=".$id);
    $fetch = mysqli_fetch_object($row);
  }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>Manage Supplier : View Details</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>


            $(document).ready(function() {
              
              var wrapper         = $(".addType"); //Fields wrapper
              var add_button      = $("#addMatBtn"); //Add button ID
              
              $(add_button).click(function(e){ //on add input button click

                  e.preventDefault(); 
                     
                      $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-5"><div class="form-group"><select name="material_type" class="form-control" onchange="showlist()"><option>Select Type</option><option>Category</option><option>Sub Category</option><option>Group</option><option>Sub Group</option></select></div></div><div class="col-lg-5"><div class="form-group"><select name="material_name" class="form-control" id="material_name"></select></div></div><div class="col-lg-1"><button id="remvTypBtn" class="btn btn-danger btn-xs remvTypBtn" style="margin-top: 3px;">X</button></div></div>');
              });  

              $(wrapper).on("click",".remvTypBtn", function(e){ //user click on remove text

                  e.preventDefault(); 
              $(this).parent().parent('.append').remove(); 

              });


              $(add_button).click(function(e){ //on add input button click

                  e.preventDefault();

                 });

          });

</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
<span style="float:right;">
    
    <button type="button" class="btn btn-info btn-xs"  style="font-weight: bold;" data-toggle="modal"  data-target="#materiaTypeModal">Edit</button>
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>

    </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
        
                <fieldset>
                    <legend><h5><b>Basic info:-</b></h5></legend>   
                                                                    <div class="col-lg-12">
                    <div class="col-lg-4">              
                    <div class="form-group">
                      <label for="Product">Name of Organisation: </label>
                                  <?php echo $fetch->supplier_name; ?>
                    </div>
                        </div>          
                </div>

                            <div class="col-lg-12">
                                <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Name of Contact Person: </label>
                      <?php echo $fetch->contact_person; ?>                     
                      </div>
                    </div>
                                <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Designation: </label>
                      <?php echo $fetch->dsgntn; ?>
                     
                      </div>
                    </div>                     
                </div>
                  <div class="col-lg-12">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="Product">Contact No.: </label>
                                  <?php echo $fetch->supplier_contact; ?>
                    </div>
                        </div>
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="Product">Email No.: </label>
                                  <?php echo $fetch->supplier_mail; ?>
                    </div>
                        </div>                    
                </div> 
                </fieldset>
                <fieldset>
                    <legend><h6><b>Deal with the Material*</b></h6></legend>
                    <div class="table-responsive">
                                    <table class="table table-striped" style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;">
                                                <th>Sl. No.</th>
                                                <th>Type</th>
                                                <th>Name</th>
                                            </tr>
                                        </thead> 
                                         <tbody>
                            <tr>
                                <td>01</td> 
                                <td>Category</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>02</td> 
                                <td>Sub Category</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>01</td> 
                                <td>Group</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>01</td> 
                                <td>Sub Group</td>
                                <td></td>
                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive --> 
                </fieldset>

                <!-- Modal -->
<div class="modal fade" id="materiaTypeModal" tabindex="-1" role="dialog" aria-labelledby="matTypmodl" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h5 class="modal-title" id="matTypmodl"><p style="color: darkred;font-size:25px;">Deal with the Material</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">

       
                    <div class="row addType">
                         <div class="col-lg-12">
                            <div class="col-lg-5">
                            <div class="form-group">
                              <label for="type">Material Type</label>
                              <select name="material_type" class="form-control" id="material_type" onchange="showlist()">
                                                <option>Select Type</option>
                                                <option>Category</option>
                                                <option>Sub Category</option>
                                                <option>Group</option>
                                                <option>Sub Group</option>
                                            </select>
                              
                            </div>
                          </div> 
                          <div class="col-lg-5">
                            <div class="form-group">
                              <label for="type">Material Name</label>
                              <select name="material_name" class="form-control" id="material_name">                                                
                                            </select>
                            </div>
                          </div>                          
                          <div class="col-lg-1"><button id="addMatBtn" class="btn btn-primary btn-xs" style="margin-top: 25px;">+</button></div> </div>
                    </div> 
                    <div class="row">
                            <div class="col-lg-12">
                            <div class="form-group">
                              <label for="type">Link with Master supplier</label>
                              <select name="supplyMaster" class="form-control" id="supplyMaster">
                                                <option>Select Supplier Master</option>
                                                <?php $result = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `id` DESC");
                                                while($fetch=mysqli_fetch_object($result))
        {?>
            <option><?php echo $fetch->supplier_name; ?></option>

      <?php  }?>
                                                
                                            </select>
                              
                            </div>
                          
                             </div>                      
                        </div>
                
</div>
<div class="modal-footer">
       
     <input type="submit" name="sbmtmatype" value="SUBMIT" class="btn btn-success" id="sbmtmatype">  

  </div>
</div>
</div> 
                            
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html> 