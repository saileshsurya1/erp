<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <DD Register>
   # Page Name: dd_register.php <self page name>
   # About Page: This page For DD Register.
           
   # Creation By: Gayatri <who created the page>
   # Creation Date: 2021-11-17 <page creation date>
   
   # Linked Page(s): dd_register.php,dd_abtns.php,dd_operation.php,registerdd_chek.php,downloadddl.php,downloadscl.php,vwdd_reg.php <pages name that link with this page>
   # Database Tables: fin_ddtls.
   #Link Master tables: fin_bank,mst_emp.
    <tables name that link with this page>
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register DD : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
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
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <link href="../css/startmin.css" rel="stylesheet">
        <!-- Data tables-->
        <script>
            $(document).ready(function() { 
                startclock ();
                $("#orgnst").change(function(){
                    var orgnst =$(this).val();
                    if(orgnst !=''){
                        $.ajax({
                            url:"dd_abtns.php",
                            data:{orgnioprt:orgnst},
                            type:'POST',
                            success:function(data) {
                                $("#showbtns").html(data);
                            }
                        })
                    }
               });
            });
        </script> 
    </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;" >
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header">Register DD</h4>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <span> 
            <?php if(isset($_GET['msg'])) {
               $msg = $_GET['msg'];
               
               echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
               } ?>
            </span>
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="orgnst">Oraganisation:</label>
                     <select name="orgnst" id="orgnst" class="form-control">
                        <option value="">-- Select --</option>
                        <?php 
                           $tdatel= date('Y-m-d');
                           $slctqry =mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_ddtls` x, `prj_organisation` y WHERE x.`orgns_dd`=y.`id` AND (x.`status`='2' or x.`status`='5' or x.`status`='10' or x.`status`='11' or x.`ddexpr_date` < '$tdatel')  Group By x.`orgns_dd`");
                           while ($fetchorg= mysqli_fetch_object($slctqry)) {
                            echo '<option value="'.$fetchorg->orgns_dd.'">'.$fetchorg->organisation.'</option>';
                           }
                        ?>
                     </select>
                  </div>
               </div>
            </div>
            <!-- /.row -->
            <div id="showbtns"  class="row">   
            </div>
            <!-- /.row -->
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