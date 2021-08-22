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
                    <h2 class="page-mainvisual__ttl">ご依頼・お問い合わせ</h2>
                </div>
            </section>
            <!-- .page-mainvisual -->

            <div class="page-breadcrumb">
                <div class="inner">
                    <ul class="c-breadcrumb">
                        <li class="c-breadcrumb__item"><a href="../">HOME</a></li>
                        <li class="c-breadcrumb__item">ご依頼・お問い合わせ</li>
                    </ul>
                </div>
            </div>
            <!-- .page-breadcrumb -->

            <section class="page-content pb-0">
                <div class="inner">

                    <div class="page-heading mb-35 mb-20--sp">
                        <h3 class="page-heading__ttl mb-35 mb-20--sp">エアコンに関する<br class="is-sp">お悩み、<br><span class="c-text--red">すべておまかせください。</span></h3>
                        <p class="c-text--normal u-align-l">スムーズにお問い合わせ対応をさせていただくため、ご依頼前に以下のご準備をお願いします。夏季（6～9月）は大変混み合いますのでお早めのご依頼がオススメです。</p>
                    </div>
                    <!-- .page-heading -->

                    <div class="contact-box01">
                        <ul>
                            <li>エアコンの「機種名／サイズ／形状／設置場所／台数」を調べてください</li>
                            <li><span class="c-text--border">「<a href="../price/normal.php#menu">クリーニングプラン</a>」</span>を決めてください</li>
                            <li>必要であれば<span class="c-text--border">「<a href="../price/normal.php#option">オプション</a>」</span>を決めてください</li>
                        </ul>
                    </div>

                    <div class="contact-box02">
                        <h3 class="contact-box02__ttl">「訪問前」にご準備ください</h3>
                        <div class="contact-box02__content">
                            <ul>
                                <li>エアコン下のスペース確保（畳半畳程度）</li>
                                <li>電源の確保</li>
                                <li>ベランダのスペース確保</li>
                                <li>駐車スペース確保</li>
                                <li>水道の確保</li>
                            </ul>
                            <p class="c-text--normal">いずれも可能な範囲でのご準備で大丈夫です。確保が難しい場合も柔軟に対応しますので、お問い合わせ時にその旨をお伝えください。よりスピーディーに、丁寧に、キレイに洗浄を行うためご協力をお願いします。</p>
                        </div>
                    </div>

                    <div class="contact-calling">
                        <h2 class="c-heading--h2 mb-30 mb-25--sp">お電話の方はこちら</h2>
                        <p class="c-text--normal">お急ぎの方はお電話でご依頼・お問い合わせください。「どのプランがいいの？」「オプションは必要？」など悩まれた時は気軽にご相談ください。</p>
                        <div class="contact-calling__tel">
                            <p class="contact-calling__tel--num c-text--red"><span>Tel</span> <a href="tel:0223-22-0912">0223-22-0912</a></p>
                            <p class="contact-calling__tel--time">電話受付 9:00〜18:00（土日・祝を除く）</p>
                        </div>
                    </div>

                    <div class="contact-mail">
                        <h2 class="c-heading--h2 mb-30 mb-25--sp">メールフォームの<br class="is-sp">方はこちら</h2>
                        <p class="c-text--normal">メールフォームからのご依頼・お問い合わせは、３営業日以内（土日・祝／年末年始を除く）のご返信となります。お急ぎの方はお電話（<a href="tel:0223-22-0912">0223-22-0912</a>）でご依頼ください。</p>

                        <form method="post" action="./mail.php">
                            <table class="contact-mail__form">
                                <colgroup>
                                    <col class="col01">
                                    <col>
                                </colgroup>
                                <tbody>
                                    <tr>
                                        <th>お問い合わせ項目 <span class="txt-required">*必須</span></th>
                                        <td>
                                            <ul class="form-radio">
                                                <li>
                                                    <div class="form-radio__input">
                                                        <input type="radio" name="お問い合わせ項目" value="【家庭用】ノーマルエアコンクリーニング" id="q01_1">
                                                        <span class="form-radio__control"></span>
                                                    </div>
                                                    <label for="q01_1">【家庭用】ノーマルエアコンクリーニング</label>
                                                </li>
                                                <li>
                                                    <div class="form-radio__input">
                                                        <input type="radio" name="お問い合わせ項目" value="【家庭用】お掃除機能付きエアコンクリーニング" id="q01_2">
                                                        <span class="form-radio__control"></span>
                                                    </div>
                                                    <label for="q01_2">【家庭用】お掃除機能付きエアコンクリーニング</label>
                                                </li>
                                                <li>
                                                    <div class="form-radio__input">
                                                        <input type="radio" name="お問い合わせ項目" value="【業務用】エアコンクリーニング" id="q01_3">
                                                        <span class="form-radio__control"></span>
                                                    </div>
                                                    <label for="q01_3">【業務用】エアコンクリーニング</label>
                                                </li>
                                                <li>
                                                    <div class="form-radio__input">
                                                        <input type="radio" name="お問い合わせ項目" value="エアコン修理・メンテナンス" id="q01_4">
                                                        <span class="form-radio__control"></span>
                                                    </div>
                                                    <label for="q01_4">エアコン修理・メンテナンス</label>
                                                </li>
                                                <li>
                                                    <div class="form-radio__input">
                                                        <input type="radio" name="お問い合わせ項目" value="その他" id="q01_5">
                                                        <span class="form-radio__control"></span>
                                                    </div>
                                                    <label for="q01_5">その他</label>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><label for="fCompany">企業・団体名</label></th>
                                        <td><input type="text" name="企業・団体名" id="fCompany"></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fName">お名前 <span class="txt-required">*必須</span></label></th>
                                        <td><input type="text" name="お名前" id="fName"></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fTel">お電話番号 <span class="txt-required">*必須</span></label></th>
                                        <td><input type="text" name="お電話番号" id="fTel"></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fMail">メールアドレス <span class="txt-required">*必須</span></label></th>
                                        <td><input type="email" name="メールアドレス" id="fMail"></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fAdd">ご住所</label></th>
                                        <td><input type="text" name="ご住所" id="fAdd"></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fDate">ご希望日時</label></th>
                                        <td><textarea name="ご希望日時" id="fDate" placeholder="ご希望日時（できれば複数の候補日）をご入力ください"></textarea></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fAirconditioner">エアコンについて</label></th>
                                        <td><textarea name="エアコンについて" id="fAirconditioner" placeholder="エアコンの「機種名／サイズ／形状／設置場所／台数」などをご入力ください"></textarea></td>
                                    </tr>
                                    <tr>
                                        <th><label for="fPlan">プラン・オプション</label></th>
                                        <td><textarea name="プラン・オプション" id="fPlan" placeholder="ご希望のクリーニングプランやオプションをご入力ください"></textarea></td>
                                    </tr>
                                    <tr>
                                        <th><label for="details">お問い合わせ内容・備考</label></th>
                                        <td><textarea name="お問い合わせ内容・備考" id="details" placeholder=""></textarea></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="contact-mail__check c-text--normal">
                                <p>迷惑メール防止のため必ずチェック<br class="is-sp">を入れてください</p>
                                <label class="form-checkbox">
                                    <input type="checkbox" name="迷惑メール防止" value="ここをチェックを入れてください">
                                    <span class="lever">ここをチェックを入れてください</span>
                                </label>
                            </div>

                            <div class="contact-mail__submit">
                                <p class="c-text--normal">下記、個人情報保護方針に同意いただいた上で「送信する」ボタンをクリックしてください。</p>
                                <div class="contact-mail__btn">
                                    <button type="submit" form="form01" value="Submit"><img src="../img/contact/btn_contact.png" alt="規約に同意して メールを送信する"></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="contact-policy">
                        <h3 class="contact-policy__ttl c-text--red">個人情報保護方針</h3>
                        <p class="c-text--normal">当社は、運営するウェブサイトをご利用頂くお客様のプライバシーの保護に努めています。当社が、サービスを提供する為には、お客様個人に関する情報(以下、個人情報)を集めなければなりませんが、当社でその情報のプライバシーを守り、秘密を保持する為に様々な手段を講じています。</p>
                        <p class="c-text--normal"><span class="c-text--red">個人情報の収集の目的</span><br>お客様から集めた個人情報は、以下の目的で利用します。<br>● お問い合わせいただいたお客様に対して連絡を行うため<br>● 当社がお客様に提供するサービスにおいて利用するため</p>
                        <p class="c-text--normal"><span class="c-text--red">個人情報の開示</span><br>下記において、お客様の事前の同意なく、当社は個人情報を開示できるものとします。<br>● 警察や裁判所、その他の政府機関から召喚状、令状、命令等により請求された場合<br>● 人の生命、身体または財産の保護の為に必要がある場合であって、お客様の同意を得ることが困難である場合</p>


                        <p class="c-text--normal"><span class="c-text--red">個人情報の開示</span><br>
                            下記において、お客様の事前の同意なく、当社は個人情報を開示できるものとします。<br>
                            ● 警察や裁判所、その他の政府機関から召喚状、令状、命令等により請求された場合<br>
                            ● 人の生命、身体または財産の保護の為に必要がある場合であって、お客様の同意を得ることが困難である場合</p>

                        <p class="c-text--normal"><span class="c-text--red">個人情報の管理</span><br>
                            お客様の個人情報は当社が適切な管理を行うとともに、漏洩、滅失、毀損の防止のために最大限の注意を払っています。</p>

                        <p class="c-text--normal"><span class="c-text--red">従業員の監督方法</span><br>
                            従業員に対しては、個人情報保護の重要性について、適時または定期的に教育を行っています。また、当社で適切な管理を行うとともに、外部への流出防止に努めます。さらに、外部からの不正アクセス、改ざん等の危険に対しては、適切かつ合理的な範囲の安全対策を実施し、お客様の個人情報の保護に努めます。</p>

                        <p class="c-text--normal"><span class="c-text--red">リンク先</span><br>
                            リンク先での個人情報の利用については、当社のプライバシーの考え方ではなく、リンク先自身のプライバシーの考え方に従って行われます。</p>

                        <p class="c-text--normal"><span class="c-text--red">プライバシーポリシーの改定</span><br>
                            当社ではお客様に提供するサービスの向上のため、上記各項目の内容を適宜見直し、改善して参ります。本書を変更する場合は、この変更について本ホームページに掲載します。定期的にご確認くださいますようお願いいたします。また、当初情報が収集された時点で述べた内容と異なった方法で個人情報を使用する場合も、本ホームページへの掲載または電子メールにてご連絡いたします。本ホームページが、当初と異なった方法で個人情報の使用をして良いかの選択権はお客様が有しています。</p>

                    </div>

                </div>
            </section>
            <!-- .page-content -->

            <?php include '../common/inquiry.php'; ?>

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
