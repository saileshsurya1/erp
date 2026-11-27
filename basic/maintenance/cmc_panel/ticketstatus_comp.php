<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['id']))
{
  $prj_id = $_GET['id'];
  $from_date = $_GET['fromdt'];
  $to_date = $_GET['todate'];
  ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Ticket Status : Suryam Group</title>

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
    $(document).ready(function() { 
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
                        <h4 class="page-header">Ticket Status Complete</h4>
                        <span><button onClick='javascript:location.href="ticket_ageing_comp.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button></span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

               <div class="row">
                <div class="col-lg-6">
                  <label for="from_date">FROM DATE:</label>
                  <?php echo $from_date;?>

                </div>
                 <?php
                if($to_date != '')
                {
                ?>
                <div class="col-lg-6">
                  <label for="from_date">To DATE:</label>
                  <?php echo $to_date;?>

                </div>
                <?php
              }
              ?>
                 
               </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                <!--  <div class="panel-heading" style="height:40px;">
                             <span><button type="button"onClick='javascript:location.href="ticketview.php?id=<?php echo $prj_id; ?>&fromdt=<?php echo $from_date;?>&todate=<?php echo $to_date;?>"' class="btn btn-default btn-md active" style="font-weight: bold;">Raise</button>
                                  <button type="button" onClick='javascript:location.href="ticketviewcomp.php?id=<?php echo $prj_id; ?>&fromdt=<?php echo $from_date;?>&todate=<?php echo $to_date;?>"' class="btn btn-success btn-xs" style="font-weight: bold;">Complete</button>
                           
                            </div> -->
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table" style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                <th>SlNO</th>
                                                 <th> Raised Date</th>
                                                <th>Project</th>
                                               <th>Sub Project</th>
                                               <th>Dist</th>
                                               <th>Block</th>
                                               <th>Gram Panchayat</th>
                                               <th>Village</th>
                                               <th>Habitat</th>
                                               <th>Unit</th>
                                               <th>Assigned Date</th>
                                               <th>Complete Date</th>
                                               <th>Ageing</th>
                                               <th>Remark</th>
                                               <th>View</th>
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>
 
<?php
              
                  if($to_date != '')  
                  {
                $result = mysqli_query($con,"SELECT x.*,x.created_on as xcreated_on,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' AND y.complaint_status = '5' AND x.cmplnt_assignedto = '$prj_id' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' ORDER BY x.id"); 
              }else{
                 $result = mysqli_query($con,"SELECT x.*,x.created_on as xcreated_on,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' AND y.complaint_status = '5' AND x.cmplnt_assignedto = '$prj_id' AND DATE(y.created_on) < '$from_date' ORDER BY x.id"); 
              }
               
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                                <tr>  
                        <td><?php echo $i; ?></td>
                        <td><?php 
                        $dt = new DateTime($fetch->created_on);
                          echo $dt->format('Y-m-d');

                        ?></td>
                        <td>
                          <?php
                          $prj_name= mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`='$fetch->costcent' AND `status`='1'");
                          
                          $fetch_prj_name = mysqli_fetch_object($prj_name);
                          echo $fetch_prj_name->pname;
                          ?>
                        </td> 
                        <td></td>
                        <td><?php 
                         $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' ");
                         
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
                        ?></td>
                         <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
                        <td><?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gpid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?></td>
                       <td> <?php
 
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'");
  
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
  
  
  <td></td>
  <td></td>
  <td><?php 
 $assign_dt = new DateTime($fetch->xcreated_on);
echo $assign_dt = $assign_dt->format('Y-m-d');
  ?></td>
  <td>
    <?php
    $comp_date = mysqli_query($con,"SELECT date(comptime) as comptime  FROM `main_sitereports` WHERE `ticket_number` = '$fetch->ticket_number'");
      if(mysqli_num_rows($comp_date)>0)
      {
        $comp_value = mysqli_fetch_object($comp_date);
        echo $rcomp_value->comptime;
      }
      else{
        $comp_date = mysqli_query($con,"SELECT date(comptime) as comptime  FROM `main_sitereports_old` WHERE `ticket_number` = '$fetch->ticket_number'");
        if(mysqli_num_rows($comp_date)>0)
      {
        $comp_value = mysqli_fetch_object($comp_date);
        echo $comp_value->comptime;
      }

      }
    ?>
  </td>
<td>
      <?php
      $close_date = mysqli_query($con,"SELECT date(comptime) as comptime FROM `main_sitereports` WHERE `ticket_number` = '$fetch->ticket_number'");
 $today_date = date("Y-m-d");
      if(mysqli_num_rows($close_date)>0)
      {
        $last_date = mysqli_fetch_object($close_date);
       
        if($last_date->comptime <= $today_date)
        {
           $now = strtotime($last_date->comptime);
           
$your_date = strtotime($assign_dt) ;
$datediff = $now - $your_date;
echo  round($datediff / (60 * 60 * 24));

        }
        else{
          $now = strtotime($today_date); // or your date as well
$your_date = strtotime($assign_dt) ;
$datediff = $now - $your_date;

echo round($datediff / (60 * 60 * 24));
        }
        
      }
      else{
       $close_data = mysqli_query($con,"SELECT date(comptime) as comptime FROM `main_sitereports_old` WHERE `ticket_number` = '$fetch->ticket_number'");

       if(mysqli_num_rows($close_data)>0)
      {
        $last_date = mysqli_fetch_object($close_data);
        if($last_date->comptime <= $today_date)
        {
        $now = strtotime($last_date->comptime);
           
$your_date = strtotime($assign_dt) ;
$datediff = $now - $your_date;
echo  round($datediff / (60 * 60 * 24));

        }
        else{
          $now = strtotime($today_date); // or your date as well
$your_date = strtotime($assign_dt) ;
$datediff = $now - $your_date;

echo round($datediff / (60 * 60 * 24));
        }
      }
     
      }
      
?>
    </td>
     <td>
      <?php
      $remark = mysqli_query($con,"SELECT *  FROM `main_sitereports` WHERE `ticket_number` = '$fetch->ticket_number'");
      if(mysqli_num_rows($remark)>0)
      {
        $remark_value = mysqli_fetch_object($remark);
        echo $remark_value->wrkdtls;
      }
      else{
        $remark = mysqli_query($con,"SELECT *  FROM `main_sitereports_old` WHERE `ticket_number` = '$fetch->ticket_number'");
        if(mysqli_num_rows($remark)>0)
      {
        $remark_value = mysqli_fetch_object($remark);
        echo $remark_value->wrkdtls;
      }

      }

      ?>
     
     </td>
 
                        <!-- <td><?php?></td>
                           <td><?php?></td> -->
                        
                       <!--  <td><?php
                        echo $fetch->workdtls;

                        ?></td> -->
                         <td><a href="vwcomplaint.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
                        
                    </tr>
                    <?php $i++; }unset($qty_ass);  ?>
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
<?php
}
?>