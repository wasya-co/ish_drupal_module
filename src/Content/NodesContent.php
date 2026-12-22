<?php
namespace Drupal\ish_drupal_module\Content;

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;
use Drupal\block_content\Entity\BlockContentType;

use Drupal\Component\Serialization\Yaml;
use Drupal\Component\Uuid\Uuid;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

use Drupal\file\Entity\File;

use Drupal\layout_builder\Section;
use Drupal\layout_builder\SectionComponent;

use Drupal\node\Entity\Node;

use Drupal\webform\Entity\Webform;

use Drupal\ish_drupal_module\Config\BlocksConfig;
use Drupal\ish_drupal_module\Models\Taxonomy;

/*
**/
class NodesContent {

  /*
   * 2026-08-18 _vp_ continue
  **/
  public static function create_node($item) {
    logg($item, 'create_node()');


    if ($item['path']) {
      $node = self::get_node_by_path($item['path']);
      if ($node) {
        if ($item['meta']['replace'] ?? false) {
          $node->delete();
        } else {
          if ($item['meta']['update'] ?? false) {
            // well then, continue.
            $created = true;
          } else {
            \Drupal::messenger()->addStatus("Node `${item['path']}` already exists - skipping.");
            return;
          }
        }
      }
    }

    if (!$created) {
      $values = [
        'type' => $item['type'],
        'status' => 1,
      ];
      if ($item['path']) {
        $values['path'] = [
          'alias' => $item['path'],
          'pathauto' => 0,
        ];
      }
      if ($item['fields']) {
        $values = array_merge($values, self::prepare_field_values($item['fields']));
      }
      $node = Node::create($values);
      $node->save();
    }


    if ($item['sections']) {
      $outs = [];
      foreach($item['sections'] as $this_section) {

        $section = new Section( $this_section['type'], $this_section['fields']??[] );
        foreach ($this_section['regions'] as $region_name => $region_blocks) {
          foreach ($region_blocks as $block_c) {
            logg($block_c, 'create_node() sections block_c');

            if (is_string($block_c)) {
              if (str_contains($block_c, ':')) {
                [$provider, $name] = explode(':', $block_c, 2);
              } else {
                $provider = 'block_content'; // default
                $name = $block_c;
              }

              logg($name, 'zze name');

              switch($provider) {
                case 'field':


                  $extra = [
                    'id' => "field_block:node:{$node->bundle()}:$name",
                    'label' => $block_c,
                    'label_display' => false,
                    'provider' => 'layout_builder',
                    'context_mapping' => [
                      'entity' => 'layout_builder.entity',
                    ],
                    'formatter' => [
                      'type' => 'text_default',
                      'label' => 'hidden',
                      'settings' => [],
                      'third_party_settings' => [],
                    ],
                  ];
                  $uuid = \Drupal::service('uuid')->generate();
                  $component = new SectionComponent( $uuid, $region_name, $extra );
                  $section->appendComponent($component);


                  break;
                case 'webform':


                  $extra = [
                    'id' => 'webform_block',
                    'label' => $block_c,
                    'label_display' => FALSE,
                    'provider' => 'webform',
                    'webform_id' => $name,
                  ];
                  $uuid = \Drupal::service('uuid')->generate();
                  $component = new SectionComponent($uuid, $region_name, $extra);
                  $section->appendComponent($component);


                //   break;
                // case 'basic':
                // case 'advanced_block':
                // case 'section_callout_parallax':

                  break;
                case 'view':
                  [$view_id, $display_name] = explode(':', $name, 2);

                  $extra = [
                    'id' => "views_block:{$view_id}-{$display_name}",
                    'label' => $name,
                    'label_display' => FALSE,
                    'provider' => 'views',
                  ];
                  $uuid = \Drupal::service('uuid')->generate();
                  $component = new SectionComponent($uuid, $region_name, $extra);
                  $section->appendComponent($component);

                  break;
                default:


                  $blocks = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties([ 'info' => $name ]);
                  $block  = reset($blocks);
                  $extra  = [
                    'id'            => "block_content:{$block->uuid()}",
                    'label'         => $name,
                    'label_display' => false,
                    'provider'      => 'block_content',
                  ];
                  $uuid      = \Drupal::service('uuid')->generate();
                  $component = new SectionComponent( $uuid, $region_name, $extra );
                  $section->appendComponent($component);

              }
            } elseif (is_array($block_c)) {

              $type = $block_c['type'] ?? 'block_content';
              switch ($type) {
                case 'views':


                  $extra = [
                    'id' => "views_block:{$block_c['view_id']}",
                    'label' => $block_c['label'],
                    'label_display' => FALSE,
                    'provider' => $block_c['provider'],
                  ];
                  $uuid = \Drupal::service('uuid')->generate();
                  $component = new SectionComponent( $uuid, $region_name, $extra );
                  $section->appendComponent($component);


                  break;
                case 'advanced_block':
                case 'basic':
                case 'block_content':
                case 'section_about_10':
                case 'section_callout_parallax':
                case 'section_cta':
                case 'section_list_10':


                    $block = BlocksConfig::create_block($block_c);
                    $extra = [
                      'id' => "block_content:{$block->uuid()}",
                      'label' => $block_c['label']??null,
                      'label_display' => $block_c['label_display']??false,
                      'provider' => 'block_content',
                    ];
                    $uuid = \Drupal::service('uuid')->generate();
                    $component = new SectionComponent( $uuid, $region_name, $extra );
                    $section->appendComponent($component);


                  break;
                case 'webform':


                    $extra = [
                      'id'            => 'webform_block',
                      'label'         => $block_c['webform_id'],
                      'label_display' => $block_c['label_display']??false,
                      'provider'      => 'webform',
                      'webform_id'    => $block_c['webform_id'],
                    ];
                    $uuid      = \Drupal::service('uuid')->generate();
                    $component = new SectionComponent($uuid, $region_name, $extra);
                    $section->appendComponent($component);


                    break;
                default:
                  throw new \Exception("{$type} :: iou - this should never happen");
              } // end switch $type

            }
          }
        }

        $outs[] = $section;
      } // end foreach sections
      $node->set('layout_builder__layout', $outs);
      $node->save();
    }
  }

