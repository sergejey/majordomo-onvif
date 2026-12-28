<?php

$dictionary = array(
	'ONVIF_DISCOVERY' => 'Discovery',
	'ONVIF_DEBUG' => 'DEBUG?',
	'ONVIF_SUBSCRIBE' => 'Enable ONVIF events polling',
	'ONVIF_POLL_PERIOD' => 'Polling period (seconds)',
	'ONVIF_ENDPOINT_ADDRESS' => 'EndpointReference Address',
	'ONVIF_TYPES' => 'Types',
	'ONVIF_SCOPES' => 'Scopes',
	'ONVIF_SUBSCRIPTION_ADDRESS' => 'Subscription address',
	'ONVIF_STREAMS' => 'Streams',
	'ONVIF_ENDPOINT_ADDRESS_NEW' => 'End-point address',
	'ONVIF_STREAM_URL' => 'Stream URL:',
	'ONVIF_SNAPSHOT_CODE' => 'Snapshot code:',
	'ONVIF_VIDEO_CODE' => 'Video code:',
	'ONVIF_STREAM_NAME' => 'Stream %s',
	'ONVIF_ERR_FETCH' => 'Failed to fetch data',
	'ONVIF_LOG_UNKNOWN_DEVICE' => 'Unknown device: %s',
	'ONVIF_LOG_INIT_ERROR' => 'Could not initialize device %s (%s)',
	'ONVIF_LOG_EVENT_RESPONSE' => 'Processing event response for %s:',
	'ONVIF_LOG_ADDING_TO_CYCLE' => 'ONVIF Device %s adding device to cycle.',
	'ONVIF_LOG_UPDATING_SUBSCRIPTION' => 'ONVIF Device %s updating subscription',
	'ONVIF_LOG_POLLING_EVENTS' => 'ONVIF Device %s polling events (addr: %s)',
	'ONVIF_LOG_EVENT_KEY' => 'Event key: %s',
	'ONVIF_LOG_REMOVING_FROM_CYCLE' => 'ONVIF Device %s removing device from cycle',
	'ONVIF_LOG_UPDATE_SUBSCRIPTION_RESPONSE' => 'Update subscription response: %s',
	'ONVIF_LOG_AJAX' => 'Onvif AJAX: %s',
	'ONVIF_LOG_CYCLE_START' => 'running',
	'ONVIF_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
