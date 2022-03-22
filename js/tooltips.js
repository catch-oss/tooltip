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

      // Create tooltip on-the-fly from attribute or from Title.
      // (e.g. `<span data-tooltip-content="blabla">`).
      document.querySelectorAll('[data-tooltip-content]').forEach(function (element) {
        let tooltipContent = element.dataset.tooltipContent || element.title;
        if (tooltipContent && tooltipContent.length) {
          let el = document.createElement('div');
          let uniqueId = Date.now() + '-' + Math.random().toString().slice(2, 4);
          let displayArrow = Boolean(element.dataset.tooltipArrow || true);
          el.innerHTML = Drupal.theme.tooltip(uniqueId, tooltipContent, displayArrow);
          document.body.appendChild(el);

          // Set [data-tooltip-id] to instanciate tooltip later.
          element.dataset.tooltip = uniqueId;
          delete element.dataset.tooltipContent;
          delete element.title;
        }
      });

      // Instanciate tooltips.
      once(onceName, triggerSelector, context).forEach(function (element) {
        // Try to select blocks on page (e.g. `<span data-tooltip-id>`).
        const tooltipBlockSelector = '[data-tooltip-id="' + element.dataset.tooltip + '"]';
        let tooltip = document.querySelector(tooltipBlockSelector);

        // Stop now.
        if (!tooltip) {
          return;
        }

        // Place [data-popper-arrow] at element root, if necessary.
        // @see \Drupal\tooltips\TooltipsBlockBase::preRender();
        let arrow = tooltip.querySelector('[data-popper-arrow]');
        tooltip.appendChild(arrow);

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
