(function (Drupal, Popper) {
  const onceName = 'tooltips';
  const triggerSelector = '[data-tooltip]';
  const tooltipsSelector = '[data-tooltip-id]';
  const tooltipHoverTimeout = 250;

  /**
   * Enable tooltips elements.
   */
  Drupal.behaviors.tooltips = {
    attach: function (context, settings) {
      const defaultTooltipPlacement = 'top';
      // const defaultTooltipPlacement = settings;

      // Instanciate tooltips.
      once(onceName, triggerSelector, context).forEach(function (element) {
        const tooltipSelector = '[data-tooltip-id="' + element.dataset.tooltip + '"]';
        let tooltip = document.querySelector(tooltipSelector);

        if (!tooltip) {
          // Use [data-toolip-content] or Title attribute if tooltip not found.
          let content = element.dataset.dataTooltipContent || element.title;
          if (content && content.length) {
            let tmp = document.createElement('div');
            tmp.dataset.tooltipId = '';
            tmp.classList.add('tooltip', 'visually-hidden');
            tmp.innerHTML = element.title;
            tmp.innerHTML += '<div data-popper-arrow></div>';
            element.appendChild(tmp);
            tooltip = element.querySelector('.tooltip');
            delete tmp;
          }
        }

        // Stop now.
        if (!tooltip) {
          return;
        }

        // Prepare tooltip settings.
        let elementOptions = JSON.parse(element.dataset.toolipSettings || '{}');
        if (!elementOptions.placement) {
          elementOptions.placement = element.dataset.tooltipPlacement || defaultTooltipPlacement;
        }

        // Set "data-popper-placement" attribute for custom styling.
        // There may already be a "data-tooltip-placement" but we use "data-popper-placement"
        // to match Popper's documentation.
        // @see https://popper.js.org/docs/v2/tutorial/#arrow
        element.dataset.popperPlacement = elementOptions.placement;

        // Default offset, if not set.
        elementOptions.modifiers = elementOptions.modifiers || [];
        if (
          !elementOptions.modifiers.length ||
          !elementOptions.modifiers.filter(_modifier => _modifier.name == 'offset')
        ) {
          elementOptions.modifiers.push({ name: 'offset', options: { offset: [0, 10] } });
        }

        // Render tooltip.
        const popperInstance = Popper.createPopper(element, tooltip, elementOptions);

        // Hide tooltip by default.
        tooltip.classList.add('visually-hidden');

        // Determine if mouse is over tooltip to keep it displayed.
        tooltip.addEventListener('mouseenter', function () {
          this.dataset.reading = true;
        });
        tooltip.addEventListener('mouseleave', function () {
          delete this.dataset.reading;
          this.classList.add('visually-hidden');
        });

        // Show tooltip on focus.
        element.addEventListener('mouseenter', function () {
          tooltip.classList.remove('visually-hidden');
          popperInstance.update();
        });
        element.addEventListener('focus', function () {
          tooltip.classList.remove('visually-hidden');
          popperInstance.update();
        });

        // Hide tooltip on focus out.
        element.addEventListener('mouseleave', function () {
          setTimeout(function () {
            // Keep tooltip alive if mouse on top.
            if (!Boolean(tooltip.dataset.reading)) {
              tooltip.classList.add('visually-hidden');
            }
          }, tooltipHoverTimeout);
        });
        element.addEventListener('blur', function () {
          setTimeout(function () {
            // Keep tooltip alive if mouse on top.
            if (!Boolean(tooltip.dataset.reading)) {
              tooltip.classList.add('visually-hidden');
            }
          }, tooltipHoverTimeout);
        });

        // Disable click on link.
        if (element.tagName == 'A') {
          element.addEventListener('click', function (e) { e.preventDefault(); });
        }
      });

      // Hide tooltips by default, if necessary.
      once(onceName, tooltipsSelector, context).forEach(function (element) {
        if (!element.classList.contains('visually-hidden')) {
          element.classList.add('visually-hidden');
        }
      });
    },
    detach(context, settings, trigger) {
      if (trigger === 'unload') {
        once.remove(onceName, triggerSelector, context);
        once.remove(onceName, tooltipsSelector, context);
      }
    },
  }
})(Drupal, Popper);
