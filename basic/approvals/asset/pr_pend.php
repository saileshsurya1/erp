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

                        <h4 class="page-header">Procurement Pending Request</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                

                <!-- Body Starts Here --> 

                            <!-- <span style="float:right;"> --> 

                <form name='search' method='POST'>  

                                          

                           <!--  </span> -->

                    

                    <div class="row">

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                              <!--   <div class="row"> -->

                                   

                                    

                                    

                            </div>

                                         

                               

                           

                            <!-- /.panel-heading -->

                            <div class="panel-body" style="padding:10px;">

                                <div class="table-responsive">

                                    <table class="table table-striped" style="">

                                        <thead> 

                                            <tr> 

                                                <th>Slno</th>

                                                <th>Asset PR No.</th>

                                                <!-- <th> Material</th>

                                                <th>UOM</th>

                                                <th>QTY</th> -->

                                                <th>Date</th>

                                                <th>Placed By</th> 

                                                <th>Cost Center</th>

                                                <th>Location</th> 

                                                <th>Position</th>

                                                <th>Status</th>

                                                <th>Stdate</th>
                                                <th>LLP Total Amount</th>
                                                <th>Total Amount</th>

                                                <th>Operation</th>

                                            </tr> 

                                        </thead> 

                                        <tbody>







<?php

// Pagination

    

    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `aset_stock_assaignment` where `status`='1'");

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

             

        

            $id = $_SESSION['ERP_SESS_ID'];

            $query = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE req_to = '$id' AND status ='0'");

           // echo "SELECT * FROM aset_pr_req_to WHERE req_to = '$id' AND status ='0'";

            $query_array =  array( );



        

              // echo "SELECT * FROM aset_pr_req_to WHERE req_to = '$id' AND status ='0'";

              while($query_ftch = mysqli_fetch_object($query))

              {

                if($query_ftch->req_to == $id)

                {

                $query_array[] =$query_ftch->pr_id;

                 }

                } 
                $s=1; 
                  // print_r($query_array);

                 foreach ($query_array as $pr_id) 

                 {

                

                $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id  AND x.status = '0' AND x.id = '$pr_id' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC limit $start,$limit"); 

                     

                //echo "SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id  AND x.status = '0' AND x.id = '$pr_id' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC limit $start,$limit";

     

               



        $total_results = mysqli_num_rows($result);

        if($total_results == 0) // Set For Record Not Found 

        {

            $Error_message="NO RECORDS FOUND.";

        }

     

    

    while($fetch=mysqli_fetch_object($result))

        {

?>

                              

                                                       

                                               <tr class="bg-org">  

                        <td ><?php echo $s; ?></td> 

                        <td><?php echo $fetch->aset_pr_no; ?></td>

                        <!-- <td><?php echo $fetch->name; ?></td>

                        <td><?php echo $fetch->uom; ?></td>

                        <td><?php echo $fetch->qty; ?></td> -->

                        <td><?php echo $fetch->created_on; ?></td>

                        <td><?php echo $fetch->fullname; ?></td>

                        <td><?php echo $fetch->pname;?></td>

                        <td><?php echo $fetch->godown; ?></td>

                        <?php

                        $id = $fetch->xid;

                        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                        $fetch_position = mysqli_fetch_object( $query);





                        ?>

                        <td><?php echo $fetch_position->fullname; ?></td>

                        <?php

                        if($fetch->xstatus == '2')

                        {

                            ?>

                            <td><?php echo "rejected";?></td>

                            <?php

                        }

                       

                        else if($fetch->xstatus == '1')

                        {

                            ?>

                            <td><?php echo "approved";?></td>

                            <?php

                        }

                        

                       else

                        {

                            ?>

                            <td><?php echo "pending";?></td>

                            <?php

                        }

                        ?>



                        

                        <td><?php echo $fetch_position->date; ?></td>
                        <td><?php echo $fetch_position->total_lpp_amount; ?></td>
                        <td><?php 
                        $total = $fetch_position->amount + $fetch_position->total_lpp_amount;
                        echo $total; ?></td>

                        

                        <td>

                            

                            <a href="<?php echo SITE_URL;?>/basic/asset/asset_panel/vwpg_pr_data.php?id=<?php echo $fetch->xid; ?>&pg=pndng" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>

                             

                           

                        </td>

                    </tr>

<?php 

$s++;

 }

                  }

                

    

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

                </form>

                <!-- /.row -->

              

       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



  