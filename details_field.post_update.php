<?php

/**
 * @file
 * Post update functions for the Details Field module.
 */

use Drupal\Core\Config\Entity\ConfigEntityUpdater;
use Drupal\Core\Entity\Display\EntityViewDisplayInterface;
use Drupal\field\FieldConfigInterface;

/**
 * Updates Details fields to match the field settings and default value schema.
 */
function details_field_post_update_field_config_schema(?array &$sandbox = NULL): void {
  \Drupal::classResolver(ConfigEntityUpdater::class)->update($sandbox, 'field_config', function (FieldConfigInterface $field): bool {
    if ($field->getType() !== 'details_field') {
      return FALSE;
    }

    // The widget used to leave its "Extra Settings" form wrapper in the default
    // value, duplicating the open, name and attributes properties.
    $default_value = $field->getDefaultValueLiteral();
    foreach ($default_value as &$item) {
      unset($item['extra_settings']);
    }
    $field->setDefaultValue($default_value);

    // Saving casts the stored values to the types the schema now defines.
    return TRUE;
  });
}

/**
 * Updates view displays to match the Details element formatter schema.
 */
function details_field_post_update_formatter_settings_schema(?array &$sandbox = NULL): void {
  \Drupal::classResolver(ConfigEntityUpdater::class)->update($sandbox, 'entity_view_display', function (EntityViewDisplayInterface $display): bool {
    foreach ($display->getComponents() as $component) {
      // Saving casts the stored settings to the types the schema now defines.
      if (($component['type'] ?? NULL) === 'details_field') {
        return TRUE;
      }
    }
    return FALSE;
  });
}
