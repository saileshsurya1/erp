<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_REQUEST['bill_id'])){
  $bill_id = $_REQUEST['bill_id'];
 $unique =  $_REQUEST['unique'];
  $org_id = $_REQUEST['orgn'];
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Deduction Followup:" ;} ?> : Suryam Group</title>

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
    
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<?php 
  $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
  $efq=mysqli_query($con,$eq); 
?>

<style>
  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
.heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
.heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
.content-quality{float:left;width:193px;}
.content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
.content-quality p span{display:block;}
.tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
.tabtop .active a:before{content:"♦";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
.tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
.tabtop .active a:hover{color:#fff !important;}
.tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
.margin-tops{margin-top:30px;}
.tabtop li a:last-child{padding:10px 22px;}
.thbada{padding:10px 28px !important;}
section p{font-family:'Lato', sans-serif;}
.margin-tops4{margin-top:20px;}
.tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
.services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
.services a:hover{color:#000;}
.services h1{margin-top:0px !important;}
.heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>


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
                        <h4 class="page-header">COLLECTION REPORT</h4>
                        <?php
                        $sql_orgn = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org_id'");
                        $fetch_orgn = mysqli_fetch_object($sql_orgn);
                        ?>
                        <h5  style="text-align:center;"><b><?php echo $fetch_orgn->organisation;?><b></h5>
                          <span style="float:right;">
        <button onClick='history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
      </span>
                    </div>
                    <!-- /.col-lg-12 -->

                </div>
       
         
                <!-- /.row -->
                <div class="row">
                  
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <?php
        $sql = mysqli_query($con,"SELECT x.*,y.pname,z.spname FROM prj_billprint x,prj_project y,prj_subproject z WHERE x.id=' $bill_id' AND x.project_id=y.id AND x.sp_id=z.id");
        $fetch = mysqli_fetch_object($sql);
        ?>
          
        <p style="padding-top:20px;">&nbsp;</p>
        <div class="col-lg-12">
          <div  class="col-lg-6">
            <h5>Project:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch->pname;?></h5>
          
          
            <h5>Subproject:&nbsp;&nbsp;<?php echo $fetch->spname;?></h5>
          
          
            <h5>Client:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch->client_name;?></h5>
          
          
            <h5>State:</h5>
          
    </div>
        
         <div class="col-lg-6">
          
            <h5>Bill No:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fetch->id;?></h5>
         
          
            <?php
            if($fetch->bill_type != '3'){

              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$bill_id'");
            }else{
              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$bill_id'");
            }
              $fetch_total = mysqli_fetch_object($sql_total);
              $total_amt = $fetch_total->sum_amt;
              $total_gst_vlu = $fetch_total->sum_gst_amt;
              $total_basic_vlu = $total_amt - $total_gst_vlu;
             
            ?>
            <h5>Bill Value:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $total_amt;?></h5>
         
          
            <h5>Bill ACPTD:&nbsp;&nbsp;<?php echo $total_amt;?></h5>
         
          
             <?php
            $sql_coll_amt = mysqli_query($con,"SELECT coll_amount FROM coll_collection  WHERE bill_id='$bill_id' AND unique_id='$unique'");
           $fetch_coll_amt = mysqli_fetch_object($sql_coll_amt);
            ?> 
            <h5>COLL AMT:&nbsp;&nbsp;&nbsp;<?php echo $fetch_coll_amt->coll_amount;?></h5>
      
        </div>
        <div class="col-lg-12">
           <div class="col-lg-6">
        <!--   <h4>Non Collectable Deduction&nbsp;&nbsp;&nbsp;Amount</h4>
          <?php
          $sql_non_cllt = mysqli_query($con,"SELECT x.non_collt_deduction,x.amount,y.subtypenm FROM coll_non_cllt_deduction x,fin_grouping_subtype y  WHERE  x.unique_id='$unique' AND x.non_collt_deduction=y.id");
          while($fetch_non_cllt =  mysqli_fetch_object($sql_non_cllt)){ 
            echo $fetch_non_cllt->subtypenm." ".$fetch_non_cllt->amount."<br>";
          }
          ?> -->
          <table class="table table-striped">
            <thead>
              <tr>
              <th>NON COLLECTABLE DEDUCTION</th>
               <th>AMOUNT</th>
             </tr>
            </thead>
            <tbody>
              <?php
          $sql_non_cllt = mysqli_query($con,"SELECT x.non_collt_deduction,x.amount,y.subtypenm FROM coll_non_cllt_deduction x,fin_grouping_subtype y  WHERE  x.unique_id='$unique' AND x.non_collt_deduction=y.id");
           while($fetch_non_cllt =  mysqli_fetch_object($sql_non_cllt)){ ?>
            <tr>
              <td><?php echo $fetch_non_cllt->subtypenm;?></td>
              <td><?php echo $fetch_non_cllt->amount;?></td>
            </tr>

          <?php }?>
            </tbody>
          </table>
          
        </div>
        <div class="col-lg-6">
         <!--  <h4>Collectable Deduction</h4>
           <?php
          $sql_cllt = mysqli_query($con,"SELECT x.amount,x.collt_deduction,y.subtypenm FROM coll_cllt_deduction x,fin_grouping_subtype y  WHERE  x.unique_id='$unique' AND x.collt_deduction=y.id");
          while($fetch_cllt =  mysqli_fetch_object($sql_cllt)){ 
            echo $fetch_cllt->subtypenm."<br>";
          }
          ?> -->
              <table class="table table-striped">
            <thead>
              <tr>
              <th>COLLECTABLE DEDUCTION</th>
               <th>AMOUNT</th>
             </tr>
            </thead>
            <tbody>
              <?php
           $sql_cllt = mysqli_query($con,"SELECT x.amount,x.collt_deduction,y.subtypenm FROM coll_cllt_deduction x,fin_grouping_subtype y  WHERE  x.unique_id='$unique' AND x.collt_deduction=y.id");
           while($fetch_cllt =  mysqli_fetch_object($sql_cllt)){ ?>
            <tr>
              <td><?php echo  $fetch_cllt->subtypenm;?></td>
              <td><?php echo  $fetch_cllt->amount;?></td>
            </tr>

          <?php }?>
            </tbody>
          </table>
          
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
    
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>

