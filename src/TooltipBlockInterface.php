<?php

namespace Drupal\tooltips;

/**
 * Defines common methods for Tooltip blocks.
 */
interface TooltipBlockInterface {

  /**
   * Create the block content.
   *
   * @param array $build
   *   The render array, passed by reference.
   */
  public function tooltip(array &$build);

}
