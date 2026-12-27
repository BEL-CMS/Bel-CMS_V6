document.addEventListener("DOMContentLoaded",(function(){const e=document.querySelector(".decoration-section");new hoverEffect({parent:e,intensity:.4,image1:"/assets/img/auth/img-1.avif",image2:"/assets/img/auth/img-3.jpg",displacementImage:"/assets/img/auth/img-1.avif"});const t=document.querySelector(".main-wrapper");t.addEventListener("mousemove",(e=>{const n=t.getBoundingClientRect(),o=n.left+n.width/1.5,a=n.top+n.height/1.5,i=e.clientX-o,s=(e.clientY-a)/n.height*5,r=i/n.width*-5;gsap.to(t,{rotationX:s,rotationY:r,transformPerspective:1200,transformOrigin:"center",duration:.5,ease:"power2.out"})})),t.addEventListener("mouseleave",(()=>{gsap.to(t,{rotationX:0,rotationY:0,duration:.6,ease:"power3.out"})})),t.addEventListener("mouseenter",(()=>{gsap.to(t,{duration:.3,ease:"power1.out"})}))}));

if (typeof jQuery === 'undefined') {
    throw new Error('BEL-CMS requires jQuery')
}

(function($) {
    "use strict";

    $('form#signinForm').submit( function(e) {
        e.preventDefault();
        $.ajax({
            url: '/user/signinsend?echo=json',
            type: 'post',
            dataType: 'json',
            data: $('form#signinForm').serialize(),
            success: function(a) {
                alert(a.message);
            }
        });
    });

})(jQuery);

$(document).on('input', '#belcms_captcha_slider', function () {

    let value = parseInt($(this).val());

    $('#belcms_captcha_percent').text(value + '%');
    $('#belcms_captcha_value').val(value);

    if (value < 25) {

        $('#belcms_captcha_percent')
            .css('color', '#00c853')
            .html(value + '% ➜ Déplacez davantage le curseur');

    } else if (value >= 85) {

        $('#belcms_captcha_percent')
            .css('color', '#d50000')
            .html(value + '% ❌ Zone rouge');

    } else {

        $('#belcms_captcha_percent')
            .css('color', '#00c853')
            .html(value + '% ✓ Validation possible');

    }

});
