<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC Maintenance : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
       <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function(){ 
                startclock ();
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#maintain_table').DataTable({
                    responsive: true,
                    pagingType: "full_numbers",
                    "bDestroy": true
                });
            });
        </script>
        <script>
            $(document).ready(function(){
                $('#rp').tooltip({
                    'selector': '',
                    'placement': 'top',
                    'container':'body'
                });
            });
        </script>
    </head>
    
    <body>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">CMC Project</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>Sub-Project</th>
                                                <th>Unit-Total</th>
                                                <th>Accepted</th>
                                                <th>Accept Pending</th>
                                                <th id="rp" data-toggle="tooltip" title="Pending To Raise">Pending</th> 
                                                <th>Sart Date</th>
                                                <th>Complete Date</th>
                                                <th>Operations</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                            <?php   
             $result = mysqli_query($con, "SELECT  x.id AS xid, y.id AS yid FROM prj_project x, prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.`id` ASC");
                  $i=1; 
                while($fetch = mysqli_fetch_object($result))
                {?>
                     <tr>  
                        <td><?php echo $i; ?></td>
                            <td>
                                <?php 
                                  $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                                $f_prj_name = mysqli_fetch_object($prj_name);
                                echo $f_prj_name->pname;
                                  ?>
                            </td>
                                                    
                <td>
    <?php 
    $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");
    $f_subprj_name = mysqli_fetch_object($sub_prj_name);
    echo $f_subprj_name->spname;
    ?>
                                                    </td>
                                                    
                                                    <td>
                                                        <?php
        $unit = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, z.*, z.id AS zid FROM prj_order x, prj_order_details y, prj_order_add z WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                  if(mysqli_num_rows($unit) > 0)
                        {
        $last_no = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, z.*, z.id AS zid, SUM(z.qty) AS zqty FROM prj_order x, prj_order_details y, prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
             $fetch_u = mysqli_fetch_object($last_no);
             echo $fetch_u->zqty;
              $unit = $fetch_u->zqty;
                }
                                                        else {
             $qty = mysqli_query($con,"SELECT *, id AS zid, SUM(raise_unit) AS untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid' AND `status`='1'");
                    if(mysqli_num_rows($qty) > 0)
                                                            {
                      $fetch_u = mysqli_fetch_object($qty);
                         echo $fetch_u->untall;
                         $unit = $fetch_u->untall;
                                                            }
                                                            else{
                          $unit = 0;
                                                            }
                                                        }?>
                                                    </td>
                         
                                                    <td>
                                                        <?php
                $complete = mysqli_query($con, "SELECT SUM(accept) AS sum_accept FROM `main_accept` WHERE `p_id` = '$fetch->xid' AND`s_id` = '$fetch->yid' AND status='1'");
                if(mysqli_num_rows($complete) > 0)
                    {
                     $fetch_complete = mysqli_fetch_object($complete);
                 echo  $fetch_complete->sum_accept;
                 $accept =  $fetch_complete->sum_accept;
                    }
                                                        else{
                                                            echo "0";
                                                            $accept =  0;
                                                        }?>
                                                    </td>
                           
                                                     <td>
                                                        <?php
             $query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit FROM `main_prj_details` x, `main_prj` y, main_accept z WHERE x.p_id = y.id AND x.unique_id = z.unique_id AND y.project = '$fetch->xid' AND y.sub_project = '$fetch->yid'");
                                                       
                  if(mysqli_num_rows($query) > 0)
                                                        {
                $detail_query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$fetch->xid' AND y.sub_project = '$fetch->yid' AND x.unique_id=y.unique_id");
                $arr = array();
                $accept_arr = array();
                $review_arr = array();
                                                            
                    while($fetch_accept = mysqli_fetch_object($detail_query))
                                                            {
                   $accept_query = mysqli_query($con, "SELECT x.*,y.* FROM `main_accept` x,`main_prj_details` y WHERE x.`p_id`='$fetch->xid'AND x.`s_id`= '$fetch->yid' AND x.`unique_id` = '$fetch_accept->unique_id' AND x.unique_id=y.unique_id AND x.status='1' GROUP BY y.p_id");
                    $arr[] = $fetch_accept->xraise_unit;
                       if(mysqli_num_rows($accept_query) > 0)
                                                                {
                    while($accept_raise = mysqli_fetch_object($accept_query))
                                                                    {
                     //echo "SELECT * FROM `main_accept` WHERE `unique_id` = '$fetch_accept->unique_id'";
                      $accept_arr[] = $accept_raise->accept;
                       $review_arr[] = $accept_raise->review;
                                                                    }
                                                                }
                                                            }
                         if(empty($arr) && empty($accept_arr) && empty($review_arr))
                                                            {
                                                              echo 0;
                                                            }
                                                            else{
                              $raise = array_sum($arr);
                             $accept = array_sum($accept_arr);
                            $review = array_sum($review_arr);
                            // echo $raise . "<br>";
                            // echo $accept . "<br>";
                            // echo $review . "<br>";
                            echo $acpt_pnd = $raise - ($accept+$review);
                                                            }
                                                        }
                                                        else{
                                                            // echo $unit;
                                                            // echo $accept;
                                                            echo $acpt_pnd = $unit - $accept;
                                                        }?>
                                                    </td>
                                                    
            <td>
          <?php 
        if(($unit != '') && ($accept != '')){
        echo $unit-($accept + $acpt_pnd);
            }
            ?>
            </td>
            <td>
             <?php
             $start = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y WHERE x.id = y.p_id AND x.project = '".$fetch->xid."' AND x.sub_project = '".$fetch->yid."' ORDER BY y.id ASC LIMIT 1");
                if(mysqli_num_rows($start) > 0)
                                                        {
             $fetch_start = mysqli_fetch_object($start);
            echo $fetch_start->date;
             }?>
            </td>
                            
            <td>
                <?php
            $last = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y WHERE x.id = y.p_id AND x.project = '".$fetch->xid."' AND x.sub_project = '".$fetch->yid."' ORDER BY y.id DESC LIMIT 1");
               if(mysqli_num_rows($start) > 0)
                  {
                            $fetch_last = mysqli_fetch_object($last);
            $time = mysqli_query($con, "SELECT * FROM `prj_valuation` WHERE `project_id`='".$fetch->xid."' AND `subprj_id` = '".$fetch->yid."' AND status='1'");
                    if(mysqli_num_rows($time) >0)
                        {
                     $fetch_tyme = mysqli_fetch_object($time);
                     $time_period = $fetch_tyme->main_time;
                    $last_date = $fetch_last->date ;
                                                        
                    $date = new DateTime($last_date);
                    $date->modify('+'.$time_period.' year');
                    echo $date->format('Y-m-d');
                        }
                    else{
                    $time_alt = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$fetch->xid' AND `subproject_id` = '$fetch->yid' AND status='1'") ;
                if(mysqli_num_rows($time_alt)>0)
                         {
                        $fetch_tyme = mysqli_fetch_object($time_alt);
                        $time_period = $fetch_tyme->cmc_per;
                         $last_date = $fetch_last->date ;
                                                    
                         $date = new DateTime($last_date);
                         $date->modify('+'.$time_period.' year');
                        echo $date->format('Y-m-d');
                    }
                 }
                }?>   
             </td>
            <td><a href="main_cmc_details.php?p_id=<?php echo $fetch->xid; ?>&sub_id=<?php echo $fetch->yid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
            </tr>
              <?php 
                $i++; 
                   unset($arr); 
                   unset($accept_arr); 
                   unset($review_arr); 
                }
                ?>
            </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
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
