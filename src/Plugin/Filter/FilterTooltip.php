<?php

namespace Drupal\tooltips\Plugin\Filter;

use Drupal\Component\Utility\Html;
use Drupal\filter\FilterProcessResult;
use Drupal\filter\Plugin\FilterBase;

/**
 * Provides a filter to instanciate tooltip elements.
 *
 * @Filter(
 *   id = "tooltip",
 *   title = @Translation("Tooltip"),
 *   description = @Translation("Will load the Tooltip JS library to instanciate <code>data-tooltip</code> elements."),
 *   type = Drupal\filter\Plugin\FilterInterface::TYPE_TRANSFORM_REVERSIBLE
 * )
 */
class FilterTooltip extends FilterBase {

  /**
   * {@inheritdoc}
   */
  public function process($text, $langcode) {
    $result = new FilterProcessResult($text);

    if (stristr($text, 'data-tooltip') !== FALSE) {
      $dom = Html::load($text);
      $xpath = new \DOMXPath($dom);
      foreach ($xpath->query('//*[@data-tooltip]') as $node) {
        // Read the data-align attribute's value, then delete it.
        $align = $node->getAttribute('data-tooltip-align');
        // $node->removeAttribute('data-align');
        // $node->setAttribute('class', implode(' ', $classes));
      }

      $result->setProcessedText(Html::serialize($dom));

      $result->addAttachments(['library' => [
        'tooltips/tooltips',
      ]]);
    }

    return $result;
  }

  /**
   * {@inheritdoc}
   */
  public function tips($long = FALSE) {
    if ($long) {
      return $this->t('
        <p>You can insert tooltips in your content. Examples:</p>
        ... @tode add details about tooltip-placement OR tooltip block reference.
      ');
    } else {
      return $this->t('Use tooltip button to add <code>data-tooltip</code> on elements.');
    }
  }

}
