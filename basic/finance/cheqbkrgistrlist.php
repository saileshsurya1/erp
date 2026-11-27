<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
   <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Book Register : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
    $(document).ready(function(){
      startclock ();
    })
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dlrtbl,#dolrtbl,#dollartbl,#chqrchk,#chqecr').DataTable({
             dom: 'lBfrtip',
             pagingType: "simple_numbers",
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

  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
      <?php require_once('../header.php'); // include Header Portion ?>
      <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Cheque Book Register List</h4>
          </div>
          <!-- /.col-lg-12 -->
          <?php
          $wher = '';
            if(isset($_GET['srcbtn'])) // For Search
            {
              $selct_typ = $_GET['selct_typ'];
              if($selct_typ == 1)
              {
                $search_data = mysqli_real_escape_string($con, $_GET['search_data']);
                $wher .= " AND d.accnum LIKE '%$search_data%' ";
              }
              if($selct_typ == 2)
              {
                $search_data = mysqli_real_escape_string($con, $_GET['search_data']);
                $wher .= " AND a.`bankname` LIKE '%$search_data%' ";  
              }
              if($selct_typ == 3)
              {
                $search_data = mysqli_real_escape_string($con, $_GET['search_data']);
                $wher .= " AND c.`organisation` LIKE '%$search_data%' "; 
              }
            }
            ?>
        </div>
        <div class ="row">
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 50px;">
              <?php 
              $adtn="";
              $finhdid = array("13","8","216");    // Financial Dept Approval IDs
                          // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
              if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                  $adtn=1;
                }
              ?>
              <div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-6"></div>
                  <div class="col-lg-6"><table>
                    <tr>
                      <form name='search' method='get'>
                      <td><h5>Search</h5></td> 
                      <td width="1%"></td>
                      <td>                        
                        <select name="selct_typ" id="selct_typ" class="form-control" required>
                          <option value>--Select Type Search--</option>
                          <option value = "1">Account No.</option>
                          <option value = "2">Bank</option>
                          <option value="3">Organization </option>

                        </select>
                      </td>
                      <td width="1%"></td>
                      <td>
                        <div class="input-group">
                          <input type="text" name="search_data" id="search_data" class="form-control" placeholder="Search Data" autocomplete="off" required>
                        </div>
                      </td>
                      
                      <td width="1%"></td>
                      <td>
                        <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success">
                      </td>
                    </form>
                      <?php 
                      if(isset($_GET['selct_typ']) || isset($_GET['search_data'])){ ?>
                        <td style="text-align:center;" width="1%"></td>
                        <td align="center">
                        <button onClick='javascript:location.href="cheqbkrgistrlist.php"' class="btn btn-primary">Refresh</button>
                        </td>
                      <?php } ?>
              </tr>
              </table>
                  </div>
                </div>
              </div>                
            </div>  
                <div class="panel-body">
                <!-- uy -->
                <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix">
                    <div style="margin-left:20px;">
                      <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#all" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x,`fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='1' ".$wher." ORDER BY x.`id` desc");
                          
                          $total_results = mysqli_num_rows($result); ?>
                          All (<?php echo "$total_results"?>)</a>
                        </li>
                        <li><a href="#available" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT n.* FROM (SELECT x.*,a.`bankname`,c.organisation as orgstn, d.accnum FROM chq_bkentry x, `fin_bankname` a, prj_organisation c,`fin_bank` d WHERE x.orgs=c.id AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.status='1' AND x.apvl_status='1'  ".$wher." ORDER BY x.`id` desc) AS n JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) totl FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1' GROUP BY x.chqbkenty_id) AS m ON n.id=m.chqbkenty_id");
                          
                          $total_results = mysqli_num_rows($result); ?>
                          Available(<?php echo $total_results; ?>)</a>
                        </li>
                        <li><a href="#complete" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT n.* FROM (SELECT x.*,a.`bankname`,c.organisation as orgstn, d.accnum FROM chq_bkentry x,`fin_bankname` a, prj_organisation c,`fin_bank` d WHERE x.orgs=c.id AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.status='1' AND x.apvl_status='1' ".$wher." ORDER BY x.`id` desc) AS n JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) totl FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND ((x.status='4' OR x.status='2') OR (x.status='4' AND x.status='2')) GROUP BY x.chqbkenty_id) AS m ON n.id=m.chqbkenty_id WHERE m.`totl` = n.`no_of_leaf` ");
                          $total_results = mysqli_num_rows($result); ?>
                          Complete(<?php echo $total_results; ?>)</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <div class="tab-pane fade in active" id="all">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>ISSUE DATE</th>
                                <th>TOTAL CHEQUE</th>
                                <th>NO OF CHEQUE USED</th>
                                <th>NO OF CHEQUE REMAINING</th>
                                <th>NO OF CHEQUE REJECT</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php
                            $result = mysqli_query($con,"SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x,`fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='1' ".$wher." ORDER BY x.`id` desc");
                            
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php echo $fetch->issudt; ?></td>
                                <td><?php echo $fetch->no_of_leaf; ?></td>
                                <td>
                                  <?php
                                  $usdchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlusdchq, y.chqno FROM `chq_bkno_list`x, `chqissueentry` y WHERE x.id=y.chqno AND x.chqbkenty_id='$fetch->id' AND x.status='4'");
                                  if(mysqli_num_rows($usdchq) > 0)
                                  {
                                    $ftchchqusd = mysqli_fetch_object($usdchq);
                                    echo $ftchchqusd->totlusdchq;
                                  }
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $remanchq = mysqli_query($con, "SELECT COUNT(id) as totlrmainchq FROM `chq_bkno_list` WHERE `chq_bkno_list`.chqbkenty_id='$fetch->id' AND `chq_bkno_list`.status='1' AND NOT EXISTS (SELECT * FROM `chqissueentry` WHERE `chqissueentry`.chqno = `chq_bkno_list`.id)");
                                  if(mysqli_num_rows($remanchq) > 0)
                                  {
                                    $ftchreman_chq = mysqli_fetch_object($remanchq);
                                    echo $ftchreman_chq->totlrmainchq;
                                  }
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  //$rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq, y.chqno, y.approvestatus FROM `chq_bkno_list`x, `chqissueentry` y WHERE x.id=y.chqno AND x.chqbkenty_id='$fetch->id' AND y.approvestatus='2' AND x.status='2' ");
                                  $rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$fetch->id' AND x.status='2' ");
                                  if(mysqli_num_rows($rejctchq) > 0)
                                  {
                                    $ftchrejctchq = mysqli_fetch_object($rejctchq);
                                    echo $ftchrejctchq->totlrjctchq;
                                  } 
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <th>
                                  <?php 
                                  //if($fetch->no_of_leaf==$ftchchqusd->totlusdchq){ echo "<span style='color:green'>Complete </span>"; }if($fetch->no_of_leaf!=$ftchchqusd->totlusdchq){ echo "<span style='color:blue'>Available</span>"; } 
                                  //$totlchq = mysqli_query($con, "SELECT COUNT(no_ofchq) as totl FROM `chq_bkno_list` WHERE chqbkenty_id='$fetch->id' AND status='4' OR status='2' ");
                                  $totlchq = mysqli_query($con, "SELECT COUNT(no_ofchq) as totl FROM `chq_bkno_list` WHERE chqbkenty_id='$fetch->id' AND ((status='4' OR status='2') OR (status='4' AND status='2'))");
                                  $ftchtotlchq = mysqli_fetch_object($totlchq);
                                  if($ftchtotlchq->totl == $fetch->no_of_leaf)
                                  {
                                    echo "<span style='color:green'>Complete </span>";
                                  } 
                                  else{
                                    echo "<span style='color:blue'>Available</span>";
                                  }
                                  ?>
                                </th>
                                <td>
                                  <a href="cheqbkrgistrview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------------Available------------->
                      <div class="tab-pane" id="available"> 
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>ISSUE DATE</th>
                                <th>TOTAL CHEQUE</th>
                                <th>NO OF CHEQUE USED</th>
                                <th>NO OF CHEQUE REMAINING</th>
                                <th>NO OF CHEQUE REJECT</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php 
                            $result = mysqli_query($con,"SELECT n.* FROM (SELECT x.*,a.`bankname`,c.organisation as orgstn, d.accnum FROM chq_bkentry x, `fin_bankname` a, prj_organisation c,`fin_bank` d WHERE x.orgs=c.id AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.status='1' AND x.apvl_status='1'  ".$wher." ORDER BY x.`id` desc) AS n JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) totl FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1' GROUP BY x.chqbkenty_id) AS m ON n.id=m.chqbkenty_id ");
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php echo $fetch->issudt; ?></td>
                                <td><?php echo $fetch->no_of_leaf; ?></td>
                                <td>
                                  <?php
                                  $usdchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlusdchq, y.chqno FROM `chq_bkno_list`x, `chqissueentry` y WHERE x.id=y.chqno AND x.chqbkenty_id='$fetch->id' AND x.status='4'");
                                  if(mysqli_num_rows($usdchq) > 0)
                                  {
                                    $ftchchqusd = mysqli_fetch_object($usdchq);
                                    echo $ftchchqusd->totlusdchq;
                                  }
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $remanchq = mysqli_query($con, "SELECT COUNT(id) as totlrmainchq FROM `chq_bkno_list` WHERE `chq_bkno_list`.chqbkenty_id='$fetch->id' AND `chq_bkno_list`.status='1' AND NOT EXISTS (SELECT * FROM `chqissueentry` WHERE `chqissueentry`.chqno = `chq_bkno_list`.id)");
                                  if(mysqli_num_rows($remanchq) > 0)
                                  {
                                    $ftchreman_chq = mysqli_fetch_object($remanchq);
                                    echo $ftchreman_chq->totlrmainchq;
                                  }
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$fetch->id' AND x.status='2' ");
                                  if(mysqli_num_rows($rejctchq) > 0)
                                  {
                                    $ftchrejctchq = mysqli_fetch_object($rejctchq);
                                    echo $ftchrejctchq->totlrjctchq;
                                  } 
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <th>
                                  <?php
                                  $totlchq = mysqli_query($con, "SELECT COUNT(no_ofchq) as totl FROM `chq_bkno_list` WHERE chqbkenty_id='$fetch->id' AND ((status='4' OR status='2') OR (status='4' AND status='2'))");
                                  $ftchtotlchq = mysqli_fetch_object($totlchq);
                                  if($ftchtotlchq->totl == $fetch->no_of_leaf)
                                  {
                                    echo "<span style='color:green'>Complete </span>";
                                  } 
                                  else{
                                    echo "<span style='color:blue'>Available</span>";
                                  }
                                  ?>
                                </th>
                                <td>
                                  <a href="cheqbkrgistrview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!-----------close Available------------->
                      <!--------------- start complete---------->
                      <div class="tab-pane fade" id="complete">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>ISSUE DATE</th>
                                <th>TOTAL CHEQUE</th>
                                <th>NO OF CHEQUE USED</th>
                                <th>NO OF CHEQUE REMAINING</th>
                                <th>NO OF CHEQUE REJECT</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php 
                            $result = mysqli_query($con,"SELECT n.* FROM (SELECT x.*,a.`bankname`,c.organisation as orgstn, d.accnum FROM chq_bkentry x,`fin_bankname` a, prj_organisation c,`fin_bank` d WHERE x.orgs=c.id AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.status='1' AND x.apvl_status='1' ".$wher." ORDER BY x.`id` desc) AS n JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) totl FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND ((x.status='4' OR x.status='2') OR (x.status='4' AND x.status='2')) GROUP BY x.chqbkenty_id) AS m ON n.id=m.chqbkenty_id WHERE m.`totl` = n.`no_of_leaf`");
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php echo $fetch->issudt; ?></td>
                                <td><?php echo $fetch->no_of_leaf; ?></td>
                                <td>
                                  <?php
                                  $usdchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlusdchq, y.chqno FROM `chq_bkno_list`x, `chqissueentry` y WHERE x.id=y.chqno AND x.chqbkenty_id='$fetch->id' AND x.status='4'");
                                  if(mysqli_num_rows($usdchq) > 0)
                                  {
                                    $ftchchqusd = mysqli_fetch_object($usdchq);
                                    echo $ftchchqusd->totlusdchq;
                                  }
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $remanchq = mysqli_query($con, "SELECT COUNT(id) as totlrmainchq FROM `chq_bkno_list` WHERE `chq_bkno_list`.chqbkenty_id='$fetch->id' AND `chq_bkno_list`.status='1' AND NOT EXISTS (SELECT * FROM `chqissueentry` WHERE `chqissueentry`.chqno = `chq_bkno_list`.id)");
                                  if(mysqli_num_rows($remanchq) > 0)
                                  {
                                    $ftchreman_chq = mysqli_fetch_object($remanchq);
                                    echo $ftchreman_chq->totlrmainchq;
                                  }
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$fetch->id' AND x.status='2' ");
                                  if(mysqli_num_rows($rejctchq) > 0)
                                  {
                                    $ftchrejctchq = mysqli_fetch_object($rejctchq);
                                    echo $ftchrejctchq->totlrjctchq;
                                  } 
                                  else{
                                    echo "0";
                                  }
                                  ?>
                                </td>
                                <th>
                                  <?php
                                  $totlchq = mysqli_query($con, "SELECT COUNT(no_ofchq) as totl FROM `chq_bkno_list` WHERE chqbkenty_id='$fetch->id' AND ((status='4' OR status='2') OR (status='4' AND status='2'))");
                                  $ftchtotlchq = mysqli_fetch_object($totlchq);
                                  if($ftchtotlchq->totl == $fetch->no_of_leaf)
                                  {
                                    echo "<span style='color:green'>Complete </span>";
                                  } 
                                  else{
                                    echo "<span style='color:blue'>Available</span>";
                                  }
                                  ?>
                                </th>
                                <td>
                                  <a href="cheqbkrgistrview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------------close complete------------->
                    </div>
                  </div>
                </div>
                <!-- uy -->
                     <!-- /.table-responsive -->
                   </div>
                    <!-- panel body ends-->
            </div>
          </div>
        </div>
        <!-- /row ends here -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../js/startmin.js"></script>
  </body>
</html>