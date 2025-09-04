<?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_top.php');

$page_no_index = true;

$next_page = 'https://owli.ai/';

$seo_title = 'What Is Brand Voice & How to Define Yours: FREE E-book | OWL.I';
$seo_description = 'Wondering what a brand voice is and how to find yours? This e-book is your ultimate, step-by-step guide to define yours. Download your copy today.';

?><!DOCTYPE html>
<html lang="en-US">

<head>
    <?php
    /* Include Header Scripts */
    include($_SERVER['DOCUMENT_ROOT'].'/includes/header_scripts.php');
    /* End Include Header Scripts */
    ?>
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($page_no_index) { ?><meta name="robots" content="noindex,nofollow"><?php } ?>
    <title><?php echo $seo_title; ?>></title>
    <meta name="description" content="<?php echo $seo_description; ?>">

    <meta property="og:title" content="<?php echo $seo_title; ?>">
    <meta property="og:description" content="<?php echo $seo_description; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://owli.ai/ebook/brand-voice/">
    <meta name="twitter:image" content="https://owli.ai/assets/social-share.jpg">

    <meta name="twitter:card" content="Free Ebook OWL.I">
    <meta name="twitter:title" content="<?php echo $seo_title; ?>">
    <meta name="twitter:description" content="<?php echo $seo_description; ?>">
    <meta name="twitter:image" content="https://owli.ai/assets/social-share.jpg">

    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    <link rel="apple-touch-icon" href="/assets/images/favicon.png">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/ebook/assets/css/styles-confirmation.css">

</head>
<body>
<?php
/* Include Body Scripts */
include($_SERVER['DOCUMENT_ROOT'].'/includes/body_scripts.php');
/* End Include Body Scripts */
?>

<header>
    <section class="navigation">
        <div class="container-xl">
            <div class="d-flex justify-content-between align-items-center">
                <a href="https://owli.ai" target="_blank"><img class="logo" src="/assets/images/logos/owli-simplified-horizontal-white.svg"></a>
            </div>
        </div>
    </section>
</header>

<main>
    <section class="hero">
        <div class="container-xl">
            <div class="section-header">
                <img class="img-fluid mx-auto d-block icon" src="/ebook/assets/images/icon-accent-05.png">
                <h1>Your brand voice toolkit is on the way!</h1>
                <h2>Check your inbox for a link to download your e-book. Don’t see it? Keep an eye on your spam folder, just in case.</h2>
            </div>
        </div>
        <div class="bottom-overlay"></div>
    </section>

    <div class="container-xl">
        <section class="cta">
            <div class="section-header">
                <h2>Ready to <span class="instrument-serif">Amplify Your Voice</span> and Keep Your Audience Engaged?</h2>
                <p>OWL.I is the only platform you need to ideate and create social posts that drive results in minutes and at a fraction of the cost—freeing you up to focus on growing your business.</p>
            </div>
            <div class="btn-cta-wrapper">
                <a href="<?php echo $next_page; ?>" class="btn-cta">Start for Free!
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <circle cx="13.3242" cy="13.5001" r="12.6758" fill="#0B0307" fill-opacity="0.1"/>
                        <path d="M7.38477 13.5885H19.0855M19.0855 13.5885L14.2988 8.80188M19.0855 13.5885L14.2988 18.3752" stroke="#FDFCF6" stroke-width="1.95631"/>
                    </svg>
                </a>
            </div>
        </section>
    </div>
</main>

<?php
/* Include Footer */
include($_SERVER['DOCUMENT_ROOT'].'/includes/templates/footer.php');
/* End Include Footer */
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.3/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {

    });
</script>

</body>
</html><?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_bottom.php');
?>