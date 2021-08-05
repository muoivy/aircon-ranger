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

            <div class="logo-alpha is-sp">
                <div class="inner">
                    <picture class="logo-alpha-img">
                        <img src="img/logo_alpha.png" alt="運営会社 有限会社アルファクリーンシステム">
                    </picture>
                </div>
            </div>

            <!--<div class="link-list-sp is-sp">
                <div class="item">
                    <a href="price/index.php">家庭用<br>エアコン<span class="txt01">クリーニング</span></a>
                </div>
                <div class="item">
                    <a href="price/business.php">業務用<br>エアコン<span class="txt01">クリーニング</span></a>
                </div>
                <div class="item">
                    <a href="price/maintenance.php"><span class="txt02">エアコン修理<br>メンテナンス</span></a>
                </div>
            </div>-->

            <section class="top-contact">
                <div class="inner">
                    <p class="top-contact__box"><a href="./hygiene/">新型コロナウイルスに対する当店の取り組み</a></p>
                    <div class="top-contact__top">

                        <div class="top-contact__text">
                            <h3 class="ttl">お電話でのご予約・お問い合わせ</h3>
                            <p class="tel">Tel <span><a href="tel:0223-22-0912">0223-22-0912</a></span></p>
                            <p class="time">電話受付 9:00〜18:00（土日・祝を除く）</p>
                        </div>
                        <div class="top-contact__btn is-pc">
                            <a href="contact/index.php"><img src="img/btn_email_01.png" alt="メール予約・お問い合わせ"></a>
                        </div>
                        <a href="#" class="top-inquiry__btn is-sp"><img src="img/btn_email_02.png" alt="メール予約・お問い合わせ"></a>
                    </div>

                </div>
            </section>
            <!-- .top-contact -->

            <section class="top-price">
                <div class="inner">
                    <ul class="list_bn2 list_bn">
                        <li>
                            <a href="price/normal.php"><img src="img/index/bn_service01.png">
                                <p class="list_bn_txt">当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。エアコンの汚れがひどくても追加料金は発生しません。</p>
                            </a>
                        </li>
                        <li>
                            <a href="price/business.php"><img src="img/index/bn_service02.png">
                                <p class="list_bn_txt">業務用エアコン洗浄のプロショップ！企業・店舗様より業務用エアコンクリーニングのご依頼多数！ご予算・作業時間帯・対応時期など柔軟に対応します。</p>
                            </a>
                        </li>
                    </ul>

                </div>
            </section>
            <!-- .top--price -->



            <!--<section class="link-list is-pc">
                <div class="link-list__inner">
                    <div class="link-list__item">
                        <div class="link-list__left"><img src="img/logo_link_list.svg" alt="SENDAI AIRCON RANGER"></div>
                        <div class="link-list__right">
                            <h3 class="link-list__ttl">家庭用エアコン<br>クリーニング</h3>
                            <a href="/price" class="link-list__btn">詳しくはこちら</a>
                        </div>
                    </div>
                    <div class="link-list__item">
                        <div class="link-list__left"><img src="img/logo_link_list.svg" alt="SENDAI AIRCON RANGER"></div>
                        <div class="link-list__right">
                            <h3 class="link-list__ttl">業務用エアコン<br>クリーニング</h3>
                            <a href="price/business.php" class="link-list__btn">詳しくはこちら</a>
                        </div>
                    </div>
                    <div class="link-list__item">
                        <div class="link-list__left"><img src="img/logo_link_list.svg" alt="SENDAI AIRCON RANGER"></div>
                        <div class="link-list__right">
                            <h3 class="link-list__ttl">エアコン修理<br>メンテナンス</h3>
                            <a href="price/maintenance.php" class="link-list__btn">詳しくはこちら</a>
                        </div>
                    </div>
                </div>
            </section>-->
            <!-- .list-link -->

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

                            </ul>
                            <div class="u-align-c">
                                <a href="#" class="top-news__btn btn">一覧をみる</a>
                            </div>
                        </div>
                        <!-- .top-news__item -->

                        <div class="top-news__item top-news__item--report">
                            <h3 class="top-news__ttl">RESULT!</h3>
                            <p class="top-news__copy">エアコンクリーニング実績・事例</p>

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

            <section class="top-clean">
                <div class="inner">
                    <div class="top-clean__box">


                        <picture class="item-img-logo">
                            <img src="img/index/img_clean_box_logo.png">
                        </picture>
                        <h3 class="box-ttl"><span class="c-red">クチコミランキング全国1位</span>を獲得した、<br class="is-pc">分解・高圧洗浄・除菌クリーニングお試しください。</h3>
                        <div class="box-list">
                            <div class="box-list__item">
                                <picture class="item-img">
                                    <img src="img/index/img_clean_box_01.png" alt="">
                                </picture>
                                <p class="item-text">エアコンクリーニング比較サイト<span>評価4.93／5で全国1位獲得</span></p>
                            </div>
                            <div class="box-list__item">
                                <picture class="item-img">
                                    <img src="img/index/img_clean_box_02.png" alt="">
                                </picture>
                                <p class="item-text">宮城県の主婦が選んだ<br class="is-sp">ハウスクリーニング会社 <br class="is-sp">クチコミ総合ランキング<span>総合1位を獲得</span></p>
                            </div>
                            <div class="box-list__item">
                                <picture class="item-img">
                                    <img src="img/index/img_clean_box_03.jpg" alt="">
                                </picture>
                            </div>
                        </div>
                        <p class="box-text">仙台エアコンレンジャーは「ファミリーマート仙台空港店」のとなりに実店舗を構えています。すべてのエアコンクリーニングに関して誠心誠意のアフターフォローに努め、地元に根ざした企業を目指しています。<br>
                            妊娠中の奥様、ご病気で自宅療養中の方、重度のハウスダストアレルギーをお持ちの方、化学物質に過敏に反応してしまう体質の方など、空気環境が症状に密接に影響してしまう方は是非ご相談ください。</p>
                        <div class="u-align-c">
                            <a href="/review/index.php" class="box-btn btn">ちなみに…</a>
                        </div>
                    </div>
                    <!-- .top-clean__box -->

                </div>
            </section>
            <!-- .top-clean -->


            <section class="top-offer">
                <div class="inner">
                    <div class="top-offer__heading">
                        <h2 class="top-offer__ttl">私たちがご提供するのは<br><span>ワンランク上の<br class="is-sp">エアコンクリーニング</span>です。</h2>
                        <p class="top-offer__copy">違いがあるから選ばれています。<br>他店のエアコンクリーニングで納得できなかった方もご相談ください。</p>
                    </div>
                    <div class="top-offer__list">
                        <div class="top-offer__item">
                            <p class="item-number">01</p>
                            <h3 class="item-ttl">他社ではマネできない<br>独自の高い洗浄力</h3>
                            <picture class="item-img">
                                <img src="img/index/img_offer_01.jpg" alt="">
                            </picture>
                            <p class="item-txt">仙台エアコンレンジャーの強みは、独自技術の洗浄力！エアコンの「洗浄方法」に明らかな違いが出ます。特殊な噴射形状の高圧洗浄ノズルを採用し、外壁の洗浄に使用されるような高出力の洗浄機を使用しています。エアコンに洗い残しによる臭いの発生が起きない、他社にはマネできない洗浄力が自慢です。</p>
                        </div>
                        <!-- .top-offer__item -->
                        <div class="top-offer__item">
                            <p class="item-number">02</p>
                            <h3 class="item-ttl">子どもや高齢者にも<br>優しいクリーニング</h3>
                            <picture class="item-img">
                                <img src="img/index/img_offer_02.jpg" alt="">
                            </picture>
                            <p class="item-txt">仙台市内・宮城県内、本当に様々なお客様からご依頼をいただいています。特に、妊娠中の奥様、ご病気で自宅療養中の方、重度のハウスダストアレルギーをお持ちの方、化学物質に過敏に反応してしまう体質の方など、空気環境が症状に密接に影響してしまうお客様から数多くご依頼をいただいています。</p>
                        </div>
                        <!-- .top-offer__item -->
                        <div class="top-offer__item">
                            <p class="item-number">03</p>
                            <h3 class="item-ttl">清潔感のある服装と<br>爽やかな対応</h3>
                            <picture class="item-img">
                                <img src="img/index/img_offer_03.jpg" alt="">
                            </picture>
                            <p class="item-txt">清潔感のある服装や髪型を心がけ、ご自宅にはスリッパを持参して伺います。また、エアコン洗浄に使用する機材にも気を配り、その都度「弱酸性次亜塩素酸水」でしっかり消毒作業を行います。お客様のもとに菌を持ち込まないよう徹底しています。キレイな空気環境の中で、笑顔で過ごしてほしいと考えています。</p>
                        </div>
                        <!-- .top-offer__item -->
                    </div>
                    <!-- .top-offer__list -->
                    <div class="u-align-c">
                        <a href="/cleaning" class="top-offer__btn btn">洗浄力のヒミツ</a>
                    </div>
                </div>
            </section>
            <!-- .top-offer -->


            <section class="top-sns">
                <div class="inner">
                    <div class="top-news__connect">
                        <div class="item">
                            <a href="https://www.alpha-clean-system.com/" target="_blank">
                                <picture class="item-img">
                                    <img src="img/index/img_news_connect_01.png" alt="アルファクリーンシステムM">
                                </picture>
                                <p class="item-txt">仙台エアコンレンジャーの運営アルファクリーンシステムの公式HPです。</p>
                            </a>
                        </div>
                        <div class="item">
                            <a href="https://www.facebook.com/ALPHACLEANSYSTEM/" target="_blank">
                                <picture class="item-img">
                                    <img src="img/index/img_news_connect_02.png" alt="アルファクリーンシステムFACEBOOK">
                                </picture>
                                <p class="item-txt">Facebookページでもエアコンクリーニング実績・事例を公開中！</p>
                            </a>
                        </div>
                        <div class="item">
                            <a href="https://www.youtube.com/channel/UCxfMl9WvXAFHn1n1zH9ZGqQ" target="_blank">
                                <picture class="item-img">
                                    <img src="img/index/img_news_connect_03.png" alt="アルファクリーンシステムYOUTUBE">
                                </picture>
                                <p class="item-txt">YouTubeでもエアコンクリーニング事例を公開中！</p>
                            </a>
                        </div>
                        <div class="item">
                            <a href="https://ameblo.jp/alpha-clean-system/" target="_blank">
                                <picture class="item-img">
                                    <img src="img/index/img_news_connect_04.png" alt="アルファクリーンシステムAmebaブログ">
                                </picture>
                                <p class="item-txt">アメーバブログも更新！様々なクリーニング事例を公開中！</p>
                            </a>
                        </div>
                    </div>
                    <!-- .top-news__connect -->
                </div>
            </section>

            <section class="top-area">
                <div class="inner">
                    <div class="top-area__heading">
                        <h2 class="top-area__ttl">エアコンクリーニング<br>対応エリア</h2>
                        <p class="top-area__copy">記載のない地域も対応可能な場合があります。<br>お気軽にお問い合わせください！</p>
                    </div>
                    <p class="top-area__area"><b>【仙台エリア】</b>　仙台市青葉区、仙台市泉区、仙台市若林区、仙台市宮城野区、仙台市太白区<br>
                        <b>【宮城県北東部エリア】</b>　富谷市、大崎市、多賀城市、利府町、塩釜市、七ヶ浜町、松島町、東松島市、矢本町、石巻市<br>
                        <b>【宮城県南部エリア】</b>　名取市、岩沼市、柴田町、村田町、大河原町、川崎町、亘理町、山元町、角田市、丸森町、蔵王町、白石市、七ヶ宿町<br>
                        <b>【福島エリア】</b>　新地町、国見町、桑折町、相馬市、南相馬市、伊達市、福島市<br>
                        <b>【山形エリア】</b>　山形市、天童市<br>
                    </p>
                </div>
            </section>
            <!-- .top-area -->




        </article>
        <!-- article -->

        <?php include 'common/footer.php'; ?>
    </div>
    <!-- wrapper -->
    <?php include 'common/meta_footer.php'; ?>
</body>

</html>
