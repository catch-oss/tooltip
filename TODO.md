# To do

MVP:

* Configure default placement
* Configure show/hide arrow
* Create block example with an Ajax form.
* Create CKEditor Tooltip block autocomplete list
* Write documentation

Other: 

* Create CKEditor5 filter/button 
* Allow tooltip from entity (e.g. `data-tooltip data-entity-type="user"`)
* Offer an alternative/migrate path from [`jquery_ui_tooltip`](https://www.drupal.org/project/jquery_ui_tooltip)

## Done

__Create CKEditor4 filter/button__ => 100%;

__Better access check in custom routes__
=> used `editor.use`

__Validate filter to force `span data-tooltip data-tooltip-placement data-tooltip-content`__
=> set `allowedContent` and `requiredContent` in `editor.addCommand()`


__Use `Drupal.theme.tooltip` to inject HTML in editor__  
=> created `tooltips.theme.js`
