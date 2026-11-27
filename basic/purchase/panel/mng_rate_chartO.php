<?php require_once('../../auth.php'); ?>

 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once('../../config.php'); ?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



       <title>Manage Rate Chart : Suryam Group</title>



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



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

    



     <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

    

    <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->



         <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

        <script>

        $(document).ready(function() { 

          startclock ();

        })

        </script>

 <script>//serach option in select box

   $(document).ready(function () {

      $("#mtrl_id,#yearpicker").selectize({

          sortField: 'text'

      });

  });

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

        <div class="row">

                    <div class="col-lg-12">

                       <h4 class="page-header">Manage Rate Chart</h4>

                    </div>

                    <!-- /.col-lg-12 -->







                </div>

                

                                             <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">

                                              <label for="year">Select Year</label>

                                             <select name="yearpicker" class="form-control" id="yearpicker">

                                                    <option value="">---Select Year---</option>



                                                    <script type="text/javascript">

                                                      for (i = new Date().getFullYear(); i > 2000; i--)

                                                       {

                                                         $('#yearpicker').append($('<option />').val(i).html(i));

                                                       }



                                                       // $(document).ready(function(){

                                                       //  $("#yearpicker").change(function(){



                                                       //    alert($(this).val());

                                                       //  })

                                                       // })

                                                    </script>

                                                </select>

<script>

    $(document).ready(function() {

      $("#yearpicker").change(function() { 

        var yr_nm = $(this).val();

        if(yr_nm != "") {

          window.location.href = "mng_rate_chart.php?yearpicker="+yr_nm;

        }

      });

    });

</script>

                                              </div>

                                              <span>

                                              <form name="search" method="get">



                                               <!--  <input type="text" name="yearpicker_nw" id="yearpicker_nw" value="<?php //echo $GET['yearpicker']; ?>"> -->

                                              

                                                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">

                                                  <label for="year">Select Material</label>

                                                <select name="mtrl_id" class="form-control" id="mtrl_id" required="">

                                                    <option value="">--Select Material--</option>

                <?php 

                $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_material` WHERE status='1' ");



                        while ($fetch = mysqli_fetch_object($sql_fetchs)) {

                           echo "<option value='" . $fetch->id."'>" . $fetch->material_name."</option>"; 

                         }

                           ?>

                                                </select>

                                           </div>   

                                          

                                                

                   

                                      

                                              

                                              <div id="btn" class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="display: none;">

                                                

                                             <a href="JavaScript:reload();" class="btn btn-success btn-xs">Search</a>

                    





                    <script>

    $(document).ready(function() {

      $("#mtrl_id").change(function() { 

        var mtrl_id = $(this).val();

        if(mtrl_id != "") {

          $("#btn").show();

        }

      });

    });

</script>                          

</div>   

                </form>







          

         <script type="text/javascript">

function reload()

  {





  var val=search.mtrl_id.value;

 // ;

 

//alert (c);

 var parameterone = (document.location.href.match(/\?/) ? '&' : '?') + 'mtrl_id';



 //alert(parameterone);

 document.location.href = document.location.href + parameterone + '=' + val;



  }

</script>       <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    



          <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">



                              <b>Year:</b> <?php if(isset($_GET['yearpicker'])) {

                                                      echo $_GET['yearpicker'];

                                                    }?>

    

<?php if(isset($_GET['mtrl_id']))  { // Show Only if Search Action Performed ?>



                <span style="float:right; padding-right:10px; margin-top: -49px;">



                <button onClick='javascript:location.href="mng_rate_chart.php?yearpicker=<?php echo date("Y"); ?>"' class="btn btn-primary btn-xs">Refresh</button>



                </span>



              <?php } ?>



                            </div>

                                      

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

                                          <tr>                                    

                                                <th>Sl. No.</th>

                                               <th>Materials</th>

                                                <th>Jan</th>

                                                <th>Feb</th>

                                                <th>Mar</th>

                                                <th>April</th>

                                                <th>May</th>

                                                <th>June</th>

                                                <th>July</th>

                                                <th>Aug</th>

                                                <th>Sep</th>

                                                <th>Oct</th>

                                                <th>Nov</th>

                                                 <th>Dec</th>

                                               

                                          </tr> 

                                        </thead> 

                                        <tbody>





<?php

// Pagination



    

    $query = mysqli_query($con, "SELECT COUNT(*) as num from  prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id  UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' ");

    $total_pages = mysqli_fetch_array($query);

    $total_pages = $total_pages['num'];

  

    $limit = 100;                                 // How many items to show per page

    

  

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

  

    $next = $showing_limit + 1;               // Next page is page + 1

  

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

    if(isset($_GET['mtrl_id'])) // For Search



                 {



          



        $mtrl_id = mysqli_real_escape_string($con,$_GET['mtrl_id']);

           $yr = $_GET['yearpicker'];  // Prevent SQL-Injection







         $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id AND a.`matid`='$mtrl_id' and YEAR(z.`created_on`)='$yr' UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$mtrl_id' and YEAR(s.`created_on`)='$yr' and s.`status`='1' ";

    



                 }



                 else{

$yr = $_REQUEST['yearpicker']; 

            $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and YEAR(z.`created_on`)='$yr'  UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and YEAR(s.`created_on`)='$yr'  and s.`status`='1' ";



}

              // $test2 = "SELECT t.*,s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1'";



            $result = mysqli_query($con,$test);

                        

                 

        

        

          

    $total_results = mysqli_num_rows($result);

    if($total_results == 0) // Set For Record Not Found 

    {

      $Error_message="NO RECORDS FOUND.";

    }

   

$i=$start; 



    while($fetchp=mysqli_fetch_object($result))

      {





?>

  <tr> 

    <td><?php echo $i; ?></td>

                                                <td><?php $mname = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id`=".$fetchp->matid) ;

                                                $mtft = mysqli_fetch_object($mname);



                                                



                                                  //echo $fetchp->matid; ?>

                                                    

                                                      <a href="view_rate_chart.php?id=<?php echo $fetchp->matid; ?>&&yr=<?php echo $yr; ?>" style="text-decoration:none;color:#0d8707;" ><b><?php echo $mtft->material_name;?></b></a>

                                                  </td>

                                                <td><?php 



                                                        $test2 = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='01' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='01' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $result2 = mysqli_query($con,$test2);



