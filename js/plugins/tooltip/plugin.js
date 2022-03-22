/**
 * @file
 * Tooltip plugin.
 */
(function (Drupal, CKEDITOR) {
  CKEDITOR.plugins.add('tooltip', {
    icons: 'tooltip',

    init: function (editor) {
      // Stop now if not allowed to use editor.
      if (!editor.config.tooltip.modal_url) {
        console.log(
          Drupal.t('Tooltip button hidden because access to editor:@editor forbidden.', {
            '@editor': editor.config.drupal.format
          })
        );
        return;
      }

      // Toolbar button execution.
      editor.addCommand('tooltip', {
        allowedContent: 'span[!data-tooltip,!data-tooltip-placement,!data-tooltip-content]',
        requiredContent: 'span[data-tooltip,data-tooltip-placement,data-tooltip-content]',
        exec: function exec(editor) {
          const saveCallback = function (values) {
            editor.fire('saveSnapshot');

            // Insert tooltip in editor.
            const el = new CKEDITOR.dom.element('span');
            if (el.$) {
              el.$.dataset.tooltip = '';
              el.$.dataset.tooltipContent = values.content || 'Tooltip content';
              el.$.dataset.tooltipPlacement = values.placement || 'top';
              el.$.innerHTML = selection.getSelectedText() || 'Tooltip text';

              const range = selection.getRanges(true)[0];
              range.shrink(CKEDITOR.SHRINK_TEXT);
              range.deleteContents();
              range.insertNode(el);
            }

            editor.fire('saveSnapshot');
          };

          // Parse focused element.
          let existingValues = {};
          // existingValues = parseAttributes(editor, linkElement);

          let dialogSettings = {
            'dialogClass': 'tooltip-dialog',
            'title': Drupal.t('Tooltip')
          };

          Drupal.ckeditor.openDialog(
            editor,
            editor.config.tooltip.modal_url,
            existingValues,
            saveCallback,
            dialogSettings
          );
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
