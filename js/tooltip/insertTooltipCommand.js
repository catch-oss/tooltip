/**
 * @file defines InsertTooltipCommand.
 */
// cSpell:ignore simpleboxediting

import { Command } from 'ckeditor5/src/core';

export default class InsertTooltipCommand extends Command {
  execute() {
    const { model } = this.editor;

    model.change((writer) => {
      // Insert <tooltip>*</tooltip> at the current selection position.
      const tooltip = writer.createElement('tooltip');
      model.insertContent(tooltip);
    });
  }

  refresh() {
    const { model } = this.editor;
    const { selection } = model.document;

    // Determine if cursor (selection) is in a valid position.
    const allowedIn = model.schema.findAllowedParent(
      selection.getFirstPosition(),
      'tooltip',
    );

    // Cursor is not in a location where a tooltip can be added.
    this.isEnabled = allowedIn !== null;
  }
}
