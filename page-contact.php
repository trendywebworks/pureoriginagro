<?php 
/* Template Name: Contact */
get_header(); 
?>

<section class="contact-hero">
    <div class="hero-media"></div>
    <div class="wrap contact-hero-copy reveal">
    <div class="micro">Contact Pure Origin Agro</div>
    <h1>Let's start a clear<br><em>export conversation.</em></h1>
    <p>Share your ingredient requirement, target market, and expected volume. Our team will respond with practical
        next steps and export-ready support.</p>
    </div>
</section>
<section class="contact-main" id="contact-form">
    <div class="wrap contact-layout">
    <div class="contact-panel reveal">
        <div class="label">Send an enquiry</div>
        <h2 class="heading">Tell us what<br><em>you need.</em></h2>
        <div class="contact-form">
            <?php echo apply_shortcodes( '[contact-form-7 id="247e679" title="Contact form 1"]' ); ?>
        </div>
    </div>
    <aside class="contact-details reveal">
        <div class="label">Contact details</div>
        <h2>Speak with our team.</h2>
        <p>Contact our directors for business enquiries or our sales executive for product requirements and bulk quotes.</p>
        <div class="detail-list">
        <div><span>Directors</span>
            <p>Sanjay Kumar &amp; Simranjit Kaur</p>
            <p><a href="tel:+919425268956">+91-94252 68956</a></p>
            <a href="mailto:md@pureoriginagro.com">md@pureoriginagro.com</a>
        </div>
        <div><span>Sales Executive</span>
            <p>Amarjeet Singh Gill</p>
            <p><a href="tel:+919878506955">+91-98785 06955</a></p>
            <a href="mailto:sales@pureoriginagro.com">sales@pureoriginagro.com</a>
        </div>
        <div><span>Office</span>
            <p>Sun Hairtez Suncity A201, Shyama Prasad Mukarji Ward, Jagdalpur, Bastar, Chhattisgarh, 494001</p>
        </div>
        <div><span>Hours</span>
            <p>Monday to Saturday · 10:00 AM - 6:00 PM IST</p>
        </div>
        </div>
    </aside>
    </div>
</section>
<section class="contact-strip">
    <div class="wrap reveal">
    <div>
        <div class="label">Fast route</div>
        <h2>Need a bulk quote?</h2>
    </div><a class="btn btn-outline" href="mailto:sales@pureoriginagro.com">Email us now <b>↗</b></a>
    </div>
</section>

<?php get_footer(); ?>
