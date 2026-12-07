<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\ajax\templates;

/**
 * AJAX preview save template controller
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 * @since 5.4.0-a1
 */
class preview2 extends \fpcm\controller\abstracts\ajaxController
{
    use \fpcm\controller\traits\templates\editor;

    /**
     *
     * @return bool
     */
    public function request(): bool
    {
        $this->hash = $this->request->fromPOST('hash');
        $this->parent = $this->request->fromPOST('parent');
        if (!$this->hash || !$this->parent || !$this->validateParent()) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }
        
        $content = $this->request->fromPOST('content');
        $style = $this->request->fromPOST('style');

        $name = $this->getFileOptionName();
        
        $opt = new \fpcm\model\files\userFileOption($name);
        $result = $opt->write((new \fpcm\model\templates\pub\preview())->setContent($content, $style));
        
        if (!$result) {
            $this->response->setCode(404)->fetch();
            return false;
        }
        
        $this->response->setReturnData($name)->fetch();
        return true;
    }

}
