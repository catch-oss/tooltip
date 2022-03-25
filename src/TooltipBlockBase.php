<?php

namespace Drupal\tooltips;

use Drupal\Component\Utility\Html;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\tooltips\TooltipBlockInterface;

/**
 * Defines a base block implementation that most Tooltip blocks will extend.
 *
 * @ingroup block_api
 */
abstract class TooltipBlockBase extends BlockBase implements TrustedCallbackInterface, TooltipBlockInterface {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'tooltip_id' => NULL,
    ] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {
    $form = parent::buildConfigurationForm($form, $form_state);

    $unique_id = $this->configuration['tooltip_id'] ?? NULL;

    $suggested = Html::getUniqueId($this->getPluginId());

    $form['tooltip_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Tooltip selector'),
      '#description' => $this->t('A unique ID used to instanciate tooltip on frontend.') . ' ' . $this->t('Can <u>not</u> be edited later.'),
      '#required' => TRUE,
      '#weight' => 9,
      '#placeholder' => $suggested,
      '#default_value' => $unique_id,
      '#disabled' => $unique_id,
    ];

    return $form;
  }


  /**
   * {@inheritdoc}
   */
  public function validateConfigurationForm(array &$form, FormStateInterface $form_state) {
    // Check unique value for tooltip_id
    $exists = FALSE;
    if (!$exists) {
      $form_state->setErrorByName('tooltip_id', $this->t('This Tooltip ID is already in use.'));
      return;
    }

    parent::validateConfigurationForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    $this->configuration['tooltip_id'] = $form_state->getValue('tooltip_id');
    parent::submitConfigurationForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $build['#attributes']['class'][] = 'tooltip';
    $build['#attributes']['class'][] = 'visually-hidden';

    $build['#attributes']['data-tooltip-id'] = $this->configuration['tooltip_id'] ?? '';

    // Custom attributes.
    $build['#pre_render'][] = '\Drupal\tooltips\TooltipBlockBase::preRender';

    // Populate block content.
    $this->tooltip($build);

    // Attach required JS library.
    $build['#attached']['library'][] = 'tooltips/tooltips';

    return $build;
  }

  /**
   * #pre_render callback for a tooltip block.
   *
   * The `[data-popper-arrow]` will be misplaced inside `.block__content`.
   * There is no way to place this element outside of the wrapper.
   * It is consequently move at this block's div root via JavaScript.
   *
   * @see \Drupal\block\BlockViewBuilder::preRender();
   * @see js/tooltips.js
   */
  public static function preRender(array $build) {
    // Popper arrow.
    // @see https://popper.js.org/docs/v2/tutorial/#arrow
    // @see https://popper.js.org/docs/v2/modifiers/arrow/
    $build['arrow'] = ['#markup' => '<div data-popper-arrow class="tooltip-arrow"></div>'];

    return $build;
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks() {
    return ['preRender'];
  }

}
