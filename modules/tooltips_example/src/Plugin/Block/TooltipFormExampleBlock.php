<?php

namespace Drupal\tooltips_example\Plugin\Block;

use Drupal\tooltips\TooltipBlockBase;
use Drupal\tooltips_example\Form\TooltipExampleAjaxForm;

/**
 * Example of a custom Tooltip block.
 *
 * @Block(
 *   id = "tooltips_form_example_block",
 *   admin_label = @Translation("Tooltip Form example block"),
 *   category = @Translation("Tooltips")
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
