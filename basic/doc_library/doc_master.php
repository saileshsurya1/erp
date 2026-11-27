<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); 
 $msg="";
 $mssg="";
 $msgs="";



/*if(isset($_POST['submit']) &&  $_POST['submit']=='SAVE')
{
$dep_id  = mysqli_real_escape_string($con,$_POST['dep_id']);
$doc_id  = mysqli_real_escape_string($con,$_POST['doc_id']);
$created_by     = $_SESSION['ERP_SESS_ID'];
$created_date   = date("Y-m-d");
 $total_count    = count($_POST['entryto']);
 $total_countv   = count($_POST['view']);
 $total_countd   = count($_POST['down']);

for ($j=0; $j<$total_count; $j++) {

    $entry_name = $_POST['entryto'][$j];
    $insert_data = mysqli_query($con,"INSERT INTO doc_entrytouser(dep_id,doc_id,entry_name,created_by,created_date) VALUES('$dep_id','$doc_id','$entry_name','$created_by','$created_date')");


}
for ($k=0; $k<$total_countv; $k++) {

    $view_name = $_POST['view'][$k];
    $insert_data = mysqli_query($con,"INSERT INTO doc_viewtouser(dep_id,doc_id,view_name,created_by,created_date) VALUES('$dep_id','$doc_id','$view_name','$created_by','$created_date')");


}

for ($i=0; $i<$total_countd ; $i++) {

    $download_name = $_POST['down'][$i];
    $insert_data = mysqli_query($con,"INSERT INTO doc_downloadtouser(dep_id,doc_id,download_name,created_by,created_date) VALUES('$dep_id','$doc_id','$download_name','$created_by','$created_date')");


}

$mssg="Access privilege assign successfuly";
}*/


?>

<!DOCTYPE html>

<html>

<head>

  <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Department library: Suryam Group</title>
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

        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css"

         rel = "stylesheet">

      <script src = "https://code.jquery.com/jquery-1.10.2.js"></script>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>

     <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />      
<!-- Calendar -->
<!-- //Calendar -->
        
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>>
 <link href="../css/startmin.css" rel="stylesheet">
<script>

$(document).ready(function() { 

  startclock ();

})

</script>
<style type="text/css">
   .tabs-left {
  border-bottom: none;
  border-right: 1px solid #ddd;
}

.tabs-left>li {
  float: none;
 margin:0px;
  
}

.tabs-left>li.active>a,
.tabs-left>li.active>a:hover,
.tabs-left>li.active>a:focus {
  border-bottom-color: #ddd;
  border-right-color: transparent;
  background:#f90;
  border:none;
  border-radius:0px;
  margin:0px;
}
.nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
}
.tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  
  border-left: 10px solid #f90;
    display: block;
    width: 0;}

.btn-xs {
    padding: 1px 5px;
    font-size: 12px;
    line-height: 1.5;
    border-radius: 3px;
    margin-right: 10px !important;
}
 </style>


</head>

<body>

	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >

               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>

              
            </nav>

        <div id="page-wrapper">

        	<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Document Master</h4>

                    </div>

                 <div class="row">
              <div class="col-xs-2"> <!-- required for floating -->
             
          <!-- Nav tabs -->
          <ul class="nav nav-tabs tabs-left sideways" >
               <?php 
                $entered_by = $_SESSION['ERP_SESS_ID'];
                
                $splrsql = mysqli_query($con, "
                    SELECT x.id, x.dept_name
                    FROM hr_department x
                    INNER JOIN module_set_position y 
                        ON x.id = y.position
                    WHERE y.head_name = '".$entered_by."'
                      AND y.abbreviation = 'DH'
                ");
                
                if(mysqli_num_rows($splrsql) > 0)
                {
                    while($dept_ft = mysqli_fetch_object($splrsql))
                    {
                ?>
                        <li class="department" data-id="<?php echo $dept_ft->id; ?>">
                            <a href="" data-toggle="tab"><?php echo $dept_ft->dept_name; ?></a>
                        </li>
                <?php
                    }
                }
                ?>  
          <input type="hidden" name="search_docname"  id="search_docname" value="<?=$doc_name?>" >
                 
          </ul>
        </div>
          <div class="col-lg-10" >
            <?php if($msg!="") { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <?php if($msgs!="") { echo "<i style=color:#ff0000;>".$msgs."</i>"; } ?>
                 
            <?php if($mssg!="") { echo "<i style=color:#33D15B;>".$mssg."</i>"; } ?>
   <!-- /.panel-heading -->
              <div  id="bind">
                    </div>      
                  
              </div>
      
            </div> 
      <!-- /.col-lg-12 -->

            </div>

     </div>
        <!-- /#page-wrapper -->


<?php require_once('../footer.php'); ?>



   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->

        
</body>

</html>

<script>

$(document).ready(function() {
  
  $(".department").click(function() {

    var dept=$(this).data('id');   

   $.ajax({
          type:'post',
          data:{dep:dept},
          url:'get_doclist.php',
         
          success:function(result){
           
            jQuery('#bind').html(result);
          }
        });
 });

 });



</script>

<script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>






