  <?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> RESCO Ticket Status : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->


<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>


       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

<script>
    $(document).ready(function() { 
        startclock ();

       
    });
</script>
<script type="text/javascript">
                                $(document).ready(function () {
                                $('#f_year').datetimepicker({

                                    format:'YYYY',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>
                               


 <script>
  function getvalue()
 {
  var from_date = document.getElementById('f_year').value;
 
 
  if( from_date != '')
      {

        $.ajax({

                  url:"resco_download.php",
                  data:{p_id:from_date},
                  type:'POST',
                  success:function(data) {

                  var td = $.trim(data);
               
                
                  $("#download").html(td);
                  
                 
      
       }

                });
         $.ajax({
                  url:"search_resco_techticket.php",
                  data:{s_id:from_date},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
               
                 //alert(sd);
                  $("#vn2").html(sd);
                  
                 
      
       }

                });
       // alert(from_date);
       }
                
       

}

</script>
<script type="text/javascript">
   $(document).ready(function() { 
        
  var from_date = document.getElementById('f_year').value;
  var spname =$('#s_spname').val();
  if(spname != '')
  {
 $.ajax({

                  url:"resco_download.php",
                  data:{p_id:from_date,spname:spname},
                  type:'POST',
                  success:function(data) {

                  var td = $.trim(data);
               
                
                  $("#download").html(td);
                  
                 
      
       }

                });
  }
  else{
   $.ajax({

                  url:"resco_download.php",
                  data:{p_id:from_date},
                  type:'POST',
                  success:function(data) {

                  var td = $.trim(data);
               
                
                  $("#download").html(td);
                  
                 
      
       }

                });
 }
       
    });
</script>



 
  <style>
    .table-responsive {
      overflow: scroll;
      height: 500px;
    }
    .table-responsive th {
      position: sticky;
      top: 0;

    }
    table {
      border-collapse: collapse;        
      width: 100%;

    }

    .stickone tr{
background-color: #a2fc8b;


    }
      th {
      background-color: #a2fc8b;
       padding: 10px 40px;
       z-index: 10;
     }
.table-responsive .stickones{
  
   position: sticky;
      top: 30px;
      z-index: 10;

}
 

       

    
    .table-responsive .fixcol {
    /*border-left: solid 1px #DDEFEF;
    border-right: solid 1px #DDEFEF;*/
    left: 0;
    position: sticky;
    top: auto;
     z-index: 3;
     background-color: #a2fc8b;
    /*width: 120px;*/
}
 

   
 /*td:first-child {
  position:sticky;
  left:0;
  z-index: 10;
  
  
  }*/
  </style>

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
                        <h4 class="page-header">Technician Wise Ticket Status</h4>

                    </div>
                    <span >
                          <div id="download"></div>
                          </span>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                
                <!-- Body Starts Here --> 
                            <!-- <span style="float:right;"> --> 
                                               <form name='search' method='POST'>  
                                <div class="row"> 
                                    <div class="col-lg-3">  
                                        <div class="form-group"> 
                                            
                                           <label for="f_year">Year:</label>

                  <input type="text" name="f_year" id="f_year" class="form-control"  autocomplete="off" onblur ="getvalue()" value="<?php echo date("Y");?>" >
                                        </div>
                                     </div>
                                     
                                          
                                            

                                          </form>
                                </div>
                                                       
                           <!--  </span> -->
                    
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                          
                           
                             <input type='hidden' name='s_spname' id="s_spname" value="<?php if(isset($_GET['spname'])){ echo$spname = $_GET['spname'];}?>" >
                            
            
                             <div class="panel-heading" style="height:40px;">
                               <span style="float:right;">
                                <form name='search' method='get'>
                                    <input type='text' name='spname' placeholder='Search Technician-Name' autocomplete='off' style="width:105px;" >
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="resco_technician_ticketstatus.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                             </div>
                            <div class="panel-body" id="vn2">
                                <div class="table-responsive" >
                                    <table class="table table-bordered"  >
                                        <thead> 
                                            <tr  class="stickone"style="background-color:#a2fc8b;"> 
                                              <th >TKT name</th>
                                              <th>Project</th>
                                             <th colspan="3">January</th>
                                             <th  colspan="3">February</th>
                                             <th  colspan="3">March</th>
                                             <th  colspan="3">April</th>
                                             <th  colspan="3">May</th>
                                             <th colspan="3">June</th>
                                             <th  colspan="3">July</th>
                                             <th  colspan="3">August</th>
                                             <th  colspan="3">September</th>
                                             <th  colspan="3">October</th>
                                             <th  colspan="3">November</th>
                                             <th  colspan="3">December</th>
                                             <th  colspan="3">Total</th>
                                             <th  > Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                          <tr class="stickones">
                                            <td class="fixcol"></td>
                                            <td></td>
                                            <td style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td  style="background-color:#FFF192;">% Solved</td>
                                           <td  style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td  style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td style="background-color:#FFF192;">TKT Raised</td>
                                           <td style="background-color:#FFF192;">TKT Solved</td>
                                           <td style="background-color:#FFF192;">% Solved</td>
                                           <td style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td  style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td  style="background-color:#FFF192;">% Solved</td>
                                           <td style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td  style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td  style="background-color:#FFF192;">% Solved</td>
                                           <td style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td  style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td style="background-color:#FFF192;">% Solved</td>
                                           <td class="poscol"></td>
                                          </tr>



<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num_t FROM ( SELECT COUNT(*) as `num` FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.status ='1' GROUP BY x.cmplnt_assignedto) as X");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num_t'];
    
    $limit = 15;                                 // How many items to show per page
    
    
    if(isset($_GET['page'])) { 
        $page = $_GET['page'];
    } else {
        $page = 0;
    }
    
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
    
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
    
    $next = $showing_limit + 1;                 // Next page is page + 1
    
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
        // Previous button
        if ($page > 1) 
         {
            $pagination.= "<a href=\"?page=1\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
         }
        else
         {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

         }
        
        
        if ($page > $last_number)
             {
                  for($i = $last_number; $i <= $last_number+2; $i++)
             
                {
                  $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage\"testj\" id=\"testj\">Last »|</a>";
            }
        else
            {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
        
      
       $pagination.= "</div>\n";       
    }
                
                 if(isset($_GET['spname'])) // For Search
                    {
               $spname = mysqli_real_escape_string($con,$_GET['spname']);
                $result = mysqli_query($con,"SELECT x.*,y.*,z.fullname FROM main_complaints_assigned_to x,main_complaints y,mstr_emp z WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = z.id AND y.status='2' AND x.status ='1' AND z.fullname LIKE '%$spname%' GROUP BY x.cmplnt_assignedto"); 
                
               
                }
                else{
                $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y,prj_project z WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.status ='1' AND z.id=y.costcent GROUP BY x.cmplnt_assignedto ORDER BY x.id limit $start,$limit"); 
               
     }
               
                

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
 $to_day = date("Y");   
$i=$start; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                              
                                               <tr>
                                                <td class="fixcol">

       <?php

       $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->cmplnt_assignedto'");
       
     
      $fetch_name = mysqli_fetch_object($emp);
      echo "<b>".$fetch_name->fullname."</b>";
?>

     </td>
     <td>
         <?php  
        // echo"SELECT `pname` FROM `prj_project` WHERE `id`='$fetch->costcent'";exit;

        $emps = mysqli_query($con,"SELECT `pname` FROM `prj_project` WHERE `id`='$fetch->costcent'");
       
     
      $fetch_names = mysqli_fetch_object($emps);
      echo "<b>".$fetch_names->pname."</b>";?>
     </td>
     
      <?php
       $start_date = $to_day."/01"."/01";
          $end_date = $to_day."/01"."/31";
          ?>
     <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv),2);
}
else{
  echo $slv *100;
}
  ?>

</td>
<?php
          $start_date = $to_day."/02"."/01";
         $leap =  (date('L', strtotime("$to_day-02-01")) ? 'Yes' : 'No');
         if($leap == 'Yes')
         {
          $end_date = $to_day."/02"."/29";

         }
         else{
          $end_date = $to_day."/02"."/28"; 
         }
          
            ?>
      <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td >
              <td style="background-color:#B7E9F7;">
                <?php

  if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>
              </td>
                 <?php
       $start_date = $to_day."/03"."/01";
          $end_date = $to_day."/03"."/31";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
   <?php
       $start_date = $to_day."/04"."/01";
          $end_date = $to_day."/04"."/30";
          ?>
     <td  style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td  style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td  style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
   <?php
       $start_date = $to_day."/05"."/01";
          $end_date = $to_day."/05"."/31";
          ?>
     <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
   <?php
       $start_date = $to_day."/06"."/01";
          $end_date = $to_day."/06"."/30";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/07"."/01";
          $end_date = $to_day."/07"."/31";
          ?>
     <td  style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td  style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                ?>
              </td>
              <td  style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/08"."/01";
          $end_date = $to_day."/08"."/31";
          ?>
     <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
?>

</td>
<?php
       $start_date = $to_day."/09"."/01";
          $end_date = $to_day."/09"."/30";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/10"."/01";
          $end_date = $to_day."/10"."/31";
          ?>
     <td  style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td  style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td  style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/11"."/01";
          $end_date = $to_day."/11"."/30";
          ?>
     <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/12"."/01";
          $end_date = $to_day."/12"."/31";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND y.status='2' AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<td  style="background-color:#FFF192;">
  <?php
 echo $rcv = array_sum($total_raise);
  ?>
</td>
<td  style="background-color:#FFF192;">
  <?php
 echo $slv = array_sum($total_slv);
  ?>
</td>
<td  style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
     
            <td ><a href="resco_tech_details.php?tech_id=<?php echo $fetch->cmplnt_assignedto;?>&date=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>

</tr>
<?php $i++;unset($total_raise);unset($total_slv); } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['spname']))
    {
   echo $pagination;
    } 
?>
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
            
              </form>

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
