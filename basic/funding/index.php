<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>



<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Dashboard : Suryam Group</title>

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

   
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
        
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
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row" >
                    <div class="col-lg-12">
                         <h4 class="page-header" >INVESTER DASHBOARD</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <div class="row" >
                    <div class="col-lg-4 col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <div class="row">
                                    
                                    <div class="col-xs-9 ">
                                        
                                        <div>CATEGORY OF INVESTORS</div>
                                    </div>
                                    
                                </div>
                            </div>
                            <a>
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"  data-toggle="collapse" data-target="#invst_ctg"><i class="fa fa-arrow-circle-down"></i></span><br>
                                    <div id="invst_ctg" class="collapse"><br>
                                        <select class="form-control" id="invst_ctg_id">
                                            <option value="">--Select--</option>
                                        <?php
                                        $catqry = mysqli_query($con, "SELECT * FROM fund_investor_category where status='1'");
                                         while ($ftqry = mysqli_fetch_object($catqry)){

                                            echo '<option value="'.$ftqry->id.'">' .$ftqry->invstr_ctg. '</option>';
                                         }

                                         ?>
                                         </select>
                                    </div>

                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-6">
                        <div class="panel panel-green">
                            <div class="panel-heading">
                                <div class="row">
                                    
                                    <div class="col-xs-12">
                                        
                                        <div>TYPE OF FINANCE</div>
                                    </div>
                                </div>
                            </div>
                            <a>
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"  data-toggle="collapse" data-target="#typ_finnc"><i class="fa fa-arrow-circle-down"></i></span><br>
                                    <div id="typ_finnc" class="collapse"><br>
                                        <select class="form-control" id="typ_finnc_nm">
                                            <option value="">--Select--</option>
                                        <?php
                                        $fincqry = mysqli_query($con, "SELECT DISTINCT financ_typ FROM fund_investor_details where status='1'");
                                         while ($fnqry = mysqli_fetch_object($fincqry)){

                                            echo '<option value="'.$fnqry->financ_typ.'">' .$fnqry->financ_typ. '</option>';
                                         }

                                         ?>
                                         </select>
                                    </div>

                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-6">
                        <div class="panel panel-red">
                            <div class="panel-heading">
                                <div class="row">
                                    
                                    <div class="col-xs-12">
                                        
                                        <div>INSTITUTION NAME</div>
                                    </div>
                                </div>
                            </div>
                            <a>
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"  data-toggle="collapse" data-target="#inst_nme"><i class="fa fa-arrow-circle-down"></i></span><br>
                                    <div id="inst_nme" class="collapse"><br>
                                        <select class="form-control" id="inst_nme_nm">
                                            <option value="">--Select--</option>
                                        <?php
                                        $instqry = mysqli_query($con, "SELECT instin_nme FROM fund_investor_details where status='1'");
                                         while ($instnm = mysqli_fetch_object($instqry)){

                                            echo '<option value="'.$instnm->instin_nme.'">' .$instnm->instin_nme. '</option>';
                                         }

                                         ?>
                                         </select>
                                    </div>


                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>
                <div class="row" >
                     <div class="col-lg-12">
                         <h4 class="page-header" >QUICK REMINDER</h4>
                    </div>

                </div> 
                <div class="row" >
                    


                        <div class="col-lg-12">

                    <div class="panel panel-default">

                <div class="panel-heading">

                               <span><button onClick='javascript:location.href="invstrdtls.php"' class="btn btn-success btn-xs" style="font-weight: bold; visibility: hidden">ADD INVESTOR DETAILS</button>

                                </span>

                                

                                <span style="float:right;">

                                <a href="mngtodyinvstrenqr.php" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View All</b></a>

                                </span>

                            

                            </div>

                            <!-- panel heading ends-->

                            <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead style="background-color: #b3ffb3;"> 

                                        <tr > 

                                                <th>Sl. No</th>

                                                 <th>By</th>

                                                 <th>Institution Name</th>

                                                

                                                <th>Contact Person</th>

                                               

                                                <th>Contact Number</th>
                                                <th>Follow Up time</th>
                                                

                                            </tr>  
                                        </thead> 

                                         <tbody >

                                            

<?php 


 $dte  = date('Y-m-d');
  





                $result = mysqli_query($con,"SELECT x.*,y.`invstr_ctg`,z.`sname`,a.`fullname` FROM `fund_investor_details` x,`fund_investor_category` y,`mstr_status` z,`mstr_emp` a  WHERE x.`invstr_ctg_id`=y.`id` AND x.`createdby_id`=a.`id` AND x.`follw_up_dt` LIKE '$dte%' AND x.`enqry_status`=z.`id` AND x.`status`='1' AND x.`enqry_status` IN (1,2,3,6) ORDER BY x.`id` DESC limit 5 ");
                  

                  

                    $total_results = mysqli_num_rows($result);

        

                    if($total_results == 0) // Set For Record Not Found 

                        {

                            $Error_message="NO RECORDS FOUND.";

                        }



                        $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {



                ?>

                                         <tr style="background-color:#d9d9d9;"> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetch->fullname;  ?></td>
                                                <td><?php echo $fetch->instin_nme;  ?></td>
                                                <td>
                                                <?php 
                                            $cntctqry=mysqli_query($con, "SELECT * FROM fund_investor_cntct_dtls WHERE unique_id =".$fetch->unique_id);



                                        while($cntctft=mysqli_fetch_object($cntctqry)) {     
                                            echo "<li>".$cntctft->cntct_prsn."</li>";
 
                                    
                                                } ?>
                                              </td>
                                               <td>
                                                <?php 
                                            $cntctqr=mysqli_query($con, "SELECT * FROM fund_investor_cntct_dtls WHERE unique_id =".$fetch->unique_id);



                                        while($cntctf=mysqli_fetch_object($cntctqr)) {   
                                            echo "<li style='padding-right:10px;'>".$cntctf->cntct_nmbr."</li>";
 
                                    
                                                } ?>
                                              </td> 
                                                <td><?php echo date("h:i:s", strtotime($fetch->follw_up_dt));  ?></td>
                                                

                                                


                                        </tr>








<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";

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
                <!-- /.row -->

<script>
    $(document).ready(function() {
      $("#invst_ctg_id").change(function() { 
        var inv_id = $(this).val();
        if(inv_id != "") {
          window.location.href = "inv_dash.php?invst_id="+inv_id;
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#typ_finnc_nm").change(function() { 
        var fin_nm = $(this).val();
        if(fin_nm != "") {
          window.location.href = "inv_dash.php?fname="+fin_nm;
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#inst_nme_nm").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {

          window.location.href = "inv_dash.php?iname="+p_id;
        }
      });
    });
</script>




<!-- ################################################################ -->   
            
            <!-- /#page-wrapper -->
        </div>
        <center><?php require_once('../footer.php'); ?></center>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
