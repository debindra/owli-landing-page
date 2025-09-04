<?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_top.php');

$_GET['email'] = str_replace(' ', '+', $_GET['email'] ?? '');

$email = (!empty($_GET['email']) && validateEmail($_GET['email'])) ? $_GET['email'] :
    ((!empty($_COOKIE['email']) && validateEmail($_COOKIE['email'])) ? $_COOKIE['email'] : '');

$first_name = $_GET['first_name'] ?? ($_COOKIE['first_name'] ?? '');
$last_name  = $_GET['last_name']  ?? ($_COOKIE['last_name']  ?? '');

$submit_hubspot = false;

if(!empty($first_name) || !empty($last_name) || !empty($email)) {
    $submit_hubspot = true;
}

$page_no_index = true;

$next_page = 'https://owli.ai/';
$ebook_link = 'https://241957279.fs1.hubspotusercontent-na2.net/hubfs/241957279/EBOOK%20-%20finding%20your%20brand%20voice%20(FINAL).pdf';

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

<main class="v2">
    <section class="hero invert">
        <div class="container-xl">
            <div class="section-header">
                <h1>Thank You For Signing Up!</h1>
                <p>Watch the short 5-minute video below and then download your copy of “Finding Your Brand Voice” below…</p>

                <div class="video-wrapper">
                    <div class="video-container">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe src="https://player.vimeo.com/video/1089781587" width="640" height="1138" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

                <div class="btn-cta-wrapper">
                    <a class="btn-cta btn-submit" href="<?php echo $next_page; ?>">Join the Waitlist!
                        <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27" fill="none">
                            <circle cx="13.5" cy="13.5891" r="12.6758" fill="#0B0307" fill-opacity="0.1"/>
                            <path d="M7.56055 13.6775H19.2613M19.2613 13.6775L14.4746 8.89087M19.2613 13.6775L14.4746 18.4642" stroke="#FDFCF6" stroke-width="1.95631"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="bottom-overlay"></div>
    </section>

    <section class="cta full">
        <div class="container-xl">
            <div class="content">
                <div class="section-header">
                    <h2>Download The <span class="instrument-serif">”Finding Your Brand Voice”</span> Cheat Sheet Below…</h2>
                    <p>Click the button below to immediately download the Cheat Sheet workbook.</p>
                    <div class="btn-cta-wrapper">
                        <a href="<?php echo $ebook_link; ?>" class="btn-cta">Download for Free!
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                                <circle cx="12.6758" cy="12.7649" r="12.6758" fill="#0B0307" fill-opacity="0.1"/>
                                <path d="M12.5864 6.00287L12.5864 17.7036M12.5864 17.7036L17.373 12.9169M12.5864 17.7036L7.79973 12.9169" stroke="#FDFCF6" stroke-width="1.95631"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="graphic">
                    <img class="mockup img-fluid" src="/ebook/assets/images/ebooks/brand-voice.png">
                </div>
            </div>
        </div>
    </section>
</main>

<?php
/* Include Footer */
include($_SERVER['DOCUMENT_ROOT'].'/includes/templates/footer.php');
/* End Include Footer */
?>

<!-- Modal - Optin Pop -->
<div class="modal fade" id="optin-pop" tabindex="-1" aria-labelledby="optinModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="btn-close">
                <a href="#" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M15 1L1 15M1 1L15 15" stroke="white" stroke-width="2"/>
                    </svg>
                </a>
            </div>

            <div class="modal-body">
                <div class="section-header">
                    <h1>Join the waitlist and be the first to know about OWL.I</h1>
                </div>
                <div class="section-form">
                    <form accept-charset="UTF-8" action="#" class="optin-form" method="POST" enctype="application/x-www-form-urlencoded">

                        <div class="form-row">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label for="first_name">First Name*</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name" placeholder="Your First Name" data-error="First Name is Required" value="<?php echo $first_name; ?>" required>
                                    <small class="form-text help-block with-errors"></small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name*</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Your Last Name" data-error="Last Name is Required" value="<?php echo $last_name; ?>" required>
                                    <small class="form-text help-block with-errors"></small>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col">
                                <div class="form-group">
                                    <label for="email_address">Email*</label>
                                    <input type="email" class="form-control" name="email_address" id="email_address" placeholder="Your Email" data-error="Valid Email Required." value="<?php echo $email; ?>" required>
                                    <small class="form-text help-block with-errors"></small>
                                </div>
                            </div>
                        </div>

                        <div class="section-footer">
                            <div class="legal">By submitting your information, you consent to receive marketing emails, promotions, and other communications from OWL.I AI</div>
                        </div>

                        <div class="btn-cta-wrapper">
                            <a href="#" class="btn-cta btn-submit btn-block"><span>Join the Waitlist!</span></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal - Info Pop -->
<div class="modal fade" id="info-pop" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="btn-close">
                <a href="#" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M15 1L1 15M1 1L15 15" stroke="white" stroke-width="2"/>
                    </svg>
                </a>
            </div>

            <div class="modal-body">
                <div class="section-header">
                    <h1>Thank you for joining the waitlist!</h1>
                    <h2>We'll send you an email as soon as the platform launches, so you can harness the power of AI to create content that drives results.</h2>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.3/js/bootstrap.min.js"></script>
<script src="/assets/js/validator.js"></script>
<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>

<script>
    $(document).ready(function() {

        <?php if ($submit_hubspot) { ?>
        const hubspot_form = '4884d099-c00e-48ca-a137-f8ce74ca6ee6';
        const hubspot_portal = '241957279';
        const hubspot_region = 'na2';

        hbspt.forms.create({
            region: hubspot_region,
            portalId: hubspot_portal,
            formId: hubspot_form,
            onFormSubmitted: function($form) {
                console.log('HubSpot Form Submitted');
                $('#info-pop').modal('show');
            }
        });

        $('.btn-submit').click(function(e) {
            e.preventDefault();

            $('input[name=firstname]').val('<?php echo $first_name; ?>');
            $('input[name=lastname]').val('<?php echo $last_name; ?>');
            $('input[name=email]').val('<?php echo $email; ?>');
            
            $('#hsForm_'+hubspot_form).submit();
        })
        <?php } ?>
    });
</script>

</body>
</html><?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_bottom.php');
?>