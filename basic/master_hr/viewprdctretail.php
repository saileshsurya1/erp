<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme` FROM `crmretail_product_details` x,`crmretail_prdct_ctg` y,`crmretail_subprdct` z WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`= z.`id`  AND x.`status`='1' AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Product Details: Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and retailia queries -->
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
<link href="../css/lightbox.css" rel="stylesheet">
    <script src="../js/lightbox.js"></script>
    <script>
        lightbox.option({
          'resizeDuration': 200,
          'wrapAround': true
        })
    </script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
                         <span style="float:right;">
    <a href="mngprdctretail.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Product Category: </label>
            <?php echo $fetch->prdct_name; ?>
                    </div>
          </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Brand: </label>
                      <?php echo $fetch->sub_prdct_nme; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Layer: </label>
            <?php echo $fetch->layer; ?>
                    </div>
          </div>
          <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Warranty: </label>
            <?php echo $fetch->warranty; ?>
                    </div>
          </div>
          <div class="col-lg-12">
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Capacity: </label>
                      <?php echo $fetch->capacity; ?>
            </div>
          </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Color: </label>
                      <?php echo $fetch->colour; ?>
            </div>
          </div>
        </div>
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="Product">Model Name: </label>
					  <?php echo $fetch->model_name; ?>
                    </div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <label for="Price">Price: </label>
                      &#8377; <?php echo $fetch->price; ?>
					  </div>
					</div>
				</div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">UOM: </label>
            <?php echo $fetch->uom; ?>
                    </div>
          </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">HSN: </label>
                       <?php echo $fetch->hsn; ?>
            </div>
          </div>
        </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="Product">Features: </label>
                   <?php 
                      
                      $tfeatnquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmretail_product_details` x , `crmretail_product_features` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $id AND y.`status` = '1'");
                          
               while($rows = mysqli_fetch_object($tfeatnquery)){
                     
                    echo "<ul><li>".$rows->features."</li></ul>";}?>
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Benefits: </label>
                      <?php 
                      
                      $benftquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmretail_product_details` x , `crmretail_product_benefits` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $id AND y.`status` = '1'");
                          
               while($row = mysqli_fetch_object($benftquery)){
                     
                    echo "<ul><li>".$row->benefits."</li></ul>";}?>
                     
                      </div>
                    </div>
                </div>
                <div class="col-lg-12">
                      <label for="Product">Images: </label><br>
                      <?php 
                      $imgquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmretail_product_details` x , `crmretail_product_image` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $id AND y.`status` = '1'");
                          
               while($imgsql = mysqli_fetch_object($imgquery)){
                    $imgs = $imgsql->prdt_img;
                    ?>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <?php
                            echo '<a href="product_images_crmretail/'.$imgs.'" data-lightbox="fa_idproof"><img src="product_images_crmretail/'.$imgs.'" width="260" class="thumbnail" height="150"></a>';
                            ?>
                        </div>
                    </div>            
                    <?php } ?>
                </div>
				
                </fieldset>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
