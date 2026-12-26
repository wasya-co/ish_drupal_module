<?php
namespace Drupal\ish_drupal_module\Config;

/*
 * default fields
**/
class DefaultFields {

  public static $list = [
    'body' => self::body,
    'file' => self::file,
    'select_3style' => self::select_3style,
    'toggle'      => self::toggle,
    'image'       => self::image,
    'image_url'   => self::image_url,
    'link'        => self::link,
    'string'      => self::string,
    'string_long' => self::string_long,
    'text'        => self::text,
    'text_long'   => self::text_long,

    'tags'      => self::tags,
    'view_ref'  => self::view_ref,
  ];

  public const body = [
    'form_display' => 'text_textarea_with_summary',
    'form_display_settings' => [
      'rows' => 9,
      'summary_rows' => 3,
      'placeholder' => '',
      'show_summary' => FALSE,
    ],
    'default_value' =>[[ 'value' => '', 'format' => 'full_html' ]],
    'display' => 'text_default',
    'translatable' => true,
    'type' => 'text_with_summary',
  ];

  public const file = [
    'display' => 'file_url_plain',
    'field_config_settings' => [
      'file_extensions' => 'mp4 webm ogv svg glb',
      'description_field' => true,
    ],
    'field_storage_config_settings' => [
      'target_type' => 'file',
      'uri_scheme' => 'public',
    ],
    'form_display' => 'file_generic',
    'form_display_settings' => [],
    'type' => 'file',
  ];

  public const select_3style = [
    'default_value' => ['value' => 'style_1'],
    'field_config_settings' => [],
    'field_storage_config_settings' => [
      'allowed_values' => [
        'style_1' => 'style_1',
        'style_2' => 'style_2',
        'style_3' => 'style_3',
        'socials' => 'socials',
        'receptionist' => 'receptionist',
        'object3d_rotating' => 'object3d_rotating',
      ],
    ],
    'form_display' => 'options_select',
    'display' => 'string',
    'type' => 'list_string',
  ];

  public const toggle = [
    'form_display' => 'boolean_checkbox',
    'default_value' => [
      ['value' => 1],
    ],
    'display' => 'boolean',
    'type' => 'boolean',
  ];

  public const image = [
    'display' => 'image',
    'field_config_settings' => [
      'file_extensions' => 'png gif jpg jpeg webp',
      'alt_field' => TRUE,
      'alt_field_required' => FALSE,
      'title_field' => FALSE,
    ],
    'field_storage_config_settings' => [
      'uri_scheme' => 'public',
    ],
    'form_display' => 'image_image',
    'form_display_settings' => [
      'progress_indicator' => 'throbber',
      'preview_image_style' => 'thumbnail',
    ],
    'type' => 'image',
  ];
  public const image_url = [
    'display' => 'image_url',
    'field_config_settings' => [
      'file_extensions' => 'png gif jpg jpeg webp',
      'alt_field' => TRUE,
      'alt_field_required' => FALSE,
      'title_field' => FALSE,
    ],
    'field_storage_config_settings' => [
      'uri_scheme' => 'public',
    ],
    'form_display' => 'image_image',
    'form_display_settings' => [
      'progress_indicator' => 'throbber',
      'preview_image_style' => 'thumbnail',
    ],
    'type' => 'image',
  ];

  public const link = [
    'display' => 'link',
    'field_config_settings' => [
      // DRUPAL_OPTIONAL: link text can be entered alongside the URL.
      'title' => 1,
      // LinkItemInterface::LINK_GENERIC: both internal and external links.
      'link_type' => 17,
    ],
    'field_storage_config_settings' => [],
    'form_display' => 'link_default',
    'form_display_settings' => [
      'placeholder_url' => '',
      'placeholder_title' => '',
    ],
    'type' => 'link',
  ];

  public const string = [
    'display' => 'basic_string',
    'form_display' => 'string_textfield',
    'type' => 'string',
  ];
  public const string_long = [
    'display' => 'basic_string',
    'form_display' => 'string_textarea',
    'type' => 'string_long',
  ];

  public const text = [
    'display' => 'text_default',
    'form_display' => 'text_textfield',
    'type' => 'text',
  ];
  public const text_long = [
    'display' => 'text_default',
    'form_display' => 'text_textfield',
    'type' => 'text_long',
  ];

  public const tags = [
    'cardinality' => -1,
    'display' => 'entity_reference_label',
    'field_config_settings' => [
      'handler' => 'default:taxonomy_term',
      'handler_settings' => [
        'target_bundles' => [
          'tags' => 'tags',
        ],
        'auto_create' => FALSE,
      ],
    ],
    'field_storage_config_settings' => [
      'target_type' => 'taxonomy_term',
    ],
    'form_display' => 'options_buttons',
    'form_display_settings' => [],
    'type' => 'entity_reference',
  ];

  public const view_ref = [
    'cardinality' => 1,
    'display' => 'viewsreference_formatter', // viewsreference_view
    'field_config_settings' => [],
    'field_storage_config_settings' => [
      'target_type' => 'view',
    ],
    'form_display' => 'viewsreference_select', // 'viewsreference_autocomplete',
    'form_display_settings' => [],
    'type' => 'viewsreference',
  ];

  /* -=--- */


  public const default_block_fields = [
    'field_tagline'     => DefaultFields::string,
    'field_subtitle'    => DefaultFields::string,
    'body'              => DefaultFields::body,

    'field_class_name'  => DefaultFields::string,
    'field_custom_css'  => DefaultFields::string_long,

    'field_icon'        => DefaultFields::file,
    'field_image_hero'  => DefaultFields::image_url,
    'field_image_thumb' => DefaultFields::image,

    'field_link_text'   => DefaultFields::string,
    'field_link_url'    => DefaultFields::string,
    'field_link2'    => DefaultFields::link,
  ];

  public const default_node_fields = [
    'body'              => DefaultFields::body,
    'field_image_hero'  => DefaultFields::image_url,
    'field_image_thumb' => DefaultFields::image,
    'field_tags'        => DefaultFields::tags,

    // 'field_source_text' => DefaultFields::string,
    // 'field_source_url'  => DefaultFields::string,
  ];
  /* _TODO: the default_node_fields can be replaced with this one, with a bit of refactoring. */
  public const default_node_fields_list = [
    'body'              => 'body',
    'field_image_hero'  => 'image_url',
    'field_image_thumb' => 'image',
    'field_tags'        => 'tags',

    // 'field_source_text' => 'string',
    // 'field_source_url'  => 'string',
  ];

}
