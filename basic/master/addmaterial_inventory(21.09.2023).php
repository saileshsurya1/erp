<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{
    $orgn_id = $_POST['orgn_id'];
    $material_name = mysqli_real_escape_string($con,$_POST['material_name']);
    $uom = mysqli_real_escape_string($con,$_POST['uom']);
    $ttl_amnt = mysqli_real_escape_string($con,$_POST['ttl_amnt']);
    $created_on = date('Y-m-d H:i:s');
    $unique_id = date('Ymdhis');

    $query="INSERT INTO `prj_material_inventory` (`unique_id`, `orgn_id`, `material_name`, `uom`, `ttl_amnt`, `created_on`, `status`) VALUES ('$unique_id', '$orgn_id', '$material_name', '$uom', '$ttl_amnt', '$created_on', '1')";

    $sql = mysqli_query($con , $query);

    if($sql){

        $inv_name = count($_POST['inventory_name']);

        for($i=0; $i<$inv_name;$i++){

            $inventory_name = $_POST['inventory_name'][$i];
            $entry_date = $_POST['entry_date'][$i];
            $quantity = $_POST['quantity'][$i];
            $rate = $_POST['rate'][$i];
            $gst = $_POST['gst'][$i];
            $amnt = $_POST['amnt'][$i];

            $qry_ins = mysqli_query($con,"INSERT INTO `prj_mtrl_inv_dtls`(`unique_id`, `inventory_name`, `entry_date`, `quantity`, `rate`, `gst`, `amnt`) VALUES ('$unique_id','$inventory_name','$entry_date','$quantity','$rate','$gst','$amnt')");

            //Store stock update in  store
                $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$inventory_name' AND `material_id`='$material_name'  and `org_id`='$orgn_id' and status='1' ";
                $result_chk2=mysqli_query($con , $query_chk2);
                if(mysqli_num_rows($result_chk2) > 0) 
                {
                    $row_chk2=mysqli_fetch_object($result_chk2);
                    $updatedstk=$row_chk2->stock_qty+$quantity;

                    $query2="UPDATE `prj_godown_stock` SET `stock_qty`='$updatedstk',`modified_on`='$created_on' WHERE `godown_id`='$inventory_name' AND `material_id`='$material_name'  and `org_id`='$orgn_id' and status='1'";
                    $result2=mysqli_query($con , $query2);

                }
                else{
                    $query2="INSERT INTO `prj_godown_stock` SET `godown_id`='$inventory_name' , `material_id`='$material_name'  , `org_id`='$orgn_id' , status='1',`stock_qty`='$quantity',`created_on`='$created_on' ";
                    $result2=mysqli_query($con , $query2);
                }

                //Store stock date wise entry
                  $query_chk2="SELECT * FROM `prj_godown_stock_dtwise` WHERE `godown_id`='$inventory_name' AND `material_id`='$material_name'  and `org_id`='$orgn_id' and status='1' order by id desc LIMIT 1 ";
                  $result_chk2=mysqli_query($con , $query_chk2);
                  if(mysqli_num_rows($result_chk2) > 0) 
                  {
                    $row_chk2=mysqli_fetch_object($result_chk2);
                    $opening_stock=$row_chk2->closing_stock;
                    $closing_stock=$row_chk2->closing_stock+$quantity;

                    $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$inventory_name' , `material_id`='$material_name'  , `org_id`='$orgn_id' ,`date`='$entry_date',`status`='1',`stock_qty`='$quantity',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='0',`created_on`='$created_on' ";
                    $result2=mysqli_query($con , $query2);

                  }
                  else{
                    $opening_stock=0;
                    $closing_stock=$quantity;
                    $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$inventory_name' , `material_id`='$material_name'  , `org_id`='$orgn_id' ,`date`='$entry_date',`status`='1',`stock_qty`='$quantity',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='0',`created_on`='$created_on' ";
                    $result2=mysqli_query($con , $query2);
                  }
                  
                 
                 
                 //FOR NEW STORE TRANSUCTION TABLE
                  $url= $_SERVER['HTTP_HOST'];    
                  $url.= $_SERVER['REQUEST_URI'];   

                   $bodydata = '{
                    "transac_createdBy": "'.$_SESSION['ERP_SESS_ID'].'",
                    "transac_material": "'.$material_name.'",
                    "transac_date": "'.$entry_date.'",
                    "transac_receivedQty": "'.$quantity.'",
                    "transac_issuedQty": "0",
                    "transac_with": "NA",
                    "transac_withType": "NA",
                    "transac_withProject": "NA",
                    "transac_withSubProject": "NA",
                    "transac_withOrganisation": "NA",
                    "transac_store": "'.$inventory_name.'",
                    "transac_organisation": "'.$orgn_id.'",
                    "transac_project": "",
                    "transac_subProject": "",
                    "transac_refNo": "NA",
                    "transac_category": "Updaate Opening Stock",
                    "transac_materialRate": "'.$rate.'",
                    "transac_gst": "'.$gst.'",
                    "transac_amount": "'.$amnt.'",
                    "transac_raisedBy": "",
                    "transac_approvedBy": "",
                    "transac_createdFrom": "'.$url.'"
                  }';
                  
                  $data = json_decode($bodydata);
                             
                   $createdAt = date("Y-m-d h:i:sa");

                  $sql = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, 
                  `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, 
                  `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_materialRate`, 
                  `transac_gst`, `transac_amount`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                  VALUES ('$data->transac_material','$data->transac_date','$data->transac_receivedQty','$data->transac_issuedQty',
                  '$data->transac_with','$data->transac_withType','$data->transac_withProject','$data->transac_withSubProject','$data->transac_withOrganisation',
                  '$data->transac_store','$data->transac_organisation','$data->transac_project','$data->transac_subProject','$data->transac_refNo',
                  '$data->transac_category','$data->transac_materialRate','$data->transac_gst','$data->transac_amount',
                  '$data->transac_raisedBy','$data->transac_approvedBy','$data->transac_createdBy','$createdAt','$data->transac_createdFrom')";
                  
                  $stmt = mysqli_query($con, $sql);

                  //FOR NEW TRANSUCTION TABLE
                  

        }
    }

    if($sql) { 
        $msg="Stock entry added successfully."; 
    }
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
    $ed_id = $_GET['id'];
    $orgn_id = $_POST['orgn_id'];
    $material_name = mysqli_real_escape_string($con,$_POST['material_name']);
    $uom = mysqli_real_escape_string($con,$_POST['uom']);
    $ttl_amnt = mysqli_real_escape_string($con,$_POST['ttl_amnt']);
    $updated_on = date('Y-m-d H:i:s');
    $unique_id = $_POST['random'];
    $updated_by = $_SESSION['ERP_SESS_ID'];

    $upsql = mysqli_query($con,"UPDATE `prj_material_inventory` SET `unique_id`='$unique_id', `orgn_id` = '$orgn_id', `material_name`='$material_name',`uom`='$uom',`ttl_amnt`='$ttl_amnt',`updated_on`='$updated_on',`status`='1',`updated_by`='$updated_by' WHERE id = '$ed_id'");

    if($upsql){
        $delt = mysqli_query($con,"DELETE FROM prj_mtrl_inv_dtls WHERE unique_id = '$unique_id' ");

        $inv_name = count($_POST['inventory_name']);

        for($i=0; $i<$inv_name;$i++){

            $inventory_name = $_POST['inventory_name'][$i];
            $entry_date = $_POST['entry_date'][$i];
            $quantity = $_POST['quantity'][$i];
            $rate = $_POST['rate'][$i];
            $gst = $_POST['gst'][$i];
            $amnt = $_POST['amnt'][$i];

            $qry_ins = mysqli_query($con,"INSERT INTO `prj_mtrl_inv_dtls`(`unique_id`, `inventory_name`, `entry_date`, `quantity`, `rate`, `gst`, `amnt`) VALUES ('$unique_id','$inventory_name','$entry_date','$quantity','$rate','$gst','$amnt')");
        }

    }
    if($upsql) {    
        $msg="Updated Successfully.";
    }
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT x.*,z.`material_name`,z.`id` as mtid, y.* FROM `prj_material_inventory` x, `prj_material` z, `prj_organisation` y where x.`material_name` = z.`id` AND x.`orgn_id` = y.`id` AND x.`id`=".$id);
$row = mysqli_fetch_object($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Stock Entry :"; } else { echo "Add Stock Entry :" ;} ?> : Suryam Group</title>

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

        <!-- DATETIMEPICKER CDNs -->
                <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
                <!-- DATETIMEPICKER CDNs -->

        <!-- SELECTIZE CDN -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

         <!-- SELECTIZE CDN -->
        
        <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<style>
    label {
        text-align: center;
    }
    
    .glyphicon {
        line-height: 0 !important;
    }
</style>

<script>
$(document).ready(function() { 
    startclock ();
    $('#material_name,#inventory_name').selectize({
      sortField: 'text'
    });
});
</script>

<script>
    $(function() {
        $('#datetimepicker1').datetimepicker({
            format: 'YYYY-MM-DD'
        });
    });
</script>


 <script>
// Form Validation
$(document).ready(function(){
    
$("#prjsbmt").click(function(){
    
var material_name = $("#material_name").val();

// Checking for Blank Fields.

if(material_name ==''){
$('#material_name').css("border","2px solid #ec1313");
alert("Enter the Material Name");
$('#material_name').focus();
return false;
}
else {
    return true;
}

});
});

</script>

<script>
    $(document).ready(function() {
      $("#material_name").change(function() { 
        var material_id = $(this).val();
        if(material_id != "") {
          $.ajax({
           url:"getuom.php", 
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#uom").html(resp);
            }
          });
        } else {
          $("#uom").html("<p>NO RECORDS FOUND</p>");
        }
      });

      $("#gst").change(function(){
        var qty = $("#quantity").val();
        var rate = $("#rate").val();

        var gst = $(this).val();
        var mix = qty*rate;
        var clc = (mix*gst)/100;

        var ttl = (mix+clc).toFixed(2);

        $("#amnt").val(ttl);
      });
    });
</script>

<script>
    $(document).on("change", ".gsty", function() {
        var sum = 0;
        $(".qtyunit").each(function() {
            sum += +$(this).val();
        });
        $("#ttl_amnt").val(sum);
    });
</script>

<?php
    $new = "SELECT * FROM `prj_inventory` WHERE status ='1' ";
    $ress = mysqli_query($con,$new);
?>

<script>
      $(document).ready(function() {
        var x = 2;
        var y= 2;
        //var z= 2;
        $("#add_mtrl").click(function(e){ 
   
          $('#nw_tbl > tbody:last-child').append(

            '<tr>'
           
            +'<td> <select name="inventory_name[]" id="inventory_name'+x+'" data-id="'+x+'" class="form-control"><option value="">Select Godown Name</option><?php while ($fetinv = mysqli_fetch_object($ress)){echo '<option value="' . $fetinv->id .'">' . $fetinv->inventory_name.'</option>';} ?></select></td>'
            +' <td> <div class="input-group date" id="datetimepicker1'+x+'"><input type="text" class="form-control" name="entry_date[]" id="entry_date"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span> </span></div></td>'
            +'<td> <input type="text" name="quantity[]" id="quantity'+x+'" class="form-control"></td>'
            +'<td> <input type="text" name="rate[]" id="rate'+x+'" class="form-control"></td>'
            +'<td><select name="gst[]" id="gst'+x+'" class="form-control gsty"><option value="">Select GST</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></td>'
            +'<td><input type="text" name="amnt[]" id="amnt'+x+'" class="form-control qtyunit"></td>'
            +'<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
            +'</tr>');

            $('#inventory_name'+x).selectize({
              sortField: 'text'
            });
            $('#datetimepicker1'+x).datetimepicker({
                format: 'YYYY-MM-DD'
            });
            $('#gst'+x).change(function(){

                var z = x-1;
                var qty = $('#quantity'+z).val();
                var rate = $('#rate'+z).val();

                var gst = $(this).val();
                var mix = qty*rate;
                var clc = (mix*gst)/100;
                var ttl = (mix+clc).toFixed(2);

                $('#amnt'+z).val(ttl);
            });
                                       
        x++;  
        //z++;

    });

    $("#nw_tbl").on("click", "#rmv", function() {
    $(this).closest("tr").remove();

});

     });
    </script>


    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Materials in Inventory:"; } else { echo "Add Materials in Inventory :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick='javascript:location.href="mngmaterial_inventory.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>                 
                <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>  

                    <div class="col-lg-12">

                        <div class="col-lg-4">
                            <?php
                                $newm = "SELECT * FROM `prj_organisation` WHERE status ='1' ";
                                $resm = mysqli_query($con,$newm);
                            ?>

                            <div class="form-group">
                              <label for="orgn_id">Organisation Name</label>
                                <select name="orgn_id" id="orgn_id" class="form-control">
                                    <?php if (isset($_GET['id'])) { 
                                        echo "<option value='" . $row->id ."'>" . $row->organisation."</option>";
                                    } ?>
                                    <option value="">Select Organisation Name</option>
                                    <?php while ($fetnew = mysqli_fetch_array($resm)) { ?>
                                        <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['organisation']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <?php
                                $newm = "SELECT * FROM `prj_material` WHERE status ='1' ";
                                $resm = mysqli_query($con,$newm);
                            ?>

                            <div class="form-group">
                              <label for="material_name">Material Name</label>
                                <select name="material_name" id="material_name" class="form-control">
                                    <?php if (isset($_GET['id'])) { 
                                        echo "<option value='" . $row->mtid ."'>" . $row->material_name."</option>";
                                    } ?>
                                    <option value="">Select Material Name</option>
                                    <?php while ($fetnew = mysqli_fetch_array($resm)) { ?>
                                        <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['material_name']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-2" id="uom">              
                            <label for="uom">UOM</label>
                            <input type="text" name="uom" id="uom" value="<?php if(isset($_GET['id'])){ echo $row->uom;} ?>" class="form-control" readonly>
                        </div>

                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="sum">Total Amount</label>
                                <input type="text" name="ttl_amnt" id="ttl_amnt" class="form-control" readonly value="<?php if(isset($_GET['id'])){echo $row->ttl_amnt; } ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12" style="margin-top: 20px;">
                        <table class="table table-bordered table-hover table-responsive" style="border: 3px double darkgrey;" id="nw_tbl">
                            <thead>
                                <tr>
                                    <th style="width: 200px;">Godown Name</th>
                                    <th>Date</th>
                                    <th>Quantity</th>
                                    <th>Rate</th>
                                    <th>GST %</th>
                                    <th>Amount</th>
                                    <th>Operation</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if(!isset($_GET['id'])){ ?>
                                <tr>
                                    <td>
                                        <?php
                                            $new = "SELECT * FROM `prj_inventory` WHERE status ='1' ";
                                            $ress = mysqli_query($con,$new);
                                        ?>

                                        <select name="inventory_name[]" id="inventory_name" class="form-control">
                                            <option value="">Select Godown Name</option>
                                            <?php while ($fetinv = mysqli_fetch_object($ress)) { ?>
                                                <?php echo "<option value='" . $fetinv->id ."'>" . $fetinv->inventory_name."</option>";
                                            } ?>
                                        </select>
                                    </td>

                                    <td>
                                        <div class='input-group date' id='datetimepicker1'> 
                                            <input type="text" class="form-control" name="entry_date[]" id="entry_date" value="<?php if(isset($_GET['id'])) { echo $rowupd['received_date']; } ?>">                                                 
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span> 
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <input type="text" name="quantity[]" id="quantity" class="form-control">
                                    </td>

                                    <td>
                                        <input type="text" name="rate[]" id="rate" class="form-control">
                                    </td>

                                    <td>
                                        <select name="gst[]" id="gst" class="form-control gsty">
                                            <?php if (isset($_GET['id'])) { 
                                                echo "<option value='" . $row->id."'>" . $row->inventory_name."</option>";
                                            } ?>
                                            <option value="">Select GST</option>
                                            <option value="5">5%</option>
                                            <option value="12">12%</option>
                                            <option value="18">18%</option>
                                            <option value="28">28%</option>
                                        </select>
                                    </td>

                                    <td>
                                        <input type="text" name="amnt[]" id="amnt" class="form-control qtyunit">
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-success btn-xs" id="add_mtrl"><strong>+</strong></button>
                                    </td>
                                </tr>
                                <?php } ?>

                                <?php if(isset($_GET['id'])){ 
                                    $ft_id = $_GET['id'];
                                    $invm = mysqli_query($con,"SELECT y.*, z.`inventory_name`, z.`id` as invid FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y, `prj_inventory` z WHERE x.`id` = '$ft_id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = z.`id` ");
                                    $k = 1;
                                    while($ft_inv = mysqli_fetch_object($invm)){
                                ?>

                                <script>
                                    $(document).ready(function(){
                                        var mx = '<?php echo $k; ?>';
                                    
                                        $('#quantity'+mx).keyup(function(){
                                            var qty = $('#quantity'+mx).val();
                                            var rate = $('#rate'+mx).val();
                                            var gst = $('#gst'+mx).val();
                                            var mix = qty*rate;
                                            var clc = (mix*gst)/100;
                                            var ttl = (mix+clc).toFixed(2);
                                            $('#amnt'+mx).val(ttl);
                                            var sum = 0;
                                            $(".qtyunit").each(function() {
                                                sum += +$(this).val();
                                            });
                                            $("#ttl_amnt").val(sum);
                                        });

                                        $('#rate'+mx).keyup(function(){
                                            var qty = $('#quantity'+mx).val();
                                            var rate = $('#rate'+mx).val();
                                            var gst = $('#gst'+mx).val();
                                            var mix = qty*rate;
                                            var clc = (mix*gst)/100;
                                            var ttl = (mix+clc).toFixed(2);
                                            $('#amnt'+mx).val(ttl);
                                            var sum = 0;
                                            $(".qtyunit").each(function() {
                                                sum += +$(this).val();
                                            });
                                            $("#ttl_amnt").val(sum);
                                        });

                                        $('#gst'+mx).change(function(){
                                            var qty = $('#quantity'+mx).val();
                                            var rate = $('#rate'+mx).val();
                                            var gst = $('#gst'+mx).val();
                                            var mix = qty*rate;
                                            var clc = (mix*gst)/100;
                                            var ttl = (mix+clc).toFixed(2);
                                            $('#amnt'+mx).val(ttl);
                                            var sum = 0;
                                            $(".qtyunit").each(function() {
                                                sum += +$(this).val();
                                            });
                                            $("#ttl_amnt").val(sum);
                                        });
                                    });
                                </script>

                                    <tr>
                                    <td>
                                        <?php
                                            $new = "SELECT * FROM `prj_inventory` WHERE status ='1' ";
                                            $ress = mysqli_query($con,$new);
                                        ?>

                                        <select name="inventory_name[]" id="inventory_name" class="form-control">
                                            <?php echo "<option value='" . $ft_inv->invid ."'>" . $ft_inv->inventory_name."</option>"; ?>
                                            <option value="">Select Godown Name</option>
                                            <?php while ($fetinv = mysqli_fetch_object($ress)) { ?>
                                                <?php echo "<option value='" . $fetinv->id ."'>" . $fetinv->inventory_name."</option>";
                                            } ?>
                                        </select>
                                    </td>

                                    <td>
                                        <div class='input-group date' id='datetimepicker1'> 
                                            <input type="text" class="form-control" name="entry_date[]" id="entry_date" value="<?php echo $ft_inv->entry_date; ?>">                                                 
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span> 
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <input type="text" name="quantity[]" id="quantity<?php echo $k; ?>" class="form-control" value="<?php echo $ft_inv->quantity; ?>" onkeyup="calcute();">
                                        <input type="hidden" name="random" id="random" value="<?php echo $row->unique_id; ?>">
                                    </td>

                                    <td>
                                        <input type="text" name="rate[]" id="rate<?php echo $k; ?>" class="form-control" value="<?php echo $ft_inv->rate; ?>">
                                    </td>

                                    <td>
                                        <select name="gst[]" id="gst<?php echo $k; ?>" class="form-control gsty">
                                            <?php echo "<option value='" . $ft_inv->gst."'>" . $ft_inv->gst."</option>"; ?>
                                            <option value="">Select GST</option>
                                            <option value="5">5%</option>
                                            <option value="12">12%</option>
                                            <option value="18">18%</option>
                                            <option value="28">28%</option>
                                        </select>
                                    </td>

                                    <td>
                                        <input type="text" name="amnt[]" id="amnt<?php echo $k; ?>" class="form-control qtyunit" value="<?php echo $ft_inv->amnt; ?>">
                                    </td>

                                    <td>
                                        <?php if($k>1) {?>
                                            <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>
                                        <?php } else{?>
                                            <button type="button" class="btn btn-success btn-xs" id="add_mtrl"><strong>+</strong></button>
                                         <?php } ?>
                                    </td>
                                </tr>
                                <?php $k++; } } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-lg-12" style="float: right;">
                        <div class="form-group">
                            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                        </div>           
                    </div>
                </fieldset> 
                    </form>
                
                <p style="padding-top:20px;">&nbsp;</p>
                            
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
