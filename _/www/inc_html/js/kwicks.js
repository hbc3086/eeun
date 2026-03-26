(function($) {
    $.fn.kwicks = function(options) {
        var defaults = {
            sticky: true,
            defaultKwick: 0,
            duration: 500,
            easing: 'swing'
        };

        var settings = $.extend({}, defaults, options);

        return this.each(function() {
            var $container = $(this);
            var $kwicks = $container.children('.kwick');
            var numKwicks = $kwicks.length;
            var isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;

            $kwicks.removeClass('active');
            if (settings.defaultKwick >= 0 && settings.defaultKwick < numKwicks) {
                $kwicks.eq(settings.defaultKwick).addClass('active');
            }

            if (isTouchDevice) {
                $kwicks.on('click touchstart', function(e) {
                    var $this = $(this);
                    
                    if (!$this.hasClass('active')) {
                        e.preventDefault();
                        $kwicks.removeClass('active');
                        $this.addClass('active');
                    }
                });
            } else {
                $kwicks.on('mouseenter', function() {
                    var $this = $(this);
                    
                    if (!$this.hasClass('active')) {
                        $kwicks.removeClass('active');
                        $this.addClass('active');
                    }
                });

                if (!settings.sticky) {
                    $container.on('mouseleave', function() {
                        $kwicks.removeClass('active');
                        if (settings.defaultKwick >= 0) {
                            $kwicks.eq(settings.defaultKwick).addClass('active');
                        }
                    });
                }
            }

            $kwicks.on('click', function(e) {
                var $this = $(this);
                if (!$this.hasClass('active')) {
                    e.preventDefault();
                    $kwicks.removeClass('active');
                    $this.addClass('active');
                }
            });
        });
    };
})(jQuery);
