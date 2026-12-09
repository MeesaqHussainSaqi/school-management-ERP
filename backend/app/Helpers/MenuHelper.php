<?php

if (!function_exists('FilterMenus')) 
    {
        function FilterMenus(array $menus, $user)
        {
            return collect($menus)
                ->map(function ($menu) use ($user) {

                    // Recursively filter children first if they exist
                    if (!empty($menu['children'])) {
                        $menu['children'] = FilterMenus($menu['children'], $user);
                    }

                    return $menu;
                })
                ->filter(function ($menu) use ($user) {

                    $hasChildren = !empty($menu['children']) && count($menu['children']) > 0;
                    $hasPermission = !empty($menu['permission']);
                    $canAccess = $hasPermission ? $user->can($menu['permission']) : true;
                    $showIfNoChildren = $menu['show_if_no_children'] ?? true;

                    // 1️⃣ If menu has permission → user must have it
                    if ($hasPermission && !$canAccess) {
                        return false;
                    }

                    // 2️⃣ If menu has children → show only if any child is visible
                    if (!empty($menu['children'])) {
                        return $hasChildren;
                    }

                    // 3️⃣ If no children → respect show_if_no_children flag
                    //     - If true, show it (public or permitted)
                    //     - If false, hide it
                    return $showIfNoChildren && $canAccess;
                })
                ->values()
                ->toArray();
        }
    }

