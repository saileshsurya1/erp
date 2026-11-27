<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Project Bill : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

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
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>
<script type="text/javascript">
     $(document).ready(function() {
        noperiod();
        ucbp();
        ucp();
        ubp();
        amount();

     });
</script>
<script type="text/javascript">
     function noperiod()
      {
        var amt=0 ;
        $( ".period" ).each(function() {

               amt += Number($( this ).val());
               // alert(amt);
            });
        $('#no_period').text(amt);
      }
       function ucbp()
      {
        var ucbp=0 ;
        $( ".ucbp" ).each(function() {

               ucbp += Number($( this ).val());
               // alert(amt);
            });
        $('#total_ucbp').text(ucbp);
      }
      function ucp()
      {
        var ucp=0 ;
        $( ".ucp" ).each(function() {

               ucp += Number($( this ).val());
               // alert(amt);
            });
        $('#total_ucp').text(ucp);
      }
      function ubp()
      {
        var ubp=0 ;
        $( ".upb" ).each(function() {

               ubp += Number($( this ).val());
               
            });
        $('#total_ubp').text(ubp);
      }
      function amount()
      {
        var amount=0 ;
        $( ".amount" ).each(function() {

               amount += parseFloat($( this ).val());
               // alert(amt);
            });
        $('#total_amount').text(amount.toFixed(2));
      }
</script>
  <script>
