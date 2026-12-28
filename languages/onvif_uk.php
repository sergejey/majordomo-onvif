<?php

$dictionary = array(
	'ONVIF_DISCOVERY' => 'Пошук пристроїв',
	'ONVIF_DEBUG' => 'Налагодження?',
	'ONVIF_SUBSCRIBE' => 'Увімкнути опитування подій ONVIF',
	'ONVIF_POLL_PERIOD' => 'Період опитування (секунди)',
	'ONVIF_ENDPOINT_ADDRESS' => 'Адреса EndpointReference',
	'ONVIF_TYPES' => 'Типи',
	'ONVIF_SCOPES' => 'Області',
	'ONVIF_SUBSCRIPTION_ADDRESS' => 'Адреса підписки',
	'ONVIF_STREAMS' => 'Потоки',
	'ONVIF_ENDPOINT_ADDRESS_NEW' => 'Адреса точки підключення',
	'ONVIF_STREAM_URL' => 'Посилання на потік:',
	'ONVIF_SNAPSHOT_CODE' => 'Код знімка:',
	'ONVIF_VIDEO_CODE' => 'Код відео:',
	'ONVIF_STREAM_NAME' => 'Потік %s',
	'ONVIF_ERR_FETCH' => 'Не вдалося отримати дані',
	'ONVIF_LOG_UNKNOWN_DEVICE' => 'Невідомий пристрій: %s',
	'ONVIF_LOG_INIT_ERROR' => 'Не вдалося ініціалізувати пристрій %s (%s)',
	'ONVIF_LOG_EVENT_RESPONSE' => 'Обробка відповіді подій для %s:',
	'ONVIF_LOG_ADDING_TO_CYCLE' => 'Пристрій ONVIF %s додається до циклу.',
	'ONVIF_LOG_UPDATING_SUBSCRIPTION' => 'Пристрій ONVIF %s оновлює підписку',
	'ONVIF_LOG_POLLING_EVENTS' => 'Пристрій ONVIF %s опитує події (адреса: %s)',
	'ONVIF_LOG_EVENT_KEY' => 'Ключ події: %s',
	'ONVIF_LOG_REMOVING_FROM_CYCLE' => 'Пристрій ONVIF %s видаляється з циклу',
	'ONVIF_LOG_UPDATE_SUBSCRIPTION_RESPONSE' => 'Відповідь на оновлення підписки: %s',
	'ONVIF_LOG_AJAX' => 'ONVIF AJAX: %s',
	'ONVIF_LOG_CYCLE_START' => 'запущено',
	'ONVIF_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
