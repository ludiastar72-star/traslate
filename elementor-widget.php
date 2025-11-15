<?php
namespace CustomLangFont\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Language_Switcher_Widget extends Widget_Base {

    public function get_name() {
        return 'custom_language_switcher';
    }

    public function get_title() {
        return esc_html__( 'Custom Language Switcher (KO/TH/KM)', 'custom-lang-font' );
    }

    public function get_icon() {
        return 'eicon-global';
    }

    public function get_categories() {
        return [ 'general' ];
    }
    
    /**
     * 현재 URL에 lang 쿼리 매개변수를 추가/수정하는 함수
     */
    protected function get_lang_switch_url( $lang_code ) {
        // 워드프레스에서 현재 URL을 가져옵니다.
        $current_url = home_url( add_query_arg( null, null ) );
        
        $parsed_url = parse_url( $current_url );
        $query_params = [];
        
        if ( isset( $parsed_url['query'] ) ) {
            parse_str( $parsed_url['query'], $query_params );
        }
        
        // 'lang' 매개변수를 원하는 언어로 설정
        $query_params['lang'] = $lang_code;
        
        // 새로운 쿼리 문자열을 생성
        $new_query = http_build_query( $query_params );
        
        // 쿼리를 제외한 URL 부분 재구성
        $base_url = (isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : '') . 
                    (isset($parsed_url['host']) ? $parsed_url['host'] : '') . 
                    (isset($parsed_url['path']) ? $parsed_url['path'] : '');
                    
        return $base_url . '?' . $new_query;
    }


    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // custom-lang-font.php 파일의 함수를 사용하여 현재 언어 코드를 가져옵니다.
        $current_locale = substr( custom_get_current_lang_code(), 0, 2 );

        ?>
        <div class="custom-language-switcher-wrapper" style="text-align: <?php echo esc_attr( $settings['alignment'] ); ?>;">
            <a href="<?php echo esc_url( $this->get_lang_switch_url( 'ko' ) ); ?>" class="lang-switch-link <?php echo ( 'ko' === $current_locale ) ? 'active' : ''; ?>">
                🇰🇷 한국어
            </a>
            <span class="separator"> | </span>
            <a href="<?php echo esc_url( $this->get_lang_switch_url( 'th' ) ); ?>" class="lang-switch-link <?php echo ( 'th' === $current_locale ) ? 'active' : ''; ?>">
                🇹🇭 ไทย (Thai)
            </a>
            <span class="separator"> | </span>
            <a href="<?php echo esc_url( $this->get_lang_switch_url( 'km' ) ); ?>" class="lang-switch-link <?php echo ( 'km' === $current_locale ) ? 'active' : ''; ?>">
                🇰🇭 ខ្មែរ (Khmer)
            </a>
        </div>
        <?php
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__( 'Language Switcher Settings', 'custom-lang-font' ),
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => esc_html__( 'Alignment', 'custom-lang-font' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'custom-lang-font' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'custom-lang-font' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'custom-lang-font' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'toggle' => true,
            ]
        );

        $this->end_controls_section();
    }
}