<?php

namespace Drupal\tooltips\Plugin\CKEditorPlugin;

use Drupal\ckeditor\CKEditorPluginBase;
use Drupal\ckeditor\CKEditorPluginConfigurableInterface;
use Drupal\ckeditor\CKEditorPluginCssInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\editor\Entity\Editor;

/**
 * Defines the "tooltip" plugin.
 *
 * @CKEditorPlugin(
 *   id = "tooltip",
 *   label = @Translation("Tooltip"),
 *   module = "tooltips"
 * )
 */
class Tooltip extends CKEditorPluginBase implements CKEditorPluginCssInterface, CKEditorPluginConfigurableInterface {

  /**
   * Get path to plugin folder.
   */
  public function getPluginFolderPath() {
    return $this->getModulePath('tooltips') . '/js/plugins/tooltip';
  }

  /**
   * {@inheritdoc}
   */
  public function getFile() {
    return $this->getPluginFolderPath() . '/plugin.js';
  }

  /**
   * {@inheritdoc}
   */
  public function getConfig(Editor $editor) {
    return [];
  }

  /**
   * {@inheritdoc}
   */
  public function getLibraries(Editor $editor) {
    return [];
  }

  /**
   * {@inheritdoc}
   */
  public function getButtons() {
    $image_path = $this->getPluginFolderPath() . '/icons';

    return [
      'tooltip' => [
        'label' => $this->t('Add tooltip'),
        'image' => $image_path . '/tooltip.png',
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCssFiles(Editor $editor) {
    return [
      $this->getModulePath('tooltips') . '/css/plugins/tooltips/ckeditor.tooltip.css',
    ];
  }

  /**
   * {@inheritdoc}
   *
   * @see \Drupal\editor\Form\EditorImageDialog
   * @see editor_image_upload_settings_form()
   */
  public function settingsForm(array $form, FormStateInterface $form_state, Editor $editor) {
    $settings = $editor->getSettings()['plugins'][$this->getPluginId()] ?? [];

    $form['placement'] = [
      '#type' => 'select',
      '#title' => t('Placement'),
      '#description' => t('Default position of tooltips content.'),
      '#default_value' => $settings['placement'] ?? 'top',
      '#options' => [
        'top-start' => t('Top left'),
        'top' => t('Top'),
        'top-end' => t('Top right'),
        'right-start' => t('Right top'),
        'right' => t('Right'),
        'right-end' => t('Right bottom'),
        'bottom-start' => t('Bottom left'),
        'bottom' => t('Bottom'),
        'bottom-end' => t('Bottom right'),
        'left-start' => t('Left top'),
        'left' => t('Left'),
        'left-end' => t('Left bottom'),
      ],
    ];

    return $form;
  }
}
