(function ($) {
  // todo
  smoothScrollInit()
  tabInit()
  footerNavInit()
  initAccordion()
  navToggleInit()
  megaMenu()
  opsitionProductFooter()
  localStorageSolutionTabs()
  localStorageEventTabs()
  limitedCharacterNews()
  if ($('body').hasClass('top')) {
    eventSlider();
    serviceSlider();
    kvAnimation();
  }
  if ($('body').hasClass('support')) {
    matchHeightSupport();
  }
  if ($('body').hasClass('event-detail')) {
    showBtn();
  }
  if ($('body').hasClass('event')) {
    eventFilter();
    activeTabsEvent();
    footerTabEvent();
    matchHeightEvent();
    $(window).bind('beforeunload', function(){
      localStorage.clear();
    });
  }
  if ($('body').hasClass('company')) {
    matchHeightCompany();
  }
  if ($('body').hasClass('company-detail')) {
    menuCompany();
  }
  if ($('body').hasClass('service-detail')) {
    menuService();
  }
  if ($('body').hasClass('case')) {
    megaMenuCase();
    loadMoreCase();
  }
  if ($('body').hasClass('solution')) {
    activeTabsSolution()
  }
  if ($('body').hasClass('solution__details')) {
    matchHeightSolution();
  }
  if ($('body').hasClass('solution') || $('body').hasClass('solution__bank') ) {
    solutionTabsInit();
  }
  if ($('body').hasClass('recruit__details')) {
    recruitDetails();
  }
  if ($('body').hasClass('product')) {
    productsSearch();
  }
  if ($('body').hasClass('product__details')) {
    productDetails();
  }
}(jQuery));

//mega menu
function megaMenu() {

  $('.mega-menu').hide();
  $(".mega-menu-btn").click(function () {
      $(this).parent().siblings().find(".mega-menu").hide();
      $(this).parent().find(".mega-menu").toggle();
  });

  $("html").click(function(event) {
    // console.log($(event.target).closest('.header__nav--pc-main .mega-menu-btn').length)
    if($(event.target).closest('.header__nav--pc-main .mega-menu').length === 0 && $(event.target).closest('.header__nav--pc-main .mega-menu-btn').length === 0) {
      $('.mega-menu').hide();
    }
  })

  //match height
  if ($('.header__nav--pc-main li .mega-menu').length > 0) {
    $('.header__nav--pc-main li .mega-menu').matchHeight()
  }
}

// smoothScrollInit
function smoothScrollInit() {
  var headerHeight = $('.header').height();
  $('a[href^="#"]').not('[href="#"]').not('[href="#0"]').not('[href*="#tab"]').click(function (event) {
    var target = $(this.hash);
    if (target.length) {
      event.preventDefault();
      $("html, body").animate({
          scrollTop: target.offset().top - headerHeight,
        }, 800
      );
    }
  });
}

//tabInit
function tabInit() {
  $('.tabs__main--item:first-child').show();
  $('.tabs__btn--item').bind('click', function(e) {
    e.preventDefault();
    var _this = $(this);
    var target = $(_this.find('a').attr('href'));
    _this.siblings().removeClass('active');
    target.siblings().css("display", "none").removeClass('active')
      _this.addClass('active');
      target.fadeIn("fast").addClass('active');

  });
  $('.tabs__btn--item:first-child').trigger('click');
}

//oggleInit
function footerNavInit() {
  if( (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) || $(window).width() < 751 ) {
    $('.footer__toggle--link').click(function(){
      $(this).parent().find('.footer__toggle--main').slideToggle();
      $(this).parent().toggleClass('active');
    });
  }
}

//initAccordion
function initAccordion() {
  $(".accordionHead").click(function() {
    var elm = $(this);

    if (elm.next(".accordionBox").is(":visible")) {
      elm.removeClass("is-active")
        .next(".accordionBox")
        .slideUp(400);
    } else {
      elm.addClass("is-active")
        .next(".accordionBox")
        .slideDown(400)
    }
  });
  $(".accordion__footer").click(function() {
    var elm = $(this);
    elm.parent().parent().find('.accordionHead').removeClass("is-active").next(".accordionBox").slideUp(400);
  });

}

