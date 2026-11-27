<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_REQUEST['orgn_id'])){
  $orgn_id = $_REQUEST['orgn_id'];
}
?>
<?php
if(isset($_REQUEST['sub_prj'])){
  $sub_prj = $_REQUEST['sub_prj'];
  $prj_id = $_REQUEST['prj_id'];
}
if(isset($_REQUEST['frmdate']) || isset($_REQUEST['todate']) ){
 $frmdate = $_REQUEST['frmdate'];
$todate = $_REQUEST['todate'];

}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Billing Statement :" ;} ?> : Suryam Group</title>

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

                        <h4 class="page-header" style="text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "BILLING STATEMENT:" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    </div>
                    <?php
                    $sql_org = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$orgn_id'");
                    $fetch_org = mysqli_fetch_object($sql_org);
                    ?>
             <h5 class="page-header" style="text-align: center;"><b><?php echo $fetch_org->organisation;?></b></h5>
                    <!-- /.col-lg-12 -->
                </div>
                 
                
                <div class="row">
                <!-- Body Starts Here -->  
        <span style="float:right;">
          <button onClick='javascript:location.href="monthly_summery.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        </span> 

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  
                      <form method="GET">
                      <div class="col-lg-12">
                    <input type="hidden" name="orgn_id" value="<?php echo $orgn_id;?>">
                     <input type="hidden" name="prj_id" value="<?php echo $prj_id;?>">
                      <input type="hidden" name="sub_prj" value="<?php echo $sub_prj;?>">
                    
                    <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">FROM DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker1'> 
                    <input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php echo $frmdate;?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">TO DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker2'> 
                    <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off" value="<?php echo $todate;?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                    
                  </div>
                   <div class="col-lg-2" style="padding-top: 10px;">    
                    <input  id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs">      
                    </div> 
                 
                <!--   <?php if(isset($_REQUEST['frmdate'])){ ?>   
                  <span>  
                           
                    <button onClick='location.href="collection_report.php"' class="btn btn-primary btn-xs">Refresh</button> 
                    </span> 
                  <?php } ?> -->
                 </div>
                </form>
                    <div class="col-lg-12">
                       
                        <div class="row">
                          <?php
                          $sql_sub = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$sub_prj'");
                          $fetch_sub = mysqli_fetch_object($sql_sub);
                           $sql_prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$prj_id'");
                          $fetch_prj = mysqli_fetch_object($sql_prj);
                          ?>
                           <div class="col-lg-4">
                           <h5  style="text-align: center;">SUBPROJECT :<?php echo $fetch_sub->spname;?></h5>
                        </div>
                        <div class="col-lg-4">
                           <h5  style="text-align: center;">PROJECT :<?php echo $fetch_prj->pname;?></h5>
                        </div>
                        </div>
                      
                    </div>
                  
                 <div class="col-lg-12" style="padding-top: 20px;">
                          <div class="table-responsive">
                                    <table class="table table-striped"  id="tblid">
                                        <thead> 
                      <tr> 
                        <!-- <th>SL.NO.</th> -->
                        <th>DATE</th>
                        <th>PARTICULARS</th>
                        <th>DR</th>
                        <th>CR</th>
                        <th>OUTSTANDING</th>
                      </tr> 
                    </thead> 
                        <tbody>
                          <?php
                          $sql_sm_dr = mysqli_query($con,"SELECT SUM(y.`amount`) AS sm_amt,x.`dated` FROM prj_billprint x ,prj_amt_details y WHERE x.`project_id`='$prj_id' AND x.`sp_id`='$sub_prj' AND x.`orgn`='$orgn_id' AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` ='1' AND x.`second_approve_status` ='1' AND x.`dated` < '$frmdate'");
                          //echo "SELECT SUM(y.`amount`) AS sm_amt,x.`dated` FROM prj_billprint x ,prj_amt_details y WHERE x.`project_id`='$prj_id' AND x.`sp_id`='$sub_prj' AND x.`orgn`='$orgn_id' AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` ='1' AND x.`second_approve_status` ='1' AND x.`dated` < '$frmdate'";
                          $fetch_sm_dr = mysqli_fetch_object($sql_sm_dr);
                          //echo $fetch_sm_dr->sm_amt;
                          if(isset($fetch_sm_dr->sm_amt)){
                         $dr = $fetch_sm_dr->sm_amt;
                          } else{
                            $dr = 0;
                          }
                            $sql_sm_cr = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_cmt,SUM(z.`non_collt_total`)AS sm_non,SUM(z.`collt_total`) AS sm_cll,z.`coll_date` FROM prj_billprint x, coll_collection z WHERE x.`project_id`='15' AND x.`sp_id`='36' AND x.`id` = z.`bill_id` AND x.`orgn`='1' AND z.`coll_date` < '$frmdate'");
                          
                                //echo "SELECT SUM(z.`coll_amount`) AS sum_cmt,z.`non_collt_total`,z.`collt_total`,z.`coll_date` FROM prj_billprint x,  coll_collection z WHERE x.`project_id`='$prj_id' AND x.`sp_id`='$sub_prj' AND x.`id` = z.`bill_id` AND x.`orgn`='$orgn_id' AND z.`coll_date` < '$frmdate'";
                $fetch_sm_cr = mysqli_fetch_object($sql_sm_cr);

                  //echo $fetch_sm_cr->sum_cmt;
                if(isset($fetch_sm_cr->sum_cmt)){
                  $cr = $fetch_sm_cr->sum_cmt + $fetch_sm_cr->sm_non + $fetch_sm_cr->sm_cll;
                }else{
                    $cr = 0;
                }
                
                $opening =  $dr - $cr;
                //echo $opening;
                          ?>
                          <b>OPENING: <?php if(isset($opening)){echo $opening;}?></b>
                          <input type="hidden" name="" value="<?php if(isset($opening)){ echo $opening; $outstanding=$opening; }?>">
                            <?php
                         
                          // Declare two dates 
                          $Date1 = $frmdate; 
                          $Date2 = $todate; 
                            
                          // Declare an empty array 
                          $array = array(); 
                            
                          // Use strtotime function 
                          $Variable1 = strtotime($Date1); 
                          $Variable2 = strtotime($Date2); 
                            
                          // Use for loop to store dates into array 
                          // 86400 sec = 24 hrs = 60*60*24 = 1 day 
                          for ($currentDate = $Variable1; $currentDate <= $Variable2;  
                                                          $currentDate += (86400)) { 
                                                                
                          $Store = date('Y-m-d', $currentDate); 
                          $array[] = $Store; 

                          } 
                            
                         

                          foreach ($array as $key => $value) {
                             //echo $array[$key];
                            
                                $sql = mysqli_query($con,"SELECT SUM(y.`amount`) AS t_amt,x.`dated`,x.`id` FROM prj_billprint x ,prj_amt_details y WHERE x.`project_id`='$prj_id' AND x.`sp_id`='$sub_prj' AND x.`orgn`='$orgn_id' AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` ='1' AND x.`second_approve_status` ='1' AND x.`dated` = '$array[$key]'");
                                   //echo "SELECT SUM(y.`amount`) AS sm_amt,x.`dated` FROM prj_billprint x ,prj_amt_details y WHERE x.`project_id`='15' AND x.`sp_id`='36' AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` ='1' AND x.`second_approve_status` ='1' AND x.`dated` = '$array[$key]'";
                                   
                                   while($fetch = mysqli_fetch_object($sql)){
                                   //echo $fetch->sm_amt;
                                   if(isset($fetch->t_amt)){
                                   ?>
                                      <tr>
                             <!--  <td><?php //echo $j;?></td> -->
                              <td><?php echo $fetch->dated;?> </td>
                                
                              
                              <td><a href="bill_view.php?view_id=<?php echo $fetch->id;?>" target="_blank"><?php echo $fetch->id;?></a></td>
                              <td>
                                <?php $amt = $fetch->t_amt;
                                echo $amt;
                                ?>
                              </td>
                              <td>
                                <?php
                                $cr = 0;
                                echo $cr;
                                ?>
                              </td>
                              <td>
                              <?php
                                $outstanding = $outstanding + $amt - $cr;
                                echo round($outstanding, 2);
                              ?> 

                              </td>
                            <?php } ?>
                            </tr>


                  <?php       
                }
                $ssq = mysqli_query($con,"SELECT z.`coll_amount`,z.`non_collt_total`,z.`collt_total`,z.`coll_date`,z.`bank`,z.`bill_id`,z.`unique_id` FROM prj_billprint x,  coll_collection z WHERE x.`project_id`='$prj_id' AND x.`sp_id`='$sub_prj' AND x.`id` = z.`bill_id` AND x.`orgn`='$orgn_id' AND z.`coll_date` = '$array[$key]'");
                $z = 1;
                while($fetch11 = mysqli_fetch_object($ssq)){
                if(isset($fetch11->coll_amount)){?>
                  <tr>
                       <!--  <td><?php echo $z; ?></td> -->
                        <td><?php echo $fetch11->coll_date;?></td>
                        <td>
                          <?php echo $fetch11->bank;?>
                        </td>
                        <td>
                          <?php
                          $deb = 0;
                          echo $deb; 
                          ?>
                        </td>
                        <td>
                          <?php
                          $cre = $fetch11->coll_amount;
                           //$cre = $fetch11->coll_amount + $fetch11->non_collt_total + $fetch11->collt_total;
                          //echo $cre;
                          ?>
                          <a href="coll_view.php?bill_id=<?php echo $fetch11->bill_id;?>&unique=<?php echo $fetch11->unique_id;?>&orgn=<?php echo $orgn_id;?>"><?php echo $cre;?></a>
                        </td>
                        <td>
                          <?php
                                  $outstanding = $outstanding + $deb - $cre;
                                  echo round($outstanding, 2);
                                 ?> 
                        </td>
                  </tr>
                <?php  
              }  
              $z++; 
            }
                
                 }
                            
                       ?>                   

                        </tbody>
                    </table>

                    </div>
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
