<?php

namespace KittyShare\Controller;

use KittyShare\Filesystem\DirectoryBrowser;
use KittyShare\Manager\ConfigManager;
use KittyShare\Http\{Method, Request, Response};
use KittyShare\Http\TemplateResponse;
use KittyShare\Model\Share;
use Override;

use function is_dir;
use function is_file;
use function rawurlencode;
use function realpath;
use function str_ends_with;
use function str_starts_with;

final class AdminController extends BaseController
{
    #[Override]
    public function handle(Request $request): Response
    {
        $session = $this->dependencies->authenticationManager->currentSession();

        if ($session === null) {
            return $this->redirect('/login');
        }

        $method = $request->getMethod();
        $uri = $request->getUri();

        if ($method === Method::Get && $uri === '/admin') {
            return $this->list($request);
        }

        if ($method === Method::Get && str_starts_with($uri, '/admin/browse')) {
            return $this->browse($request);
        }

        if ($method === Method::Get && $uri === '/admin/shares/new') {
            return $this->confirm($request);
        }

        if ($method === Method::Post && $uri === '/admin/shares') {
            return $this->create($request);
        }

        if ($method === Method::Get && $request->urlParam('id') !== null) {
            return $this->detail($request);
        }

        if ($method === Method::Post && str_ends_with($uri, '/revoke')) {
            return $this->revoke($request);
        }

        if ($method === Method::Post && str_ends_with($uri, '/unrevoke')) {
            return $this->unrevoke($request);
        }

        if ($method === Method::Post && str_ends_with($uri, '/delete')) {
            return $this->delete($request);
        }

        return new TemplateResponse('error/404', ['path' => $uri, 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
    }

    private function list(Request $request): Response
    {
        $session = $this->dependencies->authenticationManager->currentSession();

        if ($session === null) {
            return $this->redirect('/login');
        }

        return new TemplateResponse(
            'admin/list',
            parameters: [
                'user' => $session->user,
                'shares' => $this->dependencies->shareRepository->findByUser($session->user),
                'baseUrl' => ConfigManager::get()->baseUrl,
                'translationManager' => $this->translationManager($request),
            ],
        );
    }

    private function ownedShare(Request $request): ?Share
    {
        $session = $this->dependencies->authenticationManager->currentSession();

        if ($session === null) {
            return null;
        }

        $id = $request->urlParam('id');

        if ($id === null) {
            return null;
        }

        $share = $this->dependencies->shareRepository->find($id);

        if ($share === null || $share->user->userId !== $session->user->userId) {
            return null;
        }

        return $share;
    }

    private function detail(Request $request): Response
    {
        $share = $this->ownedShare($request);

        if ($share === null) {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        return new TemplateResponse('admin/share-detail', [
            'share' => $share,
            'baseUrl' => ConfigManager::get()->baseUrl,
            'translationManager' => $this->translationManager($request),
        ]);
    }

    private function revoke(Request $request): Response
    {
        $share = $this->ownedShare($request);

        if ($share === null) {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        if (!$share->isRevoked()) {
            $this->dependencies->shareRepository->save($share->revoke());
        }

        return $this->redirect('/admin/shares/' . rawurlencode($share->id));
    }

    private function unrevoke(Request $request): Response
    {
        $share = $this->ownedShare($request);

        if ($share === null) {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        if ($share->isRevoked()) {
            $this->dependencies->shareRepository->save($share->unrevoke());
        }

        return $this->redirect('/admin/shares/' . rawurlencode($share->id));
    }

    private function delete(Request $request): Response
    {
        $share = $this->ownedShare($request);

        if ($share === null) {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        $this->dependencies->shareRepository->delete($share);

        return $this->redirect('/admin');
    }

    private function browse(Request $request): Response
    {
        $root = DirectoryBrowser::browseRoot();
        $path = $request->urlParam('path');

        if ($path === null || $path === '') {
            $directoryPath = $root;
            $relativePath = '';
        } else {
            $resolved = DirectoryBrowser::resolvePath($root, $path);

            if ($resolved === null || !is_dir($resolved)) {
                return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
            }

            $directoryPath = $resolved;
            $relativePath = DirectoryBrowser::relativePath($root, $resolved);
        }

        return new TemplateResponse(
            'admin/browse',
            [
                'root' => $root,
                'directoryPath' => $directoryPath,
                'relativePath' => $relativePath,
                'entries' => DirectoryBrowser::listDirectory($directoryPath, $relativePath, ConfigManager::get()->showDotfiles),
                'baseUrl' => ConfigManager::get()->baseUrl,
                'translationManager' => $this->translationManager($request),
            ]
        );
    }

    private function confirm(Request $request): Response
    {
        $root = DirectoryBrowser::browseRoot();
        $path = $request->get('path');

        if (!is_string($path) || $path === '') {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        $resolved = DirectoryBrowser::resolvePath($root, $path);

        if ($resolved === null || (!is_file($resolved) && !is_dir($resolved))) {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        return new TemplateResponse(
            'admin/share-new',
            [
                'relativePath' => DirectoryBrowser::relativePath($root, $resolved),
                'filepath' => $resolved,
                'baseUrl' => ConfigManager::get()->baseUrl,
                'translationManager' => $this->translationManager($request),
            ]
        );
    }

    private function create(Request $request): Response
    {
        $session = $this->dependencies->authenticationManager->currentSession();

        if ($session === null) {
            return $this->redirect('/login');
        }

        $filepath = $request->post('filepath');

        if (!is_string($filepath) || $filepath === '') {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        $root = DirectoryBrowser::browseRoot();
        $resolved = realpath($filepath);

        if (
            $resolved === false
            || !DirectoryBrowser::isWithinRoot($root, $resolved)
            || (!is_file($resolved) && !is_dir($resolved))
        ) {
            return new TemplateResponse('error/404', ['path' => $request->getUri(), 'baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
        }

        $share = $this->dependencies->shareRepository->create($session->user, $resolved);

        return $this->redirect('/admin/shares/' . rawurlencode($share->id));
    }
}
