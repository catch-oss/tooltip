<?php

namespace Drupal\tooltip_example\Plugin\Block;

use Drupal\tooltip\TooltipBlockBase;
use Drupal\tooltip_example\Form\TooltipExampleAjaxForm;

/**
 * Example of a custom Tooltip block.
 *
 * @Block(
 *   id = "tooltip_form_example_block",
 *   admin_label = @Translation("Tooltip Form example block"),
 *   category = @Translation("Tooltip")
 * )
 */
class TooltipFormExampleBlock extends TooltipBlockBase {

  /**
   * {@inheritdoc}
   */
  public function tooltip(array &$build) {
    $build['example'] = \Drupal::formBuilder()->getForm(TooltipExampleAjaxForm::class);
  }

}
