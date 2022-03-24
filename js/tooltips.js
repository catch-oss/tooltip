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
      // Create tooltip on-the-fly from attribute or from Title.
      function createTooltipOnTheFly(element) {
        let attr = JSON.parse(element.dataset.tooltip || '{}');
        let tooltipContent = attr.content || element.title;
        let tooltipArrow = Boolean(attr.arrow || true);

        if (tooltipContent && tooltipContent.length) {
          let tooltip = document.createElement('div');
          let uniqueId = Date.now() + '-' + Math.random().toString().slice(2, 4);
          tooltip.innerHTML = Drupal.theme.tooltip(uniqueId, tooltipContent, tooltipArrow);
          document.body.appendChild(tooltip);

          // Set block ID in [data-tooltip] on element in case of Ajax refresh,
          // so tooltip will be instanciated later.
          element.dataset.tooltip = JSON.stringify({ 'block': uniqueId });

          // Prevent overlapping title.
          delete element.title;

          return tooltip;
        }
      };

      // Instanciate tooltips.
      once(onceName, triggerSelector, context).forEach(function (element) {
        let attr;
        try {
          attr = JSON.parse(element.dataset.tooltip || '{}');
        } catch (error) {
          console.log('Malformatted JSON on tooltip element', element);
          return;
        }

        let tooltip;
        if (attr.block && attr.block.length) {
          tooltip = document.querySelector('[data-tooltip-id="' + attr.block + '"]');
        }
        if (!tooltip) {
          tooltip = createTooltipOnTheFly(element);
        }
        if (!tooltip) {
          return;
        }

        // Move [data-popper-arrow] at Blocks' HTML root.
        // Otherwise, not displayed correctly is inside [.block__content].
        // @see \Drupal\tooltips\TooltipsBlockBase::preRender();
        let arrow = tooltip.querySelector('[data-popper-arrow]');
        tooltip.appendChild(arrow);

        // @todo Use drupalSettings.default_placement
        // @todo Use drupalSettings.default_offset

        // Set attribute to match Popper's documentation.
        // @see https://popper.js.org/docs/v2/tutorial/#arrow
        element.dataset.popperPlacement = attr.placement || 'top';

        // Default offset.
        let options = {};
        options.modifiers = attr.modifiers || [];
        if (!options.modifiers.filter(_modifier => _modifier.name == 'offset')) {
          options.modifiers.push({ name: 'offset', options: { offset: [0, 10] } });
        }

        // Render tooltip.
        const popperInstance = Popper.createPopper(element, tooltip, options);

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
