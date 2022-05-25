;(function ($) {
    "use strict";

    $(document).on("click",".better-payment-paypal-bt",function(e) {
        const id = $("#" + this.form.id),
            $form = $(id),
            paymentInfo = $(this).data("paypal-info"),
            fields = $form.serializeObject();
            
        let data = validateBetterPaymentForm(paymentInfo, fields, this.form);
        
        if(typeof data.status !== 'undefined' && !data.status){
            e.preventDefault();
            toastr.error( data.errors.length ? data.errors[0] : "Something went wrong!" );
            this.disabled = false;

            return false;
        }
    });

    $(document).on("click",".better-payment-stripe-bt",function(e) {
        e.preventDefault();
        
        const id = $("#" + this.form.id),
            $form = $(id),
            $this = $(this),
            setting_data = $form.data('better-payment'),
            fields = $form.serializeObject();

        let data = validateBetterPaymentForm('', fields, this.form, false);
        
        if(typeof data.status !== 'undefined' && !data.status){
            e.preventDefault();
            toastr.error( data.errors.length ? data.errors[0] : "Something went wrong!" );
            this.disabled = false;

            return false;
        }

        $(this).html('Submitting <span class="elementor-control-spinner">&nbsp;<i class="eicon-spinner eicon-animation-spin"></i>&nbsp;</span>')

        $.ajax({
            url: betterPayment.ajax_url,
            type: "post",
            data: {
                action: "better_payment_stripe_get_token",
                security: betterPayment.nonce,
                fields: fields,
                setting_data: setting_data,
            },

            success: function (response) {
                if (typeof response.data.stripe_data != 'undefined') {
                    $this.html('Redirecting <span class="elementor-control-spinner">&nbsp;<i class="eicon-spinner eicon-animation-spin"></i>&nbsp;</span>')
                    var stripe = Stripe(response.data.stripe_public_key);
                    stripe.redirectToCheckout({sessionId: response.data.stripe_data}).then(function (t) {
                    })
                } else {
                    $this.html('Stripe');
                    toastr.error(response.data);
                }
            },
            error: function () {
                console.log('Something went wrong!');
            },
        });
    });

    function validateBetterPaymentForm(paymentInfo, fields, thisForm, isPaypal = true){
        let fieldsToExclude = getExcludedFields(),        
            data = {};
        
        data.status = true;
        data.errors = [];

        let validatedData = validateForm(thisForm, fields, fieldsToExclude);
        
        data.status = typeof validatedData.status !== "undefined" ? validatedData.status : data.status;
        data.errors = typeof validatedData.errors !== "undefined" && validatedData.errors.constructor === Array ? data.errors.concat(validatedData.errors) : data.errors;
        
        if (isPaypal && !paymentInfo.business_email) {
            data.errors.push("Business Email is required");
            data.status = false;
        }

        if (typeof fields.payment_amount === 'undefined' || fields.payment_amount === '') {
            data.errors.push("Payment Amount field is required!");
            data.status = false;
        }

        if (typeof fields.payment_amount !== 'undefined' && parseFloat(fields.payment_amount) < 1) {
            data.errors.push("Minimum amount is 1!");
            data.status = false;
        }
        
        return data;
    }

    $(document).on("change",".bp-custom-payment-amount",function(e) {
        if (typeof this.form.id == 'undefined') {
            toastr.error('Something went wrong!');
        }

        const radioInput = document.querySelectorAll("#" + this.form.id + ' .bp-payment-amount-wrap input[type="radio"]');
        radioInput.forEach((radio) => {
            radio.checked = false
        });
        $('.bp-transaction-details-amount-text').text(this.value);
    });

    $(document).on("click",".bp-form_pay-radio",function(e) {
        if (typeof this.form.id == 'undefined') {
            toastr.error('Something went wrong!');
        }
        const $this = $(this)
        let amount = parseFloat($this.val());

        if (amount == '') {
            return false;
        }
        $("#" + this.form.id + ' .bp-custom-payment-amount').val(amount);
        $('.bp-transaction-details-amount-text').text(amount);
    });

    $(window).on('elementor/frontend/init', () => {

        const Better_Payment_Stripe = elementorModules.frontend.handlers.Base.extend({
            getDefaultSettings: function getDefaultSettings() {
                return {
                    selectors: {
                        form: '.elementor-form'
                    }
                };
            },

            getDefaultElements: function getDefaultElements() {
                let selectors = this.getSettings('selectors'),
                    elements = {};
                elements.$form = this.$element.find(selectors.form);
                return elements;
            },

            bindEvents: function bindEvents() {
                this.elements.$form.on('submit_success', this.handleFormAction);
            },

            handleFormAction: function handleFormAction(event, res) {
                if (typeof res.data.better_stripe_data != 'undefined') {
                    let stripe = Stripe(res.data.better_stripe_data.stripe_public_key);
                    stripe.redirectToCheckout({sessionId: res.data.better_stripe_data.stripe_data}).then(function (t) {
                    });
                }
            },
        });

        const Better_Payment_Handler = ($element) => {
            elementorFrontend.elementsHandler.addHandler(Better_Payment_Stripe, {
                $element,
            });
        };
        elementorFrontend.hooks.addAction('frontend/element_ready/form.default', Better_Payment_Handler);
        
        if(typeof elementor != 'undefined'){
           
            elementor.hooks.addAction( 'panel/open_editor/widget/form', function( panel, model, view ) {

                elementor.hooks.addFilter('elementor_pro/forms/content_template/item', function(item, i, settings){
                    let bp_field_payment_amount = 'payment_amount';
                    let better_payment_payment_amount_enable_settings = '';

                    if(typeof settings.better_payment_payment_amount_enable !== 'undefined'){
                        better_payment_payment_amount_enable_settings = settings.better_payment_payment_amount_enable;
                    }
                    console,l
                    if(typeof item.field_type !== 'undefined' && item.field_type == bp_field_payment_amount && better_payment_payment_amount_enable_settings === 'yes' ){
                        let bp_field_label = item.field_label;
                        let bp_field_placeholder = typeof item.bp_placeholder !== 'undefined' ? item.bp_placeholder : '';
                        let better_payment_form_currency = 'USD';
                        
                        if(settings.submit_actions.includes('paypal')){
                            better_payment_form_currency = (typeof settings.better_payment_form_paypal_currency !== 'undefined') ? settings.better_payment_form_paypal_currency : better_payment_form_currency;
                        }else if(settings.submit_actions.includes('stripe')){
                            better_payment_form_currency = (typeof settings.better_payment_form_stripe_currency !== 'undefined') ? settings.better_payment_form_stripe_currency : better_payment_form_currency;
                        }

                        let better_payment_form_currency_symbol = getCurrencySymbols(better_payment_form_currency);

                        let bp_payment_amount_label = `<label for="form-field-${bp_field_payment_amount}" class="elementor-field-label">${bp_field_label}</label>`;
                        let bp_payment_amount_input = `<input type="number" name="form_fields[${bp_field_payment_amount}]" id="form-field-${bp_field_payment_amount}" class="elementor-field elementor-size-sm elementor-field-textual bp-elementor-field-textual-amount" min="${item.bp_field_min}" max="${item.bp_field_max}" placeholder="${bp_field_placeholder}" >`;
            
                        let payment_amount_input_group = `  <div class="bp-input-group mb-2">
                                                            <div class="bp-input-group-prepend">
                                                                <div class="bp-input-group-text" title="${better_payment_form_currency}">${better_payment_form_currency_symbol}</div>
                                                            </div>
                                                            ${bp_payment_amount_input}
                                                        </div>
                                                    `;

                        item.field_type = 'html';
                        item.field_html = bp_payment_amount_label + payment_amount_input_group;
                    }

                    return item;
                }, 10, 3 );

            } ); 
        }
        
    });

    $.fn.serializeObject = function () {
        var objInit = {};
        var a = this.serializeArray();
        $.each(a, function () {
            if (objInit[this.name]) {
                if (!objInit[this.name].push) {
                    objInit[this.name] = [objInit[this.name]];
                }
                objInit[this.name].push(this.value || '');
            } else {
                objInit[this.name] = this.value || '';
            }
        });
        return objInit;
    };

    

    //Better Payment Functions Starts
    function getExcludedFields(){
        return [
            'better_payment_page_id',
            'better_payment_widget_id',
            'return',
            'action',
            'security',
            'cancel_return',
            'payment_amount',
        ];
    }

    function getCurrencySymbols( currency = 'USD' ) {
        let currencySymbol = '$';
        let currencyList = {
            'AUD': "$",
            'CAD': "$",
            'CZK': "Kč",
            'DKK': "kr",
            'EUR': "€",
            'HKD': "$",
            'HUF': "ft",
            'ILS': "₪",
            'JPY': "¥",
            'MXN': "$",
            'NOK': "kr",
            'NZD': "$",
            'PHP': "₱",
            'PLN': "zł",
            'GBP': "£",
            'RUB': "₽",
            'SGD': "$",
            'SEK': "kr",
            'CHF': "CHF",
            'TWD': "$",
            'THB': "฿",
            'TRY': "₺",
            'USD': "$",
        };

        if(currency in currencyList){
            currencySymbol = currencyList[currency];
        }

        return currencySymbol;
    }
    //Better Payment Functions Ends

    //Helper Functions Starts
    function validateEmail (email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
    }

    function validateForm(formSelector, fields, fieldsToExclude){
        let data = {};

        data.status = true;
        data.errors = [];
        
        for (var key in fields) {
            if (fields.hasOwnProperty(key)) {
                
                if (fieldsToExclude.indexOf(key) === -1) {
                    let validatedData = validateField(formSelector[key], fields[key]);
                    if(!validatedData.status){
                        data.errors.push(typeof validatedData.error !== 'undefined' ? validatedData.error : `${key} field is required!`);
                        data.status = false;
                        return data;
                    }
                } 

            }
        }

        return data;
    }

    function validateField(fieldSelector, fieldValue, errorMessage=''){
        let fieldRequired = isFieldRequired(fieldSelector);
        let data = {};

        data.error = '';
        data.status = true;

        if(fieldSelector.length > 1){
            // Multiple Fields/Nodes
            return data;
        }

        if(fieldRequired){
            let itemPlaceholder = fieldSelector.placeholder;
            itemPlaceholder = itemPlaceholder.replace(' *','');

            let error = errorMessage ? errorMessage : `${itemPlaceholder} field is required!`;
            if( typeof fieldValue === 'undefined' || fieldValue === ''){
                data.error = error;
                data.status = false;
            }
        }
        
        return data;
    } 

    function isFieldRequired(fieldSelector){
        let fieldRequired = false;
        
        if(fieldSelector.length > 1){
            //Multiple Fields/Nodes
            return true;
        }

        //if required attribute has value rather than null or ''
        fieldRequired = !( fieldSelector.getAttribute('required') === null || fieldSelector.getAttribute('required') === '' );
        return fieldRequired;
    }

    function toasterOptions() {
        toastr.options = {
            "timeOut": "2000",
            toastClass: "font-size-md",
            maxOpened: 1
        };
    };
    toasterOptions();
    //Helper Functions Ends

})(jQuery);