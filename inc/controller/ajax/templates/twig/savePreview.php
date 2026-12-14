<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\ajax\templates\twig;

/**
 * AJAX preview save template controller
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 * @since 5.4.0-a1
 */
class savePreview extends \fpcm\controller\abstracts\ajaxController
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
        if (!$this->validateHash() || !$this->validateParent()) {
            $this->response->setCode(501)->setReturnData(0)->fetch();
            return false;
        }


        if (!preg_match('/^[A-Fa-f0-9]{64}$/', $this->hash)) {
            return false;
        }        
        
        $content = $this->request->fromPOST('content', []);
        $style = $this->request->fromPOST('style');
        $name = $this->getTempName();

        $opt = new \fpcm\model\templates\pub\preview(
            $this->hash,
            $name,
            $style ?? ''
        );

        if (!$opt->cleanup() || !$opt->save() || !$opt->saveTempTemplate($content)) {
            $this->response->setCode(501)->setReturnData('0')->fetch();
            return false;
        }

        $this->response->setReturnData('1')->fetch();
        return true;
    }

}
