<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');

  //$page=$_GET['page'];
  //echo$no =ceil($pages/10); 
 ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Unexe Details :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        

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
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
         <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<link href="../css/startmin.css" rel="stylesheet">
<!-- // -->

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

    </head>
    <script>
      $(document).ready(function(){
        $('#tblid,#tblid1').DataTable();
      })
    </script>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <!-- /.row -->
        <div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header" style="text-align: center;">
                          <?php
                          if(isset($_REQUEST['total_billraised'])){
                            echo "BILL RAISED DETAILS";
                          }elseif (isset($_REQUEST['coll_ttl'])) {
                           echo "COLLECTION DETAILS";
                          }elseif (isset($_REQUEST['coll_pending'])) {
                             echo "COLLECTION PENDING";
                          }
                          ?>
                    
                      </h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                 
                
                <div class="row">

                <span style="float:right; padding-right:10px;padding-top:10px;margin-bottom:5px;">

      
            <?php
            if(isset($_REQUEST['total_billraised'])){
              $type = 1;
             }elseif (isset($_REQUEST['coll_ttl'])) {
             $type = 2;
             }elseif (isset($_REQUEST['coll_pending'])) {
              $type = 3;
             }
            ?>
          <input type="hidden" name="types" value="<?php echo $type;?>">
          <input type="hidden" name="prj_id" value="<?php echo $_REQUEST['prj_id'];?>">
          <input type="hidden" name="sub_prj_id" value="<?php echo $_REQUEST['sub_prj_id'];?>">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
            <a href="cmc_dwnld_unexe_details_excel.php?type=<?php echo $type;?>&prj_id=<?php echo $_REQUEST['prj_id'];?>&sub_prj_id=<?php echo $_REQUEST['sub_prj_id'];?>&type=<?php if(isset($_GET['type'])){echo $_GET['type'];}else{echo 2;}?>" class="btn btn-primary btn-xs">Excel</a>
            <a href="cmc_dwnld_unexe_details_pdf.php?type=<?php echo $type;?>&prj_id=<?php echo $_REQUEST['prj_id'];?>&sub_prj_id=<?php echo $_REQUEST['sub_prj_id'];?>&type=<?php if(isset($_GET['type'])){echo $_GET['type'];}else{echo 2;}?>" class="btn btn-success btn-xs">PDF</a>
            <button onclick="window.location='unexecutive_order.php?tab=2'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
            </div>
          </div><br>



  </span>
                  <div class="col-lg-12">
                  <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                      <?php 
                      if(isset($_GET['prj_id']) && $_GET['prj_id']!=""){
                        $prj_id=$_GET['prj_id'];
                        $sql_prj = mysqli_query($con,"SELECT p.pname FROM  prj_project p WHERE p.id='$prj_id'");
                        $getval = mysqli_fetch_object($sql_prj);
                      ?>
                      <h5 style="text-align:center">Project Name:<?php echo $getval->pname;?></h5>
                      <?php
                      }
                      ?>

                      <?php 
                      if(isset($_GET['sub_prj_id']) && $_GET['sub_prj_id']!=""){
                      $sub_prj_id=$_GET['sub_prj_id'];
                      $sql_sprj = mysqli_query($con,"SELECT s.spname FROM prj_subproject s WHERE s.id='$sub_prj_id'");
                      $getval1 = mysqli_fetch_object($sql_sprj);
                      ?>
                      <h5 style="text-align:center">Sub Project Name:<?php echo $getval1->spname;?></h5>
                      <?php
                      }
                      ?>
                      
                    </div>
                  </div>
                  <?php 
                  if(isset($_REQUEST['total_billraised'])){
                  ?>
                  
                                <div class="table-responsive">

                                    <table class="table table-bodered"  id="tblid">
                                        <thead> 
                      <tr>  
                        <th>SL NO.</th>
                        <th>BILL TYPE</th>
                        <th>BILL NO</th>
                        <th>DATE</th>
                        <th>VALUE</th>                        
                      </tr> 
                    </thead> 
                        <tbody>
                            <?php
                            $i = 1;
                            if(isset($_REQUEST['type']) && $_REQUEST['type']=="PI"){
                            $sql = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
                            //echo "SELECT * FROM coll_cmc_billprint WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'";
                            }else{
                              $sql = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
                            }
                            
                            while($fetch = mysqli_fetch_object($sql)){

                            if($fetch->bill_type=="EI"){

                            $sql1 = mysqli_query($con,"SELECT id,unique_id,bill_type,EI_inv_no,PI_inv_no FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
                              if(mysqli_num_rows($sql1)>0){
                              $fetch1 = mysqli_fetch_object($sql1);
                                $invoice_no=$fetch1->EI_inv_no;
                                if($fetch1->PI_inv_no==""){
                                $bill_type="Direct EI";
                                }else{
                                $bill_type="EI";
                                }
                              }

                            }else{
                              $invoice_no = $fetch->inv_no ;
                              $bill_type="PI";
                            }
                            ?>
                            <tr>
                              <td><?php echo $i;?></td>
                              <td><?php echo $bill_type;?></td>
                              <td><?php echo $invoice_no;?></td>
                              <td><?php echo $fetch->dated;?></td>
                              <td>
                                <?php
                                if(isset($_REQUEST['type']) && $_REQUEST['type']=="PI"){
                                $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM coll_cmc_amt_details WHERE unique_id='$fetch->unique_id'");
                                  $fetch_sum = mysqli_fetch_object($sql_amt);
                                }else{
                                $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM coll_cmc_amt_details_ei WHERE unique_id='$fetch->unique_id'");
                                  $fetch_sum = mysqli_fetch_object($sql_amt);
                                }
                                  
                                  if(isset($fetch_sum->sm)){
                                    $amt = $fetch_sum->sm;
                                  }else{
                                    $amt = 0;
                                  }
                                  
                                ?>
                                <?php echo $amt; ?> 
                              </td>
                            </tr>
                   <?php  
                     $i++;
                     }
                    ?>
                   </tbody>
                    </table>
                    
                    </div>
                     <?php }elseif (isset($_REQUEST['coll_ttl'])) {?>
                      <div class="table-responsive">
                      <table class="table table-bodered"  id="tblid">
                   <thead> 
                      <tr>  
                        <th>SL NO.</th>
                        <th>Bill NO</th>
                        <th>DATE</th>
                        <th>AMOUNT</th>                        
                      </tr> 
                    </thead> 
                        <tbody>
                     <?php
                      $i = 1;
                      $totalcoll_amt=0; 
                      $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$_REQUEST[prj_id]' AND x.`sp_id`='$_REQUEST[sub_prj_id]' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
                      if(mysqli_num_rows($sql_ei)>0){

                      while($fetch_ei = mysqli_fetch_object($sql_ei)){
                      $sql_total_coll = mysqli_query($con,"SELECT z.`id`,z.`EI_invoice_no`,z.`coll_amount`,z.`non_collt_total`,z.`collt_total`,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no`='$fetch_ei->EI_inv_no' AND collection_approve in ('0','1','3','5')");

                      while($fetch_total_coll = mysqli_fetch_object($sql_total_coll)){?>
                            <tr>
                              <td><?php echo $i;?></td>
                              <td><?php echo $fetch_total_coll->EI_invoice_no;?></td>
                              <td><?php echo $fetch_total_coll->coll_date;?></td>
                              <td><?php 
                              $coll_amt =   $fetch_total_coll->coll_amount;
                                      
                                        $total_coll = $coll_amt ;
                                         //.$total_coll = $coll_amt + $noncllt_amt + $collt_amt;
                                        echo $total_coll;
                              ?></td>
                            </tr>
                   <?php  $i++;}}}
                     ?>
                   </tbody>
                    </table>                           
                    </div>
                       
                   <?php  }elseif (isset($_REQUEST['coll_pending'])) { ?>
                    
                    <div class="table-responsive">
                    <table class="table table-bodered"  id="tblid">
                    <thead> 
                      <tr>  
                        <th>SL NO.</th>
                        <th>BILL NO</th>
                       <!--  <th>DATE</th> -->
                        <th>AMOUNT</th> 
                        <th>COLLECTED</th>  
                        <th>PENDING</th>                     
                      </tr> 
                    </thead> 
                        <tbody>
                     <?php
                     $i = 1;
                     $sql_coll_pending = mysqli_query($con,"SELECT id,unique_id,dated FROM prj_billprint WHERE first_approve_status = '1' AND second_approve_status = '1' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");      
                     //$sql_coll_pending = mysqli_query($con,"SELECT x.`id`,z.`bill_id`,z.`coll_amount`,z.`non_collt_total`,z.`collt_total`,z.`coll_date` FROM prj_billprint x, coll_collection z WHERE x.`project_id`='$_REQUEST[prj_id]' AND x.`sp_id`='$_REQUEST[sub_prj_id]' AND x.`id` = z.`bill_id`");           

                     while($fetch_coll_pending = mysqli_fetch_object($sql_coll_pending)){?>
                            <tr>
                              <td><?php echo $i;?></td>
                              <td><?php echo $fetch_coll_pending->id;?></td>
                              <td>
                                <?php
                                $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM prj_amt_details WHERE unique_id='$fetch_coll_pending->unique_id'");
                                  $fetch_sum = mysqli_fetch_object($sql_amt);
                                  $sql_trial_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_sm FROM prj_amt_trial_details WHERE unique_id='$fetch_coll_pending->unique_id'");
                                  $fetch_trial_sum = mysqli_fetch_object($sql_trial_amt);
                                  if(isset($fetch_sum->sm)){
                                    $amt = $fetch_sum->sm;
                                  }else{
                                    $amt = 0;
                                  }
                                  if(isset($fetch_trial_sum->trial_sm)){
                                  $trail_amt = $fetch_trial_sum->trial_sm;
                                  }else{
                                  $trail_amt = 0;
                                  }
                                  $total_amt = $amt + $trail_amt;
                                  echo $total_amt;
                                ?>
                              </td>
                              <td><?php 
                  $sql_coll_amt = mysqli_query($con,"SELECT  coll_amount,non_collt_total,collt_total,coll_date FROM coll_collection WHERE bill_id='$fetch_coll_pending->id'");
                                    
                                    if(mysqli_num_rows($sql_coll_amt) > 0){

                                    $fetch_coll_lln = mysqli_fetch_object($sql_coll_amt);

                              $coll_amt =   $fetch_coll_lln->coll_amount;
                                        $noncllt_amt = $fetch_coll_lln->non_collt_total;
                                        $collt_amt = $fetch_coll_lln->collt_total;
                                        $total_coll = $coll_amt ;
                                        //$total_coll = $coll_amt + $noncllt_amt + $collt_amt;
                                        echo $total_coll;
                                      }else{
                                          $total_coll = '0';
                                          echo $total_coll;
                                      }
                              ?></td>
                              <td>
                                <?php
                                $collection_pending = $total_amt - $total_coll;
                                echo round($collection_pending,2);
                                ?> 
                              </td>
                            </tr>
                   <?php  $i++;}
                     ?>
                   </tbody>
                    </table>
                                           
                    </div>
                  <?php } ?>
                  </div>         
                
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
