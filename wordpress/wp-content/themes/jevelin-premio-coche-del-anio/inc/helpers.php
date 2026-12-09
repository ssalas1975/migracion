<?php
/**
 * Header Logo
 */
if( !function_exists('jevelin_header_logo') ) :
    function jevelin_header_logo() {
        if( jevelin_option( 'logo_status', true ) ) :

            $standard_logo = jevelin_option_image('logo');
            $has_dynamic_logo = false;

            $actual_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            $re = '/http(.+?)\\/\\/(.+?)\\/(.+?)\\//m';
            preg_match_all($re, $actual_link, $matches, PREG_SET_ORDER, 0);
            if($matches[0][3]) :
              $q = new WP_Query(
                array(
                  'fields' => 'ids',
                  'name'=>'logo-'.$matches[0][3],
                  'post_type' =>'attachment',
                  'post_status' => 'inherit',
                  'ignore_sticky_posts' => true,
                  'posts_per_page' => 1
                )
              );
              $attid = $q->posts[0];

              $dinamic_logo = wp_get_attachment_image_url($attid);
              if( $dinamic_logo ) {
                  $standard_logo = $dinamic_logo;
                  $has_dynamic_logo = true;
              }

              $re = '/(.+?)\\/wp-content/m';
              $subst = '';
              $result = preg_replace($re, $subst, $standard_logo);
              $standard_logo = '/wp-content'.$result;


            endif;

            /* Use Jevelin Logo if Logo is not uploaded */
            if( !$standard_logo ) :
                $standard_logo = get_template_directory_uri().'/img/logo.png';
            endif;

            $sticky_logo = $has_dynamic_logo ? $standard_logo : (( jevelin_option_image('logo_sticky') ) ? jevelin_option_image('logo_sticky') : $standard_logo);
            $light_logo = ( jevelin_option_image('logo_light') ) ? jevelin_option_image('logo_light') : $standard_logo;
            $logo_link = home_url( '/' );

            $title_val = jevelin_option('logo_title');
            $title = ( isset( $title_val['logo_title'] ) ) ? esc_attr( $title_val['logo_title'] ) : 'off';
    		$title_atts = jevelin_get_picker( $title_val );

            if( jevelin_logo_height() && jevelin_logo_height() != 'auto' ) :
                $height = ' height="'.str_replace("px", "", jevelin_logo_height() ).'"';
            else :
                $height = '';
            endif;
        ?>
            <div class="header-logo sh-group-equal">
                <a href="<?php echo esc_url( $logo_link ); ?>" class="header-logo-container sh-table-small">
                    <div class="sh-table-cell">

                        <img class="sh-standard-logo" src="<?php echo esc_url( $standard_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"<?php echo esc_attr( $height ); ?> />
                        <img class="sh-sticky-logo" src="<?php echo esc_url( $sticky_logo ); ?>" alt="<?php echo get_bloginfo( 'name' ); ?>"<?php echo esc_attr( $height ); ?> />
                        <img class="sh-light-logo" src="<?php echo esc_url( $light_logo ); ?>" alt="<?php echo get_bloginfo( 'name' ); ?>"<?php echo esc_attr( $height ); ?> />

                    </div>
                </a>
                <?php if( $title == 'on' && isset( $title_atts['logo_title_value'] ) && $title_atts['logo_title_value'] ) : ?>
                    <div id="header-logo-title" class="sh-heading-font">
                        <div class="header-logo-title-alignment">
                            <?php echo ( $title_atts['logo_title_value'] ); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

    <?php endif; }
endif;
