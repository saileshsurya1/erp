<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['itemsbmt']))

{

  $project = $_POST['project'];

  $sub_project = $_POST['sub_project'];

  //$fetch_uniqueid = rand(100000, 999999);

  $fetch_uniqueid = date("Ymdhis");

  // $query = mysqli_query($con,"SELECT x.*,y.*,Z.* FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$project' AND y.sp_name = '$sub_project'");

  // $query_fetch_unique_id = mysqli_fetch_object($query);

  // $fetch_uniqueid = $query_fetch_unique_id->unique_id;

  $date = date('y-m-d');



  $pej_insert = mysqli_query($con,"INSERT INTO `main_prj` (`project`,`sub_project`,`unique_id`, `status`, `created_on`) VALUES ('$project', '$sub_project','$fetch_uniqueid','1','$date')");

  $last_id = mysqli_insert_id($con);

  $check = $_POST['chkbox_ind'];

    $total = count($check);

    // echo $total;

    for($i = 0; $i < $total; $i++) { 

if(isset($_POST['chkbox_ind'][$i]))

{

     $chk = $_POST['chkbox_ind'][$i];

    $dist = $_POST['dist'.$chk];

    // echo $dist;



    $block = $_POST['block'.$chk];

    $gp = $_POST['gp'.$chk];
    $vill = $_POST['vill'.$chk];

    $habitat = $_POST['habitat'.$chk];

    $unit_no = $_POST['qty'.$chk];

    $comp_unit = $_POST['comp_unit'.$chk];

    $raise_unit =$_POST['raise_unit'.$chk];



   $tostal = count($_FILES['file_att'.$chk]['name']);





   for( $x=0 ; $x < $tostal ; $x++ ) {

       // echo $fname8;

    // exit();

// Returns Filename without extention  a



$fname8 = pathinfo($_FILES['file_att'.$chk]['name'][$x], PATHINFO_FILENAME);

$exn8 = pathinfo($_FILES['file_att'.$chk]['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg

if($_FILES['file_att'.$chk]['name'][$x]=='') // Returns Filename without extention  a)

{ 

  $docs8 =  '';

 }

else

{

  $docs8 = $fname8.'-'.time().'.'.$exn8;

}



$target = "att_doc/";

$target = $target . $docs8;

$pic=($_FILES['file_att'.$chk]['name'][$x]);

if(move_uploaded_file($_FILES['file_att'.$chk]['tmp_name'][$x], $target)) {

    //Tells you if its all ok

    echo "The file ". basename( $_FILES['file_att'.$chk]['name'][$x]). " has been uploaded, and your information has been added to the directory";

} else {

    //Gives and error if its not

    echo "Sorry, there was a problem uploading your file.";

}

//  

$filepath[]= $docs8;



// $file_uopload = mysqli_query($con,"INSERT INTO `main_prj_details` (`comp_cert`) VALUES ('$docs8')");

   }

// print_r($filepath);

$file_name = implode(",",$filepath);

// echo $file_name;

// exit();

     $prj_details_insert = mysqli_query($con,"INSERT INTO `main_prj_details` (`p_id`,`chk_box`,`dist`,`block`, `gp`,`vill`, `habitat`,`unit_no`,`complet_unit`,`unique_id`,`raise_unit`,`comp_cert`,`approve_status`,`status`,`date`) VALUES ('$last_id','$chk', '$dist','$block','$gp','$vill','$habitat','$unit_no','$comp_unit','$fetch_uniqueid','$raise_unit','$file_name','0','1','$date')");

     // echo "INSERT INTO `main_prj_details` (`p_id`,`chk_box`,`dist`,`block`, `gp`, `habitat`,`unit_no`,`complet_unit`,`unique_id`,`raise_unit`,`comp_cert`,`approve_status`,`status`,`date`) VALUES ('$last_id','$chk', '$dist','$block','$gp','$habitat','$unit_no','$comp_unit','$fetch_uniqueid',$raise_unit','$file_name','0','1','$date')";

     unset($filepath);

     // exit();

  }

   

}



if($prj_details_insert && $pej_insert){

      $msg="CMC Handover is successful";

      header("Location: cmc_handover.php?msg=$msg");



  }

  else {

       $msgel="Unsuccessfull in handover...retry again";

}



}

?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title> CMC Handover : Suryam Group</title>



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



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->

    

     <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

    

    <link rel="shortcut icon" href="../../images/favicon.png" />

    

<!-- Calendar -->

<script type="text/javascript" src="../../calendar/datepicker.js"></script>

<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>

<!-- //Calendar -->



<!-- Used For Auto Typing Search -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    

<!-- // Used For Auto Typing Search-->    

    

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

  <!-- Data tables-->

          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

           <link href="../../css/startmin.css" rel="stylesheet">

          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

        <!-- // -->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<script type="text/javascript">

   $(document).ready(function(){

    $("#project").change(function(){

      var project = $("#project").val();

      if(project != '')

      {

         $.ajax({

                  url:"cmsc_handover_subproject.php",

                  data:{s_id:project},

                  type:'POST',

                  success:function(data) {



                  var sd = $.trim(data);



                  $("#sub").html(sd);

            

       }



                });

       }

      

    });

   



  });

</script>

<script>

$(document).ready(function(){

  $('#gp').tooltip();

  $('#unit').tooltip();

  $('#cu').tooltip();

  $('#ap').tooltip();

  $('#rp').tooltip();  

  $('#tr_start').tooltip();

  $('#tr_comp').tooltip();  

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

                 <div class="row">

                    <div class="col-lg-12">

                        <center><h4 class="page-header">CMC Handover</h4></center>

                       <span><button onClick='javascript:location.href="handover_listing.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>

                </span>

              <?php 

                if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }

              ?>

                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                <div class="row">



                     <form name="form" method="post" class="forms-sample" enctype='multipart/form-data' >

                      <fieldset>

                      <div class="row">

                         <div class="col-lg-3">  

                                <div class="form-group"> 

                                        <label for="project">Project</label>

                                        <select name="project" id="project" class="form-control">

                                            <option>--Select Project Name--</option>

                                            <?php

                                            

                        $eq = "SELECT * FROM `prj_project` WHERE `status`='1'";

                        $efq=mysqli_query($con,$eq); 



                        while ($egq = mysqli_fetch_object($efq))

                            {

                              $select='';

                            if($egq->id==$ftch_dtl->sub_type){

                              $select='selected';

                            } 

                          echo '<option value="'. $egq->id . '"'.$select.'>'.$egq->pname.'</option>';

                            }

                      ?>

                                        </select> 

                                </div>

                                 <script type="text/javascript">

  $(document).ready(function () {

      $('#project,#sub_p').selectize({

          sortField: 'text'

      });

  });

</script>

                    </div>



                        <div class="col-lg-3">  

                                <div class="form-group" id="sub"> 

                                        <label for="sub_project">Sub Project</label>

                                        <select name="sub_project" id="sub_p" class="form-control">

                                            

                                         <option>--Select-Sub-Project--</option>   

                                        </select> 

                                       <!--  <script type="text/javascript">

                            $(document).ready(function () {

                                $('#serch1').selectize({

                                    sortField: 'text'

                                });

                            });

                          </script> -->

                                        

                          </div>



                    </div>



                          

                        

                      </fieldset>

                   

                        <div id="cmc_table"></div>

                 

            

                    </form>



                

                <p style="padding-top:20px;">&nbsp;</p>

                            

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

   