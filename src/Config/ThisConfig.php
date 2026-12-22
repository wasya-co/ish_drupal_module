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

use Drupal\system\Entity\Menu;

use Drupal\taxonomy\Entity\Vocabulary;
use Drupal\taxonomy\Entity\Term;

use Drupal\webform\Entity\Webform;

use Symfony\Component\HttpFoundation\RedirectResponse;


use Drupal\ish_drupal_module\Config\BlocksConfig;
use Drupal\ish_drupal_module\Config\ContentTypesConfig;
use Drupal\ish_drupal_module\Config\DefaultFields;
use Drupal\ish_drupal_module\Config\LayoutConfig;
use Drupal\ish_drupal_module\Config\ModulesConfig;
use Drupal\ish_drupal_module\Config\SectionsConfig;
use Drupal\ish_drupal_module\Config\ViewsConfig;

use Drupal\ish_drupal_module\Content\NodesContent;

function fwritee($what) {
  return;
  // fwrite(STDOUT, "+++ +++ $what \n");
  // fflush(STDOUT);
  // \Drush\Drush::output()->writeln('+++ ++1 here?!');
  // // error_log("+++ +++ $what \n");
}

/*
**/
class ThisConfig {

  /*
  **/
  public static function configure_contact_us() {
    \Drupal::messenger()->addMessage('+++ +++ Start configure_contact_us()...');

    $webform = Webform::load('contact');
    if (!$webform) {
      \Drupal::messenger()->addMessage('+++ +++ Webform "contact" was not found.');
      return;
    }

    $handlers = $webform->getHandlers();
    if (!$handlers->has('email_admin')) {
      $handler_manager = \Drupal::service('plugin.manager.webform.handler');
      $handler = $handler_manager->createInstance('email', [
        'id' => 'email',
        'label' => 'Email admin',
        'handler_id' => 'email_admin',
        'status' => TRUE,
        'weight' => 0,
        'settings' => [
          'states' => ['completed'],
          'to_mail' => \Drupal::config('system.site')->get('mail'),
          'to_options' => [],
          'cc_mail' => '',
          'cc_options' => [],
          'bcc_mail' => '',
          'bcc_options' => [],
          'from_mail' => 'default',
          'from_options' => [],
          'from_name' => 'default',
          'reply_to' => '',
          'return_path' => '',
          'subject' => '[webform_submission:created] :: [site:name] :: [webform:title] :: New webform submission',
          'body' => "A new submission has been received.\n\n[webform_submission:values]",
          'excluded_elements' => [],
          'attachments' => FALSE,
          'html' => FALSE,
          'twig' => FALSE,
          'debug' => FALSE,
        ],
      ]);
      $webform->addWebformHandler($handler);
    }
  }


  /*
   * configure text editor ckeditor5
  **/
  public static function configure_text_editor() {
    $formats = ['basic_html', 'full_html'];
    foreach ($formats as $format_id) {
      $editor = Editor::load($format_id);
      if (!$editor) { continue; }
      $settings = $editor->getSettings();

      $settings['toolbar']['items'] ??= [];
      if (!in_array('alignment', $settings['toolbar']['items'])) {
        $settings['toolbar']['items'][] = 'alignment';
      }
      $settings['plugins']['ckeditor5_alignment'] ??= [];

      $editor->setSettings($settings);
      $editor->save();
    }
  }

