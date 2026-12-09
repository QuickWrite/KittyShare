<?php

use KittyShare\Http\Method;
use KittyShare\Http\Request;
use KittyShare\Translations\ConfiguredLanguageResolver;
use KittyShare\Translations\Language;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ConfiguredLanguageResolverTest extends TestCase
{
    #[Test]
    public function returnsConfiguredLanguageForEveryRequest(): void
    {
        $resolver = new ConfiguredLanguageResolver(Language::EN);

        $this->assertSame(
            Language::EN,
            $resolver->resolve(new Request(Method::Get, '/', [])),
        );
        $this->assertSame(
            Language::EN,
            $resolver->resolve(new Request(Method::Post, '/admin', [])),
        );
    }
}
