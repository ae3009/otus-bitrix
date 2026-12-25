<?php

use Bitrix\Bizproc\Api\Request\WorkflowAccessService\CanViewTimelineRequest;
use Bitrix\Bizproc\Api\Service\WorkflowAccessService;
use Bitrix\Bizproc\Integration\Im\WorkflowChatFeature;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Loader;

require($_SERVER["DOCUMENT_ROOT"] . "/mobile/headers.php");
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

/** @global CMain $APPLICATION */

$userId = (int)CurrentUser::get()->getId();
$workflowId = (string)($_GET['workflowId'] ?? '');

// The page shows the comments of a process to whoever may take part in its discussion, and asks about the
// current user, the way it always did. Which rule answers depends on the portal: one that has moved the
// discussion to the chat asks the rule of the chat, one that has not keeps the check of the old storage and
// behaves as it did before the feature. A portal without bizproc is reported by the component itself, as it
// was before.
$accessDeniedMessage = null;
$showPostForm = 'Y';
if (Loader::includeModule('bizproc'))
{
	$accessResponse = (new WorkflowAccessService())->canViewLegacyComments(
		new CanViewTimelineRequest($workflowId, $userId)
	);

	if (!$accessResponse->isSuccess())
	{
		$accessDeniedMessage = $accessResponse->getErrorMessages()[0] ?? '';
	}

	$showPostForm = WorkflowChatFeature::isAvailable() ? 'N' : 'Y';
}

if ($accessDeniedMessage !== null)
{
	ShowError($accessDeniedMessage);
}
else
{
	$APPLICATION->includeComponent(
		'bitrix:bizprocmobile.comments',
		'',
		[
			'USER_ID' => $userId,
			'WORKFLOW_ID' => $workflowId,
			'SHOW_POST_FORM' => $showPostForm,
		]
	);
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
