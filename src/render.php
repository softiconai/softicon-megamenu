<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$almm_label = wp_kses_post( $attributes['label'] ?? '' );
if ( '' === trim( wp_strip_all_tags( $almm_label ) ) ) {
    return;
}

$almm_url   = esc_url( $attributes['url'] ?? '' );
$almm_panel = ALMM_Mega_Menu\block::panel( $attributes['menuSlug'] ?? '' );

// the item's own link is the page being viewed: the classes and aria-current core menu links get
$almm_current = $almm_url && ALMM_Mega_Menu\block::is_current( $attributes['url'] );
$almm_aria    = $almm_current ? ' aria-current="page"' : '';

// the label with the item's icon and badge, if it has them
$almm_text = ALMM_Mega_Menu\block::label( $attributes, $almm_label );

// no panel chosen yet, or it was deleted: a plain menu link, or nothing
if ( '' === $almm_panel ) {
    if ( $almm_url ) {
        printf(
            '<li %1$s><a class="wp-block-navigation-item__content" href="%2$s"%4$s>%3$s</a></li>',
            get_block_wrapper_attributes( array( 'class' => 'wp-block-navigation-item' . ( $almm_current ? ' current-menu-item' : '' ) ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() escapes
            $almm_url, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url() above
            $almm_text, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post() label, icon from the plugin's list, escaped badge
            $almm_aria // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup
        );
    }
    return;
}

$almm_config = ALMM_Mega_Menu\block::config( $attributes );
$almm_id     = wp_unique_id( 'almm-panel-' );

$almm_classes = array( 'wp-block-navigation-item', 'almm_item' );
if ( ! isset( $attributes['shadow'] ) || $attributes['shadow'] ) {
    $almm_classes[] = 'almm_shadow';
}
if ( 'link' === $almm_config['mobile'] ) {
    $almm_classes[] = 'almm_mobile_link';
}
$almm_animation = ALMM_Mega_Menu\block::animation( $attributes );
if ( 'fade-up' !== $almm_animation ) {
    $almm_classes[] = 'almm_anim_' . $almm_animation;
}
if ( $almm_current ) {
    $almm_classes[] = 'current-menu-item';
}
// a link in the panel is the page being viewed (it gets aria-current there)
if ( ALMM_Mega_Menu\block::mark_current( $almm_panel ) ) {
    $almm_classes[] = 'current-menu-ancestor';
}

$almm_wrapper = get_block_wrapper_attributes( array(
    'class'     => implode( ' ', $almm_classes ),
    'style'     => ALMM_Mega_Menu\block::style( $attributes, $almm_config ),
    // hex flags keep quotes and ampersands from breaking the attribute or JSON.parse
    'data-almm' => wp_json_encode( $almm_config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ),
) );

$almm_arrow = '<span class="almm_arrow" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none" focusable="false"><path d="M1.5 4L6 8l4.5-4" stroke="currentColor" stroke-width="1.5"></path></svg></span>';
?>
<li <?php echo $almm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() escapes ?>>
    <span class="almm_head">
        <?php if ( $almm_url ) : ?>
            <a class="wp-block-navigation-item__content almm_link" href="<?php echo $almm_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url() above ?>"<?php echo $almm_aria; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup ?>><?php echo $almm_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post() label, icon from the plugin's list, escaped badge ?></a>
            <?php /* translators: %s: the menu item's label */ ?>
            <button type="button" class="almm_toggle almm_toggle_arrow" aria-expanded="false" aria-controls="<?php echo esc_attr( $almm_id ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '%s submenu', 'softicon-mega-menu' ), wp_strip_all_tags( $almm_label ) ) ); ?>"><?php echo $almm_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup ?></button>
        <?php else : ?>
            <button type="button" class="wp-block-navigation-item__content almm_toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $almm_id ); ?>"><?php echo $almm_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post() label, icon from the plugin's list, escaped badge ?><?php echo $almm_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup ?></button>
        <?php endif; ?>
    </span>
    <div class="almm_panel" id="<?php echo esc_attr( $almm_id ); ?>">
        <?php echo $almm_panel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks ?>
    </div>
</li>
