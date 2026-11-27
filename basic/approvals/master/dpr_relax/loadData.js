//Example(1) : <th id="id" class="text-center sorting sk1" onclick="sorting_fn(1, this.getAttribute('class'));">SL.NO</th>
//Example(2) : <th id="req_no" class="text-center sorting sk2" onclick="sorting_fn(2, this.getAttribute('class'));">Request No.</th>
// Mandatory add class name (sk1) --- with --- event(onclick="sorting_fn(2, this.getAttribute('class'))"). And <th> length wise number change like sk1, sk2. Already difiend Example (1) & (2).
//--------------------------------------------------------

function loaddata(){
    var tab_listdata = 'pending_tab';
    $('#alltabValue').val(tab_listdata);
    load_data(tab_listdata);
    localStorage.setItem("tab_listdata", tab_listdata); //---Sanjaya
};

/*
$(document).on("click", '#listing_tableID_' + tab_listdata + ' th', function () {
    if ($(this).hasClass("desc")) {
        $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
        $(this).addClass('asc');
    } else {
        $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
        $(this).addClass('desc');
    }
    load_data(tab_listdata);
});
*/
/*
function sorting_fn(n, cnassName){ //---Sanjaya
    var tab_listdata = localStorage.getItem("tab_listdata");
    if ($('.sk'+n).hasClass("desc")) {
        $('.sk'+n).removeClass('desc').removeClass('asc');
        $('.sk'+n).addClass('asc');
    } else {
        $('.sk'+n).removeClass('desc').removeClass('asc');
        $('.sk'+n).addClass('desc');
    }
    load_data(tab_listdata);
}



function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    var tab_listdata = $('#alltabValue').val();
    load_data(tab_listdata, current);
}
*/

