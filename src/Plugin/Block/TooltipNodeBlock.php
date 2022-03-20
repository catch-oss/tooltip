<?php

namespace Drupal\tooltips\Plugin\Block;

use Drupal\tooltips\TooltipBlockBase;

/**
 * A block to display a node in a Tooltip.
 *
 * @Block(
 *   id = "tooltip_node_block",
 *   admin_label = @Translation("Tooltip from Node"),
 *   category = @Translation("Tooltips")
 * )
 */
class TooltipNodeBlock extends TooltipBlockBase {

  // @todo Custom configuration to select a node.

  /**
   * {@inheritdoc}
   */
  public function tooltip(array &$build) {
    $build['node'] = ['#markup' => 'je suis dans le block.'];
  }

}
