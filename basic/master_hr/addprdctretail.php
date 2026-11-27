<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 if(isset($_POST['prctdet'])){
    $prdct_id = $_POST['prdct_id'];
    $sub_prdct_id = $_POST['sub_prdct_id'];
    $layer = $_POST['layer'];
    $warranty = $_POST['warranty'];
    $capacity = $_POST['capacity'];
    $colour = $_POST['colour'];
    $model_name = mysqli_real_escape_string($con, $_POST['model_name']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
     $uom = mysqli_real_escape_string($con, $_POST['uom']);
    $hsn = mysqli_real_escape_string($con, $_POST['hsn']);
    $created_on = date('Y-m-d H:i:s');
    $unique_id = rand(100000,999999);
$sql = mysqli_query($con, "INSERT INTO crmretail_product_details(prdct_id,sub_prdct_id,layer,warranty,capacity,colour,model_name,price,uom,hsn,created_on,unique_id,status)VALUES('$prdct_id','$sub_prdct_id','$layer','$warranty','$capacity','$colour', '$model_name','$price','$uom','$hsn','$created_on','$unique_id','1')");


if($sql){
    $feat = count($_POST['features']);
    for($i=0; $i<$feat; $i++){

      if ($_POST['features'][0] != ''){


        $features = mysqli_real_escape_string($con, $_POST['features'][$i]);

        $featinsqry = mysqli_query($con, "INSERT INTO crmretail_product_features(features,unique_id,status)VALUES('$features','$unique_id','1')");
         }

       }

     $benf = count($_POST['benefits']);
     for($i=0; $i<$benf; $i++){
      
                if ($_POST['benefits'][0] != ''){

        $benefits = mysqli_real_escape_string($con, $_POST['benefits'][$i]);
        $benftqry=mysqli_query($con, "INSERT INTO crmretail_product_benefits(benefits,unique_id,status)VALUES('$benefits','$unique_id','1')" );
    }

    }
     $prdct = count($_FILES['prdt_img']['name']);
      for($i=0; $i<$prdct; $i++){

     $exn = pathinfo($_FILES['prdt_img']['name'][$i], PATHINFO_EXTENSION);
      if($_FILES['prdt_img']['name'][$i]!='')
     {
     $prdt_pic = time().rand(1000,9999).'.'.$exn;
     }else{
        $prdt_pic='';
     }
     $pdtupl = move_uploaded_file($_FILES["prdt_img"]["tmp_name"][$i], 'product_images_crmretail/'.$prdt_pic);

     $img_qry = mysqli_query($con, "INSERT INTO crmretail_product_image(prdt_img,unique_id,status)VALUES('$prdt_pic','$unique_id','1')");

}
}

if($sql){
    $msg = "Product Details Added Successfully";
    }

 }


 ?>
 <?php
 if(isset($_POST['upprctdet'])){
    $id = $_GET['id'];
    $prdct_id = $_POST['prdct_id'];
    $sub_prdct_id = $_POST['sub_prdct_id'];
     $layer = $_POST['layer'];
    $warranty = $_POST['warranty'];
    $capacity = $_POST['capacity'];
    $colour = $_POST['colour'];
    $model_name = mysqli_real_escape_string($con, $_POST['model_name']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    $uom = mysqli_real_escape_string($con, $_POST['uom']);
    $hsn = mysqli_real_escape_string($con, $_POST['hsn']);

$upsql= mysqli_query($con, "UPDATE crmretail_product_details SET prdct_id='$prdct_id',sub_prdct_id='$sub_prdct_id',layer='$layer',warranty='$warranty',capacity='$capacity',colour='$colour',model_name='$model_name',price='$price',uom='$uom',hsn='$hsn' WHERE id=".$id);

if($upsql){
    $deleteqry1 =mysqli_query($con , "DELETE from `crmretail_product_features` where `unique_id`='$_POST[unique_id]'");
    $deleteqry2 =mysqli_query($con , "DELETE from `crmretail_product_benefits` where `unique_id`='$_POST[unique_id]'");
    $deleteqry3 =mysqli_query($con , "DELETE from `crmretail_product_image` where `unique_id`='$_POST[unique_id]'");

 $feat = count($_POST['features']);
    for($i=0; $i<$feat; $i++){
if ($_POST['features'][0] != ''){
         $unique_id = $_POST['unique_id'];
        $features = mysqli_real_escape_string($con, $_POST['features'][$i]);

        $featinsqry = mysqli_query($con, "INSERT INTO crmretail_product_features(features,unique_id,status)VALUES('$features','$unique_id','1')");
         } 
       }
         

         $benf = count($_POST['benefits']);
     for($i=0; $i<$benf; $i++){
               if ($_POST['benefits'][0] != ''){
        $unique_id = $_POST['unique_id'];
        $benefits = mysqli_real_escape_string($con, $_POST['benefits'][$i]);
        $benftqry=mysqli_query($con, "INSERT INTO crmretail_product_benefits(benefits,unique_id,status)VALUES('$benefits','$unique_id','1')" );
    }

    }


    $prdct = count($_FILES['prdt_img']['name']);
      for($i=0; $i<$prdct; $i++){
            $unique_id = $_POST['unique_id'];
        if(isset($_POST['prdt_img_u'][$i])!='' && $_FILES['prdt_img']['name'][$i]== FALSE) //For File update with existing value
         {


              $prdt_pic = $_POST['prdt_img_u'][$i]; // hidden value
         }
         else{


     $exn = pathinfo($_FILES['prdt_img']['name'][$i], PATHINFO_EXTENSION);
     $prdt_pic = time().rand(1000,9999).'.'.$exn;
     $pdtupl = move_uploaded_file($_FILES["prdt_img"]["tmp_name"][$i], 'product_images_crmretail/'.$prdt_pic);
         }
     $img_qry = mysqli_query($con, "INSERT INTO crmretail_product_image(prdt_img,unique_id,status)VALUES('$prdt_pic','$unique_id','1')");

}

}

if($upsql){
     $msg="Product Details Update Successfully";
}

 }


  ?>

 <?php
if(isset($_GET['id'])){ //fetch query
$id = $_GET['id'];
$ftqry = mysqli_query($con, "SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme` FROM `crmretail_product_details` x,`crmretail_prdct_ctg` y,`crmretail_subprdct` z WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`= z.`id`  AND x.`status`='1' AND x.`id`=".$id);
$result= mysqli_fetch_object($ftqry);
}

  ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Product Details :" ;} ?> : Suryam Group</title>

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
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script type="text/javascript">
$(document).ready(function(){
$("#prctdet").click(function(){

var prdct_id = $("#prdct_id").val();
var sub_prdct_id = $("#sub_prdct_id").val();	
var model_name = $("#model_name").val();
var price = $("#price").val();
// var features = $("#features").val();
// var benefits = $("#benefits").val();
<?php if(!isset($_GET['id'])){ ?>
var prdt_img = $("#prdt_img").val();
<?php } ?>

if (prdct_id == ''){
$('#prdct_id').css("border","2px solid #ec1313");
alert("Enter Product Category.");
$('#prdct_id').focus();
return false;
}

else if (sub_prdct_id == ''){
$('#prdct_id,#sub_prdct_id').css("border","2px solid #ec1313");
alert("Enter Sub Product.");
$('#sub_prdct_id').focus();
return false;
}

 else if (model_name == ''){
$('#prdct_id,#sub_prdct_id,#model_name').css("border","2px solid #ec1313");
alert("Enter Model Name.");
$('#model_name').focus();
return false;
}
else if (price == '') {
$('#model_name,#prdct_id,#sub_prdct_id').css("border","1px solid #D3D3D3");

$('#price').css("border","2px solid #ec1313");
alert("Enter Price.");
$('#price').focus();
return false;
}
// else if (features == '' ) {
// $('#model_name,#price').css("border","1px solid #D3D3D3");

// $('#features').css("border","2px solid #ec1313");
// alert("Enter Features.");
// $('#features').focus();
// return false;
// }
// else if (benefits == '' ) {
// $('#model_name,#price,#features').css("border","1px solid #D3D3D3");

// $('#benefits').css("border","2px solid #ec1313");
// alert("Enter Benefits.");
// $('#benefits').focus();
// return false;
// }
<?php if(!isset($_GET['id'])){ ?>
else if (prdt_img == '' ) {
$('#prdct_id,#sub_prdct_id,#model_name,,#price,#features,#benefits').css("border","1px solid #D3D3D3");

$('#prdt_img').css("border","2px solid #ec1313");
alert("Select Product Images.");
$('#prdt_img').focus();
return false;
}
<?php } ?>
else{
    return true;
}
})  
})
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('#prdt_img').change(function(){
      var fp = $("#prdt_img");
      var lg = fp[0].files.length; // get length
      var items = fp[0].files;
      var fileSize = 0;
       
      if (lg > 0) {
        for (var i = 0; i < lg; i++) {
          fileSize = fileSize+items[i].size; // get file size
        }
        if(fileSize > 600000) {
          alert('Image size must not be more than 200 KB');
          $('#prdt_img').val('');
        }
      }
    });
  });
