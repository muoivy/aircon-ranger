! function() { // limit scope

		//is mobile
  	!function(e){var n=/iPhone/i,t=/iPod/i,r=/iPad/i,a=/\bAndroid(?:.+)Mobile\b/i,p=/Android/i,b=/\bAndroid(?:.+)SD4930UR\b/i,l=/\bAndroid(?:.+)(?:KF[A-Z]{2,4})\b/i,f=/Windows Phone/i,s=/\bWindows(?:.+)ARM\b/i,u=/BlackBerry/i,c=/BB10/i,h=/Opera Mini/i,v=/\b(CriOS|Chrome)(?:.+)Mobile/i,w=/Mobile(?:.+)Firefox\b/i;function m(e,i){return e.test(i)}function i(e){var i=e||("undefined"!=typeof navigator?navigator.userAgent:""),o=i.split("[FBAN");void 0!==o[1]&&(i=o[0]),void 0!==(o=i.split("Twitter"))[1]&&(i=o[0]);var d={apple:{phone:m(n,i)&&!m(f,i),ipod:m(t,i),tablet:!m(n,i)&&m(r,i)&&!m(f,i),device:(m(n,i)||m(t,i)||m(r,i))&&!m(f,i)},amazon:{phone:m(b,i),tablet:!m(b,i)&&m(l,i),device:m(b,i)||m(l,i)},android:{phone:!m(f,i)&&m(b,i)||!m(f,i)&&m(a,i),tablet:!m(f,i)&&!m(b,i)&&!m(a,i)&&(m(l,i)||m(p,i)),device:!m(f,i)&&(m(b,i)||m(l,i)||m(a,i)||m(p,i))||m(/\bokhttp\b/i,i)},windows:{phone:m(f,i),tablet:m(s,i),device:m(f,i)||m(s,i)},other:{blackberry:m(u,i),blackberry10:m(c,i),opera:m(h,i),firefox:m(w,i),chrome:m(v,i),device:m(u,i)||m(c,i)||m(h,i)||m(w,i)||m(v,i)}};return d.any=d.apple.device||d.android.device||d.windows.device||d.other.device,d.phone=d.apple.phone||d.android.phone||d.windows.phone,d.tablet=d.apple.tablet||d.android.tablet||d.windows.tablet,d}"undefined"!=typeof module&&module.exports&&"undefined"==typeof window?module.exports=i:"undefined"!=typeof module&&module.exports&&"undefined"!=typeof window?(module.exports=i(),module.exports.isMobile=i):"function"==typeof define&&define.amd?define([],e.isMobile=i()):e.isMobile=i()}(this);
    
    // Variable
    var windowElm = $(window);
	  var windowWidth = $(window).width();

    //Fixed header when window scroll
	  function headerFixed() {
	   	var header = $(".top-nav"),
	   			infor = $('.top-infor');
    	$(window).scroll(function () {
        var visual = $('.top-mainvisual').innerHeight(),
            top = $(window).scrollTop();
        header.toggleClass("fixed", (top > visual));
        infor.toggleClass("margin", (top > visual));
    	});
	  }

    // Top Main Visual Slider
    function Top_Slider() {
    	$('.top-mainvisual__slider').slick({
    		autoplay: true,
    		infinite: true,
    		arrows: true,
    		centerMode: true,
    		variableWidth: true,
		  });
    }

		// スクロール禁止
	  function no_scroll() {
	    // PCでのスクロール禁止
	    document.addEventListener('mousewheel', scroll_control, { passive: false });
	    // スマホでのタッチ操作でのスクロール禁止
	    document.addEventListener('touchmove', scroll_control, { passive: false });
	  }
	  // スクロール禁止解除
	  function return_scroll() {
	    // PCでのスクロール禁止解除
	    document.removeEventListener('mousewheel', scroll_control, { passive: false });
	    // スマホでのタッチ操作でのスクロール禁止解除
	    document.removeEventListener('touchmove', scroll_control, { passive: false });
	  }
	  // スクロール関連メソッド
	  function scroll_control(event) {
	    event.preventDefault();
	  }


    $(function() {

    	$('.c-box-price .item-price').matchHeight();
    	$('.c-box-price .item-text').matchHeight();

    	//Scroll Top
      $('.js-scrollUp').click(function () {
        $("html, body").animate({
          scrollTop: 0
        }, 600);
        return false;
      });

    	window.addEventListener('orientationchange', function() {
    		$('.top-mainvisual__slider').slick('resize');
			});

			window.addEventListener('resize', function() {
			 	$('.top-mainvisual__slider').slick('resize');
			});
    	$.fatNav();
    	//headerFixed();
		  Top_Slider();

      // page-link
      $("a[href^='#']").click(function() {
        var speed = 500;
        var href= $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top;
        $('body,html').animate({scrollTop:position}, speed, 'swing');
        return false;
      });
      
    });

    $(document).ready(function () {
      var maxMobileSize = 768; // this value should match the media query

      // Resize and Reorientation code borrowed and modified from this StackOverflow answer:
      // http://stackoverflow.com/a/6603537
      var previousOrientation = window.orientation;

      var checkOrientation = function() {
        if(window.orientation !== previousOrientation){
          previousOrientation = window.orientation;
          checkScreenSize();
        }
      };

      var checkScreenSize = function() {
        var width = $(window).width();

        if (width < maxMobileSize) {
          handleMobile();
        } else {
          handleDesktop();
        }
      }

      window.addEventListener("resize", checkScreenSize, false);
      window.addEventListener("orientationchange", checkOrientation, false);

      // Android doesn't always fire orientationChange on 180 degree turns
      setInterval(checkOrientation, 2000);


      function handleMobile() {
        console.log('mobile');
        $(".js-tabs-head").click(function(){
          $(this).next('.js-tabs-content').not(':animated').slideToggle();
          $(this).find('.item-ttl').toggleClass('active');
        });
      }

      function handleDesktop() {
        console.log('Desktop');
        $(".js-tabs-head").off('click');
      }

      // Need to run this on first load
      checkScreenSize();
    });

}();
