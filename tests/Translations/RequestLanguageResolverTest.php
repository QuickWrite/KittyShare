<?php

use KittyShare\Http\Method;
use KittyShare\Http\Request;
use KittyShare\Translations\Language;
use KittyShare\Translations\LanguageResolver;
use KittyShare\Translations\RequestLanguageResolver;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RequestLanguageResolverTest extends TestCase
{
    /** @var array<string, mixed> */
    private array $backupServer = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->backupServer = $_SERVER;
        unset($_SERVER['HTTP_ACCEPT_LANGUAGE']);
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->backupServer;

        parent::tearDown();
    }

    private function request(string $acceptLanguage): Request
    {
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = $acceptLanguage;

        return new Request(Method::Get, '/', []);
    }

    #[Test]
    public function resolvesMatchingLanguageFromHeader(): void
    {
        $fallback = $this->createMock(LanguageResolver::class);
        $fallback->expects(self::never())->method('resolve');

        $resolver = new RequestLanguageResolver($fallback);

        $this->assertSame(Language::EN, $resolver->resolve($this->request('en')));
        $this->assertSame(Language::EN, $resolver->resolve($this->request('en-US')));
        $this->assertSame(Language::EN, $resolver->resolve($this->request('EN-gb,en;q=0.8')));
        $this->assertSame(Language::DE, $resolver->resolve($this->request('de')));
        $this->assertSame(Language::DE, $resolver->resolve($this->request('de-DE')));
    }

    #[Test]
    public function usesFallbackWhenHeaderIsMissing(): void
    {
        $fallback = $this->createMock(LanguageResolver::class);
        $fallback->expects(self::once())
            ->method('resolve')
            ->willReturn(Language::EN);

        $resolver = new RequestLanguageResolver($fallback);

        $this->assertSame(
            Language::EN,
            $resolver->resolve(new Request(Method::Get, '/', [])),
        );
    }

    #[Test]
    public function usesFallbackWhenNoLanguageMatches(): void
    {
        $fallback = $this->createMock(LanguageResolver::class);
        $fallback->expects(self::once())
            ->method('resolve')
            ->willReturn(Language::EN);

        $resolver = new RequestLanguageResolver($fallback);

        $this->assertSame(Language::EN, $resolver->resolve($this->request('fr-FR,it;q=0.9')));
    }

    #[Test]
    public function ignoresWildcardsAndZeroQualityEntries(): void
    {
        $fallback = $this->createMock(LanguageResolver::class);
        $fallback->expects(self::once())
            ->method('resolve')
            ->willReturn(Language::EN);

        $resolver = new RequestLanguageResolver($fallback);

        $this->assertSame(Language::EN, $resolver->resolve($this->request('*,en;q=0')));
    }

    #[Test]
    public function prefersHighestQualitySupportedLanguage(): void
    {
        $fallback = $this->createMock(LanguageResolver::class);
        $fallback->expects(self::never())->method('resolve');

        $resolver = new RequestLanguageResolver($fallback);

        $this->assertSame(Language::EN, $resolver->resolve($this->request('fr;q=1.0,en;q=0.5')));
    }
}
