<?php
namespace Drupal\ish_drupal_module\Config;

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;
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

use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\node\NodeInterface;

use Drupal\taxonomy\Entity\Vocabulary;
use Drupal\taxonomy\Entity\Term;

use Drupal\ish_drupal_module\Content\NodesContent;

use Symfony\Component\HttpFoundation\RedirectResponse;

/*
 delete advanced blocks:
   drush -l mavericks.local php:eval '$storage = \Drupal::entityTypeManager()->getStorage("block_content"); foreach ($storage->loadByProperties(["type" => "advanced_block"]) as $block) { $block->delete(); }'
**/


/*
**/
class BlocksConfig {

  /* copyright is a basic block
  **/
  public static function copyright() {
    $slug = 'copyright';

    $blocks = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties([
      'type' => 'basic',
      'info' => $slug,
    ]);
    if ($blocks) {
      $block = reset($blocks);
    } else {
      $block = BlockContent::create([
        'type' => 'basic',
        'info' => $slug,
        'body' => [
          'value' => <<<HTML
            <center>
              Copyright &copy; 2026 <a href="https://wasyaco.com/">WasyaCo</a> &nbsp; All rights Reserved
            </center>
          HTML,
          'format' => 'full_html',
        ],
      ]);
      $block->save();
    }

    /* place it in the theme */
    // $theme = \Drupal::config('system.theme')->get('default');
    // if (!Block::load("{$theme}_{$slug}")) {
    //   Block::create([
    //     'id' => "{$theme}_{$slug}",
    //     'theme' => $theme,
    //     'plugin' => 'block_content:' . $block->uuid(),
    //     'region' => 'footer_fifth',
    //     'weight' => 0,
    //     'visibility' => [],
    //     'settings' => [
    //       'id' => 'block_content:' . $block->uuid(),
    //       'label' => 'Copyright',
    //       'label_display' => false,
    //       'provider' => 'block_content',
    //       'view_mode' => 'full',
    //     ],
    //   ])->save();
    // }

    return $block;
  }

  /*
   * the block must have been already setup.
   * and this doesn't place the block?! but only creates it.
  **/
  public static function create_block($config) {
    logg($config, 'BlocksConfig.create_block()');
    \Drupal::messenger()->addMessage( "BlocksConfig.create_block() {$config['type']}:{$config['info']}" );

    if (!$config['info']) {
      throw new \Exception("create_block() expects key 'info'.");
    }
    if (!$config['type']) {
      throw new \Exception("create_block() expects key 'type'.");
    }

    $is_replace = $config['meta']['replace'] ?? false;
    $is_update  = $config['meta']['update']  ?? false;

    $storage = \Drupal::entityTypeManager()->getStorage('block_content');
    $existing = $storage->loadByProperties([ 'type' => $config['type'], 'info' => $config['info'] ]);
    if (!empty($existing)) {
      $existing = reset($existing);
      if ($is_replace) {
        $existing->delete();
      } elseif ($is_update) {
        // continue
        $block = $existing;
      } else {
        return $existing;
      }
    }

    if ($is_update) {
      $_fields = NodesContent::prepare_field_values($config['fields'] ?? []);
      foreach ($_fields as $key => $value) {
        if ($block->hasField($key)) {
          $block->set($key, $value);
        }
      }
    } else {
      $block = BlockContent::create(array_merge(
        $config,
        NodesContent::prepare_field_values($config['fields'] ?? [])
      ));
    }
    $block->save();

    return $block;
  }

