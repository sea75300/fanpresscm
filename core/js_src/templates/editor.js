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


            if (fpcm.templates && fpcm.templates._restoreCss) {
                fpcm.templates._restoreCss();
            }

            fpcm.dom.bindClick('#fpcm-id-css-clear', function (_ev, _el) {
                document.getElementById('css-file').value = '';
                localStorage.removeItem('_previewStyle');
            });


        } catch (_e) {
            return false;
        }

        return true;
    }

};

fpcm.editor = { }