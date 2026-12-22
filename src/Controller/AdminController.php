<?php

namespace Drupal\ish_drupal_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\Component\Serialization\Yaml;

use Drupal\ish_drupal_module\Config\BlocksConfig;
use Drupal\ish_drupal_module\Config\ContentTypesConfig;
use Drupal\ish_drupal_module\Config\LayoutConfig;
use Drupal\ish_drupal_module\Config\ThisConfig;
use Drupal\ish_drupal_module\Config\ViewsConfig;
use Drupal\ish_drupal_module\Content\NodesContent;

/*
**/
class AdminController extends ControllerBase {


  /*
   * admin_home
  **/
  public function index() {
    return [
      '#secondary_menu_links' => [
        [
          'title' => 'Replace content yaml',
          'url' => Url::fromRoute('ish_drupal_module.admin_put_content')->toString(),
        ],
        [
          'confirm' => true,
          'title' => 'Recreate layout',
          'url' => Url::fromRoute('ish_drupal_module.admin_recreate_layout')->toString(),
        ],
        [
          'confirm' => true,
          'title' => 'Replace Datadir',
          'url' => Url::fromRoute('ish_drupal_module.admin_replace_datadir')->toString(),
        ],
        [
          'title' => 'Settings',
          'url' => Url::fromRoute('ish_drupal_module.admin_settings')->toString(),
        ],
        [
          'title' => 'Content Types Form',
          'url' => Url::fromRoute('ish_drupal_module.admin_content_types_edit')->toString(),
        ],
      ],
      '#theme' => 'admin_home',
    ];
  }

  public function sections() {
    return [
      '#theme' => 'admin_sections',
    ];
  }


  public function recreate_layout() {
    LayoutConfig::clear();
    LayoutConfig::setup_marketing_site();

    $this->messenger()->addStatus($this->t('Layout recreated.'));
    return $this->redirect('ish_drupal_module.admin_home');
  }

  /*
   * processes a content yaml file.
   * only creates a block or a node so far.
  **/
  public function replace_content_yml($filepath) {
    $yaml_file = Yaml::decode(file_get_contents($filepath));

    foreach ($yaml_file ?? [] as $item) {
      logg($item, 'item');
      $this->messenger()->addMessage("Churning item: {$item}");

      // [$entity_type, $name] = explode(':', 'advanced_block:copyright', 2);

      switch($item['type']) {
        case 'advanced_block':
        case 'basic':
        case 'layout_block':
        case 'section_about_10':
        case 'section_callout_parallax':
        case 'section_cta':
        case 'section_list_10':
          BlocksConfig::create_block($item);

        //   break;
        // case 'layout_block':
        //   ThisConfig::put_block($item['regions']);

          break;
        case 'issue':
        case 'slide':
          NodesContent::create_node($item);

          break;
        case 'layout':
          LayoutConfig::place_blocks($item['regions']);

          break;
        case 'layout':

          LayoutConfig::place_blocks($item['regions']);

          break;
        case 'menu':

          ThisConfig::put_menu_links($item['id'], $item['links']);

          break;
        case 'site_config':

            ThisConfig::put_site_config($item);

            break;
        case 'theme_config':

          ThisConfig::put_theme_config($item);

          break;
        case 'webform':
          NodesContent::create_webform($item);
          break;

        case 'view':
          ViewsConfig::create_view($item['view_id'], $item['display_name'], $item);
          break;

        default:
          throw new \Exception( "{$item['type']} :: zz3 - Not implemented" );
      }

      $this->messenger()->addMessage('Churned a content yaml.');
    }
  }

  /*
   * runs replace_content_yml() on every yml file in data/$sitename,
   * sequentially, alphabetically.
  **/
  public function replace_datadir() {
    $sitename = basename(\Drupal::getContainer()->getParameter('site.path'));
    // logg($sitename, 'sitename');
    $module_path = \Drupal::service('extension.list.module')->getPath('ish_drupal_module');
    $dir = DRUPAL_ROOT . "/{$module_path}/data/{$sitename}";
    logg($dir, 'dir');

    $files = glob("{$dir}/*.yml") ?: [];
    sort($files);

    logg($files, 'files');

    foreach ($files as $filepath) {
      $this->replace_content_yml($filepath);
    }

    $this->messenger()->addStatus($this->t('Datadir replaced.'));
    return $this->redirect('ish_drupal_module.admin_home');
  }

}


