<?php 
    require_once('../auth.php');
    require_once('../authadmin.php'); // Set This Page For Only Admin Accessible 
    require_once('../config.php'); 
?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Listing Page>
    # Page Name: mng_bankname.php <self page name>
    # About Page: This page For Listing Page Of Bank Name.
            
    # Creation By: Reemarani Prusty <who created the page>
    # Creation Date: 2021-11-13 <page creation date>
    
    # Modification By: Gayatri Gochhayat <who modify the page>
    # Modification Date: 2022-09-05 <page modification date>
    
    # Linked Page(s): add_banknm.php <pages name that link with this page>
    # Database Tables: mst_fin_bankname.
     <tables name that link with this page>
    -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Manage Bank Name : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- // Used For Auto Typing Search-->
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
        <script>
            $(document).ready(function () {
                $('#bank_id,#createdby').selectize({
                    sortField: 'text'
                  });
                });
        </script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Bank Name</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <?php /*
                                <div class="panel-heading">
                                    <span><button onClick='javascript:location.href="add_banknm.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD Bank Name</button>
                                    </span>
                                    <span style="float:right;">
                                       <form name='search' method='get'>
                                          <input type='text' name='bnkname' placeholder='Search Bank Name' autocomplete='off' style="width:95px;" required>
                                          <input type='submit' value='Search' class="btn btn-success btn-xs">
                                       </form>
                                    </span>
                                    <?php if(isset($_GET['bnkname'])) { // Show Only if Search Action Performed ?>
                            <span style="float:right; padding-right:10px;">
                            <button onClick='javascript:location.href="mng_bankname.php"' class="btn btn-primary btn-xs">Refresh</button>
                            </span>
                            <?php } ?>
                        </div>
                        <?php */?>
                        <div class="panel-heading" style="height: 70px;">
                            <?php
                                $whr_bankname = "";
                                $whr_creatby = "";
                                if (isset($_GET['srcbtn']) && $_GET['srcbtn'] = 'Search') {
                                    if (isset($_GET['bank_id']) && $_GET['bank_id'] != '') {
                                      $bank_id = $_GET['bank_id'];
                                      // echo "<br>$org<br>";
                                      $whr_bankname .= "  AND   x.`id` = '" . $bank_id . "'";
                                    }
                                    if (isset($_GET['createdby']) && $_GET['createdby'] != '') {
                                      $createdby = $_GET['createdby'];
                                      $whr_creatby .= " AND x.`created_by` = '" . $createdby . "'";
                                    }
                                }
                                ?>
                            <div class="row">
                                <div class="col-lg-12">
                                    <table class="table-responsive">
                                        <tr>
                                            <form name='search' method='get' action="">
                                                <td width="20%">
                                                    <div class="form-group">
                                                        <label for="pname">Bank Name</label>
                                                        <select name="bank_id" id="bank_id" class="form-control">
                                                            <?php
                                                                if (isset($_GET['bank_id'])) {
                                                                  $bank_id = $_GET['bank_id'];
                                                                  if ($bank_id != '') {
                                                                    $bankdtls= mysqli_query($con, "select * from fin_bankname where id='$bank_id' order by bankname desc");
                                                                    $bankdetails = mysqli_fetch_object($bankdtls);
                                                                    echo "<option value='" . $bankdetails->id . "'>" . $bankdetails->bankname . "</option>";
                                                                  }
                                                                }
                                                                ?>
                                                            <option value="">-- Select Bank Name-- </option>
                                                            <?php
                                                                $dptqry = "SELECT * FROM `fin_bankname` where `status`='1' AND id != 0";
                                                                $fetdptqry = mysqli_query($con, $dptqry);
                                                                while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $getdptj->id . '">' . $getdptj->bankname . '</option>';
                                                                }
                                                                ?>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td width="1%"></td>
                                                <td width="28%">
                                                    <div class="form-group">
                                                        <label for="pname">Created By</label>
                                                        <select name="createdby" id="createdby" class="form-control">
                                                            <?php
                                                                if (isset($_GET['createdby'])) {
                                                                  $createdby = $_GET['createdby'];
                                                                  if ($createdby != '') {
                                                                    $orgnm = mysqli_query($con, "select * from mstr_emp where  id='$createdby'");
                                                                    $orgdetl = mysqli_fetch_object($orgnm);
                                                                    echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->fullname . "</option>";
                                                                  }
                                                                }
                                                                ?>
                                                            <option value="">---   Select Created By   ---</option>
                                                            <?php
                                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                                                $efq = mysqli_query($con, $eq);
                                                                while ($egq = mysqli_fetch_object($efq)) {
                                                                  echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                                                                }
                                                                ?>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td width="1%"></td>
                                                <td>
                                                    <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" >
                                                </td>
                                            </form>
                                            <?php
                                                if (isset($_GET['bank_id']) || isset($_GET['createdby']) ||isset($_GET['assignby']) || isset($_GET['assignto']) || isset($_GET['status'])) { ?>
                                            <td style="text-align:center;" width="1%"></td>
                                            <td align="center">
                                                <form name='refresh' method='get' action="mng_bankname.php">
                                                    <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                                                </form>
                                            </td>
                                            <?php } ?>
                                            <td width="40%"></td>
                                            <td align="center">
                                                <span><button onClick='javascript:location.href="add_banknm.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD Bank Name</button></span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Slno</th>
                                            <th>Bank Name</th>
                                            <th>Created By</th>
                                            <th>Created On</th>
                                            <th>Operations</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            // Pagination
                                                $query = mysqli_query($con, "SELECT COUNT(*) as `num` FROM `fin_bankname` x WHERE x.`status` ='1' ORDER BY x.`bankname` DESC");
                                                $total_pages = mysqli_fetch_array($query);
                                                $total_pages = $total_pages['num'];
                                                $limit = 4;    // How many items to show per page\
                                                if(isset($_GET['page'])) {
                                                    $page = $_GET['page'];
                                                } else {
                                                    $page = 0;
                                                }
                                                if($page)
                                                    $start = ($page - 1) * $limit;          // First item to display on this page
                                                else
                                                    $start = 0; 
                                                /* Setup page vars for display. */
                                                if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                                $prev = $page - 1;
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
                                                    }else{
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
                                                $result = mysqli_query($con,"SELECT * FROM `fin_bankname` x WHERE `status`='1' $whr_bankname $whr_creatby ORDER BY `id` DESC limit $start,$limit");            
                                                $total_results = mysqli_num_rows($result);
                                                if($total_results == 0) // Set For Record Not Found 
                                                {
                                                    $Error_message="NO RECORDS FOUND.";
                                                }
                                                $i=$start; 
                                                while($fetch=mysqli_fetch_object($result)){
                                            ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $fetch->bankname; ?></td>
                                            <td><?php 
                                                $sqlemp= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                                
                                                $fethemp= mysqli_fetch_object($sqlemp);
                                                
                                                 echo $fethemp->fullname;
                                                
                                                ?></td>
                                            <td><?php echo $fetch->created_on; ?></td>
                                            <td><a href="add_banknm.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs">Edit</a></td>
                                        </tr>
                                        <?php $i++; } ?>
                                        <?php // Error Message For Record Not Found.
                                            if(isset($Error_message))
                                              {
                                            echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
                                              }
                                            ?>
                                    </tbody>
                                </table>
                                <?php 
                                    //Displaying Pagination. 
                                     if(!isset($_GET['bname']))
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
    </body>
</html>