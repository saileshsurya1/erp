<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_REQUEST['cllt_deduct'])){
  $cllt_deduct_id = $_REQUEST['cllt_deduct'];
  $cllt_name = $_REQUEST['cllt_name'];
  $frmdate = $_REQUEST['frm_dt'];
  $todate = $_REQUEST['to_dt'];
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
        <!-- <script src="../js/bootstrap.min.js"></script> -->
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>    
    
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>

  $(function () {

      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
</script>
<script>
$(document).ready(function() { 
  startclock ();
  $('#tblid').DataTable();
})
</script>
<style>
/* panel */ 
.panel {margin-top: 25px;}
.panel .panel-heading { padding: 5px 5px 0 5px;}
.panel .nav-tabs {border-bottom: none;}

/* inactive tabs */ 
.ss > li > a               { background-color: #f5f5f5; color: #676767; border-color: #dddddd; border-width: 1px; padding: 5px 15px; line-height: 2; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; }} 
.ss > li > a:active        { background-color: #f5f5f5; color: #676767;}
.ss > li > a:focus         { background-color: #f5f5f5; color: #676767;} 
.ss > li > a:hover         { background-color: #eeeeee; color: #676767; border-color: #dddddd;} 

/* active tabs */ 
.nav > li.active > a:hover  {color: #222222;} 


/* buttons */ 
/*.btn-default.btn-outline:active,
.btn-default.btn-outline:focus, 
.btn-default.btn-outline        { color: #676767; border-color: #676767; background-color: transparent; border-width: 2px; -webkit-transition: all 0.25s; -moz-transition: all 0.25s; transition: all 0.25s;}   
.btn-default.btn-outline:hover  { color: #000000; border-color: #000000; background-color: transparent; border-width: 2px; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; } */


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

            <h4 class="page-header">NON COLLECTABLE DEDUCTION DETAILS</h4>
            <?php
            $sql_orgn = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org_id'");
            $fetch_orgn = mysqli_fetch_object($sql_orgn);
            ?>
            <span style="float:right;">
      

            <a href='non_collectable_deduction.php' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
            </span>
            <h5 class="page-header" style="font-weight: bold;text-align:center;"><?php echo $fetch_orgn->organisation;?></h5>
                <form action="non_coll_deduction_details.php" method="get">
                    <div class="col-lg-3">
                    <div class="form-group">
                    <label for="amount">FROM DATE</label>
                    <div class='input-group datetimepicker1' id='datepicker1'> 
                    <input type="text" name="frm_dt" id="frm_dt" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php if(isset($_GET['frm_dt'])){echo $_GET['frm_dt'];}?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>

                    </div>
                    </div>
                    <div class="col-lg-3" >
                    <div class="form-group">
                    <label for="amount">TO DATE</label>
                    <div class='input-group datetimepicker1' id='datepicker2'> 
                    <input type="text" name="to_dt" id="to_dt" placeholder="To Date" class="form-control" autocomplete="off" value="<?php if(isset($_GET['to_dt'])){echo $_GET['to_dt'];}?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>

                    </div>

                    </div>
                        <input type="hidden" name="cllt_id" id="cllt_id" value="<?php  if(isset($_GET['cllt_id'])){echo $_GET['cllt_id'];}?>">

                        <input type="hidden" name="cllt_deduct" id="cllt_deduct" value="<?php  if(isset($_GET['cllt_deduct'])){echo $_GET['cllt_deduct'];}?>"> 

                        <input type="hidden" name="cllt_name" id="cllt_name" value="<?php  if(isset($_GET['cllt_name'])){echo $_GET['cllt_name'];}?>">
                        <input type="hidden" name="orgn" id="orgn" value="<?php  if(isset($_GET['orgn'])){echo $_GET['orgn'];}?>">
                    <div class="col-lg-2" style="padding-top: 10px;">    
                    <input name="submitd" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>      
                    </div>
                </form>

            </div>
                <!-- /.col-lg-12 -->

        </div>
       
                 
                <!-- /.row -->
        <div class="row">
                
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample">
        <fieldset>
                    <legend><h5><?php echo $cllt_name;?>:</h5></legend>  
                    <input type="hidden" name="cllt_d"  id="cllt_d" value="<?php echo $cllt_deduct_id ;?>">
        
        <div class="col-lg-12">
          
                <table class="table table-striped" id="tblid">
                <thead>
                  <tr>
                  <th>SL NO.</th>
                  <th>BILL DATE</th>
                  <th>BILL NO.</th>
                  <th>BILL TYPE</th>
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  <th>NONCOLLECTABLE DED</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND z.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql_r="SELECT x.amount,x.org_id,z.*,y.subtypenm,x.non_collt_deduction,x.id as dedid FROM coll_non_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.non_collt_deduction AND z.collection_approve='5' AND x.non_collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' $whr group by z.EI_invoice_no";
                  $sql1 = mysqli_query($con,$sql_r);
                  while($fetch1 = mysqli_fetch_object($sql1)){ 
                  if($fetch1->type==1){
                    $billprint="SELECT pd.dated,p.* FROM prj_billprint_ei p,prj_billprint_ei_dtl pd WHERE p.EI_inv_no=pd.EI_inv_no AND p.EI_inv_no='".$fetch1->EI_invoice_no."' AND p.collection_approve='5' AND p.final_coll_status='1' limit 0,1";
                  }else{
                    $billprint="SELECT * FROM coll_cmc_billprint_ei  WHERE EI_inv_no='".$fetch1->EI_invoice_no."' AND collection_approve='5' AND final_coll_status='1' limit 0,1";
                  }

                  $sql_deduction="SELECT SUM(x.amount) AS tot_amt,SUM(z.deduction) AS tot_deduction,SUM(z.cash_rcv) AS tot_cash_rcv FROM coll_non_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.non_collt_deduction AND z.collection_approve='5' AND x.non_collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' AND z.EI_invoice_no='$fetch1->EI_invoice_no' $whr";
                  $sql_deduct=mysqli_query($con,$sql_deduction);
                  $fetch2 = mysqli_fetch_object($sql_deduct);

                  
                  $sql=mysqli_query($con,$billprint);
                  while($fetch = mysqli_fetch_object($sql)){ 
                  $client_name = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$fetch->client_id."' ORDER BY id DESC");
                  $res_clntname = mysqli_fetch_object($client_name);

                  $client = $res_clntname->companynm;
                  ?>
                    <tr>
                    <td><?php echo $i++;?></td>
                    <td><?php echo $fetch->dated;?></td>
                    <?php if($fetch->type==1){?>
                    <td><a href="EI_view.php?view_id=<?php echo $fetch->id;?>&tabtype='all_request'"><?php echo $fetch->EI_inv_no;?></a></td>
                    <?php }else{?>
                    <td><a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&unique_id=<?php echo $fetch->unique_id;?>&tabtype=pending_bill&billtype=EI"><?php echo $fetch->EI_inv_no;?></a></td>
                    <?php }?>
                    <td><?php if($fetch->type==1){echo "Regular";}else{echo "Maintenace";}?></td>
                    <td>
                      <?php echo $fetch1->invoice_amount;?>
                    </td>
                    <td><?php echo $client;?></td>
               
                    <td><?php  echo $fetch2->tot_cash_rcv;?></td>
                    <td><?php echo $fetch2->tot_deduction;?></td>
                    <td><?php echo $fetch2->tot_amt; $f_amt=$fetch2->tot_amt;?></td>     
                      </tr>
            <?php } }   

           ?>

                   </tbody>  
                </table>
                            
                            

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
