else if($pageName == "pend_cs_rqst"){
    $url = "purchase/panel/comparison_statement_rqst.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = "prj_cs_approval_msg";  

      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {
            $cntqry = mysqli_query($con, "SELECT `id` FROM prj_cs_quotation WHERE `rfq_no` = " . $result->rfq_no);
            $cntftch = mysqli_num_rows($cntqry);           


            $stage_no = $result->apprval_flag;
            $status = $result->csStatus;
            $approver = checkbutton($con, $menuid, $stage_no, $status);                            
            $approvers_array = explode(",", $approver);                            
          
          if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 ) {

            

            
            if(isset($result->apprval_flag)){
                if($result->canceled_flag != '0'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';

                  }
                  else if($result->rechecked_flag != '0'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }

                else{

                    if($result->apprval_flag == '1'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Initiated</span>';



                    }

                    else if($result->apprval_flag == '2'){

                      $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Checked</span>';

                    }

                    else if($result->apprval_flag == '3'){

                      $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Passed</span>';

                    }

                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Approved</span>';

                    } 

            
  if($result->created_on=='0000-00-00 00:00:00'){$created_dt='';}else{$created_dt=date('d/m/Y', strtotime($result->created_on));}
  
    

    }

    if(isset($result->rechecked_flag)){

      if($result->canceled_flag == '0' && $result->rechecked_flag == '0'){
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->csStatus,'','','','',$result->raised_by_id);
  } else{
    $pendWith = statuswithother($con, 'prj_cs_approval_msg','rfq_no', $result->rfq_no, $result->act_status ,'prsn_id');
  }

    }
            
            

            if($result->canceled_flag != 1){ $cs_dt = $result->apprvl_flag_dt;}else{ $cs_dt = $result->canceled_dt;}

           

          }
            

            if($cntftch == 0){ 



              $all_action = '<a href="rfq_quote_mnl.php?rfq_no='. $result->rfq_no.'" class="btn btn-xs btn-info" >ADD SUPPLIER</a>';



           } else{

             $all_action .= '<a href="cs_rqst_viewcs.php?rfq_no='. $result->rfq_no.'&prj_id='. $result->prj_id.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a>';

              } 
           

            $all_cs_arr[] = array(
              
              "rfq_no"=>$result->rfq_no,
              "created_no"=>$result->created_on,
              "prj_type"=>$result->ptype,
              "prj_nm"=>$result->pname,
              "sub_prj"=>$result->spname,
              "cs_cnt"=>$cntftch,
              "req_by"=>$result->fullname,
              "rfq_sts"=>$result->rfq_status,
              "pend_with"=>$pendWith,              
              "status"=>$stus,
              "cs_dt"=>$cs_dt,              
              "action_html"=>$all_action,
          
            );
            
            
            $i++;
        }
      }
      foreach ($all_clint_arr as $key => $value) {          
        
          $output .='
          <tr>
            <td>'.$key.'</td>
            <td>'.$value['rfq_no'].'</td>
            <td>'.$value['created_no'].'</td>
            <td>'.$value['prj_type'].'</td>
            <td>'.$value['prj_nm'].'</td>
            <td>'.$value['sub_prj'].'</td>
            <td>'.$value['cs_cnt'].'</td>
            <td>'.$value['req_by'].'</td>
            <td>'.$value['rfq_sts'].'</td>
            <td>'.$value['pend_with'].'</td>
            <td>'.$value['pend_with'].'</td>
            <td>'.$value['cs_dt'].'</td>
            <td>'.$value['action_html'].'</td>
          </tr>';
       
        
      } 
    } 
  }