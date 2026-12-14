<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\ajax\templates\twig;

/**
 * AJAX save template preview code
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2011-2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 * @since 5.4.0-a1
 */
class save extends \fpcm\controller\abstracts\ajaxController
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
        if (!$this->hash || !$this->parent) {
            trigger_error('Cannot save template, invalid data provided!!');
            $this->response->setCode(403)->fetch();
            return false;
        }

        try {
            $this->initFile();
        } catch (\Exception $e) {

            $msg = new \fpcm\view\message(
                $this->language->translate($e->getMessage()),
                \fpcm\view\message::TYPE_ERROR
            );

            $this->response->setCode(200)->setReturnData(new \fpcm\model\http\responseMessage($msg))->fetch();
            return true;
        }

        return true;
    }


    /**
     * Controller-Processing
     */
    public function process()
    {
        $content = $this->request->fromPOST(
            'content',
            [ \fpcm\model\http\request::FILTER_TRIM, \fpcm\model\http\request::FILTER_STRIPSLASHES ]
        );

        if ($this->file instanceof \fpcm\model\files\templatefile) {
            $this->file->setContent($content);
            $result = $this->file->save();

            (new \fpcm\model\templates\pub\preview( $this->hash, $this->file->getFilename() ))->cleanup();
        }
        elseif ($this->file instanceof \fpcm\model\templates\pub\file) {
            
            $tpl = $this->getTemplateObject($this->file->getFilename());
            if ($tpl !== null) {
                
                try {
                    $tpl->matchPreconditions($this->file, $content);
                } catch (\fpcm\model\exceptions\template $e) {
                    $msg = new \fpcm\view\message(
                        $e->getMessage(),
                        \fpcm\view\message::TYPE_ERROR
                    );

                    $this->response->setCode($e->getCode())->setReturnData(new \fpcm\model\http\responseMessage($msg))->fetch();                         
                    return true;
                }
            }

            $result = $this->file->save($content);
        }

        if ($result) {

            $msg = new \fpcm\view\message(
                'SAVE_SUCCESS_TEMPLATE',
                \fpcm\view\message::TYPE_NOTICE
            );

            $this->response->setCode(200)->setReturnData(new \fpcm\model\http\responseMessage($msg))->fetch();
            return true;
        }

        $msg = new \fpcm\view\message(
            'SAVE_FAILED_TEMPLATE',
            \fpcm\view\message::TYPE_ERROR
        );

        $this->response->setCode(200)->setReturnData(new \fpcm\model\http\responseMessage($msg))->fetch();
        return true;
    }

}
