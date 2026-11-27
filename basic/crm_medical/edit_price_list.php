<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['price_apprv'])) // Delete query
{
$id = $_GET['price_apprv'];
$apprv_id = $_SESSION['ERP_SESS_ID'];

$del="UPDATE `crmmed_price_list` SET `approved_by_id`='$apprv_id',`request_status`='3' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $msg="Price list Approved Successfully."; }
}

if(isset($_POST['update'])){
   
   $request_date = $_POST['date'];
   $id = $_POST['id'];
   $product_category = mysqli_escape_string($con, $_POST['product_category']);
   $requested_by = $_SESSION['ERP_SESS_ID'];

$attachment='';
$cond='';
   if($_FILES['file']['name']!=''){
    $request_no=rand();
    $attachment=$request_no.$_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], 'upload/price_list_document/'.$attachment);
    $cond=", attachment='$attachment'";
}
$insqry = "UPDATE `crmmed_price_list` SET `request_date`='$request_date', `category_id`='$product_category' $cond WHERE id ='$id'";

$sql = mysqli_query($con,$insqry);

if($sql){

$price_request_id=mysqli_insert_id($con);
$date=date('Y-m-d h:i:s');
      if(isset($_POST['product_id'])){

      $nm = count($_POST['product_id']);

    
      for ($i=0; $i <$nm ; $i++) { 

         $product_id=$_POST['product_id'][$i];
         $uom=$_POST['uom'][$i];
         $min_rate=$_POST['min_rate'][$i];
         $max_rate=$_POST['max_rate'][$i];
         $specification=$_POST['specification'][$i];


        $quote_qry = mysqli_query($con,"UPDATE  `crmmed_price_list_details` SET `specification`='$specification', `uom`='$uom', `min_rate`='$min_rate', `max_rate`='$max_rate',`modiied_at`='$date', `modified_by`= '$requested_by' WHERE id='$product_id'");
      }
    }
}

if ($sql){

    $msg = "Price List updated  Successfully.";
    header("Location:edit_price_list.php?id=".$product_id."&msg=".$msg);
}
else{

    $msg = "Price Request list  updated .";
    header("Location:edit_price_list.php?id=".$product_id."&msg=".$msg);
}

}

$sql22=mysqli_query($con,"SELECT category_id FROM crmmed_price_list WHERE id='".$_GET['id']."'");
$res22=mysqli_fetch_object($sql22);
$catid=$res22->category_id;
 ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Price list: Suryam Group</title>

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

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({

           format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
    });
  });
</script>
<style type="text/css">
  label{
    text-align: center;
}
.glyphicon{
    line-height: 0 !important;
}
</style>
</head>
<body>
  <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
          <form action="" method="post" enctype="multiart/form-data" >
          <div class="row">
              
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Price list
                          <span style="float:right;">
                            <a href="pricelist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                        </h4>
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button type="button" onClick='javascript:location.href="request_pricelist.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Request</button> 
                        <button type="button" onClick='javascript:location.href="approval_pricelist.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Approval</button>
                        <button type="button" onClick='javascript:location.href="pricelist_report.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Price list</button> 
                        <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Expiry list</button> 
                    </div>
                     <div class="col-lg-12">
                      <div class="col-lg-4">
                        <div class="form-group">
                            <label for="product_category">Prduct Category</label>
                              <select name="product_category" id="product_category"  class="form-control">

                               
                            <option value="">--Select--</option>
                             <?php
                            
                                        $qry = "SELECT * FROM `crmmed_subprdct` x WHERE x.`status`='1' order by sub_prdct_nme  ";
                                        $res = mysqli_query($con,$qry );
                                        $select='';
                                        while ($restat = mysqli_fetch_object($res))
                                        {
                                         if($restat->id == $catid) {$select='selected';}else{ $select='';}
                                            echo '<option value="'. $restat->id .'" '.$select.'>'. $restat->sub_prdct_nme .'</option> ';
                                        }
                                    ?>
                            </select>

                            
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Date</label>
                          <div class='input-group date' id='datetimepicker1'>
                                <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"   class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                   <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                          </div>                                  
                            </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Attachment</label>
                                <input type="file" name="file" id="file" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                
                            </div>
                      </div>


                    </div>
                      
                    <!-- /.col-lg-12 -->
                    <div class="row">
                      <?php if(isset($_GET['msg'])) { echo "<i style=color:#5cb85c;>".$_GET['msg']."</i>"; } ?>
                      <div class="col-lg-12">
                <div class="panel panel-default">
                  <div class="panel-heading">
                <span>&nbsp;
                </span>
                
               
              </div>
              <!-- panel heading ends-->
              <div class="panel-body">
                 <div class="table-responsive">
                  <table class="table table-striped">
                    <thead> 
                      <tr> 
                        <th>#</th>
                        <th>Material</th>
                        <th>Specification</th>
                        <th>Uom</th>
                        <th>Min rate</th>
                        <th>Max rate</th>
                        <th>LP Min</th>
                        <th>LP Max</th>
                      </tr> 
                    </thead> 
                     <tbody id="product_list">
                      
<?php 
          
        $Error_message="NO RECORDS FOUND.";

        ?>
                 
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>




                     


                 </div>
                <!-- /.table-responsive -->
                
              </div>
              <!-- panel body ends-->

 

                     </div>

                </div>



                    </div>
            </div>
          </form>




     </div>
        <!-- /#page-wrapper -->

<?php require_once('../footer.php'); ?>

   </div>
<!-- /#wrapper -->

<script type="text/javascript">
  var sub = <?php echo $_GET['id'];?>;
   getPriceList(sub);
     $("#product_category").change(function() { 
      var sub = $(this).val();
      getPriceList(sub);
       
    });
     function getPriceList(sub)
     {
        //alert(sub);
        if(sub != "") {
          $.ajax({
            url:"get_productdata.php",
            data:{su_id:sub,str:'edit'},
            type:'POST',
            beforeSend: function() {
                 $('#product_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#product_list").html(resp);
             
            }
          });
        } 
     }
</script>
 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>