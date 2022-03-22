<?php

namespace Drupal\tooltips;

use Drupal\Component\Utility\Html;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\tooltips\TooltipBlockInterface;

/**
 * Defines a base block implementation that most Tooltip blocks will extend.
 *
 * @ingroup block_api
 */
abstract class TooltipBlockBase extends BlockBase implements TrustedCallbackInterface, TooltipBlockInterface {

  /**
   * {@inheritdoc}
   */
  public function build() {
    $unique_id = Html::getUniqueId($this->getPluginId());

    $build['#title'] = $this->label();
    $build['#attributes']['id'] = $unique_id;
    $build['#attributes']['class'][] = 'tooltip';
    $build['#attributes']['class'][] = 'visually-hidden';
    $build['#attributes']['data-tooltip-id'] = $unique_id;

    // Popper arrow.
    // @see https://popper.js.org/docs/v2/tutorial/#arrow
    // @see https://popper.js.org/docs/v2/modifiers/arrow/
    $build['#pre_render'][] = '\Drupal\tooltips\TooltipBlockBase::preRender';

    // Populate block content.
    $this->tooltip($build);

    // Attach required JS library.
    $build['#attached']['library'][] = 'tooltips/tooltips';

    return $build;
  }

  /**
   * #pre_render callback for a tooltip block.
   *
   * The `[data-popper-arrow]` will be misplaced inside `.block__content`.
   * There is no way to place this element outside of the wrapper.
   * It is consequently move at this block's div root via JavaScript.
   *
   * @see \Drupal\block\BlockViewBuilder::preRender();
   * @see js/tooltips.js
   */
  public static function preRender(array $build) {
    $build['arrow'] = [
      '#markup' => '<div data-popper-arrow class="tooltip-arrow"></div>',
    ];

    return $build;
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks() {
    return ['preRender'];
  }

}
