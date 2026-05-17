<?php
// Helper for CentralAuth global groups in Discussions extension
namespace MediaWiki\Extension\Discourse\CentralAuth;

use MediaWiki\User\User;

class GlobalGroupsHelper {
	/**
	 * Get global groups for a user (if CentralAuth is available)
	 * @param User $user
	 * @return string[] List of global group names
	 */
	public static function getGlobalGroups( User $user ) {
		if ( !class_exists( '\MediaWiki\Extension\CentralAuth\User\CentralAuthUser' ) ) {
			return [];
		}
		$caUser = \MediaWiki\Extension\CentralAuth\User\CentralAuthUser::getInstance( $user );
		if ( !$caUser || !$caUser->exists() ) {
			return [];
		}
		return $caUser->getGlobalGroups();
	}
}
