<?php
/**
 * Tutor Course Topic Count Widget
 *
 * @package tutor-pnks-widgets
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

if ( ! class_exists( 'PNKS_Tutor_Course_Topic_Count_Widget' ) ) {
    class PNKS_Tutor_Course_Topic_Count_Widget extends \Elementor\Widget_Base {

        public function get_name() {
            return 'tutor_course_topic_count';
        }

        public function get_title() {
            return esc_html__( 'Tutor Course Topic Count', 'tutor-pnks-widgets' );
        }

        public function get_icon() {
            return 'eicon-document-file';
        }

        public function get_categories() {
            return [ 'wp71-by-pnks' ];
        }
        
        protected function register_controls() {
            // Content Tab
            $this->start_controls_section(
                'content_section',
                [
                    'label' => esc_html__( 'Topic Count Settings', 'tutor-pnks-widgets' ),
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
                        'value' => 'eicon-document-file',
                        'library' => 'eicon',
                    ],
                ]
            );
            
            $this->add_control(
                'prefix_text',
                [
                    'label' => esc_html__( 'Prefix Text', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => esc_html__( '', 'tutor-pnks-widgets' ),
                    'placeholder' => esc_html__( 'e.g., Topics:', 'tutor-pnks-widgets' ),
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );
            
            $this->add_control(
                'suffix_text',
                [
                    'label' => esc_html__( 'Suffix Text', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => esc_html__( '', 'tutor-pnks-widgets' ),
                    'placeholder' => esc_html__( 'e.g., Topics', 'tutor-pnks-widgets' ),
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );
            
            $this->end_controls_section();

            // Style Tab
            $this->start_controls_section(
                'style_section',
                [
                    'label' => esc_html__( 'Topic Count Style', 'tutor-pnks-widgets' ),
                    'tab' => Controls_Manager::TAB_STYLE,
                ]
            );
            
            $this->add_responsive_control(
                'icon_spacing',
                [
                    'label' => esc_html__( 'Icon Spacing', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 50,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            
            $this->add_responsive_control(
                'icon_size',
                [
                    'label' => esc_html__( 'Icon Size', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            
            $this->add_responsive_control(
                'icon_vertical_position',
                [
                    'label' => esc_html__( 'Adjust Vertical Position', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%' ],
                    'range' => [
                        'px' => [
                            'min' => -50,
                            'max' => 50,
                        ],
                        '%' => [
                            'min' => -100,
                            'max' => 100,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-icon i' => 'transform: translateY({{SIZE}}{{UNIT}});',
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-icon svg' => 'transform: translateY({{SIZE}}{{UNIT}});',
                    ],
                ]
            );

            $this->add_control(
                'icon_color',
                [
                    'label' => esc_html__( 'Icon Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-icon' => 'color: {{VALUE}};',
                    ],
                ]
            );
            
            $this->add_control(
                'label_color',
                [
                    'label' => esc_html__( 'Label Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-prefix' => 'color: {{VALUE}};',
                    ],
                ]
            );
            
            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'label_typography',
                    'label' => esc_html__( 'Label Typography', 'tutor-pnks-widgets' ),
                    'selector' => '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-prefix',
                ]
            );

            $this->add_control(
                'value_color',
                [
                    'label' => esc_html__( 'Value Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-number' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'value_typography',
                    'label' => esc_html__( 'Value Typography', 'tutor-pnks-widgets' ),
                    'selector' => '{{WRAPPER}} .tutor-pnks-topic-count .tutor-pnks-number',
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
            
            // ใช้ WP_Query เพื่อดึงจำนวน Topic ทั้งหมด
            $args = array(
                'post_type'      => 'topics',
                'post_parent'    => $course_id,
                'posts_per_page' => -1,
                'fields'         => 'ids',
            );
            
            $topic_query = new \WP_Query( $args );
            $topic_count = $topic_query->found_posts;

            if ( is_numeric( $topic_count ) ) {
                echo '<div class="tutor-pnks-topic-count">';
                
                if ( ! empty( $settings['icon']['value'] ) ) {
                    echo '<span class="tutor-pnks-icon">';
                    Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
                    echo '</span>';
                }
                
                if ( ! empty( $settings['prefix_text'] ) ) {
                    echo '<span class="tutor-pnks-prefix">' . esc_html( $settings['prefix_text'] ) . '</span>';
                }
                
                echo '<span class="tutor-pnks-number">' . esc_html( $topic_count ) . '</span>';
                
                if ( ! empty( $settings['suffix_text'] ) ) {
                    echo '<span class="tutor-pnks-suffix">' . esc_html( $settings['suffix_text'] ) . '</span>';
                }
                
                echo '</div>';
            }
        }
    }
}