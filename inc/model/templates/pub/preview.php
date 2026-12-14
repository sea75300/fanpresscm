<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\templates\pub;

/**
 * Template preview object
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 * @since 5.4.0-a1
 */
class preview {

    use \fpcm\model\traits\jsonSerializeReturnObject;

    /**
     * Hash value
     * @var string
     */
    private string $hash = '';

    /**
     * nane value
     * @var string
     */
    private string $name = '';

    /**
     * Style URL
     * @var string
     */
    private string $style = '';

    /**
     * File path
     * @var string
     */
    private string $file = '';

    /**
     * Constructor
     * @param string $hash
     * @param string $name
     * @param string $style
     */
    public function __construct (
        string $hash,
        string $name = '',
        string $style = ''
    ) {
        $this->hash = $hash;
        $this->name = $name;
        $this->style = filter_var($style, FILTER_SANITIZE_URL);
    }

    /**
     * Preview settings cleanup
     * @return bool
     */
    final public function cleanup() : bool
    {
        return $this->optInstance()->remove();
    }

    /**
     * Load preview data
     * @return bool
     */
    final public function load(): bool
    {
        $data = $this->optInstance()->read();
        if ($data === null) {
            return false;
        }

        $this->file = $data->file ?? '';
        $this->style = $data->style ?? '';
        return true;
    }

    /**
     * Save preview data to option
     * @return bool
     */
    final public function save() : bool
    {
        $this->file = \fpcm\classes\dirs::getDataDirPath(\fpcm\classes\dirs::DATA_STYLES, 'temp'. DIRECTORY_SEPARATOR . $this->name);
        return $this->optInstance()->write($this->jsonSerialize());
    }

    /**
     * Save temp template string
     * @param string $content
     * @return bool
     */
    final public function saveTempTemplate(string $content) : bool
    {
        if (!$this->file || !\fpcm\model\files\ops::isValidDataFolder($this->file, \fpcm\classes\dirs::DATA_STYLES)) {
            return false;
        }

        if (file_exists($this->file) && !unlink($this->file)) {
            return false;
        }

        if (!file_put_contents($this->file, $content)) {
            return false;
        }

        return true;
    }

    /**
     * Hash value
     * @return string
     */
    public function getHash(): string
    {
        return $this->hash;
    }

    /**
     * File name
     * @return string
     */
    public function getName(): string {
        return $this->name;
    }

    /**
     * Style url string
     * @return string
     */
    public function getStyle(): string {
        return $this->style;
    }

    /**
     * File name string
     * @return string
     */
    public function getFile(): string {
        return $this->file;
    }

    /**
     * Init user file option
     * @return \fpcm\model\files\userFileOption
     */
    private function optInstance() : \fpcm\model\files\userFileOption
    {
        return (new \fpcm\model\files\userFileOption('templates' . DIRECTORY_SEPARATOR . $this->name));
    }
}
