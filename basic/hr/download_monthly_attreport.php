<?php require_once('../auth.php');
require_once('../config.php');
require_once('function.php'); 
include_once("mpdf/mpdf/mpdf.php"); ?>
<?php
error_reporting();
if (isset($_POST['attendance_rptcsv']))
{

$filename = "monthly_attendance_report.csv";

$file = fopen($filename,"w");


    $lineData = array("DATE","IN TIME","OUT TIME","LATE BY","EARLY BY","DURATION","STATUS");
    fputcsv($file,$lineData);
$emp_id = $_POST['emp_id'];
$sdate = $_POST['sdate'];
$edate = $_POST['edate'];

$attdtlqry = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate BETWEEN '$sdate' AND '$edate' ORDER BY pdate ASC");
    $i=1;
     while($fetch = mysqli_fetch_object($attdtlqry)){ 

       $pdate = $fetch->pdate; 
         $emp_id = $fetch->mstr_emp_id; 
       //Fetching IN time.
       if($fetch->in_app_status == '1' || $fetch->in_app_status == '3')
          {
             if($fetch->f_in_time !='0000-00-00 00:00:00')
              {
     
                $intime = date('H:i:s', strtotime($fetch->f_in_time)); 
               }
             else if($fetch->p_in_time != '00:00:00')
               {
                $intime = $fetch->p_in_time;
               }
             else if($fetch->m_in_time != '0000-00-00 00:00:00')
               {
                $intime = date('H:i:s', strtotime($fetch->m_in_time)); 
                }
         }
       else{
         $intime = '00:00:00';
          }
    
    
    
        //Fetching OUT time.
        if($fetch->out_app_status == '1' || $fetch->out_app_status == '3')
            {
              if($fetch->f_out_time != '0000-00-00 00:00:00')
               {
                $outtime = $fetch->f_out_time; 
               }
              else if($fetch->p_out_time !='00:00:00')
                {
                 $outtime = $fetch->p_out_time;
                }
              else if($fetch->m_out_time != '0000-00-00 00:00:00')
                {
                 $outtime = $fetch->m_out_time;
                 }
            }
         else{
             $outtime ='00:00:00';
             }
        $latecome = $fetch->latecome; 
        $earlyleave = $fetch->earlyleave;
    
         $duration  = $fetch->duration;  
//Attendance Status.
    //---------------------------------------Checking wheather the day is holiday or not.
                     
                      
                      //---------------------------------------Checking wheather the day is absent or present.
                      //$status = $pdate;
                     
                       $attab = mysqli_query($con,"SELECT COUNT(*) AS ab, pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate='$pdate' AND in_app_status='0'");
                    $attabrs = mysqli_fetch_object($attab);
                    $absent=mysqli_num_rows($attab);
                    if($attabrs->ab>0){
                 
                        //Checking Holidays....
                         $ftchhldy=mysqli_query($con,"SELECT id FROM hr_common_holidays WHERE dated='$pdate'");
                      $ftchhldyrs=mysqli_num_rows($ftchhldy);
                      
                       
                      //---------------------------------------Checking wheather the day is sunday or not.
                
                      $givendate=$pdate;
                      $MyGivenDateIn = strtotime($givendate);
                      $ConverDate = date("l", $MyGivenDateIn);
                      $ConverDateTomatch = strtolower($ConverDate);
                      //echo $ConverDateTomatch;
                      
                      //---------------------------------------Checking wheather the day is Additional holiday or not.
                      $ftchadhldy=mysqli_query($con,"SELECT id FROM hr_addional_holidays WHERE dated='$pdate'");
                      $ftchadhldyrs=mysqli_num_rows($ftchadhldy);
                      
                       
                        
                        
                        
                        
                  
                 // checking od...
                    
                        
                        $odlvdtl = mysqli_query($con,"SELECT COUNT(*) AS od FROM hr_outstation_duty WHERE ((date(intime)<='$pdate' AND outtime='0000-00-00 00:00:00') OR ('$pdate' BETWEEN date(intime) AND date(outtime))) AND od_type='Outstation Duty' AND od_status='Approved' AND p_name='$emp_id'");
                        $odlvdtlrs = mysqli_fetch_object($odlvdtl);
                        $od=$odlvdtlrs->od;
                        
                  //Checking FL...
                       $ftchfl = mysqli_query($con,"SELECT COUNT(*) AS flv FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND y.dated='$pdate' AND (y.fullday = 'fullday' OR y.fullday = '1')");
                           $ftchflrs = mysqli_fetch_object($ftchfl);
                           
                           if($od>0)
                           {
                               $status = $od;
                           }
                           else if($ftchflrs->flv > 0)
                           {
                            $fl='FL';
                               $status = $fl;
                               //echo 'full';
                           }
                          else if($ConverDateTomatch == "sunday"){
                              $sundy = 'S';
                             $status =$sundy;
                          } 
                          else if($ftchhldyrs>0)
                            {$holiday = 'H'; $status = $holiday; }
                          else if($ftchadhldyrs>0)
                           {$addholiday = 'AH';
                         
                           $status = $addholiday;}
                         else{ $status = 'A'; }
                
              }
     else{
         //$status = $pdate;
          //Checking On Duty OD..
                        $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$pdate' ");
                        $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                        $pod = $chkondutyodrs->pod;
                        
                        //Checking wheather 1st half leave exist or not...
                        $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND y.dated='$pdate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                        $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                        $fhl = $ftch1sthlrw->fsthlf;
                        
                        //Checking wheather 2nd half leave exist or not...
                        $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND y.dated='$pdate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                        $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                        $shl = $ftch2ndhlrw->scndhlf;
          if($pod >0)
             {
                //echo '<span style="color:green"><b>P.</b></span><span style="color:orange"><b>ON OD.</b></span>';
                $status = 'P/ONOD.';
            }
            else if($fhl>0){
                 //echo '<span style="color:red"><b>FHL.</b></span>';
                $status = 'P/FHL.';
                }
            else if($shl>0){
                //echo '<span style="color:red"><b>SHL.</b></span>';
                $status = 'P/SHL.';
                }
         else{ $status = 'P';}
         
     
     }
                  /*
                     if($ConverDateTomatch == "sunday")
                     {
                         echo '<td><span style="color:red;">S</span></td>';
                     }
                     else if($ftchhldyrs>0){
                         echo '<td><span style="color:yellow;">H</span></td>';
                     }
                    else if($ftchadhldyrs>0){
                         echo '<td><span style="color:orange;">AH</span></td>';
                     }
                     else if($od >0){
                         echo '<td><span style="color:pink;">OD</span></td>';
                     }
                     else if($absent>0)
                     {
                          echo '<td><span style="color:red;">A</span></td>';
                     }
                      else if($absent<=0)
                      {
                          echo '<td><span style="color:green;">P</span></td>';
                      }
     */
                //---------------------------------------Checking wheather the day is absent or present.
             
	
$lineData = array($pdate,$intime,$outtime,$latecome,$earlyleave,$duration,$status);
fputcsv($file,$lineData);
$i++;	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 



//---------------------------------------------------------------------------------------------------------------- Download query for PDF FORMAT.
if (isset($_POST['attendance_rptpdf']))
{
$emp_id2 = $_POST['emp_id'];
$sdate2 = $_POST['sdate'];
$edate2 = $_POST['edate'];



//if(isset($_GET['did'])){


$mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page

// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
 
ob_start();
?>
<html lang="en">
<head>
<meta charset="utf-8">        
	<meta http-equiv="X-UA-Compatible" content="IE=edge">        
	<meta name="viewport" content="width=device-width, initial-scale=1">       
	
<!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div id="page_print">
 <div id="print_header">
 </div>
 
 <div id="print_body">

	<div class="full_page">
        
      
        <div class="row" style="height:auto;border: 2px solid black;margin-left:20px;margin-top:50px;margin-right:20px;background-color:#B3B6B7; text-align: center;" >
           <b>MONTHLY ATTENDANCE SHEET</b>
        </div>
<div class="row" style="height:auto;border: 2px solid black;margin-left:20px;margin-top:5px;margin-right:20px;" >
    <?php 
    
    
    $getempmstrref = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$emp_id2'");
    $getempmstrrefrs = mysqli_fetch_object($getempmstrref);
    $m_ref = $getempmstrrefrs->mstr_ref_id;
    if($m_ref == 0){
			
    $getempdtl = mysqli_query($con,"SELECT x.fullname,y.date_of_joining, y.position,z.dept_name, k.lname, l.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k ,prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$emp_id2'");
       
                    
    } else {
          
    $getempdtl = mysqli_query($con,"SELECT x.id, x.mstr_ref_id, x.fullname, y.date_of_joining,  y.position,z.dept_name, k.lname, l.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND x.org_nm=l.id AND y.ref_id='$m_ref'");
                                                               
    }
    $getempdtlrs =mysqli_fetch_object($getempdtl);
    $fdate = date('F',strtotime($sdate2));
    
    ?>
   <table style="">
     
       <tr><td style="padding-left:7px;height:40px;"><b>EMPLOYEE NAME:</b></td><td style="width:200px;"><?php echo $getempdtlrs->fullname;?></td><td><b>ORGANISATION:</b></td><td style="width:100%;"><?php echo $getempdtlrs->organisation;?></td></tr>
       <tr><td style="padding-left:7px;height:30px;"><b>DESIGNATION:</b></td><td style="width:200px;"><?php echo $getempdtlrs->position;?></td><td><b>DEPARTMENT:</b></td><td style="width:100px;"><?php echo $getempdtlrs->dept_name;?></td></tr>
       <tr><td style="padding-left:7px;height:30px;"><b>MONTH:</b></td><td style="width:200px;"><?php echo $fdate?></td></tr>
    </table>
        </div>
   
        <table style="height:600px;border: 2px solid black;margin-left:20px;margin-top:5px;margin-right:20px;padding-top:20px;">
            <tr style="border:2px splid black; background-color:gray;"> <th style="height:100%;width:100%;padding-left:7px;border: 2px solid black;">DATE</th><th style="height:100%;width:100%;border: 2px solid black;">IN TIME</th><th style="height:100%;width:100%;border: 2px solid black;">OUT TIME</th><th style="height:100%;width:100%;border: 2px solid black;">LATE COME</th><th style="height:100%;width:100%;border: 2px solid black;">EARLY LEAVE</th><th style="height:100%;width:100%;border: 2px solid black;">DURATION</th><th style="height:100%;width:100%;border: 2px solid black;">STATUS</th></tr>
           
       
        <?php 
        
        $ftchpdfdata = mysqli_query($con,"select x.* from hr_attendance_mstr x where x.mstr_emp_id='$emp_id2' AND x.pdate BETWEEN '$sdate2' AND '$edate2'");	

while($ftchpdfdatars = mysqli_fetch_object($ftchpdfdata))
	{   	
		
        $pdate = $ftchpdfdatars->pdate;
			?>
        
        <tr style="border: 2px solid black;">
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->pdate;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php 
                        if($ftchpdfdatars->in_app_status == '1' || $ftchpdfdatars->in_app_status == '3')
                            {
                           
                            if($ftchpdfdatars->f_in_time !='0000-00-00 00:00:00')
                               {
     
                                $intime = date('H:i:s', strtotime($ftchpdfdatars->f_in_time)); 
                                }
                            else if($ftchpdfdatars->p_in_time != '00:00:00')
                               {
                                   $intime = $ftchpdfdatars->p_in_time;
                               }
                            else if($ftchpdfdatars->m_in_time != '0000-00-00 00:00:00')
                               {
                                   $intime = date('H:i:s', strtotime($ftchpdfdatars->m_in_time)); 
                               }
                            }
                        else{
                            $intime = '00:00:00';
                             }
                        echo $intime;
    ?>
                                                      </td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php   if($ftchpdfdatars->out_app_status == '1' || $ftchpdfdatars->out_app_status == '3')
            {
              if($ftchpdfdatars->f_out_time != '0000-00-00 00:00:00')
               {
                $outtime = $ftchpdfdatars->f_out_time; 
               }
              else if($ftchpdfdatars->p_out_time !='00:00:00')
                {
                 $outtime = $ftchpdfdatars->p_out_time;
                }
              else if($ftchpdfdatars->m_out_time != '0000-00-00 00:00:00')
                {
                 $outtime = $ftchpdfdatars->m_out_time;
                 }
            }
         else{
             $outtime ='00:00:00';
             }
                
                echo $outtime;
                ?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->latecome;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->earlyleave;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->duration;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php 
                
                  
                      //---------------------------------------Checking wheather the day is absent or present.
                      //$status = $pdate;
                     
                       $attab = mysqli_query($con,"SELECT COUNT(*) AS ab, pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id2' AND pdate='$pdate' AND in_app_status='0'");
                    $attabrs = mysqli_fetch_object($attab);
                    $absent=mysqli_num_rows($attab);
                    if($attabrs->ab>0){
                 
                        //Checking Holidays....
                         $ftchhldy=mysqli_query($con,"SELECT id FROM hr_common_holidays WHERE dated='$pdate'");
                      $ftchhldyrs=mysqli_num_rows($ftchhldy);
                      
                       
                      //---------------------------------------Checking wheather the day is sunday or not.
                
                      $givendate=$pdate;
                      $MyGivenDateIn = strtotime($givendate);
                      $ConverDate = date("l", $MyGivenDateIn);
                      $ConverDateTomatch = strtolower($ConverDate);
                      //echo $ConverDateTomatch;
                      
                      //---------------------------------------Checking wheather the day is Additional holiday or not.
                      $ftchadhldy=mysqli_query($con,"SELECT id FROM hr_addional_holidays WHERE dated='$pdate'");
                      $ftchadhldyrs=mysqli_num_rows($ftchadhldy);
                      
                       
                        
                        
                        
                        
                  
                 // checking od...
                    
                        
                        $odlvdtl = mysqli_query($con,"SELECT COUNT(*) AS od FROM hr_outstation_duty WHERE ((date(intime)<='$pdate' AND outtime='0000-00-00 00:00:00') OR ('$pdate' BETWEEN date(intime) AND date(outtime))) AND od_type='Outstation Duty' AND od_status='Approved' AND p_name='$emp_id2'");
                        $odlvdtlrs = mysqli_fetch_object($odlvdtl);
                        $od=$odlvdtlrs->od;
                        
                  //Checking FL...
                       $ftchfl = mysqli_query($con,"SELECT COUNT(*) AS flv FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id2' AND '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND y.dated='$pdate' AND (y.fullday = 'fullday' OR y.fullday = '1')");
                           $ftchflrs = mysqli_fetch_object($ftchfl);
                           
                           if($od>0)
                           {
                               $status = $od;
                           }
                           else if($ftchflrs->flv > 0)
                           {
                            $fl='FL';
                               $status = $fl;
                               //echo 'full';
                           }
                          else if($ConverDateTomatch == "sunday"){
                              $sundy = 'S';
                             $status =$sundy;
                          } 
                          else if($ftchhldyrs>0)
                            {$holiday = 'H'; $status = $holiday; }
                          else if($ftchadhldyrs>0)
                           {$addholiday = 'AH';
                         
                           $status = $addholiday;}
                         else{ $status = 'A'; }
                
              }
     else{
         //$status = $pdate;
          //Checking On Duty OD..
                        $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id2' AND od_type = 'Onduty' AND DATE(intime) = '$pdate' ");
                        $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                        $pod = $chkondutyodrs->pod;
                        
                        //Checking wheather 1st half leave exist or not...
                        $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id2' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND y.dated='$pdate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                        $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                        $fhl = $ftch1sthlrw->fsthlf;
                        
                        //Checking wheather 2nd half leave exist or not...
                        $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id2' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND y.dated='$pdate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                        $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                        $shl = $ftch2ndhlrw->scndhlf;
          if($pod >0)
             {
                //echo '<span style="color:green"><b>P.</b></span><span style="color:orange"><b>ON OD.</b></span>';
                $status = 'P/ONOD.';
            }
            else if($fhl>0){
                 //echo '<span style="color:red"><b>FHL.</b></span>';
                $status = 'P/FHL.';
                }
            else if($shl>0){
                //echo '<span style="color:red"><b>SHL.</b></span>';
                $status = 'P/SHL.';
                }
         else{ $status = 'P';}
         
     
     }
     echo $status;
                  /*
                     if($ConverDateTomatch == "sunday")
                     {
                         echo '<td><span style="color:red;">S</span></td>';
                     }
                     else if($ftchhldyrs>0){
                         echo '<td><span style="color:yellow;">H</span></td>';
                     }
                    else if($ftchadhldyrs>0){
                         echo '<td><span style="color:orange;">AH</span></td>';
                     }
                     else if($od >0){
                         echo '<td><span style="color:pink;">OD</span></td>';
                     }
                     else if($absent>0)
                     {
                          echo '<td><span style="color:red;">A</span></td>';
                     }
                      else if($absent<=0)
                      {
                          echo '<td><span style="color:green;">P</span></td>';
                      }
     */
                //---------------------------------------Checking wheather the day is absent or present.
                
                ?></td>
           
       </tr>
        
        
        <?php
			
			
			//echo $current_date;
			//$data1 = getDtls($con, 'cur_loc', 'hr_cv_shortlisting_format', );
			
	}?>
        

        </table>
        
     
	
 </div>
</div>
    </div>
</body>
</html>

<?php
    //}
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Attendance Report-'.date("Y-m-d").'.pdf', 'D'); 
//exit;
									
} 
?>