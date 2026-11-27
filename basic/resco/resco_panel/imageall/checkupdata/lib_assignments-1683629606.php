<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Letter Details : Suryam Group</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>


    
    <style>

      .dropbtn {
        background-color:#75a3a3;
        color: white;
        padding: 5px;
        font-size: 11px;
        border: none;
        cursor: pointer;
      }

      .dropbtn:hover, .dropbtn:focus {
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
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
      }

      .dropdown-content a {
        color: black;
        padding: 5px 5px;
        text-decoration: none;
        display: block;
      }

      .dropdown_nw a:hover {background-color: #ddd;}

      .show {display: block;}

      p {
        margin: 0 0 1px;
      }

      .panel-heading .accordion-toggle:after {
/* symbol for "opening" panels */
font-family: 'Glyphicons Halflings'; /* essential for enabling glyphicon */
content: "\e114"; /* adjust as needed, taken from bootstrap.css */
float: right; /* adjust as needed */
color: grey; /* adjust as needed */
}
.panel-heading .accordion-toggle.collapsed:after {
/* symbol for "collapsed" panels */
content: "\e080"; /* adjust as needed, taken from bootstrap.css */
}

    </style>

    <!-- // -->
    <script>
      $(document).ready(function() {
        $('#pro_id').DataTable({
          pagingType: "full_numbers",
          stateSave: true
        });
      } );
      $(document).ready(function() {
        $('#pro_id2').DataTable({
          pagingType: "full_numbers",
          stateSave: true
        });
      } );
    </script>
    <!--   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script> -->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
      if(window.history.replaceState){
        history.replaceState(null, null, window.location.href);
      }
    </script>


<script>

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
</script>

  </head>
  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">

        <div class="row" style="margin:auto; background-color: #f1f1f1; margin-bottom:20px">
          <?php if(isset($delmsg)) { echo "<i style=color:#449d44;>".$delmsg."</i>"; } ?> 
          <div class="col-lg-10">
            <h4 class="page-header">My Library Assignments List</h4>
          </div>
        </div>
        
      
        <div id="accordion">
          
            <button class="btn btn-default" id="Assign" >Assign Request </button>
            <button class="btn btn-default" id="Submit" >Submit Request </button>

            <hr>

            <!-- @@##$$ JS $$##@@ -->
            <script>
              $(document).ready(function() {
                $('#collapseOne').show();
                $('#collapseTwo').hide();

                $("#Assign").click(function() { 
                  $('#collapseOne').show();
                  $('#collapseTwo').hide();
                });

                $("#Submit").click(function() { 
                  $('#collapseTwo').show();
                  $('#collapseOne').hide();
                });

              });
            </script>
            <!-- @@##$$ JS $$##@@ -->
            <div id="collapseOne">
              <h3>Assign Request</h3>
              <table class="table table-striped table-bordered" id='pro_id'>
                <thead> 
                  <tr> 
                    <th>Sl. No.</th>
                    <th>Asignee</th>
                    <th>Asigning On</th>
                    <th>Submitting On</th>
                    <th>Comments</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr> 
                </thead> 
                <tbody >  
                  <?php
                    $sql = "SELECT ltr_tbl_doc_hist.*,mstr_emp.fullname
                    FROM ltr_tbl_doc_hist INNER JOIN mstr_emp ON ltr_tbl_doc_hist.doc_hist_assignee=mstr_emp.id WHERE ltr_tbl_doc_hist.doc_hist_assignee='".$_SESSION['ERP_SESS_ID']."'";
                    $i=0;
                    $query = mysqli_query($con,$sql);
                    while($fetch=mysqli_fetch_object($query)){ $i++;
                  ?>
                  <tr > 
                    <td><?=$i?></td>
                    <td><?=$fetch->fullname?></td>
                    <td><?=$fetch->doc_hist_assignedDate?></td>
                    <td><?=$fetch->doc_hist_submitDate?></td>
                    <td><?=$fetch->doc_hist_comments?></td>
                    <td>
                      <?php
                        if($fetch->doc_hist_status == 0){echo "Aassign Pending";}
                        if($fetch->doc_hist_status == 1){echo "Aassigned";}
                        if($fetch->doc_hist_status == 2){echo "Submit Pending";}
                        if($fetch->doc_hist_status == 3){echo "Submitted";}
                        if($fetch->doc_hist_status == 4){echo "Assigned By Mistake";}
                      ?>
                    </td>
                    <td>
                      <?php if($fetch->doc_hist_status == 0): ?>
                        <a href="?hist_id=<?=$fetch->doc_hist_id?>&stat=1&doc_id=<?=$fetch->doc_hist_doc?>">Approve </a>
                      <?php elseif($fetch->doc_hist_status == 1): ?>  
                        <a href="?hist_id=<?=$fetch->doc_hist_id?>&stat=2&doc_id=<?=$fetch->doc_hist_doc?>">Submit </a>
                      <?php endif; ?>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
            <div id="collapseTwo">
              <h3>Submit Request</h3>
              <table class="table table-striped table-bordered" id='pro_id2'>
                <thead> 
                  <tr> 
                    <th>Sl. No.</th>
                    <th>Organisation</th>
                    <th>Document Name</th>
                    <th>Document Type</th>
                    <th>Document No.</th>
                    <th>Document Date</th>
                    <th>File No / Page No</th>
                    <th>Custodian</th>
                    <th>Document Status</th>
                    <th>Action</th>
                  </tr> 
                </thead> 
                <tbody >  
                  <!-- OTHER LETTER -->                                     
                  <?php
                    $i=1;
                    $sql1 = "SELECT ltr_tbl_doc_library.*,mstr_emp.fullname,prj_organisation.organisation as org_name
                    FROM ltr_tbl_doc_library INNER JOIN mstr_emp ON ltr_tbl_doc_library.DocLibrary_custodian=mstr_emp.id 
                    INNER JOIN prj_organisation ON ltr_tbl_doc_library.DocLibrary_org=prj_organisation.id WHERE DocLibrary_status=3 AND ltr_tbl_doc_library.DocLibrary_custodian='".$_SESSION['ERP_SESS_ID']."'";
                    
                    $query1 = mysqli_query($con,$sql1);
                    while($fetch=mysqli_fetch_object($query1)){

                  ?>
                    <tr> 

                      <td><?php echo $i; ?></td>
                      <td><?php echo $fetch->org_name; ?></td>
                      <td><?php echo $fetch->DocLibrary_docname; ?></td>
                      <td><?php echo $fetch->DocLibrary_doctype; ?></td>
                      <td><?php echo $fetch->DocLibrary_docno; ?></td>
                      <td><?php echo $fetch->DocLibrary_docdate; ?></td>
                      <td><?php echo $fetch->DocLibrary_fileno; ?> / <?php echo $fetch->DocLibrary_filepage; ?></td>
                      <td><?php echo $fetch->fullname; ?></td>
                      <td>Submit Requested</td>
                      <td>
                        <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModal<?=$i?>">Approve</button>

                        <!-- Modal -->
                        <div class="modal fade" id="myModal<?=$i?>" role="dialog">
                          <div class="modal-dialog">
                          
                            <!-- Modal content-->
                            <div class="modal-content">                            
                              <div class="modal-body">
                              <?php
                                $sql11 = "SELECT * FROM ltr_tbl_doc_hist WHERE doc_hist_doc='".$fetch->DocLibrary_id."'";
                                $query11 = mysqli_query($con,$sql11);
                                $fetch11=mysqli_fetch_all($query11);
                                foreach($fetch11 as $fetch11){}
                              ?>

                                <form action="" method="post">
                                  <div class="form-group">
                                    <label for="email">Assignee:</label>
                                    <select name="Asignee" class="selectpicker form-control" data-live-search="true" data-live-search-style="startsWith" required>
                                      <option value="">--Select--</option>                                          
                                      <?php $dept_qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status` = '1' ");

                                        while ($row_to = mysqli_fetch_object($dept_qry)) { if(isset($fetch11[2])){ if($fetch11[2] == $row_to->id){?>
                                          <option value='<?=$row_to->id?>' <?php if($fetch11[2] == $row_to->id){echo "selected";}  ?>><?=$row_to->fullname?></option>";
                                          <?php }} else {?>
                                            <option value='<?=$row_to->id?>'><?=$row_to->fullname?></option>";
                                      <?php } } ?>     
                                    </select>
                                  </div>
                                  <div class="form-group">
                                    <label for="pwd">Comments:</label>
                                    <textarea class="form-control" name="Comments"><?php if(isset($fetch11[5])){echo $fetch11['5']; }?></textarea>
                                  </div>
                                  <?php if($fetch->DocLibrary_status == 1){ ?>
                                    <button type="submit" class="btn btn-default" name="submit" value="<?php echo $fetch->DocLibrary_id; ?>_2">Out</button>
                                  <?php } else{ ?>
                                    <button type="submit" class="btn btn-default" name="submit" value="<?php echo $fetch->DocLibrary_id; ?>_1">Done</button>
                                  <?php } ?>
                                </form>
                              </div>
                            </div>
                            
                          </div>
                        </div>


                      </td>
                    </tr> 
                  <?php $i++; }  ?>
                </tbody>
              </table>
            </div>

            
          
        </div>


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
if(isset($_GET['stat']) && $_GET['stat'] == 1)
{
  $sql="UPDATE ltr_tbl_doc_library SET DocLibrary_status='0' WHERE DocLibrary_id='".$_GET['doc_id']."'";
  $query1 = mysqli_query($con,$sql);
  
  $sql="UPDATE ltr_tbl_doc_hist SET doc_hist_status='".$_GET['stat']."' WHERE doc_hist_id='".$_GET['hist_id']."'";
  $query1 = mysqli_query($con,$sql);
  
  if($query1)
  {
    header('Location: lib_assignments.php?msg=Udate Sccessful.');
    exit;
  }
}
if(isset($_GET['stat']) && $_GET['stat'] == 2)
{
  $sql="UPDATE ltr_tbl_doc_library SET DocLibrary_status='3' WHERE DocLibrary_id='".$_GET['doc_id']."'";
  $query1 = mysqli_query($con,$sql);
  
  $sql="UPDATE ltr_tbl_doc_hist SET doc_hist_status='".$_GET['stat']."',doc_hist_submitDate='$dt' WHERE doc_hist_id='".$_GET['hist_id']."'";
  $query1 = mysqli_query($con,$sql);
  
  if($query1)
  {
    header('Location: lib_assignments.php?msg=Assign Approved Sccessfully.');
    exit;
  }
}
if(isset($_POST['submit']))
{
  extract($_POST);
  $data = explode('_',$submit);//Asignee
  $dt = date('Y-m-d');

  $sql="UPDATE ltr_tbl_doc_library SET DocLibrary_status='".$data[1]."' WHERE DocLibrary_id='".$data[0]."'";
  $query1 = mysqli_query($con,$sql);
  if($data[1] == 1)
  {
    $sql="UPDATE ltr_tbl_doc_hist SET doc_hist_status='3',doc_hist_submitDate='$dt',doc_hist_comments='$Comments' WHERE doc_hist_doc='".$data[0]."' AND doc_hist_assignee='".$Asignee."' AND doc_hist_status<>'3'";
    $query1 = mysqli_query($con,$sql);
  }
  else
  {
    $sql="INSERT INTO `ltr_tbl_doc_hist`(`doc_hist_doc`, `doc_hist_assignee`, `doc_hist_assignedDate`, `doc_hist_comments`, `doc_hist_status`) 
    VALUES ('".$data[0]."','".$Asignee."','".$dt."','".$Comments."','0')";
    $query1 = mysqli_query($con,$sql);
  }
  if($query1)
  {
    header('Location: lib_assignments.php?msg=Submit Request Approved Sccessfully.');
    exit;
  }
}
?>