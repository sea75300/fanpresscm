<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\templates\pub;


/**
 * Template manager file loader
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 * @since 5.4.0-a1
 */
class templates extends \fpcm\model\abstracts\staticModel {

    private string $basePath = '';

    public function __construct()
    {
        parent::__construct();
        $this->basePath = \fpcm\classes\dirs::getDataDirPath(\fpcm\classes\dirs::DATA_STYLES);
    }

    /**
     * Get pattern string
     * @return string
     */
    private function getPattern(string $parent = '*') : string
    {
        return '/' . $parent . '/*.html' . ($this->config->system_twig ? '.twig' : '');
    }

    /**
     * Fetch templates by folder
     * @param string $parent
     * @return array
     */
    public function getbyFolder(string $parent) : array
    {
        $files = glob($this->basePath . $this->getPattern($parent) );
        if (!is_array($files) || !count($files)) {
            return [];
        }

        $files = array_filter($files, fn($path) => !str_contains($path, 'temp/') && !str_contains($path, '_preview'));

        $return = [];
        foreach ($files as $file) {
            $bn = basename($file);
            $return[$bn] = $bn;
        }
        
        return $return;
    }

    /**
     * Fetch template files from
     * @return array
     */
    public function get() : array
    {
        $files = $this->query();
        if (!$files || !count($files)) {
            return [];
        }


        $return = [];
        foreach ($files as $file) {
            try {
                $file = new file($file);
                $return[] = $file;
            } catch (\Exception $e) {
                trigger_error($e);
            }
        }

        return $return;
    }

    /**
     * Get filename by hash
     * @param string $hash
     * @param bool $temp
     * @return file|null
     */
    public function getByHash(string $hash, bool $temp = false) : ?file
    {
        $files = $this->query($temp);

        $return = array_find($files, function ($path) use ($hash) {
            return hash_equals(
                \fpcm\classes\tools::getHash($path),
                $hash
            );
        });

        if (!$return) {
            return null;
        }

        return new file($return);
    }

    /**
     * Query files
     * @param bool $temp
     * @return array
     */
    private function query(bool $temp = false) : array
    {
        $pattern = $this->getPattern();
        $files = glob($this->basePath . $pattern);
        if (!$files || !count($files)) {
            return [];
        }

        if ($temp) {
            return $files;
        }

        return array_filter($files, fn($path) => !str_contains($path, 'temp/'));
    }
}
