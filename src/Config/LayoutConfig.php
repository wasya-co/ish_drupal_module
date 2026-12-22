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

use Symfony\Component\HttpFoundation\RedirectResponse;

class LayoutConfig {

  /*
  **/
  public static function clear() {
    $theme = \Drupal::config('system.theme')->get('default');
    $blocks = \Drupal\block\Entity\Block::loadMultiple();
    foreach ($blocks as $block) {
      if ($block->getTheme() === $theme) {
        $block->delete();
      }
    }
  }

  /*
  **/
  public static function setup_marketing_site() {
    $theme = \Drupal::config('system.theme')->get('default');
    $hours_of_operation = BlocksConfig::hours_of_operation();
    $copyright = BlocksConfig::copyright();

    $regions_blocks = [
      'header' => [
        'site_branding' => [
          'plugin' => 'system_branding_block',
          'provider' => 'system',
          'settings' => [
            'id' => 'system_branding_block',
            'provider' => 'system',
            'use_site_logo' => TRUE,
            'use_site_name' => TRUE,
          ],
        ],
      ],
      'primary_menu' => [
        'main_menu' => [
          'plugin' => 'system_menu_block:main',
          'provider' => 'system',
          'settings' => [
            'id' => 'system_menu_block:main',
          ],
        ],
      ],
      'content' => [
        'pagetitle' => [
          'plugin' => 'page_title_block',
          'provider' => 'system',
          'settings' => [],
        ],
        'tabs' => [
          'plugin' => 'local_tasks_block',
          'provider' => 'core',
        ],
        'content' => [
          'plugin' => 'system_main_block',
          'provider' => 'system',
        ],
      ],
      'footer_first' => [
        'hours_of_operation' => [
          'label_display' => false,
          'plugin' => 'block_content:' . $hours_of_operation->uuid(),
          'provider' => '',
          'settings' => [
            'id' => 'block_content:' . $hours_of_operation->uuid(),
          ],
        ],
      ],
      'footer_third' => [
        'tabs' => [
          'plugin' => 'local_tasks_block',
          'provider' => 'core',
        ],
      ],
      'footer_fifth' => [
        'copyright' => [
          'label_display' => false,
          'plugin' => 'block_content:' . $copyright->uuid(),
          'provider' => '',
          'settings' => [
            'id' => 'block_content:' . $copyright->uuid(),
          ],
        ],
      ],
    ];
    $weight = 0;
    foreach ($regions_blocks as $region => $blocks) {
      foreach ($blocks as $id => $block) {
        $block_id = "{$theme}_{$id}";

        if (Block::load($block_id)) {
          continue;
        }

        $settings = [
          'id' => $block['plugin'],
          'label' => $id,
          'label_display' => FALSE,
          'provider' => $block['provider'],
        ];

        if (!empty($block['settings'])) {
          $settings += $block['settings'];
        }


        Block::create([
          'id' => $block_id,
          'theme' => $theme,
          'plugin' => $block['plugin'],
          'region' => $region,
          'weight' => $block['weight'] ?? $weight++,
          'visibility' => [],
          'settings' => $settings,
        ])->save();

      }
    }
  }

  /*
  **/
  public static function place_blocks($regions) {
    $theme = \Drupal::config('system.theme')->get('default');

    $proto_blocks = [
      'content' => [
        'plugin' => 'system_main_block',
        'provider' => 'system',
        'status' => true,
      ],
      'default' => [
        'label_display' => false,
        'provider' => '',
        'settings' => [],
        'status' => true,
      ],
      'menu' => [
        'provider' => 'system',
        'status' => true,
      ],
      'page_title' => [
        'plugin' => 'page_title_block',
        'provider' => 'system',
        'settings' => [],
        'status' => true,
      ],
      'site_branding' => [
        'plugin' => 'system_branding_block',
        'provider' => 'system',
        'settings' => [
          // 'id' => 'system_branding_block',
          // 'provider' => 'system',
          'use_site_logo' => TRUE,
          'use_site_name' => TRUE,
        ],
        'status' => true,
      ],
      'tabs' => [
        'plugin' => 'local_tasks_block',
        'provider' => 'core',
        'status' => true,
      ],
    ];

    $weight = 1;

    foreach ($regions as $region_name => $blocks) {
      foreach ($blocks ?? [] as $block) {
        if (str_contains($block, ':')) {
          [ $provider, $id ] = explode(':', $block, 2);
        } else {
          $provider = '';
          $id = $block;
        }
        $block_id = "{$theme}_{$id}";
        logg($id, 'ze-id');

        $existing = Block::load($block_id);
        if ($existing) {
          if ($existing->getRegion() !== $region_name) {
            $existing->setRegion($region_name);
            $existing->save();
          }
          continue;
        }

        $proto_block = $proto_blocks[$id];
        if (!$proto_block) { $proto_block = $proto_blocks[$provider]; }
        if (!$proto_block) {
          $proto_block = $proto_blocks['default'];
          $the_block = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties([ 'info' => $id ]);
          $the_block = reset($the_block);
          logg($the_block, '$the_block');

          $proto_block['plugin'] = "block_content:{$the_block->uuid()}";
          $proto_block['settings']['id'] = "block_content:{$the_block->uuid()}";
        }
        if ($provider == 'menu') {
          $proto_block['plugin'] = "system_menu_block:$id";
          $proto_block['settings']['id'] = "block_content:$id";
        }

        $settings = [
          'id' => $proto_block['plugin'],
          'label' => $id,
          'label_display' => FALSE,
          'provider' => $proto_block['provider'],
        ];
        if (!empty($proto_block['settings'])) {
          $settings += $proto_block['settings'];
        }
        Block::create([
          'id' => $block_id,
          'theme' => $theme,
          'plugin' => $proto_block['plugin'],
          'region' => $region_name,
          'weight' => $proto_block['weight'] ?? $weight++,
          'visibility' => [],
          'settings' => $settings,
        ])->save();

      }
    }

  }


  /*
  **/
  public static function no_pagetitle_for_issue() {
    $theme = \Drupal::config('system.theme')->get('default');
    $block = Block::load("{$theme}_pagetitle");
    if (!$block) {
      \Drupal::messenger()->addMessage('no_pagetitle_for_issue() did not find a pagetitle');
      return;
    }
    $block->setVisibilityConfig('entity_bundle:node', [
      'id' => 'entity_bundle:node',
      'bundles' => [
        'issue' => 'issue',
      ],
      'negate' => TRUE,
      'context_mapping' => [
        'node' => '@node.node_route_context:node',
      ],
    ]);

    $block->save();
  }

}
