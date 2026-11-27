<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php $type= $_REQUEST['type'];?>
 <script>
 $(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
 </script>

                            <!-- /.panel-heading -->
<div class="panel-body" id="prlistdiv" style="padding: 5px;overflow:auto;">
                                    <table class="table table-striped" style="width:100%;" border='2'>
                                                                                <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                      <th>Sl. No.</th>
                                      <th>PR No.</th>
									  <th>PR Date</th>
                                      <th>PR Type</th>
                                      <th>Request By</th>
                                      <th>Approved Date</th>
                                      <th>Complete Date</th>
                                      <th>Status</th>
                                      <th>Ageing</th>
                                      <th>Operation</th>             
                                           </tr>
                                        </thead> 
<tbody>
    <?php
    
if($type=="EPC"){
    // Pagination


    $query = mysqli_query($con, "SELECT  COUNT(*) as num FROM `prj_requisition` x, `prj_req_approval` a WHERE x.`unique_id` = a.`unique_id` AND x.`project_type` in('EPC', 'Office')  AND a.`approve` NOT IN('0')");
    
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 50;                                 // How many items to show per page
    
  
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
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
     {
      $pagination.= '<a href="javascript:void()" onclick="getPage(1)">|« First</a> &nbsp;&nbsp;&nbsp;'; // First Page Link
      $pagination.= '<a href="javascript:void()" onclick="getPage('.$prev.')">« Previous</a> &nbsp;&nbsp;&nbsp;';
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
                  $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
        {
            $pagination.= '<a href="javascript:void()" onclick="getPage('.$next.')">Next »</a> &nbsp;&nbsp;&nbsp;';
        $pagination.= '<a href="javascript:void()" onclick="getPage('.$lastpage.')">Last »|</a>';
        }
        else
        {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
        if(isset($_GET['search_by'])) // For Search
          {
            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

            $result = mysqli_query($con,"SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE  x.`reqno` LIKE '%$search_by%' AND x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` AND x.`project_type` in('EPC', 'Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`reqno` asc limit $start,$limit");
                

          }
        else // For Normal
          {

            $result = mysqli_query($con,"SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` AND x.`project_type` in('EPC', 'Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`reqno` asc limit $start,$limit");
                        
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
    <td><?php echo $fetch->reqno;?></td>
	<td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
    <td><?php echo $fetch->project_type;?></td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->approval_date));?></td>	
    <td>
        <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM prj_requisition_bom x, prj_requisition y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'EPC' AND y.`pr_no` = '$fetch->reqno'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'EPC' AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getprdetails.php?id=<?php echo $fetch->reqno; ?>&u_id=<?php echo $fetch->unique_id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; } 
}else if($type=="CMC"){
    // Pagination


    
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `main_pr_req` WHERE `approval` = '2'");
    
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 50;                                 // How many items to show per page
    
  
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
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
     {
      $pagination.= '<a href="javascript:void()" onclick="getPage(1)">|« First</a> &nbsp;&nbsp;&nbsp;'; // First Page Link
      $pagination.= '<a href="javascript:void()" onclick="getPage('.$prev.')">« Previous</a> &nbsp;&nbsp;&nbsp;';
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
                  $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
        {
            $pagination.= '<a href="javascript:void()" onclick="getPage('.$next.')">Next »</a> &nbsp;&nbsp;&nbsp;';
        $pagination.= '<a href="javascript:void()" onclick="getPage('.$lastpage.')">Last »|</a>';
        }
        else
        {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
        if(isset($_GET['search_by'])) // For Search
          {
            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE  x.`cmcpr_no` LIKE '%$search_by%' AND x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc limit $start,$limit");
            
                

          }
        else // For Normal
          {
            $result = mysqli_query($con,"SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc limit $start,$limit"); 
            
                        
          }
        
        
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=$start;
              


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM main_approval_accept x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
            $ftc4 = mysqli_fetch_object($qrt4);
                ?>
    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch->cmcpr_no;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
    <td>CMC</td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
    <td>
        <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM main_pr_req_detail x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'CMC' AND y.`pr_no` = '$fetch->cmcpr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'CMC' AND x.`pr_no` = '$fetch->cmcpr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
            
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getcmcprdetails.php?id=<?php echo $fetch->cmcpr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; } 
} else if($type=="RESCOCMC"){

    // Pagination


    
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `resco_pr_req` WHERE `approval` = '2'");
    
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 50;                                 // How many items to show per page
    
  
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
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
     {
      $pagination.= '<a href="javascript:void()" onclick="getPage(1)">|« First</a> &nbsp;&nbsp;&nbsp;'; // First Page Link
      $pagination.= '<a href="javascript:void()" onclick="getPage('.$prev.')">« Previous</a> &nbsp;&nbsp;&nbsp;';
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
                  $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
        {
            $pagination.= '<a href="javascript:void()" onclick="getPage('.$next.')">Next »</a> &nbsp;&nbsp;&nbsp;';
        $pagination.= '<a href="javascript:void()" onclick="getPage('.$lastpage.')">Last »|</a>';
        }
        else
        {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
        if(isset($_GET['search_by'])) // For Search
          {
            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            
            $result = mysqli_query($con,"SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE  x.`rescopr_no` LIKE '%$search_by%' AND x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc limit $start,$limit");
                

          }
        else // For Normal
          {
            
            $result = mysqli_query($con,"SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc limit $start,$limit");
                        
          }
        
        
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=$start;
               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM resco_approval_accept x, resco_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
            $ftc4 = mysqli_fetch_object($qrt4);
                            
                ?>
    <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch->rescopr_no;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
    <td>CMC</td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
    <td>
        <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'RESCO CMC' AND y.`pr_no` = '$fetch->rescopr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'RESCO CMC' AND x.`pr_no` = '$fetch->rescopr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getrescocmcprdetails.php?id=<?php echo $fetch->rescopr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; }  
}else if($type=="ASSETS"){

    // Pagination


    
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `aset_pr` x, `aset_req_details` y WHERE x.`status` = '1' AND x.id = y.asset_id");
    
    
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 50;                                 // How many items to show per page
    
  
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
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
     {
      $pagination.= '<a href="javascript:void()" onclick="getPage(1)">|« First</a> &nbsp;&nbsp;&nbsp;'; // First Page Link
      $pagination.= '<a href="javascript:void()" onclick="getPage('.$prev.')">« Previous</a> &nbsp;&nbsp;&nbsp;';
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
                  $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="javascript:void()" onclick="getPage('.$i.')">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
        {
            $pagination.= '<a href="javascript:void()" onclick="getPage('.$next.')">Next »</a> &nbsp;&nbsp;&nbsp;';
        $pagination.= '<a href="javascript:void()" onclick="getPage('.$lastpage.')">Last »|</a>';
        }
        else
        {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
        if(isset($_GET['search_by'])) // For Search
          {
            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            
            
            $result = mysqli_query($con,"SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE  x.`aset_pr_no` LIKE '%$search_by%' AND x.`req_by` = b.`id` AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc limit $start,$limit");
                

          }
        else // For Normal
          {
            
            
             $result = mysqli_query($con,"SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE x.`req_by` = b.`id` AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc limit $start,$limit");            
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
    <td><?php echo $fetch->aset_pr_no;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
    <td>CMC</td>
    <td><?php echo $fetch->fullname;?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->approve_date));?></td>   
    <td>
        <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM aset_pr_detail x, aset_pr y WHERE x.`last_id` = y.`id` AND x.`id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'ASSETS' AND y.`pr_no` = '$fetch->aset_pr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'ASSETS' AND x.`pr_no` = '$fetch->aset_pr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                echo date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                echo '';
              }
            
        ?>
    </td>
    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
    <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
        ?>
    </td>    <td nowrap>
        <a onClick="window.open('getassetsprdetails.php?id=<?php echo $fetch->aset_pr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>
                         
                         
                      </td>
</tr>
<?php $i++; }
}?>
</tbody>
                                    </table>
                                    <?php 
//Displaying Pagination. 
 
   echo $pagination;
  
?>

                                </div>
                                <!-- /.table-responsive -->