// navToggleInit
function navToggleInit() {
  $("body").removeClass("nav--open");
  $(".header__hamburger").click(function () {
    if ($("body").hasClass("nav--open")) {
      $("body").addClass("nav--close");
      $("body").removeClass("nav--open");
      $(".header__hamburger").removeClass("active");
      $(".header__nav--sp").slideToggle();
    } else {
      $("body").addClass("nav--open");
      $("body").removeClass("nav--close");
      $(".header__nav--sp").slideToggle();
      $(".header__hamburger").addClass("active");
    }
  });

  $(".header__toggle--link").click(function () {
    $("body").removeClass("nav--open");
    $("body").addClass("nav--close");
    $(".header__hamburger").removeClass("active");
    $(".header__nav--sp").slideToggle();
    if ($("+div", this).css("display") == "none") {
      $("+div", this).hide();
    }
  });

  $('.header__toggle--main').hide()
  $(".header__toggle--link-icon").click(function () {
    $(this).parent().find('.header__toggle--main').slideToggle();
    $(this).toggleClass('active');
  })

}

//kvAnimation
function kvAnimation() {
  var Config={getLayoutType:function(){return 768<=window.outerWidth?"pc":"sp"}},Movie={init:function(){var o=new createjs.Stage("canvas"),n="#1893FC",t="#1D3CC6";function r(n){for(var t=n.rect,r=[],u=0;u<t.length;u++)for(var e in r[u]={},t[u])r[u][e]=t[u][e];return{rect:r}}function u(n,t){switch(Config.getLayoutType()){case"pc":return n;case"sp":return t}}function e(n){var t=new createjs.Container,r=new createjs.Shape;return r.graphics.beginFill(n.color),r.graphics.drawRect(0,0,100,100),r.regX=50,r.regY=50,t.alpha=.5,t.addChild(r),t}var i={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(545,50)},y:function(){return u(112,34)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(631,86)},y:function(){return u(112,34)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(717,122)},y:function(){return u(112,34)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(803,158)},y:function(){return u(112,34)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(545,50)},y:function(){return u(198,72)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(631,86)},y:function(){return u(198,72)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(717,122)},y:function(){return u(198,72)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(803,158)},y:function(){return u(198,72)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},c={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1259,355)},y:function(){return u(53,22)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1291,370)},y:function(){return u(53,22)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1259,355)},y:function(){return u(94,41)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1291,370)},y:function(){return u(94,41)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1259,355)},y:function(){return u(135,60)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1291,370)},y:function(){return u(135,60)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1259,355)},y:function(){return u(176,79)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1291,370)},y:function(){return u(176,79)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},f={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(157,265)},y:function(){return u(48,60)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(193,280)},y:function(){return u(48,60)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(229,295)},y:function(){return u(48,60)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(157,265)},y:function(){return u(88,77)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(193,280)},y:function(){return u(88,77)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(229,295)},y:function(){return u(88,77)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},y={isInertia:!1,rect:[{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(952,245)},y:function(){return u(488,190)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(1038,280)},y:function(){return u(488,190)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(1124,315)},y:function(){return u(488,190)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(952,245)},y:function(){return u(582,230)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(1038,280)},y:function(){return u(582,230)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(46,20)},h:function(){return u(64,28)},x:function(){return u(1124,315)},y:function(){return u(582,230)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},x={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(943,215)},y:function(){return u(310,117)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(982,232)},y:function(){return u(310,117)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1021,249)},y:function(){return u(310,117)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(1060,266)},y:function(){return u(310,117)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},l={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(-11,210)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(28,227)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(67,244)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(106,261)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(145,278)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(184,295)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(223,312)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(262,329)},y:function(){return u(196,587)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},a={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(1002,300)},y:function(){return u(136,410)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(1038,315)},y:function(){return u(136,410)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(1074,330)},y:function(){return u(136,410)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(1002,300)},y:function(){return u(176,427)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(1038,315)},y:function(){return u(176,427)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(12,5)},h:function(){return u(16,7)},x:function(){return u(1074,330)},y:function(){return u(176,427)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},w={isInertia:!1,rect:[{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(672,113)},y:function(){return u(528,175)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(703,128)},y:function(){return u(528,175)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:t,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(672,113)},y:function(){return u(568,192)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0},{tgt:null,color:n,w:function(){return u(22,10)},h:function(){return u(30,14)},x:function(){return u(703,128)},y:function(){return u(568,192)},x0:0,x1:0,x2:0,y0:0,y1:0,y2:0,r0:0,r1:0,r2:0}]},g=[i,c,f,y,x,l,a,w],h=[r(i),r(c),r(f),r(y),r(x),r(l),r(a),r(w)],s=[r(i),r(c),r(f),r(y),r(x),r(l),r(a),r(w)],d=[r(i),r(c),r(f),r(y),r(x),r(l),r(a),r(w)],v=[r(i),r(c),r(f),r(y),r(x),r(l),r(a),r(w)];function p(n,t){for(var r=n.rect,u=0;u<r.length;u++)r[u].tgt&&(o.removeChild(r[u].tgt),r[u].tgt=null),r[u].tgt=e(r[u]),r[u].tgt.x=r[u].x()+(Resize.window.w-Resize.base.w())/2-(Resize.window.w+100)*t,r[u].tgt.y=r[u].y(),r[u].tgt.rotation=0,r[u].tgt.scaleX=r[u].w()/100,r[u].tgt.scaleY=r[u].h()/100,r[u].tgt.alpha=1,r[u].tgt.children[0].alpha=1,o.addChild(r[u].tgt)}function z(n){var t=n.rect;setTimeout(function(){n.isInertia=!1},900);for(var r=0;r<t.length;r++)!function(n){setTimeout(function(){createjs.Tween.get(n.tgt).to({x:n.x()+(Resize.window.w-Resize.base.w())/2,y:n.y(),scaleX:n.w()/100,scaleY:n.h()/100,rotation:0,alpha:1},900,createjs.Ease.backOut)},900*Math.random())}(t[r])}function R(n,t){for(var r=0;r<n.length;r++)for(var u=n[r].rect,e=0;e<u.length;e++)createjs.Tween.get(u[e].tgt).to({x:u[e].x()+(Resize.window.w-Resize.base.w())/2+(Resize.window.w+100)*t},2500,createjs.Ease.cubicIn).call(function(){o.removeChild(this)})}function m(n){!function(n){var t=n.rect;n.isInertia=!0;for(var r=0;r<t.length;r++){for(t[r].tgt&&(o.removeChild(t[r].tgt),t[r].tgt=null),t[r].tgt=e(t[r]);t[r].tgt.x=t[r].x0=Math.random()*(Resize.window.w+200)-100,t[r].tgt.y=t[r].y0=Math.random()*(Resize.window.h+200)-100,-50<t[r].tgt.x&&t[r].tgt.x<Resize.window.w+50&&-50<t[r].tgt.y&&t[r].tgt.y<Resize.window.h+50;);t[r].tgt.rotation=t[r].r0=360*Math.random()-180,t[r].x1=Math.random()*(Resize.window.w-200)+100,t[r].y1=Math.random()*(Resize.window.h-200)+100,t[r].r1=360*Math.random()-180,t[r].x2=(t[r].x1-t[r].x0)/500,t[r].y2=(t[r].y1-t[r].y0)/500,t[r].r2=(t[r].r1-t[r].r0)/90,t[r].tgt.scaleY=Math.random()*function(){switch(Config.getLayoutType()){case"pc":return.4;case"sp":return.15}}()+.1,t[r].tgt.scaleX=.75*t[r].tgt.scaleY,o.addChild(t[r].tgt),o.setChildIndex(t[r].tgt,r)}}(n),setTimeout(function(){z(n)},5e3)}var C,I=0,T=function(){for(var n=[i,c,f,y,x,l,a,w],t=[];t.push(n.splice(Math.floor(Math.random()*n.length),1)[0]),0<n.length;);return t},M=null;function $(){switch(0==I&&(M=null,M=T()),I){case 0:case 1:case 2:case 3:case 4:case 5:case 6:case 7:m(M[I])}7<++I&&(I=0,clearInterval(C),setTimeout(function(){!function(){for(var n=0;n<h.length;n++)p(h[n],1),p(s[n],2),p(d[n],3),p(v[n],4)}(),R(g,5),R(h,4),R(s,3),R(d,2),R(v,1),setTimeout(b,2500)},6800))}function b(){C=setInterval(function(){$()},350),$()}function j(n){if(n.isInertia)for(var t=0;t<n.rect.length;t++)n.rect[t].tgt.x+=n.rect[t].x2,n.rect[t].tgt.y+=n.rect[t].y2,n.rect[t].tgt.rotation+=n.rect[t].r2}b(),createjs.Ticker.framerate=60,createjs.Ticker.addEventListener("tick",function(){j(i),j(c),j(f),j(y),j(x),j(l),j(a),j(w),o.update()})}},Load={init:function(){function n(){$(window).off("load",n),clearInterval(t)}var t;$(window).on("load",n),t=setTimeout(n,2e3)}},Resize={window:{w:0,h:0},init:function(){Resize.window.w=Math.max($(window).width(),Resize.base.w()),Resize.window.h=$(window).height();$(window).on("resize",function(){$("#canvas")[0].width=$("body").innerWidth(),$("#canvas")[0].height=function(){switch(Config.getLayoutType()){case"pc":return 680;case"sp":return 606}}(),Resize.window.w=Math.max($("#canvas")[0].width,Resize.base.w()),Resize.window.h=$("#canvas")[0].height}).trigger("resize")},base:{w:function(){switch(Config.getLayoutType()){case"pc":return 1366;case"sp":return 375}}}};$(function(){Load.init(),Resize.init(),Movie.init()});
}

