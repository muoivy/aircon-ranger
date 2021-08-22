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
                        <h3 class="page-heading__ttl">全国No.1のプロの技術で<br><span class="c-text--red">分解・高圧洗浄・除菌クリーニング！</span></h3>
                    </div>

                    <ul class="list_navi">
                        <li><a href="./">家庭用エアコン</a></li>
                        <li><a href="#">オプション</a></li>
                        <li><a href="#">メンテナンス</a></li>
                        <li><a href="../business/">業務用エアコン</a></li>
                    </ul>
                    <!-- .page-heading -->

                    <div class="price-table">
                        <h2 class="c-heading--h2">家庭用エアコンメニュー （すべて税込）</h2>
                        <p class="price-lead"><span class="c-text--red">エアコン全機種対応！汚れがひどくても追加料金なし！</span>出張・交通費、消費税込みのエアコンクリーニング料金です。</p>
                        <p class="box_yello">一度に2台以上ご依頼で、<span class="c-red">2台目以降を【1,000円OFF】でご提供します！</span></p>
                        <div class="table-red">
                          <div class="price-table__list">
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">ノーマルエアコン</div>
                                <div class="item-price">9,900<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content"><strong>【壁掛けタイプエアコン（横幅90cm以内）】</strong>エアコンレンジャーは徹底した分解洗浄！３年以上エアコンクリーニングをしていない方にオススメです。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">お掃除機能付きエアコン</div>
                                <div class="item-price">19,800<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content"><strong>【お掃除機能付きエアコン全メーカー対応】</strong>他社で断られたエアコンも！リスクが高いとされる精密部品の取り外し・取り付けもおまかせください。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">お掃除機能付きエアコン<br>（サイドファンあり）</div>
                                <div class="item-price">24,200<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content"><strong>【お掃除機能付きエアコン全メーカー対応】</strong>他社で断られたエアコンも！リスクが高いとされる精密部品の取り外し・取り付けもおまかせください。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl"><span class="c-text--red">★ おすすめオプション</span>抗菌イオンコート</div>
                                <div class="item-price">1,100<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">発生したイオンが空気中の臭いやウイルスを分解・除去！抗菌イオンコートでカビの発生を抑え、水滴で汚れを落とすことで効果が長く持続します。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl"><span class="c-text--red">★ おすすめオプション</span>室外機分解洗浄</div>
                                <div class="item-price">3,300<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">エアコンの室外機にホコリやペットの毛が詰まっていると、エアコンの効きが悪くなる原因となります。エアコンと一緒に分解洗浄しましょう！</div>
                            </div>
                          </div>
                          <ul class="price-note">
                            <li class="c-text--red">家庭用エアコン簡易清掃プラン(ノーマルエアコン 3,850円／お掃除機能付きエアコン 5,500円)もご用意しています。詳しくはお問い合わせください。</li>
                            <li>エアコン本体右側の隙間10cm未満の場合【+2,200円（税込）】となります。</li>
                            <li>家庭用エアコンであっても、企業や店舗での使用の場合は追加料金が発生する場合があります。</li>
                            <li>お香・タバコ・エアコンスプレー・芳香剤など、強い臭いがエアコン内に充満している場合、臭いを完全には取り除けない場合があります。</li>
                          </ul>
                        </div>
                        
                        <h3 class="head-circle"><span class="c-green">●</span> オプションメニュー（セットでお得！）</h3>
                        <div class="table-green">
                          <div class="price-table__list">
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">ベランダ洗浄</div>
                                <div class="item-price">5,500<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">大好評のベランダクリーニング！長年溜まったホコリや排水溝にこびりついた汚れも高圧洗浄でスッキリ洗い流します。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">綱戸洗浄（1枚）</div>
                                <div class="item-price">1,100<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">汚れた網戸は臭います！拭き上げでは取りきれない汚れや臭いも、洗浄剤と高圧洗浄でスッキリ洗い流します。破れた網戸の貼り替えも対応可能です。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">排水口洗浄（1ヶ所）</div>
                                <div class="item-price">3,300<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">汚れてしまったキッチン、洗面、浴室、洗濯などの排水口を高圧洗浄！気になる臭いや汚れ、たまった油や洗剤もスッキリします。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">浴室の換気扇分解洗浄<br>（ノーマルタイプ）</div>
                                <div class="item-price">5,500<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">浴室の換気扇に汚れやホコリがたまると換気効率が悪くなる原因に！高い場所でなかなか掃除できない換気扇もしっかり細部まで分解洗浄します。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">浴室の換気扇分解洗浄<br>（乾燥機能付き）</div>
                                <div class="item-price">8,800<span>円</span></div>
                              </div>
                              <div class="item-desc js-tabs-content"><strong>【乾燥機能付き】</strong>浴室の換気扇に汚れやホコリがたまると換気効率が悪くなる原因に！高い場所でなかなか掃除できない換気扇もしっかり細部まで分解洗浄します。</div>
                            </div>
                          </div>
                        </div>

                        <h3 class="head-circle"><span class="c-orange">●</span> 家庭用エアコンメンテナンスメニュー</h3>
                        <div class="table-orange">
                          <div class="price-table__list">
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">家庭用エアコン水漏れ<br>エラー調査等</div>
                                <div class="item-price">5,500<span>円〜</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">突然の水漏れなど、エアコンに関するトラブルもおまかせください。エアコンにエラーコードが表示された時の原因調査等も行います。</div>
                            </div>
                            <div class="item">
                              <div class="item-head js-tabs-head">
                                <div class="item-ttl">ガスチャージ</div>
                                <div class="item-price">8,800<span>円〜</span></div>
                              </div>
                              <div class="item-desc js-tabs-content">エアコンのガスが抜けてしまうと正常に動かなくなってしまうことがあります。エアコン本来の冷房能力を取り戻すためにガス補充を行います。</div>
                            </div>
                          </div>
                        </div>
                    </div>
                    <!-- .price-table -->

                    <div class="insurance">
                      <h3 class="insurance-ttl">各種保険に加入しています</h3>
                      <div class="insurance-content">
                        <p>クリーニングをさせていただくエアコンに対して、万全の体制と細心の注意を払って対応いたします。万が一、仙台エアコンレンジャーがクリーニングを行ったことで不具合や故障が発生した場合、各種保険に加入していますのでご安心ください。あなたの大切なエアコンを責任をもってクリーニングいたします。</p>
                      </div>
                    </div>

                    <div class="u-align-c"><a href="#" class="btn">業務用エアコンメニューはこちら</a></div>

                    <div class="price-content">
                      <h2 class="c-heading--h2 mt-50 mb-30 mb-10--sp">洗浄ビフォーアフター</h2>
                        
                      <p class="mb-35 mb-20--sp ">エアコンの各部位を隅々まで徹底クリーニングすることで、見違えるほどキレイになります！</p>

                      <div class="box-compare">
                          <div class="box-compare__inner">
                              <figure class="box-compare__image"><img src="../img/price/normal/img_normal_02.png" alt=""></figure>
                              <figure class="box-compare__image"><img src="../img/price/normal/img_normal_03.png" alt=""></figure>
                          </div>
                          <p class="box-compare__txt">カビだらけだった送風口がキレイサッパリ！</p>
                      </div>

                      <div class="box-compare">
                          <div class="box-compare__inner">
                              <figure class="box-compare__image"><img src="../img/price/normal/img_normal_04.png" alt=""></figure>
                              <figure class="box-compare__image"><img src="../img/price/normal/img_normal_05.png" alt=""></figure>
                          </div>
                          <p class="box-compare__txt">ホコリが詰まったアルミファンを、高圧洗浄で汚れもニオイも落とします！</p>
                      </div>

                      <div class="box-compare last">
                          <div class="box-compare__inner">
                              <figure class="box-compare__image"><img src="../img/price/normal/img_normal_06.png" alt=""></figure>
                              <figure class="box-compare__image"><img src="../img/price/normal/img_normal_07.png" alt=""></figure>
                          </div>
                          <p class="box-compare__txt">熱交換器もこの通り！古いエアコンがクリーニングで復活！</p>
                      </div>

                      <div class="box-info">
                          <h2 class="c-heading--h2 box-info__ttl">3年以上、そのままにしていませんか？</h2>
                          <h3 class="page-heading__ttl center-pc">エアコンのホコリやカビが<br><span class="c-text--red">健康被害の原因にもなります。</span></h3>
                          <div class="box-info__wrap">
                              <div class="box-info__wrap--text">
                                  <p>エアコンは室内の空気を循環させて室内温度を快適に保っています。しかし、循環する部屋の中の空気は、必ずしもキレイな空気ではなく空気中のホコリ・カビ・煙などの汚れを吸い込みエアコンはどんどん汚れていきます。<br>使い始めて3年以上のエアコン内部はホコリやカビの温床になっています。フィルターや送風ファンがカビに汚染され、カビ胞子を含んだ風が室内に撒き散らされてしまっています。<br>フィルターには、一般住宅のカーペットの約8倍ものカビ汚染があり、タバコのヤニ汚れやペットの毛、ダニなど目に見えない様々な汚れが潜んでいます。アトピーやアレルギー性鼻炎、夏型過敏性肺炎、シックハウスなどの健康被害が問題となっている現代、エアコン洗浄は必要であり必須ともいえます。</p>
                              </div>
                              <div class="box-info__wrap--image">
                                  <figure><img src="../img/price/normal/img_normal_08.jpg" alt=""></figure>
                              </div>
                          </div>
                          <div class="box-info__image">
                              <div class="box-info__image--item">
                                  <figure><img src="../img/price/normal/img_normal_09.jpg" alt=""></figure>
                              </div>
                              <div class="box-info__image--item">
                                  <figure><img src="../img/price/normal/img_normal_10.jpg" alt=""></figure>
                              </div>
                              <div class="box-info__image--item">
                                  <figure><img src="../img/price/normal/img_normal_11.jpg" alt=""></figure>
                              </div>
                          </div>
                          <p>一見汚れていないように見えるエアコンですが、蓋を開けて高圧洗浄で汚れを落としますと…真っ黒な水が！これは部屋の中に漂っているホコリ・カビ・タバコの煙を吸った結果です。この汚れが臭いなどの原因なっているのです。<br>ご家庭でエアコンクリーニングをしようとしても、ゴミを掃除機で吸い取るのが限界です。私たちは、普段ご家庭ではさわることができない「エアコンの内部の汚れやカビ」を高圧で徹底洗浄し汚れを落とします。</p>
                          <div class="box-info__btn">
                              <a href="../flow/" class="btn btn-350">作業の流れをみる</a>
                          </div>
                      </div>

                      <div class="box-info">
                          <h2 class="c-heading--h2 box-info__ttl">洗浄機材へのこだわり</h2>
                          <h3 class="page-heading__ttl center-pc"><span class="c-text--red">「最高の洗浄機材」と<br class="is-sp">「最高の洗浄技術」を</span><br class="is-pc">組み合わせ！</h3>
                          <div class="box-info__wrap">
                              <div class="box-info__wrap--text">
                                  <p><strong><span class="c-text--red">【1】</span>6mpaの高水圧でもアルミフィンにダメージを与えない特殊噴射形状の専用ノズルを使用しています。<br>
                                    <span class="c-text--red">【2】</span>最大吐出圧力6mpaのポンプを搭載！水噴射圧力を調整できます。<br>
                                    <span class="c-text--red">【3】</span>オリジナル調合の洗剤を使用しています。<br>
                                    <span class="c-text--red">【4】</span>背面に隠れたアルミフィンを洗浄可能な可変アングルノズル使用しています。<br>
                                    <span class="c-text--red">【5】</span>抗菌イオンコートで仕上げます（オプション）。</strong></p>
                                  <p>エアコンクリーニングに使用する機材は、最高な物を仙台エアコンレンジャー独自に組み合わせて使用しています。スチームクリーナーのみを用いるような中途半端で浅い洗浄は行いませんのでご安心ください。</p>
                              </div>
                              <div class="box-info__wrap--image">
                                  <figure><img src="../img/price/normal/img_normal_12.jpg" alt=""></figure>
                              </div>
                          </div>
                      </div>

                  </div>

                </div>

            </section>
            <!-- .page-content -->

        </article>
        <!-- article -->

        <div class="page-scroll-top"><a href="#" class="js-scrollUp"><img src="../img/icon_arrow_04.svg" alt=""></a></div>

        <?php include '../common/footer_link.php'; ?>
        <?php include '../common/footer.php'; ?>
    </div>
    <!-- wrapper -->
    <?php include '../common/meta_footer.php'; ?>
</body>

</html>
