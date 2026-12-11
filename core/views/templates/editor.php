<?php /* @var $theView fpcm\view\viewVars */ ?>
<?php /* @var $file \fpcm\model\files\templatefile */ ?>
<div class="row">
    <div class="my-2">
        <?php require_once $theView->getIncludePath($toolbarTpl); ?>
    </div>
</div>

<div class="row my-2">
    <div class="col">
        <div id="fpcm-id-content-ace"><?php print $theView->escapeVal($file->getContent(), ENT_QUOTES); ?></div>
        <?php $theView->textarea('templatecode')->setValue($file->getContent(), ENT_QUOTES)->setClass('d-none'); ?>
    </div>
    <?php if (isset($variables) && count($variables)) : ?>
    <div class="col-12 col-lg-5 col-xl-3">
        <div class="accordion" id="fpcm-id-template-variables">
            <?php foreach ($variables as $type => $vars) : ?>
                <div class="accordion-item">
                    <h4 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fpcm-id-template-<?php print $type; ?>" aria-expanded="false" aria-controls="fpcm-id-template-globals">
                            <?php $theView->write('TEMPLATE_EDITOR_VARS_' . strtoupper($type)); ?>
                        </button>
                    </h4>

                    <div id="fpcm-id-template-<?php print $type; ?>" class="accordion-collapse collapse<?php if ($isOpen === $type) : ?> show<?php endif; ?>" data-bs-parent="#fpcm-id-template-variables">
                        <div class="list-group">
                            <?php foreach ($vars as $var) : ?>
                                <a
                                    href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                    data-tag="<?php print $var['label']; ?>"
                                    title="<?php print $var['label']; ?> : <?php print $var['descr']; ?>"
                                >
                                    <div class="d-block text-truncate">
                                        <div class="fw-bold"><?php print $var['label']; ?></div>
                                        <div class="text-body-secondary fpcm ui-font-small"><?php print $var['descr']; ?></div>
                                    </div>
                                    <?php $theView->icon('plus')->setSize('lg')->setClass('ms-3'); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php if ($showStyle) : ?>
<div class="row my-2">
    <div class="col">
        <div class="input-group mb-3">
            <?php $theView->textInput('css-file')
                ->setValue('')
                ->setText('SYSTEM_OPTIONS_STYLESHEET')
                ->setLabelTypeFloat()
                ->setBottomSpace('');
            ?>
            
            <?php $theView->button('cleanupStyle', 'fpcm-id-css-clear')->setText('GLOBAL_DELETE')->setIcon('xmark')->setIconOnly(); ?>
        </div>
    </div>
</div>
<?php endif; ?>