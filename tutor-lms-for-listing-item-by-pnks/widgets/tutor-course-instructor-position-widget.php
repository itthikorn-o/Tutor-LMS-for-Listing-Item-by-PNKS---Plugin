<?php
/**
 * Tutor Course Instructor & Position Widget
 *
 * @package tutor-pnks-widgets
 * @since 1.0.5
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

if ( ! class_exists( 'PNKS_Tutor_Course_Instructor_Position_Widget' ) ) {
    class PNKS_Tutor_Course_Instructor_Position_Widget extends \Elementor\Widget_Base {

        public function get_name() {
            return 'tutor_course_instructor_position';
        }

        public function get_title() {
            return esc_html__( 'Tutor Course Instructor & Position', 'tutor-pnks-widgets' );
        }

        public function get_icon() {
            return 'eicon-user-circle-o';
        }

        public function get_categories() {
            return [ 'wp71-by-pnks' ];
        }
        
        protected function register_controls() {
            // Content Tab
            $this->start_controls_section(
                'content_section',
                [
                    'label' => esc_html__( 'Instructor Settings', 'tutor-pnks-widgets' ),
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
                'avatar_position',
                [
                    'label' => esc_html__( 'Avatar Position', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::CHOOSE,
                    'options' => [
                        'left' => [
                            'title' => esc_html__( 'Left', 'tutor-pnks-widgets' ),
                            'icon' => 'eicon-h-align-left',
                        ],
                        'right' => [
                            'title' => esc_html__( 'Right', 'tutor-pnks-widgets' ),
                            'icon' => 'eicon-h-align-right',
                        ],
                        'top' => [
                            'title' => esc_html__( 'Top', 'tutor-pnks-widgets' ),
                            'icon' => 'eicon-v-align-top',
                        ],
                        'bottom' => [
                            'title' => esc_html__( 'Bottom', 'tutor-pnks-widgets' ),
                            'icon' => 'eicon-v-align-bottom',
                        ],
                    ],
                    'default' => 'left',
                    'toggle' => false,
                    'prefix_class' => 'pnks-avatar-position-',
                ]
            );

            $this->add_control(
                'show_avatar',
                [
                    'label' => esc_html__( 'Show Avatar', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SWITCHER,
                    'default' => 'yes',
                ]
            );

            $this->add_control(
                'show_name',
                [
                    'label' => esc_html__( 'Show Name', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SWITCHER,
                    'default' => 'yes',
                ]
            );

            $this->add_control(
                'show_position',
                [
                    'label' => esc_html__( 'Show Position', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SWITCHER,
                    'default' => 'yes',
                ]
            );
            
            $this->end_controls_section();

            // Style Tab
            $this->start_controls_section(
                'style_section',
                [
                    'label' => esc_html__( 'Instructor Style', 'tutor-pnks-widgets' ),
                    'tab' => Controls_Manager::TAB_STYLE,
                ]
            );

            $this->add_control(
                'avatar_size',
                [
                    'label' => esc_html__( 'Avatar Size', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%' ],
                    'range' => [
                        'px' => [ 'min' => 20, 'max' => 200, ],
                        '%' => [ 'min' => 10, 'max' => 100, ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .pnks-instructor-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_responsive_control(
                'avatar_space',
                [
                    'label' => esc_html__( 'Spacing between Avatar and Text', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px' ],
                    'range' => [
                        'px' => [ 'min' => 0, 'max' => 50, ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}}.pnks-avatar-position-left .pnks-instructor-wrapper' => 'display: flex; align-items: center;',
                        '{{WRAPPER}}.pnks-avatar-position-left .pnks-instructor-avatar' => 'margin-right: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}}.pnks-avatar-position-right .pnks-instructor-wrapper' => 'display: flex; flex-direction: row-reverse; align-items: center;',
                        '{{WRAPPER}}.pnks-avatar-position-right .pnks-instructor-avatar' => 'margin-left: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}}.pnks-avatar-position-top .pnks-instructor-wrapper' => 'display: flex; flex-direction: column; align-items: center;',
                        '{{WRAPPER}}.pnks-avatar-position-top .pnks-instructor-avatar' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}}.pnks-avatar-position-bottom .pnks-instructor-wrapper' => 'display: flex; flex-direction: column-reverse; align-items: center;',
                        '{{WRAPPER}}.pnks-avatar-position-bottom .pnks-instructor-avatar' => 'margin-top: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_responsive_control(
                'name_position_space',
                [
                    'label' => esc_html__( 'Spacing between Name and Position', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em', '%' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 50,
                        ],
                        'em' => [
                            'min' => 0,
                            'max' => 5,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .pnks-instructor-name' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_control(
                'name_color',
                [
                    'label' => esc_html__( 'Name Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .pnks-instructor-name' => 'color: {{VALUE}};',
                    ],
                ]
            );
            
            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'name_typography',
                    'label' => esc_html__( 'Name Typography', 'tutor-pnks-widgets' ),
                    'selector' => '{{WRAPPER}} .pnks-instructor-name',
                ]
            );
            
            $this->add_control(
                'position_color',
                [
                    'label' => esc_html__( 'Position Color', 'tutor-pnks-widgets' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .pnks-instructor-position' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'position_typography',
                    'label' => esc_html__( 'Position Typography', 'tutor-pnks-widgets' ),
                    'selector' => '{{WRAPPER}} .pnks-instructor-position',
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
            
            $instructors = tutor_utils()->get_instructors_by_course( $course_id );

            if ( ! empty( $instructors ) ) {
                foreach ( $instructors as $instructor ) {
                    $instructor_id = $instructor->ID;
                    $display_name  = $instructor->display_name;
                    $position = get_user_meta( $instructor_id, 'tutor-position-pnks', true );
                    
                    echo '<div class="pnks-instructor-wrapper">';
                    
                    if ( 'yes' === $settings['show_avatar'] ) {
                        echo '<div class="pnks-instructor-avatar">';
                        echo tutor_utils()->get_tutor_avatar( $instructor );
                        echo '</div>';
                    }

                    echo '<div class="pnks-instructor-info">';
                    
                    if ( 'yes' === $settings['show_name'] ) {
                        echo '<h4 class="pnks-instructor-name">' . esc_html( $display_name ) . '</h4>';
                    }
                    
                    if ( 'yes' === $settings['show_position'] && ! empty( $position ) ) {
                        echo '<p class="pnks-instructor-position">' . esc_html( $position ) . '</p>';
                    }
                    
                    echo '</div>';
                    echo '</div>';
                }
            }
        }
    }
}