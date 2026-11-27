<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<script>
    $(document).ready(function() { 
        startclock ();

        $('#sdate, #tdate').datetimepicker({

            format:'YYYY-MM-DD',

            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom'
            }
        });
    });
</script>
<script type="text/javascript">

function getPic()
{
   var select_search = document.getElementById('select_search').value;
   if(select_search == '1')
   {

     // $('#spname').datetimepicker();
     showDate();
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
<script type="text/javascript">
$(document).ready(function(){
    
$("#submitdt").click(function(){
    
var sdate = $("#sdate").val();
var tdate = $("#tdate").val();
// var HSN = $("#itemcode").val();
// var select = $('#itemtype').val();
// var desc = $("#itemdesc").val();
// var tname = $("#tname").val();

// Checking for Blank Fields.

if( sdate ==''){
$('#sdate').css("border","2px solid #ec1313");
alert("Please provide from date");
$('#sdate').focus();
return false;
}
if( tdate ==''){
  $('#sdate').css("border","1px solid #D3D3D3");
$('#tdate').css("border","2px solid #ec1313");
alert("Please provide the from date ");
$('#tdate').focus();
return false;
}
// if( HSN ==''){
//    $('#itemname, #itemno').css("border","1px solid #D3D3D3");
// $('#itemcode').css("border","2px solid #ec1313");
// alert("Provide HSN code");
// $('#itemcode').focus();
// return false;
// }
// if( select ==''){
//    $('#itemname, #itemno, #itemcode').css("border","1px solid #D3D3D3");
// $('#itemtype').css("border","2px solid #ec1313");
// alert("Select sub-type");
// $('#itemname').focus();
// return false;
// }
// if( desc ==''){
//      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");

// $('#itemdesc').css("border","2px solid #ec1313");
// alert("Provide description ");
// $('#itemdesc').focus();
// return false;
// }

else {
    return true;
}

});
});

</script>
 <script type="text/javascript">
$(document).ready(function(){
    
$("#submitnm").click(function(){
    
var sname = $("#spname").val();
var choose = $("#select_search").val();
// var tdate = $("#tdate").val();
if( choose ==''){
$('#select_search').css("border","2px solid #ec1313");
alert("Please provide field for search");
$('#select_search').focus();
return false;
}

if( sname ==''){
$('#spname').css("border","2px solid #ec1313");
alert("Please provide name for search");
$('#spname').focus();
return false;
}

else {
    return true;
}

});
});

</script>
<!-- <script type="text/javascript">
    
   $("#select_search").change(function(){

 var select = $("#select_search").val();
  if( select == '4'){

   $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });

  }
  else{
    closeDate();
  }

   });
</script> -->



           
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Maintenance Pending Request</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              <!--   <div class="row"> -->
                                   
                                   
                            </div>
                                
                           
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="padding:10px;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                                <th>Slno</th>
                                                
                                                <!-- <th> Material</th>
                                                <th>UOM</th>
                                                <th>QTY</th> -->
                                                <th>Date</th>
                                                <th>REQ NO</th> 
                                                <th>REQ BY</th>
                                                  <th>Position</th>
                                                <th>Status</th> 
                                               
                                                <th>Operation</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>



<?php
// Pagination
 $emp_id = $_SESSION['ERP_SESS_ID'];
//  SELECT COUNT(*) as `num`, x.*,x.id as xid,x.status as xstatus,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND y.status = '0' AND x.status = '0'  AND x.req_by = z.id old query 
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,x.id as xid,x.status as xstatus,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND y.status = '0' AND x.status = '0' AND y.req_to = '$emp_id'  AND x.req_by = z.id  GROUP BY x.asset_req_no ORDER BY x.id DESC");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 30;                                 // How many items to show per page
    
    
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
            $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
            }
        else
            {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
        
      
       $pagination.= "</div>\n";       
    }
             
            $emp_id = $_SESSION['ERP_SESS_ID'];
           
               if(isset($_POST['submitdt']))
                    {
                         $spdate = $_POST['sdate'];
                         $SESSION['spdate']= $spdate;
                        
                         $pdate = $_POST['tdate'];
                         $SESSION['pdate']= $pdate;
                         $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND y.status = '0' AND x.status = '0' AND y.req_to = '$emp_id' AND x.req_by = z.id GROUP BY x.asset_req_no ORDER BY x.id limit $start,$limit"); 
                    }
                    else if(isset($_POST['submitnm'])) // For Search
                    {
               
                $search = $_POST['select_search'];
                // Prevent SQL-Injection
                if($search == '1')
                    {
                      $spname = mysqli_real_escape_string($con,$_POST['spname']);
                      $qut = "x.date = '$spname'";
                    }
                    else if($search == '2')
                    {
                      $spname = mysqli_real_escape_string($con,$_POST['spname']);
                      $qut = "x.asset_req_no = '$spname'";
                    }
                    else if($search == '3')
                    {
                      $spname = mysqli_real_escape_string($con,$_POST['spname']);
                      $qut = " y.fullname LIKE '%$spname%'";
                    }
                     else if($search == '4')
                     {
                      $spname = mysqli_real_escape_string($con,$_POST['spname']);
                      $qut ="y.fullname LIKE'%$spname%'";
                      
                     }
                      else if($search == '5')
                      {
                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                        if($spname == 'approved')
                        {
                          $qut = "x.status = '1' ";
                        }
                        else if($spname == 'rejected')
                        {
                          $qut = "x.status = '2' ";
                        }
                        else if($spname == 'pending')
                        {
                          $qut = "x.status = '0' ";
                        }
                      }
                      if($search != 4)
                      {
                        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z WHERE x.req_by = y.id AND z.req_to = '$emp_id' AND z.req_id = x.id AND x.status = '0' AND z.status = '0'AND $qut GROUP BY x.asset_req_no ORDER BY x.id"); 
                      }
                      else{
                        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z WHERE z.req_to = y.id  AND z.req_id = x.id  AND x.status = '0' AND $qut  AND z.status = '0' GROUP BY x.asset_req_no ORDER BY x.id "); 
                      }
               
                    }

              // echo $query_ftch->req_id;
                    else // For Normal
                    {

                      
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND y.status = '0' AND x.status = '0' AND y.req_to = '$emp_id' AND x.req_by = z.id GROUP BY x.asset_req_no ORDER BY x.id DESC limit $start,$limit"); 
      
               
                }
                $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
        $i = $start;
         while($fetch=mysqli_fetch_object($result))
        {
          ?>
                              
                                                       
                        <tr class="bg-org">  
                        <td><?php echo $i; ?></td> 
                       
                        <td><?php echo $fetch->xdate; ?></td>
                        <td><?php echo $fetch->asset_req_no; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <?php
                        $id_req = $fetch->xid;
                        // echo $id_req;
                        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
                        $fetch_position = mysqli_fetch_object( $query);
                        
                        ?>
                        <td><?php echo $fetch_position->fullname; ?></td>
                        <?php
                          if($fetch->xstatus == '1')
                          {
                            ?>
                            <td>approved</td>
                            <?php
                          }
                          else if($fetch->xstatus == '2')
                          {
                        ?>
                          <td>rejected</td>
                        <?php
                      }
                      else{
                        ?>
                        <td>pending</td>
                        <?php
                      }
                      ?>
                        <td>
                            
                            <a href="<?php echo SITE_URL;?>/basic/asset/asset_panel/aset_maintainvwpg.php?id=<?php echo $fetch->xid; ?>&a_id=<?php echo $fetch->asset_id; ?>&pg=pndng" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>
                             
                           
                        </td>
                    </tr>
<?php $i++; }
    
?>
   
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
              
            
             


      