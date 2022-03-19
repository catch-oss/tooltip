<?php

namespace Drupal\tooltips\Plugin\Block;

use Drupal\tooltips\TooltipBlockBase;

/**
 * Example of a custom Tooltip block.
 *
 * @Block(
 *   id = "tooltip_example_block",
 *   admin_label = @Translation("Tooltip example block"),
 *   category = @Translation("Tooltips")
 * )
 */
class TooltipExampleBlock extends TooltipBlockBase {

  /**
   * {@inheritdoc}
   */
  public function tooltip(array &$build) {
    $build['node'] = ['#markup' => 'je suis dans le block.'];
  }

}
