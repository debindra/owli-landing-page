<?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_top.php');

if (!isset($_GET['show_funnel']) || $_GET['show_funnel'] != 1) {
    //header('Location: https://owli.ai/?'.$_SERVER['QUERY_STRING']);
    //exit();
}

$_GET['email'] = str_replace(' ', '+', $_GET['email'] ?? '');

$email = (!empty($_GET['email']) && validateEmail($_GET['email'])) ? $_GET['email'] :
    ((!empty($_COOKIE['email']) && validateEmail($_COOKIE['email'])) ? $_COOKIE['email'] : '');

$first_name = $_GET['first_name'] ?? ($_COOKIE['first_name'] ?? '');
$last_name  = $_GET['last_name']  ?? ($_COOKIE['last_name']  ?? '');

$page_no_index = false;

$seo_title = 'Understanding the Limitations of AI: FREE E-book | OWL.I';
$seo_description = 'Ready to streamline your work with AI? This free e-book is your guide to understanding the limitations of AI and how to use it effectively. Download now.';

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
    <link rel="stylesheet" href="/ebook/assets/css/styles.css">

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
    <div class="hero">
        <div class="container-xl">
            <div class="content-wrapper">
                <div class="content">
                    <h3>FREE E-BOOK</h3>
                    <h1>Thinking of <span class="instrument-serif">Integrating AI</span> Into Your Workflow?</h1>
                    <p>Using AI tools can streamline your work and boost productivity. With the proliferation of AI, the opportunities are limitless. But before jumping in head-first, it’s essential to know the pros and cons—and that’s where <i>The Limitations of AI: Why A Human Touch Is Essential</i> comes in.</p>
                    <a href="#" class="btn-cta" data-toggle="modal" data-target="#optin-pop">Download for Free!
                        <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27" fill="none">
                            <circle cx="13.5" cy="13.4135" r="12.6758" fill="#0B0307" fill-opacity="0.1"/>
                            <path d="M13.4111 6.65137L13.4111 18.3521M13.4111 18.3521L18.1978 13.5654M13.4111 18.3521L8.62444 13.5654" stroke="#FDFCF6" stroke-width="1.95631"/>
                        </svg>
                    </a>
                </div>
                <div class="mockup">
                    <img class="img-fluid mx-auto d-block" src="/ebook/assets/images/ebooks/training-your-ai.png">
                    <div class="seal">
                        <img class="img-fluid mx-auto d-block" src="/ebook/assets/images/seal-free.png">
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-overlay"></div>
    </div>
    <div class="container-xl">
        <section class="benefits">
            <div class="section-header">
                <h2>Thinking of integrating AI into your workflow more regularly?</h2>
                <p>With 95 million social posts published every day, attracting your audience isn’t about gaming the system or the latest TikTok trend. It’s about creating messaging that’s authentic, natural, and undeniably you. Inside, you’ll learn:</p>
            </div>

            <div class="items">
                <div class="item">
                    <img src="/ebook/assets/images/icon-accent-01.png">
                    <div class="content">
                        <div class="name">The Basics of AI</div>
                        <div class="description">Understand the foundations of artificial intelligence and what it takes to create usable responses.</div>
                    </div>
                </div>
                <div class="item">
                    <img src="/ebook/assets/images/icon-accent-02.png">
                    <div class="content">
                        <div class="name">How It Can Kill Your Brand</div>
                        <div class="description">Find out why overly relying on AI can ruin your reputation even though it offers exciting possibilities.</div>
                    </div>
                </div>
                <div class="item">
                    <img src="/ebook/assets/images/icon-accent-03.png">
                    <div class="content">
                        <div class="name">Why Humans Are Essential</div>
                        <div class="description">Discover why personal experiences shape your brand messaging and influence how others relate to you.</div>
                    </div>
                </div>
                <div class="item">
                    <img src="/ebook/assets/images/icon-accent-04.png">
                    <div class="content">
                        <div class="name">Effective Use of AI</div>
                        <div class="description">Collaborate with it as a tool that enhances human capabilities, and the result can be transformative.</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="container-xl">
        <section class="cta">
            <div class="section-header">
                <h2><span class="instrument-serif">Leverage Technology</span> Without Sacrificing Human Connection.</h2>
                <p>It’s time to understand that AI tools are just that: tools. Get your copy of <i>The Limitations of AI: Why A Human Touch Is Essential</i> and gain a clear perspective of AI's role in your workflow.</p>
            </div>
            <div class="btn-cta-wrapper">
                <a href="#" class="btn-cta" data-toggle="modal" data-target="#optin-pop">Download for Free!
                    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27" fill="none">
                        <circle cx="13.5" cy="13.4135" r="12.6758" fill="#0B0307" fill-opacity="0.1"/>
                        <path d="M13.4111 6.65137L13.4111 18.3521M13.4111 18.3521L18.1978 13.5654M13.4111 18.3521L8.62444 13.5654" stroke="#FDFCF6" stroke-width="1.95631"/>
                    </svg>
                </a>
            </div>
        </section>
    </div>

    <div class="container-xl">
        <section class="about">
            <div class="section-header">
                <h2>About OWL.I</h2>
                <p>OWL.I is an all-in-one platform that allows you to ideate content, record videos, and create social posts that amplify your brand’s voice and drive results.</p>
            </div>
            <div class="graphic">
                <img class="img-fluid mx-auto d-block" src="/ebook/assets/images/about-owli.png">
            </div>
        </section>
    </div>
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
                    <h1>Fill in your information to receive your free e-book!</h1>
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
                            <a href="#" class="btn-cta btn-submit btn-block"><span>Send me the ebook!</span></a>
                        </div>

                        <input type="hidden" name="utm_medium" value="<?php echo isset($_GET['utm_medium']) ? $_GET['utm_medium'] : ''; ?>">
                        <input type="hidden" name="utm_source" value="<?php echo isset($_GET['utm_source']) ? $_GET['utm_source'] : ''; ?>">
                        <input type="hidden" name="utm_content" value="<?php echo isset($_GET['utm_content']) ? $_GET['utm_content'] : ''; ?>">
                        <input type="hidden" name="utm_campaign" value="<?php echo isset($_GET['utm_campaign']) ? $_GET['utm_campaign'] : ''; ?>">
                        <input type="hidden" name="utm_term" value="<?php echo isset($_GET['utm_term']) ? $_GET['utm_term'] : ''; ?>">
                        <input type="hidden" name="utm_affiliate" value="<?php echo isset($_GET['utm_affiliate']) ? $_GET['utm_affiliate'] : ''; ?>">
                    </form>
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
        const next_page = 'text-reminder/';
        const hubspot_form = '4605e54d-b8d2-4cb2-872c-1363ead11696';
        const hubspot_portal = '241957279';
        const hubspot_region = 'na2';

        hbspt.forms.create({
            region: hubspot_region,
            portalId: hubspot_portal,
            formId: hubspot_form,
            onFormSubmitted: function($form) {
                console.log('HubSpot Form Submitted');
                window.location.href = next_page + '?first_name='+$("input[name=first_name]").val()+'&last_name='+$("input[name=last_name]").val()+'&email='+$("input[name=email_address]").val()+'&utm_medium='+$("input[name=utm_medium]").val()+'&utm_source='+$("input[name=utm_source]").val()+'&utm_content='+$("input[name=utm_content]").val()+''+'&utm_campaign='+$("input[name=utm_campaign]").val()+'&utm_term='+$("input[name=utm_term]").val()+'&utm_affiliate='+$("input[name=utm_affiliate]").val();
                $('#optin-pop').modal('toggle');
            }
        });

        $('.optin-form').validator().on('submit', function (e) {
            if (e.isDefaultPrevented()) {
                console.log('Form Has Errors');
            } else {
                e.preventDefault();

                $('input[name=firstname]').val($("input[name=first_name]").val());
                $('input[name=lastname]').val($("input[name=last_name]").val());
                $('input[name=email]').val($("input[name=email_address]").val());
                $('#hsForm_'+hubspot_form).submit();
            }
        });

        $(".btn-submit").click(function(e) {
            e.preventDefault();
            $(".optin-form").submit();
        });
    });
</script>

</body>
</html><?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_bottom.php');
?>