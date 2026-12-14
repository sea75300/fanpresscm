<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\templates\pub\comments;

/**
 * Twig based comment form frontend template
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */
class form extends \fpcm\model\templates\twig
{

    use \fpcm\model\templates\pub\traits\comment,
        \fpcm\model\templates\pub\traits\commentForm,
        \fpcm\model\templates\pub\traits\examples;

    /**
     * vars within this template
     * @var array
     */
    private array $vars = [];

    /**
     * On init event
     * @return bool
     */
    #[\Override]
    public function onInit(): bool
    {
        return $this->initCommentVars();
    }

    /**
     * Assign object data
     * @param \fpcm\model\articles\article $article
     * @param \fpcm\model\comments\comment $comment
     * @param type $captcha
     * @param bool $privacy
     * @return bool
     */
    final public function assignObjects(
        \fpcm\model\articles\article $article,
        \fpcm\model\comments\comment $comment,
        object $captcha,
        bool $privacy = false
    ): bool
    {
        return $this->assignCommentToForm($article, $comment, $captcha, $privacy);
    }

    /**
     * Before render event
     * @return bool
     */
    #[\Override]
    public function onBeforeRender(): bool
    {
        return $this->fromSystemTemplate(
            'form.html.twig', //$this->getConfig()->articles_template_active,
            $this->vars
        );
    }

    #[\Override]
    public function asExample(): bool
    {
        $this->assignCommentToForm(
            $this->getArticle1(),
            $this->getComment1(),
            \fpcm\components\components::getChatptchaProvider()
        );

        return $this->onBeforeRender();
    }

        /**
     * Register form functions
     * @return bool
     */
    #[\Override]
    public function registerFunctions(): bool
    {
        $this->registerCommentFormFunctions();
        return true;
    }

    /**
     * Template content matches pre-conditions
     * @param \fpcm\model\templates\pub\file $file
     *  @param string $content
     * @return void
     */
    #[\Override]
    public function matchPreconditions(\fpcm\model\templates\pub\file $file, string $content): void
    {
        if (!$this->getConfig()->comments_privacy_optin) {
            return;
        }

        if (str_contains($content, 'form.privacyComfirmation')) {
            return;
        }

        throw new \fpcm\model\exceptions\template('SAVE_FAILED_TEMPLATE_CF_PRIVACYMISSING', 200);
    }



}