//limited character news
function limitedCharacterNews() {
  $(".news__data .desc .text").each(function(i){
    var len = $(this).text().trim().length;
    if(len > 60){
      $(this).text($(this).text().substr(0,60)+'...');
    }
  });
}
// evenSlider
function eventSlider() {
  $('.section__event--slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    dots: true,
    arrows: true,
    variableWidth: true,
    responsive: [
      {
        breakpoint: 750,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1,
        }
      }
    ]
  });
}

// serviceSlider
function serviceSlider() {
  var init = {
      infinite: true,
      autoplay: false,
      slidesToShow: 1,
      slidesToScroll: 1,
      dots: true,
      arrows: true,
      variableWidth: true,
  };

  var win = $(window);
  var slider = $(".service-slider");

  win.on("load resize", function() {
      if (win.width() < 1024) {
        slider.not(".slick-initialized").slick(init);
      } else if (slider.hasClass("slick-initialized")) {
        slider.slick("unslick");
      }
  });
}

// local Storage Solution Tabs
function localStorageSolutionTabs() {
  $(".solution-link").click(function() {
    localStorage.setItem("activetab-solution", $(this).data("active"));
  })
}

// active tab solution
function activeTabsSolution() {
  window.onload = function () {
    if (localStorage.getItem("activetab-solution") === "tab2") {
      $('.section__tabs .tabs .tabs__btn--item:nth-child(2)').trigger('click');
      console.log('tab2')
    } else {
      $('.section__tabs .tabs .tabs__btn--item:nth-child(1)').trigger('click');
    }
  }
}