$(document).ready(function(){
 
  $('#ucbp').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
   $('#ucb').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
    $('#upb').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
    $('#amount').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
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
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Bill Conversion</h4>
                         <span><button onClick='javascript:location.href="project_billing_details.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <label for='Project'><b>Project:</b></label>
                         <?php if(isset($_GET['p_id'])){
                                    $p_id = $_GET['p_id'];
                                    $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$p_id'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo "<b>".$f_prj_name->pname ."</b>";
                                } ?> 
                      </div>
                      <div class="col-lg-3">
                       <label for='Subproject'><b>Sub-project:</b></label>
                       <?php
                                if(isset($_GET['sub_id']))
                                {
                                    $s_id = $_GET['sub_id'];
                                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$s_id'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo "<b>".$f_subprj_name->spname."</b>";
                                }
                                ?> 
                      </div>
                    </div>
                    <?php
                        $cmc = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id'");
                        $fetch_cmc = mysqli_fetch_object($cmc);
                         $alter = mysqli_query($con,"SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' ORDER BY`id`");
                         $fetch_alter = mysqli_fetch_object($alter);


                        ?>
                    <div class="col-lg-12">
                    	<div class="col-lg-3">
                    	   <label for='CMCper'><b>CMC per:</b></label> 
                        <?php
                        if(mysqli_num_rows($cmc) > 0)
                        {
                        echo "<b>".$fetch_cmc->main_time."</b>";
                    }
                    else{
                      $cmcper = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
                      if(mysqli_num_rows($cmcper)>0)
                      {
                        $fetch_per = mysqli_fetch_object($cmcper);
                        echo $fetch_per->main_time;
                      }
                      else{
                        $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                        if(mysqli_num_rows($fetch)>0)
                        {
                        $fetch_per = mysqli_fetch_object($fetch);
                        echo "<b>".$fetch_per->cmc_per."</b>";
                    }
                      }
                    }
                   
                        ?>	
                    	</div>
                    	<div class="col-lg-3">
                        <label for='Mode'><b>Mode:</b></label> 
                        <?php
                        if(mysqli_num_rows($cmc) > 0)
                        {
                        echo $fetch_cmc->select_main_mode;
                    }
                  else{
                      $cmcmode = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
                      if(mysqli_num_rows($cmcper)>0)
                      {
                        $fetch_per = mysqli_fetch_object($cmcmode);
                        echo "<b>".$fetch_per->main_mode."</b>";
                      }
                      else{
                        $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                        if(mysqli_num_rows($fetch) >0)
                        {
                        $fetch_per = mysqli_fetch_object($fetch);
                        echo "<b>".$fetch_per->mode."</b>";
                    }
                      }
                    }
                        ?>
                      </div>
                      <div class="col-lg-3">
                        <label for="No_period"><b>No.Of Period:</b></label> 
                        <b><span id="no_period"></span></b>
                      </div>
                      <div class="col-lg-3">
                        <label for="total_ucbp"><b>Total UCBP:</b></label> 
                        <b><span id="total_ucbp"></span></b>
                      </div>
                       <div class="col-lg-3">
                        <label for="total_ucp"><b>Total UCB:</b></label> 
                        <b><span id="total_ucp"></span></b>
                      </div>
                       <div class="col-lg-3">
                        <label for="total_ubp"><b>Total UPB:</b></label> 
                        <b><span id="total_ubp"></span></b>
                      </div>
                       <div class="col-lg-3">
                        <label for="total_amount"><b>Total Amount:</b></label> 
                        <b><span id="total_amount"></span></b>
                      </div>
                    </div>

                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Dist</th>
                                                <th>Block</th>
                                                <th>GP</th>
                                                <th>Vill</th>
                                                <th>Habitat</th> 
                                                <th>Unit</th>
                                                <th>Comp Dt</th>
                                                <th>Comp Period</th>
                                              <th id="ucbp" data-toggle="tooltip" title="Unit Completed Billing Period">UCBP</th>
                                                <th id="ucb" data-toggle="tooltip" title="Unit Completed Billing">UCB</th>
                                                <th id="upb" data-toggle="tooltip" title="Unit Pending Billing">UPB</th>
                                                <th id="amount" data-toggle="tooltip" title="Amount Pending">Amount</th>

                                                <th>Issue</th> 
                                                <th>Pending From</th> 
                                                <th>Due Date</th>  
                                                <th>Next Date</th>  
                                                <th>Lb Date</th>
                                                <th>Approve</th>
                                                <th>Issue</th>                                   
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
                $abc = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' "); 
                   if(mysqli_num_rows($abc)>0) 
                   {
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id'"); 
                  
                   }
                   else{
                    $result = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE  `project_id`= '$p_id' AND`subprj_id` ='$s_id'AND status = '1'"); 
                   
                   }
   if(mysqli_num_rows($result) >0)
                            {    
     
$a=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                                <tr>  
                        <td><?php echo $a; ?></td> 
                        <td>
                            <?php
                           
                    $id = $fetch->did;
                    $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '$id'AND status = '1'");
                    $f_dist_name = mysqli_fetch_object($dist_name);
                    echo $f_dist_name->distname;
                
                    ?>
                            </td>
                       <td>
                            <?php
                    $id = $fetch->bid;
                    $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '$id'AND status = '1'");
                    $f_block_name = mysqli_fetch_object($block_name);
                     echo $f_block_name->blockname;
                    ?>
                                
                            </td>
                        <td><?php
                    $id = $fetch->gid;
                    $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '$id'AND status = '1'");
                    $f_gp_name = mysqli_fetch_object($gname);
                    echo $f_gp_name->gpname;
                    ?></td>
                     
                        <td>
                           <?php
 
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '$fetch->vid'AND status = '1'");
  $v_name = mysqli_fetch_object($vname);
  echo $v_name->villagename;
  ?> 
                        </td>
                        <td><?php echo $fetch->habitatname;?></td>
                        <td><?php echo $fetch->qty;?></td>
                        <td>
                        	<?php
                        	$last = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$p_id' AND x.sub_project = '$s_id' AND y.habitat = '$fetch->habitatname' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
                            if(mysqli_num_rows($last) > 0)
                            {                           
                            $fetch_last = mysqli_fetch_object($last);
                            echo $last_date = $fetch_last->date ;
                            $last_dt = $fetch_last->date;
                            ?>
                           
                            <?php
                        }
                        else{
                          $last_i = mysqli_query($con,"SELECT * FROM main_prj_add WHERE `project_id` ='$p_id' AND `subprj_id` AND `habitatname`='$fetch->habitatname'ORDER BY id DESC LIMIT 1");
                          if(mysqli_num_rows($last_i)>0)
                          {
                            $fetch_last = mysqli_fetch_object($last_i);
                            echo $last_date = $fetch_last->start_date ;
                            $last_dt = $fetch_last->start_date;
                          }
                          else{

                            $last_dt = '0000-00-00';

                          }
                           
                        }

                            ?>

                        </td>
                        <td>
                        	<?php
                        	 if($last_dt != '0000-00-00')
                            {   

                        	  // $accept = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' GROUP BY habitat");



                        	  // if(mysqli_num_rows($accept) > 0)
                        	  // {
                        	  	// $accept_num = mysqli_fetch_object($accept);
                        	  	// if($accept_num->sum_accept == $fetch->qty)
                        	  	// {
                        	  		$mode = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");


                        	  		if(mysqli_num_rows($mode)>0)
                        	  		{
                        	  			$fetch_mode = mysqli_fetch_object($mode);
                        	  			 $fetch_mode->select_main_mode;
                                   if( $fetch_mode->select_main_mode != '')
                                   {
                        	  			 if( $fetch_mode->select_main_mode == 'Monthly')
                        	  			 {
                        	  			 	$time_period = 1;
                        	  			 }
                        	  			 else if( $fetch_mode->select_main_mode == 'Quaterly')
                        	  			 {
                        	  			 	$time_period = 3;
                        	  			 }
                        	  			  else if( $fetch_mode->select_main_mode == 'Half Yearly')
                        	  			 {
                        	  			 	$time_period = 6;
                        	  			 }
                        	  			  else if( $fetch_mode->select_main_mode == 'Yearly')
                        	  			 {
                        	  			 	$time_period = 12;
                        	  			 }
                                  }
                                  else{
                                    $time_period = 0;
                                  }
                                  if($fetch_mode->main_time != '')
                                  {
                        	  			$duration = $fetch_mode->main_time;
                                 }
                                 else{
                                  $duration = 0;
                                 }

                        	  			$date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                            $today_date = date('Y-m-d');
                            if($today_date < $date)
                            {
                            	if($fetch_mode->select_main_mode == 'Monthly')
                            	{
                            	$count_dur = ($duration*12)/1;
                        	  }
                        	  else if($fetch_mode->select_main_mode == 'Quaterly')
                            	{
                            	$count_dur = ($duration*12)/3;
                        	  }
                        	   else if($fetch_mode->select_main_mode == 'Half Yearly')
                            	{
                            	$count_dur = ($duration*12)/6;
                        	  }
                        	    else if($fetch_mode->select_main_mode == 'Yearly')
                            	{
                            	$count_dur = ($duration*12)/12;
                        	  }
                        	  

                        	  for($i = 0;$i < $count_dur;$i++)
                        	  {
                        	  	$date = new DateTime($last_date);
                        	  	 
                             $date->modify('+'.$time_period.'month');
                             $last_date = $date->format('Y-m-d');
                             // $last_date = new DateTime($date);

                            // $today_date = date('Y-m-d');

                            $arr[] = $last_date;
                        	  }
                               $count_all= count($arr);
                               // echo $count_all;
                             
                           
                        	   $today_date = date('Y-m-d');
                        	   // $today_date = new DateTime("2021-05-24");

                            }
                            // $date->modify('+'.$time_period.'month');
                            // echo $date->format('Y-m-d');
                                }
                       
						// $max = 1200;
					

                        	  		else
                        	  		{
                        	  			$mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND status = '1'");
                                 

                        	  			if(mysqli_num_rows($mode_alt)>0)
                        	  			{
                        	  				$fetch_mode = mysqli_fetch_object($mode_alt);
                        	  			// echo $fetch_mode->mode;
                        	  			
                        	  			 if( $fetch_mode->mode == 'Monthly')
                        	  			 {
                        	  			 	$time_period = 1;
                        	  			 }
                        	  			 else if( $fetch_mode->mode == 'Quarterly')
                        	  			 {
                        	  			 	$time_period = 3;
                        	  			 }
                        	  			  else if( $fetch_mode->mode == 'Half Yearly')
                        	  			 {
                        	  			 	$time_period = 6;
                        	  			 }
                        	  			  else if( $fetch_mode->mode == 'Yearly')
                        	  			 {
                        	  			 	$time_period = 12;
                        	  			 }
                                  
                        	  			 $duration = $fetch_mode->cmc_per;
                                  $last_day = $last_date;
                        	  			$date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                             $last_dur = $date->format('Y-m-d');
                            $today_date = date('Y-m-d');
                           
                            	if($fetch_mode->mode == 'Monthly')
                            	{
                            	$count = ($duration*12)/1;
                        	  }
                        	  else if($fetch_mode->mode == 'Quarterly')
                            	{
                            	$count = ($duration*12)/3;
                        	  }
                        	   else if($fetch_mode->mode == 'Half Yearly')
                            	{
                            	$count = ($duration*12)/6;
                        	  }
                        	    else if($fetch_mode->mode == 'Yearly')
                            	{
                            	$count = ($duration*12)/12;
                        	  }
                        	  
                        	  for($i = 0;$i < $count;$i++)
                        	  {
                        	  	$date = new DateTime($last_date);
                        	  	 
                            $date->modify('+'.$time_period.'month');
                             $last_date = $date->format('Y-m-d');
                             // $last_date = new DateTime($date);

                            // $today_date = date('Y-m-d');

                            $arr[] = $last_date;
                        	  }
                              $count_all= count($arr);

                        	   $today_date = date('Y-m-d');
                        	   // $today_date = new DateTime("2021-05-24");

                       }
                                  else{
                                    $last_dur = '0000-00-00';
                                    $arr[]=0;
                                     $count_all= 0;
                                     $arr_normal[] = 0;
                             $today_date = date('Y-m-d');
                                  }
                                }
                                
                                
                            
						// $max = 1200;
						 $newNumbers = array_filter(
                $arr,
                function ($value) use($today_date) {
                    return ($value <= $today_date );
                }
            );
						// print_r($newNumbers);
            if(!empty($newNumbers))
            {
						echo  $count = count($newNumbers);
         }
         else{
          echo $count = "0";
         // $newNumbers[]=0;
         }
      
                            
                        	  	
                            

                              ?>
                              <input type="hidden" name="count_all" id="count_all" class="form-control period" value="<?php echo $count_all;  ?>">
                              <?php
                        	  }
                              ?>
                               
                             

                        </td>
                        <td>
                        <?php 
                         if($last_dt != '0000-00-00')
                            {  
                             
                              if(empty($newNumbers))
                               
                              
                              {
                                echo $UCBP = 0;
                              }
                              else{
                        echo $UCBP = $fetch->qty*$count;
                      
                      }
                        ?>
                        <input type="hidden" name="total_ucbp" id="total_ucbp" class="form-control ucbp" value="<?php echo $UCBP;  ?>">
                        <?php
                    
                  }
                        ?>	
                        </td>
                        <td>
                        	<?php

                        	  $converted = mysqli_query($con,"SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$fetch->habitatname'AND status = '1'"); 
                      
                      if(mysqli_num_rows($converted)>0)
                      {
                        $total_convert = mysqli_fetch_object($converted);
                        echo $UCP =  $total_convert->sum_convert;
                      }
                      else{
                      	$UCP = 0;
                      }
                        ?>	
                        <input type="hidden" name="total_ucp" id="total_ucp" class="form-control ucp" value="<?php echo $UCP;  ?>">	
                        </td>
                        <td>
                        	<?php
                        	if($last_dt != '0000-00-00')
                            { 
                              
                              
                        	echo $pend_count = $UCBP - $UCP ;
                        
                            ?>
                            <input type="hidden" name="total_upb" id="total_upb" class="form-control upb" value="<?php echo $UCBP - $UCP;  ?>">
                            <?php
                        	
                        }
                       		 ?>	
                        
                        </td>
                        <td>
                        	<?php
                        	if($last_dt != '0000-00-00')
                            { 
                              
                        	$amount = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'"); 
                        	if(mysqli_num_rows($amount)>0)
                        	{
                        		$fetch_amount = mysqli_fetch_object($amount);
                        		$val = $fetch_amount->main_vlu;
                            // echo $val."/".$count_all;
                        		$amount_per =$val/$count_all;
                           // echo $amount_per."*".$pend_count."<br>";
                                 $amount_total = $amount_per*$pend_count;
                                   

                                 echo $amount_total = number_format($amount_total, 2);	
                        	}
                        	else{
                        		  $amount1 = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                        		  if(mysqli_num_rows($amount1)>0)
                        	{
                        		$fetch_amount = mysqli_fetch_object($amount1);
                        		$val =  $fetch_amount->unit_value;
                        		$amount_per =$val/$count_all;

                                 $amount_total = $amount_per*$pend_count;
                                echo $amount_total = number_format($amount_total, 2);
                        	}
                          else{
                             echo $amount_total = 0;
                          }
                        	}
                            ?>
                            <input type="hidden" name="total_amount" id="total_amount" class="form-control amount" value=<?php echo $amount_total;  ?>>
                            <?php
                        
                      }
                        	?>
                        </td>
                        <td></td>
                        <td>
                        	<?php
                        	if($last_dt != '0000-00-00')
                        	{
                            
                              if(array_values($arr)[0]== '0' && array_values($newNumbers)[0] == '0')
                              {
                                echo "0000-00-00";
                              }
                              else{
                        	  $previos = mysqli_query($con,"SELECT * FROM `main_bill_conversion` WHERE `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$fetch->habitatname' AND status = '1'"); 
                        	 
                        	  if(mysqli_num_rows($previos)>0)
                        	  {
                        	  	while($fetch_date = mysqli_fetch_object($previos))
                        	  	{

                        	  		 $comp_date[] = $fetch_date->period_date;

                        	  	}
                        	 
                        	 
                        	  $pend_arr = array_diff($newNumbers, $comp_date);
                        	 if (empty($pend_arr))
                        	 {
                        	 	echo "completed";
                        	 }
                        	 else{
                        	 
                        	  foreach ($pend_arr as  $value) {
                        	  	$pend_dt[]=$value;
                        	  }
                        	  echo array_values($pend_dt)[0];
                        	  }
                        	}
                          else{
                            if(!empty($newNumbers))
                            {
                            echo array_values($newNumbers)[0];
                          }
                          }
                        	}
                        
                        }
                        	?>
                        </td>
                        <td></td>
                        <td>
                        	<?php
                        	 if($last_dt != '0000-00-00')
                            {  
                             
                              if(array_values($arr)[0]== '0' && array_values($newNumbers)[0] == '0')
                              {
                                echo "0000-00-00";
                              }
                              else{
                        	$next_arr = array_diff($arr, $newNumbers);
                        	 if (empty($next_arr))
                        	 {
                        	 	echo"completed";
                        	 }
                        	 else{

                        	foreach($next_arr as $new)
                        	{
                        		$next_dt[]=$new;
                        	}
                        	 echo array_values($next_dt)[0];
                        	}
                        }
                        
                      }
                        	?>
                        </td>
                        
                        <td>
                        	<?php
                        	 if($last_dt != '0000-00-00')
                            { 
                               
                            	echo $last_dur;
                            
                          }
                            ?>
                        </td>
                       
                        	<td>
                            <?php
                            if($last_dt != '0000-00-00')
                            {  
                              ?>
                            <a href="add_bill_conversion.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $fetch->habitatname; ?>&unit=<?php echo $fetch->qty;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>APPROVE</b></a>
                            <?php
                          }
                          ?>
                          </td>
                     
                       <td>
                        <?php
                            if($last_dt != '0000-00-00')
                            {  
                              ?>
                        <a href="add_bill_conversion.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $fetch->habitatname; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>ISSUE</b></a>
                         <?php
                          }
                          ?>
                      </td>

                    </tr>
                    <?php $a++; unset($arr); unset($newNumbers);  unset($pend_dt);  unset($next_dt); }} ?>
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
