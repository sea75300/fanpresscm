/**
 * FanPress CM Templates Namespace
 */
if (fpcm === undefined) {
    var fpcm = {};
}

fpcm.template_editor = {

    init: function() {


        try {

            fpcm.editor_ace.create({
               elementId: fpcm.ui.prepareId('content-ace', true),
               textareaId : 'templatecode',
               type: 'draft'
            });

            fpcm.editor.initToolbar();

            fpcm.dom.bindClick('a[data-tag]', function(_ev, _ui) {
                fpcm.editor_ace.initToInstance('{{ ' + _ui.dataset.tag, ' }}');
            });
            
            fpcm.templates._restoreCss();

        } catch (_e) {
            return false;
        }

        return true;



    }

};

fpcm.editor = { }