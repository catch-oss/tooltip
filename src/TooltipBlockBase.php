<?php

namespace Drupal\tooltips;

use Drupal\Component\Utility\Html;
use Drupal\Core\Block\BlockBase;
use Drupal\tooltips\TooltipBlockInterface;

/**
 * Defines a base block implementation that most Tooltip blocks will extend.
 *
 * @ingroup block_api
 */
abstract class TooltipBlockBase extends BlockBase implements TooltipBlockInterface {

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
    $build['arrow'] = ['#type' => 'container'];
    $build['arrow']['#attributes']['class'][] = 'tooltip-arrow';
    $build['arrow']['#attributes']['data-popper-arrow'] = '';

    // Populate block content.
    $this->tooltip($build);

    // Attach required JS library.
    $build['#attached']['library'][] = 'tooltips/tooltips';

    return $build;
  }
}
