<?php $path="./"; ?>
<?php include 'common/function.php'; ?>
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
  <link rel="stylesheet" href="css/slick.css">
  <link rel="stylesheet" href="css/style.css">

  <?php include 'common/meta_header.php'; ?>
</head>

<body>

  <?php include 'common/meta_body.php'; ?>

  <div id="wrapper">

    <?php include 'common/header.php'; ?>

    <article>

      <section class="top-mainvisual">
        <ul class="top-mainvisual__slider">
          <li><img src="img/index/img_slider_01.png" alt=""></li>
          <li><img src="img/index/img_slider_02.png" alt=""></li>
          <li><img src="img/index/img_slider_03.png" alt=""></li>
        </ul>
      </section>
      <!-- .top-mainvisual -->

      <div class="logo-alpha is-sp">
        <div class="inner">
          <picture class="logo-alpha-img">
            <img src="img/logo_alpha.png" alt="運営会社 ALPHA">
          </picture>
        </div>
      </div>

      <div class="link-list-sp is-sp">
        <div class="item">
          <a href="#">家庭用<br>エアコン<span class="txt01">クリーニング</span></a>  
        </div>
        <div class="item">
          <a href="#">業務用<br>エアコン<span class="txt01">クリーニング</span></a>
        </div>
        <div class="item">
          <a href="#"><span class="txt02">エアコン修理<br>メンテナンス</span></a>
        </div>
      </div>

      <section class="top-contact">
        <div class="inner">
          <div class="top-contact__top">
            <div class="top-contact__text">
              <h3 class="ttl">お電話でのご予約・お問い合わせ</h3>
              <p class="tel">Tel <span>0223-22-0912</span></p>
              <p class="time">電話受付 9:00〜18:00（土日・祝を除く）</p>
            </div>
            <div class="top-contact__btn">
              <a href="#"><img src="img/btn_email_01.png" alt="メール予約・お問い合わせ"></a>
            </div>
          </div>
          <p class="top-contact__box">新型コロナウイルスに対する当店の<br class="is-sp">取り組み</p>
        </div>
      </section>
      <!-- .top-contact -->

      <section class="link-list is-pc">
        <div class="link-list__inner">
          <div class="link-list__item">
            <div class="link-list__left"><img src="img/logo_link_list.svg" alt="SENDAI AIRCON RANGER"></div>
            <div class="link-list__right">
              <h3 class="link-list__ttl">家庭用エアコン<br>クリーニング</h3>
              <a href="#" class="link-list__btn">詳しくはこちら</a>
            </div>
          </div>
          <div class="link-list__item">
            <div class="link-list__left"><img src="img/logo_link_list.svg" alt="SENDAI AIRCON RANGER"></div>
            <div class="link-list__right">
              <h3 class="link-list__ttl">業務用エアコン<br>クリーニング</h3>
              <a href="#" class="link-list__btn">詳しくはこちら</a>
            </div>
          </div>
          <div class="link-list__item">
            <div class="link-list__left"><img src="img/logo_link_list.svg" alt="SENDAI AIRCON RANGER"></div>
            <div class="link-list__right">
              <h3 class="link-list__ttl">エアコン修理<br>メンテナンス</h3>
              <a href="#" class="link-list__btn">詳しくはこちら</a>
            </div>
          </div>
        </div>
      </section>
      <!-- .list-link -->

      <section class="top-clean">
        <div class="inner">
          <div class="top-clean__heading">
            <h2 class="top-clean__ttl">家庭用エアコン<br class="is-sp">クリーニング</h2>
            <p class="top-clean__copy">エアコンの汚れがひどくても徹底的に洗浄！追加料金なし！<br>他店でキレイにならなかった方もご相談ください。</p>
          </div>
          <div class="top-clean__list">
            <div class="top-clean__item">
              <h3 class="item-ttl">家庭用<br>一般エアコンクリーニング</h3>
              <picture class="item-img">
                <img src="img/index/img_clean_01.png" alt="">
              </picture>
              <div class="item-content">
                <p class="item-txt01">出張費・交通費込み／追加料金なし</p>
                <p class="item-price"><span class="item-price-num price-scale">9,000</span><span class="item-price-yen">円<span class="item-price-tax">（税抜）</span></span></p>
                <a href="/price/normal.php" class="item-btn btn">詳しくはこちら</a>
                <p class="item-text">当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。エアコンの汚れがひどくても追加料金は発生しません。</p>
              </div>
            </div>
            <div class="top-clean__item">
              <h3 class="item-ttl">お掃除機能付き<br>エアコンクリーニング</h3>
              <picture class="item-img">
                <img src="img/index/img_clean_02.png" alt="">
              </picture>
              <div class="item-content">
                <p class="item-txt01">出張費・交通費込み</p>
                <p class="item-price"><span class="item-price-num">18,000</span><span class="item-price-yen">円〜<span class="item-price-tax">（税抜）</span></span></p>
                <a href="/price/robot.php" class="item-btn btn">詳しくはこちら</a>
                <p class="item-text">お掃除機能付きエアコンのクリーニングは全機種対応！他店で分解できない・洗浄できないと言われたエアコンクリーニングもおまかせください。</p>
              </div>
            </div>
          </div>
          <!-- .top-clean__list -->

          <div class="top-clean__box">
            <h3 class="box-ttl">クチコミランキング全国1位を獲得した<br>「極上エアコンクリーニング」をお試しください。</h3>
            <div class="box-list">
              <div class="box-list__item">
                <picture class="item-img">
                  <img src="img/index/img_clean_box_01.png" alt="">
                </picture>
                <p class="item-text">エアコンクリーニング比較サイト<br>「くらしのマーケット」<span>評価4.93／5で全国1位獲得</span></p>
              </div>
              <div class="box-list__item">
                <picture class="item-img">
                  <img src="img/index/img_clean_box_02.png" alt="">
                </picture>
                <p class="item-text">「宮城県の主婦が選んだハウスクリーニング会社 クチコミ総合ランキング」<span>総合1位を獲得</span></p>
              </div>
              <div class="box-list__item">
                <picture class="item-img">
                  <img src="img/index/img_clean_box_03.jpg" alt="">
                </picture>
              </div>
            </div>
            <p class="box-text">（※  文章はダミーです）確かなプロの技術を安心価格でご提供します！当社アルファクリーンシステムの一番のこだわりは「お子さんやお年寄りにも優しいクリーニング」をご提供することです。当社アルファクリーンシステムの一番のこだわりは「お子さんやお年寄りにも優しいクリーニング」をご提供することです。当社アルファクリーンシステムの一番のこだわりは「お子さんやお年寄りにも優しいクリーニング」をご提供することです。</p>
            <div class="u-align-c">
              <a href="#" class="box-btn btn">ちなみに…</a>
            </div>
          </div>
          <!-- .top-clean__box -->
        </div>
      </section>
      <!-- .top-clean -->

      <section class="top-service">
        <div class="inner">
          <div class="top-service__list">
            <div class="top-service__item">
              <div class="top-service__heading">
                <h2 class="top-service__ttl">業務用エアコンクリーニング</h2>
                <p class="top-service__copy">ワンランク上の<br class="is-sp">業務用エアコンクリーニング！<br>しっかり時間をかけ、<br class="is-sp">丁寧にクリーニングします。</p>
              </div>
              <div class="top-service__box">
                <h3 class="box-ttl01">業務用エアコンクリーニング<br>エアコンメンテナンス</h3>
                <picture class="box-img">
                  <img src="img/index/img_service_01.jpg" alt="">
                </picture>
                <div class="box-content">
                  <h3 class="box-ttl02">業務用エアコン洗浄<br>お見積り歓迎！</h3>
                  <div class="u-align-c">
                    <a href="/price/business.php" class="box-btn btn">詳しくはこちら</a>
                  </div>
                  <p class="box-txt">（※ 文章はダミーです）当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。</p>
                </div>
              </div>
            </div>
            <!-- .top-service__item -->
            <div class="top-service__item">
              <div class="top-service__heading">
                <h2 class="top-service__ttl">エアコン修理・メンテナンス</h2>
                <p class="top-service__copy">仙台エアコンレンジャーの<br class="is-sp">強みは「洗浄力」と「対応力」<br>しっかり時間をかけて<br class="is-sp">丁寧にクリーニングします。</p>
              </div>
              <div class="top-service__box">
                <h3 class="box-ttl01">エアコントラブル対応<br>各種メンテナンス</h3>
                <picture class="box-img">
                  <img src="img/index/img_service_02.jpg" alt="">
                </picture>
                <div class="box-content">
                  <h3 class="box-ttl02">水漏れ、においなど…<br>エアコントラブル<br class="is-sp">を解決！</h3>
                  <div class="u-align-c">
                    <a href="/price/maintenance.php" class="box-btn btn">詳しくはこちら</a>
                  </div>
                  <p class="box-txt">（※ 文章はダミーです）当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。</p>
                </div>
              </div>
            </div>
            <!-- .top-service__item -->
          </div>
          <!-- .top-service__list -->
        </div>
      </section>
      <!-- .top-service -->

      <section class="top-news">
        <div class="inner">
          <div class="top-news__list">
            <div class="top-news__item top-news__item--campaign">
              <h3 class="top-news__ttl">NEWS&amp;CAMPAIGN!</h3>
              <p class="top-news__copy">ニュース＆キャンペーン</p>
              <ul>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">【コロナ対策応援企画】エアコンリフレッシュキャンペーン第2弾</a>
                </li>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">【コロナ対策応援企画】エアコンリフレッシュキャンペーン第2弾</a>
                </li>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">【コロナ対策応援企画】エアコンリフレッシュキャンペーン第2弾</a>
                </li>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">【コロナ対策応援企画】エアコンリフレッシュキャンペーン第2弾</a>
                </li>
              </ul>
              <div class="u-align-c">
                <a href="#" class="top-news__btn btn">一覧をみる</a>
              </div>
            </div>
            <!-- .top-news__item -->

            <div class="top-news__item top-news__item--report">
              <h3 class="top-news__ttl">REPORT!</h3>
              <p class="top-news__copy">エアコンクリーニングレポート</p>
              <ul>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">他社から分解不能と断られたエアコンの洗浄</a>
                </li>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">他社から分解不能と断られたエアコンの洗浄</a>
                </li>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">他社から分解不能と断られたエアコンの洗浄</a>
                </li>
                <li>
                  <p class="date">2020年00月00日 更新</p>
                  <a href="#" class="link">他社から分解不能と断られたエアコンの洗浄</a>
                </li>
              </ul>
              <div class="u-align-c">
                <a href="#" class="top-news__btn btn">一覧をみる</a>
              </div>
            </div>
            <!-- .top-news__item -->
          </div>
          <!-- .top-news__list -->

          <div class="top-news__connect">
            <div class="item">
              <a href="#">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_01.png" alt="AlPHA CLEAN SYSTEM">
                </picture>
                <p class="item-txt">仙台エアコンレンジャーの運営アルファクリーンシステムの公式HPです。</p>
              </a>
            </div>
            <div class="item">
              <a href="#">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_02.png" alt="FACEBOOK">
                </picture>
                <p class="item-txt">（※ ダミー）Facebookページでもエアコンクリーニング実績・事例を公開中！</p>
              </a>
            </div>
            <div class="item">
              <a href="#">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_03.png" alt="YOUTUBE">
                </picture>
                <p class="item-txt">（※ ダミー）YouTubeでもエアコンクリーニング実績・事例を公開中！</p>
              </a>
            </div>
            <div class="item">
              <a href="#">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_04.png" alt="Amebaブログ">
                </picture>
                <p class="item-txt">（※ ダミー）アメーバブログでもエアコンクリーニング実績・事例を公開中！</p>
              </a>
            </div>
          </div>
          <!-- .top-news__connect -->
        </div>
      </section>
      <!-- .top-news -->

      <section class="top-area">
        <div class="inner">
          <div class="top-area__heading">
            <h2 class="top-area__ttl">エアコンクリーニング<br>対応エリア</h2>
            <p class="top-area__copy">その他の地域の方もご相談ください！</p>
          </div>
          <ul class="top-area__list">
            <li>仙台市青葉区</li>
            <li>仙台市泉区</li>
            <li>仙台市宮城野区</li>
            <li>仙台市若林区</li>
            <li>仙台市若林区</li>
            <li>富谷市</li>
            <li>多賀城市</li>
            <li>利府町</li>
            <li>塩釜市</li>
            <li>名取市</li>
            <li>岩沼市</li>
            <li>亘理町</li>
            <li>蔵王町</li>
            <li>大河原市</li>
            <li>柴田町</li>
            <li>白石市</li>
          </ul>
        </div>
      </section>
      <!-- .top-area -->

      <section class="top-inquiry">
        <div class="inner">
          <div class="top-inquiry__content">
            <h2 class="top-inquiry__ttl">エアコンクリーニングの<br class="is-sp">ご予約・お問い合わせ</h2>
            <p class="top-inquiry__copy">ご予約はお電話またはWEB<br class="is-sp">予約をご利用ください！<br>お急ぎの方はお電話がおすすめです。</p>
            <p class="top-inquiry__tel">Tel<span class="number">0223-22-0912</span></p>
            <p class="top-inquiry__time">電話受付 9:00〜18:00（土日・祝を除く）</p>
            <a href="#" class="top-inquiry__btn"><img src="img/btn_email_02.png" alt="メール予約・お問い合わせ"></a>
          </div>
        </div>
      </section>
      <!-- .top-inquiry -->

      <section class="top-offer">
        <div class="inner">
          <div class="top-offer__heading">
            <h2 class="top-offer__ttl">私たちがご提供するのは<br><span>ワンランク上のエアコンクリーニング</span>です。</h2>
            <p class="top-offer__copy">違いがあるから選ばれています。<br>他店のエアコンクリーニングで納得できなかった方もご相談ください。</p>
          </div>
          <div class="top-offer__list">
            <div class="top-offer__item">
              <p class="item-number">01</p>
              <h3 class="item-ttl">他社ではマネできない<br>独自の高い洗浄力</h3>
              <picture class="item-img">
                <img src="img/index/img_offer_01.jpg" alt="">
              </picture>
              <p class="item-txt">（※文章はダミーです）当社｢アルファクリーンシステム｣はエアコンクリーニングはもちろん、ハウスクリーニングやフロアクリーニングなど「建築物のクリーニングなら何でもお任せ！」の総合クリーニング会社です。宮城県岩沼市に本社を置き、企業としての規模は決して大きくありませんが、大手チェーン店にはない丁寧なサービス、便利屋さんではできない洗浄力で多くのお客様からご好評をいただいています。</p>
            </div>
            <!-- .top-offer__item -->
            <div class="top-offer__item">
              <p class="item-number">02</p>
              <h3 class="item-ttl">子どもや高齢者にも<br>優しいクリーニング</h3>
              <picture class="item-img">
                <img src="img/index/img_offer_02.jpg" alt="">
              </picture>
              <p class="item-txt">（※文章はダミーです）当社｢アルファクリーンシステム｣はエアコンクリーニングはもちろん、ハウスクリーニングやフロアクリーニングなど「建築物のクリーニングなら何でもお任せ！」の総合クリーニング会社です。宮城県岩沼市に本社を置き、企業としての規模は決して大きくありませんが、大手チェーン店にはない丁寧なサービス、便利屋さんではできない洗浄力で多くのお客様からご好評をいただいています。</p>
            </div>
            <!-- .top-offer__item -->
            <div class="top-offer__item">
              <p class="item-number">03</p>
              <h3 class="item-ttl">清潔感のある服装と<br>爽やかな対応</h3>
              <picture class="item-img">
                <img src="img/index/img_offer_03.jpg" alt="">
              </picture>
              <p class="item-txt">（※文章はダミーです）当社｢アルファクリーンシステム｣はエアコンクリーニングはもちろん、ハウスクリーニングやフロアクリーニングなど「建築物のクリーニングなら何でもお任せ！」の総合クリーニング会社です。宮城県岩沼市に本社を置き、企業としての規模は決して大きくありませんが、大手チェーン店にはない丁寧なサービス、便利屋さんではできない洗浄力で多くのお客様からご好評をいただいています。</p>
            </div>
            <!-- .top-offer__item -->
          </div>
          <!-- .top-offer__list -->
          <div class="u-align-c">
            <a href="#" class="top-offer__btn btn">洗浄力のヒミツ</a>
          </div>
        </div>
      </section>
      <!-- .top-offer -->

    </article>
    <!-- article -->

    <?php include 'common/footer.php'; ?>
  </div>
  <!-- wrapper -->
  <?php include 'common/meta_footer.php'; ?>
</body>
</html>
