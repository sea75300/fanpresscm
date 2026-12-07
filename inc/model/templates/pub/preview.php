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
class preview implements \JsonSerializable {

    use \fpcm\model\traits\jsonSerializeReturnObject;

    /**
     * CSS style string
     * @var null|string
     */
    private ?string $style = '';

    /**
     * Content string
     * @var null|string
     */
    private ?string $content = '';

    /**
     * Set content by variables
     * @param string|null $content
     * @param string|null $style
     * @return static
     */
    public function setContent(
        ?string $content,
        ?string $style
    ): static
    {
        $this->content = $content;
        $this->style = $style;
        return $this;
    }

    /**
     * Loader from JSON
     * @param string $json
     * @return bool
     */
    public function loadJSON(string $json) : bool
    {
        $temp = json_decode($json);
        if (!is_object($temp)) {
            return false;
        }

        $this->content = $temp->content ?? '';
        $this->style = $temp->style ?? '';
        return true;
    }

    /**
     * Get style string
     * @return string|null
     */
    public function getStyle(): ?string {
        return $this->style;
    }

    /**
     * Get content string
     * @return string|null
     */
    public function getContent(): ?string {
        return $this->content;
    }

}
