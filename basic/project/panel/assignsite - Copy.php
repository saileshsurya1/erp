<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['sitesbmt'])) // Add query
{
    $id = $_GET['id'];
    $created_on = date('Y-m-d H:i:s');
    $random = rand(100000,999999);
    $sites = count($_POST['site_name']);
    for ($i=0; $i < $sites ; $i++) { 
        $did = $_POST['did'][$i];
        $bid = $_POST['bid'][$i];
        $gid = $_POST['gid'][$i];
        $vid = $_POST['vid'][$i];
        $site_name = $_POST['site_name'][$i];
        $site_incharge = $_POST['site_incharge'][$i];
        $vendor_id = $_POST['vendor_id'][$i];

        $ins = "INSERT INTO `prj_site_assign` (`did` ,`bid`, `gid`, `vid`, `site_name`, `project_id`, `site_incharge`, `vendor_id`, `created_on`, `unique_id`, `status`) VALUES ('$did' ,'$bid', '$gid', '$vid','$site_name', '$id', '$site_incharge', '$vendor_id', '$created_on', '$random', '1')";
        $sql = mysqli_query($con,$ins);

        $newins = "INSERT INTO `prj_site_percent` (`site_name`, `project_id`, `value`, `created_on`, `status`) VALUES ('$site_name', '$id', '0', '$created_on', '1')";
        $newsql = mysqli_query($con,$newins);
    }

    if ($sql) {
        $msg="Site Assigned Successfully.";
        header( "refresh:3;url=view_orders.php" );
    }
}
?>

<?php

if(isset($_POST['upsitesbmt'])) // Add query
{

    $delete1 = mysqli_query($con, "DELETE FROM `prj_site_assign` WHERE `project_id` = '$_GET[site_id]'");
    $delete2 = mysqli_query($con, "DELETE FROM `prj_site_percent` WHERE `project_id` = '$_GET[site_id]'");

    $id = $_GET['site_id'];
    $sites = count($_POST['site_name']);
    for ($i=0; $i < $sites ; $i++) { 
        $did = $_POST['did'][$i];
        $bid = $_POST['bid'][$i];
        $gid = $_POST['gid'][$i];
        $vid = $_POST['vid'][$i];
        $site_name = $_POST['site_name'][$i];
        $site_incharge = $_POST['site_incharge'][$i];
        $vendor_id = $_POST['vendor_id'][$i];
        $created_on = date('Y-m-d H:i:s');
        $random = $_POST['uniid'];

        $ins = "INSERT INTO `prj_site_assign` (`did` ,`bid`, `gid`, `vid`, `site_name`, `project_id`, `site_incharge`, `vendor_id`, `created_on`, `unique_id`, `status`) VALUES ('$did' ,'$bid', '$gid', '$vid','$site_name', '$id', '$site_incharge', '$vendor_id', '$created_on', '$random', '1')";
        $sql = mysqli_query($con,$ins);

        $newins = "INSERT INTO `prj_site_percent` (`site_name`, `project_id`, `value`, `created_on`, `status`) VALUES ('$site_name', '$id', '0', '$created_on', '1')";
        $newsql = mysqli_query($con,$newins);
    }

    if ($sql) {
        $msg="Site Updated Successfully.";
       // header( "refresh:3;url=view_orders.php" );
    }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Site Assign :"; } else { echo "Site Assign :" ;} ?> Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="images/favicon.png" />

        <style>
            label{
                text-align: center;
            }
        </style>
        
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
        
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
    $(document).ready(function() { 
      startclock ();
    })
</script>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $prjqry = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y, `prj_project` z WHERE y.id = $id AND y.project_name = z.id AND x.project_id = y.project_name AND x.`status`='1'"; 
    $fetprjqry=mysqli_query($con,$prjqry);
}
else{
    $id = $_GET['site_id'];
    $prjqry = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y, `prj_project` z WHERE y.id = $id AND y.project_name = z.id AND x.project_id = y.project_name AND x.`status`='1'"; 
    $fetprjqry=mysqli_query($con,$prjqry);
}
?>

