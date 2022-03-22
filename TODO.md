# To do

MVP:

* Create CKEditor4 filter/button 
* Create CKEditor5 filter/button 
* Create CKEditor Tooltip block autocomplete list
* Configurable default tooltip placement
* Write documentation

Other: 

* Allow tooltip from entity (e.g. `data-tooltip data-entity-type="user"`)
* Offer an alternative/migrate path from [`jquery_ui_tooltip`](https://www.drupal.org/project/jquery_ui_tooltip)

## Done

__Better access check in custom routes__
=> used `editor.use`

__Validate filter to force `span data-tooltip data-tooltip-placement data-tooltip-content`__
=> set `allowedContent` and `requiredContent` in `editor.addCommand()`


__Use `Drupal.theme.tooltip` to inject HTML in editor__  
=> created `tooltips.theme.js`
