<?php

/**
 * Option edit controller
 * @author Stefan Seehafer <sea75300@yahoo.de>
 * @copyright (c) 2011-2022, Stefan Seehafer
 * @license http://www.gnu.org/licenses/gpl.txt GPLv3
 */

namespace fpcm\controller\action\system\settings;

class options extends \fpcm\controller\abstracts\controller implements \fpcm\controller\interfaces\requestFunctions
{

    use \fpcm\controller\traits\common\timezone;

    /**
     *
     * @var \fpcm\model\system\config
     */
    protected $config;

    /**
     *
     * @var int
     */
    protected $syscheck = 0;

    /**
     *
     * @var array
     */
    protected $newconfig = [];

    /**
     *
     * @var bool
     */
    protected $mailSettingsChanged = false;

    /**
     *
     * @return bool
     */
    public function isAccessible() : bool
    {
        return $this->permissions->system->options;
    }

    protected function getViewPath() : string
    {
        return 'system/options';
    }

    protected function getHelpLink()
    {
        return 'hl_options';
    }

    /**
     * Request-Handler
     * @return bool
     */
    public function request()
    {

        $this->config = new \fpcm\model\system\config();

        if ($this->request->fromGET('syscheck')) {
            $this->syscheck = $this->request->fromGET('syscheck', [
                \fpcm\model\http\request::FILTER_CASTINT
            ]);
        }

        return true;
    }

    /**
     * Controller processing
     * @return void
     */
    public function process()
    {
        define('FPCM_VIEW_FLOATING_LABEL_ALL', true);
        define('FPCM_VIEW_DISABLE_FIRST_OPTION', true);

        $this->view->assign('timezoneAreas', $this->getTimeZonesAreas());
        $this->view->assign('editors', \fpcm\components\components::getArticleEditors());

        $this->view->assign('systemModes', [
            'SYSTEM_OPTIONS_USEMODE_IFRAME' => 0,
            'SYSTEM_OPTIONS_USEMODE_PHPINCLUDE' => 1
        ]);


        $this->view->assign('sorts', [
            'SYSTEM_OPTIONS_NEWS_BYINTERNALID' => 'id',
            'SYSTEM_OPTIONS_NEWS_BYAUTHOR' => 'createuser',
            'SYSTEM_OPTIONS_NEWS_BYWRITTENTIME' => 'createtime',
            'SYSTEM_OPTIONS_NEWS_BYEDITEDTIME' => 'changetime',
        ]);

        $templates = new \fpcm\model\templates\pub\templates();

        $this->view->assign('articleTemplates', $templates->getbyFolder(\fpcm\model\templates\variables::articles->value));
        $this->view->assign('commentTemplates', $templates->getbyFolder(\fpcm\model\templates\variables::comments->value));


        $this->view->assign('globalConfig', $this->config);
        $this->view->assign('languages', array_flip($this->language->getLanguages()));

        $this->view->assign('notify', [
            'SYSTEM_OPTIONS_COMMENT_NOTIFY_GLOBAL' => 0,
            'SYSTEM_OPTIONS_COMMENT_NOTIFY_AUTHOR' => 1,
            'SYSTEM_OPTIONS_COMMENT_NOTIFY_ALL' => 2
        ]);

        $steps = range(50, 400, 50);

        $this->view->assign('thumbsizes', array_combine($steps, $steps));

        $this->view->assign('smtpAuthTypes', \fpcm\classes\email::getAuthenticationTypes());
        $this->view->assign('smtpEncryption', \fpcm\classes\email::getEncryptions());
        $this->view->assign('filemanagerViews', \fpcm\components\components::getFilemanagerViews());
        $this->view->assign('articleLimitList', \fpcm\model\system\config::getArticleLimits());
        $this->view->assign('articleLimitListAcp', \fpcm\model\system\config::getAcpArticleLimits());
        $this->view->assign('defaultFontsizes', \fpcm\model\system\config::getDefaultFontsizes());

        $this->initTemplateEditLinks();

        $this->view->addJsFiles(['system/options.js']);
        $this->view->addJsVars([
            'runSysCheck' => $this->syscheck,
            'dtMasks' => $this->getDateTimeMasks()
        ]);

        $this->view->setFormAction('system/options');

        $this->initButtons();
        $this->initTabs();

        $this->view->render();
    }

    private function initButtons()
    {
        $actions = [
            (new \fpcm\view\helper\dropdownItem('syschecksubmitstats'))->setText('SYSTEM_OPTIONS_SYSCHECK_SUBMITSTATS')->setIcon('chart-line')->setValue('1'),
            new \fpcm\view\helper\dropdownSpacer()
        ];

        if (\fpcm\classes\baseconfig::canConnect() && $this->permissions->system->update) {
            $actions[] = (new \fpcm\view\helper\dropdownItem('checkUpdate'))->setText('PACKAGES_MANUALCHECK')->setIcon('sync')->setValue('3');

            if (\fpcm\model\updater\system::getInstance()->changelog) {
                $actions[] = (new \fpcm\view\helper\dropdownItem('checkUpdate'))
                        ->setText('HL_HELP_CHANGELOG')
                        ->setUrl(\fpcm\model\updater\system::getInstance()->changelog)
                        ->setTarget('_blank')
                        ->setValue(4)
                        ->setIcon('code-branch');
            }

        }

        if ($this->config->smtp_enabled) {
            $actions[] = (new \fpcm\view\helper\dropdownItem('testSmtp'))->setText('SYSTEM_OPTIONS_EMAIL_CHECK')->setIcon('envelope-circle-check')->setValue('2');
        }

        $saveDefDisabled = $this->getActiveTab() === 7 || $this->syscheck;

        $this->view->addButtons([
            (new \fpcm\view\helper\saveButton('configSave'))->setPrimary()->setToolbarToggle(1, \fpcm\view\helper\button::TOGGLE_ACTION_DISABLE, $saveDefDisabled),
            (new \fpcm\view\helper\dropdown('actions'))->setText('GLOBAL_EXTENDED')->setIcon('bars')->setOptions($actions)
        ]);

        return true;
    }

