<?php
namespace Drupal\ish_drupal_module\Config;

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContentType;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\Entity\EntityFormDisplay;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\Core\Entity\Entity\EntityViewMode;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

use Drupal\editor\Entity\Editor;

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\filter\Entity\FilterFormat;

use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\node\NodeInterface;

use Drupal\taxonomy\Entity\Vocabulary;
use Drupal\taxonomy\Entity\Term;

use Symfony\Component\HttpFoundation\RedirectResponse;


use Drupal\ish_drupal_module\Config\DefaultFields;

/*
 * alphabetized : )
**/
class ContentTypesConfig {


  /*
  **/
  public static function enable_layout_builder_for($content_type, $display_mode) {
    $default_display = EntityViewDisplay::load("node.$content_type.default");
    if (!$default_display) {
      $default_display = EntityViewDisplay::create([
        'targetEntityType' => 'node',
        'bundle' => $content_type,
        'mode' => 'default',
        'status' => TRUE,
      ]);
    }
    $default_display->setThirdPartySetting('layout_builder', 'enabled', TRUE);
    $default_display->setThirdPartySetting('layout_builder', 'allow_custom', TRUE);
    $default_display->save();

    if ('default' != $display_mode) {
      $display = EntityViewDisplay::load("node.$content_type.$display_mode");
      if (!$display) {
        $display = EntityViewDisplay::create([
          'targetEntityType' => 'node',
          'bundle' => $content_type,
          'mode' => $display_mode,
          'status' => TRUE,
        ]);
      }
      $display->setThirdPartySetting('layout_builder', 'enabled', TRUE);
      $display->setThirdPartySetting('layout_builder', 'allow_custom', TRUE);
      $display->save();
    }
  }

  /*
  **/
  public static function setup_content_type($content_type, $fields) {
    if (NodeType::load($content_type)) {
      \Drupal::messenger()->addMessage( "{$content_type} already exists - skipping." );
      return;
    }

    NodeType::create([
      'type' => $content_type,
      'name' => $content_type,
      'description'  => $content_type,
      'new_revision' => FALSE,
      'preview_mode' => DRUPAL_OPTIONAL,
      'display_submitted' => FALSE,
    ])->save();


    $form_display = EntityFormDisplay::load("node.$content_type.default");
    if (!$form_display) {
      $form_display = EntityFormDisplay::create([
        'targetEntityType' => 'node',
        'bundle' => $content_type,
        'mode'   => 'default',
        'status' => TRUE,
      ]);
    }


    $displays = [];
    foreach (['card', 'teaser', 'full'] as $view_mode) {
      $displays[$view_mode] = EntityViewDisplay::load("node.$content_type.$view_mode");
      if (!$displays[$view_mode]) {
        $displays[$view_mode] = EntityViewDisplay::create([
          'targetEntityType' => 'node',
          'bundle' => $content_type,
          'mode'   => $view_mode,
          'status' => TRUE,
        ]);
        $displays[$view_mode]->save();
      }
    }
    $display = $displays['full'];


    foreach($fields as $field => $field_c) {

      $storage = FieldStorageConfig::loadByName('node', $field);
      if (!$storage) {
        $storage = FieldStorageConfig::create([
          'field_name'  => $field,
          'entity_type' => 'node',
          'type'        => $field_c['type'],
          'cardinality' => $field_c['cardinality'] ?? 1,
          'settings'    => $field_c['field_storage_config_settings'] ?? [],
        ]);
        $storage->save();
      }
      $field_cfg = FieldConfig::loadByName('node', $content_type, $field);
      if (!$field_cfg) {
        $field_cfg = FieldConfig::create([
          'field_storage' => $storage,
          'bundle'        => $content_type,
          'label'         => $field,
          'required'      => FALSE,
          'translatable'  => !!( $field_c['translatable'] ?? false ),
          'settings'      => $field_c['field_config_settings'] ?? [],
        ])->save();
      }

      $form_display ->setComponent($field, [
        'type'     => $field_c['form_display'],
        'weight'   => 20,
        'region'   => 'content',
        'settings' => $field_c['form_display_settings'] ?? [],
      ])->save();

      if ($field_c['display'] ?? null) {
        $display->setComponent($field, [
          'type'     => $field_c['display'],
          'label'    => 'hidden',
          'weight'   => 20,
          'region'   => 'content',
          'settings' => [],
        ])->save();
      }

    } // END fields loop

    \Drupal::messenger()->addMessage( "Created `{$content_type}`." );

  } // END setup_content_type()

  /*
  **/
  public static function setup_directory_item() {
    // ContentTypesConfig::setup_content_type('directory_item', ContentTypesConfig::content_types['advanced_page']);
    // ContentTypesConfig::setup_content_type('directory_item', ContentTypesConfig::content_types['marketing_block']);
    // ViewsConfig::setup_display_for('directory_item', 'teaser', ViewsConfig::default_teaser);
  }

  /*
   * issue is same as advanced_page, but without image_hero.
  **/
  public static function setup_issue() {
    $fields = DefaultFields::default_node_fields;
    unset( $fields['field_image_hero'] );
    self::setup_content_type('issue', $fields);
    self::enable_layout_builder_for('issue', 'full');
    LayoutConfig::no_pagetitle_for_issue();
  }

  /*
   * slide looks like a block, even though it's a node?
  **/
  public static function setup_slide() {
    $fields = DefaultFields::default_block_fields;
    $fields['field_tags'] = DefaultFields::tags;
    self::setup_content_type('slide', $fields);
  }

}



