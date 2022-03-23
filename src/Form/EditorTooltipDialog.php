<?php

namespace Drupal\tooltips\Form;

use Drupal\Component\Utility\Html;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\CloseModalDialogCommand;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\editor\Ajax\EditorDialogSave;
use Drupal\tooltips\Plugin\CKEditorPlugin\Tooltip;

/**
 * Provides a tooltip dialog for text editors.
 */
class EditorTooltipDialog extends FormBase {

  public function getFormId() {
    return 'tooltip_widget';
  }

  public function buildForm(array $form, FormStateInterface $form_state, $a = NULL) {
    // Data from the text editor.
    $tooltip_data = $form_state->get('tooltip_data') ?: [];

    // Must be cached on first load or will be lost on form rebuilt.
    if (isset($form_state->getUserInput()['editor_object'])) {
      $tooltip_data = $form_state->getUserInput()['editor_object'] ?? [];
      $form_state->set('tooltip_data', $tooltip_data);
      $form_state->setCached(TRUE);
    }

    $wrapper_id = Html::getUniqueId($this->getFormId());
    $form_state->set('wrapper_id', $wrapper_id);

    $form['#attached']['library'][] = 'editor/drupal.editor.dialog';

    $form['#tree'] = TRUE;
    $form['#prefix'] = '<div id="' . $wrapper_id . '">';
    $form['#suffix'] = '</div>';

    // @todo Create vertical tabs.
    // @todo Add block autocomplete field.


    $tooltip_text = $tooltip_data['tooltipText'] ?? NULL;

    $form['tooltip_text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Text'),
      '#default_value' => $tooltip_text,
      '#disabled' => TRUE,
      '#access' => !empty($tooltip_text),
    ];

    $form['tooltip_content'] = [
      '#type' => 'textarea',
      '#rows' => 2,
      '#title' => $this->t('Content'),
      '#default_value' => $tooltip_data['tooltipContent'] ?? NULL,
    ];

    $default_placement = 'top';

    $form['tooltip_placement'] = [
      '#type' => 'select',
      '#title' => $this->t('Position'),
      '#options' => Tooltip::getPlacementOptions(),
      '#default_value' => $tooltip_data['tooltipPlacement'] ?? $default_placement,
    ];

    $form['tooltip_arrow'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Display arrow'),
      '#default_value' => $tooltip_data['tooltipArrow'] ?? TRUE,
    ];

    $form['actions'] = ['#type' => 'actions'];

    $form['actions']['save_modal'] = [
      '#type' => 'submit',
      '#value' => $this->t('Save'),
      // No regular submit-handler. This form only works via JavaScript.
      '#submit' => [],
      '#ajax' => [
        'callback' => '::submitForm',
        'event' => 'click',
      ],
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $response = new AjaxResponse();

    if ($form_state->getErrors()) {
      unset($form['#prefix'], $form['#suffix']);
      $form['status_messages'] = [
        '#type' => 'status_messages',
        '#weight' => -10,
      ];

      $wrapper_id = $form_state->get('wrapper_id');
      $response->addCommand(new HtmlCommand('#' . $wrapper_id, $form));
    } else {
      $response->addCommand(new EditorDialogSave($form_state->getValues()));
      $response->addCommand(new CloseModalDialogCommand());
    }

    return $response;
  }

}
