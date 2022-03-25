<?php

namespace Drupal\tooltips\Form;

use Drupal\Component\Utility\Html;
use Drupal\Core\Ajax\AjaxFormHelperTrait;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\CloseModalDialogCommand;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Element;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\editor\Ajax\EditorDialogSave;
use Drupal\editor\Entity\Editor;
use Drupal\tooltips\Plugin\CKEditorPlugin\Tooltip;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a tooltip dialog for text editors.
 */
class EditorTooltipDialog extends FormBase {

  use AjaxFormHelperTrait;

  /**
   * The module handler.
   *
   * @var \Drupal\Core\Extension\ModuleHandlerInterface
   */
  protected $moduleHandler;

  /**
   * The route match.
   *
   * @var \Drupal\Core\Routing\RouteMatchInterface
   */
  protected $routeMatch;

  /**
   * The existing placed blocks.
   *
   * @var array
   */
  protected $blocks;

  /**
   * EditorTooltipDialog constructor.
   */
  public function __construct(ModuleHandlerInterface $module_handler, RouteMatchInterface $route_match, EntityTypeManagerInterface $entity_type_manager) {
    $this->moduleHandler = $module_handler;
    $this->routeMatch = $route_match;
    $this->blocks = $entity_type_manager->getStorage('block')->loadMultiple();
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('module_handler'),
      $container->get('current_route_match'),
      $container->get('entity_type.manager')
    );
  }

  public function getFormId() {
    return 'tooltips_editor_dialog_form';
  }

  private function getDefaultSettings(FormStateInterface $form_state) {
    // Get preloaded settings.
    if ($already_loaded_settings = $form_state->get('default_settings')) {
      return $already_loaded_settings;
    }

    // Get settings from tooltip button placed in the Editor.
    $default_settings = [
      'text' => t('Tootip text'),
      'placement' => 'top',
      'arrow' => true,
    ];

    $editor = $this->routeMatch->getParameter('editor');

    if ($editor instanceof Editor && $this->moduleHandler->moduleExists('ckeditor')) {
      $tooltip_plugin = \Drupal::service('plugin.manager.ckeditor.plugin')
        ->createInstance('tooltip');
      $default_settings = $tooltip_plugin->getConfig($editor)['tooltip'] ?? [];
    }

    return $default_settings;
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    // Get default settings.
    $default_settings = $this->getDefaultSettings($form_state);
    $form_state->set('default_settings', $default_settings);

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
    $tooltip_text = $tooltip_data['text'] ?? NULL;
    $form['text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Text'),
      '#default_value' => $tooltip_text ?? $default_settings['text'],
      '#disabled' => TRUE,
      '#access' => !empty($tooltip_text),
    ];

    // Tooltips blocks.
    $block_options = [];
    foreach ($this->blocks as $id => $block) {
      if ($tooltip_id = $block->getPlugin()->getConfiguration()['tooltip_id'] ?? NULL) {
        $block_options[$tooltip_id] = $block->label();
      }
    }
    $tooltip_block = $tooltip_data['block'] ?? NULL;
    $form['block'] = [
      '#type' => 'select',
      '#title' => $this->t('Block'),
      '#empty_option' => $this->t('- Select -'),
      '#options' => $block_options,
      '#default_value' => str_replace('-', '_', $tooltip_block),
      '#disabled' => empty($block_options),
    ];

    // Manual tooltip content.
    $tooltip_content = $tooltip_data['content'] ?? NULL;
    $form['content'] = [
      '#type' => 'textarea',
      '#rows' => 1,
      '#title' => $this->t('Content'),
      '#description' => $this->t('Disabled if <em>Block</em> selected.'),
      '#default_value' => $tooltip_content,
      '#states' => [
        'visible' => [
          'select[name="block"]' => ['value' => ''],
        ],
        'enabled' => [
          'select[name="block"]' => ['value' => ''],
        ],
      ],
    ];

    // Tooltip styling.
    $form['placement'] = [
      '#type' => 'select',
      '#title' => $this->t('Position'),
      '#options' => Tooltip::getPlacementOptions(),
      '#default_value' => $tooltip_data['placement'] ?? $default_settings['placement'],
    ];
    $form['arrow'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Display arrow'),
      '#default_value' => $tooltip_data['arrow'] ?? $default_settings['arrow'],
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

    // Reformat Block ID to match rendered array.
    // @see \Drupal\tooltips\TooltipBlockBase::build();
    $values['block'] = Html::getClass($values['block']);

    $response = new AjaxResponse();
    $response->addCommand(new EditorDialogSave($values));
    $response->addCommand(new CloseModalDialogCommand());
    return $response;
  }

}
