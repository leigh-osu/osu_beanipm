<?php

namespace Drupal\osu_beanipm_migrate\Plugin\migrate\source;

use Drupal\file\Plugin\migrate\source\d7\File;

/**
 * D7 files that an image item (field collection field_images) shows.
 *
 * @MigrateSource(
 *   id = "beanipm_picture_file",
 *   source_module = "file"
 * )
 */
class PictureFile extends File {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = parent::query();
    $query->innerJoin('field_data_field_picture', 'p', 'p.field_picture_fid = f.fid');
    $query->condition('p.entity_type', 'field_collection_item');
    $query->distinct();
    return $query;
  }

}