// local Storage Event Tabs
function localStorageEventTabs() {
  $(".event-link").click(function() {
    localStorage.setItem("activetab-event", $(this).data("active"));
  })
}

// active tab event
function activeTabsEvent() {
  window.onload = function () {
    if (localStorage.getItem("activetab-event") === "tab2") {
      $('.section__tabs .tabs .tabs__btn--item:nth-child(2)').trigger('click');
    } else if (localStorage.getItem("activetab-event") === "tab3"){
      $('.section__tabs .tabs .tabs__btn--item:nth-child(3)').trigger('click');
    } else {
      $('.section__tabs .tabs .tabs__btn--item:nth-child(1)').trigger('click');
    }
  }
}

// matchHeight
function matchHeightSupport() {
  if ($('.type__list .item__content').length > 0) {
    $('.type__list .item__content').matchHeight()
  }
}

//menu company
function menuCompany() {
  $('.menu-company-current').click(function(){
    $(this).parent().find('ul').slideToggle();
    $(this).toggleClass('active');
  });
}

//menu company
function menuService() {
  $('.menu__service--current').click(function(){
    $(this).parent().find('ul').slideToggle();
    $(this).toggleClass('active');
  });
}

// show btn fixed
function showBtn() {

  var GN={
    ww:function(){ var v=(window.innerWidth)?window.innerWidth:$(window).width(); return v; },
    wh:function(){ var v=(window.innerHeight)?window.innerHeight:$(window).height(); return v; },
    dh:function(){
      var v=Math.max.apply(null,[document.body.clientHeight,document.body.scrollHeight,document.documentElement.scrollHeight,document.documentElement.clientHeight]);
      return v;
    },
    st:function(){ var v=$(window).scrollTop(); return v; },
    ua:navigator.userAgent
  };

  var is_sp=function(){ var v=(GN.ww()<=768)?true:false; return v; };

  $.fn.extend({
    fixedBtn:function(options){
      var defaults={
        pos:{
          sp:0,
          pc:0
        },
        speed:400
      };
      var op=$.extend(defaults,options);
      var $t=$(this);
      var $color=$('[data-display]');
      var len=$color.length;
      var set=function(){
        var st=GN.st();
        var wh=$(window).height();
        var pos=(is_sp())?op.pos.sp:op.pos.pc;
        var h=$t.innerHeight();
        var total=st+(wh-(pos+h));
        var total2=st+pos;
        var set_color='is-hide';
        $t.removeClass(function(index,className){
          return (className.match(/\bis-\S+/g)||[]).join(' ');
        });

        if($t.is(':hidden')) $t.stop().fadeIn(op.speed);
        for(var i=0;i<len;i++){
          var $t_color=$color.eq(i);
          var color=$t_color.data('display');
          var color_top=$t_color.offset().top;
          var color_h=$t_color.innerHeight();
          if(total>color_top&&total<(color_top+color_h)&&total2>color_top&&total2<(color_top+color_h)){
            set_color='is-'+color;
            break;
          };
        };
        $t.addClass(set_color);
      };
      $(window).on({
        'load scroll':function(){
          set();
        }
      });
    }
  })

  if($('.section__btn-fixed').length) $('.section__btn-fixed').fixedBtn();
}

