<?php require_once('../../auth.php');
   require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../../config.php'); 
   ?>
<?php
   if(isset($_GET['id'])){
     $id = $_GET['id'];
     $get_data = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
     if ($get_data->num_rows > 0) {
       while($fetch = mysqli_fetch_assoc($get_data)) {
         if ($fetch['abbreviation'] == "BH") {
           $table = 'module_bsns_unit';
         }else if ($fetch['abbreviation'] == "ZH") {
           $table = 'module_zone';
         }else if ($fetch['abbreviation'] == "DH") {
           $table = 'hr_department';
         }else if ($fetch['abbreviation'] == "VH") {
           $table = 'hr_department';
         }else if ($fetch['abbreviation'] == "PM") {
           $table = 'prj_project';
         }else if ($fetch['abbreviation'] == "PI") {
           $table = 'prj_project';
         }else if ($fetch['abbreviation'] == "SM") {
            $table = 'module_segment';
          }
         // Unit //Zone // Dept. // Project
           $pos_table = mysqli_query($con,"SELECT * FROM ".$table." WHERE id ='".$fetch['position']."'");
           $fetch_pos = mysqli_fetch_object($pos_table);
         // Sub-Project
           $sbpos_table = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id ='".$fetch['sub_prj']."'");
           $fetch_sbpos = mysqli_fetch_object($sbpos_table);
         // Mstr_Emp
           $emp_table = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id ='".$fetch['head_name']."'");
           $fetch_name = mysqli_fetch_object($emp_table);
           $created_by = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id ='".$fetch['created_by']."'");
           $fetch_cby = mysqli_fetch_object($created_by);
         // Main Table (Position-Set)
           $con_date = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
           $fetch_now = mysqli_fetch_object($con_date);
       }
     } else {
       echo "No data found in the table";
     }
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Position : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <!-- Custom menu responcive --> 
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom menu toggle -->
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
      <!-- Custom Fonts -->
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="/basic/images/favicon.png" />
         <script type="text/javascript" charset="utf8" src="//code.jquery.com/jquery-3.5.1.js"></script>
            <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
           <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>    
          <script src="//cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
         <script src="//cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
        <script src="//cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
       <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- Used For Auto Typing Search -->
      <script src="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- Datepicker -->
      <script>
         $(function() {
           $('#datepicker1, #datepicker2').datetimepicker({
             format:'YYYY-MM-DD',
           });
         });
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
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder text-center">View Postition</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <button onClick='javascript:location.href="set_position.php"' class="btn btn-default">Back to List</button>
                     <a href="set_position_edit.php?id=<?php echo $fetch_now->id;?>" class="btn btn-default">Edit</a>
                     <input  type="button" value="Download PDF" onclick="convertHTMLtoPDF()">
                  </div>
               </div>
               <div class="row" id="divID">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5 class="fw-bolder border-bottom" style="color: #5bc0de;">Position Details</h5>
                  </div>
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                     <div class="form-row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="project">Head of:</label>
                              <?php 
                                 if ($table == 'module_bsns_unit') {
                                   echo $fetch_pos->unit_name . " ( Unit )";
                                 }
                                 else if($table == 'module_zone') {
                                   echo $fetch_pos->zone_name . " ( Zone )";
                                 }
                                 else if($table == 'hr_department') {
                                   echo $fetch_pos->dept_name . " ( Dept. )";
                                 }
                                 else if($table == 'module_segment') {
                                   echo $fetch_pos->segment_name . " ( Segment )";
                                 }
                                 else if($table == 'prj_project') {
                                   echo $fetch_pos->pname . " ( Project )";
                                   ?>
                              <br><label for="sub-project">Sub-Project:</label>
                              <?php
                                 echo $fetch_sbpos->spname;
                                 }
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproject">Name:</label>
                              <?php 
                                 echo $fetch_name->fullname;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproject">Assigned By:</label>
                              <?php 
                                 echo $fetch_cby->fullname;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproject">Assigned On:</label>
                              <?php 
                                 echo $fetch_now->created_on;
                                 ?>
                           </div>
                        </div>
                     </div>
                  </form>
                  <?php if($fetch_now->updated_by != '0') {?>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5 class="fw-bolder border-bottom" style="color: #5bc0de;">History</h5>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <table class="table table-striped">
                        <thead>
                           <tr>
                              <th>Slno</th>
                              <th>Updated By</th>
                              <th>Updated On</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $edited = mysqli_query($con,"SELECT * FROM `module_set_position_records` WHERE  set_posn_id ='$id'");
                                $k=0;
                                while($fetch_edited_info = mysqli_fetch_object($edited))
                                { $k++;
                                ?>
                           <tr>
                              <td><?php echo $k;?></td>
                              <td>
                                 <?php
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_edited_info->updated_by'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    echo $fetch_name->fullname;
                                    ?>
                              </td>
                              <td><?php echo $fetch_edited_info->updated_on ; ?></td>
                           </tr>
                           <?php } 
                              ?>
                        </tbody>
                     </table>
                  </div>
                  <?php } ?>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- //.wrapper -->
      <!-- Metis Menu Plugin JavaScript -->  
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->      
      <script src="../js/startmin.js"></script>
      <script type="text/javascript">
      function convertHTMLtoPDF() {
        const { jsPDF } = window.jspdf;
        var doc = new jsPDF('l', 'mm', [1500, 1400]);
        doc.setHeaderFunction(function(pageNumber, pageCount) { // Set header function
          doc.setFontSize(12);
          doc.setTextColor('#333333');
          doc.text('Headline Text', doc.internal.pageSize.getWidth() / 2, 10, { align: 'center' });
          doc.text('Position Details', doc.internal.pageSize.getWidth() / 2, 10, { align: 'center' });
          doc.text('Page ' + pageNumber + ' of ' + pageCount, doc.internal.pageSize.getWidth() - 20, 10);
        });
        var pdfjs = document.querySelector('#divID');
        doc.html(pdfjs, {
          callback: function(doc) { doc.save("PDF_SET-Position.pdf"); },
          x: 20,
          y: 15
        });
      }
    </script>
   </body>
</html>