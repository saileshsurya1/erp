<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Project Bill : Suryam Group</title>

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
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
  $(document).ready(function () {
    $('#maintain_table').DataTable({
      dom: 'lBfrtip',
      //scrollX: true,
      buttons: [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ]
    });
  });

</script>
<!-- <script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script> -->
<script>
$(document).ready(function(){
 
  $('#ucbp').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
   $('#ucb').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
    $('#upb').tooltip({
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
                        <h4 class="page-header">CMC Project Billing Details</h4>
                    </div>
                     <span style="float: right;">
    <button onClick='javascript:location.href="billing_register_excel.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Download</button>
</span>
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
                                                <th id="ucbp" data-toggle="tooltip" title="Unit Completed Billing Period">UCBP</th>
                                                <th id="ucb" data-toggle="tooltip" title="Unit Completed Billing">UCB</th> 
                                                <th id="upb" data-toggle="tooltip" title="Unit Pending Billing">UPB</th>
                                                <th>Amount</th>
                                                <th>Mode</th>
                                                <th>CMC Per</th>
                                                <th>Issues</th>
                                                <th>Operations</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.`id` ASC"); 
                    
       
     
$m=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                                <tr>  
                        <td><?php echo $m; ?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                        <td><?php 
                        $unit = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid  FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z  .unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                        if(mysqli_num_rows($unit) > 0)
                        {
                         $last_no = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid ,sum(z.qty) as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                         
                         $fetch_u = mysqli_fetch_object($last_no);
                         echo $fetch_u->zqty;
                         $unit = $fetch_u->zqty;
                     }
                     else {
                        $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid'");
                       if(mysqli_num_rows($qty) > 0)
                       {
                                     
                             $fetch_u = mysqli_fetch_object($qty);
                             echo $fetch_u->untall;
                             $unit = $fetch_u->qty;
                      }
                      else{
                        $unit = 0;
                      }
                         }
                         ?></td>
                     <?php
                        $prj_data = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch->xid' AND y.sp_name = '$fetch->yid'");
                       
                        if(mysqli_num_rows($prj_data)>0)
                        {
                       $get_data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch->xid' AND y.sp_name = '$fetch->yid'");

                       $check = '1';

                      }
                       else{
                    $get_data = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE  `project_id`= '$fetch->xid' AND`subprj_id` ='$fetch->yid'AND status = '1'"); 
                   $check = '2';
                   }
                         ?>   
                        <td>
                          <?php

                          if(mysqli_num_rows($get_data)>0)
                          {
                            $a=1;
                             while($fetch_detail = mysqli_fetch_object($get_data))
                            {
                           $qty =  $fetch_detail->qty;
                           $last = mysqli_query($con,"SELECT y.date,z.completion_date FROM main_prj x,main_prj_details y,main_valuation_add z WHERE x.id = y.p_id AND x.project = '$fetch->xid' AND z.project_id=x.project AND z.subproject_id= x.sub_project AND x.sub_project = '$fetch->yid' AND y.habitat = '$fetch_detail->habitatname' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
                            if(mysqli_num_rows($last) > 0)
                            {                           
                            $fetch_last = mysqli_fetch_object($last);
                              $last_date = $fetch_last->date ;
                           }
                           else{
                            $last_i = mysqli_query($con,"SELECT x.start_date,y.completion_date FROM main_prj_add x,main_valuation_add y WHERE x.`project_id` ='$fetch->xid' AND x.`project_id`=y.project_id AND x.`subprj_id`=y.subproject_id AND x.`subprj_id`='$fetch->yid' AND x.`habitatname`='$fetch_detail->habitatname'ORDER BY id DESC LIMIT 1");
                            if(mysqli_num_rows($last_i)>0)
                            {
                              $fetch_last = mysqli_fetch_object($last_i);
                             $last_date = $fetch_last->start_date ;
                            }
                           }                               
                                  $mode_alt = mysqli_query($con,"SELECT mode,cmc_per FROM main_valuation_add WHERE `project_id`='$fetch->xid' AND `subproject_id` = '$fetch->yid' AND status = '1'");
                                  if(mysqli_num_rows($mode_alt)>0)
                                  {
                                    $fetch_mode = mysqli_fetch_object($mode_alt);
                                  // echo $fetch_mode->mode;
                                  
                                   if( $fetch_mode->mode == 'Monthly')
                                   {
                                    $time_period = 1;
                                   }
                                   else if( $fetch_mode->mode == 'Quarterly')
                                   {
                                    $time_period = 3;
                                   }
                                    else if( $fetch_mode->mode == 'Half Yearly')
                                   {
                                    $time_period = 6;
                                   }
                                    else if( $fetch_mode->mode == 'Yearly')
                                   {
                                    $time_period = 12;
                                   }
                                  $duration = $fetch_mode->cmc_per;
                                  $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                            $today_date = date('Y-m-d');
                            if($today_date < $date)
                            {
                              if($fetch_mode->mode == 'Monthly')
                              {
                              $count = ($duration*12)/1;
                            }
                            else if($fetch_mode->mode == 'Quarterly')
                              {
                              $count = ($duration*12)/3;
                            }
                             else if($fetch_mode->mode == 'Half Yearly')
                              {
                              $count = ($duration*12)/6;
                            }
                              else if($fetch_mode->mode == 'Yearly')
                              {
                              $count = ($duration*12)/12;
                            }
                      
                            for($i = 0;$i < $count;$i++)
                            {
                              $date = new DateTime($last_date);
                               
                            $date->modify('+'.$time_period.'month');
                             $last_date = $date->format('Y-m-d');
                             // echo $last_date;
                             // echo'<pre>';
                             // print_r($last_date);
                             // $last_date = new DateTime($date);

                            // $today_date = date('Y-m-d');

                            $arr[] = $last_date;
                            }
                              $count_all= count($arr);
                               $arr_normal[] = $count_all;
                             $today_date = date('Y-m-d');
                             // $today_date = new DateTime("2021-05-24");

                       }
                                  }
                                  else{
                                    $last_dur = '0000-00-00';
                                    $arr[]=0;
                                     $count_all= 0;
                                     $arr_normal[] = 0;
                                     $today_date = date('Y-m-d');
                                  }
                                // echo'<pre>';
                             // print_r($last_date);
                                 $newNumbers = array_filter(
                $arr,
                function ($value) use($today_date) {
                    return ($value <= $today_date );
                }
            );

            // print_r($newNumbers);

            if(!empty($newNumbers))
            {
              $count = count($newNumbers);
         }
         else{
           $count = 0;
         }
         if($count != 0)
         {
             $arr_period[]=$count;
           }
           else{
            $arr_period[] = 0;
           }
             $ucpb = $count*$qty;
             // echo "$count";
             // echo "$qty";  
               
               unset($arr);
                     unset($newNumbers);
                     $arr_total[]=$ucpb; 
                   
                    }
                   
                  
                  

                  if (!empty($arr_total))
                  {
                    
                  echo array_sum($arr_total);
                  $ucbp_total=array_sum($arr_total);
                    }
                    else{
                      $ucbp_total=0;
                    }

                     $a++;
                    }
                     
                
                           ?>

                        </td>

                        <td>
                          <?php
                           if(mysqli_num_rows($get_data)>0)
                          {
                             $converted = mysqli_query($con,"SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$fetch->xid' AND `subprj_id`= '$fetch->yid' AND status = '1'"); 

                      
                      if(mysqli_num_rows($converted)>0)
                      {
                        $total_convert = mysqli_fetch_object($converted);
                        echo $UCP =  $total_convert->sum_convert;
                      }
                      else{
                        echo $UCP = 0;
                      }
                          }
                          ?>
                        </td>
                        <td>
                           <?php
                            if(mysqli_num_rows($get_data)>0)
                          {
                              
                                 echo $pend_count = $ucbp_total-$UCP;
                          

                          }
                           ?> 
                        </td>
                        <td>
                            <?php
                          if(mysqli_num_rows($get_data) > 0)
                            { 
                             if (empty($arr_normal) || empty($arr_total))
                             {
                              echo "0";
                             }
                         else{
                             $amount1 = mysqli_query($con,"SELECT unit_value FROM main_valuation_add WHERE `project_id`='$fetch->xid' AND `subproject_id` = '$fetch->yid'"); 
                            
                          if(mysqli_num_rows($amount1)>0)
                          {
                            $fetch_amount = mysqli_fetch_object($amount1);
                            $total_val = count($arr_normal);

                           for($i=0; $i<$total_val; $i++)
                           {
                               $arr_normal_val = array_values($arr_normal)[$i];
                            $val =  $fetch_amount->unit_value;
                        
                            $amount_per =$val/$arr_normal_val;
                             // echo $amount_per."*".$pend_count."<br>";

                                 $amount_total = $amount_per*$pend_count;
                                 
                                 // $arr_amount[] = $amount_total;
                           }
                           echo $amount_total = number_format($amount_total, 2);  ; 
                           // echo array_sum($arr_amount);
                           // unset($arr_amount);
                          }
                          // else{
                          //   echo $amount_total=0;
                          // }
                        
                            
                      }
                    }
                          ?>
                         
                        </td>

                        <td><?php 
                         
                                  $mode_altss = mysqli_query($con,"SELECT mode,cmc_per FROM main_valuation_add WHERE `project_id`='$fetch->xid' AND `subproject_id` = '$fetch->yid' AND status = '1' GROUP BY subproject_id");
                                
                                    $fetch_modess = mysqli_fetch_object($mode_altss);

                        echo $fetch_modess->mode;?></td>
                       <td><?php
                            if (!empty($fetch_modess->cmc_per)) {
                                echo $fetch_modess->cmc_per . ' years';
                            }
                            ?></td>
                        <td>
                        </td>

                        <td><a href="bill_conversion.php?p_id=<?php echo $fetch->xid; ?>&sub_id=<?php echo $fetch->yid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
                    </tr>
                    <?php $m++;  unset($arr_normal); unset($arr_period);  unset($arr_total); }?>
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