//event filter
function eventFilter() {

  var items = $('.event-content__item');

  $('.hastag__list').on('click', '.hastag__list--item', function() {

    var value = $(this).data('filter');

    if(value == 'all') {
      items.show();
    } else {
      var selected = items.filter(function() {
        return $(this).data('tag').indexOf(value) != -1;
      }).show()
      items.not(selected).hide();
    }

    $(this).addClass('is-active').siblings().removeClass('is-active')
    countItemHidden()
  })

  $('.tabs__btn--item').click(function() {
    countItemHidden()
  })

  function countItemHidden() {
    var itemLength = $(".tabs__main--item.active .event-content__item").length;
    var itemHiddenLength = itemLength - $('.tabs__main--item.active .event-content__item:visible').length;
    if(itemLength === itemHiddenLength) {
      $('.event-content__item-hidden').text('該当イベントがありません。')
    } else {
      $('.event-content__item-hidden').text('')
    }
  }
}

// matchHeight Event
function matchHeightEvent() {
  if ($('.info__txt .location').length > 0) {
    $('.info__txt .location').matchHeight()
  }
}


// matchHeight company
function matchHeightCompany() {
  if( $(window).width() >= 751 ){
    if ($('.list-anchor a').length > 0) {
      $('.list-anchor a').matchHeight()
    }
  } else {
    if ($('.list-anchor__item').length > 0) {
      $('.list-anchor__item').matchHeight()
    }
  }
}

