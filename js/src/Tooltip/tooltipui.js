import { Plugin } from 'ckeditor5/src/core';
import { ButtonView } from 'ckeditor5/src/ui';
import icon from '../../../icons/tooltip.svg';

export default class TooltipUI extends Plugin {
  init() {
    const editor = this.editor;

    editor.ui.componentFactory.add('tooltip', (locale) => {
      const insertTooltipCommandName = 'insertTooltip';
      const command = editor.commands.get(insertTooltipCommandName);
      const buttonView = new ButtonView(locale);

      buttonView.set({
        label: editor.t('Two Col'),
        icon,
        tooltip: true
      });

      // The button will be enabled only when the command will be.
      buttonView.bind('isOn', 'isEnabled').to(command, 'value', 'isEnabled');

      this.listenTo(buttonView, 'execute', () => {
        editor.execute(insertTooltipCommandName);
      });

      return buttonView;
    });
  }
}
