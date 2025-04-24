<?php

namespace Drupal\details_field\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'details_field_summary' formatter.
 */
#[FieldFormatter(
  id: 'details_field_summary',
  label: new TranslatableMarkup('Details summary'),
  field_types: [
    'details_field',
  ],
)]
class DetailsFieldSummaryFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];

    // The ProcessedText element already handles cache context & tag bubbling.
    // @see \Drupal\filter\Element\ProcessedText::preRenderText()
    foreach ($items as $delta => $item) {
      $elements[$delta] = [
        '#type' => 'processed_text',
        '#text' => $item->summary,
        '#format' => $item->summary_format,
        '#langcode' => $item->getLangcode(),
      ];
    }

    return $elements;
  }

}
