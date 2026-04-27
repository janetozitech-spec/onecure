<?php

namespace App\Console\Commands;

use App\Services\DynamicCompressionService;
use Illuminate\Console\Command;

class DynamicCompressionStageCompletionHelper extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stageCompletion:helper';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DynamicCompressionService::stageQualificationChecker();
    }
}
