<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  //print_r($_POST);
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="cmc_handover_list"){
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
      if($_POST['page'] > 1)
      {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
      }else{
        $start = 0;
      }
    } else if(isset($_SESSION['pgNum'])){
      if($_POST['start']==0){
        $start = 0;
      }else{
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
      }
    }else{
      $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $prj_id = $_POST['prj_id'];
    $subprj_id = $_POST['subprj_id'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $menuid = $_POST['menuid'];
    $sortingdesc = $_POST['sortingdesc'];
    $sortingasc = $_POST['sortingasc'];
    $sortby ='';
    $field ='';
    $peding_stg = '';
    $table_data = '';
    $where_con = '';
    $output ="";
    $output1 ="";
    if($prj_id =='' || $prj_id =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.`project`='".$prj_id."'";
    }
    if($subprj_id =='' || $subprj_id =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.sub_project='".$subprj_id."'";
    }
    if($formdate !='' && $tdate !=''){
      $date = DateTime::createFromFormat('d/m/Y', $formdate);
      $f_date = $date->format('Y-m-d');
      $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
      $t_date = $date1->format('Y-m-d');
     
      $where_con .= " AND x.`created_on` BETWEEN '".$f_date."' AND '".$t_date."'";  
    }


if ($sortingasc) {
    $sortby = " ASC";
    $field = $sortingasc;
} elseif ($sortingdesc) {
    $sortby = " DESC";
    $field = $sortingdesc;
} else {
    $query = " ORDER BY x.`id` ASC";
}

if ($field == 'Project Name') {
    $query = " ORDER BY a.`pname`" . $sortby;
} elseif ($field == 'Sub Project') {
    $query = " ORDER BY b.`spname`" . $sortby;
}else{
        $query = " ORDER BY x.`id`" . $sortby;

}
    ?>
    <?php

      $querys = "SELECT x.*,y.*,a.`pname`,b.`spname` FROM main_prj x,main_prj_details y,prj_project a,prj_subproject b WHERE x.`project`=a.`id` AND x.`sub_project`=b.`id` AND x.`unique_id`=y.`unique_id` ".$where_con." GROUP BY x.`sub_project` ".$query." ";

    $filter_query = $querys . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $querys);
   
    $total_data = $statement->num_rows;

    $statement = mysqli_query($con, $filter_query);

    //$total_data = $result->num_rows;

    if($total_data > 0){
      $i= $start + 1;
      while($fetchp = $statement->fetch_object()){
       $created_on= date('d-m-Y',strtotime($fetchp->created_on));
       $prj_nm = $fetchp->pname;
       $sub_prjnm = $fetchp->spname;
         $last_no = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, z.*, z.id AS zid, SUM(z.qty) AS zqty FROM prj_order x, prj_order_details y, prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetchp->project."' AND y.sp_name = '".$fetchp->sub_project."' ");
             $fetch_u = mysqli_fetch_object($last_no);
              $unit = $fetch_u->zqty;
              $chk_ttl=mysqli_query($con,"SELECT 
    x.*, 
    x.id AS xid, 
    y.*, 
    SUM(x.raise_unit) AS total_raise_unit
FROM 
    main_prj_details x
JOIN 
    main_prj y ON x.p_id = y.id
WHERE 
    y.project = '$fetchp->project' AND y.sub_project = '$fetchp->sub_project'
");
               $fetch_tttl = mysqli_fetch_object($chk_ttl);
              $total_raise_unit = $fetch_tttl->total_raise_unit;
              $pending=$unit-$total_raise_unit;

          //- all tab 
            $output .='
              <tr '.$trcolor.'>
                <td>'.$i.'</td>
                <td>'.$prj_nm.'</td>
                <td>'.$sub_prjnm.'</td>
                <td>'.$unit.'</td>
                <td>'.$total_raise_unit.'</td>
                <td>'.$pending.'</td>
                <td>'.$created_on.'</td>
                <td><a href="handover_cmc.php?prj_id='.$fetchp->project.'&sub_id='.$fetchp->sub_project.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>
              </tr>';
          
          
          $i++;
      }
    }
                 
                                
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    $end = $limit * $page;
    $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';

                        $total_links = ceil($total_data/$limit);
                        $previous_link = '';
                        $next_link = '';
                        $page_link = '';

                        //echo $total_links;

                        if($total_links > 4)
                        {
                            if($page < 5)
                            {
                                for($count = 1; $count <= 5; $count++)
                                {
                                    $page_array[] = $count;
                                }
                                $page_array[] = '...';
                                $page_array[] = $total_links;
                            }
                            else
                            {
                                $end_limit = $total_links - 5;
                                if($page > $end_limit)
                                {
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $end_limit; $count <= $total_links; $count++)
                                    {
                                        $page_array[] = $count;
                                    }
                                }else{
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $page - 1; $count <= $page + 1; $count++)
                                    {
                                        $page_array[] = $count;
                                    }
                                    $page_array[] = '...';
                                    $page_array[] = $total_links;
                                }
                            }
                        }
                        else
                        {  
                            for($count = 1; $count <= $total_links; $count++)
                            {
                                $page_array[] = $count;
                            }
                        }

                        for($count = 0; $count < count($page_array); $count++)
                        { 
                            if($page == $page_array[$count])
                            {
                                $page_link .= '
                                <li class="page-item active">
                                  <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                </li>';

                                $previous_id = $page_array[$count] - 1;
                                if($previous_id > 0)
                                {
                                    $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                }else{
                                    $previous_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Previous</a>
                                    </li>
                                  ';
                                }
                                $next_id = $page_array[$count] + 1;
                                if($next_id >= $total_links)
                                {
                                    $next_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Next</a>
                                    </li>';
                                }
                                else
                                {
                                    $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                }
                            }else{
                                if($page_array[$count] == '...')
                                {
                                    $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                                }
                                else
                                {
                                    $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                }
                            }  
                        }

                        $output1 .= $previous_link . $page_link . $next_link;
                        $output1 .= '
                    </ul>
                </nav>
            </div>
        </div>';

    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>