<?php
/**
 * Tutor Course Certificate Widget
 *
 * @package tutor-pnks-widgets
 * @since 1.0.6
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

if ( ! class_exists( 'PNKS_Tutor_Course_Certificate_Widget' ) ) {
    class PNKS_Tutor_Course_Certificate_Widget extends \Elementor\Widget_Base {

        public function get_name() {
            return 'tutor_course_certificate';
        }

        public function get_title() {
            return esc_html__( 'Tutor Course Certificate', 'tutor-pnks-widgets' );
        }

        public function get_icon() {
            return 'eicon-check';
        }

        public function get_categories() {
            return [ 'wp71-by-pnks' ];
        }
        
        protected function register_controls() {
            // Content Tab
            $this->start_controls_section(
                'content_section',
                [
                    'label' => esc_html__( 'Certificate Settings', 'tutor-pnks-widgets' ),
                    'tab' => Controls_Manager::TAB_CONTENT,
                ]
            );

            $this->add_control(
                'course_id',
                [
                    'label' => esc_html__( 'Course ID', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::NUMBER,
                    'placeholder' => esc_html__( 'Enter Course ID', 'tutor-pnks-widgets' ),
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );

            $this->add_control(
                'icon',
                [
                    'label' => esc_html__( 'Icon', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::ICONS,
                    'default' => [
                        'value' => 'eicon-check',
                        'library' => 'eicon',
                    ],
                ]
            );
            
            $this->add_control(
                'text',
                [
                    'label' => esc_html__( 'Certificate Text', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => esc_html__( 'Certificate of completion', 'tutor-pnks-widgets' ),
                    'placeholder' => esc_html__( 'e.g., Certificate of completion', 'tutor-pnks-widgets' ),
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );

            $this->add_responsive_control(
                'icon_spacing',
                [
                    'label' => esc_html__( 'Icon Spacing', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [ 'min' => 0, 'max' => 50, ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-certificate .tutor-pnks-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            
            $this->end_controls_section();

            // Style Tab
            $this->start_controls_section(
                'style_section',
                [
                    'label' => esc_html__( 'Certificate Style', 'tutor-pnks-widgets' ),
                    'tab' => Controls_Manager::TAB_STYLE,
                ]
            );
            
            $this->add_responsive_control(
                'icon_size',
                [
                    'label' => esc_html__( 'Icon Size', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [ 'min' => 0, 'max' => 100, ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-certificate .tutor-pnks-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .tutor-pnks-certificate .tutor-pnks-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            
            $this->add_control(
                'icon_color',
                [
                    'label' => esc_html__( 'Icon Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-certificate .tutor-pnks-icon' => 'color: {{VALUE}};',
                    ],
                ]
            );
            
            $this->add_control(
                'text_color',
                [
                    'label' => esc_html__( 'Text Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-certificate .tutor-pnks-text' => 'color: {{VALUE}};',
                    ],
                ]
            );
            
            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'text_typography',
                    'label' => esc_html__( 'Text Typography', 'tutor-pnks-widgets' ),
                    'selector' => '{{WRAPPER}} .tutor-pnks-certificate .tutor-pnks-text',
                ]
            );

            $this->end_controls_section();
        }

        protected function render() {
            $settings = $this->get_settings_for_display();
            $course_id = $settings['course_id'];

            if ( empty( $course_id ) ) {
                if ( is_singular( 'courses' ) ) {
                    $course_id = get_the_ID();
                } else {
                    return;
                }
            }

            // Check if the course has a certificate template set.
            $has_certificate = get_post_meta( $course_id, 'tutor_course_certificate_template', true );

            if ( ! empty( $has_certificate ) && 'none' !== $has_certificate ) {
                echo '<div class="tutor-pnks-certificate">';
                
                if ( ! empty( $settings['icon']['value'] ) ) {
                    echo '<span class="tutor-pnks-icon">';
                    Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
                    echo '</span>';
                }
                
                if ( ! empty( $settings['text'] ) ) {
                    echo '<span class="tutor-pnks-text">' . esc_html( $settings['text'] ) . '</span>';
                }
                
                echo '</div>';
            }
        }
    }
}