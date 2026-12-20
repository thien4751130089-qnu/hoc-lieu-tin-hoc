<?php
/*
Plugin Name: Học liệu Tin học văn phòng – Thiện
Description: Hiển thị hai chương thực hành bằng shortcode [hoc_lieu_thien].
Version: 1.0
*/
defined( 'ABSPATH' ) || exit;
add_shortcode( 'hoc_lieu_thien', static function () {
    $content = file_get_contents( __DIR__ . '/noidung.html' );
    return str_replace( '"media/', '"' . esc_url( plugin_dir_url( __FILE__ ) . 'media/' ), $content );
} );
