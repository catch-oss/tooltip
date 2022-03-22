<?php

namespace Drupal\tooltips_example\Plugin\Block;

use Drupal\tooltips\TooltipBlockBase;

/**
 * Example of a custom Tooltip block.
 *
 * @Block(
 *   id = "tooltips_example_block",
 *   admin_label = @Translation("Tooltip example block"),
 *   category = @Translation("Tooltips")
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
