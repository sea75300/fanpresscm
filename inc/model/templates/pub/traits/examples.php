<?php

/**
 * FanPress CM 5.x
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\model\templates\pub\traits;

/**
 * Trait for common functions for Twig based frontend template
 *
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2026, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */
trait examples {

    /**
     * Comment example 1
     * @return \fpcm\model\comments\comment
     */
    final protected function getComment1() : \fpcm\model\comments\comment
    {

        $current = \fpcm\model\system\session::getInstance()->getCurrentUser();

        $comment = new \fpcm\model\comments\comment();
        $comment->setId(1);
        $comment->setName($current->getDisplayname());
        $comment->setEmail($current->getEmail());
        $comment->setWebsite((new \fpcm\model\http\request)->getHost());
        $comment->setText('Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis.');
        $comment->setCreatetime(time() - 3600);

        return $comment;
    }

    /**
     * Comment example 2
     * @return \fpcm\model\comments\comment
     */
    final protected function getComment2() : \fpcm\model\comments\comment
    {
        $current = \fpcm\model\system\session::getInstance()->getCurrentUser();

        $comment = new \fpcm\model\comments\comment();
        $comment->setId(2);
        $comment->setName($current->getDisplayname());
        $comment->setEmail($current->getEmail());
        $comment->setWebsite((new \fpcm\model\http\request)->getHost());
        $comment->setText('Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis?');
        $comment->setCreatetime(time() - 1800);

        return $comment;
    }

    final protected function getArticle1() : \fpcm\model\articles\article
    {
        $current = \fpcm\model\system\session::getInstance()->getCurrentUser();
        $current->setUsrinfo('Consectetuer adipiscing elit, sed diam nonummy nibh.');

        $article = new \fpcm\model\articles\article();
        $article->setTitle('Lorem ipsum dolor sit amet, consetetur sadipscing elitr!');
        $article->setContent('Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.<!--- Page Break --->Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.');
        $article->setPinned(mt_rand(0,1));
        $article->setSources((new \fpcm\model\http\request)->getHost());
        $article->setCategories([1,2,3]);
        $article->setCreateuser($current->getId());
        $article->setCreatetime(time() - 3600);
        $article->setChangeuser($current->getId());
        $article->setChangetime(time() - 1800);
        $article->setId(1);
        $article->setImagepath(\fpcm\classes\dirs::getCoreUrl(\fpcm\classes\dirs::CORE_THEME, 'logo.svg'));

        return $article;
    }

    final protected function getArticle2() : \fpcm\model\articles\article
    {
        $current = \fpcm\model\system\session::getInstance()->getCurrentUser();
        $current->setUsrinfo('Consectetuer adipiscing elit, sed diam nonummy nibh.');

        $article = new \fpcm\model\articles\article();
        $article->setTitle('Lorem ipsum dolor sit amet, consetetur sadipscing elitr!');
        $article->setContent('Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.<!--- Page Break --->Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.');
        $article->setPinned(0);
        $article->setSources((new \fpcm\model\http\request)->getHost());
        $article->setCategories([1,2]);
        $article->setCreateuser($current->getId());
        $article->setCreatetime(time() - 900);
        $article->setChangeuser($current->getId());
        $article->setChangetime(time() - 450);
        $article->setId(1);
        $article->setImagepath(\fpcm\classes\dirs::getCoreUrl(\fpcm\classes\dirs::CORE_THEME, 'logo.svg'));

        return $article;
    }
}
