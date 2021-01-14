<?php $path="../"; ?>
<?php include '../common/function.php'; ?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="format-detection" content="telephone=no">
  <title><?php echo $title ?></title>
  <meta name="description" content="<?php echo $description ?>">
  <meta property="og:title" content="<?php echo $title ?>">
  <meta property="og:image" content="">
  <meta property="og:description" content="<?php echo $description ?>">
  <meta property="og:url" content="/">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:description" content="<?php echo $description ?>">
  <meta name="twitter:image" content="">
  <link rel="shortcut icon" href="" type="image/x-icon">
  <link rel="apple-touch-icon" sizes="180x180" href="">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">

  <?php include '../common/meta_header.php'; ?>
</head>

<body>

  <?php include '../common/meta_body.php'; ?>

  <div id="wrapper">

    <?php include '../common/header.php'; ?>

    <article>

      <section class="page-mainvisual">
        <div class="inner">
          <h2 class="page-mainvisual__ttl">メニュー・料金</h2>
        </div>
      </section>
      <!-- .page-mainvisual -->

      <div class="page-breadcrumb">
        <div class="inner">
          <ul class="c-breadcrumb">
            <li class="c-breadcrumb__item"><a href="../">HOME</a></li>
            <li class="c-breadcrumb__item">メニュー・料金</li>
          </ul>
        </div>
      </div>
      <!-- .page-breadcrumb -->

      <section class="page-content pb-35">
        <div class="inner">

          <div class="page-heading">
            <h3 class="page-heading__ttl"><span class="c-text--red">ワンランク上の極上エアコン洗浄を</span><br>安心価格でご提供！</h3>
            <p class="page-heading__copy">エアコンの汚れがひどくても徹底的に洗浄！追加料金なし！<br>他店でキレイにならなかった方もご相談ください。</p>
          </div>
          <!-- .page-heading -->

          <div class="price-list">
            <div class="top-clean__item">
              <a href="normal.php" class="link">
                <h3 class="item-ttl">家庭用<br>ノーマルエアコンク<br class="is-sp">リーニング</h3>
                <picture class="item-img">
                  <img src="../img/index/img_clean_01.png" alt="">
                </picture>
              </a>
              <p class="item-txt01 is-sp">出張費・交通費込み／追加料金なし</p>
              <div class="item-content">
                <p class="item-txt01 is-pc">出張費・交通費込み／追加料金なし</p>
                <p class="item-price"><span class="item-price-num price-scale">9,000</span><span class="item-price-yen">円<span class="item-price-tax">（税抜）</span></span></p>
                <a href="normal.php" class="item-btn btn">詳しくはこちら</a>
                <p class="item-text">当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。エアコンの汚れがひどくても追加料金は発生しません。</p>
              </div>
            </div>

            <div class="top-clean__item">
              <a href="robot.php" class="link">
                <h3 class="item-ttl">お掃除機能付き<br>エアコンクリーニング</h3>
                <picture class="item-img">
                  <img src="../img/price/img_price_01.jpg" alt="">
                </picture>
              </a>
              <p class="item-txt01 is-sp">出張費・交通費込み</p>
              <div class="item-content">
                <p class="item-txt01 is-pc">出張費・交通費込み</p>
                <p class="item-price"><span class="item-price-num">18,000</span><span class="item-price-yen">円〜<span class="item-price-tax">（税抜）</span></span></p>
                <a href="robot.php" class="item-btn btn">詳しくはこちら</a>
                <p class="item-text">お掃除機能付きエアコンのクリーニングは全機種対応！他店で分解できない・洗浄できないと言われたエアコンクリーニングもおまかせください。</p>
              </div>
            </div>

            <div class="top-service__item">
              <div class="top-service__box">
                <a href="business.php" class="link">
                  <h3 class="box-ttl01">業務用エアコンク<br class="is-sp">リーニング<br>エアコンメンテナンス</h3>
                  <picture class="box-img">
                    <img src="../img/index/img_service_01.jpg" alt="">
                  </picture>
                </a>
                <div class="box-content">
                  <h3 class="box-ttl02">業務用エアコン洗浄<br>お見積り歓迎！</h3>
                  <div class="u-align-c">
                    <a href="business.php" class="box-btn btn">詳しくはこちら</a>
                  </div>
                  <p class="box-txt">（※ 文章はダミーです）当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。</p>
                </div>
              </div>
            </div>

            <div class="top-service__item">
              <div class="top-service__box">
                <a href="maintenance.php" class="link">
                  <h3 class="box-ttl01">エアコントラブル対応<br>各種メンテナンス</h3>
                  <picture class="box-img">
                    <img src="../img/price/img_price_02.jpg" alt="">
                  </picture>
                </a>
                <div class="box-content">
                  <h3 class="box-ttl02">水漏れ、<br class="is-sp">においなど…<br>エアコントラブル<br class="is-sp">110番！</h3>
                  <div class="u-align-c">
                    <a href="maintenance.php" class="box-btn btn">詳しくはこちら</a>
                  </div>
                  <p class="box-txt">（※ 文章はダミーです）当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。</p>
                </div>
              </div>
            </div>
          </div>
          <!-- .price-list -->

        </div>

      </section>
      <!-- .page-content -->

    </article>
    <!-- article -->

    <div class="page-scroll-top"><a href="#" class="js-scrollUp"><img src="../img/icon_arrow_04.svg" alt=""></a></div>

    <?php include '../common/footer.php'; ?>
  </div>
  <!-- wrapper -->
  <?php include '../common/meta_footer.php'; ?>
</body>
</html>
