<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\action\templates\twig;

/**
 * Template editor
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2011-2022, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

class editor
extends \fpcm\controller\abstracts\controller
{

    use \fpcm\controller\traits\templates\editor;

    /**
     * vars
     * @var array
     */
    private array $vars = [];

    /**
     *
     * @return string
     */
    protected function getViewPath() : string
    {
        return 'templates/editor';
    }

    /**
     * Request-Handler
     * @return bool
     */
    public function request()
    {
        $this->hash = $this->request->fromGET('hash');
        $this->parent = $this->request->fromGET('parent');
        if (!$this->hash || !$this->parent || !$this->validateParent()) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }

        try {
            $this->initFile();
        } catch (\Exception $e) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }

        return true;
    }

    /**
     * Controller-Processing
     * @return void
     */
    public function process()
    {
        $this->view->showHeaderFooter(\fpcm\view\view::INCLUDE_HEADER_SIMPLE);

        $editor = new \fpcm\components\editor\aceEditor();

        $viewVars = $editor->getViewVars();
        $viewVars->prepareDrafts();
        $viewVars->setTagsList([
            '<br>', '<hr>',
            '<div>', '<span>', '<header>', '<article>', '<section>', '<footer>',
            '<script>', '<iframe>', '<label>', '<path>',
            '<input>', '<button>', '<select>', '<option>',
            '<svg>', '<figure>'
        ]);

        $this->view->setViewVars($viewVars->toArray());
        $this->view->addCssFiles($editor->getCssFiles());
        $this->view->addJsVars(array_merge(
            [
                'filemanagerUrl' => \fpcm\classes\tools::getFullControllerLink('files/list', ['mode' => '']),
                'filemanagerMode' => 2,
                'filemanagerPermissions' => $this->permissions->uploads
            ],
            $editor->getJsVars()
        ));

        $this->view->addJsLangVars(array_merge(
            [
                'HL_FILES_MNG', 'ARTICLES_SEARCH', 'FILE_LIST_NEWTHUMBS', 'GLOBAL_DELETE',
                'EDITOR_CATEGORIES_SEARCH', 'FILE_LIST_UPLOADFORM'
            ],
            $editor->getJsLangVars()
        ));

        $this->view->addDialogs($editor->getDialogs());

        $jsFiles = ['templates/editor.js'] + $editor->getJsFiles();

        $this->view->addJsFiles($jsFiles);
        $this->view->setFormAction('templates/editor', ['hash' => $this->hash]);
        $this->view->assign('file', $this->file);
        $this->view->assign('showStyle', $this->parent !== \fpcm\model\templates\variables::drafts->value);

        $this->view->addTabs('atedit', [
            (new \fpcm\view\helper\tabItem('art-editor'))
                ->setText('TEMPLATE_EDITOR')
                ->setFile($this->getViewPath())
        ]);

        $this->view->setBodyClass('m-2');

        $this->getVariablesByTemplate();

        $this->view->render();
    }

    /**
     * Get Variables by called template
     * @return void
     */
    public function getVariablesByTemplate() : void
    {
        if ($this->parent === \fpcm\model\templates\variables::drafts->value) {
            return;
        }

        $tpl = $this->getTemplateObject($this->file->getFilename());
        if ($tpl === null) {
            return;
        }

        $tpl->setEditorMode();
        $tpl->asExample();
        $tpl->initInstance();

        $defined = array_keys($tpl->getFunctions());

        $functions = [];

        foreach (array_slice($defined, array_search('translate', $defined) ) as $fn) {
            $functions[$fn] = $this->language->translate('TEMPLATE_EDITOR_FUNCTION_' . strtoupper($fn));
        }

        $this->preparevars('template', $tpl->getVariables());
        $this->preparevars('globals', $tpl->getGlobals(), \fpcm\model\templates\variables::prefix->value . '.');
        $this->preparevars('functions', $functions);

        $this->view->assign('variables', $this->vars);
        $this->view->assign('isOpen', 'template');

    }

    /**
     * Prepare variables from template
     * @param array $vars
     * @param string $parent
     */
    function preparevars(string $type, array|string $vars, string $parent = '')
    {
        if (is_array($vars)) {
            ksort($vars, SORT_NATURAL);
        }

        $listVar = $this->language->translate('TEMPLATE_EDITOR_VARS_ARRAY');

        foreach ($vars as $var => $value) {

            if ($value === null) {
                continue;
            }

            if ($value instanceof \fpcm\model\templates\twigField) {
                $value = $value->asArray();
            }

            $subParent = '...';
            if (!is_int($var)) {

                $subParent = $parent . $var;

                $subParentVar = strtoupper(str_replace('.', '_', $subParent));

                $descr = match (true) {
                    is_array($value) && array_is_list($value) => $listVar,
                    is_array($value) && !array_is_list($value) => null,
                    default => $this->language->translate('TEMPLATE_EDITOR_VARIABLE_' . $subParentVar)
                };

                $subParent .= '.';

                if ($descr !== null) {
                    $this->vars[$type][] = [
                        'label' => $parent . $var,
                        'descr' => $descr
                    ];
                }

            }

            if (is_array($value)) {
                $this->preparevars($type, $value, $subParent);
                continue;
            }
        }
    }

}
