<?php

/**
 * Tutor Course Duration Widget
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

class Tutor_Course_Duration_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'tutor_course_duration';
    }

    public function get_title() {
        return esc_html__( 'Tutor Course Duration', 'tutor-pnks-widgets' );
    }

    public function get_icon() {
        return 'eicon-clock';
    }

    public function get_categories() {
        return [ 'wp71-by-pnks' ];
    }

    protected function register_controls() {
        // Content Tab
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Duration Settings', 'tutor-pnks-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'course_id',
            [
                'label' => esc_html__( 'Course ID', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::NUMBER,
                'placeholder' => esc_html__( 'Enter Course ID', 'tutor-pnks-widgets' ),
                'description' => esc_html__( 'Use Dynamic Tags to fetch the current course ID in a Listing Grid.', 'tutor-pnks-widgets' ),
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
                    'value' => 'eicon-clock-o',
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
                'placeholder' => esc_html__( 'e.g., Duration:', 'tutor-pnks-widgets' ),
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
                'placeholder' => esc_html__( 'e.g., total', 'tutor-pnks-widgets' ),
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
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_control(
            'text_break',
            [
                'label' => esc_html__( 'Text Break', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'tutor-pnks-widgets' ),
                'label_off' => esc_html__( 'Off', 'tutor-pnks-widgets' ),
                'return_value' => 'yes',
                'default' => 'no',
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-duration' => 'flex-wrap: wrap;',
                ],
            ]
        );


        $this->end_controls_section();

        // Style Tab
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Duration Style', 'tutor-pnks-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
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
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-icon i' => 'transform: translateY({{SIZE}}{{UNIT}});',
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-icon svg' => 'transform: translateY({{SIZE}}{{UNIT}});',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Icon Color', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__( 'Label Color', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-prefix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => esc_html__( 'Label Typography', 'tutor-pnks-widgets' ),
                'selector' => '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-prefix',
            ]
        );

        $this->add_control(
            'value_color',
            [
                'label' => esc_html__( 'Value Color', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'value_typography',
                'label' => esc_html__( 'Value Typography', 'tutor-pnks-widgets' ),
                'selector' => '{{WRAPPER}} .tutor-pnks-duration .tutor-pnks-number',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $course_id = $settings['course_id'];

        if ( empty( $course_id ) ) {
            return;
        }
        
        $duration_data = get_post_meta( $course_id, '_course_duration', true );
        
        $duration_string = '0 ' . esc_html__( 'นาที', 'tutor-pnks-widgets' );

        if ( !empty($duration_data) && is_string($duration_data) ) {
            $duration_data = maybe_unserialize( $duration_data );
        }
        
        if ( is_array( $duration_data ) ) {
            $hours = (int) (isset($duration_data['hours']) ? $duration_data['hours'] : 0);
            $minutes = (int) (isset($duration_data['minutes']) ? $duration_data['minutes'] : 0);
            $seconds = (int) (isset($duration_data['seconds']) ? $duration_data['seconds'] : 0);

            $duration_parts = [];

            if ($hours > 0) {
                $duration_parts[] = number_format_i18n($hours) . ' ' . esc_html__('ชั่วโมง', 'tutor-pnks-widgets');
            }

            if ($minutes > 0) {
                $duration_parts[] = number_format_i18n($minutes) . ' ' . esc_html__('นาที', 'tutor-pnks-widgets');
            }

            if ($seconds > 0 && empty($hours) && empty($minutes)) {
                $duration_parts[] = number_format_i18n($seconds) . ' ' . esc_html__('วินาที', 'tutor-pnks-widgets');
            }
            
            if ( !empty($duration_parts) ) {
                $duration_string = implode(' ', $duration_parts);
            }
        }

        $prefix_text = $settings['prefix_text'];
        $suffix_text = $settings['suffix_text'];
        
        echo '<div class="tutor-pnks-duration">';
        
        if ( !empty( $settings['icon']['value'] ) ) {
            echo '<span class="tutor-pnks-icon">';
            Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
            echo '</span>';
        }
        
        echo '<span class="tutor-pnks-prefix">' . esc_html( $prefix_text ) . '</span>';
        echo '<span class="tutor-pnks-number">' . esc_html( $duration_string ) . '</span>';
        echo '<span class="tutor-pnks-suffix">' . esc_html( $suffix_text ) . '</span>';
        echo '</div>';
    }
}