// mega menu case
function megaMenuCase() {
  // active mega
  $('.case .main .tabs .tabs__btn--item2').removeClass('active');
  $('.case .main .tabs .tabs__btn--item2').click(function() {
    $('.case .main .tabs .tabs__btn--item2').removeClass('active');
    $('.case .main .tabs').addClass('overlay');
    $( this ).addClass( 'active' );
  });

  $('.case .main .list-mega__overlay').click(function() {
    $('.case .main .tabs .tabs__btn--item2').removeClass('active');
    $('.case .main .tabs').removeClass('overlay');
  });

  // math height
  // if ($('.case .section__case-list__item__desc > p').length > 0) {
  //   $('.case .section__case-list__item__desc > p').matchHeight()
  // }
}

// loadmore case
function loadMoreCase() {
  var increment = 9;
  var startFilter = 0;
  var endFilter = increment;
  var $listCase = $('.section__case-list__desc');
  var elementLength = $listCase.find('.section__case-list__item').length;

  if (elementLength > 9) {
      $('.section__case-list__btn').show();
  }
  $('.section__case-list__desc .section__case-list__item').slice(startFilter, endFilter).addClass('show');
  $('.section__case-list__desc .section__case-list__item').not('.show').hide();
  $('.section__case-list__btn .showMore').on('click', function() {
    if (elementLength > endFilter) {
      startFilter += increment;
      endFilter += increment;
      $('.section__case-list__desc .section__case-list__item').slice(startFilter, endFilter).not('.show').addClass('show').fadeIn();
      if (elementLength <= endFilter) {
          $(this).remove();
      }
    }
  });
}

// matchHeight
function matchHeightSolution() {
  if ($('.section__problem--flow-item .before').length > 0) {
    $('.section__problem--flow-item .before').matchHeight()
  }

  if ($('.section__problem--flow-item .after').length > 0) {
    $('.section__problem--flow-item .after').matchHeight()
  }

  if ($('.section__point dl dd').length > 0) {
    $('.section__point dl dd').matchHeight()
  }
}

//solution tabs
function solutionTabsInit() {
  $('.tabs__main--item:first-child').show();
  $('.tabs__btn--item').bind('click', function(e) {
    e.preventDefault();

    var _this = $(this);
    var target = $(_this.find('a').attr('href'));
    _this.siblings().removeClass('active');
    target.siblings().css("display", "none")
      _this.addClass('active');
      target.fadeIn("fast");

  });
  $('.tabs__btn--item:first-child').trigger('click');
}

//recruit slider
function recruitDetails() {
  $('.recruit-slider').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    dots: false,
    arrows: true,
    variableWidth: true,
    responsive: [
      {
        breakpoint: 750,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1,
        }
      }
    ]
  });


  $('.toggle-link').click(function(){
    $(this).parent().find('.toggle-main').slideToggle();
    $(this).parent().toggleClass('active');
  });

  $('.toggle2-link').click(function(){
    $(this).parent().find('.toggle2-main').slideToggle();
    $(this).parent().toggleClass('active');
  });

}

