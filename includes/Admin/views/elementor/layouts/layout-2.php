<div class="better-payment">
    <div class="better-payment--wrapper">
        <div class="better-payment--container">
            <?php
            $layout_action = !empty($extraDatas['action']) ? $extraDatas['action'] : '';
            $layout_setting_meta = !empty($extraDatas['setting_meta']) ? $extraDatas['setting_meta'] : '';
            $layout_dynamic_payment_hide_show = $settings["better_payment_form_payment_source"] != 'woocommerce' ? 'is-hidden' : '';
            $layout_put_amount_field_hide_show = !empty($settings["better_payment_form_payment_source"]) && 'woocommerce' === $settings["better_payment_form_payment_source"] ? 'is-hidden' : '';
            $layout_form_content_offset_class = $settings["better_payment_form_payment_source"] != 'woocommerce' ? '' : ''; //is-offset-2

            $layout_form_transaction_details_heading = !empty($settings["better_payment_form_transaction_details_heading"]) ? $settings["better_payment_form_transaction_details_heading"] : '';
            $layout_form_transaction_details_sub_heading = !empty($settings["better_payment_form_transaction_details_sub_heading"]) ? $settings["better_payment_form_transaction_details_sub_heading"] : '';
            $layout_form_transaction_details_product_title = !empty($settings["better_payment_form_transaction_details_product_title"]) ? $settings["better_payment_form_transaction_details_product_title"] : '';
            $layout_form_transaction_details_amount_text = !empty($settings["better_payment_form_transaction_details_amount_text"]) ? $settings["better_payment_form_transaction_details_amount_text"] : '';
            
            $layout_form_currency = !empty($settings["better_payment_form_currency"]) ? $settings["better_payment_form_currency"] : '';
            $layout_form_currency_symbol = $layout_form_currency ? Better_Payment\Lite\Classes\Better_Payment_Handler::get_currency_symbols( esc_html($layout_form_currency) ) : '<i class="bp-icon bp-logo-2"></i>';

            $is_payment_type_woocommerce = !empty($settings["better_payment_form_payment_source"]) && 'woocommerce' === $settings["better_payment_form_payment_source"] ? true : false;
            
            $product_name = '';
            $product_permalink = '';
            $product_price = '';
                
            if ($is_payment_type_woocommerce) {
                //Fetch product data using product ID
                $layout_form_woocommerce_product_id = !empty($settings["better_payment_form_woocommerce_product_id"]) ? intval($settings["better_payment_form_woocommerce_product_id"]) : 0;

                if(function_exists('wc_get_product')){
                    $bp_woocommerce_product = wc_get_product($layout_form_woocommerce_product_id);
                    $product = $bp_woocommerce_product;

                    if($product) {
                        $product_name = $product->get_name();
                        $product_permalink = get_permalink($product->get_id());
                        $product_price = $product->get_price();
                    }
                }
                
            }
            ?>
            <form name="better-payment-form-<?php echo esc_attr($widgetObj->get_id()); ?>" data-better-payment="<?php echo esc_attr($layout_setting_meta); ?>" class="better-payment-form" id="better-payment-form-<?php echo esc_attr($widgetObj->get_id()); ?>" action="<?php echo esc_url($layout_action); ?>" method="post">
                <input type="hidden" name="better_payment_page_id" value="<?php echo get_the_ID(); ?>">
                <input type="hidden" name="better_payment_widget_id" value="<?php echo esc_attr($widgetObj->get_id()); ?>">
                
                <div class="payment-form-layout-2 payment-form-layout">
                    <div class="columns">

                        <div class="column is-8 <?php esc_attr_e($layout_form_content_offset_class, 'better-payment'); ?>">
                            <div class="has-background-white-fix form-content-section">
                                <div class="form-content-section-inner p-6">
                                    <div class="pt-3 pb-3">
                                        <div class="form-content-section-fields">
                                            <div class="field-payment_method">
                                                <div class="control bp-radio-box">
                                                    <?php 
                                                        $bp_paypal_button_enable = !empty( $settings[ 'better_payment_form_paypal_enable' ] ) && 'yes' === $settings[ 'better_payment_form_paypal_enable' ]; 
                                                        $bp_stripe_button_enable = !empty( $settings[ 'better_payment_form_stripe_enable' ] ) && 'yes' === $settings[ 'better_payment_form_stripe_enable' ];
                                                    ?>

                                                    <?php if( true === $bp_paypal_button_enable ) : ?>
                                                        <?php if(true == $bp_stripe_button_enable): ?>
                                                            <label class="radio pr-6 payment-method-checkbox">
                                                                <input type="radio" name="payment_method" class="layout-payment-method-paypal" checked>
                                                                <?php esc_html_e('PayPal', 'better-payment'); ?>
                                                            </label>
                                                            <?php else: ?>
                                                                <label class="radio pr-6 mb-5 payment-method-checkbox single-item active column has-text-centered">
                                                                    <input type="radio" name="payment_method" class="layout-payment-method-paypal" checked>
                                                                    <img src="<?php echo esc_url(BETTER_PAYMENT_ASSETS . '/img/paypal.png'); ?>" alt="">
                                                                </label>
                                                        <?php endif; ?>
                                                    <?php endif; ?>

                                                    <?php if( true === $bp_stripe_button_enable ) : ?>
                                                        <?php if( true === $bp_paypal_button_enable ) : ?>
                                                            <label class="radio payment-method-checkbox">
                                                                <input type="radio" name="payment_method" class="layout-payment-method-stripe" <?php echo empty( $settings[ 'better_payment_form_paypal_enable' ] ) ? 'checked' : '' ?>>
                                                                <?php esc_html_e('Stripe', 'better-payment'); ?>
                                                            </label>
                                                        <?php else: ?>
                                                            <label class="radio mb-5 payment-method-checkbox single-item <?php echo empty( $settings[ 'better_payment_form_paypal_enable' ] ) ? esc_attr('active') : '' ?> column has-text-centered">
                                                                <input type="radio" name="payment_method" class="layout-payment-method-stripe" <?php echo empty( $settings[ 'better_payment_form_paypal_enable' ] ) ? 'checked' : '' ?>>
                                                                <img style="margin-left: -35px" src="<?php echo esc_url(BETTER_PAYMENT_ASSETS . '/img/stripe.svg'); ?>" alt="">
                                                            </label>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <?php 
                                            if ( !empty( $settings['better_payment_form_fields'] ) ) :
                                                foreach (  $settings['better_payment_form_fields'] as $item ) :
                                                    if ( !empty( $item["better_payment_field_name_show"] ) && 'yes' !== $item["better_payment_field_name_show"] ) {
                                                        continue;
                                                    }
                                                    $is_item_required = !empty( $item["better_payment_field_name_required"] ) && 'yes' === $item["better_payment_field_name_required"] ? 1 : 0;
                                                    $required_class = $is_item_required ? ' required' : '';
                                                    $required_placeholder = $is_item_required ? ' *' : '';
                                
                                                    // $render_attribute_type = !empty( $item["better_payment_field_name_heading"] ) && str_contains($item['better_payment_field_name_heading'], 'Email') ? 'email' : 'text';
                                                    
                                                    $layout_better_payment_helper_class = new \Better_Payment\Lite\Classes\Better_Payment_Helper();
                                                    
                                                    $render_attribute_name = $layout_better_payment_helper_class->titleToSnake($item["better_payment_field_name_heading"]);
                                                    $render_attribute_class = $required_class;
                                                    $render_attribute_placeholder = !empty( $item["better_payment_field_name_placeholder"] ) ? $item["better_payment_field_name_placeholder"] . $required_placeholder : $required_placeholder;
                                                    $render_attribute_type = !empty( $item["better_payment_field_type"] ) ? $item["better_payment_field_type"] : 'text';
                                                    $render_attribute_required = $is_item_required ? 'required' : '';
                                                    
                                                    $render_attribute_icon = ( 'email' === $render_attribute_type ) ? 'bp-icon bp-envelope' : 'bp-icon bp-user';
                                                    $layout_show_image = 0;

                                                    if ( !empty( $item[ 'better_payment_field_icon' ][ 'library' ] ) ) {
                                                        if ( $item[ 'better_payment_field_icon' ][ 'library' ] == 'svg' ) {
                                                            $layout_show_image = 1;
                                                            $render_attribute_icon = $item[ 'better_payment_field_icon' ][ 'value' ][ 'url' ];
                                                        } else {
                                                            $render_attribute_icon = $item[ 'better_payment_field_icon' ][ 'value' ];
                                                        }
                                                    }
                                                    ?>
                                                    
                                                    <div class="better-payment-field-advanced-layout field-<?php echo esc_attr($render_attribute_name); ?> pt-5 elementor-repeater-item-<?php echo esc_attr($item['_id']); ?>">
                                                        <div class="control has-icons-left">
                                                            <input class="input is-medium <?php echo esc_attr($render_attribute_class); ?>" type="<?php echo esc_attr($render_attribute_type); ?>" placeholder="<?php echo esc_attr($render_attribute_placeholder); ?>" name="<?php echo esc_attr($render_attribute_name); ?>" <?php if ($render_attribute_required) : ?> required="<?php echo esc_attr($render_attribute_required); ?>" <?php endif; ?>>
                                                            <span class="icon is-medium is-left">
                                                                <?php if($layout_show_image) : ?>
                                                                    <img src="<?php echo esc_url($render_attribute_icon); ?>" alt="" width="20">
                                                                <?php else : ?>
                                                                    <i class="<?php echo esc_attr($render_attribute_icon); ?>"></i>
                                                                <?php endif; ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                <?php 
                                                endforeach;
                                            endif;
                                            ?>

                                            <div class="bp-payment-amount-wrap <?php esc_attr_e($layout_put_amount_field_hide_show, 'better-payment'); ?>">
                                                <?php
                                                if (!empty($settings['better_payment_show_amount_list']) && 'yes' === $settings['better_payment_show_amount_list']) {
                                                    $this->render_amount_element($settings);
                                                }
                                                ?>
                                            </div>

                                            <?php $payment_field = (!empty($settings['better_payment_show_payment_amount_field']) && 'yes' === $settings['better_payment_show_payment_amount_field']) ? 'number' : 'hidden'; ?>
                                            <?php $payment_field_hide_show = 'hidden' === $payment_field ? ' is-hidden ' : ''; ?>
                                            
                                            <div class="field-payment_amount pt-5 <?php esc_attr_e($layout_put_amount_field_hide_show, 'better-payment'); ?> <?php esc_attr_e($payment_field_hide_show, 'better-payment'); ?> ">
                                                <div class="control has-icons-left">
                                                    <input class="input is-medium bp-custom-payment-amount" type="<?php esc_attr_e($payment_field, 'better-payment'); ?>" placeholder="<?php esc_attr_e('Payment Amount', 'better-payment'); ?>" name="payment_amount" required min="1" value="<?php echo $is_payment_type_woocommerce ? floatval($product_price) : ''; ?>">
                                                    <span class="icon is-medium is-left">
                                                        <?php printf('<span class="bp-currency-symbol">%s</span>', esc_html($layout_form_currency_symbol)); ?>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="pb-5"></div>

                                            <div class="field-process_payment_button pt-3">
                                                <div class="control">
                                                    <div class="payment__option">
                                                        <?php
                                                        if ( !empty( $settings['better_payment_form_paypal_enable'] ) && 'yes' === $settings['better_payment_form_paypal_enable'] ) {
                                                            echo Better_Payment\Lite\Classes\Better_Payment_Handler::paypal_button(esc_attr($widgetObj->get_id()), $settings);
                                                        }

                                                        if ( !empty($settings['better_payment_form_stripe_enable'] ) && 'yes' === $settings['better_payment_form_stripe_enable'] ) {
                                                            echo Better_Payment\Lite\Classes\Better_Payment_Handler::stripe_button(esc_attr($widgetObj->get_id()), $settings);
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="column">
                            <div class="dynamic-amount-section has-background-link  ">
                                <div class="dynamic-amount-section-inner has-text-white p-6">
                                    <div class="pt-3 pb-3">
                                        <p class="bp-dynamic-amount-section-icon-wrap"><i class="bp-icon bp-swap is-size-1-fix bp-dynamic-amount-section-icon"></i></p>
                                        <h4 class="is-size-5-fix pt-5 bp-dynamic-amount-section-title"><?php echo esc_html_e($layout_form_transaction_details_heading, 'better-payment'); ?></h4>
                                        <p class="is-size-6-fix pt-3 dynamic-amount-section-subtitle bp-dynamic-amount-section-sub-title"><?php esc_html_e($layout_form_transaction_details_sub_heading, 'better-payment'); ?></p>
                                        <p class="is-size-6-fix pt-2 bp-dynamic-amount-section-amount">
                                            <?php _e(sprintf("%s <a class='has-text-white %s ' href='%s'>%s</a>", $layout_form_transaction_details_product_title, $layout_dynamic_payment_hide_show, $product_permalink, $product_name), 'better-payment'); ?><br>
                                            <?php _e(sprintf("%s <span class='bp-transaction-details-amount-text'>%s</span>", $layout_form_transaction_details_amount_text, floatval($product_price)), 'better-payment'); ?>
                                        </p>
                                        <h4 class="is-size-2-fix pt-5 bp-dynamic-amount-section-amount-summary"><?php _e(sprintf('%s<span class="bp-transaction-details-amount-text">%s</span>', Better_Payment\Lite\Classes\Better_Payment_Handler::get_currency_symbols( esc_html($layout_form_currency) ), floatval($product_price) ), 'better-payment'); ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </form>
        </div>
    </div>
</div>