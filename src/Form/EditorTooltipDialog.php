<?php

namespace Drupal\tooltips\Form;

use Drupal\Component\Utility\Html;
use Drupal\Core\Ajax\AjaxFormHelperTrait;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\CloseModalDialogCommand;
use Drupal\Core\Block\BlockManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Element;
use Drupal\editor\Ajax\EditorDialogSave;
use Drupal\tooltips\Plugin\CKEditorPlugin\Tooltip;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a tooltip dialog for text editors.
 */
class EditorTooltipDialog extends FormBase {

  use AjaxFormHelperTrait;

  /**
   * The block manager.
   *
   * @var \Drupal\Core\Block\BlockManagerInterface
   */
  protected $blockManager;

  /**
   * EditorTooltipDialog constructor.
   *
   * @param \Drupal\Core\Block\BlockManagerInterface $block_manager
   *   The block manager.
   */
  public function __construct(BlockManagerInterface $block_manager) {
    $this->blockManager = $block_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('plugin.manager.block')
    );
  }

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

    $form['#attached']['library'][] = 'editor/drupal.editor.dialog';

    $form['#tree'] = TRUE;
    $form['#prefix'] = '<div id="' . $wrapper_id . '">';
    $form['#suffix'] = '</div>';

    // Wrapped text.
    $tooltip_text = $tooltip_data['tooltipText'] ?? NULL;

    $form['tooltip_text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Text'),
      '#default_value' => $tooltip_text,
      '#disabled' => TRUE,
      '#access' => !empty($tooltip_text),
    ];

    // Tooltips blocks.
    $block_options = [];
    $tooltip_blocks = $this->blockManager->getGroupedDefinitions()['Tooltips'] ?? [];
    foreach ($tooltip_blocks as $id => $definition) {
      $block_options[$id] = $definition['admin_label'];
    }
    $tooltip_block = $tooltip_data['tooltip'] ?? NULL;

    $form['tooltip'] = [
      '#type' => 'select',
      '#title' => $this->t('Block'),
      '#empty_option' => $this->t('- Select -'),
      '#options' => $block_options,
      '#default_value' => $tooltip_block,
      '#disabled' => empty($block_options),
    ];

    // Manual tooltip content.
    $tooltip_content = $tooltip_data['tooltipContent'] ?? NULL;

    $form['tooltip_content'] = [
      '#type' => 'textarea',
      '#rows' => 2,
      '#title' => $this->t('Content'),
      '#description' => $this->t('Disabled if <em>Block</em> selected.'),
      '#default_value' => $tooltip_content,
      '#states' => [
        'enabled' => [
          'select[name="tooltip"]' => ['value' => ''],
        ],
      ],
    ];

    // Tooltip styling.
    $default_placement = 'top'; // @todo Configurable?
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

    // Actions
    $form['actions'] = ['#type' => 'actions'];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => empty($tooltip_content) ? $this->t('Insert') : $this->t('Update'),
      '#button_type' => 'primary',
    ];

    $form['actions']['remove'] = [
      '#type' => 'submit',
      '#value' => $this->t('Remove'),
      '#button_type' => 'danger',
      '#access' => !empty($tooltip_text),
    ];

    if ($this->isAjax()) {
      foreach (Element::children($form['actions']) as $key) {
        $form['actions'][$key]['#ajax']['callback'] = '::ajaxSubmit';
      }
    }

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Do your things
  }

  /**
   * {@inheritdoc}
   */
  protected function successfulAjaxSubmit(array $form, FormStateInterface $form_state) {
    $values = $form_state->getValues();
    unset($form['op'], $form['actions'], $form['form_build_id'], $form['form_token'], $form['form_id']);

    $parents = $form_state->getTriggeringElement()['#parents'] ?? [];
    $values['trigger'] = end($parents);

    $response = new AjaxResponse();
    $response->addCommand(new EditorDialogSave($values));
    $response->addCommand(new CloseModalDialogCommand());
    return $response;
  }

}
