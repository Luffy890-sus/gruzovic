<?

/**
 * Template Name: why
 * Template Post Type: post
 */

get_header();

?>

<?

$why_query = new WP_Query(
    [
        'post_type' => 'post',
    ]
)

?>

<? while($why_query->have_posts()): ?>
<? $why_query->the_post(); ?>

<? if (get_page_template_slug() === 'page/why.php'): ?>


<div class="why">
        <div class="container">
            <h2><?= the_title() ?></h2>
            <div class="why__wrapper">
                <?= the_content(); ?>
            </div>
        </div>
</div>

<? endif; ?>
<? endwhile; ?>
