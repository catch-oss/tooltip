/**
 * @file
 * Tooltip plugin.
 */
(function (Drupal, CKEDITOR) {

  /**
   * Get the surrounding element of current selection.
   *
   * @param {CKEDITOR.editor} editor
   *   The CKEditor editor object
   * @param string tag
   *   A DOM tag name (ex: span).
   *
   * @return {?HTMLElement}
   *   The selected element, or null.
   *
   */
  function getSelectedElementByTag(editor, tag) {
    const selection = editor.getSelection();
    const selectedElement = selection.getSelectedElement();
    if (selectedElement && selectedElement.is(tag)) {
      return selectedElement;
    }

    const range = selection.getRanges(true)[0];

    if (range) {
      range.shrink(CKEDITOR.SHRINK_TEXT);
      return editor.elementPath(range.getCommonAncestor()).contains(tag, 1);
    }

    return null;
  }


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

            // Get tooltip span.
            let span = getSelectedElementByTag(editor, 'span');
            let isElement = span && span.$;

            // Create and insert a new span, if nothing selected.
            if (!isElement && values.trigger == 'submit') {
              span = new CKEDITOR.dom.element('span');
              span.setHtml(editor.getSelectedHtml(true) || 'Tooltip text');
              isElement = span && span.$;

              const selection = editor.getSelection();
              const range = selection.getRanges(true)[0];
              range.shrink(CKEDITOR.SHRINK_TEXT);
              range.deleteContents();
              range.insertNode(span);
            }

            // Stop now remove action and nothing selected.
            if (!isElement && values.trigger == 'remove') {
              return;
            }

            // Add tooltip data on span.
            if (values.trigger == 'submit') {
              span.setAttribute('data-tooltip', '');
              span.setAttribute('data-tooltip-content', values.tooltip_content || 'Tooltip content');
              span.setAttribute('data-tooltip-placement', values.tooltip_placement || 'top');
              span.setAttribute('data-tooltip-arrow', values.tooltip_arrow || true);
            }
            else if (values.trigger == 'remove') {
              span.removeAttribute('data-tooltip', '');
              span.removeAttribute('data-tooltip-content');
              span.removeAttribute('data-tooltip-placement');
              span.removeAttribute('data-tooltip-arrow');
            }

            editor.fire('saveSnapshot');
          };

          // Parse focused element.
          let existingValues = {};
          let span = getSelectedElementByTag(editor, 'span');
          if (span && span.$) {
            existingValues['tooltipText'] = span.getHtml() || span.$.innerHTML;
            for (let k in span.$.dataset) {
              existingValues[k] = span.$.dataset[k];
            }
          }
          else {
            let selection = editor.getSelection();
            existingValues['tooltipText'] = selection.getSelectedText();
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

      // Select tooltip on doubleclick.
      editor.on('doubleclick', function (evt) {
        var element = getSelectedElementByTag(editor, 'span') || evt.data.element;

        if (!element.isReadOnly()) {
          if (element.is('span')) {
            editor.getSelection().selectElement(element);
            editor.getCommand('tooltip').exec();
          }
        }
      });
    }
  });
})(Drupal, CKEDITOR);
