<?php

namespace Drupal\ish_drupal_module\Form;

use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Component\Serialization\Yaml;
use Drupal\Component\Uuid\Uuid;

use Drupal\file\Entity\File;

use Drupal\layout_builder\Section;
use Drupal\layout_builder\SectionComponent;

use Drupal\node\Entity\Node;

use Drupal\webform\Entity\Webform;

use Drupal\ish_drupal_module\Config\BlocksConfig;
use Drupal\ish_drupal_module\Config\ThisConfig;
use Drupal\ish_drupal_module\Config\ViewsConfig;
use Drupal\ish_drupal_module\Content\NodesContent;

use Drupal\ish_drupal_module\Controller\AdminController;

/*
**/
class PutContentForm extends FormBase {

  public function getFormId() {
    return 'put_content_form';
  }

  /*
  **/
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['yaml_file'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('YAML file'),
      '#upload_location' => 'private://imports/',
      '#upload_validators' => [
        'FileExtension' => ['extensions' => 'yml yaml'],
      ],
      '#required' => TRUE,
    ];
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Import'),
    ];
    return $form;
  }

  /*
  **/
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $fid = $form_state->getValue('yaml_file')[0];
    $file = File::load($fid);
    $file->setPermanent();
    $file->save();

    AdminController::create(\Drupal::getContainer())->replace_content_yml($file->getFileUri());
  }

}
