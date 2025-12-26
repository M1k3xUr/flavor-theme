<?php
$author_id = get_the_author_meta('ID');

$flavor_social = [
    'twitter'   => get_the_author_meta('twitter', $author_id),
    'facebook'   => get_the_author_meta('facebook', $author_id),
    'instagram'   => get_the_author_meta('instagram', $author_id)
];
?>

<div class="author-social-icons">    
    <?php if($flavor_social['twitter']) : ?>
        <div>
            <a href="<?php echo esc_url($flavor_social['twitter']) ?>" target="_blank" class="social-icon twitter">
                <!-- Twitter SVG -->
                <svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53A4.48 4.48 0 0016 2a4.48 4.48 0 00-4.47 4.47c0 .35.04.7.12 1A12.94 12.94 0 013 3s-4 9 5 13a13.06 13.06 0 01-8 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
            </a>
        </div>
    <?php endif; ?>

    <?php if($flavor_social['facebook']) : ?>
        <div>
            <a href="<?php echo esc_url($flavor_social['facebook']) ?>" target="_blank" class="social-icon facebook">
                <!-- Facebook SVG -->
                <svg viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.5 9.9v-7h-2v-3h2v-2.3c0-2 1.2-3.1 3-3.1.9 0 1.8.1 1.8.1v2h-1c-1 0-1.3.6-1.3 1.2V12h2.3l-.4 3h-1.9v7A10 10 0 0022 12z"/></svg>
            </a>
        </div>
    <?php endif; ?>

    <?php if($flavor_social['instagram']) : ?>
        <div>
            <a href="<?php echo esc_url($flavor_social['instagram']) ?>" target="_blank" class="social-icon instagram">
                <!-- Instagram SVG -->
                <svg viewBox="0 0 24 24"><path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm10 2c1.7 0 3 1.3 3 3v10c0 1.7-1.3 3-3 3H7c-1.7 0-3-1.3-3-3V7c0-1.7 1.3-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.8-.9a1.1 1.1 0 11-2.2 0 1.1 1.1 0 012.2 0z"/></svg>
            </a>
        </div>
    <?php endif; ?>
</div>