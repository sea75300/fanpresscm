<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\exceptions;

/**
 * Exception instance
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */
class template extends \Exception
{
    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null) {
        parent::__construct(\fpcm\classes\language::getInstance()->translate($message), $code, $previous);
    }

}