  /*
  **/
  public static function create_webform($item) {
    logg($item, 'create_webform()');

    if (Webform::load($item['id'])) {
      return;
    }
    $elements = [];
    foreach($item['elements'] as $name => $config) {
      $elements[$name] = [
        '#type' => $config['type'] ?? 'textfield',
        '#title' => $config['title'] ?? $name,
        '#required' => $config['required'] ?? false,
      ];
    }
    $elements['captcha'] = [
      '#type' => 'captcha',
      '#captcha_type' => 'hcaptcha/hCaptcha',
    ];
    $elements['actions'] = [
      '#type' => 'webform_actions',
      '#title' => 'Submit',
      '#submit__label' => 'Send',
    ];

    $settings = Webform::getDefaultSettings();

    $webform = Webform::create([
      'id' => $item['id'],
      'title' => $item['title'] ?? $item['id'],
      'elements' => Yaml::encode($elements),
      'settings' => $settings,
    ]);

    $webform->save();
  }

  /*
  **/
  public static function get_node_by_path(string $path): ?\Drupal\node\Entity\Node {
    $internal_path = \Drupal::service('path_alias.manager')
      ->getPathByAlias($path);
    if (preg_match('/^\/node\/(\d+)$/', $internal_path, $matches)) {
      return \Drupal\node\Entity\Node::load($matches[1]);
    }
    return NULL;
  }

  /*
  **/
  public static function file_from_url($url) {
    $response = \Drupal::httpClient()->get($url);
    $contents = (string) $response->getBody();
    $directory = 'public://extra';
    \Drupal::service('file_system')->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY);
    $destination = $directory . '/' . basename(parse_url($url, PHP_URL_PATH));
    $file = \Drupal::service('file.repository')->writeData(
      $contents,
      $destination,
      FileSystemInterface::EXISTS_RENAME
    );
    $file->setPermanent();
    $file->save();

