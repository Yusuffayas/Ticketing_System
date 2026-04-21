<?php

namespace App\Core;

use App\Core\PermissionManager;
use Illuminate\Support\Facades\Auth;

class SidebarBuilder
{
    protected PermissionManager $permissionManager;

    public function __construct(PermissionManager $permissionManager)
    {
        $this->permissionManager = $permissionManager;
    }

    /**
     * Build the sidebar navigation for the current user.
     * Returns grouped and filtered navigation items.
     */
    public function build(): array
    {
        $user = Auth::user();
        $allItems = ModuleRegistry::navigationItems();
        $filtered = [];

        foreach ($allItems as $group => $items) {
            $groupItems = [];

            foreach ($items as $item) {
                // Check if user has permission to see this nav item
                if ($this->canAccess($user, $item)) {
                    $groupItems[] = $item;
                }
            }

            if (!empty($groupItems)) {
                $filtered[$group] = $groupItems;
            }
        }

        return $filtered;
    }

    /**
     * Check if user can access a navigation item.
     */
    protected function canAccess($user, array $item): bool
    {
        if (!$user) {
            return false;
        }

        // If no permission required, allow access
        $requiredPermission = $item['permission'] ?? null;
        if (!$requiredPermission) {
            return true;
        }

        // Check module-level base permission (e.g., 'tickets.view')
        return $this->permissionManager->can($user, $requiredPermission);
    }
}