    private function initTabs()
    {

        $tabs = [
            (new \fpcm\view\helper\tabItem('general'))
                ->setText('SYSTEM_HL_OPTIONS_GENERAL')
                ->setFile($this->getViewPath() . '.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('editor'))
                ->setText('SYSTEM_HL_OPTIONS_EDITOR')
                ->setFile('system/editor.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('files'))
                ->setText('HL_FILES_MNG')
                ->setFile('system/files.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('articles'))
                ->setText('SYSTEM_HL_OPTIONS_ARTICLES')
                ->setFile('system/news.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('comments'))
                ->setText('COMMMENT_HEADLINE')
                ->setFile('system/comments.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('extended'))
                ->setText('GLOBAL_EXTENDED')
                ->setFile('system/extended.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('smtp'))
                ->setText('SYSTEM_OPTIONS_EXTENDED_EMAILSUBMISSION')
                ->setFile('system/smtp.php')
                ->setTabToolbar(1)
            ,
            (new \fpcm\view\helper\tabItem('syscheck'))
                ->setText('SYSTEM_HL_OPTIONS_SYSCHECK')
                ->setUrl(\fpcm\classes\tools::getFullControllerLink('ajax/syscheck'))
                ->setTabToolbar(2)
        ];

        $this->view->addTabs('options', $tabs, 'fpcm ui-tabs-function-autoinit', $this->syscheck ? count($tabs)-1 : $this->getActiveTab());
    }


    protected function onConfigSave() : bool
    {
        if (!$this->checkPageToken()) {
            $this->view->addErrorMessage('CSRF_INVALID');
            return true;
        }

        $this->newconfig = $this->request->fromPOST(null);

        foreach ($this->config->smtp_settings as $key => $value) {
            $this->newconfig['smtp_settings'][$key] = $this->newconfig['smtp_settings'][$key] ?? '';
        }

        if (trim($this->newconfig['smtp_settings']['srvurl']) && !filter_var($this->newconfig['smtp_settings']['srvurl'], FILTER_VALIDATE_DOMAIN)) {
            $this->view->addErrorMessage('SAVE_FAILED_OPTIONS_SMTP_HOST');
        }

        $this->config->setNewConfig($this->newconfig);
        $this->config->prepareDataSave();

        $this->mailSettingsChanged = (\fpcm\classes\tools::getHash(json_encode($this->config->smtp_settings)) === \fpcm\classes\tools::getHash(json_encode($this->newconfig['smtp_settings'])) ? false : true);

        if (!$this->config->update()) {
            $this->view->addErrorMessage('SAVE_FAILED_OPTIONS');
            return false;
        }

        $this->view->addNoticeMessage('SAVE_SUCCESS_OPTIONS');
        return true;
    }

    /**
     * Template Editor Links
     * @return void
     */
    private function initTemplateEditLinks() : void
    {
        if (!$this->config->system_twig) {
            $this->view->assign('tplEditUrlOverview', \fpcm\classes\tools::getControllerLink('templates/templates', ['rg' => 0]));
            $this->view->assign('tplEditUrlSingle', \fpcm\classes\tools::getControllerLink('templates/templates', ['rg' => 1]));
            $this->view->assign('tplEditUrlComment', \fpcm\classes\tools::getControllerLink('templates/templates', ['rg' => 2]));
            return;
        }

        $this->view->assign('tplEditUrlOverview', \fpcm\classes\tools::getControllerLink('templates/twig/editor', [
            'hash' => \fpcm\classes\tools::getHash(
                \fpcm\classes\dirs::getDataDirPath(\fpcm\classes\dirs::DATA_STYLES,
                \fpcm\model\templates\variables::articles->value . DIRECTORY_SEPARATOR . $this->config->articles_template_active
            )),
            'parent' => \fpcm\model\templates\variables::articles->value
        ]));

        $this->view->assign('tplEditUrlSingle', \fpcm\classes\tools::getControllerLink('templates/twig/editor', [
            'hash' => \fpcm\classes\tools::getHash(
                \fpcm\classes\dirs::getDataDirPath(\fpcm\classes\dirs::DATA_STYLES,
                \fpcm\model\templates\variables::articles->value . DIRECTORY_SEPARATOR . $this->config->article_template_active
            )),
            'parent' => \fpcm\model\templates\variables::articles->value
        ]));

        $this->view->assign('tplEditUrlComment', \fpcm\classes\tools::getControllerLink('templates/twig/editor', [
            'hash' => \fpcm\classes\tools::getHash(
                \fpcm\classes\dirs::getDataDirPath(\fpcm\classes\dirs::DATA_STYLES,
                \fpcm\model\templates\variables::comments->value . DIRECTORY_SEPARATOR . $this->config->comments_template_active
            )),
            'parent' => \fpcm\model\templates\variables::comments->value
        ]));
    }
}
