$(document).ready(function(){
    $('#blogs-pane').owlCarousel({
        dots:false,
        loop: false,
        margin:10,
        nav:true,
        navText: ['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
            1000:{
                items:3
            }
        }
    });
    $('#campaigns-pane').owlCarousel({
        dots:false,
        loop: false,
        margin:10,
        nav:true,
        navText: ['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
            1000:{
                items:4
            }
        }
    });
    $(document).scroll(function() {
        var y = $(this).scrollTop();
        var n = $(this).scrollTop();
        if (y > 800) {
            $("body").addClass("show-sticky-nav");
        } else {
            $("body").removeClass("show-sticky-nav");
        }
        if (n > 100) {
            $("body").addClass("sticky-nav");
        } else {
            $("body").removeClass("sticky-nav");
        }
    });

}); 

