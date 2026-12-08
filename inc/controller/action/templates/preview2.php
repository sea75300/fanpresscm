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
     * View path
     * @return string
     */
    #[\Override]
    protected function getViewPath(): string
    {
        return 'templates/preview';
    }
    
    /**
     * Controller-Processing
     * @return void
     */
    public function process()
    {        
        define('FPCM_MODE_PUBVIEW', true);
        
        $this->hash = $this->request->fromGET('hash');
        $this->parent = $this->request->fromGET('parent');
        if (!$this->hash || !$this->parent || !$this->validateParent()) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }

        $name = $this->getTempName();
        $opt = (new \fpcm\model\files\userFileOption(\fpcm\model\templates\variables::template->value . '/' . $name))->read();

        if (!$opt->hash || !$opt->file) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }        
     
        
        $this->file = (new \fpcm\model\templates\pub\templates())->getByHash($opt->hash, true);
        
        /* @var $tpl \fpcm\model\templates\twig */
        $tpl = $this->getTemplateObject($this->file->getFilename());
        $tpl->fromSystemTemplate(basename($opt->file));
        $tpl->asExample();

        $this->view->assign('code', $tpl->render());

        $this->view->showHeaderFooter(\fpcm\view\view::INCLUDE_HEADER_NONE);

        $cssfiles = [];
        if (!empty($opt->style)) {
            $cssfiles[] = $opt->style;
        }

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
    }


}
