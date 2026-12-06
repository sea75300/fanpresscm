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
        $fn = $this->request->fromGET('fn');
        if (!$fn) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }
        
        
        $fnStr = 'on' . ucfirst($fn);
        if (!method_exists($this, $fnStr)) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }
        
        
        

    }
    
    private function onSave()
    {
        $hash = $this->request->fromPOST('hash');
        $parent = $this->request->fromPOST('parent');
        if (!$hash || !$parent || !$this->validateParent($parent)) {
            $this->view = new \fpcm\view\error('TEMPLATES_ERROR_LOGIN');
            return false;
        }
        
        $content = $this->request->fromPOST('hash');
        $style = $this->request->fromPOST('hash');
        
        
        /*$hash = \fpcm\classes\tools::getHash($this->hash)
        
        $temp = new \fpcm\model\files\tempfile($filename);/
         * 
         * return true;
         */
        
        
    }

}
