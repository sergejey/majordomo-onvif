<?php

$dictionary = array(
	'ONVIF_DISCOVERY' => 'Поиск устройств',
	'ONVIF_DEBUG' => 'Отладка?',
	'ONVIF_SUBSCRIBE' => 'Включить опрос событий ONVIF',
	'ONVIF_POLL_PERIOD' => 'Период опроса (секунды)',
	'ONVIF_ENDPOINT_ADDRESS' => 'Адрес EndpointReference',
	'ONVIF_TYPES' => 'Типы',
	'ONVIF_SCOPES' => 'Области',
	'ONVIF_SUBSCRIPTION_ADDRESS' => 'Адрес подписки',
	'ONVIF_STREAMS' => 'Потоки',
	'ONVIF_ENDPOINT_ADDRESS_NEW' => 'Адрес точки подключения',
	'ONVIF_STREAM_URL' => 'Ссылка на поток:',
	'ONVIF_SNAPSHOT_CODE' => 'Код снимка:',
	'ONVIF_VIDEO_CODE' => 'Код видео:',
	'ONVIF_STREAM_NAME' => 'Поток %s',
	'ONVIF_ERR_FETCH' => 'Не удалось получить данные',
	'ONVIF_LOG_UNKNOWN_DEVICE' => 'Неизвестное устройство: %s',
	'ONVIF_LOG_INIT_ERROR' => 'Не удалось инициализировать устройство %s (%s)',
	'ONVIF_LOG_EVENT_RESPONSE' => 'Обработка ответа событий для %s:',
	'ONVIF_LOG_ADDING_TO_CYCLE' => 'Устройство ONVIF %s добавляется в цикл.',
	'ONVIF_LOG_UPDATING_SUBSCRIPTION' => 'Устройство ONVIF %s обновляет подписку',
	'ONVIF_LOG_POLLING_EVENTS' => 'Устройство ONVIF %s опрашивает события (адрес: %s)',
	'ONVIF_LOG_EVENT_KEY' => 'Ключ события: %s',
	'ONVIF_LOG_REMOVING_FROM_CYCLE' => 'Устройство ONVIF %s удаляется из цикла',
	'ONVIF_LOG_UPDATE_SUBSCRIPTION_RESPONSE' => 'Ответ на обновление подписки: %s',
	'ONVIF_LOG_AJAX' => 'ONVIF AJAX: %s',
	'ONVIF_LOG_CYCLE_START' => 'запущен',
	'ONVIF_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
