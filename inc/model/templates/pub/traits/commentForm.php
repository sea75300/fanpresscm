<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\templates\pub\traits;

/**
 * Trait for common comment Twig based frontend template
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */
trait commentForm
{

    /**
     * Register form functions
     * @return bool
     */
    final protected function registerCommentFormFunctions() : void
    {
        $this->twig->addFunction(new \Twig\TwigFunction(
            'input_field',
            function (string $name, mixed $value = '', string $type = 'text', string $label = '', string $id = '') {
                return (new \fpcm\view\helper\textInput($name, $id))
                    ->setType($type)
                    ->setValue($value)
                    ->setText($label);
            }
        ));

        $this->twig->addFunction(new \Twig\TwigFunction(
            'textarea',
            function (string $name, mixed $value = '', string $label = '', string $id = '') {
                return (new \fpcm\view\helper\textarea($name, $id))
                    ->setValue($value)
                    ->setText($label);
            }
        ));

        $this->twig->addFunction(new \Twig\TwigFunction(
            'checkbox',
            function (string $name, mixed $selected = '', mixed $value = 1, string $label = '', string $id = '') {
                return (new \fpcm\view\helper\checkbox($name, $id))
                    ->setValue($value)
                    ->setText($label)
                    ->setSelected($selected);
            }
        ));    
    }

    /**
     * Assign object data
     * @param \fpcm\model\articles\article $article
     * @param \fpcm\model\comments\comment $comment
     * @param type $captcha
     * @param bool $privacy
     * @return bool
     */
    final public function assignCommentToForm(
        \fpcm\model\articles\article $article,
        \fpcm\model\comments\comment $comment,
        object $captcha,
        bool $privacy = false
    ): bool
    {
        if (!$captcha instanceof \fpcm\model\abstracts\spamCaptcha) {
            throw new Exception('$captcha must be an instance of \fpcm\model\abstracts\spamCaptcha');
        }
        
        $this->vars[\fpcm\model\templates\variables::form->value] = [
            'formHeadline' => $this->getLanguage()->translate('COMMENTS_PUBLIC_FORMHEADLINE'),
            'submitUrl' => $article->getElementLink(),
            'nameField' => new \fpcm\model\templates\twigField(
                'newcomment[name]',
                $comment->getName()
            ),
            'emailField' => new \fpcm\model\templates\twigField(
                'newcomment[email]', 
                $comment->getEmail()
            ),
            'websiteField' => new \fpcm\model\templates\twigField(
                'newcomment[website]',
                $comment->getWebsite()
            ),
            'textfield' => new \fpcm\model\templates\twigField(
                'newcomment[text]',
                $comment->getText()
            ),
            'tags' => new \fpcm\model\templates\twigField(
                value: \fpcm\model\comments\comment::COMMENT_TEXT_HTMLTAGS_CHECK
            ),
            'spamPlugin' => [
                'text' => $captcha->createPluginText(),
                'field' => $captcha->createPluginInput()
            ],
            'privateCheckbox' => new \fpcm\model\templates\twigField(
                'newcomment[private]',
            ),
            'privacyComfirmation' => new \fpcm\model\templates\twigField(
                'newcomment[privacy]',
                (int) $privacy
            ),
            'submitButton' => new \fpcm\model\templates\twigField(
                'sendComment'
            ),
            'resetButton' => new \fpcm\model\templates\twigField(
                'resetComment'
            )
        ];

        return true;
    }

}
