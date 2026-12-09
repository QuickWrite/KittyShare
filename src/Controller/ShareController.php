<?php

namespace KittyShare\Controller;

use KittyShare\Http\{Request, Response, TemplateResponse, FileResponseFactory};
use KittyShare\Manager\ConfigManager;
use KittyShare\Filesystem\DirectoryBrowser;
use KittyShare\Model\Share;
use Override;
use function explode;
use function is_dir;
use function realpath;
use function basename;
use function is_file;
use function mime_content_type;
use function str_starts_with;

final class ShareController extends BaseController
{
    #[Override]
    public function handle(Request $request): Response
    {
        $id = $request->urlParam('id');
        $path = $request->urlParam('path');

        if ($id === null) {
            return $this->notFound($request);
        }

        $share = $this->dependencies->shareRepository->find($id);

        if ($share === null || !$share->isActive()) {
            return $this->notFound($request);
        }

        // Resolve the share root once. From this point on, only use the
        // canonical path so that symlinks and relative path components
        // cannot bypass the security checks.
        $shareRoot = realpath($share->filepath);

        if ($shareRoot === false) {
            return $this->notFound($request);
        }

        // Shares are created inside the browse root. If the root was narrowed
        // afterwards, shares left outside of it must no longer be served.
        if (!DirectoryBrowser::isWithinRoot(DirectoryBrowser::browseRoot(), $shareRoot)) {
            return $this->notFound($request);
        }

        if (is_file($shareRoot)) {
            return $this->handleFileRoot($request, $share, $shareRoot, $path);
        }

        if (!is_dir($shareRoot)) {
            return $this->notFound($request);
        }

        if ($path === null || $path === '') {
            return $this->renderDirectory(
                request: $request,
                share: $share,
                directoryPath: $shareRoot,
                relativePath: '',
            );
        }

        $resolvedPath = DirectoryBrowser::resolvePath($shareRoot, $path);

        if ($resolvedPath === null) {
            return $this->notFound($request);
        }

        if (!$this->isVisiblePath($shareRoot, $resolvedPath)) {
            return $this->notFound($request);
        }

        if (is_file($resolvedPath)) {
            return $this->serveFile($resolvedPath);
        }

        if (!is_dir($resolvedPath)) {
            return $this->notFound($request);
        }

        // The path has been canonicalized and verified to be inside the
        // share. Generate the relative path from the canonical filesystem
        // path rather than passing the original user input to the template.
        $relativePath = DirectoryBrowser::relativePath($shareRoot, $resolvedPath);

        return $this->renderDirectory(
            request: $request,
            share: $share,
            directoryPath: $resolvedPath,
            relativePath: $relativePath,
        );
    }

    /**
     * Handles a share whose root is a single file.
     *
     * The file is exposed at /share/{id}/{filename}, while /share/{id}
     * renders a directory-like listing containing the single file.
     *
     * @param Request     $request   The request being handled.
     * @param Share       $share     The share being accessed.
     * @param string      $shareRoot The canonical absolute path to the file.
     * @param string|null $path      The optional path requested by the user.
     *
     * @return Response The file response or directory listing.
     */
    private function handleFileRoot(
        Request $request,
        Share $share,
        string $shareRoot,
        ?string $path,
    ): Response {
        $basename = basename($shareRoot);

        if ($path === null || $path === '') {
            return new TemplateResponse(
                'share/directory',
                [
                    'base' => $basename,
                    'share' => $share,
                    'relativePath' => '',
                    'baseUrl' => ConfigManager::get()->baseUrl,
                    'translationManager' => $this->translationManager($request),
                    'entries' => [
                        [
                            'name' => $basename,
                            'isDir' => false,
                            'relativePath' => $basename,
                        ],
                    ],
                ]
            );
        }

        // A file-root share only has one valid path: its filename.
        if ($path !== $basename) {
            return $this->notFound($request);
        }

        return $this->serveFile($shareRoot);
    }

    /**
     * Renders a directory listing.
     *
     * @param Request $request      The request being handled.
     * @param Share  $share          The share being accessed.
     * @param string $directoryPath The canonical absolute path to the directory.
     * @param string $relativePath  The directory path relative to the share root.
     *
     * @return Response The rendered directory listing.
     */
    private function renderDirectory(
        Request $request,
        Share $share,
        string $directoryPath,
        string $relativePath,
    ): Response {
        return new TemplateResponse(
            'share/directory',
            [
                'base' => basename($directoryPath),
                'share' => $share,
                'relativePath' => $relativePath,
                'baseUrl' => ConfigManager::get()->baseUrl,
                'translationManager' => $this->translationManager($request),
                'entries' => DirectoryBrowser::listDirectory(
                    $directoryPath,
                    $relativePath,
                    ConfigManager::get()->showDotfiles,
                ),
            ]
        );
    }

    /**
     * Checks that a resolved path may be served under the dotfile setting.
     *
     * @param string $shareRoot    The canonical absolute path to the share root.
     * @param string $resolvedPath The canonical absolute path to check.
     *
     * @return bool True when the path contains no hidden segment.
     */
    private function isVisiblePath(
        string $shareRoot,
        string $resolvedPath,
    ): bool {
        if (ConfigManager::get()->showDotfiles) {
            return true;
        }

        foreach (explode('/', DirectoryBrowser::relativePath($shareRoot, $resolvedPath)) as $segment) {
            if ($segment !== '' && str_starts_with($segment, '.')) {
                return false;
            }
        }

        return true;
    }

    /**
     * Serves a file using its detected MIME type.
     *
     * @param string $path The canonical absolute path to the file.
     *
     * @return Response The file response.
     */
    private function serveFile(string $path): Response
    {
        $contentType = mime_content_type($path);

        return FileResponseFactory::forFile(
            $path,
            $contentType !== false
                ? $contentType
                : 'application/octet-stream',
            200,
            ConfigManager::get()->downloadChunkSize,
        );
    }

    /**
     * Returns the standard share-not-found response.
     *
     * @param Request $request The request being handled.
     *
     * @return Response
     */
    private function notFound(Request $request): Response
    {
        return new TemplateResponse('share/not-found', ['baseUrl' => ConfigManager::get()->baseUrl, 'translationManager' => $this->translationManager($request)], 404);
    }
}
