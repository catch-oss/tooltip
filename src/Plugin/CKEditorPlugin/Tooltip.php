<?php

namespace Drupal\tooltips\Plugin\CKEditorPlugin;

use Drupal\ckeditor\CKEditorPluginBase;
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
class Tooltip extends CKEditorPluginBase {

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
  public function getButtons() {
    $image_path = $this->getPluginFolderPath() . '/icons';

    return [
      'tooltip' => [
        'label' => $this->t('Add tooltip'),
        'image' => $image_path . '/tooltip.png',
      ],
    ];
  }

}
