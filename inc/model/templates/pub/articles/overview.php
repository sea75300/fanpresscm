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
class overview extends \fpcm\model\templates\twig
{

    use \fpcm\model\traits\shareLinks,
        \fpcm\model\templates\pub\traits\article,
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
        $this->vars = [
            \fpcm\model\templates\variables::articles->value => [],
            \fpcm\model\templates\variables::pager->value => [],
        ];

        return true;
    }

    /**
     * Set pager data
     * @param int $count
     * @param int $perPage
     * @param int $current
     * @param int $next
     * @param int $previews
     * @param bool $archive
     */
    public function setPager(
        int $count,
        int $perPage,
        int $current,
        bool $archive,
        string $action
    )
    {
        $this->vars[\fpcm\model\templates\variables::pager->value] = [$count, $perPage, $current, $archive, $action];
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
        $this->vars[\fpcm\model\templates\variables::articles->value][] = $this->apply($article, $author, $changeUser, $categories, $commentCount);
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
            'articles.html.twig', //$this->getConfig()->articles_template_active,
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

        $this->twig->addFunction(new \Twig\TwigFunction(
            'get_pager',
            function (array $pager) {

                list($items, $perPage, $current, $archive, $action) = $pager;

                $count = ceil($items / $perPage);
                if (!$count) {
                    return [];
                }

                $result = [
                    'pages' => [],
                    'next' => $current < $count ? sprintf('%s?module=%s&page=%d', $this->getConfig()->system_url, $action, $current + 1) : '',
                    'previous' => $current > 1 ? sprintf('%s?module=%s&page=%d', $this->getConfig()->system_url, $action, $current - 1) : '',
                    'archive' => $archive ? sprintf('%s?module=fpcm/archive', $this->getConfig()->system_url) : ''
                ];

                foreach (array_fill(1, $count, []) as $key => &$value) {

                    $result['pages'][] = [
                        'label' => $key,
                        'class' => $key == $current || ($key == 1 && !$current) ? 'fpcm-pub-pagination-page-active' : '',
                        'link'  => $key >= 2
                                ? sprintf('%s?module=%s&page=%d', $this->getConfig()->system_url, $action, $key)
                                : sprintf('%s?module=%s', $this->getConfig()->system_url, $action)
                    ];
                }

                return $result;
            }
        ));

        return true;
    }

    /**
     * Init example
     * @return bool
     */
    #[\Override]
    public function asExample(): bool {

        $current = \fpcm\model\system\session::getInstance()->getCurrentUser();
        $article1 = $this->getArticle1();

        $this->assignArticle(
            $article1,
            $current,
            $current,
            (new \fpcm\model\categories\categoryList)->assignPublic($article1),
            0
        );

        $this->setPager(
            2,
            $this->getConfig()->articles_limit,
            1,
            $this->getConfig()->articles_archive_show,
            'fpcm/list'
        );        
        
        if (!$this->editor) {

            $article2 = $this->getArticle1();

            $this->assignArticle(
                $article2,
                $current,
                $current,
                (new \fpcm\model\categories\categoryList)->assignPublic($article2),
                0
            );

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
        }

        return $this->onBeforeRender();
    }

}
