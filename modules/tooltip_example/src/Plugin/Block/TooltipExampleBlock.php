<?php

namespace Drupal\tooltip_example\Plugin\Block;

use Drupal\tooltip\TooltipBlockBase;

/**
 * Example of a custom Tooltip block.
 *
 * @Block(
 *   id = "tooltip_example_block",
 *   admin_label = @Translation("Tooltip example block"),
 *   category = @Translation("Tooltip")
 * )
 */
class TooltipExampleBlock extends TooltipBlockBase {

  /**
   * {@inheritdoc}
   */
  public function tooltip(array &$build) {
    $build['example'] = ['#markup' => t('This is an example tooltip in a block.')];
  }

}
