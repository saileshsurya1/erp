$(document).ready(function() {
    //Auto hide the menu
    $('#page-wrapper').addClass('menu-close-wrapper');
    
    //Auto hide the menu
    
    $('.bx-menu').click(function() {
        if (!$('.navbar-default.sidebar').hasClass('menu-close')) {
            $('.navbar-default.sidebar').addClass('menu-close');
            $('#page-wrapper').addClass('menu-close-wrapper');
        } else {
            $('.navbar-default.sidebar').removeClass('menu-close');
            $('#page-wrapper').removeClass('menu-close-wrapper');
        }
    });
    $(".sidebar-nav.navbar-collapse").mouseenter(function() {
        $('.menu-close').addClass('menu-open');
    }).mouseleave(function() {
        $('.menu-close').removeClass('menu-open');
    });
    
/*
     $('.view-notification').click(function() {
        if ($('.notification').css('display') == 'block') {
            $('.notification').css('display', 'none');
            return false;
        } else {
            $('.notification').css('display', 'block');
            return false;
        }
    });*/

    /*$('.view-notification').click(function() {
        if ($('.notification').css('display') == 'block') {
            $('.notification').css('display', 'none');
            return false;
        } else {
            $('.notification').css('display', 'block');
            
            if ($('.dropdown').hasClass('open')) {
                $('.dropdown').removeClass('open');
            }
            return false;
        }
    });
    $('.dropdown').click(function() {
        if ($('.notification').css('display') == 'block') {
            $('.notification').css('display', 'none');
            $('.dropdown').addClass('open');
            return false;
        } 
    });*/
    $('.view-notification').click(function() {
        if ($('.notification').css('display') == 'block') {
            $('.notification').css('display', 'none');
            return false;
        } else {
            $('.user-info').css('display', 'none');
            $('.notification').css('display', 'block');
            // Add the script for closing another dropdown
            if ($('.dropdown').hasClass('open')) {
                $('.dropdown').removeClass('open');
            }
            return false;
        }
    });

    $('#name').click(function() {
      if ($('.user-info').css('display') == 'block') {
        $('.user-info').css('display', 'none');
        return false;
      } else {
        $('.notification').css('display', 'none');
        $('.user-info').css('display', 'block');
        // Add the script for closing another dropdown
        if ($('.dropdown').hasClass('open')) {
          $('.dropdown').removeClass('open');
        }
        return false;
      }
    });

   
    $('.dropdown-toggle').click(function() {
        if ($('.notification').css('display') == 'block') {
            $('.notification').css('display', 'none');
        }
    });

   $('.read-more-notify').click(function() {
        if ($('.read-more-nav ul').css('display') == 'none') {
            $('.read-more-nav ul').css({'display':'block'});
        } 
        return false;
    });
          $('.read-more-notifyall').click(function() {
        if ($('.read-more-nav-allnoti ul').css('display') == 'none') {
            $('.read-more-nav-allnoti ul').css({'display':'block'});
        } else {
            $('.read-more-nav-allnoti ul').css({'display':'none'});
        }
    });
    setHiTomiListingHeight();
    $(window).resize(function() {
        setHiTomiListingHeight();
    });
});

//-----------Dashboard radio button 06/05/23----------------
let off = document.getElementById('off');
let on = document.getElementById('on');
let radio = document.querySelector('.radio2');

off.addEventListener('click', () => {
    radio.classList.add('off');
});

on.addEventListener('click', () => {
    radio.classList.remove('off');
});
//-----------End Dashboard radio button 06/05/23----------------


$(document).click(function(e) {
    if ($(e.target).closest(".notification").length === 0) {
        $('.notification').css('display', 'none');
    }
    if ($(e.target).closest(".user-info").length === 0) {
        $('.user-info').css('display', 'none');
    }
    if ($('.read-more-nav ul').css('display') == 'block') {
            $('.read-more-nav ul').css({'display':'none'});
        }
});


$("element").filter(function() { return $(this).css("display") == "none" });



function setHiTomiListingHeight() {
    
    let tomiListsBoundry = $('.hi-tomi-lists').height();
    
    let tomiListHeigh =  tomiListsBoundry - 50;
    $('.table-responsive .hi-tomi-lists table').css('max-height', (tomiListHeigh + 'px'));
}

/* Hi-Tomi listing section
function setHiTomiListingHeight() {
    let windowBoundry = document.body.getBoundingClientRect();
    let tomiListsBoundry = document.getElementsByClassName('hi-tomi-lists')[0].getBoundingClientRect();
    console.table(windowBoundry);
    console.table(tomiListsBoundry);
    let tomiListHeigh = windowBoundry.bottom - tomiListsBoundry.height + 220;
    $('.table-responsive .hi-tomi-lists table').css('max-height', (tomiListHeigh + 'px'));
}
*/

 function convertDateFormat(inputDate) {
        var dateArray = inputDate.split('/');
        var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
        if (isNaN(formattedDate.getTime())) {
        return '';
        }
        var year = formattedDate.getFullYear();
        var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
        var day = String(formattedDate.getDate()).padStart(2, '0');
        var result = year + '-' + month + '-' + day;
        return result;
      }

