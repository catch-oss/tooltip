<?php

namespace Drupal\tooltip\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Returns responses for tooltip module routes.
 */
class TooltipController extends ControllerBase {

  /**
   * The date formatter service.
   *
   * @var \Drupal\Core\Datetime\DateFormatterInterface
   */
  protected $dateFormatter;

  /**
   * Constructs a \Drupal\aggregator\Controller\TooltipController object.
   *
   * @param \Drupal\Core\Datetime\DateFormatterInterface $date_formatter
   *   The date formatter service.
   */
  public function __construct(DateFormatterInterface $date_formatter) {
    $this->dateFormatter = $date_formatter;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('date.formatter')
    );
  }

  /**
   * Presents the aggregator feed creation form.
   *
   * @return \Symfony\Component\HttpFoundation\JsonResponse
   *   A JSON response containing the block content in "html".
   */
  public function getBlock(string $uuid) {
    // Lookup for a block.
    $blocks = $this->entityTypeManager()->getStorage('block')
      ->loadByProperties(['uuid' => $uuid]);

    // Lookup for a content block.
    if (empty($blocks)) {
      if ($this->entityTypeManager()->hasHandler('block_content', 'storage')) {
        $blocks = $this->entityTypeManager()->getStorage('block_content')
          ->loadByProperties(['uuid' => $uuid]);
      }
    }

    $content = NULL;

    if ($block = reset($blocks) ?? NULL) {
      $content = 'Hellomoto';
    }

    $response = new JsonResponse([
      'content' => $content,
    ], 201);

    // Required to verify Ajax call.
    $response->headers->set('X-Drupal-Ajax-Token', 1);

    return $response;
  }

}
