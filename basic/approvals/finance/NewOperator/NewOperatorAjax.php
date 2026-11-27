<?php
require_once('../../../auth.php');
require_once('../../../config.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['caltype'];
$page = 1;
$start = 0;

if (isset($_POST['page']) && $_POST['page'] > 1) {
    $page = $_POST['page'];
    $start = (($page - 1) * $limit);
} else if (isset($_POST['start']) && $_POST['start'] == 0) {
    $start = 0;
    $page = 1;
} else if (isset($_SESSION['pgNum'])) {
    $page = $_SESSION['pgNum'];
    if ($page == 1) {
        $start = 0;
    } else {
        $start = (($page - 1) * $limit);
    }
}

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);

$output = '';
$output1 = '';


if ($pageName == "NewOperator") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {
            $rowid = base64_encode($fetchp->id);
            $aprvstatus = $fetchp->approvalstatus;
            $holdstatus = $fetchp->holdstatus;
            $status = $fetchp->status;
            $optrid = base64_encode($fetchp->operatorid);

            if ($aprvstatus == 0 && $holdstatus == 0 && $status == 1) {
                $status = "<span style='color:#879a0f'> Pending </span>";
            }
            if ($aprvstatus == 1) {
                $status = "<span class='text-primary'> 1st Stage Approved </span>";
            }

            $sql = "SELECT habitatname FROM main_prj_add WHERE id='$fetchp->habitatid' AND status='1'";
            $result = mysqli_query($con, $sql);

            if (mysqli_num_rows($result) > 0) {
                $habitatdata = mysqli_fetch_object($result);
                $data = $habitatdata->habitatname;
                $Habitat = $data;
            } else {
                $sql = "SELECT habitatname FROM prj_order_add WHERE id='$fetchp->habitatid' AND status='1'";
                $result = mysqli_query($con, $sql);

                $habitatdata = mysqli_fetch_object($result);
                $data = $habitatdata->habitatname;
                $Habitat = $data;
            }
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $fetchp->operatorname . '</td>';
            $output .= '<td class="text-center">' . $fetchp->operatorcontact . '</td>';
            $output .= '<td>' . $fetchp->pname . '</td>';
            $output .= '<td>' . $fetchp->spname . '</td>';
            $output .= '<td>' . $fetchp->sname . '</td>';
            $output .= '<td>' . $fetchp->distname . '</td>';
            $output .= '<td class="text-center">' . $fetchp->blockname . '</td>';
            $output .= '<td class="text-right">' . $Habitat . '</td>';
            $output .= '<td class="text-right">' . $status . '</td>';
            $output .= '<td class="text-center">';
            $output .= '<a href="../finance/optrdetails.php?id=' . $rowid . '&opid=' . $optrid . '" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i>View</a>';
            $output .= '</td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="11"><b style="color:red;">No data was found. Please try your request again!</b></td></tr>';
    }
}

$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination m-0">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
    if ($page < $range + 1) {
        for ($count = 1; $count <= ($range * 2); $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - $range;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - $range; $count <= $page + $range; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        }
    }
} else {
    for ($count = 1; $count <= $total_links; $count++) {
        $page_array[] = $count;
    }
}
for ($count = 0; $count < count($page_array); $count++) {
    if ($page == $page_array[$count]) {
        $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

        $previous_id = $page_array[$count] - 1;
        if ($previous_id > 0) {
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
        } else {
            $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
        }
        $next_id = $page_array[$count] + 1;
        if ($next_id >= $total_links) {
            $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
        } else {
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
        } else {
            $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
        }
    }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