  /*
   * hours_of_operation, a basic block.
  **/
  public static function hours_of_operation() {
    $slug = 'hours_of_operation';

    $blocks = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties([
      'type' => 'basic',
      'info' => $slug,
    ]);
    if ($blocks) {
      $block = reset($blocks);
    } else {
      $block = BlockContent::create([
        'type' => 'basic',
        'info' => $slug,
        'body' => [
          'value' => <<<HTML
            <ul>
              <li>Monday: Closed</li>
              <li>Tuesday: 9:00 AM -- 6:00 PM</li>
              <li>Wednesday: 9:00 AM -- 6:00 PM</li>
              <li>Thursday: 9:00 AM -- 6:00 PM</li>
              <li>Friday: 9:00 AM -- 6:00 PM</li>
              <li>Saturday: 9:00 AM -- 2:00 PM</li>
              <li>Sunday: Closed</li>
            </ul>
          HTML,
          'format' => 'full_html',
        ],
      ]);
      $block->save();
    }

    /* place it in the theme */
    // $theme = \Drupal::config('system.theme')->get('default');
    // if (!Block::load("{$theme}_{$slug}")) {
    //   Block::create([
    //     'id' => "{$theme}_{$slug}",
    //     'theme' => $theme,
    //     'plugin' => 'block_content:' . $block->uuid(),
    //     'region' => 'footer_first',
    //     'weight' => 0,
    //     'visibility' => [],
    //     'settings' => [
    //       'id' => 'block_content:' . $block->uuid(),
    //       'label' => 'Hours of Operation',
    //       'label_display' => true,
    //       'provider' => 'block_content',
    //       'view_mode' => 'full',
    //     ],
    //   ])->save();
    // }

    return $block;
  }


  /*
  **/
  public static function create_block_type($block_type, $fields) {
    if (!BlockContentType::load($block_type)) {
      BlockContentType::create([
        'id' => $block_type,
        'label' => $block_type,
        'revision' => TRUE,
      ])->save();
    }

    $form_display = EntityFormDisplay::load("block_content.$block_type.default");
    if (!$form_display) {
      $form_display = EntityFormDisplay::create([
        'targetEntityType' => 'block_content',
        'bundle' => $block_type,
        'mode' => 'default',
        'status' => TRUE,
      ]);
    }

    $display = EntityViewDisplay::load("block_content.$block_type.full");
    if (!$display) {
      $display = EntityViewDisplay::create([
        'targetEntityType' => 'block_content',
        'bundle' => $block_type,
        'mode'   => 'full',
        'status' => TRUE,
      ]);
    }

    foreach ($fields as $field_name => $field_c) {
      $storage = FieldStorageConfig::loadByName('block_content', $field_name);
      if (!$storage) {
        FieldStorageConfig::create([
          'field_name'  => $field_name,
          'entity_type' => 'block_content',
          'type'        => $field_c['type'],
          'cardinality' => $field_c['cardinality'] ?? 1,
          'settings'    => $field_c['field_storage_config_settings'] ?? [],
        ])->save();
      }
      elseif ($field_name === 'field_style' && empty($storage->getSetting('allowed_values')) && !empty($field_c['field_storage_config_settings']['allowed_values'])) {
        $storage->setSetting('allowed_values', $field_c['field_storage_config_settings']['allowed_values']);
        $storage->save();
      }
      if (!FieldConfig::loadByName('block_content', $block_type, $field_name)) {
        FieldConfig::create([
          'bundle'        => $block_type,
          'default_value' => $field_c['default_value'] ?? [],
          'entity_type'   => 'block_content',
          'field_name'    => $field_name,
          'label'         => $field_name,
          'required'      => FALSE,
          'settings'      => $field_c['field_config_settings'] ?? [],
          'translatable'  => $field_c['translatable'] ?? false,
        ])->save();
      }
      $form_display->setComponent($field_name, [
        'type'     => $field_c['form_display'],
        'settings' => $field_c['form_display_settings'] ?? [],
      ])->save();
      $display->setComponent($field_name, [
        'label' => 'hidden',
        'type'  => $field_c['display'],
      ])->save();
    } // end fields foreach

  }

  /*
  **/
  public static function setup_about_10() {
    $section_name = 'section_about_10';
    $fields = [
      'field_class_name'  => DefaultFields::string,
      'field_custom_css'  => DefaultFields::string_long,
      'field_style'       => DefaultFields::select_3style,
      'field_is_reverse'  => DefaultFields::toggle,

      'field_tagline'     => DefaultFields::string,
      'field_subtitle'    => DefaultFields::text,
      'body'              => DefaultFields::body,

      'field_image_hero'  => DefaultFields::image_url,
      'field_image_thumb' => DefaultFields::image,
      'field_icon'        => DefaultFields::file,

      'field_link_text'   => DefaultFields::string,
      'field_link_url'    => DefaultFields::string,

    ];
    self::create_block_type($section_name, $fields);
  }

