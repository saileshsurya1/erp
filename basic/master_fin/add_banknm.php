<?php 
    require_once('../auth.php'); 
    require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
    require_once('../config.php'); 
?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Listing Page>
    # Page Name: mng_bankname.php <self page name>
    # About Page: This page For Listing Page Of Bank Name.
            
    # Creation By: Reemarani Prusty <who created the page>
    # Creation Date: 2021-11-13 <page creation date>
    
    # Modification By: Gayatri Gochhayat <who modify the page>
    # Modification Date: 2022-09-06 <page modification date>
    
    # Linked Page(s): add_banknm.php <pages name that link with this page>
    # Database Tables: mst_fin_bankname.
     <tables name that link with this page>
    -->
<?php
    if(isset($_POST['banknm'])) // Add query
    {
        $bnkname = mysqli_real_escape_string($con,$_POST['bnkname']);
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $result = mysqli_query($con, "SELECT * FROM `fin_bankname`  WHERE bankname LIKE '%$bnkname%'");
        if ((mysqli_num_rows($result)) > 0 ) {
            $existmsg = "Bank Name Already Exists.";
        }else{
            $query="INSERT INTO `fin_bankname` (`bankname`, `created_by`, `created_on`, `status`) VALUES ('$bnkname','$created_by','$created_on','1')";
        
            $sql = mysqli_query($con , $query);
            if($sql) { 
            
            $msg="Bank Name Added Successfully."; 
            
            }
            else{
            
             $msg="Bank Name Can NOt Added Successfully.";  
            
            }
        }
    }
    ?>
<?php 
    if(isset($_POST['upbanknm'])) // Update query
    {
        $id = $_GET['id'];
        $bnkname = $_POST['bnkname'];
        
        $up="UPDATE `fin_bankname` SET `bankname`='$bnkname' WHERE `id`=".$id;
        
        $upsql = mysqli_query($con , $up);
        
        if($upsql) { 
        
        $msg="Bank Name Updated Successfully."; 
        
        }
        else{
           $msg="Bank Name Can Not Updated Successfully.";  
        }
    
    }
    ?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `fin_bankname` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Bank Name :"; } else { echo "Add Bank Name :" ;} ?> : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- autocomplete-->
        <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/themes/smoothness/jquery-ui.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
        <script>
            $(document).ready(function() { 
              startclock ();
            });
        </script>
        <script>
            // Form Validation
            $(document).ready(function(){
                $("#banknm").click(function(){
                    var bnknm = $("#bnkname").val();
                    var letters = /^[A-Za-z]+$/;
                    // Checking for Blank Fields.
                    if(bnknm ==''){
                        $("#bnknamemsg").html("! Enter the Bank Name");
                        $("#errorbnkname").show().delay(6000).fadeOut();
                        $('#bnkname').css("border","1px solid #ec1313");
                        $('#bnkname').focus();
                        return false;
                    }else if(!bnknm.match(letters)){
                        $("#bnknamemsg").html("! Please input alphabet characters only");
                        $("#errorbnkname").show().delay(6000).fadeOut();
                        $('#bnkname').css("border","1px solid #ec1313");
                        $('#bnkname').focus();
                        return false;
                    }else {
                        return true;
                    }
            
                });
            });
            $(function() {
                $("#bnkname").autocomplete({
                    source: "<?php echo SITE_URL; ?>/basic/master_fin/fetchbankData.php",
                    select: function( event, ui ) {
                        $("#bnkname").val(ui.item.id);
                    }
                });
            });
        </script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">
                <?php 
                    require_once('../header.php'); // include Header Portion
                    require_once('../menu.php'); // include Menu Portion 
                ?>
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Bank Name :"; } else { echo "Add Bank Name :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->  
                    <span style="float:right;">
                    <button onClick='javascript:location.href="mng_bankname.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                    </span>                 
                    <?php if (isset($msg)) {
                        echo "<i style=color:#33D15B;>" . $msg . "</i>";
                    } ?>
                     <?php if (isset($existmsg)) {
                        echo "<i style=color:#d19933;>" . $existmsg . "</i>";
                    } ?>
                    <form name="form" method="post" class="forms-sample">
                        <fieldset>
                            <legend>
                                <h5><b>&nbsp;</b></h5>
                            </legend>
                            <div class="col-lg-12">
                                <div class="col-lg-6">
                                    <div class="form-group"> 
                                        <label for="bnkname">Bank Name</label>
                                        <input type="text" name="bnkname" id="bnkname" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['bankname']; } ?>"  placeholder="Enter Bank Name" autocomplete="off">
                                        <div class="col-md-12" id="errorbnkname" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="bnknamemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <br><br>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        &nbsp; 
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbanknm"; } else { echo "banknm" ;} ?>" id="banknm" value="<?php if(isset($_GET['id'])) { echo "Update"; } else { echo "Add" ;} ?>" class="btn btn-success mr-2">&nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-success mr-2" onClick="window.location.reload();">Refresh</a>
                                    </div>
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
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
    </body>
</html>