<?php 
    if(isset($_GET['id'])){ ?>

<?php
    $sel = "SELECT * from mstr_emp WHERE status= '1'";
    $res = mysqli_query($con,$sel);

    $pride = $_GET['id'];
    $sitenewd = mysqli_query($con, "SELECT DISTINCT y.`distname`, y.`id` as did FROM `prj_order_add` x, `prj_district` y, `prj_order` z WHERE x.did = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id` ");

    //$sitenewd = mysqli_query($con, "SELECT DISTINCT y.`distname`, y.`id` as did FROM `prj_order_add` x, `prj_district` y WHERE x.did = y.id ");

    $sitenew = mysqli_query($con, "SELECT DISTINCT y.`blockname`, y.`id` as bid FROM `prj_order_add` x, `prj_block` y, `prj_order` z WHERE x.bid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    $sitenewg = mysqli_query($con, "SELECT DISTINCT y.`gpname`, y.`id` as gid FROM `prj_order_add` x, `prj_gpanchayat` y, `prj_order` z WHERE x.gid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    $sitenewv = mysqli_query($con, "SELECT DISTINCT y.`villagename`, y.`id` as vid FROM `prj_order_add` x, `prj_village` y, `prj_order` z WHERE x.vid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    $sitenewh = mysqli_query($con, "SELECT DISTINCT x.`habitatname` FROM `prj_order_add` x, `prj_order` z WHERE z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    
    $selv = "SELECT * from prj_vendor WHERE status= '1'";
    $resv = mysqli_query($con,$selv); 
                                

?>
<script>
    $(document).ready(function() {
    var max_fields      = 200; //Maximum input boxes allowed
    var wrapper         = $(".fieldSite"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initial text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault(); 
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendsite" style="margin-top:20px;padding-top:20px;border: 2px dashed darkgrey;"><div class="col-lg-2"><div class="form-group"><label for="distname">District Name</label><select name="did[]" id="did" class="form-control" required><option value="">--Select District--</option><?php while($fetchsite = mysqli_fetch_object($sitenewd)){echo '<option value="' . $fetchsite->did .'">' . $fetchsite->distname.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="blockname">Block Name</label><select name="bid[]" id="bid" class="form-control" required><option value="">--Select Block--</option><?php while($fetchsite = mysqli_fetch_object($sitenew)){echo '<option value="' . $fetchsite->bid .'">' . $fetchsite->blockname.'</option>';} ?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="gpname">Grama Panchayat Name</label><select name="gid[]" id="gid" class="form-control" required><option value="">--Select Grampanchayat--</option><?php while($fetchsiteg = mysqli_fetch_object($sitenewg)){echo '<option value="' . $fetchsiteg->gid .'">' . $fetchsiteg->gpname.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="villagename">Village Name</label><select name="vid[]" id="vid" class="form-control" required><option value="">--Select Village--</option><?php while($fetchsitev = mysqli_fetch_object($sitenewv)){echo '<option value="' . $fetchsitev->vid .'">' . $fetchsitev->villagename.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="site_name">Site Name/Habitation</label><select name="site_name[]" id="site_name" class="form-control" required><option value="">--Select Site--</option><?php while($fetchsiteh = mysqli_fetch_object($sitenewh)){echo '<option value="' . $fetchsiteh->habitatname .'">' . $fetchsiteh->habitatname.'</option>';} ?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="site_incharge">Site Incharge</label><select name="site_incharge[]" id="site_incharge" class="form-control"><option value="">Select Site Incharge</option><?php while ($row = mysqli_fetch_object($res)) { echo '<option value="'.$row->id.'">' . $row->fullname .'</option>';} ?></select></div></div><div class="col-lg-4"><div class="form-group"><label for="vendor_id">Vendor Name</label><select name="vendor_id[]" id="vendor_id" class="form-control"><option value="">Select Vendor</option><?php while ($rowv = mysqli_fetch_object($resv)) { echo '<option value="' . $rowv->id.'">' . $rowv->vendor_name.'</option>';} ?></select></div></div><button id="addrem" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        //alert("HELLO");
        e.preventDefault(); 
        $(this).parent('.appendsite').remove(); x--;
    });
});
    
</script>
<?php } ?>

<script>
    // Form Validation
    $(document).ready(function(){
        
    $("#vendorsbmt").click(function(){
        
    var vendor_name = $("#vendor_name").val();
    var vendor_qty = $("#vendor_qty").val();

    //sDate = new Date(sdate); // For validating which date is greater than.
    //cDate = new Date(cdate); // For validating which date is greater than.

    // Checking for Blank Fields.

    if( vendor_name ==''){
    $('#vendor_name').css("border","2px solid #ec1313");
    alert("Select Vendor Name");
    $('#vendor_name').focus();
    return false;
    }
    else if( vendor_qty ==''){
    $('#vendor_name').css("border","1px solid #D3D3D3");

    $('#vendor_qty').css("border","2px solid #ec1313");
    alert("Enter Quantity");
    $('#vendor_qty').focus();
    return false;
    }
    else {
        return true;
    }

    });
    });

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Site Assign :"; } else { echo "Site Assign :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>
                <?php
                    $pr_ide = $_GET['id'];
                    $pque = mysqli_query($con,"SELECT y.`pname` FROM `prj_order` x, `prj_project` y WHERE x.`id` = $pr_ide AND x.`project_name` = y.`id` ");
                    $prjct_nm = mysqli_fetch_object($pque);
                ?>
                <center><h5><b>Project Name: <?php echo $prjct_nm->pname; ?></b></h5></center>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <!-- <span style="float:right;">
                    <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
                </span> --> 
                
                <span style="float:right;">
                    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>

                <?php 
                    if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
                ?>
            <form name="form" method="post" class="forms-sample">
                <fieldset style="margin-top: 40px;">
                    <div class="fieldSite">
                    <?php if(!isset($_GET['site_id'])){ ?>
                        <div class="col-lg-12" style="padding-top:20px;border: 2px dashed darkgrey;">
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="district">District Name</label>
                                    <select name="did[]" id="did" class="form-control" required>
                                        <option value="">--Select District--</option>
                                        <?php
                                        $pride = $_GET['id'];
                                        $sitenew = mysqli_query($con, "SELECT DISTINCT y.`distname`, y.`id` as did FROM `prj_order_add` x, `prj_district` y, `prj_order` z WHERE x.did = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id` ");
                                        while($fetchsited = mysqli_fetch_object($sitenew)){
                                            echo "<option value='" . $fetchsited->did ."'>" . $fetchsited->distname."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="blockname">Block Name</label>
                                    <select name="bid[]" id="bid" class="form-control" required>
                                        <option value="">--Select Block--</option>
                                        <?php
                                        $sitenew = mysqli_query($con, "SELECT DISTINCT y.`blockname`, y.`id` as bid FROM `prj_order_add` x, `prj_block` y, `prj_order` z WHERE x.bid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id` ");
                                        while($fetchsite = mysqli_fetch_object($sitenew)){
                                            echo "<option value='" . $fetchsite->bid ."'>" . $fetchsite->blockname."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="gpname">Grama Panchayat Name</label>
                                    <select name="gid[]" id="gid" class="form-control" required>
                                       <option value="">--Select Grampanchayat--</option>
                                       <?php
                                       $sitenew = mysqli_query($con, "SELECT DISTINCT y.`gpname`, y.`id` as gid FROM `prj_order_add` x, `prj_gpanchayat` y, `prj_order` z WHERE x.gid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
                                        while($fetchsiteg = mysqli_fetch_object($sitenew)){
                                            echo "<option value='" . $fetchsiteg->gid ."'>" . $fetchsiteg->gpname."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="villagename">Village Name</label>
                                    <select name="vid[]" id="vid" class="form-control" required>
                                        <option value="">--Select Village--</option>
                                        <?php
                                        $sitenew = mysqli_query($con, "SELECT DISTINCT y.`villagename`, y.`id` as vid FROM `prj_order_add` x, `prj_village` y, `prj_order` z WHERE x.vid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
                                        while($fetchsitev = mysqli_fetch_object($sitenew)){
                                            echo "<option value='" . $fetchsitev->vid ."'>" . $fetchsitev->villagename."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="site_name">Site Name/Habitation</label>
                                    <select name="site_name[]" id="site_name" class="form-control" required>
                                        <option value="">--Select Site--</option>
                                        <?php
                                        $sitenew = mysqli_query($con, "SELECT DISTINCT x.`habitatname` FROM `prj_order_add` x, `prj_order` z WHERE z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
                                        while($fetchsiteh = mysqli_fetch_object($sitenew)){
                                            echo "<option value='" . $fetchsiteh->habitatname ."'>" . $fetchsiteh->habitatname."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <?php
                                    $sel = "SELECT * from mstr_emp WHERE status= '1'";
                                    $res = mysqli_query($con,$sel); 
                                ?>
                                <div class="form-group">
                                    <label for="site_incharge">Site Incharge</label>
                                    <select name="site_incharge[]" id="site_incharge" class="form-control">
                                        <option value="">Select Site Incharge</option>
                                        <?php while ($row = mysqli_fetch_array($res)) { ?>
                                            <?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <?php
                                    $sel = "SELECT * from prj_vendor WHERE status= '1'";
                                    $res = mysqli_query($con,$sel); 
                                ?>
                                <div class="form-group">
                                    <label for="vendor_id">Vendor Name</label>
                                    <select name="vendor_id[]" id="vendor_id" class="form-control">
                                        <option value="">Select Vendor</option>
                                        <?php while ($row = mysqli_fetch_array($res)) { ?>
                                            <?php echo "<option value='" . $row['id'] ."'>" . $row['vendor_name']."</option>";
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2" style="margin-top: 10px;">
                                <div class="form-group" id="addv"><br>
                                    <button id="addrem" class="btn btn-xs btn-primary addv">+</button>
                                </div><br>
                            </div>
                        </div>
                    <?php } ?>

<?php if(isset($_GET['site_id'])){ ?>

                    <div class="col-lg-2" style="margin-top: 10px;">
                        <div class="form-group" id="addv"><br>
                            <button id="addrem" class="btn btn-xs btn-primary addv">+</button>
                        </div><br>
                    </div>

                    <?php
    $sel = "SELECT * from mstr_emp WHERE status= '1'";
    $res = mysqli_query($con,$sel);

    $pride = $_GET['site_id'];
    $sitenewd = mysqli_query($con, "SELECT DISTINCT y.`distname`, y.`id` as did FROM `prj_order_add` x, `prj_district` y, `prj_order` z WHERE x.did = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id` ");

    //$sitenewd = mysqli_query($con, "SELECT DISTINCT y.`distname`, y.`id` as did FROM `prj_order_add` x, `prj_district` y WHERE x.did = y.id ");

    $sitenew = mysqli_query($con, "SELECT DISTINCT y.`blockname`, y.`id` as bid FROM `prj_order_add` x, `prj_block` y, `prj_order` z WHERE x.bid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    $sitenewg = mysqli_query($con, "SELECT DISTINCT y.`gpname`, y.`id` as gid FROM `prj_order_add` x, `prj_gpanchayat` y, `prj_order` z WHERE x.gid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    $sitenewv = mysqli_query($con, "SELECT DISTINCT y.`villagename`, y.`id` as vid FROM `prj_order_add` x, `prj_village` y, `prj_order` z WHERE x.vid = y.id AND z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    $sitenewh = mysqli_query($con, "SELECT DISTINCT x.`habitatname` FROM `prj_order_add` x, `prj_order` z WHERE z.`id` = $pride AND x.`unique_id` = z.`unique_id`");
    
    $selv = "SELECT * from prj_vendor WHERE status= '1'";
    $resv = mysqli_query($con,$selv); 
                                

?>
<script>
    $(document).ready(function() {
    var max_fields      = 200; //Maximum input boxes allowed
    var wrapper         = $(".fieldSite"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initial text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault(); 
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendsite" style="margin-top:20px;padding-top:20px;border: 2px dashed darkgrey;"><div class="col-lg-2"><div class="form-group"><label for="distname">District Name</label><select name="did[]" id="did" class="form-control" required><option value="">--Select District--</option><?php while($fetchsite = mysqli_fetch_object($sitenewd)){echo '<option value="' . $fetchsite->did .'">' . $fetchsite->distname.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="blockname">Block Name</label><select name="bid[]" id="bid" class="form-control" required><option value="">--Select Block--</option><?php while($fetchsite = mysqli_fetch_object($sitenew)){echo '<option value="' . $fetchsite->bid .'">' . $fetchsite->blockname.'</option>';} ?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="gpname">Grama Panchayat Name</label><select name="gid[]" id="gid" class="form-control" required><option value="">--Select Grampanchayat--</option><?php while($fetchsiteg = mysqli_fetch_object($sitenewg)){echo '<option value="' . $fetchsiteg->gid .'">' . $fetchsiteg->gpname.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="villagename">Village Name</label><select name="vid[]" id="vid" class="form-control" required><option value="">--Select Village--</option><?php while($fetchsitev = mysqli_fetch_object($sitenewv)){echo '<option value="' . $fetchsitev->vid .'">' . $fetchsitev->villagename.'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="site_name">Site Name/Habitation</label><select name="site_name[]" id="site_name" class="form-control" required><option value="">--Select Site--</option><?php while($fetchsiteh = mysqli_fetch_object($sitenewh)){echo '<option value="' . $fetchsiteh->habitatname .'">' . $fetchsiteh->habitatname.'</option>';} ?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="site_incharge">Site Incharge</label><select name="site_incharge[]" id="site_incharge" class="form-control"><option value="">Select Site Incharge</option><?php while ($row = mysqli_fetch_object($res)) { echo '<option value="'.$row->id.'">' . $row->fullname .'</option>';} ?></select></div></div><div class="col-lg-4"><div class="form-group"><label for="vendor_id">Vendor Name</label><select name="vendor_id[]" id="vendor_id" class="form-control"><option value="">Select Vendor</option><?php while ($rowv = mysqli_fetch_object($resv)) { echo '<option value="' . $rowv->id.'">' . $rowv->vendor_name.'</option>';} ?></select></div></div><button id="addrem" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        //alert("HELLO");
        e.preventDefault(); 
        $(this).parent('.appendsite').remove(); x--;
    });
});
    
</script>

<?php 
                            
        $ide = $_GET['site_id'];
        $fetch = mysqli_query($con,"SELECT x.*, z.`fullname`, z.`id` as pid, a.`blockname`,a.`id` as bid, b.`gpname`,b.`id` as gid, c.`villagename`,c.`id` as vid, d.`distname`, d.`id` as did, e.vendor_name,e.id as veid FROM `prj_site_assign` x, `mstr_emp` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_district` d, `prj_vendor` e WHERE x.`project_id` = $ide AND x.`bid` = a.`id` AND x.`gid` = b.`id` AND x.`vid` = c.`id` AND x.`did` = d.`id` AND x.`site_incharge` = z.`id` AND x.vendor_id = e.id AND x.`status` = '1'");
         $m = 1;                                   
                                                
        $cnt_rows = mysqli_num_rows($fetch);

    }

    if (isset($_GET['site_id'])){for ($i=0; $i<$cnt_rows; $i++) {    

        $fetchall = mysqli_fetch_object($fetch);                        
?>



                    <div class="col-lg-12 appendsite">
                        <input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id;  ?>">
                        <div class="col-lg-2">              
                            <div class="form-group">
                                <label for="distname">District Name</label>
                                <select name="did[]" id="did" class="form-control" required>
                                    <?php echo "<option value='" . $fetchall->did ."'>" . $fetchall->distname."</option>";
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">              
                            <div class="form-group">
                                <label for="blockname">Block Name</label>
                                <select name="bid[]" id="bid" class="form-control" required>
                                    <?php echo "<option value='" . $fetchall->bid ."'>" . $fetchall->blockname."</option>";
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="gpname">Grama Panchayat Name</label>
                                <select name="gid[]" id="gid" class="form-control" required>
                                   <?php echo "<option value='" . $fetchall->gid ."'>" . $fetchall->gpname."</option>";
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="villagename">Village Name</label>
                                <select name="vid[]" id="vid" class="form-control" required>
                                    <?php echo "<option value='" . $fetchall->vid ."'>" . $fetchall->villagename."</option>";
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="site_name">Site Name</label>
                                <input type="text" name="site_name[]" id="site_name" class="form-control" value="<?php echo $fetchall->site_name;  ?>">
                            </div>
                        </div>
                        
                        <div class="col-lg-3">
                            <?php
                                $sel = "SELECT * from mstr_emp WHERE status= '1'";
                                $res = mysqli_query($con,$sel); 
                            ?>
                            <div class="form-group">
                                <label for="site_incharge">Site Incharge</label>
                                <select name="site_incharge[]" id="site_incharge" class="form-control">
                                    <?php echo "<option value='" . $fetchall->pid ."'>" . $fetchall->fullname."</option>";
                                    ?>
                                    <option value="">Select Site Incharge</option>
                                    <?php while ($row = mysqli_fetch_array($res)) { ?>
                                        <?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-3">
                                <?php
                                    $sel = "SELECT * from prj_vendor WHERE status= '1'";
                                    $res = mysqli_query($con,$sel); 
                                ?>
                                <div class="form-group">
                                    <label for="vendor_id">Vendor Name</label>
                                    <select name="vendor_id[]" id="vendor_id" class="form-control">
                                        <?php echo "<option value='" . $fetchall->veid ."'>" . $fetchall->vendor_name."</option>";
                                        ?>
                                        <option value="">Select Vendor</option>
                                        <?php while ($row = mysqli_fetch_array($res)) { ?>
                                            <?php echo "<option value='" . $row['id'] ."'>" . $row['vendor_name']."</option>";
                                        } ?>
                                    </select>
                                </div>
                            </div>
                        <?php if($m>1) { ?>
                            <button id="remove" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button>
                        <?php } ?>
                        <input type='hidden' value='<?php echo $fetchall->id; ?>' name='s_id[]'>
                        
                    </div>

            <?php $m++; } } ?>

                    </div>
                </fieldset>

                <div class="col-lg-12" style="margin-top: 30px;">
                   <input type="submit" name="<?php if(isset($_GET['site_id'])){echo "upsitesbmt";} else{echo "sitesbmt";}?>" id="sitesbmt"
                   value="<?php if(isset($_GET['site_id'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                </div>                              
            </form>
                <p style="padding-top:20px;">&nbsp;</p>
                            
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
