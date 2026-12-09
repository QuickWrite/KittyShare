<?php

namespace KittyShare\Model;

use KittyShare\Manager\AuthenticationManager;
use KittyShare\Repository\{SessionRepository, UserRepository, SetupRepository, ShareRepository};
use KittyShare\Translations\{ConfiguredLanguageResolver, Language, LanguageResolver};

final readonly class Dependencies
{
    public function __construct(
        public UserRepository $userRepository,
        public SetupRepository $setupRepository,
        public SessionRepository $sessionRepository,
        public ShareRepository $shareRepository,
        public AuthenticationManager $authenticationManager,
        public LanguageResolver $languageResolver = new ConfiguredLanguageResolver(Language::DEFAULT),
    ) {
    }
}
