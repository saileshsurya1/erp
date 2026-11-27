<?php
class BGPagination
{
    // this function gives the limit and offset value
    function limitOffsetPagination($limit, $sectionValue)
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
    function endPartPagination($page, $limit, $total_data, $start, $pending_page = '')
    {
        $end = $limit * $page;
        $total_data_display = ($pending_page !== '' && $pending_page !== null) ? $pending_page : $total_data;

        $string = "Showing " . $start . " to " . $end . " of " . $total_data_display . " entries";
        $output1 = '';

        $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

        $total_links = ceil($total_data_display / $limit);
        $previous_link = '';
        $next_link = '';
        $page_link = '';
        $page_array = [];

        if ($total_links > 4) {
            if ($page < 5) {
                for ($count = 1; $count <= 5; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $end_limit = $total_links - 5;
                if ($page > $end_limit) {
                    if ($end_limit > 1) {
                        $page_array[] = 1;
                        $page_array[] = '...';
                    }
                    for ($count = $end_limit; $count <= $total_links; $count++) {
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
            </li>';

                $previous_id = $page_array[$count] - 1;
                $previous_link = ($previous_id > 0)
                    ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>'
                    : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';

                $next_id = $page_array[$count] + 1;
                $next_link = ($next_id <= $total_links)
                    ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>'
                    : '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
            } else {
                if ($page_array[$count] == '...') {
                    $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                } else {
                    $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
                }
            }
        }

        $output1 .= $previous_link . $page_link . $next_link;
        $output1 .= '</ul>
            </nav>
        </div>
    </div>';

        return $output1;
    }

    // Color Option
    function colorOptionsPagination($stat)
    {
        $ColorOptions = [
            '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
            '6' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
            '3' => ['style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100', 'stage' => 'color:#a74402'],
            '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f']
        ];
        // Default values
        $default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];
        return $ColorOptions[$stat] ?? $default;
    }
}
