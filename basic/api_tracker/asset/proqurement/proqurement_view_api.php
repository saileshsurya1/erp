<?php
require_once('index.php');
session_start();
//**********************************

$id = $input_files->id;

if (isset($id)) {
    $query = mysqli_query($con, "SELECT x.*,y.id AS mstr_id,y.fullname, z.pname, a.spname, o.organisation FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a, prj_organisation o WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id AND x.organization_id = o.id");
   $ftch = mysqli_fetch_object($query);
    $fetch_emp = getAllemployeedetails($con, $ftch->mstr_id);
    //echo "<pre>";print_r($ftch);
    $status = $ftch->status;
    $pr_no  = $ftch->aset_pr_no;
    $date = date('d-m-Y', strtotime($ftch->created_on));
    $req_by=$fetch_emp;
    $org= $ftch->organisation;
    $pname = $ftch->pname;
    $spname = $ftch->spname;
    $location = $ftch->godown;
    $purpose = $ftch->purpose;
    $qry = mysqli_query($con, "SELECT x.id,y.pr_id,y.message FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id AND y.pr_id='$id' GROUP BY y.pr_id");
    $fetch = mysqli_fetch_object($qry);
    $message = $fetch->message;
    
    
    $basic_details = ['pr_no'=>$pr_no,'date'=>$date,'req_by'=>$req_by,'organisation'=>$org,'project_name'=>$pname,'subprj_name'=>$spname,'pname'=>$pname,'spname'=>$spname,'location'=>$location,'purpose'=>$purpose,'message'=>$message];
    
    
    
    //required for
         $query1 = mysqli_query($con, "SELECT x.last_id,x.req_for,x.dept,y.id as mstr_id,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND x.req_for = y.id AND x.dept = z.id");
         $i = 1;
        while ($ftch_req = mysqli_fetch_object($query1)) {
           $empdtls = getAllemployeedetails($con, $ftch_req->mstr_id);
           $dept = $ftch_req->dept_name;
           $reqfrdtl[]=['reqfor'=>$empdtls,'dept'=>$dept];
        }
    
    //Asset Details
    $query1 = mysqli_query($con, "SELECT x.*,y.name FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id WHERE x.last_id = '$id' GROUP BY x.id");
       $ad = 1;
       while ($ftch_dtl = mysqli_fetch_object($query1)) {
           $slno = $ad;
           $asset_name = $ftch_dtl->name;
           $uom = $ftch_dtl->uom;
           $quantity = $ftch_dtl->qty;
           $rate = $ftch_dtl->rate;
           $totalamnt = $ftch_dtl->qty * $ftch_dtl->rate;
           $lppamount = $ftch_dtl->lpp_amount;
           $ttllppamnt = $ftch_dtl->qty * $ftch_dtl->lpp_amount;
           $desc = $ftch_dtl->description;
           
           $assetdtl[]=['slno'=>$slno,'assetnm'=>$asset_name,'uom'=>$uom,'qanty'=>$quantity,'rate'=>$rate,'ttlamunt'=>$totalamnt,'lppamount'=>$lppamount,'ttllppamnt'=>$ttllppamnt,'desc'=>$desc ];
      $ad++;
       }
    //footer data
    $amount_fetch = mysqli_query($con,"SELECT amount,total_lpp_amount FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
      $ftch1 = mysqli_fetch_object($amount_fetch);
      $ttlftramount = $ftch1->amount;
      $ttlftrllpamnt = $ftch1->total_lpp_amount;
      
      $footerdata = ['ttlftramount'=>$ttlftramount,'ttlftrllpamnt'=>$ttlftrllpamnt];
      
    //Action Message
    $query_action = mysqli_query($con, "SELECT * FROM  aset_pr_req_to WHERE pr_id = '$id' ORDER BY `id` DESC");
     $a = 1;
     while ($fatch = mysqli_fetch_object($query_action)) {
         $srlno = $a;
         $stagermrk = $fatch->stage_remark;
         $empdetailsm = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp` WHERE `id`='$fatch->req_to'");
          $empdtlsm = mysqli_fetch_object($empdetailsm);
          $emp_name = getAllemployeedetails($con, $empdtlsm->id);
          $actnby = $emp_name;
          $datee = $date = date('d-m-Y H:i:s', strtotime($fatch->time));
          $msg = $fatch->message;
          $ip = $fatch->ip_addrs;
          $actndtl[]=['srlno'=>$a,'stagermrk'=>$stagermrk,'actnby'=>$actnby,'datee'=>$datee,'ms'=>$msg,'ip'=>$ip];
          $a++;
          
     }
     
     
     //Procurement History
          $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
             $ftch_aset_no = mysqli_fetch_object($dueryer);
                if( $ftch_aset_no->sub_type == '6') {$result = mysqli_query($con,"SELECT x.*,x.status as xstatus,y.* FROM aset_req_details x,aset_maintainance_req y  WHERE y.asset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id DESC"); 
		                $phone=1; 
		                while($fetch=mysqli_fetch_object($result))
		                {
		                $slnoph =  $phone; 
		                $areqno = $fetch->asset_req_no; 
		                $dateee = $fetch->current_date;
		                //Particulars...
                        if ($fetch->change_type == 1) 
	                   {
	                    $particulars = "Oil Change";
	                   }
	                   else{
	                    $particulars = "Tyre Change";
	                   }
	                   //Amount...
	                    $amount = $fetch->amount_dt; 
	                    //KM reading...
	                    $kms = $fetch->reading_km; 
	                    
	                    //used by...
			            $abs = mysqli_query($con,"SELECT y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
			            $ftch_name = mysqli_fetch_object($abs);
                	    $usedby = $ftch_name->fullname; 
                	   
                	   //status...
                	   if ($fetch->xstatus == 1) 
	                   {
	                    $status = "Approved";
	                   }
	                   else if ($fetch->xstatus == 6) 
	                   {
	                    $status = "Rejected";
	                   }
	                   else{
	                    $status = "Pending";
	                   }
	                   $hisdtl[]=['slnoph'=>$slnoph,'areqno'=>$areqno,'dateee'=>$dateee,'particulars'=>$particulars,'amount'=>$amount];
	                    $phone++; }
	                 $query1 = mysqli_query($con,"SELECT x.*,x.status as xstatus,y.* FROM aset_req_details x,aset_feild_entry_maintain y  WHERE y.aset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id DESC");
	              
	               		while($fetch_data = mysqli_fetch_object($query1)){
	                      $slnoph = $phone; 
	                      $areqno = $fetch_data->asset_req_no; 
	                      $dateee = $fetch_data->date; 
	                      $particulars = $fetch_data->feild_name;
	                      $amount = $fetch_data->amount; 
	                  
	                  //used by
        		            $abs = mysqli_query($con,"SELECT y.id AS yid FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
        		            $ftch_name = mysqli_fetch_object($abs);

		                    $usedby = getAllemployeedetails($con,$ftch_name->yid); 
		              //status
        	                  if ($fetch_data->xstatus == 1) 
        	                   {
        	                   $status = "Approved";
        	                   }
        	                   else if ($fetch_data->xstatus == 6) 
        	                   {
        	                    $status = "Rejected";
        	                   }
        	                   else{
        	                    $status = "Pending";
        	                   }
        	                   
        	                   $hisdtl[]=['slnoph'=>$slnoph,'areqno'=>$areqno,'dateee'=>$dateee,'particulars'=>$particulars,'amount'=>$amount];
	                $phone++; }}else{
	                    
	                    $result = mysqli_query($con,"SELECT x.id,x.req_by,x.aset_pr_no,x.created_on,x.status as xstatus,y.id,y.last_id,y.rate,z.id,z.name FROM aset_pr x,aset_pr_detail y,aset_item_creation z WHERE x.id = y.last_id AND y.aset_name = z.id AND x.req_by = '$asset' ORDER BY x.id DESC");
                            $i=1; 
                            while($fetch=mysqli_fetch_object($result))
                            {
                             $slnoph = $i; 
                             $areqno = $fetch->aset_pr_no; 
                             $dateee = date('d-m-Y H:i:s', strtotime($fetch->created_on)); 
                             $particulars = $fetch->name; 
                             $amount = $fetch->rate; 
                             $abs = mysqli_query($con,"SELECT y.id AS yid FROM aset_pr x,mstr_emp y,aset_pr_detail z WHERE x.req_by =y.id AND x.req_by=$asset AND x.id=$fetch->last_id"); 
                              $ftch_name = mysqli_fetch_object($abs);
            	              $usedby = getAllemployeedetails($con,$ftch_name->yid);
            	              //status....
                                 if ($fetch->xstatus == 1) 
                                   {
                                   $status = "Approved";
                                   }
                                    elseif ($fetch->xstatus == 6) 
                                   {
                                    $status = "Rejected";
                                   }
                                   elseif ($fetch->xstatus == 3) 
                                   {
                                    $status = "Rechecked";
                                   }
                                   elseif ($fetch->xstatus == 4) 
                                   {
                                    $status = "Hold";
                                   }
                                   else{
                                    $status = "Pending";
                                   }
                                   $hisdtl[]=['slnoph'=>$slnoph,'areqno'=>$areqno,'dateee'=>$dateee,'particulars'=>$particulars,'amount'=>$amount];
                   $i++;
                            }
	                }
     
      
      $result=["basic_details"=>$basic_details,"required_for"=>$reqfrdtl,"asset_details"=>$assetdtl,"footerdata"=>$footerdata,'actionmsg'=>$actndtl,'historydetail'=>$hisdtl];
    echo json_encode($result);
}
?>