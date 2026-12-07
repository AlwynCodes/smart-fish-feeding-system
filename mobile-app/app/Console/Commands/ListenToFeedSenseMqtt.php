<?php

namespace App\Console\Commands;

use App\Services\FeedSenseMqtt;
use Illuminate\Console\Command;

class ListenToFeedSenseMqtt extends Command
{
    protected $signature = 'feedsense:mqtt-listen';

    protected $description = 'Listen for feeder status and feed acknowledgements from mqtty.';

    public function handle(FeedSenseMqtt $mqtt): int
    {
        $this->components->info('Starting FeedSense MQTT status listener.');
        $mqtt->listen();

        return self::SUCCESS;
    }
}
