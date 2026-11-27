<?php 
 require_once('../../auth.php'); 
 require_once('../../config.php'); 

 ?>


                  <table class="table table-striped" id="proid">
                    <thead> 
                        <tr> 
                          <th>Sl. No</th>
                          <th>Req No</th>
                          <th>Date</th>
                          <th>Issued By</th>
                          <th>From Store</th>
                          <th>To Store</th>
                          <th>Material Name</th>
                          <th>Issued Quantity</th>
                          <th>Unit</th>
                          <th>Issued Ammount</th>
                          <th>App. Status</th>
                          <th>Operations</th>  
                        </tr> 
                    </thead> 
                    <tbody>
                      <?php
                        $sql ="SELECT A.*,C.fullname,D.inventory_name AS FromStore,E.inventory_name AS ToStore,F.id AS matId,F.uom,F.material_name FROM prj_str_dispatch_issue_mtrl_svp A
                        INNER JOIN prj_str_dispatch_req_svp B ON B.dispatchReq_id = A.dispatchIssueMtrl_reqNo 
                        INNER JOIN mstr_emp C ON C.id = B.dispatchReq_by AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_inventory D ON B.dispatchReq_fromStr = D.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_inventory E ON B.dispatchReq_toStr = E.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_material F ON A.dispatchIssueMtrl_reqMtrl = F.id";

                        $res = mysqli_query($con,$sql);
                        $i = 0;
                        while($row = mysqli_fetch_assoc($res)){ $i++;
                        
                            $mtrl_id = $parentFetch->matId;
                                
                            $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,
                            prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id 
                            and a.matid='$mtrl_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t 
                            WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$mtrl_id' ) as L  ORDER BY L.created_on DESC ");	
                            if($rw = mysqli_num_rows($mtrl_fetch) > 0){
                            
                                $fetchp2=mysqli_fetch_object($mtrl_fetch);
                                // echo $fetchp2->yy; 
                            
                            
                                $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a 
                                WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' 
                                UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t 
                                WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$mtrl_id'");
                            
                                if($rww = mysqli_num_rows($rate_ft) > 0){
                                    $rt=mysqli_fetch_object($rate_ft);
                                    $rate = $rt->rate; 
                                }
                                else{
                                    $rate = 0;
                                }
                            }

                      ?>
                         <tr> 
                          <td><?= $i ?></td>
                          <td><?=$row['dispatchIssueMtrl_reqNo']?></td>
                          <td><?=$row['created_at']?></td>
                          <td><?=$row['fullname']?></td>
                          <td><?=$row['FromStore']?></td>
                          <td><?=$row['ToStore']?></td>
                          <td><?=$row['material_name']?></td>
                          <td><?=$row['dispatchIssueMtrl_qty']?></td>
                          <td><?=$row['uom']?></td>
                          <td><?=$row['dispatchIssueMtrl_qty']*$rate?></td>
                          <td> 
                            <?php
                                if($row['dispatchIssueMtrl_accepStat'] == 1){
                                    echo "Approved";
                                }
                                else if($row['dispatchIssueMtrl_accepStat'] == 2){
                                    echo "Rejected";
                                }
                                else{
                                    echo "Pending";
                                }
                            ?>
                          </td>
                          <td>
                            <button type="button" class="btn btn-info"  onclick="javascript:location.href = 'vw_str_disp_req.php?reqNo=<?=$row['dispatchIssueMtrl_reqNo']?>';">View</button> 
                                                  
                          </td>
                        </tr> 

                      <?php 
                        
                      } 
                      ?>
                    </tbody>
                  </table>