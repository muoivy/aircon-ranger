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
                        <h3 class="page-heading__ttl mb-35 mb-20--sp">メールが送信されました</h3>
                        <p class="c-text--normal u-align-l">お問い合わせありがとうございます。<br>
                            内容を確認し、3営業日以内にご連絡致します。</p>
                    </div>
                    <!-- .page-heading -->

                    <div class="contact-box01">
                        <p>通常、お問い合わせから3営業日(土日・祝／年末年始を除く)以内にご連絡いたします。<br>
                            3営業日以上経っても返信がない場合、お手数ですがご利用のメールソフトで下記のアドレスまで送信をお願いします。<br>
                            E-mail<span>:</span><a href="mailto:info@alpha-clean-system.com">info@alpha-clean-system.com</a>(有限会社アルファクリーンシステム)</p>
                    </div>

                    <p class="t-center mb-60"><a href="../" class="item-btn btn">TOPページに戻る</a></p>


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
