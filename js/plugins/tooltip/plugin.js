/**
 * @file
 * Tooltip plugin.
 */

(function (Drupal, CKEDITOR) {
  CKEDITOR.plugins.add('tooltip', {
    icons: 'tooltip',

    init: function (editor) {
      editor.addCommand('tooltip', {
        exec: function exec(editor) {
          alert('Execute me');
        }
      });

      if (editor.ui.addButton) {
        editor.ui.addButton('tooltip', {
          label: Drupal.t('Insert tooltip'),
          command: 'tooltip'
        });
      }

      // On "Ctrl+T" press.
      editor.setKeystroke(CKEDITOR.CTRL + 116, 'tooltip');
    }
  });
})(Drupal, CKEDITOR);
