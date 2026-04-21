<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Core\ModuleRegistry;

class ListModules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'modules:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all registered and discovered modules in NEXUS ITSM';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $modules = ModuleRegistry::all();
        
        if (empty($modules)) {
            $this->info('No modules discovered.');
            return;
        }

        $headers = ['Slug', 'Name', 'Version', 'Status', 'Class'];
        $rows = [];

        foreach ($modules as $slug => $module) {
            $rows[] = [
                $slug,
                $module->getName(),
                $module->getVersion(),
                $module->isEnabled() ? '<fg=green>Enabled</>' : '<fg=red>Disabled</>',
                get_class($module),
            ];
        }

        $this->table($headers, $rows);
        $this->info("Total Modules: " . count($modules));
    }
}
