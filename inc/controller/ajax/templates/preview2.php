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
            $this->response->setCode(501)->setReturnData(0)->fetch();
            return false;
        }

        $content = $this->request->fromPOST('content', []);
        $style = $this->request->fromPOST('style');

        $name = $this->getTempName();

        $path = \fpcm\classes\dirs::getDataDirPath(\fpcm\classes\dirs::DATA_STYLES, 'temp'. DIRECTORY_SEPARATOR . $name);
        if (!\fpcm\model\files\ops::isValidDataFolder($path, \fpcm\classes\dirs::DATA_STYLES)) {
            $this->response->setCode(501)->setReturnData(0)->fetch();
            return false;
        }

        if (!file_put_contents($path, $content)) {
            $this->response->setCode(501)->setReturnData(0)->fetch();
            return false;
        }
        
        $data = [
            'hash' => $this->hash,
            'style' => $style ?? '',
            'file' => $path
        ];
        
        if (!(new \fpcm\model\files\userFileOption(\fpcm\model\templates\variables::template->value . '/' . $name))->write($data)) {
            $this->response->setCode(501)->setReturnData(0)->fetch();
            return false;
        }

        $this->response->setReturnData('1')->fetch();
        return true;
    }

}
