<?php 
require_once('../../config.php'); 


function dynamicAccess($con)
{
    //Fetching data for dynamic access.
$slid = $_SESSION['ERP_SESS_ID'];

               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
   

               $res = mysqli_fetch_object($qry);
               $m_ref = $res->mstr_ref_id;
               if($m_ref == 0){
			
               $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
                   
                                     
                     
               } else {
          
               $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                                                               
               }
               $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                $mstr_id = $afmstrdata->id;
                $srvc_id = $afmstrdata->srvcid;
                $full_name = $afmstrdata->fullname;
                $dateofj = $afmstrdata->date_of_joining;
                $ttlctc = $afmstrdata->total_ctc;
                $org_id = $afmstrdata->org_nm;
                $loc_id = $afmstrdata->location_id;
                $loc_type = $afmstrdata->loc_type;
                $dept_id = $afmstrdata->department_id;
                $hlevel = $afmstrdata->hierarchy_level;
                $accesstyp = $afmstrdata->access_type;
                $dept_name = $afmstrdata->dept_name;
                $reprtngp = $afmstrdata->reporting_person;
                $org = $afmstrdata->organisation;
                $ftchfrmsrvcsite = mysqli_query($con,"SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$slid'");
                $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
                 $emp_dtl = array($mstr_id,$srvc_id,$full_name,$dateofj,$ttlctc,$org_id,$loc_id,$loc_type,$dept_id,$hlevel,$accesstyp,$dept_name,$reprtngp, $mstrdatasite,$org);
    
      return $emp_dtl;
  }



?>