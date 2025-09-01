<?php

/**
 * Tutor Course Level Widget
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

class PNKS_Tutor_Course_Level_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'tutor_course_level';
    }

    public function get_title() {
        return esc_html__( 'Tutor Course Level', 'tutor-pnks-widgets' );
    }

    public function get_icon() {
        return 'eicon-star';
    }

    public function get_categories() {
        return [ 'wp71-by-pnks' ];
    }

    protected function register_controls() {
        // Content Tab
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Level Settings', 'tutor-pnks-widgets' ),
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
                    'value' => 'eicon-star',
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
                'placeholder' => esc_html__( 'e.g., Level:', 'tutor-pnks-widgets' ),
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
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Level Style', 'tutor-pnks-widgets' ),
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
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-icon i' => 'transform: translateY({{SIZE}}{{UNIT}});',
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-icon svg' => 'transform: translateY({{SIZE}}{{UNIT}});',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Icon Color', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__( 'Label Color', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-prefix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => esc_html__( 'Label Typography', 'tutor-pnks-widgets' ),
                'selector' => '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-prefix',
            ]
        );

        $this->add_control(
            'value_color',
            [
                'label' => esc_html__( 'Value Color', 'tutor-pnks-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'value_typography',
                'label' => esc_html__( 'Value Typography', 'tutor-pnks-widgets' ),
                'selector' => '{{WRAPPER}} .tutor-pnks-level .tutor-pnks-number',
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

        // Mapping values to labels from your JavaScript code
        $level_options = [
            "bsa-tgs"        => "BSA – TGS",
            "ps-up"          => "PS ขึ้นไป",
            "new-member"     => "สมาชิกใหม่",
            "special-course" => "หลักสูตรพิเศษ",
        ];

        $level_value = get_post_meta( $course_id, '_course_level_selection', true );
        $level_label = isset( $level_options[ $level_value ] ) ? $level_options[ $level_value ] : '';

        if ( empty( $level_label ) ) {
            return;
        }

        $prefix_text = $settings['prefix_text'];
        $suffix_text = $settings['suffix_text'];
        
        echo '<div class="tutor-pnks-level">';
        
        if ( !empty( $settings['icon']['value'] ) ) {
            echo '<span class="tutor-pnks-icon">';
            Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
            echo '</span>';
        }
        
        echo '<span class="tutor-pnks-prefix">' . esc_html( $prefix_text ) . '</span>';
        echo '<span class="tutor-pnks-number">' . esc_html( $level_label ) . '</span>';
        echo '<span class="tutor-pnks-suffix">' . esc_html( $suffix_text ) . '</span>';
        echo '</div>';
    }
}