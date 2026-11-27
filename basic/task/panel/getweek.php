<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['ym'])) {

		$ymnt = $_POST['ym']; //2021-03---YYYY-MM
		$exmn = explode("-",$ymnt);
		$date2 = $exmn[1];
		$yr = $exmn[0];
		//echo $date2;

		$string = $date2;
		$month = date("n",strtotime($string));

  		//$month = date_parse($date2);
  		//var_dump($date['month']);
  		//echo $month;


		$firstday = date('01-' . $month .'-'.$yr); //01-4-2021
		$lastday = date(date('t', strtotime($firstday)) .'-' . $month . '-' . $yr); //30-4-2021
		$fxdy = strtotime($firstday); //1617215400 - string to time
		$chng = date('d M Y', $fxdy); //01 Apr 2021

		$textdt=$chng;
		$currdt= strtotime( $textdt); //1617215400 - string to time
		$nextmonth=strtotime($textdt."+1 month"); //1619807400 - string to time
		$i=0;
		$flag=true; ?>

		<option value="">Select Week</option>

		<?php

		do 
		{
		    $weekday= date("w",$currdt);
		    $endday=abs($weekday-6);
		    $startarr[$i]=$currdt;
		    $endarr[$i]=strtotime(date("Y-m-d",$currdt)."+$endday day");
		    $currdt=strtotime(date("Y-m-d",$endarr[$i])."+1 day");

		    if($endarr[$i]>=$nextmonth)
		    {
		        $endarr[$i]=strtotime(date("Y-m-d",$nextmonth)."-1 day");;
		        $flag=false;        
		    }

		    echo "<option value='".date('Y-m-d',$startarr[$i]).'_'.date("Y-m-d",$endarr[$i])."'>".date('d/m/Y',$startarr[$i]).' - '.date("d/m/Y",$endarr[$i])."</option>";

		    //echo "Week ".($i+1). "-> start date = ". date("Y-m-d",$startarr[$i])." end date = ". date("Y-m-d",$endarr[$i])."<br>";
		    $i++;
		                 
		}while($flag);


	} 
?>
