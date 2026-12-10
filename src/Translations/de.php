<?php

use KittyShare\Translations\TranslationKeys;

return [
    TranslationKeys::LANGUAGE_CODE->value => 'de',

    TranslationKeys::KITTYSHARE_LOGO->value => 'KittyShare-Logo',

    TranslationKeys::COMMON_BACK_TO_ADMIN->value  => 'Zurück zur Verwaltung',
    TranslationKeys::COMMON_BACK_TO_ROOT->value   => 'Zurück zum Hauptverzeichnis',
    TranslationKeys::COMMON_DELETE->value         => 'Löschen',
    TranslationKeys::COMMON_EDIT->value           => 'Bearbeiten',
    TranslationKeys::COMMON_FILE->value           => 'Datei',
    TranslationKeys::COMMON_FOLDER->value         => 'Ordner',
    TranslationKeys::COMMON_LOGIN->value          => 'Anmelden',
    TranslationKeys::COMMON_LOGOUT->value         => 'Abmelden',
    TranslationKeys::COMMON_REVOKE->value         => 'Widerrufen',
    TranslationKeys::COMMON_SELECT->value         => 'Auswählen',
    TranslationKeys::COMMON_STATUS_ACTIVE->value  => 'aktiv',
    TranslationKeys::COMMON_STATUS_EXPIRED->value => 'abgelaufen',
    TranslationKeys::COMMON_STATUS_REVOKED->value => 'widerrufen',
    TranslationKeys::COMMON_UNREVOKE->value       => 'Widerruf aufheben',

    TranslationKeys::DIRECTORY_EMPTY->value => 'Dieses Verzeichnis ist leer.',

    TranslationKeys::FOOTER_POWERED_BY->value => 'Powered by',

    TranslationKeys::FORM_ERROR_EMPTY->value   => fn(string $field) => "$field darf nicht leer sein.",
    TranslationKeys::FORM_ERROR_INVALID->value => fn(string $field) => "Ungültige Eingabe für $field. Bitte versuche es erneut.",
    TranslationKeys::FORM_FIELD_CREDENTIALS->value => 'Benutzername oder Passwort',
    TranslationKeys::FORM_FIELD_PASSWORD->value    => 'Passwort',
    TranslationKeys::FORM_FIELD_USERNAME->value    => 'Benutzername',
    TranslationKeys::FORM_LABEL_PASSWORD->value    => 'Passwort:',
    TranslationKeys::FORM_LABEL_USERNAME->value    => 'Benutzername:',
    TranslationKeys::FORM_PLACEHOLDER_USERNAME->value => 'Max Mustermann',

    TranslationKeys::PAGE_404_TITLE->value    => '404 Seite nicht gefunden',
    TranslationKeys::PAGE_404_SUBTITLE->value => 'Hey! Die Seite, scheint nicht zu existieren. Wurde sich vielleicht vertippt?',
    TranslationKeys::PAGE_404_PATHDESC->value => fn(string $path) => "Der angeforderte Pfad war \"$path\".",

    TranslationKeys::PAGE_ADMIN_BROWSE_BROWSING->value      => 'Aktueller Ordner:',
    TranslationKeys::PAGE_ADMIN_BROWSE_SELECT_FOLDER->value => 'Diesen Ordner auswählen',
    TranslationKeys::PAGE_ADMIN_BROWSE_TITLE->value         => 'Pfad für neue Freigabe auswählen',
    TranslationKeys::PAGE_ADMIN_CREATE_NEW_SHARE->value     => 'Neue Freigabe erstellen',
    TranslationKeys::PAGE_ADMIN_NO_SHARES->value            => 'Noch keine Freigaben.',
    TranslationKeys::PAGE_ADMIN_TITLE->value                => 'Verwaltung',
    TranslationKeys::PAGE_ADMIN_WELCOME->value              => fn(string $username) => "Willkommen, $username!",
    TranslationKeys::PAGE_ADMIN_YOUR_SHARES->value          => 'Eigene Freigaben',

    TranslationKeys::PAGE_LOGIN_TITLE->value => 'Anmelden',

    TranslationKeys::PAGE_SETUP_CREATE_ACCOUNT->value => 'Konto erstellen',
    TranslationKeys::PAGE_SETUP_TITLE->value          => 'Anwendung einrichten',

    TranslationKeys::PAGE_SHARE_DETAIL_LINK->value   => 'Link:',
    TranslationKeys::PAGE_SHARE_DETAIL_PATH->value   => 'Pfad:',
    TranslationKeys::PAGE_SHARE_DETAIL_STATUS->value => 'Status:',
    TranslationKeys::PAGE_SHARE_DETAIL_TITLE->value  => 'Freigabe verwalten',

    TranslationKeys::PAGE_SHARE_DIRECTORY_HEADING->value          => fn(string $base) => "Freigabe von $base",
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_EMPTY->value         => 'Leerer Ordner',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FILE_PLURAL->value   => fn(string $count) => "$count Dateien",
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FILE_SINGLE->value   => '1 Datei',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FOLDER_PLURAL->value => fn(string $count) => "$count Ordner",
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FOLDER_SINGLE->value => '1 Ordner',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_SEPARATOR->value     => ', ',
    TranslationKeys::PAGE_SHARE_DIRECTORY_OG_TITLE->value         => fn(string $base) => "$base ~ geteilt über KittyShare",
    TranslationKeys::PAGE_SHARE_DIRECTORY_TITLE->value            => fn(string $base) => "Geteiltes Verzeichnis $base",

    TranslationKeys::PAGE_SHARE_INVALID_PATH_HEADING->value => 'Der angegebene Pfad wurde nicht gefunden',
    TranslationKeys::PAGE_SHARE_INVALID_PATH_TITLE->value   => 'Pfad nicht gefunden',

    TranslationKeys::PAGE_SHARE_NEW_CANCEL->value        => 'Abbrechen (zurück zu den Dateien)',
    TranslationKeys::PAGE_SHARE_NEW_CONFIRM->value       => 'Soll eine Freigabe für diesen Pfad erstellt werden?',
    TranslationKeys::PAGE_SHARE_NEW_CREATE_BUTTON->value => 'Freigabe erstellen',
    TranslationKeys::PAGE_SHARE_NEW_SELECTED_PATH->value => 'Ausgewählter Pfad:',
    TranslationKeys::PAGE_SHARE_NEW_TITLE->value         => 'Freigabe erstellen',

    TranslationKeys::PAGE_SHARE_NOT_FOUND_HEADING->value => 'Die angeforderte Freigabe konnte nicht gefunden werden',
    TranslationKeys::PAGE_SHARE_NOT_FOUND_HINT->value    => 'Vielleicht wurde der Link nicht vollständig kopiert.',
    TranslationKeys::PAGE_SHARE_NOT_FOUND_TITLE->value   => 'Freigabe nicht gefunden',
];
