
_TODO: combine link_url and link_text into one field, Link
_TODO: implement multiple styles of slider: continuous for image_thumbs only, and one more style.

= ish_drupal_module 2.0.0 =

  This module (version 2-major) provides utilities and methods for administerig marketing sites. It provides shared styling, as well as multiple javascript and style libraries. It is meant to be used with a bootstrap_barrio_subtheme.

  It allows automatic content creation. It allows automatic content updating. It formalizes some content types, fields and block types, although you are more than welcome to diverge from the recomendation. The structure is pretty flexible, although naming is very opinionated in order to keep everything nicely glued together.

  The module is under active development, so everything is subject to change. The below documentation of functionality and features should be up to date. You can also see the readme at https://github.com/wasya-co/ish_drupal_module/tree/2.0.0 in case that one is the most recent.

  Requirements: php 8, drupal 10. It should Just Work (TM) on Drupal 9 - please submit a feature request if you need support for Drupal 9.

  Note: This module assumes that you are an advanced user. You are encouraged to overwrite content type definitions, update_xxxx functions and configuration yml files. You may end up doing a lot of "drush ... updb" to re-run methods that update structure and content. This module is meant to update content on sites that are live. So... with great power comes great responsibility.

  See changelog.txt , see doc/ and the development-grade README.txt

  You should read the README.md that corresponds to your exact version, since capabilities change so much. Generally, you should update to the latest minor and patch versions: 2.99.98 where 99 is the latest you can find, and then 98 is the latest you can find.

= Install =

  Install the module. Then, review ish_drupal_module.install keep what you want, discard what you don't want, then run 'drush ... updb'. A lot of the available functionality is available at /admin/ish_drupal_module

  You should click Manage -> Structure -> Views -> Settings -> Always show advanced display settings

  == verify fields ==

    Verify that display of field_image_hero is url to image, not actual image. This applies to all blocks and content types.

  == theme config ==

    This module heavily expects a barrio theme, preferably our own cityad_drupal_theme.

    You want to enable "Convert input submit to button element" in the theme.

  == other modules ==

    Change default captcha to be h-captcha, it is the only one that works well. Google's captcha is extremely annoying and faulty. Paste your h-captcha key.

    You should setup matomo analytics.

== Configure ==
  * enable or disable fancy_header, it's up to you.