  /* OK
  **/
  public static function setup_about_3cards() {
    $section_name = 'section_about_3cards';
    $fields = [
      'field_tagline'    => DefaultFields::string,
      'field_subtitle'    => DefaultFields::text,
      'body'              => DefaultFields::body,

      'field_class_name'  => DefaultFields::string,
      'field_custom_css'  => DefaultFields::string_long,

      'field_link_text'   => DefaultFields::string,
      'field_link_url'    => DefaultFields::string,

      'field_1_subtitle'    => DefaultFields::text,
      'field_1_body'        => DefaultFields::text_long,
      'field_1_icon'        => DefaultFields::file,

      'field_2_subtitle'    => DefaultFields::text,
      'field_2_body'        => DefaultFields::text_long,
      'field_2_icon'        => DefaultFields::file,

      'field_3_subtitle'    => DefaultFields::text,
      'field_3_body'        => DefaultFields::text_long,
      'field_3_icon'        => DefaultFields::file,
    ];
    self::create_block_type($section_name, $fields);
  }

  /*
   * section_callout_parallax
   * 20261205 no longer used: use generic config
  **/
  /* public static function setup_callout_parallax() {
    $section_name = 'section_callout_parallax';
    $fields = [
      'body'              => DefaultFields::body,
      'field_class_name'  => DefaultFields::string,
      'field_custom_css'  => DefaultFields::string_long,
      'field_image_hero'  => DefaultFields::image_url,
      'field_image_thumb' => DefaultFields::image,
      'field_link_text'   => DefaultFields::string,
      'field_link_url'    => DefaultFields::string,
      'field_subtitle'    => DefaultFields::text,
    ];
    self::create_block_type($section_name, $fields);
  } */


  /*
   * section_hero_video
  **/
  public static function setup_hero_video() {
    $section_name = 'section_hero_video';
    $fields = [
      'body'             => DefaultFields::body,
      'field_autoplay'   => DefaultFields::toggle,
      'field_class_name' => DefaultFields::string,
      'field_video_file' => DefaultFields::file,
      'field_image_hero' => DefaultFields::image_url,
    ];
    self::create_block_type($section_name, $fields);
  }

  /*
  **/
  public static function setup_list_10() {
    $section_name = 'section_list_10';
    $fields = [
      'body'              => DefaultFields::body,
      'field_class_name'  => DefaultFields::string,
      'field_custom_css'  => DefaultFields::string_long,
      'field_style'       => DefaultFields::select_3style,
      // 'field_is_reverse'  => DefaultFields::toggle,

      'field_subtitle'    => DefaultFields::text,
      'field_view_ref' => DefaultFields::view_ref,
      // 'body'              => DefaultFields::body,

      // 'field_image_hero'  => DefaultFields::image_url,
      // 'field_image_thumb' => DefaultFields::image,

      // 'field_link_text'   => DefaultFields::string,
      // 'field_link_url'    => DefaultFields::string,
    ];
    self::create_block_type($section_name, $fields);
  }

  public static function create_layout_block() {
    $entity_type_manager = \Drupal::entityTypeManager();
    $created = FALSE;

    if (!BlockContentType::load('layout_block')) {
      $created = TRUE;

      $values = [
        'id' => 'layout_block',
        'label' => 'Layout block',
        'revision' => TRUE,
        'description' => 'layout_block',
      ];

      BlockContentType::create($values)->save();
    }

    $fields = [
      'body' => DefaultFields::body,
    ];
    self::create_block_type('layout_block', $fields);

    $display_repository = \Drupal::service('entity_display.repository');
    if (EntityViewDisplay::load('block_content.layout_block.full')) {
      $view_modes = ['full'];
    } else {
      $view_modes = ['default'];
    }
    foreach ($view_modes as $view_mode) {
      $display = $display_repository->getViewDisplay('block_content', 'layout_block', $view_mode);
      if ($display instanceof LayoutBuilderEntityViewDisplayInterface) {
        $display->enableLayoutBuilder();
        $display->setOverridable(TRUE);
      } else {
        $display->setThirdPartySetting('layout_builder', 'enabled', TRUE);
        $display->setThirdPartySetting('layout_builder', 'allow_custom', TRUE);
      }
      $display->save();
    }

    return $created
      ? t('Created the layout_block block type with Layout Builder enabled.')
      : t('The layout_block block type already exists. Layout Builder is enabled for it.');
  }

}