//product search
function productsSearch() {
  var productsArray = [

    { value: 'EOS', data: { category: 'デジタライゼーション', url: '/product/soft-eos/', caturl: '/product/soft-digitalization/'  } },
    { value: 'CervelloX', data: { category: 'デジタライゼーション', url: '/product/soft-cervellox/', caturl: '/product/soft-digitalization/' } },
    { value: 'Three-Nine Capture', data: { category: 'デジタライゼーション', url: '/product/soft-three-nine-capture/', caturl: '/product/soft-digitalization/' } },
    { value: 'XDR-III', data: { category: 'デジタライゼーション', url: '/product/soft-xdr-3/', caturl: '/product/soft-digitalization/' } },
    { value: 'XDR-V', data: { category: 'デジタライゼーション', url: '/product/soft-xdr-v/', caturl: '/product/soft-digitalization/' } },

    { value: 'データエントリーパッケージLUCA', data: { category: 'イメージワークフローソリューション', url: '/product/soft-luca/', caturl: '/product/soft-image-workflow/'} },
    { value: 'Infinity Process Management', data: { category: 'イメージワークフローソリューション', url: '/product/soft-ipm/', caturl: '/product/soft-image-workflow/'} },

    { value: 'Infinity Rule Manager', data: { category: 'ルールマネジメントソリューション', url: '/product/soft-irm/', caturl: '/product/soft-brms/'} },

    { value: 'ImageFocusⅡ', data: { category: 'アーカイブソリューション', url: '/product/soft-imagefocus/', caturl: '/product/soft-archive/'} },

    { value: 'Risecap', data: { category: 'スキャナオプション', url: 'product/soft-risecap/', caturl: '/product/soft-scanner-option/'} },
    { value: 'kcp コネクタ', data: { category: 'スキャナオプション', url: '/product/soft-kcpsoft-kcp/', caturl: '/product/soft-scanner-option/'} },
    { value: '非OCR券システム', data: { category: 'スキャナオプション', url: '/product/soft-ocr-card/', caturl: '/product/soft-scanner-option/'} },
    { value: 'Risereader', data: { category: 'スキャナオプション', url: '/product/soft-risereader/', caturl: '/product/soft-scanner-option/'} },

    { value: 'eFIRST Process', data: { category: 'ソフトウェア（旧製品）', url: '/product/soft-risereader/', caturl: '/product/soft-old-software/'} },
    { value: 'FloWare', data: { category: 'ソフトウェア（旧製品）', url: '/product/soft-risereader/', caturl: '/product/soft-old-software/'} },
    { value: 'XDP-ADV', data: { category: 'ソフトウェア（旧製品）', url: '/product/soft-risereader/', caturl: '/product/soft-old-software/'} },

    { value: '高速バーコードリーダ・ソータ SP3000', data: { category: 'ソータ', url: '/product/hard-sp3000/', caturl: '/product/hard-sota/'} },
    { value: 'HDP-4500CU', data: { category: 'ソータ', url: '/product/hard-hdp-4500/', caturl: '/product/hard-sota/'} },
    { value: '卓上型高速封筒スキャナ・ソータ LSA-E', data: { category: 'ソータ', url: '/product/hard-lsa-e/', caturl: '/product/hard-sota/'} },
    { value: '手形・小切手用スキャナ・ソータ LSI', data: { category: 'ソータ', url: '/product/hard-lsi/', caturl: '/product/hard-sota/'} },

    { value: 'スキャナ', data: { category: 'スキャナ', url: '/product/hard-imagevalue-20/', caturl: '/product/hard-imagevalue-20/'} },
    { value: 'ImageValue20P Series', data: { category: 'スキャナ', url: '/product/hard-imagevalue-20/', caturl: '/product/hard-scanner/ '} },
    { value: 'FalconV', data: { category: 'スキャナ', url: '/product/hard-falconv/', caturl: '/product/hard-scanner/ '} },
    { value: 'FalconV RED', data: { category: 'スキャナ', url: '/product/hard-falconv-red/', caturl: '/product/hard-scanner/ '} },
    { value: 'Falcon Transportable', data: { category: 'スキャナ', url: '/product/hard-falcon-transportable/', caturl: '/product/hard-scanner/ '} },

    { value: '封入封かん機(インサーターDS-40i)', data: { category: '封入封かん機', url: '/product/hard-inserter40i/', caturl: '/product/hard-inserter/'} },
    { value: '封入封かん機(インサーターDS-64i)', data: { category: '封入封かん機', url: '/product/hard-inserter64i/', caturl: '/product/hard-inserter/'} },
    { value: '封入封かん機(インサーターDS-75i)', data: { category: '封入封かん機', url: '/product/hard-inserter75i/', caturl: '/product/hard-inserter/'} },
    { value: '封入封かん機(インサーターDS-85i)', data: { category: '封入封かん機', url: '/product/hard-inserter85i/', caturl: '/product/hard-inserter/'} },
    { value: '封入封かん機(インサーターDS-95i)', data: { category: '封入封かん機', url: '/product/hard-inserter95i/', caturl: '/product/hard-inserter/'} },
    { value: '封入封かん機(インサーターDS-200i)', data: { category: '封入封かん機', url: '/product/hard-inserter200i/', caturl: '/product/hard-inserter/'} },

    { value: '開封機（レターオープナーIM-16）', data: { category: '開封機', url: '/product/hard-letteropener-im16/', caturl: '/product/hard-letter-opener/'} },
    { value: '開封機（レターオープナーIM-19・19L）', data: { category: '開封機', url: '/product/hard-letteropener-im19/', caturl: '/product/hard-letter-opener/'} },
    { value: '開封機（レターオープナーIM-30)', data: { category: '開封機', url: '/product/hard-letteropener-im30/', caturl: '/product/hard-letter-opener/'} },

    { value: '郵便料金計器（IS-280）', data: { category: '郵便料金計器', url: '/product/hard-postagemeter280/', caturl: '/product/hard-postage-meter/'} },
    { value: '郵便料金計器（IS-350）', data: { category: '郵便料金計器', url: '/product/hard-postagemeter340/', caturl: '/product/hard-postage-meter/'} },
    { value: '郵便料金計器（IS-420）', data: { category: '郵便料金計器', url: '/product/hard-postagemeter420/', caturl: '/product/hard-postage-meter/'} },
    { value: '郵便料金計器（IS-440）', data: { category: '郵便料金計器', url: '/product/hard-postagemeter440/', caturl: '/product/hard-postage-meter/'} },
    { value: '郵便料金計器（IS-480）', data: { category: '郵便料金計器', url: '/product/hard-postagemeter480/', caturl: '/product/hard-postage-meter/'} },

    { value: '本人確認装置 パスポートリーダー', data: { category: '真がん判定装置', url: '/product/hard-exc-2700/', caturl: '/product/hard-judgment/'} },
    { value: 'パスポートリーダー', data: { category: '真がん判定装置', url: '/product/hard-pass-reader/', caturl: '/product/hard-judgment/'} },

    { value: 'PGIシリーズ', data: { category: 'ペーパージョガー', url: '/product/hard-pgi-series/', caturl: '/product/hard-paperjogger/'} },

    { value: 'ImageValue', data: { category: 'ハードウェア（旧製品）', url: '/product/hard-imagevalue/', caturl: '/product/hard-old-hardware/'} },
    { value: 'ImageSpirit', data: { category: 'ハードウェア（旧製品）', url: '/product/hard-imagespirit/', caturl: '/product/hard-old-hardware/'} },
    { value: 'Eシリーズ', data: { category: 'ハードウェア（旧製品）', url: '/product/hard-e-series/', caturl: '/product/hard-old-hardware/'} },
    { value: 'HDP-3000CU シリーズ', data: { category: 'ハードウェア（旧製品）', url: '/product/hard-hdp-3000/', caturl: '/product/hard-old-hardware/'} },
    { value: 'SP300', data: { category: 'ハードウェア（旧製品）', url: '/product/hard-sp300/', caturl: '/product/hard-old-hardware/'} },
  ];;


  $('#product-search').autocomplete({
      lookup: productsArray,
      groupBy: 'category',
      showoSuggestionNotice: true,
      noSuggestionNotice: 'Sorry, no matching results',
      formatGroup: function(suggestion, category) {
        return '<div class="autocomplete-group"><a href="'+ suggestion.data.caturl +'">'+ category +'</a></div>'
      },
      onSelect: function (suggestion) {
        window.location.href = suggestion.data.url;
      },
  });
}

//product details
function productDetails() {
  //lightbox
  lightbox.option({
    'disableScrolling': true,
  })

  //double scroll table
  $(".table-scrollbar-wrapper1").scroll(function(){
    $(".table-scrollbar-wrapper2").scrollLeft($(".table-scrollbar-wrapper1").scrollLeft());
  });
  $(".table-scrollbar-wrapper2").scroll(function(){
    $(".table-scrollbar-wrapper1").scrollLeft($(".table-scrollbar-wrapper2").scrollLeft());
  });

  //tabs
  if($(".section__tabs .tabs__btn li").length === 1) {
    $(".tabs__btn").addClass('disable-click')
  }
}

// footer link position
function opsitionProductFooter() {
  var headerHeight = $('.header').height();
  $(window).on('load', function(){
    var target = $(window.location.hash);
    if (target.length) {
      var positionTarget = target.offset().top - headerHeight;
      $("html, body").animate({
        scrollTop: positionTarget,
      }, 500
    );
    }
  });
}
