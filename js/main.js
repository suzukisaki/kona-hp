$(function () {


  $(window).on('load', function () {
    setTimeout(function () {
      $('#loading').fadeOut(300); // フェードアウトで自然に消す
      $('#content').fadeIn(300);
    }, 2300);
  });

  // ------------------------------------
  // header ハンバーガー
  // ------------------------------------
  const header = document.querySelector("header");
  const toggle = document.querySelector(".hamburger_toggle");
  const mask = document.querySelector(".menu-bg");
  const hamburgerMenu = document.querySelector(".hamburger-menu");

  // ハンバーガークリック
  toggle.addEventListener("click", () => {
    header.classList.toggle("active");
    document.body.classList.toggle("no-scroll");
  });

  // 黒い背景(mask)クリック → 閉じる
  mask.addEventListener("click", () => {
    header.classList.remove("active");
    document.body.classList.toggle("no-scroll");
  });

  // 白背景（メニュー外側）クリック → 閉じる
  hamburgerMenu.addEventListener("click", () => {
    header.classList.remove("active");
    document.body.classList.toggle("no-scroll");
  });


  // ------------------------------------
  // FAQ アコーディオン
  // ------------------------------------
  // $('.js-faq-toggle').on('click', function () {
  //   const $item = $(this).closest('.faq-item');

  //   $('.faq-item').not($item).removeClass('is-open')
  //     .find('.faq-a').slideUp(200);

  //   $item.toggleClass('is-open');
  //   $item.find('.faq-a').stop().slideToggle(200);
  // });

  // -----------------------------------------------
  // fadein
  // -----------------------------------------------
  function fadeInOnScroll() {
    $(".scale, .filter, .fadein, .fadein-later, .fadein-right, .fadein-left").each(function () {
      const elemTop = $(this).offset().top;
      const scroll = $(window).scrollTop();
      const windowHeight = $(window).height();

      if (scroll > elemTop - windowHeight + 100) {
        $(this).addClass("active");
      }
    });
  }

  // 最初の実行
  fadeInOnScroll();
  // スクロールごとに実行
  $(window).on("scroll", function () {
    fadeInOnScroll();
  });

  // ------------------------------------
  // スクロールでヘッダーの背景色が変わる方法
  // ------------------------------------
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 600) {
      $('#header').addClass('is-scrolled');
    } else {
      $('#header').removeClass('is-scrolled');
    }
  });

  // ------------------------------------
  // スクロールとズレて要素がスクロール
  // ------------------------------------
  // first-vの背景画像のパララックス
  var target1 = $("#parallax-01");
  var targetPosOT1 = target1.offset().top;
  var targetFactor = 0.3;
  var windowH = $(window).height();
  var scrollYStart1 = targetPosOT1 - windowH;

  $(window).on('scroll', function () {
    var scrollY = $(this).scrollTop();
    if (scrollY > scrollYStart1) {
      target1.css('background-position-y', (scrollY - targetPosOT1) * targetFactor + 'px');
    }
  }); 


});
