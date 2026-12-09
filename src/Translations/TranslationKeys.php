<?php

namespace KittyShare\Translations;

enum TranslationKeys: string
{
    case LANGUAGE_CODE = 'language.code';

    case KITTYSHARE_LOGO = 'kittyshare.logo';

    case COMMON_BACK_TO_ADMIN     = 'common.back_to_admin';
    case COMMON_BACK_TO_ROOT      = 'common.back_to_root';
    case COMMON_DELETE            = 'common.delete';
    case COMMON_EDIT              = 'common.edit';
    case COMMON_FILE              = 'common.file';
    case COMMON_FOLDER            = 'common.folder';
    case COMMON_LOGIN             = 'common.login';
    case COMMON_LOGOUT            = 'common.logout';
    case COMMON_REVOKE            = 'common.revoke';
    case COMMON_SELECT            = 'common.select';
    case COMMON_STATUS_ACTIVE     = 'common.status.active';
    case COMMON_STATUS_EXPIRED    = 'common.status.expired';
    case COMMON_STATUS_REVOKED    = 'common.status.revoked';
    case COMMON_UNREVOKE          = 'common.unrevoke';

    case DIRECTORY_EMPTY = 'directory.empty';

    case FOOTER_POWERED_BY = 'footer.powered_by';

    case FORM_ERROR_EMPTY          = 'form.error.empty';
    case FORM_ERROR_INVALID        = 'form.error.invalid';
    case FORM_FIELD_CREDENTIALS    = 'form.field.credentials';
    case FORM_FIELD_PASSWORD       = 'form.field.password';
    case FORM_FIELD_USERNAME       = 'form.field.username';
    case FORM_LABEL_PASSWORD       = 'form.label.password';
    case FORM_LABEL_USERNAME       = 'form.label.username';
    case FORM_PLACEHOLDER_USERNAME = 'form.placeholder.username';

    case PAGE_404_TITLE    = 'page.404.title';
    case PAGE_404_SUBTITLE = 'page.404.subtitle';
    case PAGE_404_PATHDESC = 'page.404.path';

    case PAGE_ADMIN_BROWSE_BROWSING      = 'page.admin.browse.browsing';
    case PAGE_ADMIN_BROWSE_SELECT_FOLDER = 'page.admin.browse.select_folder';
    case PAGE_ADMIN_BROWSE_TITLE         = 'page.admin.browse.title';
    case PAGE_ADMIN_CREATE_NEW_SHARE     = 'page.admin.create_new_share';
    case PAGE_ADMIN_NO_SHARES            = 'page.admin.no_shares';
    case PAGE_ADMIN_TITLE                = 'page.admin.title';
    case PAGE_ADMIN_WELCOME              = 'page.admin.welcome';
    case PAGE_ADMIN_YOUR_SHARES          = 'page.admin.your_shares';

    case PAGE_LOGIN_TITLE = 'page.login.title';

    case PAGE_SETUP_CREATE_ACCOUNT = 'page.setup.create_account';
    case PAGE_SETUP_TITLE          = 'page.setup.title';

    case PAGE_SHARE_DETAIL_LINK   = 'page.share_detail.link';
    case PAGE_SHARE_DETAIL_PATH   = 'page.share_detail.path';
    case PAGE_SHARE_DETAIL_STATUS = 'page.share_detail.status';
    case PAGE_SHARE_DETAIL_TITLE  = 'page.share_detail.title';

    case PAGE_SHARE_DIRECTORY_HEADING           = 'page.share_directory.heading';
    case PAGE_SHARE_DIRECTORY_OG_EMPTY          = 'page.share_directory.og.empty';
    case PAGE_SHARE_DIRECTORY_OG_FILE_PLURAL    = 'page.share_directory.og.file_plural';
    case PAGE_SHARE_DIRECTORY_OG_FILE_SINGLE    = 'page.share_directory.og.file_single';
    case PAGE_SHARE_DIRECTORY_OG_FOLDER_PLURAL  = 'page.share_directory.og.folder_plural';
    case PAGE_SHARE_DIRECTORY_OG_FOLDER_SINGLE  = 'page.share_directory.og.folder_single';
    case PAGE_SHARE_DIRECTORY_OG_SEPARATOR      = 'page.share_directory.og.separator';
    case PAGE_SHARE_DIRECTORY_OG_TITLE          = 'page.share_directory.og_title';
    case PAGE_SHARE_DIRECTORY_TITLE             = 'page.share_directory.title';

    case PAGE_SHARE_INVALID_PATH_HEADING = 'page.share_invalid_path.heading';
    case PAGE_SHARE_INVALID_PATH_TITLE   = 'page.share_invalid_path.title';

    case PAGE_SHARE_NEW_CANCEL        = 'page.share_new.cancel';
    case PAGE_SHARE_NEW_CONFIRM       = 'page.share_new.confirm';
    case PAGE_SHARE_NEW_CREATE_BUTTON = 'page.share_new.create_button';
    case PAGE_SHARE_NEW_SELECTED_PATH = 'page.share_new.selected_path';
    case PAGE_SHARE_NEW_TITLE         = 'page.share_new.title';

    case PAGE_SHARE_NOT_FOUND_HEADING = 'page.share_not_found.heading';
    case PAGE_SHARE_NOT_FOUND_HINT    = 'page.share_not_found.hint';
    case PAGE_SHARE_NOT_FOUND_TITLE   = 'page.share_not_found.title';
}
