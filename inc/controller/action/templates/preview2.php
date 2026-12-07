<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\action\templates;

/**
 * Template preview controller
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */
class preview2 extends \fpcm\controller\abstracts\controller
{

    use \fpcm\controller\traits\templates\editor;

    /**
     * Request-Handler
     * @return bool
     */
    public function request()
    {
        return true;
    }

    /**
     * Controller-Processing
     * @return void
     */
    public function process()
    {
        /*$this->hash = $this->request->fromPOST('hash');
        $this->parent = $this->request->fromPOST('parent');
        if (!$this->hash || !$this->parent || !$this->validateParent()) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }

        $this->file = (new \fpcm\model\templates\pub\templates())->getByHash($this->hash);

        if (!$this->file instanceof \fpcm\model\templates\pub\file) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }

        if (!$this->file->isReadable()) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }

        $template = $this->getTemplateObject($this->file->getFilename());
        $template->asExample();



        define('FPCM_MODE_PUBVIEW', true);

        $this->view->assign('isArchive', false);
        $this->view->assign('showToolbars', false);
        $this->view->assign('hideDebug', true);
        $this->view->assign('systemMode', 1);
        $this->view->showHeaderFooter(\fpcm\view\view::INCLUDE_HEADER_SIMPLE);

        $cssfiles = [];

        $jsfiles = [
            \fpcm\components\components::getjQuery(),
            \fpcm\model\pubtemplates\template::getPublicJavascript(true)
        ];

        $evJs = $this->events->trigger('pub\addJsFiles', $jsfiles);
        if (!$evJs->getSuccessed() || !$evJs->getContinue()) {
            trigger_error(sprintf("Event pub\addJsFiles failed. Returned success = %s, continue = %s", $evJs->getSuccessed(), $evJs->getContinue()));
            return;
        }

        $evCss = $this->events->trigger('pub\addCssFiles', $cssfiles);
        if (!$evCss->getSuccessed() || !$evCss->getContinue()) {
            trigger_error(sprintf("Event pub\addCssFiles failed. Returned success = %s, continue = %s", $evCss->getSuccessed(), $evCss->getContinue()));
            return;
        }

        $this->view->overrideJsFiles($evJs->getData());
        $this->view->overrideCssFiles($evCss->getData());

        $this->view->render();
         */
    }


}
