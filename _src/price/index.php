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

            <section class="page-content pb-35 price">
                <div class="inner">

                    <div class="page-heading">
                        <h3 class="page-heading__ttl">
                            全国No.1のプロの技術で<br><span class="c-text--red">分解・高圧洗浄・除菌クリーニング！</span></h3>

                    </div>

                    <ul class="list_navi">
                        <li><a href="#normal">家庭用エアコン料金</a></li>
                        <li><a href="#option">オプション料金</a></li>
                        <li><a href="#maintenance">メンテナンス料金</a></li>
                        <li><a href="business.php">業務用エアコン料金</a></li>
                    </ul>
                    <!-- .page-heading -->

                    <div class="price-table">
                        <h2 class="c-heading--h2">エアコン洗浄メニュー・料金</h2>
                        <p class="box_yello">一度に2台以上のエアコンクリーニングご依頼で、<span class="c-red">2台目以降を【1,000円OFF】でご提供します！</span></p>
                        <h3 id="normal" class="head_circle"><span class="c-red">●</span> 家庭用エアコン料金（ノーマル／お掃除機能付き）</h3>
                        <table class="price_table_list table_red">
                            <tr>
                                <th>スタンダードダブル<br>洗浄プラン（洗浄2回）</th>
                                <td>
                                    <p class="price_txt">9,900<ruby>
                                            <rb>円</rb>
                                            <rt>（税込）</rt>
                                        </ruby></p>
                                </td>
                                <td>
                                    <p class="price_icon bg_yellow c-red">人気<br>No.1</p>
                                    <p class="price_icon_txt">どうせやるならしっかり汚れを落としたい方、３年以上エアコンクリーニングをしていない方にオススメのエアコン洗浄プラン！</p>
                                </td>
                            </tr>

                            <tr>
                                <th>抗菌イオンコート<br>洗浄プラン（洗浄2回）</th>
                                <td>
                                    <p class="price_txt">12,100<ruby>
                                            <rb>円</rb>
                                            <rt>（税込）</rt>
                                        </ruby></p>
                                </td>
                                <td>
                                    <p class="price_icon bg_red c-yellow">イチ<br>推し</p>

                                    <div class="price_icon_txt">


                                        スタンダードプランに「イオンコート」を加えたイチオシプラン！発生したイオンが空気中の臭いやウイルスを分解・除去。抗菌コートでカビの発生を抑え、水滴で汚れを落とすことで効果が長く持続します。
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <th>アレルギー対策<br>洗浄プラン（無添加洗剤）</th>
                                <td>
                                    <p class="price_txt">13,750<ruby>
                                            <rb>円</rb>
                                            <rt>（税込）</rt>
                                        </ruby></p>
                                </td>
                                <td>
                                    スタンダードダブル洗浄プランに「無添加洗剤（エコ洗剤）」を使用するプラン。小さいお子さんがいるご家庭や、アレルギーをお持ちの方にオススメです。
                                </td>
                            </tr>

                            <tr>
                                <th>お掃除機能付きエアコン<br>完全分解洗浄プラン</th>
                                <td>
                                    <p class="price_txt">19,800<ruby>
                                            <rb>円～</rb>
                                            <rt>（税込）</rt>
                                        </ruby></p>
                                </td>
                                <td>
                                    どうせやるならしっかり汚れを落としたい方、３年以上エアコンクリーニングをしていない方にオススメのエアコン洗浄プラン！
                                </td>
                            </tr>
                        </table>

                        <p class="c-red bold fs120 mb-10">汚れがひどくても追加料金なし！出張費・交通費・消費税込みのエアコンクリーニング料金です。</p>


                        <p>※ エアコンの設置状況に問わず対応可能です。エアコン本体右側の隙間10cm未満の場合【+2,200円（税込）】となります。<br>
                            ※ 家庭用エアコンであっても、企業や店舗での使用の場合は追加料金が発生する場合があります。<br>
                            ※ お香・タバコ・エアコンスプレー・芳香剤など、強い臭いがエアコン内に充満している場合、臭いを完全には取り除けない場合があります。
                        </p>
                        <div class="u-align-c mt-45"><a href="robot.php" class="item-btn btn">お掃除機能付きエアコンについて</a></div>

                    </div>
                    <!-- .price-table -->

                    <div class="price-list">
                        <h2 class="c-heading--h2" id="normal">エアコン洗浄メニュー・料金</h2>

                        <div class="top-clean__item">
                            <a href="normal.php" class="link">
                                <h3 class="item-ttl">家庭用<br>ノーマルエアコンクリーニング</h3>
                                <picture class="item-img">
                                    <img src="../img/index/img_clean_01.png" alt="">
                                </picture>
                            </a>
                            <p class="item-txt01 is-sp">出張費・交通費込み／追加料金なし</p>
                            <div class="item-content">
                                <p class="item-txt01 is-pc">出張費・交通費込み／追加料金なし</p>
                                <p class="item-price"><span class="item-price-num price-scale">9,000</span><span class="item-price-yen">円<span class="item-price-tax">（税抜）</span></span></p>

                                <p class="item-text">当社のエアコンクリーニングは徹底分解洗浄！洗浄のプロによるエアコンクリーニングをその目で確認してください。エアコンの汚れがひどくても追加料金は発生しません。</p>
                                <a href="normal.php" class="item-btn btn">詳しくはこちら</a>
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

                                <p class="item-text">お掃除機能付きエアコンのクリーニングは全機種対応！他店で分解できない・洗浄できないと言われたエアコンクリーニングもおまかせください。</p>
                                <a href="robot.php" class="item-btn btn">詳しくはこちら</a>
                            </div>
                        </div>

                        <div class="top-service__item">
                            <div class="top-service__box">
                                <a href="business.php" class="link">
                                    <h3 class="box-ttl01">業務用エアコンクリーニング<br>エアコンメンテナンス</h3>
                                    <picture class="box-img">
                                        <img src="../img/index/img_service_01.jpg" alt="">
                                    </picture>
                                </a>
                                <div class="box-content">
                                    <h3 class="box-ttl02">業務用エアコン洗浄<br>お見積り歓迎！</h3>

                                    <p class="box-txt">業務用エアコン洗浄のプロショップ！企業・店舗様より業務用エアコンクリーニングのご依頼多数！ご予算・作業時間帯・対応時期など柔軟に対応します。</p>
                                    <div class="u-align-c">
                                        <a href="business.php" class="box-btn btn">詳しくはこちら</a>
                                    </div>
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
                                    <h3 class="box-ttl02">水漏れ、においなど…<br>エアコントラブル110番！</h3>

                                    <p class="box-txt">エアコンの異音や水漏れ、嫌なニオイなどお悩み・トラブルを解決！家庭用エアコンも業務用エアコンも、買い換える前にご相談ください。</p>
                                    <div class="u-align-c">
                                        <a href="maintenance.php" class="box-btn btn">詳しくはこちら</a>
                                    </div>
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