</script>

<script type="text/javascript">
$(document).ready(function() {
    var max         = 10; 
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <input type="text" name="features[]" id="features" class="form-control" value=""placeholder="Features" required autocomplete="off"> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 10; 
    var wrap        = $(".input_fields_wrapone"); 
    var add         = $(".addone_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="appendone" class="col-lg-12"> <div class="col-lg-6"> <div class="form-group">  <input type="text" name="benefits[]" id="benefits" class="form-control" value=""  placeholder="Benefits" required autocomplete="off"> </div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".removeone_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#appendone').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 15; 
    var wrap        = $(".input_fields_wraptwo"); 
    var add         = $(".addtwo_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="appendtwo" class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"><input type="file" name="prdt_img[]" id="prdt_img" required autocomplete="off" class="form-control" value="" autocomplete="off"> </div></div><button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#appendtwo').remove(); x--;
    })
});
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Product Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="mngprdctretail.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->      <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>

                        	<div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="prdct_id">Product Category</label>
                                     <select name="prdct_id" id="prdct_id" class="form-control">

                                     	<?php 
                                     	   if(isset($_GET['id'])){

                                     	   	echo '<option value="'.$result->prdct_id.'">'.$result->prdct_name.'</option>';
                                     	   }
                                     	?>
                                     	
                                     	<option value = "">--Select--</option>
                                     	<?php 

                                     	   $prdct = mysqli_query($con, "SELECT * FROM crmretail_prdct_ctg WHERE status='1'");
                                     	   while($qry = mysqli_fetch_object($prdct)){

                                     	   	echo '<option value="'.$qry->id.'">'.$qry->prdct_name.'</option>';
                                     	   }


                                     	 ?>
                                     </select>
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="sub_prdct_id">Brand</label>
                                     <select name="sub_prdct_id" id="sub_prdct_id" class="form-control">

                                     	<?php 
                                     	   if(isset($_GET['id'])){

                                     	   	echo '<option value="'.$result->sub_prdct_id.'">'.$result->sub_prdct_nme.'</option>';
                                     	   }
                                     	?>
                                     	
                                     	<option value = "">--Select--</option>



                                     </select>
                                    
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="layer">Layer</label>
                                     <select name="layer" id="layer" class="form-control">
                                        <option value = "">--Select--</option>
                                        <option value = "3" <?php if(isset($_GET['id'])){ if($result->layer=='3') echo'selected'; } ?>>3</option>
                                        <option value = "4" <?php if(isset($_GET['id'])){ if($result->layer=='4') echo'selected'; } ?>>4</option>
                                        <option value = "5" <?php if(isset($_GET['id'])){ if($result->layer=='5') echo'selected'; } ?>>5</option>
                                        <option value = "6" <?php if(isset($_GET['id'])){ if($result->layer=='6') echo'selected'; } ?>>6</option>
                                     </select>
                                    
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="warranty">Warranty</label>
                                     <select name="warranty" id="warranty" class="form-control">
                                        <option value = "">--Select--</option>
                                        <option value = "5" <?php if(isset($_GET['id'])){ if($result->warranty=='5') echo'selected'; } ?>>5</option>
                                        <option value = "7" <?php if(isset($_GET['id'])){ if($result->warranty=='7') echo'selected'; } ?>>7</option>
                                     </select>
                                    
                                </div>
                            </div>
                            <div class="col-lg-12">
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="capacity">Capacity</label>
                                     <select name="capacity" id="capacity" class="form-control">
                                        <option value = "">--Select--</option>
                                        <option value = "500" <?php if(isset($_GET['id'])){ if($result->capacity=='500') echo'selected'; }  ?>>500</option>
                                        <option value = "1000" <?php if(isset($_GET['id'])){ if($result->capacity=='1000') echo'selected';  } ?>>1000</option>
                                     </select>
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="colour">Colour</label>
                                     <select name="colour" id="colour" class="form-control">
                                        <option value = "">--Select--</option>
                                        <option value = "white" <?php if(isset($_GET['id'])){ if($result->colour=='white') echo'selected';  }?>>White</option>
                                        <option value = "black" <?php if(isset($_GET['id'])){ if($result->colour=='black') echo'selected'; } ?>>Black</option>
                                        <option value = "golden" <?php if(isset($_GET['id'])){ if($result->colour=='golden') echo'selected'; } ?>>Golden</option>
                                        <option value = "blue" <?php if(isset($_GET['id'])){ if($result->colour=='blue') echo'selected'; } ?>>Blue</option>
                                        <option value = "green" <?php if(isset($_GET['id'])){ if($result->colour=='green') echo'selected'; } ?>>Green</option>
                                     </select>
                                    
                                </div>
                            </div>
                          </div>

                            <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="model_name">Model Name</label>
                                    <input type="text" name="model_name" id="model_name" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->model_name; } ?>" placeholder="Model Name" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="text" name="price" id="price" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->price; } ?>" placeholder="Price" autocomplete="off">
                                </div>
                            </div>
                          </div>
                           <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="uom">UOM</label>
                                    <input type="text" name="uom" id="uom" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->uom; } ?>" placeholder="UOM Name" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="hsn">HSN Code</label>
                                    <input type="text" name="hsn" id="hsn" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->hsn; } ?>" placeholder="Hsn code" autocomplete="off">
                                </div>
                            </div>
                          </div>
 <div class="input_fields_wrap">                         
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="features">Features</label>
                                    <?php if(!isset($_GET['id'])) {?>
                                    <input type="text" name="features[]" id="features" class="form-control"  value= ""placeholder="Features" autocomplete="off">
                                <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                                    </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                          </div>
                           <?php 
            if (isset($_GET['id'])) {
                                $featqry=mysqli_query($con, "SELECT x.*,y.`unique_id` FROM crmretail_product_features x, crmretail_product_details y WHERE y.`id`=$id AND y.`unique_id` = x.`unique_id`");
                     $k = 1;      
                           while($refeat=mysqli_fetch_object($featqry)) { 
                            ?>

                    <div id="append" class="col-lg-12">
                               <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="features[]" id="features" class="form-control" value="<?php if(isset($_GET['id'])){ echo $refeat->features ;} ?>" placeholder="Features" required autocomplete="off"> </div>
                            </div>
                        <?php if($k > 1) { ?> 
                            <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                        <?php  } ?>
                    </div>
            <?php $k++; } } ?>
</div>
<div class="col-lg-12"></div>
 <div class="input_fields_wrapone">                         
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="benefits">Benefits</label>
                                    <?php if(!isset($_GET['id'])) {?>
                                    <input type="text" name="benefits[]" id="benefits" class="form-control"  value= ""placeholder="Benefits" autocomplete="off">
                                <?php }?>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>
                                     </div>
                                    </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                          </div>
                          <?php 
            if (isset($_GET['id'])) {
                                $benftqry=mysqli_query($con, "SELECT x.*,y.`unique_id` FROM crmretail_product_benefits x, crmretail_product_details y WHERE y.`id`=$id AND y.`unique_id` = x.`unique_id` AND y.`status`='1'");
                     $l = 1;      
                           while($rebenft=mysqli_fetch_object($benftqry)) { 
                            ?>

                <div id="appendone" class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="benefits[]" id="benefits" class="form-control" value="<?php if(isset($_GET['id'])){ echo $rebenft->benefits;} ?>" placeholder="Benefits" required autocomplete="off"> </div>
                            </div>
                            <?php if($l >1) {?>
                            <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button>
                        <?php } ?>
                </div>
                <?php $l++; }} ?>
</div>
<div class="input_fields_wraptwo">                         
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="prdt_img">Product Images</label>
                                    <?php if(!isset($_GET['id'])) {?>
                                    <input type="file" name="prdt_img[]" id="prdt_img" class="form-control"  value= "" autocomplete="off">
                                <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs addtwo_field_button">+</button>
                                     </div>
                                    </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                          </div>
                          <?php 
            if (isset($_GET['id'])) {
                                $imgqry=mysqli_query($con, "SELECT x.*,y.`unique_id` FROM crmretail_product_image x, crmretail_product_details y WHERE y.`id`=$id AND y.`unique_id` = x.`unique_id`");
                     $m = 1;      
                           while($imgft=mysqli_fetch_object($imgqry)) { 
                            ?>

                     <div id="appendtwo" class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="file" name="prdt_img[]" id="prdt_img"  class="form-control" value="" autocomplete="off"> </div>


                                        <?php
                                        if(isset($_GET['id'])){

                                        if($imgft->prdt_img!='')
                                                { 
                                                ?>
                                                <img src="<?php echo 'product_images_crmretail/'.$imgft->prdt_img; ?>" height=120 width=150>
                                                <input type="hidden" name="prdt_img_u[]" value="<?php echo $imgft->prdt_img; ?> "class= "form-control">
                                        <?php    }  } ?>
                        </div>
                        <?php if($m > 1) {?>
                        <button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button>
                    <?php } ?>
                    </div>
                    <?php $m++; }} ?>       
</div>
                        </fieldset>
                        <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprctdet"; } else { echo "prctdet" ;} ?>" id="prctdet"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
<script>
    
    $("#prdct_id").change(function() { 
        var prdct = $("#prdct_id").val();
        if(prdct != "") {
          $.ajax({
            url:"chek_enqry_crmretail.php",
            data:{prd_id:prdct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_prdct_id").html(resp);
            }
          });
        } 
    });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
