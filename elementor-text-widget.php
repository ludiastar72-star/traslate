<?php
namespace CustomLangFont\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Custom_Text_Widget extends Widget_Base {

    public function get_name() {
        return 'custom_multilang_text';
    }

    public function get_title() {
        return esc_html__( 'Custom Multilang Text (KO/TH/KM)', 'custom-lang-font' );
    }

    public function get_icon() {
        return 'eicon-text-area';
    }

    public function get_categories() {
        return [ 'general' ];
    }
    
    protected function _register_controls() {
        
        // ----------------- CONTENT TAB -----------------
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Language Content', 'custom-lang-font' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // --- 한국어 텍스트 입력 필드 ---
        $this->add_control(
            'text_ko',
            [
                'label' => '🇰🇷 ' . esc_html__( 'Korean Text', 'custom-lang-font' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__( '여기에 한국어 텍스트를 입력하세요.', 'custom-lang-font' ),
            ]
        );

        // --- 태국어 텍스트 입력 필드 ---
        $this->add_control(
            'text_th',
            [
                'label' => '🇹🇭 ' . esc_html__( 'Thai Text', 'custom-lang-font' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__( 'ใส่ข้อความภาษาไทยที่นี่', 'custom-lang-font' ),
            ]
        );

        // --- 캄보디아어 텍스트 입력 필드 ---
        $this->add_control(
            'text_km',
            [
                'label' => '🇰🇭 ' . esc_html__( 'Cambodian Text', 'custom-lang-font' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__( 'បញ្ចូលអត្ថបទភាសាខ្មែរនៅទីនេះ។', 'custom-lang-font' ),
            ]
        );

        $this->end_controls_section();
        
        // ----------------- STYLE TAB -----------------
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Text Style', 'custom-lang-font' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__( 'Text Color', 'custom-lang-font' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .custom-multilang-text-output' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .custom-multilang-text-output',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * 프론트엔드 렌더링 (출력)
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // custom-lang-font.php 파일의 함수를 사용하여 현재 언어 코드를 가져옵니다.
        $current_locale = substr( custom_get_current_lang_code(), 0, 2 );

        $output_text = '';

        if ( 'ko' === $current_locale ) {
            // 현재 언어가 한국어일 때 한국어 텍스트 출력
            $output_text = $settings['text_ko'];
        } elseif ( 'th' === $current_locale ) {
            // 현재 언어가 태국어일 때 태국어 텍스트 출력
            $output_text = $settings['text_th'];
        } elseif ( 'km' === $current_locale ) {
            // 현재 언어가 캄보디아어일 때 캄보디아어 텍스트 출력
            $output_text = $settings['text_km'];
        }

        // 최종 텍스트 출력
        echo '<div class="elementor-text-editor custom-multilang-text-output">';
        // WYSIWYG 콘텐츠를 안전하게 출력
        echo $this->parse_text_editor( $output_text );
        echo '</div>';
    }
}