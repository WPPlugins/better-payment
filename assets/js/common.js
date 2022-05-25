;(function($) {
    $(document).on('change', '.better-payment .payment-form-layout-3 .payment-method-checkbox input', function() { 
        if(this.checked) {
            $('.better-payment .payment-form-layout-3 .payment-method-checkbox').removeClass('active');
            $(this).parent().addClass("active");

            $('.better-payment .payment-form-layout-3 .payment-method-checkbox input').removeAttr('checked', );
            $(this).attr('checked', true);

            let paypalBtnClassName = 'better-payment-paypal-bt';
            let stripeBtnClassName = 'better-payment-stripe-bt';
            let targetButtonClassName = $(this).hasClass('layout-payment-method-paypal') ? paypalBtnClassName : stripeBtnClassName;

            $('.better-payment .' + paypalBtnClassName + ', .better-payment .' + stripeBtnClassName).addClass('is-hidden');
            $('.better-payment .' + targetButtonClassName).removeClass('is-hidden');
        }
    }); 

    $(document).on('change', '.better-payment .payment-form-layout-1 .payment-method-checkbox input, .better-payment .payment-form-layout-2 .payment-method-checkbox input', function(e) {
        if(this.checked) {
            let paypalBtnClassName = 'better-payment-paypal-bt';
            let stripeBtnClassName = 'better-payment-stripe-bt';
            let targetButtonClassName = $(this).hasClass('layout-payment-method-paypal') ? paypalBtnClassName : stripeBtnClassName;

            $('.better-payment .' + paypalBtnClassName + ', .better-payment .' + stripeBtnClassName).addClass('is-hidden');
            $('.better-payment .' + targetButtonClassName).removeClass('is-hidden');
        }
    });

    $(document).on("click", ".better-payment .bp-modal-button", function (e) {
        e.preventDefault();
        let $this = $(this);
        let modalWrap = $this.attr("data-targetwrap");
    
        let modalSelector = "." + modalWrap + " .modal";
        $(modalSelector).addClass("is-active");
      });
    
      $(document).on(
        "click",
        ".better-payment .modal-background, .better-payment .modal-close, .better-payment .delete, .better-payment .bp-modal .cancel-button",
        function (e) {
          e.preventDefault();
          let $this = $(this);
          let modalSelector = $this.closest(".bp-modal .modal");
    
          $(modalSelector).removeClass("is-active");
        }
      );
})(jQuery);