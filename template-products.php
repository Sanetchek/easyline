<?php
/**
 * Template Name: Products
 */

 get_header();
 ?>

<main id="main" class="content-page" tabindex="-1">
    <div class="container">
        <div class="row">
            <?php get_sidebar(); ?>
            <div class="col-md-10 col-xs-12">
                <div class="products-page">
                    <section class="breadcrumbs">
                        <ul class="list-unstyled breadcrumbs__list" itemscope=""
                            itemtype="http://schema.org/BreadcrumbList">
                            <li class="breadcrumbs__item" itemprop="itemListElement" itemscope=""
                                itemtype="http://schema.org/ListItem">
                                <a href="<?php echo esc_url( home_url() ); ?>" class="breadcrumbs__link" itemscope=""
                                    itemtype="http://schema.org/Thing" itemprop="item">
                                    <span class="breadcrumbs__name"
                                        itemprop="name"><?php $home_title = get_the_title( get_option('page_on_front') ); echo esc_html( $home_title ); ?></span>
                                </a>
                                >
                            </li>

                            <li class="current breadcrumbs__item">
                                <span><?php echo the_title(); ?></span>
                            </li>
                        </ul><!-- .breadcrumbs -->
                    </section>

                    <div class="content">
                        <h1><?php the_title(); ?></h1>
                        <div class="desc">
                            <?php the_post(); the_content(); ?>
                        </div>
                        <?php
                        $image    = get_field( 'image', $post->ID );
                        $image_id = easyline_attachment_id( $image );
                        $full_src = $image_id > 0 ? easyline_image_src( $image_id, 'full' ) : null;
                        $full_url = is_array( $full_src ) ? $full_src[0] : '';

                        if ( $image_id > 0 ) {
                            ?>
                        <div class="image-products">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table__title"><?php the_excerpt(); ?></div>
                                    </div>

                                    <div class="col-md-12">
                                        <a class="popup" href="<?php echo esc_url( $full_url ); ?>">
                                            <?php
                                            echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                $image_id,
                                                array( 1200, 0 ),
                                                array(
                                                    'id'       => 'popup_img1',
                                                    'alt'      => get_the_title(),
                                                    'loading'  => 'lazy',
                                                    'decoding' => 'async',
                                                )
                                            );
                                            ?>
                                        </a>

                                        <button type="button" class="zoom" aria-label="<?php echo esc_attr__( 'Zoom product image', 'easyline' ); ?>">
                                            <span class="zoom__text"><?php echo esc_html( (string) get_field( 'zoom_text', $post->ID ) ); ?></span>
                                            <?php
                                            $zoom_search_id = easyline_attachment_id( get_field( 'zoom_search', $post->ID ) );
                                            if ( $zoom_search_id > 0 ) {
                                                echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                    $zoom_search_id,
                                                    array( 48, 0 ),
                                                    array(
                                                        'class'    => 'zoom__search',
                                                        'alt'      => '',
                                                        'loading'  => 'lazy',
                                                        'decoding' => 'async',
                                                    )
                                                );
                                            }
                                            ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                        <div class="table">
                            <?php
                            $color_table_id  = easyline_attachment_id( get_field( 'color_table_image', $post->ID ) );
                            $color_table_src = $color_table_id > 0 ? easyline_image_src( $color_table_id, 'full' ) : null;
                            $color_table_url = is_array( $color_table_src ) ? $color_table_src[0] : '';
                            if ( $color_table_id > 0 ) {
                                ?>
                            <a class="popup" href="<?php echo esc_url( $color_table_url ); ?>">
                                <?php
                                echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    $color_table_id,
                                    array( 1200, 0 ),
                                    array(
                                        'id'       => 'popup_img',
                                        'alt'      => __( 'Product nutrition table', 'easyline' ),
                                        'loading'  => 'lazy',
                                        'decoding' => 'async',
                                    )
                                );
                                ?>
                            </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>