  /*
  **/
  public static function do_initial_setup() {

    // $config_factory = \Drupal::configFactory();
    // $config_factory->getEditable('devel.settings')->delete();
    // $config_factory->getEditable('devel.toolbar.settings')->delete();
    // $config_factory->getEditable('system.menu.devel')->delete();

    ModulesConfig::install_modules();
    fwritee("Done ModulesConfig::install_modules();");
    ThisConfig::configure_text_editor();
    fwritee("Done ThisConfig::configure_text_editor();");
    ThisConfig::setup_permissions();
    fwritee("Done ThisConfig::setup_permissions();");
    ThisConfig::setup_view_modes();
    fwritee("Done ThisConfig::setup_view_modes();");
    ThisConfig::setup_tags();
    fwritee("Done ThisConfig::setup_tags();");
    ThisConfig::setup_views_config();
    fwritee("Done ThisConfig::setup_views_config();");


    ContentTypesConfig::setup_content_type('advanced_page', DefaultFields::default_node_fields );
    ContentTypesConfig::enable_layout_builder_for('advanced_page', 'full');
    fwritee("Done advanced_page");
    ContentTypesConfig::setup_content_type('article', DefaultFields::default_node_fields);
    fwritee("Done article");
    ContentTypesConfig::setup_issue();
    fwritee("Done issue");
    ContentTypesConfig::setup_slide();
    fwritee("Done slide");

    BlocksConfig::create_layout_block();
    BlocksConfig::hours_of_operation();
    BlocksConfig::copyright();

    // BlocksConfig::create_block_type('advanced_block', DefaultFields::default_block_fields);
    // BlocksConfig::setup_about_3cards();
    // BlocksConfig::create_block_type('section_about_3cards_viewref', $fields_with_ref);
    // BlocksConfig::create_block_type('section_slider_images', $fields); // slider_images should be one of the styles.

    BlocksConfig::setup_about_10();
    BlocksConfig::setup_hero_video();

    $fields_with_ref = DefaultFields::default_block_fields;
    $fields_with_ref['field_view_ref'] = DefaultFields::view_ref;
    $fields_with_ref['field_style']    = DefaultFields::select_3style;

    BlocksConfig::create_block_type('section_cta',                  DefaultFields::default_block_fields);
    BlocksConfig::create_block_type('section_list_10',              $fields_with_ref);
    BlocksConfig::create_block_type('section_slider',               $fields_with_ref);


    ViewsConfig::create_view('master', 'block_frontpage', ['display_plugin' => 'block']);

    \Drupal::configFactory()->getEditable('captcha.settings')->set('default_challenge', 'hcaptcha/hcaptcha')->save();

    ThisConfig::configure_contact_us();
  }


  /* unused?! 2026-12-21
  **/
  public static function put_block($regions) {
    $theme   = \Drupal::config('system.theme')->get('default');
    $storage = \Drupal::entityTypeManager()->getStorage('block');

    foreach ($regions as $r_name => $blocks) {
      foreach ($blocks as $c) {
        logg($c, "c in put_block()");

        [$type, $name] = explode(':', $c, 2);
        switch ($type) {
          case 'core':

            $plugin_id = $name;

            break;
          case 'menu':

            $plugin_id = "system_menu_block:$name";

            break;
          case 'basic':
          case 'layout_block':

            $block     = BlocksConfig::create_block(['type' => $type, 'info' => $name ]);
            $plugin_id = "block_content:{$block->uuid()}";

            break;
          default:
            throw new \Exception('zz5 - Not implemented');
        }

        $existing = $storage->loadByProperties([
          'plugin' => $plugin_id,
          'theme'  => $theme,
          'region' => $r_name,
        ]);
        if (!$existing) {
          $block = $storage->create([
            'id'     => "{$r_name}_{$type}_{$name}",
            'plugin' => $plugin_id,
            'theme'  => $theme,
            'region' => $r_name,
            'status' => 1,
            'weight' => 0,
          ]);
          $block->save();
        }
      }
    }
  }

