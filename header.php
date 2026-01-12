<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>
        kona｜甘さより、食べごたえ。
    </title>
    <meta name="description" content="kona｜甘さより、食べごたえ。。" />

    <!-- OGP -->
    <meta property="og:site_name" content="murotasayaka|Coaching" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="kona｜甘さより、食べごたえ。" />
    <meta property="og:description" content="kona｜甘さより、食べごたえ。" />
    <meta property="og:url" content="https://pronavi.navigator-of-engineering.com/" />
    <meta property="og:image" content="https://pronavi.navigator-of-engineering.com/img/ogp.png" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:locale" content="ja_JP" />

    <!-- X(Twitter)カード -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="kona｜甘さより、食べごたえ。" />
    <meta name="twitter:description" content="kona｜甘さより、食べごたえ。" />
    <meta name="twitter:image" content="https://pronavi.navigator-of-engineering.com/img/ogp.png" />

    <!-- Canonical URL -->
    <link rel="canonical" href="https://pronavi.navigator-of-engineering.com/" />

    <!-- Favicon & App Icon -->
    <link rel="icon" type="image/png" sizes="32x32"
        href="https://pronavi.navigator-of-engineering.com/img/favicon.png" />
    <link rel="apple-touch-icon" sizes="180x180"
        href="https://pronavi.navigator-of-engineering.com/img/apple-touch-icon.png" />

    <!-- 構造化データ（Organization） -->
    <script type="application/ld+json">
      {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "murotasayaka",
        "url": "https://pronavi.navigator-of-engineering.com/",
        "description": "kona｜甘さより、食べごたえ。",
        "email": "noe.co.0126@gmail.com",
        "address": {
          "@type": "PostalAddress",
          "addressRegion": "愛知県",
          "addressLocality": "名古屋市中区",
          "streetAddress": "丸の内3丁目15-22 丸の内Usビル801号室",
          "postalCode": "467-0002",
          "addressCountry": "JP"
        },
        "contactPoint": {
          "@type": "ContactPoint",
          "contactType": "customer support",
          "email": "noe.co.0126@gmail.com",
          "availableLanguage": ["Japanese"]
        }
      }
    </script>

    <?php wp_head(); ?>
</head>

<body>

    <!-- <div id="loading">
        <video src="<?php echo esc_url(get_template_directory_uri() . '/img/loading.mp4'); ?>" autoplay muted playsinline></video>
    </div> -->

    <header class="header" id="header">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url()); ?>">
                <h1><img src="<?php echo esc_url(get_template_directory_uri() . '/img/logo.png'); ?>" alt="ロゴ"></h1>
            </a>
            <div class="hamburger_toggle">
                <span></span>
                <span></span>
            </div>
        </div>

        <div class="menu-bg"></div>
        <nav class="hamburger-menu">
            <a href="<?php echo esc_url(home_url()); ?>">
                <h1><img src="<?php echo esc_url(get_template_directory_uri() . '/img/logo-white.png'); ?>" alt="ロゴ">
                </h1>
            </a>
            <ul class="navi">
                <li><a href="<?php echo esc_url(home_url('/concept/')); ?>">CONCEPT</a></li>
                <li><a href="<?php echo esc_url(home_url('/product/')); ?>">PRODUCT</a></li>
                <li><a href="<?php echo esc_url(home_url('/onlineshop/')); ?>">ONLINE SHOP</a></li>
                <li><a href="<?php echo esc_url(home_url()); ?>">NEWS</a></li>
            </ul>

            <ul class="link">
                <a href=""><img src="<?php echo esc_url(get_template_directory_uri() . '/img/instagram.png'); ?>"
                        alt=""></a>
                <a href=""><img src="<?php echo esc_url(get_template_directory_uri() . '/img/facebook.png'); ?>"
                        alt=""></a>
            </ul>
        </nav>

    </header>