jQuery(function() {
    var appear = false;
    var pagetop = $('#column_floating-pc');
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
        if (appear == false) {
            appear = true;
            pagetop.stop().animate({
            'right': '0px'
            }, 300);
        }
        } else {
        if (appear) {
            appear = false;
            pagetop.stop().animate({
            'right': '-6em'
            }, 300);
        }
        }
    });
});


jQuery(function() {
    var appear = false;
    var pagetop = $('#column_floating-sp');
    var footer = $('footer').innerHeight();
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
        if (appear == false) {
            appear = true;
            pagetop.stop().animate({
            'bottom': '0px'
            }, 300);
        }
        }
        else {
        if (appear) {
            appear = false;
            pagetop.stop().animate({
            'bottom': '-6.7em'
            }, 300);
        }
        }
    });
});