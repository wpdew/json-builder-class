$(document).ready(function(){

	/* scroll */
    $("a[href^='#']").click(function(){
        var _href = $(this).attr("href");
        $("html, body").animate({scrollTop: $(_href).offset().top+"px"});
        return false;
    });

    /* timer */

    /* timer */
    function update() {
        var Now = new Date(), Finish = new Date();
        Finish.setHours( 23);
        Finish.setMinutes( 59);
        Finish.setSeconds( 59);
        if( Now.getHours() === 23  &&  Now.getMinutes() === 59  &&  Now.getSeconds === 59) {
            Finish.setDate( Finish.getDate() + 1);
        }
        var sec = Math.floor( ( Finish.getTime() - Now.getTime()) / 1000);
        var hrs = Math.floor( sec / 3600);
        sec -= hrs * 3600;
        var min = Math.floor( sec / 60);
        sec -= min * 60;
        $(".timer .hours").text( pad(hrs));
        $(".timer .minutes").text( pad(min));
        $(".timer .seconds").text( pad(sec));
        setTimeout( update, 200);
    }
    function pad(s) { return ('00'+s).substr(-2) }
    update();

	$('select[name="comment"]').on('change', function() {
       var count = $(this).find('option:selected').data('count');
       var prise = $(this).find('option:selected').data('prise');
       var product_id = $(this).find('option:selected').data('productid');
       $('input[name="count"]').val(count);
       $('input[name="product_price"]').val(prise);
       $('input[name="product_id"]').val(product_id);
    });

	new Swiper('.mySwiper', {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 10,
        pagination: {
			el: '.swiper-pagination',
			clickable: true
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        }
    });

});