    return $file;
  }

  /*
   * _TODO: should use file_from_url()
  **/
  public static function image_field_from_url(string $field_name, string $url): array {
    $response = \Drupal::httpClient()->get($url);
    $contents = (string) $response->getBody();
    $directory = 'public://' . $field_name;
    \Drupal::service('file_system')->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY);
    $filename = basename((string) parse_url($url, PHP_URL_PATH));
    if ($filename === '' || $filename === '.' || $filename === '/') {
      $filename = 'image';
    }

    // Image fields only accept png, gif, jpg, jpeg and webp. A URL whose path
    // has no extension would otherwise be saved under a name with no extension.
    if (pathinfo($filename, PATHINFO_EXTENSION) === '') {
      $mime_extensions = [
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
      ];
      $content_type = strtolower(trim(explode(';', $response->getHeaderLine('Content-Type'))[0]));
      if (!isset($mime_extensions[$content_type])) {
        $image_info = @getimagesizefromstring($contents);
        $content_type = strtolower($image_info['mime'] ?? '');
      }
      if (isset($mime_extensions[$content_type])) {
        $filename .= '.' . $mime_extensions[$content_type];
      }
    }

    $destination = $directory . '/' . $filename;
    $file = \Drupal::service('file.repository')->writeData(
      $contents,
      $destination,
      FileSystemInterface::EXISTS_RENAME
    );
    $file->setPermanent();
    $file->save();

    return [
      'target_id' => $file->id(),
      'alt' => '',
    ];
  }

  /*
  **/
  public static function prepare_field_values(array $fields): array {
    $values = [];
    foreach ($fields as $field_name => $field_value) {
      if (str_contains($field_name, 'image') && is_string($field_value) && filter_var($field_value, FILTER_VALIDATE_URL)) {
        $values[$field_name] = self::image_field_from_url($field_name, $field_value);
        continue;
      }
      if ($field_name === 'field_tags') {
        $values[$field_name] = self::prepare_tag_values($field_value);
        continue;
      }
      if ($field_name === 'body' && is_array($field_value) && !isset($field_value['format'])) {
        $field_value['format'] = 'basic_html';
      }
      $values[$field_name] = $field_value;
    }
    return $values;
  }

  /**
   * Resolve tag names to taxonomy term references on the tags vocabulary.
   *
   * @param $tag_names
   *   Tag names, e.g. ['main-features'].
   *
   * @return array
   *   Entity reference values keyed for Node::create().
   */
  public static function prepare_tag_values($tag_names): array {
    if (is_string($tag_names)) {
      $tag_names = preg_split('/\s+/', trim($tag_names));
    }

    $refs = [];
    foreach ($tag_names as $tag_name) {
      if (is_array($tag_name) && isset($tag_name['target_id'])) {
        $refs[] = $tag_name;
        continue;
      }
      $term = Taxonomy::findOrCreateByName((string) $tag_name, 'tags');
      $refs[] = ['target_id' => $term->id()];
    }
    return $refs;
  }

  /*
  **/
  public static function add_section_to($which, $this_section) {
    if ($which['by_title']) {
      $nodes = \Drupal::entityTypeManager()
        ->getStorage('node')
        ->loadByProperties([
          'title' => $which['by_title'],
        ]);
      $node = reset($nodes);
    } else {
      throw new \LogicException('zzq - Not implemented');
    }

    $section = new Section( $this_section['type'], $this_section['config']??[] );
    foreach ($this_section['regions'] as $region_name => $region_c) {

      if ('views' == $region_c['provider']) {

        $extra = [
          'id' => "views_block:{$region_c['view_id']}",
          'label' => $region_c['label'],
          'label_display' => FALSE,
          'provider' => $region_c['provider'],
        ];
        $uuid = \Drupal::service('uuid')->generate();
        $component = new SectionComponent( $uuid, $region_name, $extra );
        $section->appendComponent($component);

      } elseif ('block_content' == $region_c['provider']) {

        $blocks = \Drupal::entityTypeManager()
          ->getStorage('block_content')
          ->loadByProperties([
            'info' => $region_c['info'],
          ]);
        $block = reset($blocks);
        $extra = [
          'id' => "block_content:{$block->uuid()}",
          'label' => $region_c['label'],
          'label_display' => FALSE,
          'provider' => $region_c['provider'],
        ];
        $uuid = \Drupal::service('uuid')->generate();
        $component = new SectionComponent( $uuid, $region_name, $extra );
        $section->appendComponent($component);

      }
    } // end foreach regions


    $layout_builder = $node->get('layout_builder__layout');
    $sections = $layout_builder->getSections();
    $sections[] = $section;
    $layout_builder->setValue($sections);
    $node->save();
  }



}

