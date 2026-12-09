<?php

use KittyShare\Translations\TranslationKeys;

return [
    TranslationKeys::LANGUAGE_CODE->value => 'en',

    TranslationKeys::KITTYSHARE_LOGO->value => 'KittyShare logo',

    TranslationKeys::COMMON_BACK_TO_ADMIN->value  => 'Back to admin',
    TranslationKeys::COMMON_BACK_TO_ROOT->value   => 'Back to root',
    TranslationKeys::COMMON_DELETE->value         => 'Delete',
    TranslationKeys::COMMON_EDIT->value           => 'Edit',
    TranslationKeys::COMMON_FILE->value           => 'File',
    TranslationKeys::COMMON_FOLDER->value         => 'Folder',
    TranslationKeys::COMMON_LOGIN->value          => 'Login',
    TranslationKeys::COMMON_LOGOUT->value         => 'Log out',
    TranslationKeys::COMMON_REVOKE->value         => 'Revoke',
    TranslationKeys::COMMON_SELECT->value         => 'Select',
    TranslationKeys::COMMON_STATUS_ACTIVE->value  => 'active',
    TranslationKeys::COMMON_STATUS_EXPIRED->value => 'expired',
    TranslationKeys::COMMON_STATUS_REVOKED->value => 'revoked',
    TranslationKeys::COMMON_UNREVOKE->value       => 'Unrevoke',

    TranslationKeys::DIRECTORY_EMPTY->value => 'This directory is empty.',

    TranslationKeys::FOOTER_POWERED_BY->value => 'Powered by',

    TranslationKeys::FORM_ERROR_EMPTY->value   => fn(string $field) => "$field cannot be empty.",
    TranslationKeys::FORM_ERROR_INVALID->value => fn(string $field) => "The $field is invalid. Please try again.",
    TranslationKeys::FORM_FIELD_CREDENTIALS->value => 'username or password',
    TranslationKeys::FORM_FIELD_PASSWORD->value    => 'Password',
    TranslationKeys::FORM_FIELD_USERNAME->value    => 'Username',
    TranslationKeys::FORM_LABEL_PASSWORD->value    => 'Password:',
    TranslationKeys::FORM_LABEL_USERNAME->value    => 'Username:',
    TranslationKeys::FORM_PLACEHOLDER_USERNAME->value => 'John Doe',

    TranslationKeys::PAGE_404_TITLE->value    => '404 Page not found',
    TranslationKeys::PAGE_404_SUBTITLE->value => 'Hey! It seems like the site that you\'ve tried to access does not exist.',
    TranslationKeys::PAGE_404_PATHDESC->value => fn(string $path) => "Your requested path was \"$path\".",

    TranslationKeys::PAGE_ADMIN_BROWSE_BROWSING->value      => 'Browsing:',
    TranslationKeys::PAGE_ADMIN_BROWSE_SELECT_FOLDER->value => 'Select this folder',
    TranslationKeys::PAGE_ADMIN_BROWSE_TITLE->value         => 'Select path for new share',
    TranslationKeys::PAGE_ADMIN_CREATE_NEW_SHARE->value     => 'Create new share',
    TranslationKeys::PAGE_ADMIN_NO_SHARES->value            => 'No shares yet.',
    TranslationKeys::PAGE_ADMIN_TITLE->value                => 'Admin',
    TranslationKeys::PAGE_ADMIN_WELCOME->value              => fn(string $username) => "Welcome, $username!",
    TranslationKeys::PAGE_ADMIN_YOUR_SHARES->value          => 'Your shares',

    TranslationKeys::PAGE_LOGIN_TITLE->value => 'Login',

    TranslationKeys::PAGE_SETUP_CREATE_ACCOUNT->value => 'Create Account',
    TranslationKeys::PAGE_SETUP_TITLE->value          => 'Setup Application',

    TranslationKeys::PAGE_SHARE_DETAIL_LINK->value   => 'Link:',
    TranslationKeys::PAGE_SHARE_DETAIL_PATH->value   => 'Path:',
    TranslationKeys::PAGE_SHARE_DETAIL_STATUS->value => 'Status:',
    TranslationKeys::PAGE_SHARE_DETAIL_TITLE->value  => 'Manage share',

    TranslationKeys::PAGE_SHARE_DIRECTORY_HEADING->value          => fn(string $base) => "Share of $base",
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_EMPTY->value         => 'Empty folder',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FILE_PLURAL->value   => fn(string $count) => "$count files",
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FILE_SINGLE->value   => '1 file',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FOLDER_PLURAL->value => fn(string $count) => "$count folders",
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FOLDER_SINGLE->value => '1 folder',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_SEPARATOR->value     => ', ',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_TITLE->value         => fn(string $base) => "$base ~ shared via KittyShare",
    TranslationKeys::PAGE_SHARE_DIRECTORY_TITLE->value            => fn(string $base) => "Shared directory $base",

    TranslationKeys::PAGE_SHARE_INVALID_PATH_HEADING->value => 'Could not find the path provided',
    TranslationKeys::PAGE_SHARE_INVALID_PATH_TITLE->value   => 'Could not find path',

    TranslationKeys::PAGE_SHARE_NEW_CANCEL->value        => 'Cancel (back to file tree)',
    TranslationKeys::PAGE_SHARE_NEW_CONFIRM->value       => 'Do you want to create a share for this path?',
    TranslationKeys::PAGE_SHARE_NEW_CREATE_BUTTON->value => 'Create share',
    TranslationKeys::PAGE_SHARE_NEW_SELECTED_PATH->value => 'Selected path:',
    TranslationKeys::PAGE_SHARE_NEW_TITLE->value         => 'Create share',

    TranslationKeys::PAGE_SHARE_NOT_FOUND_HEADING->value => 'Could not find the share that was requested',
    TranslationKeys::PAGE_SHARE_NOT_FOUND_HINT->value    => 'Maybe you didn\'t copy the entire link.',
    TranslationKeys::PAGE_SHARE_NOT_FOUND_TITLE->value   => 'Share not found',
];
