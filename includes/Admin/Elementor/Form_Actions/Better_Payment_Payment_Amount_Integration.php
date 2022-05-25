<?php

namespace Better_Payment\Lite\Admin\Elementor\Form_Actions;

use Better_Payment\Lite\Admin\Better_Payment_DB;
use Elementor\Controls_Manager;
use ElementorPro\Modules\Forms\Classes\Action_Base;
use ElementorPro\Modules\Forms\Classes\Ajax_Handler;
use ElementorPro\Modules\Forms\Classes\Form_Record;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Payment Amount integration class
 *
 * @since 0.0.1
 */
class Better_Payment_Payment_Amount_Integration extends Action_Base {
    private $better_payment_global_settings = [];

    public function get_name() {
        return '';
    }

    public function get_label() {
        return __( 'Better Payment', 'better-payment' );
    }

    /**
     * @param \Elementor\Widget_Base $widget
     */
    public function register_settings_section( $widget ) {
        $this->better_payment_global_settings = Better_Payment_DB::get_settings();

        $widget->start_controls_section(
            'section_better_payment_payment_amount',
            [
                'label'     => __( 'Better Payment', 'better-payment' ),
                'condition' => [
                ],
            ]
        );
        
        $widget->add_control(
            'better_payment_payment_amount_enable',
            [
                'label'        => __( 'Payment Amount Field', 'better-payment' ),
                'description'        => __( 'We add an extra field type <b>Payment Amount</b> which offers you to accept payment via Paypal and Stripe. Disable it if you want to hide the field type.<br><br>Don\'t forget to add PayPal or Stripe on <strong>Actions After Submit</strong>', 'better-payment' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'better-payment' ),
                'label_off'    => __( 'No', 'better-payment' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );
        $widget->end_controls_section();
    }

    /**
     * @param array $element
     * @return array
     */
    public function on_export( $element ) {
        unset(
            $element[ 'settings' ][ 'better_payment_payment_amount_enable' ]
        );

        return $element;
    }

    /**
     * @param Form_Record $record
     * @param Ajax_Handler $ajax_handler
     */
    public function run( $record, $ajax_handler ) {
        //Silence is golden!
    }
}


