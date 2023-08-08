import TooltipEditing from './tooltipediting';
import TooltipUI from './tooltipui';
import { Plugin } from 'ckeditor5/src/core';

export default class Tooltip extends Plugin {
  static get requires() {
    return [TooltipEditing, TooltipUI];
  }
}
