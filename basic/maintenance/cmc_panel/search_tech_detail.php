<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['tech_id']))
{
  $tech_id = $_GET['tech_id'];
  $from_date = $_GET['from_date'];
  $to_date = $_GET['to_date'];
  
  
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
<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>
<script type="text/javascript">
                                $(document).ready(function () {
                                $('#from_date,#to_date').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>
                               <script>
  function sum()
 {
  var from = document.getElementById('from_date').value;
  var to = document.getElementById('to_date').value;
   var id = document.getElementById("tech_id").value
  

 if(from != '')
      {
       window.location.href= 'search_tech_detail.php?from_date=' + from+'&to_date='+to+'&tech_id='+id;

       //   $.ajax({
       //            url:"search_tech_detail.php",
       //            data:{s_id:from,f_id:to,tech_id:id},
       //            type:'POST',
       //            success:function(data) {

       //            var sd = $.trim(data);
                 
       //            $("#vn2").html(sd);
                  
                 
      
       // }

       //          });
       //    $.ajax({
       //            url:"download_serch.php",
       //            data:{ab:from,bc:to,cd:id},
       //            type:'POST',
       //            success:function(data) {

       //            var dow = $.trim(data);
                
       //            $("#search_download").html(dow);
       //          }
       //        });
       //    $.ajax({
       //            url:"detal_data.php",
       //            data:{abc:from,bcd:to,cde:id},
       //            type:'POST',
       //            success:function(data) {

       //            var dow = $.trim(data);
                
       //            $("#search_data").html(dow);
       //          }
       //        });
       //    $.ajax({
       //            url:"detal_data.php",
       //            data:{abc:from,bcd:to,cde:id},
       //            type:'POST',
       //            success:function(data) {

       //            var dow = $.trim(data);
                
       //            $("#search_data").html(dow);
       //          }
       //        });
          
       }

}
</script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">

function getPic()
{
   var select_search = document.getElementById('select_search').value;
   if(select_search == '10' )
   {

     // $('#spname').datetimepicker();
    $('#ldt').load('dropdown.php').fadeIn('fast');
   }
   else
   {
   $('#ldt').load('gettxtfld.php').fadeIn('fast');
   }
}







function showDate()
{
    $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });
}
 function closeDate(){
      $('#spname').datepicker({
      format: "YYYY-MM-DD"
    }).on('change', function(){
        $('.datepicker').hide();
    });

 }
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
                        <h4 class="page-header">Ticket Status</h4>
                        <span>
                          <div id=search_download>
                          <?php
                            if(isset($_GET['spname']))
                            {
                              $search = $_GET['select_search'];
                 
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            ?>
                          <a href="download_tecnician_details.php?from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>&tech_id=<?php echo $tech_id;?>&search=<?php echo $search?>&spname=<?php echo $spname;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;" ><b>Download</b></a>
                          <?php
                        }else{
                          ?>
                           <a href="download_tecnician_details.php?from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>&tech_id=<?php echo $tech_id;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;" ><b>Download</b></a>
                          <?php
                        }
                        ?>
                          
                          <button onClick='javascript:location.href="technician_ticketstatus.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                        </div>
                      </span>
                    
                    <!-- /.col-lg-12 -->
                </div>
                <div id="search_data">
               <div class="row">
                <div class="col-lg-4">
                  <label for="tech_name">Technician Name:</label>
                  <?php $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tech_id'");
       
     
      $fetch_name = mysqli_fetch_object($emp);
      echo $fetch_name->fullname;?>

                </div>
                <div class="col-lg-4">
                  <label for="from_date">FROM DATE:</label>
                  <?php echo $from_date;?>

                </div>
                <div class="col-lg-4">
                  <label for="from_date">To DATE:</label>
                  <?php echo $to_date;?>

                </div>
                 
                 </div>
               </div>
               <div class="row"> 
                       <form name='search' method='POST'>  
                                    <div class="col-lg-3">  
                                        <div class="form-group"> 

                    <label for="from_date">From Date:</label>

                  <input type="text" name="from_date" id="from_date" class="form-control"  autocomplete="off"  value="<?php echo $from_date?>">
                  
                            </div>
                                     </div>
                                      <div class="col-lg-3">  
                                          <div class="form-group"  > 

                    <label for="to_date">To Date:</label>
                    <input type="text" name="to_date" id="to_date" class="form-control"  onblur="sum()" value="<?php echo $to_date?>">
                     
                
              

                  
                            </div>
                                     </div>
                                     <input type="hidden" name="tech_id" id="tech_id" value="<?php echo $tech_id;?>">
                                     
                                           <!-- <div class="col-lg-3">  
                                                <div class="form-group"> 
                                                    <input type='submit' name="submitdt" id="submitdt" value='Search' class="btn btn-success btn-xs">
                                                </div>
                                            </div>
                                        -->
                                        
                                           <!--  -->
                                  </form>
                                </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default" id="vn2">
                                 <div class="panel-heading" style="height:40px;">
                                  <div id="serch_button">
                             <span><button type="button"onClick='javascript:location.href="search_tech_detail.php?tech_id=<?php echo $tech_id; ?>&from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>"' class="btn btn-default btn-md active" style="font-weight: bold;">Raise</button>
                                  <button type="button" onClick='javascript:location.href="tech_comp.php?tech_id=<?php echo $tech_id; ?>&from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>"' class="btn btn-success btn-xs" style="font-weight: bold;">Complete</button></span>
                                    <span style="float:right;">
                                <form name='search' method='get' action="search_tech_detail.php?tech_id=<?php echo $tech_id; ?>&from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>">
                                    <div class="col-lg-3" style="margin-right: 20px;">
                                          <select  name="select_search"  id="select_search" style="height: 21px; " onchange="getPic()">
                                             <option value>--select by search--</option>
                                              <option value="1">Project</option>
                                              <option value = "2">Sub Project</option>
                                              <option value = "3">Distict</option>
                                              <option value = "4">Block</option>
                                              <option value = "5">Gram Panchayat</option>
                                              <option value="6">Village</option>
                                               <option value="7">Habitat</option>
                                                <option value="8">Unit</option>
                                                <option value="9">Complete Date</option>
                                             <option value="10">Status</option>
                                             
                                             </select>
                                        </div>
                                    <div class="col-lg-3" style="margin-right: 20px;">
                                               <div id="ldt">

                                                 <input type='text' name='spname' placeholder='Search Technician Details'  id="spname" autocomplete="off" >&nbsp &nbsp &nbsp
                                                </div>
                                                </div>
                                               
                                                  <input type="hidden" name="tech_id" id="tech_id" value="<?php echo $tech_id;?>" >
                                                  <input type="hidden" name="from_date" id="from_date" value="<?php echo $from_date;?>" >
                                                  <input type="hidden" name="to_date" id="to_date" value="<?php echo $to_date;?>" >
                                                
                                                 <div class="col-lg-1" style="margin-left: 10px;">
                                        <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs" >
                                      <!--   </div> -->
                                        
                                </div>
                                    <!-- <input type='submit' value='Search' class="btn btn-success btn-xs"> -->
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="search_tech_detail.php?tech_id=<?php echo $tech_id; ?>&from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                            </div>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" >
                                    <table class="table table-bordered">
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
                                               <th>Complete Date</th>
                                               <th>Status</th>
                                               <th>Engineer</th>
                                               <th>View</th>
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>



<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND x.status ='1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 10;                                 // How many items to show per page
    
    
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
            $pagination.= "<a href=\"?page=1&tech_id=$tech_id&from_date=$from_date&to_date=$to_date\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev&tech_id=$tech_id&from_date=$from_date&to_date=$to_date\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                  $pagination .= '<a href="?page='.$i.'&tech_id='.$tech_id.'&from_date='.$from_date.'&to_date='.$to_date.
                  '"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'&tech_id='.$tech_id.'&from_date='.$from_date.'&to_date='.$to_date.
                  '"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next&tech_id=$tech_id&from_date=$from_date&to_date=$to_date\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage&tech_id=$tech_id&from_date=$from_date&to_date=$to_date\"testj\" id=\"testj\">Last »|</a>";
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
                    $search = $_GET['select_search'];
                    if($search == 1)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                  $result = mysqli_query($con,"SELECT x.*,y.*,z.pname FROM main_complaints_assigned_to x,main_complaints y,prj_project z WHERE x.ticket_number = y.ticket_number AND y.costcent = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.pname LIKE'%$spname%'  ORDER BY y.created_on "); 
                }
                // else if($search == 2)
                // {
                //      $spname = mysqli_real_escape_string($con,$_GET['spname']);
                //     $result = mysqli_query($con,"SELECT x.*,y.*,z.pname FROM main_complaints_assigned_to x,main_complaints y,prj_project z WHERE x.ticket_number = y.ticket_number AND y.costcent = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.pname LIKE'%$spname%'  ORDER BY y.created_on ");
                // }
                else if($search == 3)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,y.*,z.distname FROM main_complaints_assigned_to x,main_complaints y,prj_district z WHERE x.ticket_number = y.ticket_number AND y.did = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.distname LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 4)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,y.*,z.blockname FROM main_complaints_assigned_to x,main_complaints y,prj_block z WHERE x.ticket_number = y.ticket_number AND y.bid = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.blockname LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 5)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,y.*,z.gpname FROM main_complaints_assigned_to x,main_complaints y,prj_gpanchayat z WHERE x.ticket_number = y.ticket_number AND y.vid = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.gpname LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 6)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,y.*,z.villagename FROM main_complaints_assigned_to x,main_complaints y,prj_village z WHERE x.ticket_number = y.ticket_number AND y.gid = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.villagename LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 10)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     if($spname == '1')
                     {
                       $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$tech_id' AND y.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date'  ORDER BY y.created_on limit $start,$limit"); 
                     }
                     else if($spname =='2')
                     {
                       $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$tech_id' AND y.status ='5'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date'  ORDER BY y.created_on limit $start,$limit"); 
                     }

                   
                }
                 // Prevent SQL-Injection
               
              }
              else{
                    
                $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date'  ORDER BY y.created_on limit $start,$limit"); 
              }
     
               
                

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
$i=$start; 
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
  if($fetch->complaint_status == '5')
  {
  echo $fetch->closedt;
}
  ?></td>

    <td>
      <?php
      $status = mysqli_query($con,"SELECT y.sname FROM main_complaints x,mstr_status y WHERE x.complaint_status=y.id AND x.id='$fetch->id'");
      $fetch_status = mysqli_fetch_object($status);
      echo $fetch_status->sname;
?>
    </td>
     <td>
      <ul>
       <?php
      $engineer = mysqli_query($con,"SELECT y.cmplnt_assignedto FROM main_complaints x, main_complaints_assigned_to y WHERE x.ticket_number =y.ticket_number AND x.id='$fetch->id'");
     


      while($fetch_emp = mysqli_fetch_object($engineer))
      {
        ?>
        <li>
          <?php
      $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch_emp->cmplnt_assignedto'");
     
      $fetch_name = mysqli_fetch_object($emp);
      echo $fetch_name->fullname;
      ?>
    
    </li> 
    <?php
    } 
?>
</ul>
     </td>
 
                        <!-- <td><?php?></td>
                           <td><?php?></td> -->
                        
                       <!--  <td><?php
                        echo $fetch->workdtls;

                        ?></td> -->
                         <td><a href="../vwcomplaint.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
                        
                    </tr>
                    <?php $i++; }unset($qty_ass);  ?>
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