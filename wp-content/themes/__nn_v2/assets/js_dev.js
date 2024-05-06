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
            550:{
                items:2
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
            550:{
                items:2
            },
            600:{
                items:3
            },
            1000:{
                items:3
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
    


    $("#js-mobile-menu").bind('touchstart click', function (e) {
        if($('#js-mobile-menu').hasClass('mobile-menuclose')) {
            $("body").addClass("menu-open");
            $(".mobile-menu").addClass("menu-push-left");
            $('html, body').removeClass("isoFixed");
            $(".skip-mobile__header").addClass("move-menu-bottom");
            $(this).removeClass('mobile-menuclose').addClass('mobile-menuopen');
        } else if($(this).hasClass('mobile-menuopen')) {
            $("body").removeClass("menu-open");
            $(".mobile-menu").removeClass("menu-push-left");
            $('html, body').addClass("isoFixed");
            $(".skip-mobile__header").removeClass("move-menu-bottom");
            $(this).removeClass('mobile-menuopen').addClass('mobile-menuclose');
        }
        return false;
    });

    $("#content_mask, .menu-close").bind('touchstart click', function (e) {
        $("body").removeClass("mobile-menuopen");
        return false;
    });

    $('.pane-box__content').matchHeight();

    $('[data-fancybox="images"]').fancybox({
        // Options will go here
    });

    //toggle search
    $("#search-show .right-search__icon").bind('click', function (e) {
        e.preventDefault();
        if($('#search-show .right-search__icon').hasClass('search-close')) {
            $(".search-form").addClass("show");
            $("#search-show").addClass("active");
            $(this).removeClass('search-close').addClass('search-open');
        } else if($(this).hasClass('search-open')) {
            $(".search-form").removeClass("show");
            $("#search-show").removeClass("active");
            $(this).removeClass('search-open').addClass('search-close');
        }
        return false;
    });

    if($(window).width() >= 990){
        // set some Div vars
        if($(".content-sticky").length > 0){
            var stickyID = $(".content-sticky"),
            footerID = $('#main-footer'),
            stickyDivHeight = stickyID.outerHeight(),
            stickyIDMargin = 70;

            $(window).scroll(function () {
                var currentPosition = $(document).scrollTop() + stickyIDMargin;
                var stickyIDPosition = stickyID.offset().top;

                // cut off point/un sticky when we reach this far down the page
                var limit = footerID.offset().top - stickyDivHeight;

                // Un-stick once we reach the #fotter section of the page to prevent overlapping
                if (limit <= currentPosition) {
                    var diff = limit - currentPosition;
                    $('.content-sticky .ad-container').css({
                        'top': diff + stickyIDMargin,
                        'position': 'fixed',
                    });
                }
                //determines whether sidebar should stick and applies appropriate settings to make it stick
                else if (currentPosition >= stickyIDPosition) {
                    $('.content-sticky .ad-container').css({
                        'position': 'fixed',
                        'top': '70px'
                    });
                }
                else {
                    $('.content-sticky .ad-container').css({
                        'position': 'static',
                    });
                }
            });
        }
    }


    $("#alerts").bind('click', function (e) {
        if($('#alerts').hasClass('close')) {
            $('#dropdown-latest').addClass("show");
            $(this).removeClass('close').addClass('open');
        } else if($(this).hasClass('open')) {
            $('#dropdown-latest').removeClass("show");
            $(this).removeClass('open').addClass('close');
        }
        return false;
    });

    var userAgent = window.navigator.userAgent;
    if (userAgent.match(/iPad/i) || userAgent.match(/iPhone/i)) {
        $("html, body").addClass("isoFixed")
    }

}); 
