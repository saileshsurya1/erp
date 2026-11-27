<?php
class OCLPagination
{
    // this function gives the limit and offset value
    public function limitOffsetPagination($limit, $sectionValue)
    {
        $page  = 1;
        $start = 0;

        $postPage  = isset($_POST['page']) ? (int)$_POST['page'] : null;
        $postStart = isset($_POST['start']) ? (int)$_POST['start'] : null;

        if ($postPage !== null) {

            if ($postPage > 1) {
                $page  = $postPage;
                $start = ($page - 1) * $limit;
            }
        } elseif (isset($_SESSION[$sectionValue])) {

            if ($postStart != 0) {
                $page  = (int)$_SESSION[$sectionValue];
                $start = ($page - 1) * $limit;
            }
        }

        return [$page, $start];
    }
    // This is the pagination section where we display the number of entries and the total number of pages
    public function endPartPagination($page, $limit, $total_data, $start, $pending_page = '')
    {
        $total_data_display = (int)$total_data;
        $total_links = ($limit > 0) ? (int)ceil($total_data_display / $limit) : 0;

        $display_start = ($total_data_display > 0) ? $start + 1 : 0;
        $end = min($start + $limit, $total_data_display);

        $string = "Showing " . $display_start . " to " . $end . " of " . $total_data_display . " entries";

        $output1 = '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';

        $previous_link = '';
        $next_link = '';
        $page_link = '';
        $page_array = [];

        if ($total_links > 5) {
            if ($page <= 3) {
                for ($count = 1; $count <= 5; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            } elseif ($page >= $total_links - 2) {
                $page_array[] = 1;
                $page_array[] = '...';

                for ($count = $total_links - 4; $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';

                for ($count = $page - 1; $count <= $page + 1; $count++) {
                    $page_array[] = $count;
                }

                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        } else {
            for ($count = 1; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        }

        foreach ($page_array as $page_number) {
            if ($page_number === '...') {
                $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } elseif ($page == $page_number) {
                $page_link .= '<li class="page-item active">
                <a class="page-link" href="#" data-page="' . $page_number . '">' . $page_number . '</a>
            </li>';
            } else {
                $page_link .= '<li class="page-item">
                <a class="page-link" href="javascript:void(0)" data-page_number="' . $page_number . '" onClick="navPage(' . $page_number . ')">' . $page_number . '</a>
            </li>';
            }
        }

        $previous_id = $page - 1;
        $previous_link = ($previous_id >= 1)
            ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $previous_id . ')">Previous</a></li>'
            : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';

        $next_id = $page + 1;
        $next_link = ($next_id <= $total_links)
            ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>'
            : '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';

        $output1 .= $previous_link . $page_link . $next_link;
        $output1 .= '</ul></nav></div></div>';

        return $output1;
    }
}
