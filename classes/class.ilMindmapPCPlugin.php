<?php
/**
 * University of Giessen Mindmap Editor-Block Plugin for ILIAS
 *
 * @author Martin Gorgas <Martin.Gorgas@hrz.uni-giessen.de>
 **/
require_once(ILIAS_ABSOLUTE_PATH . '/components/ILIAS/COPage/classes/class.ilPageComponentPlugin.php');


/**
 * Class: ilMindmapPCPlugin
 *  This class registers the Mindmap PageComponent plugin with ILIAS.
 */
class ilMindmapPCPlugin extends ilPageComponentPlugin {
	/**
   * Function: getPluginName()
   *  Returns the name of the Plugin. This must match with
   *  the directory-name of the plugin or else ILIAS fails
   *  to parse its configuration...
   *
   * @return <String> Name of plugin, matching its directory-name
   */
	function getPluginName(): string {
		return 'MindmapPC';
	}


	/**
	 * Function: isValidParentType($parentType)
   *  This is called to check for which object-types this PageComponent
	 *  is allowed. We allow all types.
	 *
	 * @param $parentType <String> Object type to check PageComponent permission for
	 *
	 * @return <Boolean> True if PC is allowed for given type
	 */
	function isValidParentType(string $parentType): bool {
		return true;
	}
}
