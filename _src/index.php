<?php $path="./";  ?>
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
          <li><a href="price/index.php"><img src="img/index/img_slider_01.png" alt="家庭用エアコンクリーニング（ノーマルエアコン、お掃除機能付きエアコン）"></a></li>
          <li><a href="price/business.php"><img src="img/index/img_slider_02.png" alt="業務用エアコンクリーニング"></a>
          </li>
          <li><a href="price/maintenance.php"><img src="img/index/img_slider_03.png" alt="エアコン修理・メンテナンス"></a>
          </li>
        </ul>
      </section>
      <!-- .top-mainvisual -->

      <div class="top-btn is-sp">
        <div class="inner">
          <div class="top-btn__list">
            <a href="#" target='_blank' class="btn-line"><img src="img/btn_line.svg" alt="LINE予約"></a>
            <a href="contact/" class="btn-contact"><img src="img/btn_email_01.svg" alt="メール予約・お問い合わせ"></a>
          </div>
        </div>
      </div>

      <section class="top-contact">
        <div class="inner">
          <p class="top-contact__box"><a href="./hygiene/">新型コロナウイルスに対する当店の取り組み</a></p>
        </div>
      </section>
      <!-- .top-contact -->

      <section class="top-price">
        <div class="inner">
          <ul class="top-price__list">
            <li>
              <a href="price/normal.php">
                <img src="img/index/bn_service01.png">
                <p class="top-price__txt is-pc">当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。エアコンの汚れがひどくても追加料金は発生しません。</p>
              </a>
            </li>
            <li>
              <a href="price/business.php">
                <img src="img/index/bn_service02.png">
                <p class="top-price__txt is-pc">業務用エアコン洗浄のプロショップ！企業・店舗様より業務用エアコンクリーニングのご依頼多数！ご予算・作業時間帯・対応時期など柔軟に対応します。</p>
              </a>
            </li>
          </ul>
          <ul class="top-price__box">
            <li>
              <a href="#">
                <div class="item-image">
                  <img src="img/index/bn_service03.png">
                </div>
                <p class="top-price__txt">お掃除機能付きエアコン全機種対応！お掃除ロボットを分解してしっかり洗浄します。</p>
              </a>
            </li>
            <li>
              <a href="#">
                <div class="item-image">
                  <img src="img/index/bn_service04.png">
                </div>
                <p class="top-price__txt">エアコンの修理やメンテナンスもおまかせ！エアコンを買い換える前にご相談ください。</p>
              </a>
            </li>
            <li>
              <a href="#">
                <div class="item-image">
                  <img src="img/index/bn_service05.png">
                </div>
                <p class="top-price__txt">仙台エアコンレンジャー公式LINEからエアコンクリーニングの予約ができます！</p>
              </a>
            </li>
            <li>
              <a href="#">
                <div class="item-image">
                  <img src="img/index/bn_service06.png">
                </div>
                <p class="top-price__txt">ホームページ限定のエアコンクリーニングキャンペーンを実施中！ぜひご覧ください。</p>
              </a>
            </li>
          </ul>
        </div>
      </section>
      <!-- .top--price -->

      <section class="top-news">
        <div class="inner">
          <h2 class="section-ttl">WHAT’S NEW!<span class="section-ttl__sub">最新情報</span></h2>
          <div class="top-news__list">
            <div class="top-news__item top-news__item--campaign">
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
              </ul>
              <div class="u-align-c">
                <a href="#" class="top-news__btn btn">一覧をみる</a>
              </div>
            </div>
            <!-- .top-news__item -->
            <div class="top-news__item top-news__item--report">
              <p class="top-news__copy">エアコンクリーニング洗浄事例</p>
              <?php include 'common/rss.php'; ?>
              <div class="u-align-c">
                <a href="https://ameblo.jp/alpha-clean-system/" class="top-news__btn btn" target="_blank">一覧をみる</a>
              </div>
            </div>
            <!-- .top-news__item -->
          </div>
          <!-- .top-news__list -->
        </div>
      </section>
      <!-- .top-news -->

      <section class="top-sns">
        <div class="inner">
          <div class="top-sns__list">
            <div class="item">
              <a href="https://www.alpha-clean-system.com/" target="_blank">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_01.png" alt="アルファクリーンシステムM">
                </picture>
              </a>
            </div>
            <div class="item">
              <a href="https://www.facebook.com/ALPHACLEANSYSTEM/" target="_blank">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_02.png" alt="アルファクリーンシステムFACEBOOK">
                </picture>
              </a>
            </div>
            <div class="item">
              <a href="https://www.youtube.com/channel/UCxfMl9WvXAFHn1n1zH9ZGqQ" target="_blank">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_03.png" alt="アルファクリーンシステムYOUTUBE">
                </picture>
              </a>
            </div>
            <div class="item">
              <a href="https://ameblo.jp/alpha-clean-system/" target="_blank">
                <picture class="item-img">
                  <img src="img/index/img_news_connect_04.png" alt="アルファクリーンシステムAmebaブログ">
                </picture>
              </a>
            </div>
          </div>
        </div>
      </section>
      <!-- .top-sns -->

      <section class="top-service">
        <div class="top-service__ttl">
          <h2 class="section-ttl">SERVICE!<span class="section-ttl__sub">仙台エアコンレンジャーの強み</span></h2>
        </div>
        <div class="inner">
          <p class="top-service__lead">エアコンクリーニングに違いがあるから選ばれています！他店のエアコンクリーニングで納得できなかった方もご相談ください。</p>
          <ul class="top-service__list">
            <li>
              <a href="#">
                <h3 class="item-ttl">1. エアコン全機種対応！</h3>
                <div class="item-image"><img src="img/index/img_service_01.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">2. 精密パーツを徹底分解！</h3>
                <div class="item-image"><img src="img/index/img_service_02.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">3. ワンランク上の洗浄力！</h3>
                <div class="item-image"><img src="img/index/img_service_03.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">4. 清潔な機材！</h3>
                <div class="item-image"><img src="img/index/img_service_04.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">5. 安全な洗剤＆水！</h3>
                <div class="item-image"><img src="img/index/img_service_05.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">6. 充実したオプション！</h3>
                <div class="item-image"><img src="img/index/img_service_06.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">7. 保険＆アフターケア！</h3>
                <div class="item-image"><img src="img/index/img_service_07.jpg" alt=""></div>
              </a>
            </li>
            <li>
              <a href="#">
                <h3 class="item-ttl">8. 修理・メンテナンスも！</h3>
                <div class="item-image"><img src="img/index/img_service_08.jpg" alt=""></div>
              </a>
            </li>
          </ul>
          <div class="u-align-c"><a href="price/" class="btn">メニュー・価格</a></div>
        </div>
      </section>
      <!-- .top-service -->

      <section class="top-about">
        <div class="inner">
          <h2 class="section-ttl">ABOUT US!<span class="section-ttl__sub">仙台エアコンレンジャーとは？</span></h2>
          <div class="top-about__head"><img src="img/index/img_about.png" alt="エアコンクリーニング クチコミランキング 全国No.1 エアコンクリーニング比較サイト 評価4.93／5で全国第1位獲得"></div>
          <div class="top-about__content">
            <div class="text">
              <h3 class="lead"><span class="c-red">クチコミランキング全国1位</span>を獲得した、<br>分解・高圧洗浄・除菌クリーニングをお試しください！</h3>
              <div class="txt">
                <p>当社アルファクリーンシステムの一番のこだわりは<br>「お子さんやお年寄りにも優しいクリーニング」をご提供することです。<br>
                <strong><span class="c-blue">【１】</span>使用する洗浄機材は、常に「キレイ」で「清潔」であることを徹底しています。<br>
                <span class="c-blue">【２】</span>使用する洗剤はコスト第一ではなく、「安心」で「安全」に使えることを最優先で考えています。<br>
                <span class="c-blue">【３】</span>安心で高い洗浄力を誇る「ナノバブルウォーター」を標準使用しています。<br>
                <span class="c-blue">【４】</span>下請け業者ではないため、適正価格でのサービスをご提供できます。また、最初から最後まで一貫として、責任を持って対応することができます。</strong><br>当社では、小さいお子さんやお年寄りの方が来るお店や施設からのご依頼を数多くいただいています。汚れや臭いを確実に落とすだけでなく人に優しい洗浄クリーニングをご提供するよう、一人ひとりのスタッフが心がけています。</p>
              </div>
            </div>
            <div class="user">
              <div class="user-image"><img src="img/index/img_user.jpg" alt=""></div>
              <div class="user-info">
                <p>仙台エアコンレンジャー<br>代表／RED<br>長沼 明彦</p>
              </div>
            </div>
          </div>
          <div class="top-about__box">
            <div class="item">
              <div class="item-image"><img src="img/index/img_clean_box_01.png" alt=""></div>
              <p class="item-txt">エアコンクリーニング比較サイト<br>「くらしのマーケット」<br><span class="c-red">評価4.93／5で全国1位獲得</span></p>
            </div>
            <div class="item">
              <div class="item-image"><img src="img/index/img_clean_box_02.png" alt=""></div>
              <p class="item-txt">「宮城県の主婦が選んだハウスクリーニング会社 クチコミ総合ランキング」<br><span class="c-red">総合1位を獲得</span></p>
            </div>
          </div>
        </div>
      </section>
      <!-- .top-about -->

      <section class="top-area">
        <div class="inner">
          <div class="top-area__heading">
            <h2 class="top-area__ttl">エアコンクリーニング<br>対応エリア</h2>
            <p class="top-area__lead">その他の地域の方もご相談ください！</p>
          </div>
          <div class="top-area__content">
            <p><span>【仙台エリア】</span>　仙台市青葉区、仙台市泉区、仙台市若林区、仙台市宮城野区、仙台市太白区</p>
            <p><span>【宮城県北東部エリア】</span>　富谷市、大崎市、多賀城市、利府町、塩釜市、七ヶ浜町、松島町、東松島市、矢本町、石巻市</p>
            <p><span>【宮城県南部エリア】</span>　名取市、岩沼市、柴田町、村田町、大河原町、川崎町、亘理町、山元町、角田市、丸森町、蔵王町、白石市、七ヶ宿町</p>
            <p><span>【福島エリア】</span>　新地町、国見町、桑折町、相馬市、南相馬市、伊達市、福島市</p>
            <p><span>【山形エリア】</span>　山形市、天童市</p>
          </div>
        </div>
      </section>
      <!-- .top-area -->

      <?php include 'common/inquiry.php'; ?>

    </article>
    <!-- article -->

    <?php include 'common/footer.php'; ?>
  </div>
  <!-- wrapper -->

  <?php include 'common/meta_footer.php'; ?>

</body>
</html>