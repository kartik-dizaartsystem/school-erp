USE dizaartdemo_new_school;
DELETE FROM sidebar_menus WHERE id = 0;
DELETE FROM sidebar_menus WHERE id = 28;
INSERT INTO sidebar_menus (id, menu, lang_key, icon, activate_menu, level, sidebar_display, access_permissions, is_active) VALUES (28, 'AI Generator', 'ai_generator', 'fa fa-magic', 'aigeneration', 28, 1, '(\'system_settings\', \'can_view\')', 1);

DELETE FROM sidebar_sub_menus WHERE sidebar_menu_id = 28;
INSERT INTO sidebar_sub_menus (sidebar_menu_id, menu, `key`, lang_key, url, level, access_permissions, permission_group_id, activate_controller, activate_methods, addon_permission, is_active) VALUES (28, 'AI Test Generator', 'ai_generator', 'ai_generator', 'admin/aigeneration', 1, '(\'system_settings\', \'can_view\')', 15, 'aigeneration', 'index', '', 1);
