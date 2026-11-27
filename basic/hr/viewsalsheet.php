<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php'); ?>

<?php require_once('../config.php'); ?>

<?php 

if(isset($_GET['year']) && $_GET['month']){



$yr = $_GET['year'];
$mnth = $_GET['month'];
$yrmn = $yr.','.$mnth;



   $ftqry = mysqli_query($con, "SELECT * FROM hr_salary_slip WHERE month_name = '$yrmn' AND status='1'");

   $fetch = mysqli_fetch_object($ftqry);

}



?>

<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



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



<!--//Clock-->

<style>

  @media print {
            #salsheet {
              display: none;
            }
          }

 </style> 





</head>

<body>

<!-- <div id="wrapper"> -->

  

        <!--     <div id="page-wrapper"> -->

              <div class="row">

                     <div class="col-lg-12">

                    

                        <span style="float:right;">

    <a  class="btn btn-warning btn-xs" id="salsheet" onclick="javascript:window.print();" style="font-weight: bold;">Print</a>

    </span>

    

                    </div> 

                     

                    <!-- /.col-lg-12 -->

                </div>

     

                <!-- /.row -->

 

                <!-- Body Starts Here -->    



                <div class="panel-body">

                                 <div class="table-responsive">

                                    <table border="1" width="96%" >

                                    	<thead>

                                    <tr ><th colspan="21" style="text-align: center">SURYA INTERNATIONAL</th></tr>

                                    <tr ><th colspan="21" style="text-align: center">Salary Sheet For - <?php echo $fetch->month_name; ?></th></tr> 

                                    		<tr>

                                    			<th>Sl No</th>

                                    			<th>Name</th>

                                    			<th>Location</th>

                                    			<th>Basic</th>

                                    			<th>HRA</th>

                                    			<th>Medical Allowance</th>

                                    			<th>Conveyance</th>

                                    			<th>SPL Allowance</th>

                                    			<th>Gross</th>

                                    			<th>Payble Days</th>

                                    			<th>Payble Gross</th>

                                    	     <th>PF Employer</th>

                                    			<th>PF</th>

                                    			<th>Salary Advance</th>

                                    			<th>Loan Advance</th>

                                    			<th>Employee Mobile Policy</th>

                                    			<th>TDS</th>

                                    			<th>Food Coupon</th>                                    			

                                    			<th>Net Take Home</th>

                                    			<th>Net Salary</th>

                                    			<th>CTC</th>





                                    		</tr>

                                    	</thead>

                                    	<tbody>

                                    		<?php 

                      

                      $query = mysqli_query($con , "SELECT x.*,y.`fullname`,z.`lname`,a.`unique_id`,d.`current_salary` FROM `hr_salary_slip` x,`mstr_emp`y,`hr_location` z,`hr_salary_allocation` a, `hr_assign_department` d WHERE x.`employee_name_id`=a.`emp_name_id` AND x.`employee_name_id`=d.`empname_id` AND x.`employee_name_id`=y.`id` AND d.`costcenter_id`=z.`id` AND x.`status`='1' AND x.`month_name`='".$yrmn."' ");

                          $i=1;

                while($row = mysqli_fetch_object($query)){



                     ?>                         

                                                 <tr>

                                                 	<td><?php echo $i; ?></td> 

                                                    <td><?php echo $row->fullname; ?></td>

                                                    <td><?php echo $row->lname; ?></td>





                  <?php

												$results = mysqli_query($con,"SELECT * from `hr_salary_earning` WHERE  `unique_id` = '$row->unique_id'");

												while ($fthearnings = mysqli_fetch_object($results))

												 {

													?>

													<td><?php echo $fthearnings->gross_earning; ?></td>





                  <?php $g_earn[]= $fthearnings->gross_earning;  

                        } ?>



                                                    



													<td class="gross" ><?php echo $row->total_gross_earn; ?></td>

													<td><?php echo $row->present_days; ?></td>

                          <td class="paygross"><?php echo $row->total_earn_amnt; ?></td>





												<?php

												$results_deduct = mysqli_query($con,"SELECT * from `hr_salary_deduction` WHERE  `unique_id` = '$row->unique_id'");

												while ($fthdeduct = mysqli_fetch_object($results_deduct))

												 {

													?>

													<td ><?php echo $fthdeduct->gross_deduction; ?></td>



                                                <?php  $g_deduct[]= $fthdeduct->gross_deduction; 

                                              } ?>

<script>

  $(document).ready(function(){

    var sum = 0;

      $(".gross").each(function(){

        sum += +$(this).html();



      });

      $(".totalgross").html(sum.toFixed(2));

    });



  $(document).ready(function(){

    var sum1 = 0;

      $(".paygross").each(function(){

        sum1 += +$(this).html();



      });

      $(".totalpaygross").html(sum1.toFixed(2));

    });



  $(document).ready(function(){

    var sum2 = 0;

      $(".nettake").each(function(){

        sum2 += +$(this).html();



      });

      $(".totalnet").html(sum2.toFixed(2));

    });



  $(document).ready(function(){

    var sum2 = 0;

      $(".ctc").each(function(){

        sum2 += +$(this).html();



      });

      $(".totalctc").html(sum2.toFixed(2));

    });

</script>





                                                 <td class="nettake"><?php echo $row->net_amnt; ?></td>

													                       <td><?php echo $row->net_amnt; ?></td>

                                                  <td class="ctc"><?php echo $row->current_salary; ?></td>

 													



                                                 </tr>











                                    		<?php $i++; } ?>



