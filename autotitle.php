<?php
defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Response\JsonResponse;

class PlgContentAutotitle extends CMSPlugin
{
    /**
     * Set default title when article form is loaded
     */
    public function onContentPrepareForm(Form $form, $data)
    {
        $app = Factory::getApplication();

        // Only load in administrator article form
        if ($app->isClient('administrator') && $form->getName() === 'com_content.article') {

            // Add JS to fetch default title via com_ajax
            $doc = Factory::getDocument();
            $ajaxUrl = 'index.php?option=com_ajax&plugin=autotitle&format=json';

            $js = <<<JS
            document.addEventListener('DOMContentLoaded', function () {
                var titleField = document.getElementById('jform_title');
                if (titleField && !titleField.value) {
                    fetch('{$ajaxUrl}')
                        .then(response => response.json())
                        .then(data => {
                            titleField.value = data.title;
                        })
                        .catch(err => console.error(err));
                }
            });
            JS;

            $doc->addScriptDeclaration($js);
        }
    }

    /**
     * AJAX handler for returning default title
     */
    public function onAjaxAutotitle()
    {
        $title = $this->params->get('default_title', 'My Default Title');
        echo new JsonResponse(['title' => $title]);
        Factory::getApplication()->close();
    }
}