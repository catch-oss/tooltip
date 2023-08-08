import { Plugin } from 'ckeditor5/src/core';
import { toWidget, toWidgetEditable } from 'ckeditor5/src/widget';
import { Widget } from 'ckeditor5/src/widget';
import InsertTooltipCommand from './inserttooltipcommand';

export default class TooltipEditing extends Plugin {
  static get requires() {
    return [Widget];
  }

  init() {
    this._defineSchema();
    this._defineConverters();

    this.editor.commands.add(
      'insertTooltip',
      new InsertTooltipCommand(this.editor),
    );
  }

  _defineSchema() {
    const schema = this.editor.model.schema;

    schema.register('tooltip', {
      isObject: true, // Whether an item is "self-contained" and should be treated as a whole.
      allowWhere: '$block', // Allow everywhere where $block elements are allowed.
    });

    schema.register('column', {
      isLimit: true, // It can be understood as whether this element should not be split by "Enter".
      allowIn: 'tooltip',
      allowContentOf: '$root', // Allow children of anything that is allowed in $root.
    });
  }

  _defineConverters() {
    this._defineColumnsContainerConverters();
    this._defineColumnConverters();
  }

  _defineColumnsContainerConverters() {
    const { conversion } = this.editor;

    const tooltip = {
      model: 'tooltip',
      view: {
        name: 'section',
        classes: 'layout--two-col',
      },
    };

    // HTML content to model conversion.
    conversion.for('upcast').elementToElement(tooltip);
    // Model to HTML content conversion when getting data out of the editor.
    conversion.for('dataDowncast').elementToElement(tooltip);

    // Model to HTML conversion in the editing view (in WYSIWYG).
    conversion.for('editingDowncast').elementToElement({
      model: 'tooltip',
      view: (modelElement, { writer: viewWriter }) => {
        const section = viewWriter.createContainerElement('section', {
          class: 'layout--two-col',
        });

        return toWidget(section, viewWriter, { label: 'Two col layout widget' });
      }
    });
  }

  _defineColumnConverters() {
    const { conversion } = this.editor;

    const column = {
      model: 'column',
      view: {
        name: 'div',
        classes: 'layout__col',
      },
    };

    // HTML content to model conversion.
    conversion.for('upcast').elementToElement(column);
    // Model to HTML content conversion when getting data out of the editor
    conversion.for('dataDowncast').elementToElement(column);

    // Model to HTML conversion in the editing view (in WYSIWYG).
    conversion.for('editingDowncast').elementToElement({
      model: 'column',
      view: (modelElement, { writer: viewWriter }) => {
        const div = viewWriter.createEditableElement('div', {
          class: 'layout__col',
        });
        return toWidgetEditable(div, viewWriter);
      },
    });
  }
}