= Use =

  == Content Types ==

    content types: advanced_page, issue, slide

    You can create any new content type with expected fields (and field sets):

      \Drupal\ish_drupal_module\Config\ContentTypeConfig::create_content_type('directory_item',
        \Drupal\ish_drupal_module\Config\DefaultFields::advanced_node_fields);

    === Advanced Page ===

    === Issue ===

    The Issue is different from AdvancedPage in that the Issue starts rendering at the top-most of the page, and the fancy header overlays whatever is the first element of the Issue. Issue does not display page title. This way you can create elegant home pages where the header overlays the content. However on any AdvancedPage, the header does not overlay the content, there are no overlaying elements, the page title is present, and therefore everything is clearly visible and readable. You want to use AdvancedPage most of the time, unless you specifically need an overlaying, absolute header.

    === Portfolio Item ===

      * field_image_hero
      * field_image_thumb
      * field_images
      * field_aside
      * field_tags
      * field_related_enabled

    === Slide ===

      Title and body (summary) are included.

      * field_icon
      * field_image_thumb
      * field_link
      * field_tags

  == Fields ==

    content fields:

      * field_image_hero
      * field_image_thumb
      * field_subtitle

        The field allows html inside it. Adding <em>Some Emphasis</em> is common inside this field.

        (is this true?) The field is always wrapped in H3. In slide image_thumb, it's not wrapepd.

      * field_tagline

        Is always plaintext.

      * field_tags

    optional fields that can be added separately:

      * field_related_enabled
      * field_tags_contrib

    block fields:

      * field_class_name
      * field_image_hero
      * field_image_thumb
      * field_icon
      * field_link
      * field_subtitle

  == Block Types ==

    A block is different from a content type in that a block doesn't have a body, and may not have a title. If something has a title and a body (eg a portfolio item) then it's a content type. If it doesn't (eg a slider, a text-subtext-icon card) then it's probably a block. And of course, blocks *can* have bodies, and content items are often rendered without bodies, eg in a card.

    After installing and updating the module, you can see all sections with thumbnails, usage and descriptions of fields at /admin/ish_drupal_module/sections . However, the list in this README may be more up to date with the edge development branch.


    === advanced_block ===

      What is the difference between it and a basic block? It has all the default_block_fields.

    === counter ===
      Not implemented. I personally find the type misleading.

    === list_item ===
      * field_icon
      * title
      * field_subtitle
      * field_tags

    === section_about_10 ===

    === section_about_3cards ===

    === section_about_image ===
      * title or field_subtitle
      * body
      * field_image_thumb
      * field_link

    === section_accordeon ===
      Same as FAQ's.

    === section_contact ===
    === section_contact_map ===
    === section_slider ===
      Provides a view of a list, with title subtitle and image.

    === section_list ===
      Provides a view of a list, with title subtitle and image.


    === section_hero_video ===
      The body accepts full html, so you can copy-paste the design there.

      The autoplay checkbox is meant for development environments, so that the video isn't annoying.

      Currently, the section accepts an image file for mobile display. In the future we can improve the functionality and capture the first frame of the video, as the image, automatically. This will be implemented as a feature request - please submit an offer! Alternatively, if you would like to volunteer in developing this particular piece, please submit a proposal!

    === section_callout_parallax ===
      The fields are:

        'body' => [],
        'field_class_name' => [],
        'field_custom_css' => [],
        'field_image_bg' => [],
        'field_image_thumb' => [],
        'field_title' => [],
        'field_link_text' => [],
        'field_link_url' => [],

      And you can custom-style each block by means of the field_class_name.


  == Taxonomy ==

    The distinction between tags and tags_contrib is that the first are admin-level and invisible, whereas the latter are displayed as common tags.

    The naming convention for taxonomies is: tags_contrib, tags_issue, tags_city so e.g. the taxonomy listing cities has the word city (singular) after word tags (plural), and these are joined by an underscore. (city_tags would be something else, sounds like it would be some tags relating to this specific city. In contrast, tags_city is independent of any city.)

  == Layout Sections ==
    A section is a type of layout. We define many section_* things but those are blocks.

    A section can have many blocks (1-4 regions, unlimited blocks in a region).

    We define custom sections to (1) allow mixed flex+fixed width content, (2) allow styling e.g. background image that spans multiple blocks, and (3) allow custom styling and custom classes.

    Available sections:

    * layout_collapse_expand

    * Onecol Any
    * Twocol Any
    * Threecol Any
    * Fourcol Any

    * section_bg_image
    * section_bg_video


  == Classes and Styles ==

    The class to make something, eg header and footer, fixed-width eg 1200px inside a fluid container. This is the most common setup.

      .fixed-container



    === Animations ===

      .fade-up

      .heartbeat

      .slide-right



    === Background ===

      On a section, you can add:

        .bg-fixed

        .bg-gradient-right


      @obsolete: We encourage defining/customizing (default: different grays) the following to distinguish between consecutive sections:

        .background-1
        .background-2

    === black and white ===

      makes children images grayscale.

        .black-and-white
        .bw


    === Card ===

      A bordered, padded container with a different background.

        .Card

    === grey ===
      .gray or .grey

    === Lists ===

      ul.check-list

        gives you a nice colored checkmark.

    === Mobile vs Desktop ===

      The following classes control visibility at 768px breakpoint.

        .only-mobile
        .no-mobile

    === Overlay ===

      Increases padding-bottom and makes the following content creep up to the current content:

        .overlay-bottom

    === push-up ===

      Provides negative top margin:

        .pushup-80px

    === Slider ===

      Slider can additionally be enabled with css classes. DO NOT combine this with a slider block, as that would lead to a conflict. Using section or block sliders does not require you to add css classes.

      We offer several slider choices while this module is in development. Please do not combine several choices at once, they are definitely meant to be independent.

      ==== tiny slider ====

        * https://ganlanyuan.github.io/tiny-slider/demo/#non-loop_wrapper
        * https://ganlanyuan.github.io/tiny-slider/

        The slider class .tns-slider should be on a ul, with li's as immediate children. The slides are immediate children of .tns-slider and any number of config classes can be added to the *wrapper* parent of the slider:

          /* scss syntax */
          .no-navigation {
            .tns-slider {}
          }

        The slider is autoWidth by default.

    === small ===
      .sm or .small

    === Swiper ===

      .swiper.continuous
        .swiper-wrapper
          .swiper-slide[]


      .swiper.one-per-page.no-autoplay
        .swiper-prev
        .swiper-next
        .swiper-progress
        .swiper-wrapper
          .swiper-slide[]


  == Page Presets ==

    === home_1 ===
      slider
      about us
      counter ???
      our services
      featured projects
      testimonials
      why choose us 3
      faq
      pricing
      from the blog
      our team
      slider manufacturers
      callout
      contact






