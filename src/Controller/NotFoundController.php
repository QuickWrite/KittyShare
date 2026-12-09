<?php

namespace KittyShare\Controller;

use KittyShare\Controller\BaseController;
use KittyShare\Manager\ConfigManager;
use KittyShare\Http\{Request, Response, TemplateResponse};
use Override;

final class NotFoundController extends BaseController
{
    #[Override]
    public function handle(Request $request): Response
    {
        return new TemplateResponse(
            template: "error/404",
            parameters: [
                'path' => $request->getUri(),
                'baseUrl' => ConfigManager::get()->baseUrl,
                'translationManager' => $this->translationManager($request),
            ],
            statusCode: 404,
        );
    }
}
