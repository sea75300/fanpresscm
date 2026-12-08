<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\templates\pub\articles;


/**
 * Twig based public frontend template
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */
class single extends \fpcm\model\templates\twig
{

    use \fpcm\model\traits\shareLinks,
        \fpcm\model\templates\pub\traits\article,
        \fpcm\model\templates\pub\traits\comment,
        \fpcm\model\templates\pub\traits\commentForm,
        \fpcm\model\templates\pub\traits\examples;

    /**
     * vars within this template
     * @var array
     */
    private array $vars = [];

    /**
     * on init events
     * @return bool
     */
    #[\Override]
    public function onInit(): bool
    {
        $this->initCommentVars();
        return true;
    }

    /**
     * Assign article data
     * @param \fpcm\model\articles\article $article
     * @param \fpcm\model\users\author|null $author
     * @param \fpcm\model\users\author|null $changeUser
     * @param array $categories
     * @param int $commentCount
     * @return bool
     */
    final public function assignArticle(
        \fpcm\model\articles\article $article,
        ?\fpcm\model\users\author $author,
        ?\fpcm\model\users\author $changeUser,
        array $categories,
        int $commentCount,
    ): bool
    {
        $this->vars[\fpcm\model\templates\variables::article->value] = $this->apply($article, $author, $changeUser, $categories, $commentCount);
        return true;
    }

    /**
     * Before render event
     * @return bool
     */
    #[\Override]
    public function onBeforeRender(): bool
    {
        return $this->fromSystemTemplate(
            'article.html.twig', //$this->getConfig()->articles_template_active,
            $this->vars
        );
    }

    /**
     * Register functions
     * @return bool
     */
    #[\Override]
    public function registerFunctions() : bool
    {
        $this->registerCommonArticleFunctions();
        if ($this->editor) {
            return true;
        }

        $this->registerCommentFormFunctions();
        return true;
    }

    /**
     * Init example
     * @return bool
     */
    #[\Override]
    public function asExample(): bool {

        $current = \fpcm\model\system\session::getInstance()->getCurrentUser();
        $article = $this->getArticle1();

        $this->assignArticle(
            $article,
            $current,
            $current,
            (new \fpcm\model\categories\categoryList)->assignPublic($article),
            0
        );

        if (!$this->editor) {
            $this->setScriptVars(
                new \fpcm\model\templates\scriptVars(
                    [
                        \fpcm\model\templates\scriptVars::UI_VAR_LANG => [
                            'PUBLIC_SHARE_LIKE',
                            'AJAX_RESPONSE_ERROR',
                            'GLOBAL_PLEASEWAIT',
                            'PUBLIC_SHARE_LIKE',
                            'AJAX_RESPONSE_ERROR'
                        ]
                    ],
                    [
                        \fpcm\model\templates\variables::commentsCount->value => 0
                    ]
                )
            );

            $this->assignCommentToForm($article, $this->getComment1(), \fpcm\components\components::getChatptchaProvider());
        }
        
        return $this->onBeforeRender();
    }


}
