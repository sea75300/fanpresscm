<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\traits\templates;

/**
 * New editor trait
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2011-2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 * @since 5.4.0-a1
 */
trait editor {

    /**
     * File instance
     * @var null|\fpcm\model\templates\pub\file|\fpcm\model\files\templatefile
     */
    private null|\fpcm\model\templates\pub\file|\fpcm\model\files\templatefile $file;

    /**
     * File hash
     * @var string
     */
    private string $hash = '';

    /**
     * Parent folder
     * @var string
     */
    private string $parent = '';

    /**
     * Access granted?
     * @return bool
     */
    public function isAccessible(): bool
    {
        return $this->permissions->system->templates || $this->permissions->system->drafts;
    }

    /**
     * Init editor file
     * @throws \Exception
     */
    private function initFile()
    {
        $list = match ($this->parent) {
            \fpcm\model\templates\variables::drafts->value => new \fpcm\model\files\templatefilelist(),
            default => new \fpcm\model\templates\pub\templates(),
        };

        $this->file = $list->getByHash($this->hash);

        if (!$this->file instanceof \fpcm\model\templates\pub\file &&
            !$this->file instanceof \fpcm\model\files\templatefile
        ) {
            throw new \Exception('GLOBAL_NOTFOUND_FILE');
        }

        if (!$this->file->isWritable()) {
            throw new \Exception('FILE_NOT_WRITABLE');
        }

        if ($this->file instanceof \fpcm\model\files\templatefile) {
            $this->file->loadContent();
        }
    }

    /**
     * Get template object
     * @param string $filename
     * @return mixed
     */
    protected function getTemplateObject(string $filename) : mixed
    {

        $isForm = str_starts_with($filename, \fpcm\model\templates\variables::form->value) || str_ends_with($filename, \fpcm\model\templates\variables::form->value);

        $isOverview = str_ends_with($filename, \fpcm\model\templates\variables::extTplOverview->value);

        $tpl = match (true) {
            !$isOverview && $this->parent === \fpcm\model\templates\variables::articles->value => new \fpcm\model\templates\pub\articles\single,
            $isOverview && $this->parent === \fpcm\model\templates\variables::articles->value => new \fpcm\model\templates\pub\articles\overview,
            $isOverview && $this->parent === \fpcm\model\templates\variables::comments->value => new \fpcm\model\templates\pub\comments\overview,
            $isForm && $this->parent === \fpcm\model\templates\variables::comments->value => new \fpcm\model\templates\pub\comments\form,
            default => new \fpcm\model\templates\twig()
        };

        if (!$tpl instanceof \fpcm\model\templates\twig) {
            return null;
        }

        return $tpl;
    }

    /**
     * Check parent for valid value
     * @param string $parent
     * @return bool
     */
    private function validateParent() : bool
    {
        if (!$this->parent) {
            return false;
        }

        $whitelist = [
            \fpcm\model\templates\variables::articles->value,
            \fpcm\model\templates\variables::comments->value,
            \fpcm\model\templates\variables::common->value,
            \fpcm\model\templates\variables::drafts->value
        ];

        return in_array($this->parent, $whitelist);
    }

    /**
     * Validates hash value
     * @return bool
     */
    private function validateHash() : bool
    {
        if (!$this->hash) {
            return false;
        }

        return preg_match('/^[A-Fa-f0-9]{64}$/', $this->hash);
    }

    /**
     * Get file option hash
     * @return string
     */
    protected function getTempName() : string
    {
        return \fpcm\classes\tools::getHash($this->parent . $this->hash) . '.html.twig';
    }
}
