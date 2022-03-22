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

            // Get tooltip span or create new.
            const selection = editor.getSelection();
            const range = selection.getRanges(true)[0];
            range.shrink(CKEDITOR.SHRINK_ELEMENT);
            let span = editor.elementPath(range.getCommonAncestor()).contains('span');
            if (!span || !span.$) {
              span = new CKEDITOR.dom.element('span');
              range.insertNode(span);
            }

            // Update tooltip in editor.
            span.setHtml(values.tooltip_text || 'Tooltip text');
            span.setAttribute('data-tooltip', '');
            span.setAttribute('data-tooltip-content', values.tooltip_content || 'Tooltip content');
            span.setAttribute('data-tooltip-placement', values.tooltip_placement || 'top');
            span.setAttribute('data-tooltip-arrow', values.tooltip_arrow || true);

            editor.fire('saveSnapshot');
          };

          // Parse focused element.
          let existingValues = {};
          const selection = editor.getSelection();
          const range = selection.getRanges(true)[0];
          if (range) {
            range.shrink(CKEDITOR.SHRINK_TEXT);
            let span = editor.elementPath(range.getCommonAncestor()).contains('span');
            if (span && span.$) {
              existingValues['tooltipText'] = span.$.innerHTML;
              for (let k in span.$.dataset) {
                existingValues[k] = span.$.dataset[k];
              }
            }
          }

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