<?php // Calculation for Earning 



$basic=0; $hr=1; $ma=2; $conv=3; $sa=4;

$total_basic = 0;$total_hr = 0;$total_ma = 0;$total_conv = 0;$total_sa = 0;



$k=0;

while($k < ($i-1))

{

  

$total_basic += $g_earn[$basic];

$total_hr += $g_earn[$hr];

$total_ma += $g_earn[$ma];

$total_conv += $g_earn[$conv];

$total_sa += $g_earn[$sa];



$basic += 5; $hr += 5; $ma += 5; $conv += 5; $sa += 5;

$k++;

}

?>







<?php // Calculation for Deduction 



$off_pf=0; $pf=1; $sal_a=2; $la=3; $mp=4; $tds=5; $fc=6;

$total_off_pf = 0;$total_pf = 0;$total_sal_a = 0;$total_la = 0;$total_mp = 0;$total_tds = 0;$total_fc = 0;



$l=0;

while($l < ($i-1))

{

  

$total_off_pf += $g_deduct[$off_pf];

$total_pf += $g_deduct[$pf];

$total_sal_a += $g_deduct[$sal_a];

$total_la += $g_deduct[$la];

$total_mp += $g_deduct[$mp];

$total_tds += $g_deduct[$tds];

$total_fc += $g_deduct[$fc];



$off_pf += 7; $pf += 7; $sal_a += 7; $la += 7; $mp += 7; $tds += 7; $fc += 7;

$l++;

}

?>





                                        <tr> 

                                          <td colspan="3"><b>Total</b> <?php //print_r($g_earn);?></td>

                                          <td><b><?php echo $total_basic; ?></b></td>

                                          <td><b><?php echo $total_hr; ?></b></td>

                                          <td><b><?php echo $total_ma; ?></b></td>

                                          <td><b><?php echo $total_conv; ?></b></td>

                                          <td><b><?php echo $total_sa; ?></b></td>

                                          <td><b><span class="totalgross"></span></b></td>

                                          <td></td>

                                          <td ><b><span class="totalpaygross"></span></b></td>

                                          <td><b><?php echo $total_off_pf; ?></b></td>

                                          <td><b><?php echo $total_pf; ?></b></td>

                                          <td><b><?php echo $total_sal_a; ?></b></td>

                                          <td><b><?php echo $total_la; ?></b></td>

                                          <td><b><?php echo $total_mp; ?></b></td>

                                          <td><b><?php echo $total_tds; ?></b></td>

                                          <td><b><?php echo $total_fc; ?></b></td>

                                          <td><b><span class="totalnet"></span></b></td>

                                          <td><b><span class="totalnet"></span></b></td>

                                          <td><b><span class="totalctc"></span></b></td>

                                        </tr>

                                        

                                    	</tbody>





                                    </table>

                                 </div>



                </div>

      





  <div class="panel-body">

                                 <div class="table-responsive">

                                    <table border="1" width="96%" >

                                      <thead>

                                         <tr>



                                          <th colspan="4">Accounts Executive(Signature)</th>

                                          <th colspan="4">Assistant Manager Finance(Signature)</th>

                                          <th colspan="4">HR Manager(Signature)</th>

                                          <th colspan="4">Finance Manager(Signature)</th>

                                          <th colspan="5">Mrs. Babita Singh(Signature)</th>

                                        </tr>

                                      </thead>



                                    </table>



                                  </div>

                                </div>













</body>

</html>