<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if (isset($_GET['apprv_id'])) {

  $id = $_GET['apprv_id'];

  $sel = mysqli_query($con, "SELECT * FROM `pur_rate_request` WHERE `id`=" . $id);
  $sel_ftch = mysqli_fetch_object($sel);

  $no_of = $sel_ftch->no_of_stgs;
  $current_no = $sel_ftch->current_no_of_stages;

  if ($no_of != $current_no) {

    if ($sel_ftch->current_stage == 'Raised') {

      $current = '1';
    } else {

      $req_curnt_id = $sel_ftch->current_stage;
      $get_last_crnt = explode(" ", $req_curnt_id);
      $current = $get_last_crnt[1] + 1;
    }
    $current_stage = 'Stage ' . $current;

    $req_nxt_id = $sel_ftch->next_stage;
    $get_last_nxt = explode(" ", $req_nxt_id);
    $next = $get_last_nxt[1] + 1;

    $next_stage = 'Stage ' . $next;

    $current_no_of_stages = $current_no + 1;

    $rate_req_id = $_GET['apprv_id'];
    $approved_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');


    $nw_qry = mysqli_query($con, "SELECT * FROM `pur_rate_request_apprvl` WHERE `rate_req_id`='$id' order by `id` DESC limit 1;");
    $nw_ftch = mysqli_fetch_object($nw_qry);
    $nw_count = mysqli_num_rows($nw_qry);

    if ($nw_count >= 1) {


      $req_auto_id = $nw_ftch->stage_name;
      $get_last = explode(" ", $req_auto_id);
      $stage = $get_last[1] + 1;
    } else {

      $stage = '1';
    }
    $stage_name = 'Stage ' . $stage;

    $ins_qry = mysqli_query($con, "INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `approved_by`, `created_on`, `status`) VALUES ('$rate_req_id', '$stage_name', '$approved_by', '$created_on', '1')");

    if ($ins_qry) {

      $upqry = mysqli_query($con, "UPDATE `pur_rate_request` SET `current_no_of_stages`='$current_no_of_stages' ,`current_stage`='$current_stage',`next_stage` ='$next_stage' WHERE `id`='$id' ");
    }

    if ($ins_qry) {

      $msg = "Rate Request Approved Successfully."; ?>
      <script type="text/javascript">
        window.setTimeout(function() {
          window.location = 'mng_rate_rqst.php';
        }, 1000);
      </script>
    <?php }
  } //end of if statement.

  else {
    if ($sel_ftch->apprval_flag == '0') {
      $upqry = mysqli_query($con, "UPDATE `pur_rate_request` SET `apprval_flag`='1'  WHERE `id`='$id' ");
    }
    $msg = "Rate Request Already Approved."; ?>
    <script type="text/javascript">
      window.setTimeout(function() {
        window.location = 'mng_rate_rqst.php';
      }, 1000);
    </script>

<?php
  }
} //end of isset

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">


  <title>Manage Rate Request : Suryam Group</title>
  <!-- Bootstrap Core CSS -->


  <!-- Bootstrap Core CSS -->

  <link href="../../css/bootstrap.min.css" rel="stylesheet">
  <!-- MetisMenu CSS -->

  <link href="../../css/metisMenu.min.css" rel="stylesheet">
  <!-- Timeline CSS -->

  <link href="../../css/timeline.css" rel="stylesheet">
  <!-- Custom CSS -->


  <!-- Morris Charts CSS -->

  <link href="../../css/morris.css" rel="stylesheet">
  <!-- Custom Fonts -->

  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">


  <!-- jQuery -->

  <script src="../../js/jquery.min.js"></script>

  <!-- Bootstrap Core JavaScript -->

  <script src="../../js/bootstrap.min.js"></script>





  <link rel="shortcut icon" href="images/favicon.png" />

  <!--Clock-->

  <script src="../../js/clock.js" type="text/javascript"></script>




  <!-- Data tables-->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../../css/startmin.css" rel="stylesheet">
  <!-- // -->

  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <style>
    .dropbtn {
      background-color: #75a3a3;
      color: white;
      padding: 5px;
      font-size: 11px;
      border: none;
      cursor: pointer;
    }

    .dropbtn:hover,
    .dropbtn:focus {
      background-color: #cccc00;
    }

    .dropdown_nw {
      display: inline-block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #f1f1f1;
      min-width: auto;
      overflow: auto;
      box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
      z-index: 1;
    }

    .dropdown-content a {
      color: black;
      padding: 5px 5px;
      text-decoration: none;
      display: block;
    }

    .dropdown_nw a:hover {
      background-color: #ddd;
    }

    .show {
      display: block;
    }
  </style>
  <script>
    $(document).ready(function() {


      $('#pro_id').DataTable({

        pagingType: "full_numbers",
        stateSave: true


      });


    });
  </script>
  <!-- <script>

    function myFunction(str) {
      document.getElementById("myDropdown"+str).classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
      if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
</script> -->
  <script>
    if (window.history.replaceState) {
      history.replaceState(null, null, window.location.href);
    }
  </script>
</head>

<body>

  <div id="wrapper">

    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

      <?php require_once('../../header.php'); // include Header Portion 
      ?>

      <?php require_once('../../menu.php'); // include Menu Portion 
      ?>

    </nav>

    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h4 class="page-header">Manage Rate Request</h4>
          <a href="mng_rate_rqst.php" class="btn btn-default btn-md active">All Request</a>
          <a href="pending_rate_rqst.php" class="btn btn-info btn-xs">Pending Request</a>
        </div>
        <!-- /.col-lg-12 -->
      </div>

      <!-- /.row -->
      <div class="row">
        <!-- Body Starts Here -->
        <?php if (isset($msg)) {
          echo "<b style=color:green;>" . $msg . "</b>";
        } ?>
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading">

              <span><button onClick='javascript:location.href="add_rate_rqst.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD RATE REQUEST</button></span>

              <span style="float:right;">
                <form name='search' method='get'>
                  <input type='text' name='search_by' placeholder='Search By RR No./Project Name' autocomplete='off' style="width:200px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>
              </span>
              <?php if (isset($_GET['search_by'])) { // Show Only if Search Action Performed 
              ?>
                <span style="float:right; padding-right:10px;">
                  <button onClick='javascript:location.href="mng_rate_rqst.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span>
              <?php } ?>

            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
              <div class="table-responsive">
                <table class="table table-striped" style="width:100%;" border='2'>

                  <thead>

                    <tr style="background-color:#a2fc8b;">

                      <th>Sl. No.</th>
                      <th>RR No.</th>
                      <th>Date</th>
                      <th>Material</th>
                      <th>Amount</th>
                      <th>Supplier</th>
                      <th>Project Type</th>
                      <th>Project</th>
                      <th>Sub Project</th>
                      <th>Raised By</th>
                      <th>Status</th>
                      <th>Operations</th>



                    </tr>

                  </thead>

                  <tbody>




                    <?php
                    // Pagination





                    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `pur_rate_request` WHERE `status`='1'");

                    $total_pages = mysqli_fetch_array($query);
                    $total_pages = $total_pages['num'];

                    $limit = 50;                                 // How many items to show per page


                    if (isset($_GET['page'])) {
                      $page = $_GET['page'];
                    } else {
                      $page = 0;
                    }

                    if ($page)
                      $start = ($page - 1) * $limit;          // First item to display on this page
                    else
                      $start = 0;                             // If no page var is given, set start to 


                    /* Setup page vars for display. */
                    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                    $prev = $page - 1;                          // Previous page is page - 1

                    $first_number = $prev + 1;                    // Mid Portion 
                    $showing_limit = $first_number + 2;           // Pagination

                    $next = $showing_limit + 1;               // Next page is page + 1

                    $lastpage = ceil($total_pages / $limit);      // Lastpage is = total pages / items per page, rounded up.
                    $last_number = $lastpage - 2;

                    $pagination = "";

                    if ($lastpage > 1) {
                      $pagination .= "<div class=\"pagination\">";

                      // Previous button
                      if ($page > 1) {
                        $pagination .= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                        $pagination .= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                      } else {
                        $pagination .= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;";
                        $pagination .= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
                      }


                      if ($page > $last_number) {
                        for ($i = $last_number; $i <= $last_number + 2; $i++) {
                          $pagination .= '<a href="?page=' . $i . '">' . $i . '</a> &nbsp;&nbsp;&nbsp;';
                        }
                      } else {
                        for ($i = $first_number; $i <= $showing_limit; $i++) {
                          $pagination .= '<a href="?page=' . $i . '">' . $i . '</a> &nbsp;&nbsp;&nbsp;';
                        }
                      }

                      // Next button
                      if ($page < $last_number) {
                        $pagination .= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                        $pagination .= "<a href=\"?page=$lastpage\">Last »|</a>";
                      } else {
                        $pagination .= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                        $pagination .= "<span class=\"disabled\">Last »|</span>";
                      }


                      $pagination .= "</div>\n";
                    }
                    if (isset($_GET['search_by'])) // For Search
                    {
                      $search_by = mysqli_real_escape_string($con, $_GET['search_by']);
                      //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

                    $result = mysqli_query($con, "SELECT x.*,y.`pname`,z.`fullname`, a.prj_type FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a WHERE (x.`req_no_rr` LIKE '%$search_by%' OR y.`pname` LIKE '%$search_by%') AND x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`prj_type`= a.`id` AND x.`status`='1'  ORDER BY x.`id` DESC limit $start,$limit");
                    } else // For Normal
                    {
                      $result = mysqli_query($con, "SELECT x.*,y.`pname`,z.`fullname`, a.prj_type FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`prj_type`= a.`id` AND x.`status`='1'  ORDER BY x.`id` DESC limit $start,$limit");
                    }



                    $total_results = mysqli_num_rows($result);
                    if ($total_results == 0) // Set For Record Not Found 
                    {
                      $Error_message = "NO RECORDS FOUND.";
                    }

                    $i = $start;
                    //$i=1;
                    while ($fetch = mysqli_fetch_object($result)) {
                    ?>

                      <tr style="background-color:#f5f0f4;">

                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->req_no_rr; ?></td>
                        <td><?php echo $fetch->req_dte_rr; ?></td>
                        <td><?php echo $fetch->mtrls; ?></td>
                        <td><?php echo $fetch->final_amount; ?></td>
                        <td><?=$fetch->supplier?></td>
                        <td><?php echo $fetch->prj_type; ?></td>
                        <td><?php echo $fetch->pname; ?></td>
                        <td><?php echo $fetch->sub_prjct; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php if ($fetch->cncl_flag == 1) {
                              echo "Canceled";
                            } else {
                              echo $fetch->current_stage;
                            } ?></td>
                        <td>

                          <a href="view_rate_rqst.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>

                          <!--                       <div class="dropdown_nw">
                                                    <button class="btn btn-danger dropbtn" onclick="myFunction(<?php //echo $i; 
                                                                                                                ?>);" type="button">Operation
                                                    <span class="caret"></span></button>
                                                    <div id="myDropdown<?php //echo $i 
                                                                        ?>" class="dropdown-content">
                                                         
                                                      <a href="view_rate_rqst.php?id=<?php //echo $fetch->id; 
                                                                                      ?>" ><b>View</b></a>
                                                      <?php //if($fetch->cncl_flag != '1' && $fetch->no_of_stgs !=$fetch->current_no_of_stages ) {
                                                      ?>
                                                        <a href="add_rate_rqst.php?id=<?php //echo $fetch->id; 
                                                                                      ?>" ><b>Edit</b></a>
                                                      <a href="" id="rr_cncl<?php //echo $fetch->id; 
                                                                            ?>"   ><b>Cancel</b></a>
                                                     
                                                     <a href="mng_rate_rqst.php?apprv_id=<?php //echo $fetch->id; 
                                                                                          ?>" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>
                                                      <a href="" id="rr_revise<?php //echo $fetch->id; 
                                                                              ?>"><b>Revise</b></a>
                                                      
                                                     <?php //} 
                                                      ?>
                                                       
                                                    </div>
                                                  </div> -->
                        </td>

                        <script>
                          $(document).ready(function() {


                            $("#rr_cncl<?php echo $fetch->id; ?>").click(function(e) {

                              //e.preventDefault();

                              var cncl = prompt('Why Do You Want To Cancel?');
                              var id = '<?php echo $fetch->id; ?>';

                              if (cncl != null) {
                                $.ajax({
                                  url: "cncl_rate_rqst.php",
                                  data: {
                                    cancel_rsn: cncl,
                                    nw_id: id
                                  },
                                  type: 'POST',
                                  success: function(e) {
                                    alert('Rate Request Cancelled Successfully');
                                  }
                                });

                              } else {
                                prompt.close();

                              }



                            })
                          })
                        </script>

                        <script>
                          $(document).ready(function() {


                            $("#rr_revise<?php echo $fetch->id; ?>").click(function(e) {

                              //e.preventDefault();

                              var rvise = prompt('Why Do You Want To Revise?');
                              var id = '<?php echo $fetch->id; ?>';

                              if (rvise != null) {
                                $.ajax({
                                  url: "rvise_rate_rqst.php",
                                  data: {
                                    revise_rsn: rvise,
                                    nww_id: id
                                  },
                                  type: 'POST',
                                  success: function(e) {
                                    alert('Rate Request Revised Successfully');
                                  }
                                });

                              } else {
                                prompt.close();

                              }



                            })
                          })
                        </script>


                      </tr>


                    <?php $i++;
                    } ?>


                  </tbody>

                </table>
                <?php
                //Displaying Pagination. 

                echo $pagination;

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