  /*
  **/
  public static function put_menu_links($menu_name, $links) {
    if (!Menu::load($menu_name)) {
      Menu::create([
        'id' => $menu_name,
        'label' => $menu_name,
      ])->save();
    }

    foreach($links as $idx => $c) {
      $title  = $c['title'] ?? $c['link_text'];
      $uri    = $c['uri'] ?? $c['url'] ?? $c['link_url'];
      $weight = $c['weight'] ?? $c['options']['weight'] ?? $idx;

      $storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');
      $existing = $storage->loadByProperties([
        'title' => $title,
        'menu_name' => $menu_name,
      ]);
      if ($existing) {
        $link = reset($existing);
        $link->set('weight', $weight);
        $link->save();
      } else {
        $link = \Drupal\menu_link_content\Entity\MenuLinkContent::create([
          'title' => $title,
          'link' => [
            'uri' => str_starts_with($uri, 'http') ? $uri : "internal:{$uri}",
          ],
          'menu_name' => $menu_name,
          'weight' => $weight,
        ]);
        $link->save();
      }
    }
    \Drupal::messenger()->addMessage('done put_menu_links()');
  }

  /*
  **/
  public static function put_site_config($config) {
    $site_config = \Drupal::configFactory()->getEditable('system.site');

    if (!empty($config['name'])) {
      $site_config->set('name', $config['name']);
    }
    if (!empty($config['slogan'])) {
      $site_config->set('slogan', $config['slogan']);
    }
    if (!empty($config['mail'])) {
      $site_config->set('mail', $config['mail']);
    }

    $front = $config['page']['front'] ?? $config['front_page'] ?? NULL;
    if ($front) {
      $site_config->set('page.front', $front);
    }
    if (!empty($config['page'][403])) {
      $site_config->set('page.403', $config['page'][403]);
    }
    if (!empty($config['page'][404])) {
      $site_config->set('page.404', $config['page'][404]);
    }

    $site_config->save();

    \Drupal::messenger()->addMessage('finished put_site_config');
  }


  /*
  **/
  public static function put_theme_config($config) {
    $theme   = \Drupal::config('system.theme')->get('default');

    if ($config['logo']) {
      $file = NodesContent::file_from_url($config['logo']);
      \Drupal::configFactory()
        ->getEditable($theme . '.settings')
        ->set('logo.use_default', FALSE)
        ->set('logo.path', $file->getFileUri())
        ->save();
    }

    \Drupal::messenger()->addMessage('finished put_theme_config');
  }

  /*
   *
  **/
  public static function setup_permissions() {
    $role = \Drupal\user\Entity\Role::load('anonymous');
    if ($role && !$role->hasPermission('access user profiles')) {
      $role->grantPermission('access user profiles')->save();
    }
  }

  /*
  **/
  public static function setup_tags() {
    $vocabulary = 'tags';
    $tag_names = [ 'premium', 'Slidesets.' ];

    foreach ($tag_names as $tag_name) {
      $existing = \Drupal::entityTypeManager()
        ->getStorage('taxonomy_term')
        ->loadByProperties([
          'vid' => $vocabulary,
          'name' => $tag_name,
        ]);
      if (!$existing) {
        $term = Term::create([
          'vid' => $vocabulary,
          'name' => $tag_name,
        ]);
        $term->save();
      }
    }
  }


  /*
   * view_modes: Card, Feature, ImageThumb, Section
  **/
  public static function setup_view_modes() {
    $config_factory = \Drupal::configFactory();

    $view_modes = [
      'card' => 'Card',
      'feature' => 'Feature',
      'image_thumb' => 'Image Thumb',
      'section' => 'Section',
    ];
    foreach ($view_modes as $machine_name => $label) {
      $config_name = "core.entity_view_mode.node.$machine_name";

      $config = $config_factory->getEditable($config_name);
      if (!$config->isNew()) { continue; }

      $config->setData([
        'langcode' => 'en',
        'status' => TRUE,
        'dependencies' => [
          'module' => ['node'],
        ],
        'id' => "node.$machine_name",
        'label' => $label,
        'targetEntityType' => 'node',
        'cache' => TRUE,
      ])->save();
    }
  }

  public static function setup_views_config() {
    $user_id = 1;
    \Drupal::service('user.data')->set(
      'views_ui',
      $user_id,
      'show_advanced',
      TRUE
    );
  }

}

