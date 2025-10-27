<?

/**
 * Template Name: home
 */

 get_header();
?>

<div class="header__content">
        <? 
        wp_nav_menu(
            [
                'theme_location' => 'menu-icon',
                'menu_class'     => 'social',
                'container'      => false,
            ]
        )
        ?>
        <div class="container">
            <div class="header__content-wrapper">
                <div class="text">
                    <h1><?= the_title(); ?></h1>
                    <?= the_content() ?>
                </div>
                <div class="header__content-image"><?= the_post_thumbnail() ?></div>
            </div>
        </div>
    </div>





    <? require get_template_directory() . '/page/why.php' ?>