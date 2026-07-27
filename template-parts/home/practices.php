<?php

$practices = [
    [
        'title' => 'Real Estate',
        'slug'  => 'real-estate',
        'icon'  => 'bi-buildings',
    ],
    [
        'title' => 'Civil Advisory and Litigation',
        'slug'  => 'civil-advisory-and-litigation',
        'icon'  => 'bi-lightbulb',
    ],
    [
        'title' => 'Intellectual Property',
        'slug'  => 'intellectual-property',
        'icon'  => 'bi-shield-check',
    ],
    [
        'title' => 'Labour & Employment',
        'slug'  => 'labour-employment',
        'icon'  => 'bi-people',
    ],
    [
        'title' => 'Maritime & Shipping',
        'slug'  => 'maritime-shipping',
        'icon'  => 'bi-water',
    ],
    [
        'title' => 'Legal Translation',
        'slug'  => 'legal-translation',
        'icon'  => 'bi-translate',
    ],
    [
        'title' => 'Mergers & Acquisitions',
        'slug'  => 'mergers-acquisitions',
        'icon'  => 'bi-intersect',
    ],
    [
        'title' => 'Banking',
        'slug'  => 'banking',
        'icon'  => 'bi-bank',
    ],
    [
        'title' => 'In-house Counseling',
        'slug'  => 'in-house-counseling',
        'icon'  => 'bi-briefcase',
    ],
    [
        'title' => 'Family Law',
        'slug'  => 'family-law',
        'icon'  => 'bi-heart',
    ],
    [
        'title' => 'Corporate Social Responsibility',
        'slug'  => 'corporate-social-responsibility',
        'icon'  => 'bi-heart-pulse',
    ],
    [
        'title' => 'Corporate Governance & Compliance',
        'slug'  => 'corporate-governance-compliance',
        'icon'  => 'bi-diagram-3',
    ],
    [
        'title' => 'Corporate and Private Equity',
        'slug'  => 'corporate-and-private-equity',
        'icon'  => 'bi-graph-up-arrow',
    ],
    [
        'title' => 'Commercial Arbitration',
        'slug'  => 'commercial-arbitration',
        'icon'  => 'bi-bank',
    ],
    [
        'title' => 'Inbound & Outbound Investment',
        'slug'  => 'inbound-outbound-investment',
        'icon'  => 'bi-globe2',
    ],
    [
        'title' => 'Tax',
        'slug'  => 'tax',
        'icon'  => 'bi-receipt',
    ],
    
];
?>

<section class="practices">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="practices-heading">
                    <h3><?php esc_html_e('Practices', 'gvlaw'); ?></h3>
                    <p>
                        <?php esc_html_e('With its wide range of practices GV Lawyers is capable of providing effective and timely transactional and dispute-handling assistance to domestic and foreign clients and business partners.', 'gvlaw'); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            <?php foreach ($practices as $practice) : ?>
                <?php
                $practice_page = get_page_by_path($practice['slug']);
                $practice_url = $practice_page
                    ? get_permalink($practice_page)
                    : home_url('/' . $practice['slug'] . '/');
                ?>

                <div class="col-3">
                    <div class="practices-item">
                        <a href="<?php echo esc_url($practice_url); ?>">
                            <div class="practices-icon" aria-hidden="true">
                                <i class="bi <?php echo esc_attr($practice['icon']); ?>"></i>
                            </div>

                            <div class="practices-content">
                                <h3><?php echo esc_html($practice['title']); ?></h3>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
