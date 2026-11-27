<?php 
   require_once('../../auth.php');
   require_once('../../config.php');
   $sessionid = $_SESSION['ERP_SESS_ID'];
?>
 <?php
if(isset($_POST['sbmt'])){
//$code = $_POST['preg_replace('/[^A-Za-z0-9\- ]/', '', strtolower($title))'];
        $title=$_POST['title'];
        $code=$_POST['code'] ;
        $value=$_POST['value'];
        //$post['code']=$title;
        $createdby = $_SESSION['ERP_SESS_ID'];
        $createdby=$_POST['created_by'];
        //$my_date = date("Y-m-d H:i:s");
        $my_date=$_POST['date("Y-m-d H:i:s")'];
    // $title = $_POST['title'];
    // $value = $_POST['value'];
    // $createdby = $_SESSION['ERP_SESS_ID'];
    // $time = date("Y-m-d H:i:s");
        $sql="INSERT INTO `target_mstr_setting`( `code`, `title`, `value`, `created_by`, `time`) VALUES ('$code','$title','$value','$created_by','$time')";
        $result = mysqli_query($con,$sql);
}
?>
<?php 
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
     $result =mysqli_query($con,"DELETE FROM `target_mstr_setting` WHERE `id`='$user_id'");

     if($result==TRUE){
        echo "<alert>bv<alert>";
     
  // header('location:settingmaster2.php');
   }
}
    ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Achievement : Suryam Group</title>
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

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->      
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

   <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>
    
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
     
      <!-- Calendar -->
      <!-- <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/> -->
      <!-- //Calendar -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->

      <style type="text/css">
         .form-control { padding: 5px 5px; }
      </style>
    
      <script>
         $(document).ready(function() { 
           startclock ();
         });            
      </script>
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
      
      <script>
    function confirmation(){
        if(confirm("Are you sure want to delete?"))
            return true;
        else
            return false;
    }
      
  </script>
  <script>
    $(document).ready(function () {
             $('#example').DataTable();
             $("#sbmt").click(function(){
                var title = $("#title").val();
                 var value = $("#value").val();
                 var table='<?=$table?>';
                 if(title==""){
                     $("#title").focus();
                     $("#errstr").text("!title is Required");
                     $("#errordiv").show().delay(6000).fadeOut();
                     return false;
                 }
                     else if(value==""){
                     $("#value").focus();
                     $("#errstr").text("!value is Required");
                     $("#errordiv").show().delay(6000).fadeOut();
                     return false;
                 }
             });
         });

