<?php

$page_id = get_queried_object_id();

$heading = get_post_meta($page_id, 'gvlaw_about_intro_heading', true);
$heading = $heading ?: __('A Leading International Law Firm', 'gvlaw');

$email = get_post_meta($page_id, 'gvlaw_about_email', true);
$email = $email ?: 'info@gvlawyers.com.vn';

$hotline = get_post_meta($page_id, 'gvlaw_about_hotline', true);
$hotline = $hotline ?: '+84 (28) 3622 3555';

$profile_url = get_post_meta($page_id, 'gvlaw_about_profile_url', true);
$profile_url = $profile_url ?: get_template_directory_uri() . '/assets/file/GLOBAL-VIETNAM-LAWYERS-PROFILE-.EN_.final-7.2026.pdf';

/*
 * The page editor remains the source of truth. Its paragraphs are distributed
 * across the same three-column composition as the reference page.
 */
$content = trim(get_post_field('post_content', $page_id));

if (!$content) {
    $content = <<<'HTML'
<p><strong style="color:#DA1E48">GLOBAL VIETNAM LAWYERS (GV LAWYERS)</strong> is an independent Vietnamese law firm with an international outlook. Our lawyers combine deep local knowledge with the commercial awareness needed to support clients in a fast-changing market.</p>

<p>Our Board of Partners includes Mr. Nguyen Gia Huy Chuong – a Managing Partner, and Mr. Luong Van Ly – a Senior Advisor and other Partners such as Mr. Dinh Quang Thuan, Mr. Tran Thanh Tung, Mr. Hoang Quoc Nhat Trung, and Mrs. Dang Phuong Le. Those who are respected lawyers and advisors and are highly recommended in demand legal practice areas for their contributions to the great success of so many clients over the past 20 years. In addition, Mr. Luong Van Ly is a veteran government official and incumbent arbitrator at the Vietnam International Arbitration Center.</p>

<p>Our legal staff consists of more than 60 Senior Associates, Associates and Para-Legal Officers altogether. It is growing fast given the increasing demand for our service. Our Partners, Senior Associates and Associates are seasoned attorneys-at-law while our Para-Legal Officers are graduates from law schools, to be approved as qualified attorneys-at-law by the Ministry of Justice and the National Bar Association in accordance with the laws. Such pooling together of senior and junior staff is the best blessing a law firm may be granted. It enables us to couple wisdom and impetuosity, experience and innovation, subtleness and aggressiveness for our clients’ best gratification. GV Lawyers is operating across the country, mainly from its 02 offices in Ho Chi Minh-City and Ha Noi.</p>

<p>To accompany the rapid economic expansion and meet the expectations of a growing and diversifying clientele GV Lawyers’ range of practices covers both Transaction and Litigation in as diversified matters as Tax, Labour & Employment, Merger & Acquisition, Real Estate, infrastructure, Marine & Shipping, <a href="">Intellectual Property</a>, Trade, Investment, Education, Civil Matters to name a few.</p>

<p>We are strongly committed to serving our clients, both local and foreign, with the best expertise in Viet Nam’s laws and in line with the globally accepted standards of involvement, professionalism, and moral probity. Our ultimate target is making Viet Nam a safer place for them to make money. To our business partners we pledge loyal and long-term cooperation in order to achieve the jointly determined targets.</p>

<p>We are proud of the professional achievements of each member of our team and trust that we are the best advisors and counsels you may have.</p>
<p>For further information on how we can assist you, please contact us at:</p>
HTML;
}

$content_html = apply_filters('the_content', $content);
?>

<section class="about-intro" aria-labelledby="about-intro-title">
    <div class="container">
        <div class="about-intro__flow">
            <header class="about-intro__lead">
                <h2 id="about-intro-title"><?php echo esc_html($heading); ?></h2>
                <span class="about-intro__rule" aria-hidden="true"></span>
            </header>

            <div class="about-intro__copy">
                <?php echo wp_kses_post($content_html); ?>
            </div>

            <aside class="about-intro__actions" aria-label="<?php esc_attr_e('Contact GV Lawyers', 'gvlaw'); ?>">
                <a class="about-intro__action" href="mailto:<?php echo esc_attr(antispambot($email)); ?>">
                    <i class="bi bi-envelope-paper" aria-hidden="true"></i>
                    <span><strong><?php esc_html_e('E-mail', 'gvlaw'); ?></strong><?php echo esc_html(antispambot($email)); ?></span>
                </a>

                <a class="about-intro__action" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $hotline)); ?>">
                    <i class="bi bi-telephone" aria-hidden="true"></i>
                    <span><strong><?php esc_html_e('Hotline', 'gvlaw'); ?></strong><?php echo esc_html($hotline); ?></span>
                </a>

                <a class="about-intro__action" href="<?php echo esc_url($profile_url); ?>" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>
                    <span><strong><?php esc_html_e('Download GVL Profile', 'gvlaw'); ?></strong><?php esc_html_e('Download now', 'gvlaw'); ?></span>
                </a>
            </aside>
        </div>
    </div>
</section>
