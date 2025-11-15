<?php
/*
Plugin Name: Custom Elementor Multilingual Text and Font
Description: Provides a custom Elementor Text Widget with separate inputs for Korean and Thai, and applies custom fonts via body class. (Standalone: No other multilingual plugin required)
Version: 1.2
Author: Gemini AI Assistant
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// ----------------------------------------------------------------------
// 1. Standalone Language Control: Set current language based on URL query
// ----------------------------------------------------------------------

/**
 * URL 쿼리 파라미터(lang=ko/th)에 따라 현재 로케일을 결정합니다.
 * 이 함수는 위젯 및 폰트 적용 로직에서 사용됩니다.
 */
function custom_get_current_lang_code() {
    $allowed_langs = ['ko', 'th', 'km'];
    // 기본 언어는 한국어로 설정
    $lang_code = 'ko';

    // URL 쿼리에서 언어 코드 확인
    if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], $allowed_langs ) ) {
        $lang_code = sanitize_text_field( $_GET['lang'] );
    }

    // 워드프레스 로케일 형식으로 변환 (ko_KR, th, km_KH)
    $locales = [
        'ko' => 'ko_KR',
        'th' => 'th',
        'km' => 'km_KH'
    ];
    return isset($locales[$lang_code]) ? $locales[$lang_code] : 'ko_KR';
}

/**
 * 워드프레스의 기본 로케일 설정을 오버라이드하여 언어 관련 함수들이 작동하도록 합니다.
 */
function custom_override_locale( $locale ) {
    // 관리자 페이지는 제외 (관리자 언어 충돌 방지)
    if ( is_admin() ) {
        return $locale;
    }
    $current_locale = custom_get_current_lang_code();
    return $current_locale;
}
add_filter( 'locale', 'custom_override_locale' );


// ----------------------------------------------------------------------
// 2. Font Integration (Body Class & Enqueue Styles)
// ----------------------------------------------------------------------

/**
 * 현재 언어(ko 또는 th)에 맞는 클래스(lang-ko/lang-th)를 <body> 태그에 추가합니다.
 */
function custom_lang_font_add_body_class( $classes ) {
    $locale = custom_get_current_lang_code(); 
    $lang_code = substr( $locale, 0, 2 );
    $classes[] = 'lang-' . $lang_code; 
    return $classes;
}
add_filter( 'body_class', 'custom_lang_font_add_body_class' );

/**
 * 폰트 지정을 위한 style.css 파일을 프론트엔드에 로드합니다.
 */
function custom_lang_font_enqueue_styles() {
    wp_enqueue_style(
        'custom-lang-font-style',
        plugin_dir_url( __FILE__ ) . 'style.css',
        [],
        '1.2'
    );
}
add_action( 'wp_enqueue_scripts', 'custom_lang_font_enqueue_styles' );


// ----------------------------------------------------------------------
// 3. Elementor Widgets Integration
// ----------------------------------------------------------------------

if ( did_action( 'elementor/loaded' ) ) {
    // 위젯 파일 로드
    require_once plugin_dir_path( __FILE__ ) . 'elementor-text-widget.php'; 
    require_once plugin_dir_path( __FILE__ ) . 'elementor-widget.php'; 
    
    function custom_lang_font_register_elementor_widgets( $widgets_manager ) {
        // 텍스트 위젯 등록
        $widgets_manager->register( new \CustomLangFont\Widgets\Custom_Text_Widget() );
        // 언어 전환 위젯 등록
        $widgets_manager->register( new \CustomLangFont\Widgets\Language_Switcher_Widget() ); 
    }
    add_action( 'elementor/widgets/register', 'custom_lang_font_register_elementor_widgets' );
}