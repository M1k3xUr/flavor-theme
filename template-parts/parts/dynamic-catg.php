<?php
$flavorCategories = get_categories([
    'parent'    => 0,
    'hide_empty' => true,
    'order'     => 'ASC'
]);
// $current_cat = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
?>
<style>
    .home-filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .filter-btn {
        padding: 8px 14px;
        background: #eee;
        border-radius: 6px;
        text-decoration: none;
        color: #333;
        font-weight: 600;
        transition: 0.2s ease;
        border-radius: 999px;
    }

    .filter-btn:hover {
        background: #111;
        color: #fff;
        cursor: pointer;
    }

    .filter-btn.active {
        background: #111;
        color: #fff;
    }

</style>
<div class="home-filter-buttons">
    <!-- All Posts buttons -->
    <button class="filter-btn active" data-cat="0">
        <?php echo esc_html('All Posts', 'flavor'); ?>
    </button>

    <!-- Dynamic Category buttons -->
    <?php foreach($flavorCategories as $cat) : ?>
        <button class="filter-btn" data-cat="<?php echo $cat->term_id; ?>">
            <?php echo esc_html($cat->name, 'flavor'); ?>
        </button>
    <?php endforeach; ?>
</div>