<?php
chdir(dirname(__FILE__) . '/../');
include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");
set_time_limit(0);
// connecting to database
$db = new mysql(DB_HOST, '', DB_USER, DB_PASSWORD, DB_NAME);
include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");
$ctl = new control_modules();
include_once(DIR_MODULES . 'onvif/onvif.class.php');
$onvif_lang = defined('SETTINGS_SITE_LANGUAGE') ? SETTINGS_SITE_LANGUAGE : '';
if ($onvif_lang && file_exists(ROOT . 'languages/onvif_' . $onvif_lang . '.php')) {
    include_once(ROOT . 'languages/onvif_' . $onvif_lang . '.php');
}
if (file_exists(ROOT . 'languages/onvif_default.php')) {
    include_once(ROOT . 'languages/onvif_default.php');
}
$onvif_module = new onvif();
$onvif_module->getConfig();

echo date("H:i:s") . " " . $onvif_module->t('ONVIF_LOG_CYCLE_START', 'running') . " " . basename(__FILE__) . PHP_EOL;
$latest_check=0;
$checkEvery=5; // poll every 5 seconds
while (1)
{
   setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
   if ((time()-$latest_check)>$checkEvery) {
    $latest_check=time();
    //echo date('Y-m-d H:i:s').' Polling devices...';
      $onvif_module->processCycle();
      /*
      $url=BASE_URL.'/ajax/onvif.html?op=cycle';
      getURLBackground($url);
      */
   }
   if (file_exists('./reboot') || IsSet($_GET['onetime']))
   {
      $db->Disconnect();
      exit;
   }
   sleep(1);
}
DebMes(sprintf($onvif_module->t('ONVIF_LOG_CYCLE_CLOSED', 'Unexpected close of cycle: %s'), basename(__FILE__)));