</script>
<script>
 $(document).on('click', '#update', function() {
                 
                 //alert(editname);
                 var editvalue=$("#value").val();
                 if(editvalue==""){
                     $("#errstr2").text("! Value is required");
                     $("#errordiv2").show().delay(6000).fadeOut();
                     $("#editvalue").focus();
                 }
             });
             </script>

   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row pt-2">
                  <div class="col-lg-12">
                     <h4 class="float-left"><b>Setting Master2</b></h4>
                  </div>
                  <!-- <div class="col-lg-2">
                     <a class="btn btn-primary float-right" href="add_target.php">Add Target</a>
                  </div> -->
               </div><!-- /.row -->
               <div class="row">
                   <form name="form" method="post" class="forms-sample" >
                       <div class="col-lg-6">
                           <div class="panel panel-default">
                              <div class="panel-heading"><strong>Setting List</strong></div>
                              <div class="panel-body">
                                  <div class="table-responsive">
                                    <!-- <div id="example_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="dataTables_length" id="example_length">
                                                    <label>Show
                                                        <select name="example_length" aria-controls="example" class="form-control input-sm">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                        </select>
                                                            entries
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div id="example_filter" class="dataTables_filter">
                                                        <label>
                                                            Search
                                                            <input type="search" class="form-control input-sm" placeholder aria-controls="example">
                                                        </label>
                                                    </div>
                                                </div> -->
                                      <table class="table table-bordered table-hover" id="example">
                                        <thead> 
                                              <tr> 
                                                  <th width="10%">S/N</th>
                                                  <th>Title</th>
                                                  <th>Code</th>
                                                  <th>Value</th>
                                                  <th width="20%">Action</th>
                                              </tr> 
                                          </thead>
                                          <tbody>
                                             
                                          <?php
                                          $sno = 1;
                                          $sql = "SELECT * FROM target_mstr_setting";
                                          $result = mysqli_query($con,$sql);
                                             if ($result->num_rows > 0) {
                                             while ($row = $result->fetch_assoc()) {
                                          ?>
                                        <tr>
                                        <td><?php echo $sno++; ?></td>
                                        <td><?php echo $row['title']; ?></td>
                                        <td><?php echo $row['value']; ?></td>
                                        <td><?php echo $row['code']; ?></td>
                                        <td>

                                            <input type="button" name="edit"value="Edit" id="<?php echo $row['id']; ?>"class="btn btn-xs btn-primary"  data-toggle="modal" data-target="#myModal">
                                             <input type="button" id="<?php echo $row['id']; ?>" onclick="return confirmation()" name="delete" value="Delete" class="btn btn-xs btn-danger">
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                                        </tbody>
                                        </table>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-6">
                           <div class="panel panel-default">
                              <div class="panel-heading"><strong>Add Settings</strong></div>
                              <div class="panel-body">
                                 <div class="col-lg-12">
                                    <div class="col-lg-4">              
                                         <div class="form-group">
                                         <label for="center">Title</label>
                                         <input type="text" class="form-control" name="title" id="title"  >
                                         </div>
                                     </div>
                                     <div class="col-lg-4">              
                                         <div class="form-group">
                                         <label for="center">Value</label>
                                         <input type="text" class="form-control" name="value" id="value" >
                                         </div>
                                     </div>
                                     <div class="col-lg-2">  
                                         <div class="form-group">
                                         <input type="submit" value="SUBMIT" name="sbmt" id="sbmt" class="btn btn-success mr-2" style="margin-top: 24px;"> 
                                         </div>
                                     </div>
                                     <div class="col-lg-4">  
                                         <div class="form-group" id="errordiv" style="display:none;padding-top: 28px;">
                                         <strong style="color:red;" id="errstr"></strong>
                                         </div>
                                     </div>
                                 </div>
                              </div>
                           </div>
                       </div>
                   </form>

               </div>
            </section>
         </div>
          <!-- Modal -->

             <div class="modal fade" id="myModal" role="dialog">
                 <div class="modal-dialog">
                     <div class="modal-content">
                         <div class="modal-header">
                             <button type="button" class="close" data-dismiss="modal">&times;</button>
                             <h4 class="modal-title">Edit Master</h4>
                         </div>

                         <div class="modal-body">
                             <form method="POST">    
                                 <div class="form-group">
                                    <div class="form-group">
                                    <label for="namme">Title :</label>
                                     <input type="" class="form-control"  name="title" value="<?php echo $title; ?>" readonly>
                                     <input type="hidden" class="form-control"  value="">
                                     <label for="namme">Value :</label>

                                     <input type="text" class="form-control"  name="value" value="<?php echo $value; ?>">
                                     <input type="hidden" class="form-control"  value="">
                                 </div>

                                 <div class="row">
                                     <div class="col-lg-3">
                                         <input type="submit" name="update" id="update" value="update" class="btn btn-primary btn-sm" onclick="">  
                                     </div>
                                     <?php
                                      if(isset($_POST['update'])){
                                        $title = $_POST['title'];
                                          $value = $_POST['value'];
                                          $user_id = $_POST['id'];
                                          $sql="UPDATE `target_mstr_setting` SET `value`='$value' WHERE `id`='$user_id'"; 
                                        $result = mysqli_query($con,$sql);
                                          if ($result == TRUE) {
                                              echo"";
                                          }
                                      }
                                          if(isset($_GET['id'])){
                                              $user_id = $_GET['id'];
                                            $sql="SELECT * FROM `target_mstr_setting`  WHERE `id`='$user_id'";
                                            $result=mysqli_query($con,$sql);
                                              if($result->num_rows>0){
                                                  while ($row = $result->fetch_assoc()) {
                                                    $title = $row['title'];
                                                    $value = $row['value'];
                                                     $id=$row['user_id'];
                                                 }
                                                 
                                           
                                            ?>
                                            
                                     <div class="col-lg-7">  
                                         <div class="form-group" id="errordiv2" style="display:none;padding-top: 5px;">
                                             <strong style="color:red;" id="errstr2"></strong>
                                         </div>
                                     </div>
                                    <?php
                                 }
                              }
                         
                              ?>
                              

                                 </div>
                             </form>
                         </div>
                         <div class="modal-footer">
                             <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                         </div>
                     </div>

                 </div>
             </div>
         <!-- Modal -->
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>  
