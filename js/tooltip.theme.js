/**
 * Register useful theme.
 */

(function (Drupal) {
  Drupal.theme.tooltip = function (tooltipId, tooltipContent, displayArrow) {
    return '<div data-tooltip-id="' + tooltipId + '" class="tooltip">' +
      tooltipContent +
      Drupal.theme('tooltipArrow', Boolean(displayArrow)) +
      '</div>';
  };
  Drupal.theme.tooltipArrow = function (visible) {
    return '<div data-popper-arrow \
      class="' + (visible ? '' : 'visually-hidden') + '"></div>';
  };
})(Drupal);
