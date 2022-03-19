<?php

namespace Drupal\tooltips\Controller;

use Drupal\block\BlockInterface;
use Drupal\Core\Controller\ControllerBase;

/**
 * Handler tooltips-related routes.
 */
class TooltipsController extends ControllerBase {

  /**
   * Get a block title.
   *
   * @param \Drupal\block\BlockInterface $block
   *   The block being requested.
   *
   * @return string
   *   The block title.
   */
  public function blockTitle(BlockInterface $block) {
    return $block->label();
  }

  /**
   * Get a tooltip block.
   *
   * @param \Drupal\block\BlockInterface $block
   *   The block being requested.
   *
   * @return array
   *   The block as a render array or nothing.
   */
  public function blockAccess(BlockInterface $block) {
    return $block->access($this->currentUser(), TRUE);
  }

  /**
   * Get a tooltip block.
   *
   * @param \Drupal\block\BlockInterface $block
   *   The block being requested.
   *
   * @return array
   *   The block as a render array or nothing.
   */
  public function blockDisplay(BlockInterface $block) {
    $build = [];

    // Security check to prevent pirates intentions.
    $access = $block->access($this->currentUser(), TRUE);

    if (!$access->isForbidden()) {
      // Render block.
      $build[$block->id()] = $this->entityTypeManager()
        ->getViewBuilder('block')
        ->view($block, 'tooltip');
    }

    $build['#access'] = $access;

    return $build;
  }

}
