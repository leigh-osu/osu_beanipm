<?php

namespace Drupal\osu_beanipm_migrate\Plugin\migrate\source;

use Drupal\path\Plugin\migrate\source\d7\UrlAlias as D7UrlAlias;

/**
 * D7 URL aliases of pages and taxonomy terms.
 *
 * @MigrateSource(
 *   id = "beanipm_url_alias",
 *   source_module = "path"
 * )
 */
class UrlAlias extends D7UrlAlias {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = parent::query();
    $or = $query->orConditionGroup()
      ->condition('ua.source', 'node/%', 'LIKE')
      ->condition('ua.source', 'taxonomy/term/%', 'LIKE');
    return $query->condition($or);
  }

}
