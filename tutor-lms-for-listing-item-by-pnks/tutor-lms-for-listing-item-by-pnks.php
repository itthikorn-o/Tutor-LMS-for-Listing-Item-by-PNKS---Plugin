<?php
/**
 * Plugin Name: Tutor LMS for Listing Item by PNKS
 * Description: A collection of custom Elementor widgets to display Tutor LMS data in listing grids.
 * Version: 1.0.6
 * Author: PNKS
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function register_tutor_pnks_widgets( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/tutor-course-enroll-widget.php' );
    require_once( __DIR__ . '/widgets/tutor-course-duration-widget.php' );
    require_once( __DIR__ . '/widgets/tutor-course-level-widget.php' );
    require_once( __DIR__ . '/widgets/tutor-course-topic-count-widget.php' );
    require_once( __DIR__ . '/widgets/tutor-course-instructor-position-widget.php' );
    require_once( __DIR__ . '/widgets/tutor-course-certificate-widget.php' ); // เพิ่ม Widget ที่ 6

    $widgets_manager->register( new \Tutor_Course_Enroll_Widget() );
    $widgets_manager->register( new \Tutor_Course_Duration_Widget() );
    $widgets_manager->register( new \PNKS_Tutor_Course_Level_Widget() );
    $widgets_manager->register( new \PNKS_Tutor_Course_Topic_Count_Widget() );
    $widgets_manager->register( new \PNKS_Tutor_Course_Instructor_Position_Widget() );
    $widgets_manager->register( new \PNKS_Tutor_Course_Certificate_Widget() ); // ลงทะเบียน Widget ที่ 6
}

function add_pnks_custom_widget_category( $elements_manager ) {
	$elements_manager->add_category(
		'wp71-by-pnks',
		[
			'title' => __( 'WP71 by PNKS', 'tutor-lms-for-listing-item-by-pnks' ),
			'icon' => 'fa fa-user',
		]
	);
}

add_action( 'elementor/widgets/register', 'register_tutor_pnks_widgets' );
add_action( 'elementor/elements/categories_registered', 'add_pnks_custom_widget_category' );