if($rw = mysqli_num_rows($result2) > 0){

   $fetchp2=mysqli_fetch_object($result2);

                                                echo 'RS:'.$fetchp2->rate; }?></td>

                                                <td><?php $testfeb = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='02' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='02' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultfeb = mysqli_query($con,$testfeb);

 if($rwfeb = mysqli_num_rows($resultfeb) > 0){

 $fetchpfeb=mysqli_fetch_object($resultfeb);



                                                echo 'RS: '.$fetchpfeb->rate; }?></td>

                                                <td><?php $testmar = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='03' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='03' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultmar = mysqli_query($con,$testmar);

 if($rwmar = mysqli_num_rows($resultmar) > 0){

 $fetchpmar=mysqli_fetch_object($resultmar);



                                                echo 'RS: '.$fetchpmar->rate; }?></td>

                                                <td><?php $testapr = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='04' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='04' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultapr = mysqli_query($con,$testapr);

 if($rwapr = mysqli_num_rows($resultapr) > 0){

 $fetchpapr=mysqli_fetch_object($resultapr);



                                                echo 'RS: '.$fetchpapr->rate; }?></td>

                                                <td><?php $testmay = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='05' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='05' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultmay = mysqli_query($con,$testmay);

 if($rwmay = mysqli_num_rows($resultmay) > 0){

 $fetchpmay=mysqli_fetch_object($resultmay);



                                                echo 'RS: '.$fetchpmay->rate; }?></td>

                                                <td><?php $testjun = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='06' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='06' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultjun = mysqli_query($con,$testjun);

 if($rwjun = mysqli_num_rows($resultjun) > 0){

 $fetchpjun=mysqli_fetch_object($resultjun);



                                                echo 'RS: '.$fetchpjun->rate; }?></td>

                                                <td><?php $testjul = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='07' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='07' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultjul = mysqli_query($con,$testjul);

 if($rwjul = mysqli_num_rows($resultjul) > 0){

 $fetchpjul=mysqli_fetch_object($resultjul);



                                                echo 'RS: '.$fetchpjul->rate; }?></td>

                                                <td><?php $testaug = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='08' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='08' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultaug = mysqli_query($con,$testaug);

 if($rwaug = mysqli_num_rows($resultaug) > 0){

 $fetchpaug=mysqli_fetch_object($resultaug);



                                                echo 'RS: '.$fetchpaug->rate; }?></td>

                                                <td><?php $testsep = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='09' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='09' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultsep = mysqli_query($con,$testsep);

 if($rwsep = mysqli_num_rows($resultsep) > 0){

 $fetchpsep=mysqli_fetch_object($resultsep);



                                                echo 'RS: '.$fetchpsep->rate; }?>

                                                  

                                                </td>

                                                <td><?php $testoct = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='10' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='10' and YEAR(s.`created_on`)='$yr'  ) AS  L    order by L.created_on desc"; 

 $resultoct = mysqli_query($con,$testoct);

 if($rwoct = mysqli_num_rows($resultoct) > 0){

 $fetchpoct=mysqli_fetch_object($resultoct);



                                                echo 'RS: '.$fetchpoct->rate; }?></td>

                                                <td><?php $testnov = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='11' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='11' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultnov = mysqli_query($con,$testnov);

 if($rwnov = mysqli_num_rows($resultnov) > 0){

 $fetchpnov=mysqli_fetch_object($resultnov);



                                                echo 'RS: '.$fetchpnov->rate; }?></td>

                                                <td><?php $testdec = "SELECT  L.created_on,L.rate,L.matid

From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='12' and YEAR(z.`created_on`)='$yr'  UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='12' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 

 $resultdec = mysqli_query($con,$testdec);

 if($rwdec = mysqli_num_rows($resultdec) > 0){

 $fetchpdec=mysqli_fetch_object($resultdec);



                                                echo 'RS: '.$fetchpdec->rate; }?></td>

                                                

       

  </tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='15'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>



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

        <center> <?php require_once('../../footer.php'); ?> </center>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

