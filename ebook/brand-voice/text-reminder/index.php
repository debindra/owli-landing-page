<?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_top.php');

$_GET['email'] = str_replace(' ', '+', $_GET['email'] ?? '');

$email = (!empty($_GET['email']) && validateEmail($_GET['email'])) ? $_GET['email'] :
    ((!empty($_COOKIE['email']) && validateEmail($_COOKIE['email'])) ? $_COOKIE['email'] : '');

$first_name = $_GET['first_name'] ?? ($_COOKIE['first_name'] ?? '');
$last_name  = $_GET['last_name']  ?? ($_COOKIE['last_name']  ?? '');

$next_page = "../confirmation/index-n1.php?first_name=".$first_name."&last_name=".$last_name."&email=".$email;

$page_no_index = true;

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
    <link rel="stylesheet" href="/ebook/assets/css/styles-text-reminder.css">

</head>
<body>
<script type="text/javascript" src="//tracking.owlitrack.com/postback.js&type=Lead"></script>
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
                <img class="img-fluid mx-auto d-block icon" src="/ebook/assets/images/icon-accent-04.png">
                <h1>One More Thing…</h1>
                <h2>Don’t let the e-book languish in your email!</h2>
                <p>Sign up for text reminders to get the e-book delivered to your phone, so you can access it anywhere, anytime.</p>
            </div>

            <div class="optin-inline">
                <form accept-charset="UTF-8" action="<?php echo $_SERVER['PHP_SELF'] .'?'.$_SERVER['QUERY_STRING']; ?>" class="optin-form" method="POST" enctype="application/x-www-form-urlencoded">
                    <div class="form-row">
                        <div class="col">
                            <div class="form-group">
                                <label for="phone_number">Your Mobile Number</label>
                                <input type="tel" class="form-control" name="phone_number" id="phone_number" placeholder="Enter your cellphone number." data-error="Valid phone number is required." value="" maxlength="15" required>
                                <small class="form-text help-block with-errors"></small>
                            </div>
                        </div>
                    </div>

                    <div class="section-footer">
                        <div class="legal">You can opt out of text messages at any time; just reply “STOP.” Message frequency may vary. Message and data rates may apply.</div>
                    </div>

                    <a href="#" class="btn-cta btn-submit">Count me In!</a>

                    <div class="section-footer">
                        <div class="no-thanks"><a href="<?php echo $next_page; ?>">No thanks. Take me to the confirmation page.</a></div>
                    </div>

                    <input type="hidden" name="email_address" value="<?php echo $email; ?>">
                </form>
            </div>

        </div>
        <div class="bottom-overlay"></div>
    </section>
</main>

<?php
/* Include Footer */
include($_SERVER['DOCUMENT_ROOT'].'/includes/templates/footer.php');
/* End Include Footer */
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.3/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>
<script src="/assets/js/validator.js"></script>

<script>

    var next_page = '<?php echo $next_page; ?>';
    const hubspot_form = '953e0d4a-38ee-479b-8739-4023bf143a89';
    const hubspot_portal = '241957279';
    const hubspot_region = 'na2';

    var phone_number =  window.intlTelInput(document.querySelector("#phone_number"), {
        separateDialCode: true,
        hiddenInput: "full_number",
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js"
    });

    hbspt.forms.create({
        region: hubspot_region,
        portalId: hubspot_portal,
        formId: hubspot_form,
        onFormSubmitted: function($form) {
            window.location.href = next_page + '?phone_number='+$('input[name=phone_number]').val();
            console.log('HubSpot Form Submitted');
        }
    });

    $(document).ready(function() {

        $('.optin-form').validator().on('submit', function (e) {
            if (e.isDefaultPrevented()) {
                console.log('Form Has Errors');
            } else {
                e.preventDefault();
                $('input[name=phone]').val(phone_number.getNumber(intlTelInputUtils.numberFormat.E164));
                $('input[name=email]').val($('input[name=email_address]').val());

                $('#hsForm_'+hubspot_form).submit();
            }
        });

        $(".btn-submit").click(function(e) {
            e.preventDefault();
            $(".optin-form").submit();
        });

        // Restricts input for each element in the set of matched elements to the given inputFilter.
        (function($) {
            $.fn.inputFilter = function(inputFilter) {
                return this.on("input keydown keyup mousedown mouseup select contextmenu drop", function() {
                    if (inputFilter(this.value)) {
                        this.oldValue = this.value;
                        this.oldSelectionStart = this.selectionStart;
                        this.oldSelectionEnd = this.selectionEnd;
                    } else if (this.hasOwnProperty("oldValue")) {
                        this.value = this.oldValue;
                        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
                    } else {
                        this.value = "";
                    }
                });
            };
        }(jQuery));

        $("#phone_number").inputFilter(function(value) {
            return /^\d*$/.test(value); });

    });
</script>
</body>
</html><?php
include($_SERVER['DOCUMENT_ROOT'] . '/includes/application_bottom.php');
?>