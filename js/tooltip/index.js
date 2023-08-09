import { Plugin } from 'ckeditor5/src/core';
import { ButtonView } from 'ckeditor5/src/ui';
import { Widget, toWidgetEditable } from 'ckeditor5/src/widget';
import icon from '../../icons/tooltip.svg';
import InsertTooltipCommand from './insertTooltipCommand';

class Tooltip extends Plugin {
  static get requires() {
    return [Widget];
  }

  init() {
    console.log('Tooltip was initialized.');

    const editor = this.editor;

    this.tooltipCommandName = 'insertTooltip';

    this._defineSchema(editor);
    this._defineConverters(editor);
    this._defineCommands(editor);
    this._defineButtons(editor);
  }

  /*
   * Register CKE5 model (i.e. <tooltip></tooltip>).
   */
  _defineSchema(editor) {
    const schema = editor.model.schema;

    // Behaves like a text object (e.g. a span).
    schema.register('tooltip', {
      inheritAllFrom: '$inlineObject',
    });

    // Disallow nested tooltips.
    schema.addChildCheck((context, childDefinition) => {
      if (context.endsWith('tooltip') && childDefinition.name == 'tooltip') {
        return false;
      }
    });
  }

  /**
   * Convert CKE5 models into markup and vice-versa.
   */
  _defineConverters(editor) {
    const { conversion } = this.editor;

    // Upcast Converter.
    // Determine how existing HTML is interpreted by the editor.
    // Triggered when an editor instance loads.
    conversion.for('upcast').elementToElement({
      model: 'tooltip',
      view: {
        name: 'span',
        attributes: ['data-tooltip']
      },
    });

    // Data Downcast Converters.
    // Converts stored model data into HTML.
    // Triggered when content is saved.
    conversion.for('dataDowncast').elementToElement({
      model: 'tooltip',
      view: {
        name: 'span',
        attributes: ['data-tooltip']
      },
    });

    // Editing Downcast Converters.
    // Render the content to the user for editing.
    // Determines what gets seen in the editor.
    // Triggered after the Data Upcast Converters and after any changes to any
    // of the models' properties.
    conversion.for('editingDowncast').elementToElement({
      model: 'tooltip',
      view: (modelElement, { writer: viewWriter }) => {
        const section = viewWriter.createContainerElement('span', {
          attributes: ['data-tooltip']
        });

        return toWidgetEditable(section, viewWriter, { label: 'tooltip' });
      },
    });
  }

  /**
   * Register command in charge of injecting the span.
   */
  _defineCommands(editor) {
    editor.commands.add(
      this.tooltipCommandName,
      new InsertTooltipCommand(editor),
    );
  }

  /**
   * Register the toolbar button.
   */
  _defineButtons(editor) {
    editor.ui.componentFactory.add('tooltip', (locale) => {
      const command = editor.commands.get(this.tooltipCommandName);
      const buttonView = new ButtonView(locale);

      buttonView.set({
        label: editor.t('Tooltip'),
        icon,
        tooltip: true,
      });

      // Bind the state of the button to the command.
      buttonView.bind('isOn', 'isEnabled').to(command, 'value', 'isEnabled');

      // Execute the command when the button is clicked (executed).
      this.listenTo(buttonView, 'execute', () =>
        editor.execute(this.tooltipCommandName),
      );

      return buttonView;
    });
  }


}

// This export syntax is very important.
// https://drupal.slack.com/archives/C01GWN3QYJD/p1691529373501339?thread_ts=1691528935.303579&cid=C01GWN3QYJD
export default {
  Tooltip,
};
